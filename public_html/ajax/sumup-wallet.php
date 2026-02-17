<?php
include('../includes/setup.php');

header('Content-Type: application/json');

function sumup_wallet_error($message, $status = 400) {
	http_response_code($status);
	echo json_encode(['ok' => false, 'message' => $message]);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	sumup_wallet_error('Invalid request method.', 405);
}

$action = $_POST['action'] ?? '';
$checkoutId = trim($_POST['checkout_id'] ?? '');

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
	curl_close($ch);
	return [$httpCode, json_decode($response, true), $response];
}

try {
	$token = sumup_get_access_token();
} catch (Exception $e) {
	sumup_wallet_error('SumUp authentication failed: ' . $e->getMessage(), 500);
}

if ($action === 'apple_pay_session') {
	$validationUrl = trim($_POST['validation_url'] ?? '');
	$context = trim($_POST['context'] ?? '');
	if ($validationUrl === '' || $context === '') {
		sumup_wallet_error('Missing validation_url or context for Apple Pay session.');
	}

	$payload = [
		'target'  => $validationUrl,
		'context' => $context
	];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId . '/apple-pay-session', $token, $payload);

	if ($code < 200 || $code >= 300) {
		sumup_wallet_error('Apple Pay merchant validation failed.', $code >= 200 ? $code : 500);
	}

	header('Content-Type: application/json');
	echo $raw !== '' ? $raw : json_encode($body);
	exit;
}

if ($action === 'process_apple_pay') {
	$applePayRaw = $_POST['apple_pay'] ?? '';
	$applePayToken = is_string($applePayRaw) ? json_decode($applePayRaw, true) : $applePayRaw;
	if (!$applePayToken) {
		sumup_wallet_error('Missing Apple Pay payload.');
	}

	list($code, $checkout) = sumup_api_request('GET', '/v0.1/checkouts/' . $checkoutId, $token);
	if ($code < 200 || $code >= 300 || !$checkout) {
		sumup_wallet_error('Unable to fetch checkout.', $code >= 200 ? $code : 500);
	}

	$payload = [
		'payment_type' => 'apple_pay',
		'id'           => $checkoutId,
		'amount'       => (float) $checkout['amount'],
		'currency'     => $checkout['currency'] ?? 'GBP',
		'apple_pay'    => [ 'token' => $applePayToken ]
	];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId, $token, $payload);

	if ($code < 200 || $code >= 300) {
		sumup_wallet_error('Apple Pay processing failed.', $code);
	}

	$out = [
		'id'               => $checkoutId,
		'status'           => $body['status'] ?? null,
		'transaction_code' => $body['transaction_code'] ?? null,
		'transaction_id'   => $body['transaction_id'] ?? null
	];
	if (empty($out['transaction_code']) && !empty($body['transactions'][0])) {
		$t = $body['transactions'][0];
		$out['transaction_code'] = $t['transaction_code'] ?? null;
		$out['transaction_id']   = $t['id'] ?? $out['transaction_id'];
	}

	echo json_encode(['ok' => true, 'response' => $out]);
	exit;
}

if ($action === 'process_google_pay') {
	$googlePayRaw = $_POST['google_pay'] ?? '';
	$googlePay = is_string($googlePayRaw) ? json_decode($googlePayRaw, true) : $googlePayRaw;
	if (!$googlePay) {
		sumup_wallet_error('Missing Google Pay payload.');
	}

	list($code, $checkout) = sumup_api_request('GET', '/v0.1/checkouts/' . $checkoutId, $token);
	if ($code < 200 || $code >= 300 || !$checkout) {
		sumup_wallet_error('Unable to fetch checkout.', $code >= 200 ? $code : 500);
	}

	$payload = [
		'payment_type' => 'google_pay',
		'id'          => $checkoutId,
		'amount'      => (float) $checkout['amount'],
		'currency'    => $checkout['currency'] ?? 'GBP',
		'google_pay'  => $googlePay
	];

	list($code, $body, $raw) = sumup_api_request('PUT', '/v0.1/checkouts/' . $checkoutId, $token, $payload);

	if ($code < 200 || $code >= 300) {
		sumup_wallet_error('Google Pay processing failed.', $code);
	}

	$out = [
		'id'               => $checkoutId,
		'status'           => $body['status'] ?? null,
		'transaction_code' => $body['transaction_code'] ?? null,
		'transaction_id'   => $body['transaction_id'] ?? null
	];
	if (empty($out['transaction_code']) && !empty($body['transactions'][0])) {
		$t = $body['transactions'][0];
		$out['transaction_code'] = $t['transaction_code'] ?? null;
		$out['transaction_id']   = $t['id'] ?? $out['transaction_id'];
	}

	echo json_encode(['ok' => true, 'response' => $out]);
	exit;
}

sumup_wallet_error('Unknown action.');
?>
