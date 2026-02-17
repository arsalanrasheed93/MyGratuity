<?php
include('../includes/setup.php');

if (isset($_REQUEST["gratuitee"])): $gratuitee = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["gratuitee"]))); else: $gratuitee = ''; endif;
if (isset($_REQUEST["business"])): $business = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["business"]))); else: $business = ''; endif;
if (isset($_REQUEST["location"])): $location = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["location"]))); else: $location = ''; endif;
if (isset($_REQUEST["bounds"])): $bounds = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["bounds"]))); else: $bounds = ''; endif;
if (isset($_REQUEST["refresh"])): $refresh = strip_tags(trim($_REQUEST["refresh"])); else: $refresh = false; endif;
if (isset($_REQUEST["search_area"])): $search_area = strip_tags(trim($_REQUEST["search_area"])); else: $search_area = false; endif;

$return = array();
$return["html"] = $loc_query = '';
$return["map"] = array();

$limit = " limit 30";

if ($bounds !=''):
    $bounds = explode(',', str_replace(array('(', ')'), array('',''), $bounds));
    $lat_from = $bounds[0];
    $lat_to = $bounds[2];
    $long_from = $bounds[1];
    $long_to = $bounds[3];

    if (($gratuitee=='' && $business=='') || $refresh):
      $loc_query .= "and B.lat < ".$lat_to." and B.lat > ".$lat_from." and B.long < ".$long_to." and B.long > ".$long_from." ";
    endif;
elseif ($location!=''):
	  $loc_query .= "and ((B.address_line_1 LIKE '%".$location."%' or B.address_line_2 LIKE '%".$location."%' or B.town LIKE '%".$location."%' or B.postal_code LIKE '%".$location."%') ";
    if ($search_area):
        $bounds = explode(',', str_replace(array('(', ')'), array('',''), $bounds));
        $lat_from = $bounds[0];
        $lat_to = $bounds[2];
        $long_from = $bounds[1];
        $long_to = $bounds[3];

        $loc_query .= "or (B.lat < ".$lat_to." and B.lat > ".$lat_from." and B.long < ".$long_to." and B.long > ".$long_from.")) ";
    else:
        $loc_query .= ")";
    endif;
endif;

if ($gratuitee!=''):
    $gra = explode(' ', $gratuitee);
    $surname = end($gra);
    $surname_query = "";
    if (count($gra)<2): 
        $name = $surname;
    else:
        $name = str_replace(' '.$surname, '', $gratuitee);
        $surname_query = " and G.surname LIKE '%".$surname."%'";
    endif;
    $gra_name = "and (G.id = '".$gratuitee."' or G.nickname LIKE '%".$gratuitee."%' or G.name LIKE '%".$gratuitee."%' or G.surname LIKE '%".$gratuitee."%' or (G.name LIKE '%".$name."%'".$surname_query.")) "; 
endif;

if ($business!=''):
    $biz_name = "and (J.business_id = '".$business."' or B.slug = '".$business."' or B.name LIKE '%".$business."%') ";
endif;

$query = "select B.name, B.slug, B.town, B.id, B.lat, B.long, B.address_line_1, B.address_line_2, B.postal_code, B.personal_tipping, B.all_staff_tipping, B.all_staff_photo, B.all_staff_statement
from `myg_gratuitees` G, `myg_jobs` J, `myg_businesses` B
where G.id = J.gratuitee_id and B.id = J.business_id and J.ceased = '0' and J.status = 'Enabled' and G.disabled = '0' and G.username!='' and G.bank_account_number != '' and B.lat!='' and B.long!='' 
".$gra_name."
".$biz_name."
".$loc_query." 
group by B.id order by rand()".$limit;

$businesses = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));

