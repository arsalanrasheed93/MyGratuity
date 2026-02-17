<?php
include('../includes/setup.php');

if (isset($_REQUEST["res_id"])): 
	$res_id = mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["res_id"]));
	$res = mysqli_fetch_assoc(mysqli_query($myg_db, "select `image`, `file` from `myg_resources` where `id` = '".$res_id."'"));
	$image = SITE_PATH."/content/resources/".$res['image'];
	if (file_exists($image)): unlink($image); endif;
	$file = SITE_PATH."/content/resources/".$res['file'];
	if (file_exists($file)): unlink($file); endif;
	$save = mysqli_query($myg_db, "delete from `myg_resources` where `id` = '".$res_id."'") or die(mysqli_error($myg_db));
else:
	echo 'no res id';
endif;
?>