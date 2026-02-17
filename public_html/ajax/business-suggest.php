<?php
include('../includes/setup.php');

if (isset($_REQUEST["keyword"])): $keyword = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["keyword"]))); else: $keyword = ''; endif;
if (isset($_REQUEST["search"])): $search = $_REQUEST["search"]; else: $search = false; endif;

$results = array();
$exclude = '';
$i=0;
if ($keyword!=''):
	if ($search=='true'):
		$businesses = mysqli_query($myg_db, "select B.id, B.name, B.town, B.postal_code 
		from `myg_businesses` B, `myg_jobs` J, `myg_gratuitees` G 
		where B.name like '".$keyword."%' and J.business_id = B.id and J.gratuitee_id = G.id and G.disabled = '0' and J.status='Enabled' and G.bank_account_number != '' and G.username!='' and J.ceased = '0' and B.lat!='' and B.long!=''
		group by B.id order by B.name asc limit 10") or die(mysqli_error($myg_db));
	else:
		$businesses = mysqli_query($myg_db, "select `id`, `name`, `town`, `postal_code` from `myg_businesses` where `name` like '".$keyword."%' and `lat`!='' and `long`!='' order by `name` asc limit 10") or die(mysqli_error($myg_db));
	endif;
	while ($biz = mysqli_fetch_assoc($businesses)):
		$results[$i] = '<li data-id="'.$biz["id"].'" data-postcode="'.trim(stripslashes($biz["postal_code"])).'" data-town="'.trim(stripslashes($biz["town"])).'">'.trim(stripslashes($biz["name"])).'</li>';
		if ($i!=0): $exclude .= ','; endif;
		$exclude .= $biz["id"];
		$i++;
	endwhile;
	
	if ($i<10):
		$limit = 10 - $i;
		if ($search=='true'):
			$query = "select B.id, B.name, B.town, B.postal_code 
			from `myg_businesses` B, `myg_jobs` J, `myg_gratuitees` G 
			where B.name like '%".$keyword."%' and J.business_id = B.id and J.gratuitee_id = G.id and G.disabled = '0' and G.bank_account_number != '' and G.username!='' and J.ceased = '0' and B.lat!='' and B.long!='' ";
			if ($exclude!=''): $query .= "and B.id not in (".$exclude.")"; endif;
			$query .= "group by B.id order by B.name asc limit ".$limit;
			$businesses = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
		else:
			$query = "select `id`, `name`, `town`, `postal_code` from `myg_businesses` where ";
			if ($exclude!=''): $query .= "`id` not in (".$exclude.") and "; endif;
			$query .= "`name` like '%".$keyword."%' and `lat`!='' and `long`!='' order by `name` asc limit ".$limit;
			$businesses = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
		endif;
		while ($biz = mysqli_fetch_assoc($businesses)):
			$results[$i] = '<li data-id="'.$biz["id"].'" data-postcode="'.trim(stripslashes($biz["postal_code"])).'" data-town="'.trim(stripslashes($biz["town"])).'">'.trim(stripslashes($biz["name"])).'</li>';
			$i++;
		endwhile;
    endif;
        
    foreach($results as $res):
		echo $res;
	endforeach;

    echo '<li>Not in the list? <a class="add-new" href="#">Add New</a></li>';
endif;


?>