if (mysqli_num_rows($businesses)<1):
  if ($location!=''):
    $lat_long = explode(",", $location);
    $lat = trim(isset($lat_long[0]) ? $lat_long[0] : '');
    $long = trim(isset($lat_long[1]) ? $lat_long[1] : '');

    if ((is_numeric($lat)) and (is_numeric($long))):
      $lat_long = $location;
    else:
      $my_location = getLocationInfoByIp();
      $my_country = $my_location["country"];
      if ($my_country!='UK'): $my_country = 'UK'; endif;
    
      $location = $location.' '.$my_country;
      $lat_long = get_lat_long($location);
    endif;

    if ($lat_long==','):
        $lat_long = $location;
    endif;
    if ($lat_long!=','):
        $loc = explode(',', $lat_long);
        
        $lat = floatval(trim($loc[0]));
        $distance = 0.01;
        $lat_u = $lat + $distance;
        $lat_l = $lat - $distance;
        $long = floatval(trim($loc[1]));
        $long_u = $long + $distance;
        $long_l = $long - $distance;
        if ($location!=''):
            $limit = " limit 100";
            $loc_query = "and B.lat < ".$lat_u." and B.lat > ".$lat_l." and B.long < ".$long_u." and B.long > ".$long_l."";
        endif;
    else:
        $loc_query = "and 1=2";
    endif;
    $query = "select B.name, B.slug, B.town, B.id, B.lat, B.long, B.address_line_1, B.address_line_2, B.postal_code, B.personal_tipping, B.all_staff_tipping, B.all_staff_photo, B.all_staff_statement
    from `myg_gratuitees` G, `myg_jobs` J, `myg_businesses` B
    where G.id = J.gratuitee_id and B.id = J.business_id and J.ceased = '0' and J.status = 'Enabled' and G.disabled = '0' and G.username!='' and G.bank_account_number != '' and B.lat!='' and B.long!='' 
    ".$gra_name."
    ".$biz_name."
    ".$loc_query." 
    group by B.id order by rand()".$limit;
    $businesses = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));

    if (mysqli_num_rows($businesses)<1):
      $distance = 0.055;
      $lat_u = $lat + $distance;
      $lat_l = $lat - $distance;
      $long_u = $long + $distance;
      $long_l = $long - $distance;
      if ($location!=''):
          $limit = " limit 100";
          $loc_query = "and B.lat < ".$lat_u." and B.lat > ".$lat_l." and B.long < ".$long_u." and B.long > ".$long_l."";
      endif;
      $query = "select B.name, B.slug, B.town, B.id, B.lat, B.long, B.address_line_1, B.address_line_2, B.postal_code, B.personal_tipping, B.all_staff_tipping, B.all_staff_photo, B.all_staff_statement
      from `myg_gratuitees` G, `myg_jobs` J, `myg_businesses` B
      where G.id = J.gratuitee_id and B.id = J.business_id and J.ceased = '0' and J.status = 'Enabled' and G.disabled = '0' and G.username!='' and G.bank_account_number != '' and B.lat!='' and B.long!='' 
      ".$gra_name."
      ".$biz_name."
      ".$loc_query." 
      group by B.id order by rand()".$limit;
      $businesses = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
    endif;
  endif;
endif;

//echo $query;

$selected = $_GET["gratuitees"];
$sb = explode('-', $selected);
$selbiz = $sb[0];

