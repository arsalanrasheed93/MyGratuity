<?php
include('../includes/setup.php');

header('Content-Type: application/json');

// ─── Logging ────────────────────────────────────────────────────────────────
// Logs are written to a file outside the web root so they are never publicly
// accessible. Adjust LOG_FILE to a path your web-server user can write to.
define('LOG_FILE', dirname(__DIR__) . '/logs/sumup-wallet.log');

function wallet_log($level, $message, $context = []) {
	$dir = dirname(LOG_FILE);
	if (!is_dir($dir)) {
		mkdir($dir, 0755, true);
	}
	$line = sprintf(
		"[%s] [%s] %s %s\n",
		date('Y-m-d H:i:s'),
		strtoupper($level),
		$message,
		$context ? json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : ''
	);
	file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);
}
// ────────────────────────────────────────────────────────────────────────────

function sumup_wallet_error($message, $status = 400) {
	wallet_log('error', 'Returning error response', ['status' => $status, 'message' => $message]);
	http_response_code($status);
	echo json_encode(['ok' => false, 'message' => $message]);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	sumup_wallet_error('Invalid request method.', 405);
}

$action     = $_POST['action'] ?? '';
$checkoutId = trim($_POST['checkout_id'] ?? '');

wallet_log('info', 'Request received', ['action' => $action, 'checkout_id' => $checkoutId]);

if ($action === '' || $checkoutId === '') {
	sumup_wallet_error('Missing required parameters.');
}

if (!defined('SUMUP_APP_ID') || SUMUP_APP_ID === '' || !defined('SUMUP_APP_SECRET') || SUMUP_APP_SECRET === '') {
	sumup_wallet_error('SumUp credentials not configured.');
}

require_once('../vendor/autoload.php');
require_once('../vendor/sumup/sumup-ecom-php-sdk/src/SumUp/SumUp.php');

function sumup_get_access_token() {
	$sumup = new \SumUp\SumUp([
		'app_id'     => SUMUP_APP_ID,
		'app_secret' => SUMUP_APP_SECRET,
		'grant_type' => 'client_credentials'
	]);
	$accessToken = $sumup->getAccessToken();
	return $accessToken->getValue();
}

function sumup_api_request($method, $path, $token, $payload = null) {
	$url = rtrim(SUMUP_API_BASE, '/') . $path;

	wallet_log('info', 'SumUp API request', [
		'method'  => $method,
		'url'     => $url,
		'payload' => $payload,
	]);

	$ch = curl_init($url);
	$headers = [
		'Authorization: Bearer ' . $token,
		'Content-Type: application/json'
	];
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	if ($payload !== null) {
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
	}
	$response = curl_exec($ch);
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$curlError = curl_error($ch);
	curl_close($ch);

	wallet_log('info', 'SumUp API response', [
		'http_code'  => $httpCode,
		'curl_error' => $curlError ?: null,
		'body'       => $response,        // raw JSON — contains decline reason
	]);

	return [$httpCode, json_decode($response, true), $response];
}

try {
	$token = sumup_get_access_token();
	wallet_log('info', 'Access token obtained successfully');
} catch (Exception $e) {
	wallet_log('error', 'SumUp authentication failed', ['exception' => $e->getMessage()]);
	sumup_wallet_error('SumUp authentication failed: ' . $e->getMessage(), 500);
}

// ─── Apple Pay: merchant validation ─────────────────────────────────────────
if ($action === 'apple_pay_session') {
	$validationUrl = trim($_POST['validation_url'] ?? '');
	$context       = trim($_POST['context'] ?? '');

	if ($validationUrl === '' || $context === '') {
		sumup_wallet_error('Missing validation_url or context for Apple Pay session.');
	}

	$payload = ['target' => $validationUrl, 'context' => $context];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId . '/apple-pay-session', $token, $payload);

	if ($code < 200 || $code >= 300) {
		wallet_log('error', 'Apple Pay merchant validation failed', ['http_code' => $code, 'body' => $body]);
		sumup_wallet_error('Apple Pay merchant validation failed.', $code >= 200 ? $code : 500);
	}

	wallet_log('info', 'Apple Pay session created successfully');
	header('Content-Type: application/json');
	echo $raw !== '' ? $raw : json_encode($body);
	exit;
}

