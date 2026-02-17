<?php
include('../includes/setup.php');

$error = $business_name_error = $business_error = false;
$business_name_message = $business_message = '';

if (isset($_REQUEST["position"])): $position = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["position"]))); else: $position = ''; endif;
if (isset($_REQUEST["business"])): $business = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business"]))); else: $business = ''; endif;
if (isset($_REQUEST["business_id"])): $business_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business_id"]))); endif;
if (isset($_REQUEST["business_name"])): $business_name = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business_name"]))); else: $business_name = ''; endif;
if (isset($_REQUEST["business_address_1"])): $business_address_1 = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business_address_1"]))); else: $business_address_1 = ''; endif;
if (isset($_REQUEST["business_address_2"])): $business_address_2 = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business_address_2"]))); else: $business_address_2 = ''; endif;
if (isset($_REQUEST["town"])): $town = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["town"]))); else: $town = ''; endif;
if (isset($_REQUEST["postcode"])): $postcode = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["postcode"]))); else: $postcode = ''; endif;
if (isset($_REQUEST["type_of_work_1"])): $type_of_work_1 = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["type_of_work_1"]))); else: $type_of_work_1 = ''; endif;
if (isset($_REQUEST["type_of_work_2"])): $type_of_work_2 = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["type_of_work_2"]))); else: $type_of_work_2 = ''; endif;

$new_business = false;
if ($business==''):
	$location = get_lat_long($business_address_1." ".$business_address_2." ".$town." ".$postcode." UK");
	$loc = explode(',', $location);
	$lat = trim($loc[0]);
	$long = trim($loc[1]);
	$slug = seoUrl($business_name."-".$town);
	$check = mysqli_query($myg_db, "select `id` from `myg_businesses` where `slug` = '".$slug."'") or die(mysqli_error($myg_db));
	if (mysqli_num_rows($check)>0):
		$error = true;
		$business_name_error = true;
		$business_name_message = "This business / venue already exists.";
	else:
		$business = mysqli_query($myg_db, "insert into `myg_businesses` 
		(`name`,`location`,`slug`,`lat`,`long`,`address_line_1`,`address_line_2`,`town`,`postal_code`,`type_of_work_1`,`type_of_work_2`) 
		values ('".$business_name."','".$location."','".$slug."','".$lat."','".$long."','".$business_address_1."','".$business_address_2."','".$town."','".$postcode."','".$type_of_work_1."','".$type_of_work_2."')") or die(mysqli_error($myg_db));
		$business = mysqli_insert_id($myg_db);
		$new_business = true;
	endif;
else:
	$check = mysqli_query($myg_db, "select `id` from `myg_businesses` where `name` = '".$business."' and `id` = '".$business_id."' order by `id` desc limit 1") or die(mysqli_error($myg_db));
	if (mysqli_num_rows($check)<1):
		$error = true;
		$business_error = true;
		$business_message = "This business / venue does not exist in our database, please add details below:";
	else:
		$biz = mysqli_fetch_assoc($check);
		$business = $biz["id"];
	endif;
endif;

$check = mysqli_query($myg_db, "select `status` from `myg_jobs` where `business_id` = '".$business."' and `gratuitee_id` = '".me('id')."' and (`status` = 'Blocked' or (`status` = 'Disabled' and `ceased` = '1'))");
if (mysqli_num_rows($check)>0):
	$error = true;
	$business_error = true;
	$business_message = "You have been blocked from adding yourself to this business.";
endif;

$save = false;
if (!$error):
	$status = 'Enabled';
	$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name`, `approve_staff` from `myg_businesses` where `id` = '".$business."'"));
	if ($new_business): 
		$admin = '1'; 
	else: 
		$admin = '0'; 
		if ($biz["approve_staff"]=='1'): 
            $status = 'Approve'; 
            $admins = mysqli_query($myg_db, "select G.email, G.name from `myg_gratuitees` G, `myg_jobs` J where G.id = J.gratuitee_id and J.business_id = '".$business."' and J.is_business_admin = '1' and J.status = 'Enabled'") or die(mysqli_error($myg_db));
            while ($adm = mysqli_fetch_assoc($admins)):
				send_email($adm["email"], me('nickname')." has requested approval to join your business", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
				<p>Hi ".$adm["name"].",</p>
				<p>".me('nickname')." has added a role at ".$biz["name"]." that requires your approval.</p>
				<p>Click the button below to log into your account and enable ".me("name")." to join your business account.</p>
				<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."my-account?venue=".$business."&section=staff#business-admin'>Log in now</a></p>
				<p>If ".me('nickname')."  does not work for your business then you can also block them so they cannot be connected to your business.</p>
				<p>Best wishes</p>
				<p>The MyGratuity Team</p>");
            endwhile;
        endif;
	endif;
	$save = mysqli_query($myg_db, "insert into `myg_jobs` 
	(`position`,`business_id`,`gratuitee_id`, `is_business_admin`, `status`) 
	values ('".$position."','".$business."','".me('id')."', '".$admin."', '".$status."')") or die(mysqli_error($myg_db));
endif;

if ($save):
    $return["id"] = mysqli_insert_id($myg_db);
    $return["biz_name"] = $biz["name"];
	$return["status"] = $biz["status"];
else:
	$return["error"] = true;
	$return["business_name_error"] = $business_name_error;
	$return["business_name_message"] = $business_name_message;
	$return["business_error"] = $business_error;
	$return["business_message"] = $business_message;
endif;

echo json_encode($return);
?>