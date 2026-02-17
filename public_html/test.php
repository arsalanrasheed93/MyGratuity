<?php 
include('includes/setup.php');
error_reporting(E_ALL);



/*$email = 'demircanbora@gmail.com';
$name = 'Bora';
$hash = md5($email.'6386bf2a79d6f53b441b15166c5c87bc');

send_email($email, "Verify your MyGratuity Account", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
		<p>Hi ".$name.",</p>
		<p>Great News! You are almost signed up for MyGratuity.</p>
		<p>We just need you to confirm that its actually you signing up. Simply click the button below to confirm finish setting up your account.</p>
		<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."verify?email=".$email."&hash=".$hash."'>Verify your account now</a></p>
		<p>Once your account is live you will be able to start receiving Gratuity from your customers right away so click the button now.</p>
		<p>Looking forward to having you on board</p>
		<p>The MyGratuity Team</p>");*/
		
/*require_once('vendor/autoload.php');
require_once('vendor/sumup/sumup-ecom-php-sdk/src/SumUp/SumUp.php');

try {
    $sumup = new \SumUp\SumUp([
        'app_id'     => 'cc_classic_0CADE7o7UwlFddfe2VsTIwXgBH5p4',
        'app_secret' => 'cc_sk_classic_s01hbEN2utB7ZAGkYxBD3Hz5yCIKHfZJAcG1rS9UG2g8kZJVFL',
        'grant_type' => 'client_credentials'
    ]);

    $checkoutService = $sumup->getCheckoutService();
    $checkoutResponse = $checkoutService->create(10, 'GBP', 'CO12345679', 'nathan_j_abbott-test@sumup.com', 'Gratuity Payment Test');
    $checkoutId = $checkoutResponse->getBody()->id;
//  pass the $chekoutId to the front-end to be processed
} catch (\SumUp\Exceptions\SumUpAuthenticationException $e) {
    echo 'Authentication error: ' . $e->getMessage();
} catch (\SumUp\Exceptions\SumUpResponseException $e) {
    echo 'Response error: ' . $e->getMessage();
} catch(\SumUp\Exceptions\SumUpSDKException $e) {
    echo 'SumUp SDK error: ' . $e->getMessage();
}

echo (isset($checkoutId) ? $checkoutId : '');*/
?>