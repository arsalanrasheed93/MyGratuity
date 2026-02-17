<?php
include('../includes/setup.php');

if (isset($_REQUEST["job_id"])): $job_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["job_id"]))); else: $job_id = ''; endif;
if (isset($_REQUEST["biz_id"])): $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["biz_id"]))); else: $biz_id = ''; endif;
if (isset($_REQUEST["admin"])): $admin = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["admin"]))); else: $admin = ''; endif;

echo $job_id.", ".$biz_id.", ".$admin;

if ($job_id!='' && $biz_id!='' && $admin!='') {
	echo "update `myg_jobs` set `is_business_admin` = '".$admin."' where `business_id` = '".$biz_id."' and `id` = '".$job_id."'";
	mysqli_query($myg_db, "update `myg_jobs` set `is_business_admin` = '".$admin."' where `business_id` = '".$biz_id."' and `id` = '".$job_id."'");
}
?>