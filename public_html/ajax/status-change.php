<?php
include('../includes/setup.php');

if (isset($_REQUEST["job_id"])): $job_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["job_id"]))); else: $job_id = ''; endif;
if (isset($_REQUEST["biz_id"])): $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["biz_id"]))); else: $biz_id = ''; endif;
if (isset($_REQUEST["status"])): $status = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["status"]))); else: $status = ''; endif;

echo $job_id.", ".$biz_id.", ".$status;

if ($job_id!='' && $biz_id!='' && $status!='') {
	$query = '';
	if ($status=='Enabled'):
		$query = ", `all_staff_included` = '1'";
	endif;
	mysqli_query($myg_db, "update `myg_jobs` set `status` = '".$status."'".$query." where `business_id` = '".$biz_id."' and `id` = '".$job_id."'");
}
?>