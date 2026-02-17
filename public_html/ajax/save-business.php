<?php
include('../includes/setup.php');

$query = "";
$error = false;

$biz_id = strip_tags(mysqli_real_escape_string($myg_db, $_REQUEST["id"]));

if (isset($_REQUEST["name"])): $name = strip_tags($_REQUEST["name"]); $query .= "`name` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["name"]))."',"; endif;
if (isset($_REQUEST["contact_email"])): $contact_email = strip_tags($_REQUEST["contact_email"]); $query .= "`contact_email` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["contact_email"]))."',"; endif;
if (isset($_REQUEST["contact_phone"])): $contact_phone = strip_tags($_REQUEST["contact_phone"]); $query .= "`contact_phone` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["contact_phone"]))."',"; endif;
if (isset($_REQUEST["address_line_1"])): $address_line_1 = strip_tags($_REQUEST["address_line_1"]); $query .= "`address_line_1` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["address_line_1"]))."',"; endif;
if (isset($_REQUEST["address_line_2"])): $address_line_2 = strip_tags($_REQUEST["address_line_2"]); $query .= "`address_line_2` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["address_line_2"]))."',"; endif;
if (isset($_REQUEST["town"])): $town = strip_tags($_REQUEST["town"]); $query .= "`town` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["town"]))."',"; endif;
if (isset($_REQUEST["postal_code"])): $postal_code = strip_tags($_REQUEST["postal_code"]); $query .= "`postal_code` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["postal_code"]))."',"; endif;

$location = get_lat_long($address_line_1." ".$address_line_2." ".$town." ".$postcode." UK");
$loc = explode(',', $location);
$lat = trim($loc[0]);
$long = trim($loc[1]);

if ($query!='' && !$error):
	$query = "update `myg_businesses` set ".$query." `location` = '".$location."', `lat` = '".$lat."', `long` = '".$long."' where `id` = '".$biz_id."'";
	$save = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
endif;

$return["error"] = $error;

echo json_encode($return);
?>