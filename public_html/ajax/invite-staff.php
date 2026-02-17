<?php
include('../includes/setup.php');

$error = false;

$email = strip_tags(mysqli_real_escape_string($myg_db, $_REQUEST["email"]));
$biz_id = strip_tags(mysqli_real_escape_string($myg_db, $_REQUEST["biz_id"]));

if ($email!='' && $biz_id!=''):
	$check = mysqli_query($myg_db, "select `id`, `name` from `myg_gratuitees` where `email` = '".$email."'") or die(mysqli_error($myg_db));
  	$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select * from `myg_businesses` where `id` = '".$biz_id."'"));
	if (mysqli_num_rows($check)>0):
		$to = mysqli_fetch_assoc($check);
		send_email($email, $biz["name"]." has invited you to add your role to MyGratuity", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
    	<p>Hi ".$to["name"].",</p>
		<p>".me('name')." ".me('surname')." at ".$biz["name"]." has invited you to add your role at ".$biz["name"]." to your MyGratuity account.</p>
		<p>Sign up today and start receiving your tips into your bank account.</p>
		<p>Log on to your account to add a new role in your profile section. You can easily search for ".$biz["name"]." when you are adding your new role. </p>
		<p>Click the button to sign in and create your new role.</p>
		<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."my-account?section=current-jobs#profile'>LOG IN NOW</a></p>
		<p>You can also speak to your employer about how MyGratuity is used at ".$biz["name"].".</p>
		<p>Start receiving additional tips from your new role today.</p>
		<p>We look forward to supporting you further.</p>
		<p>The MyGratuity Team</p>");
	else:
		send_email($email, $biz["name"]." has invited you to join MyGratuity", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
    	<p>Hi,</p>
		<p>".me('name')." ".me('surname')." at ".$biz["name"]." has invited you to join MyGratuity.</p>
		<p>Sign up today and start receiving your tips into your bank account.</p>
		<p>Ready to sign up? Simply click the sign-up button below:</p>
        <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."signup'>SIGN UP NOW</a></p>
		<p>Want to know more? No problem we have a website with more details to help you get started.</p>
		<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."become-a-gratuitee'>FIND OUT MORE</a></p>
		<p>You can also talk to your employer on how MyGratuity is used at ".$biz["name"].".</p>
		<p>We look forward to welcoming you and seeing your tips start rolling in</p>
		<p>The MyGratuity Team</p>");
	endif;
endif;

$return["error"] = $error;

echo json_encode($return);
?>