<?php
include('../includes/setup.php');

if (isset($_REQUEST["job_id"])): $job_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["job_id"]))); else: $job_id = ''; endif;
if (isset($_REQUEST["biz_id"])): $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["biz_id"]))); else: $biz_id = ''; endif;
if (isset($_REQUEST["all_staff"])): $all_staff = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["all_staff"]))); else: $all_staff = ''; endif;

echo $job_id.", ".$biz_id.", ".$all_staff;

if ($job_id!='' && $biz_id!='' && $all_staff!='') {
    $all_staff = ($all_staff=='true' ? '1' : '0');
	echo "update `myg_jobs` set `all_staff_included` = '".$all_staff."' where `business_id` = '".$biz_id."' and `id` = '".$job_id."'";
	mysqli_query($myg_db, "update `myg_jobs` set `all_staff_included` = '".$all_staff."' where `business_id` = '".$biz_id."' and `id` = '".$job_id."'");
}
?>