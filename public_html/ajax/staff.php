<?php
include('../includes/setup.php');

if (isset($_REQUEST["biz_id"])): $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["biz_id"]))); else: $biz_id = ''; endif;
if (isset($_REQUEST["orderby"])): $orderby = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["orderby"]))); else: $orderby = 'G.nickname'; endif;
if (isset($_REQUEST["order"])): $order = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["order"]))); else: $order = 'desc'; endif;

$staff = mysqli_query($myg_db, "select G.id, J.id as `job_id`, G.nickname, G.name, G.surname, G.profile_photo, G.email, J.position, J.all_staff_included, J.status, J.is_business_admin, J.gratuitee_id
from `myg_gratuitees` G, `myg_jobs` J
where G.id = J.gratuitee_id and J.business_id = '".$biz_id."' and J.ceased = '0' order by ".$orderby." ".$order."");

$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `approve_staff` from `myg_businesses` where `id` = '".$biz_id."'"));

while ($st = mysqli_fetch_assoc($staff)):
echo '<div class="grid-item d-flex pt-3 pb-2 px-0 border-top rounded-0">
    <div>
    <span class="profile-image" style="background:url(\''.profile_photo($st["profile_photo"]).'\')"></span>
    </div>
    <div>
    <h4>'.$st["nickname"].'</h4>
    <p><strong>'.$st["name"].' '.$st["surname"].' - '.$st["position"].'</strong></p>
    </div>
    <div class="ms-auto d-flex">';
      if ($st["gratuitee_id"]!=me('id')):
      echo '<div class="admin-setting-container me-4">
          <select class="form-select admin-setting" name="admin_'.$st["job_id"].'" id="admin-setting-'.$st["job_id"].'">
          <option value="1"'.($st["is_business_admin"]=='1' ? ' selected="selected"' : '').'>Admin</option>
          <option value="0"'.($st["is_business_admin"]=='0' ? ' selected="selected"' : '').'>Staff</option>
          </select>
      </div>';
      endif;
	  echo '<div class="status me-4">
			<select class="form-select status-change" name="status_'.$st["job_id"].'" id="status-'.$st["job_id"].'">
			<option'.($st["status"]=='Disabled' ? ' selected="selected"' : '').'>Disabled</option>
      <option'.($st["status"]=='Blocked' ? ' selected="selected"' : '').'>Blocked</option>
			<option'.($st["status"]=='Enabled' ? ' selected="selected"' : '').'>Enabled</option>
			'.($biz["approve_staff"] ? '<option'.($st["status"]=='Approve' ? ' selected="selected"' : '').'>Approve</option>' : '').'
			</select>
		</div>
		<div class="form-check form-switch all-staff-container">
			<input name="all_staff_'.$st["job_id"].'" class="form-check-input all-staff" type="checkbox" role="switch" id="all-staff-'.$st["job_id"].'"'.($st["all_staff_included"] ? ' checked' : '').'>
			<label class="form-check-label" for="all-staff-'.$st["job_id"].'">All Staff</label>
		</div>
    </div>
</div>';
$i++;
endwhile;
?>