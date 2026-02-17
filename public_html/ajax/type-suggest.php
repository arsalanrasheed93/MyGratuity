<?php
include('../includes/setup.php');

if (isset($_REQUEST["keyword"])): $keyword = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["keyword"]))); else: $keyword = ''; endif;

if ($keyword!='') {
	$types = mysqli_query($myg_db, "select `type` from `myg_resources` where `type` LIKE '%".$keyword."%' group by `type` asc limit 10") or die(mysqli_error($myg_db));
	while ($typ = mysqli_fetch_assoc($types)):
		echo '<li>'.$typ["type"].'</li>';
	endwhile;
}
?>