<?php
define('SITE_URL', 'https://www.mygratuity.co.uk/');
define('SITE_PATH', $_SERVER['DOCUMENT_ROOT']."/");
define('GOOGLE_API_KEY', 'AIzaSyB9lnyYeM2uET3FGTRh2-8NkKuhiadih7o');
define('APPLE_PAY_DOMAIN', 'www.mygratuity.co.uk');



// SumUp (card + Google Pay / Apple Pay)
define('SUMUP_API_BASE', 'https://api.sumup.com');
define('SUMUP_APP_ID', 'cc_classic_0VuLp4k1zLzbytGjT0e2MaHrLDxyU');
define('SUMUP_APP_SECRET', 'cc_sk_classic_nVAzue1HycdY9pCwwO0eENY4Ly8DoDLq5gEsJYAU3MU2vnYG2V');
define('SUMUP_MERCHANT_CODE', 'MKGRFR9P');
define('SUMUP_MERCHANT_NAME', 'mygratuity');

// Pay page (Google Pay / Apple Pay)
define('PAY_GOOGLE_MERCHANT_ID', 'BCR2DN5TR2JJJM2C');
define('PAY_GOOGLE_ENV', 'PRODUCTION');


$servername = "localhost";
$db_username = "u4zhkgc5dzfkc";
$database = "db2xil66xewhz8";
$db_password = "kve4borlkjco";

// Create connection
if (!isset($myg_db)):
	//echo "Connection";
	$myg_db = mysqli_connect($servername, $db_username, $db_password, $database) or die("Connection failed: " . mysqli_error());
	//$conndb = mysqli_select_db($database,$conn) or die("Could not connect to database");
	mysqli_query($myg_db,"SET NAMES UTF8");
endif;

session_start();

include(SITE_PATH."includes/functions.php");

/* Disable Gratuitees after 8 weeks of inactivity */
$now = time();
$period = $now - 60 * 60 * 24 * 7 * 8; // 8 weeks ago
$period_datetime = date('Y-m-d H:i:s', $period); // Convert Unix timestamp to MySQL DATETIME format

$query = "
    SELECT `email`, `name`
    FROM `myg_gratuitees`
    WHERE (
        (`last_login` < '$period_datetime' AND `last_login` IS NOT NULL)
        AND (`last_activity` < '$period_datetime' AND `last_activity` IS NOT NULL)
    )
    AND `disabled` = '0'
    AND `never_disable` != '1'
";

$disabled = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));

while ($dis = mysqli_fetch_assoc($disabled)) {
    send_email($dis["email"], "MyGratuity Account Deactivated", "
        <p><a href='" . SITE_URL . "'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
        <p>Hi " . $dis["name"] . "!</p>
        <p>We haven't seen you for a while and have noticed that you have not received any Gratuity lately either.</p>
        <p>We hope you haven't left us but we have deactivated your account in case you are no longer using us.</p>
        <p>Still want to be part of the action? No problem just drop us a note at <a href='mailto:support@mygratuity.co.uk'>support@mygratuity.co.uk</a> and we will reinstate it for you*.</p>
        <p>Best wishes</p>
        <p>The MyGratuity Team</p>
        <small>* we reserve the right not to reinstate an account at any time</small>
    ");
}

$update_query = "
    UPDATE `myg_gratuitees`
    SET `disabled` = '1'
    WHERE (
        (`last_login` < '$period_datetime' AND `last_login` IS NOT NULL)
        AND (`last_activity` < '$period_datetime' AND `last_activity` IS NOT NULL)
    )
    AND `disabled` = '0'
    AND `never_disable` != '1'
";

mysqli_query($myg_db, $update_query) or die(mysqli_error($myg_db));
?>