// ─── Apple Pay: process payment ──────────────────────────────────────────────
if ($action === 'process_apple_pay') {
	$applePayRaw   = $_POST['apple_pay'] ?? '';
	$applePayToken = is_string($applePayRaw) ? json_decode($applePayRaw, true) : $applePayRaw;

	if (!$applePayToken) {
		sumup_wallet_error('Missing Apple Pay payload.');
	}

	list($code, $checkout) = sumup_api_request('GET', '/v0.1/checkouts/' . $checkoutId, $token);
	if ($code < 200 || $code >= 300 || !$checkout) {
		wallet_log('error', 'Failed to fetch checkout for Apple Pay', ['http_code' => $code]);
		sumup_wallet_error('Unable to fetch checkout.', $code >= 200 ? $code : 500);
	}

	$payload = [
		'payment_type' => 'apple_pay',
		'id'           => $checkoutId,
		'amount'       => (float) $checkout['amount'],
		'currency'     => $checkout['currency'] ?? 'GBP',
		'apple_pay'    => ['token' => $applePayToken]
	];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId, $token, $payload);

	if ($code < 200 || $code >= 300) {
		wallet_log('error', 'Apple Pay processing failed', ['http_code' => $code, 'body' => $body]);
		sumup_wallet_error('Apple Pay processing failed.', $code);
	}

	$out = [
		'id'               => $checkoutId,
		'status'           => $body['status'] ?? null,
		'transaction_code' => $body['transaction_code'] ?? null,
		'transaction_id'   => $body['transaction_id'] ?? null,
		'next_step'        => $body['next_step'] ?? null,   // ← ADD THIS
	];
	if (empty($out['transaction_code']) && !empty($body['transactions'][0])) {
		$t = $body['transactions'][0];
		$out['transaction_code'] = $t['transaction_code'] ?? null;
		$out['transaction_id']   = $t['id'] ?? $out['transaction_id'];
	}

	wallet_log('info', 'Apple Pay processed', ['status' => $out['status'], 'transaction_code' => $out['transaction_code']]);
	echo json_encode(['ok' => true, 'response' => $out]);
	exit;
}

// ─── Google Pay: process payment ─────────────────────────────────────────────
if ($action === 'process_google_pay') {
	$googlePayRaw = $_POST['google_pay'] ?? '';
	$googlePay    = is_string($googlePayRaw) ? json_decode($googlePayRaw, true) : $googlePayRaw;

	if (!$googlePay) {
		sumup_wallet_error('Missing Google Pay payload.');
	}

	list($code, $checkout) = sumup_api_request('GET', '/v0.1/checkouts/' . $checkoutId, $token);
	if ($code < 200 || $code >= 300 || !$checkout) {
		wallet_log('error', 'Failed to fetch checkout for Google Pay', ['http_code' => $code]);
		sumup_wallet_error('Unable to fetch checkout.', $code >= 200 ? $code : 500);
	}

	$payload = [
		'payment_type' => 'google_pay',
		'id'           => $checkoutId,
		'amount'       => (float) $checkout['amount'],
		'currency'     => $checkout['currency'] ?? 'GBP',
		'google_pay'   => $googlePay
	];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId, $token, $payload);

	if ($code < 200 || $code >= 300) {
		wallet_log('error', 'Google Pay processing failed', ['http_code' => $code, 'body' => $body]);
		sumup_wallet_error('Google Pay processing failed.', $code);
	}

	$out = [
		'id'               => $checkoutId,
		'status'           => $body['status'] ?? null,
		'transaction_code' => $body['transaction_code'] ?? null,
		'transaction_id'   => $body['transaction_id'] ?? null,
		'next_step'        => $body['next_step'] ?? null,   // ← ADD THIS
	];
	if (empty($out['transaction_code']) && !empty($body['transactions'][0])) {
		$t = $body['transactions'][0];
		$out['transaction_code'] = $t['transaction_code'] ?? null;
		$out['transaction_id']   = $t['id'] ?? $out['transaction_id'];
	}

	wallet_log('info', 'Google Pay processed', ['status' => $out['status'], 'transaction_code' => $out['transaction_code']]);
	echo json_encode(['ok' => true, 'response' => $out]);
	exit;
}

if ($action === 'get_checkout_status') {
    list($code, $body) = sumup_api_request('GET', '/v0.1/checkouts/' . $checkoutId, $token);
    if ($code < 200 || $code >= 300 || !$body) {
        sumup_wallet_error('Unable to fetch checkout status.', 500);
    }
    $out = [
        'id'               => $checkoutId,
        'status'           => $body['status'] ?? null,
        'transaction_code' => $body['transaction_code'] ?? null,
        'transaction_id'   => $body['transaction_id'] ?? null,
    ];
    if (empty($out['transaction_code']) && !empty($body['transactions'][0])) {
        $t = $body['transactions'][0];
        $out['transaction_code'] = $t['transaction_code'] ?? null;
        $out['transaction_id']   = $t['id'] ?? $out['transaction_id'];
    }
    wallet_log('info', 'Checkout status polled', ['status' => $out['status']]);
    echo json_encode($out);
    exit;
}

sumup_wallet_error('Unknown action.');
?>