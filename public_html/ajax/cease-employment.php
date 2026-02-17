<?php
include('../includes/setup.php');

if (isset($_REQUEST["job_id"])): 
	$job_id = strip_tags($_REQUEST["job_id"]);
	$blocked = mysqli_num_rows(mysqli_query($myg_db, "select `status` from `myg_jobs` where `id` = '".$job_id."' and `status` = 'Blocked' order by `id` desc  limit 1"));
	$status = "";
	if ($blocked>0):
		$status = ", `status` = 'Disabled'";
	endif;
	$save = mysqli_query($myg_db, "update `myg_jobs` set `ceased` = '1'".$status." where `id` = '".$job_id."'") or die(mysqli_error($myg_db));
else:
	echo 'no job id';
endif;
?>