if (mysqli_num_rows($businesses)>0):

  $return["html"] = '<h6 class="bg-success px-3 py-3 mb-0 border-bottom text-white">Expand a business or venue, select one or more Gratuitees and click on "Proceed to payment":</h6><div class="accordion accordion-flush" id="search-business">';

  $i=0;
  while ($biz = mysqli_fetch_assoc($businesses)):

    $return["map"][$i]["id"] = $biz["id"];
    $return["map"][$i]["lat"] = $biz["lat"];
    $return["map"][$i]["long"] = $biz["long"];
    $return["map"][$i]["name"] = $biz["name"];
    $return["map"][$i]["town"] = $biz["town"];
    $return["map"][$i]["address_line_1"] = $biz["address_line_1"];
    $return["map"][$i]["address_line_2"] = $biz["address_line_2"];
    $return["map"][$i]["postal_code"] = $biz["postal_code"];

    $return["html"] .= '<div class="accordion-item">
      <h2 class="accordion-header" id="business-'.$biz["id"].'">
        <button class="accordion-button'.(mysqli_num_rows($businesses)==1 || $selbiz==$biz["id"] ? '' : ($_GET["gratuitees"]!='' ? ' collapsed not-active' : ' collapsed')).'" type="button" data-bs-toggle="collapse" data-bs-target="#flush-'.$biz["id"].'" aria-expanded="false" aria-controls="flush-'.$biz["id"].'">
          <h4>'.trim(stripslashes($biz["name"])).'</h4>
          <p>'.trim(stripslashes($biz["address_line_1"])).' '.trim(stripslashes($biz["address_line_2"])).' '.trim(stripslashes($biz["town"])).' '.trim(stripslashes($biz["postal_code"])).'</p>
        </button>
      </h2>
      <div id="flush-'.$biz["id"].'" class="accordion-collapse collapse'.(mysqli_num_rows($businesses)==1  || $selbiz==$biz["id"] ? ' show' : '').'" aria-labelledby="business-'.$biz["id"].'" data-bs-parent="#search-business">
        <div class="accordion-body">
          <div class="flex-grid listing-grid grid-1">';
            if ($biz["all_staff_tipping"]!=0):
              $return["html"] .= '<div class="grid-item all-staff'.(strpos($selected, $biz["id"]."-all-staff") !== false ? ' selected' : '').'">
                <div class="row">
                  <div class="col-2">
                    <span class="profile-image" style="background:url(\''.profile_photo($biz["all_staff_photo"]).'\')"></span>
                  </div>
                  <div class="col-10">
                    <h4>All Staff</h4>
                    <p><strong>'.$job["position"].'</strong> at '.$biz["name"].' ('.$biz["town"].')</p>
                    <a class="all-staff-select" href="'.SITE_URL.'gratuitee/'.$biz["slug"].'">Proceed</a>';
                    if ($biz["all_staff_statement"]!=''):
                    $return["html"] .= '<a class="statement" href="#">Business Statement</a>
                    <small>'.nl2br($biz["all_staff_statement"]).'</small>';
                  endif;
                  $return["html"] .= '</div>
                </div>
              </div>';
            endif;
            if ($biz["personal_tipping"]!=0 && $biz["all_staff_tipping"]!=0):
              $return["html"] .= '<p>or select one or multiple employees to give gratuity to:</p>';
            endif;
            if ($biz["personal_tipping"]!=0):
            $jobs = mysqli_query($myg_db, "select G.id, G.nickname, G.profile_photo, G.personal_statement from
            `myg_gratuitees` G, `myg_jobs` J where
            J.gratuitee_id = G.id and J.ceased = '0' and G.disabled = '0' and J.status = 'Enabled' and J.business_id = '".$biz["id"]."'".$gra_name." group by G.id order by G.nickname asc");
            while ($job = mysqli_fetch_assoc($jobs)):
            $return["html"] .= '<div class="grid-item'.(strpos($selected, $biz["id"]."-".$job["id"]) !== false ? ' selected' : '').'">
              <div class="row">
                <div class="col-2">
                  <span class="profile-image" style="background:url(\''.profile_photo($job["profile_photo"]).'\')"></span>
                </div>
                <div class="col-10">
                  <h4>'.$job["nickname"].'</h4>';
                  $return["html"] .= '<p>';
                  $jobss = mysqli_query($myg_db, "select `position` from `myg_jobs` where `business_id` = '".$biz["id"]."' and `gratuitee_id` = '".$job["id"]."' and `ceased` = '0' and `status` = 'Enabled'") or die(mysqli_error($myg_db));
                  $j=0;
                  while ($jo = mysqli_fetch_assoc($jobss)):
                    if ($j!=0): $return["html"] .= ' & '; endif;
                    $j++;
                    $return["html"] .= '<strong>'.$jo["position"].'</strong>';
                  endwhile;
                  $return["html"] .= ' at '.$biz["name"].' ('.$biz["town"].')</p>';
                  $return["html"] .= '<input name="gratuitees[]" value="'.$biz["id"]."-".$job["id"].'" id="user-'.$biz["id"]."-".$job["id"].'" type="checkbox"'.(strpos($selected, $biz["id"]."-".$job["id"]) !== false ? ' checked="checked"' : '').' /><label for="user-'.$biz["id"]."-".$job["id"].'">Select</label>';
                  if ($job["personal_statement"]!=''):
                  $return["html"] .= '<a class="statement" href="#">Personal Statement</a>
                  <small>'.nl2br($job["personal_statement"]).'</small>';
                endif;
                $return["html"] .= '</div>
              </div>
            </div>';
            endwhile;
            endif;
            
          $return["html"] .= '</div>
        </div>
      </div>
    </div>';
    $i++;

  endwhile;
  $return["html"] .= '</div>';
endif;

echo json_encode($return); ?>