<?php
include('../includes/setup.php');

if (isset($_REQUEST["tipping"])): $tipping = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["tipping"]))); else: $tipping = ''; endif;
if (isset($_REQUEST["biz_id"])): $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["biz_id"]))); else: $biz_id = ''; endif;
$checked = ($_REQUEST["checked"]=='true' ? '1' : '0');

echo $tipping.", ".$biz_id.", ".$checked;

if ($tipping!='' && $biz_id!='') {
	echo "update `myg_businesses` set `".$tipping."` = '".$checked."' where `id` = '".$biz_id."'";
	mysqli_query($myg_db, "update `myg_businesses` set `".$tipping."` = '".$checked."' where `id` = '".$biz_id."'");
}
?>