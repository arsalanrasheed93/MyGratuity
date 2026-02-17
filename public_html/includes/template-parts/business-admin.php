<?php
$venue = mysqli_real_escape_string($myg_db, strip_tags($_GET["venue"]));
?>

<h3>Business Admin</h3>
<small>Select the business venue to view and update business details from the dropdown below:</small>
<div id="business-dropdown row">
  <div class="col-lg-6">
    <select id="business-venue-change" class="form-select mt-3">
    <?php
    $biz_query = mysqli_query($myg_db, "select B.name, B.id from `myg_businesses` B, `myg_jobs` J where B.id = J.business_id and J.gratuitee_id = '".me('id')."' and J.is_business_admin = '1'");

	$i=0;
    while ($biz = mysqli_fetch_assoc($biz_query)):
      
      	echo '<option value="'.$biz["id"].'"'.($venue==$biz["id"] ? ' selected="selected"' : '').'>'.$biz["name"].'</option>';
		if ($i==0): $biz_id = $biz["id"]; endif;
		$i++;

    endwhile;
    if ($venue!=''): $biz_id = $venue; endif;
    ?>
    </select>
  </div>
</div>

<?php
$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select * from `myg_businesses` where `id` = '".$biz_id."'"));

?>

<div class="accordion mt-5" id="business-accordion" data-id="<?php echo $biz_id; ?>">
  <div class="accordion-item">
    <h2 class="accordion-header" id="business-details-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#business-details" aria-expanded="true" aria-controls="business-details">
        Business Details
      </button>
    </h2>
    <div id="business-details" class="accordion-collapse collapse show" aria-labelledby="business-details-header" data-bs-parent="#business-accordion">
      <div class="accordion-body">
      
        <form method="post" id="business-details-form" class="row needs-validation" novalidate>
          <div class="col-md-12">
            <h5><?php echo $biz["name"]; ?> Business Information</h5>
          </div>
          <div class="col-md-12">
            <label for="business-details-name-field" class="form-label mt-4">Business Name</label>
            <input type="text" name="name" class="form-control mb-3" id="business-details-name-field" value="<?php echo $biz["name"]; ?>" required>
          </div>
          <div class="col-md-6">
            <label for="contact-email-field" class="form-label">Contact Email</label>
            <input type="email" name="contact_email" class="form-control mb-3" id="business-details-contact-email-field" value="<?php echo $biz["contact_email"]; ?>" required>
            <div class="invalid-feedback">
              Please enter contact email.
            </div>
          </div>
          <div class="col-md-6">
            <label for="contact-phone-field" class="form-label">Contact Phone</label>
            <input type="tel" name="contact_phone" class="form-control mb-3" id="business-details-contact-phone-field" value="<?php echo $biz["contact_phone"]; ?>" required>
            <div class="invalid-feedback">
              Please enter contact phone.
            </div>
          </div>
          <div class="col-md-6">
              <label for="business-details-address-first-line-field" class="form-label">First line of address</label>
              <input type="text" name="address_line_1" class="form-control mb-3" id="business-address-details-first-line-field" value="<?php echo $biz["address_line_1"]; ?>" required>
              <div class="invalid-feedback">
                  Please enter address.
              </div>
          </div>
          <div class="col-md-6">
              <label for="business-address-details-second-line-field" class="form-label">Second line of address</label>
              <input type="text" name="address_line_2" class="form-control mb-3" id="business-address-details-second-line-field" value="<?php echo $biz["address_line_2"]; ?>">
          </div>
          <div class="col-6">
              <label for="business-details-town-field" class="form-label">Town</label>
              <input type="text" name="town" class="form-control mb-3" id="business-details-town-field" value="<?php echo $biz["town"]; ?>" required>
              <div class="invalid-feedback">
                  Please enter town.
              </div>
          </div>
          <div class="col-6">
              <label for="business-details-postcode-field" class="form-label">Postcode</label>
              <input type="text" name="postal_code" class="form-control mb-3" id="business-details-postcode-field" value="<?php echo $biz["postal_code"]; ?>" required>
              <div class="invalid-feedback">
                  Please enter postcode.
              </div>
          </div>
          <div class="col-12">
            <input type="hidden" name="id" id="business-details-id-field" value="<?php echo $biz["id"]; ?>">
            <button type="submit" name="update-business" id="update-business" class="btn btn-icon"><i class="material-icons">store</i>Update business</button>
            <span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
            <span class="form-saved d-none"><i class="material-icons">done</i></span>
          </div>
        </form>

        <div id="business-qr-code">  
      
          <h5 class="mt-4">Your Business Links</h5>
          <div class="row mt-4">
            
            <?php 
            $biz_url = SITE_URL.'business/'.$biz["slug"];
            if (!file_exists(SITE_PATH.'content/qr-codes/'.$biz["slug"].'-business-qr-code.jpg')):
              $qrurl = 'https://api.qrserver.com/v1/create-qr-code/?data='.$url.'&amp;size=300x300';
              $img = SITE_PATH.'content/qr-codes/'.$biz["slug"].'-business-qr-code.jpg';
              file_put_contents($img, file_get_contents($qrurl));
            endif;
            ?>

            <div class="col-md-6">
              <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-3 col-5">
                  <a download="<?php echo $biz["slug"]; ?>-business-qr-code" href="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-business-qr-code.jpg'; ?>" target="_blank"><img class="mb-5" src="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-business-qr-code.jpg'; ?>" /></a>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-9 col-7">  
                  <h6 class="mt-1">Business QR Code</h6>
                  <p>Download this QR code to print into your own materials.</p>
                  <a download="<?php echo $biz["slug"].'-business-qr-code'; ?>" href="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-business-qr-code.jpg'; ?>" target="_blank" class="btn btn-icon mb-5"><i class="material-icons">file_download</i>Download</a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <h6 class="mt-1">Unique Business URL</h6>
              <p>Use this Unique URL to share with your Gratuiters.</p>
              <p><a href="<?php echo $biz_url; ?>" target="_blank"><?php echo $biz_url; ?></a></p>
            </div>

            
          </div>
        </div>

      
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="gratuity-settings-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#gratuity-settings" aria-expanded="false" aria-controls="gratuity-settings">
        Gratuity Settings
      </button>
    </h2>
    <div id="gratuity-settings" class="accordion-collapse collapse" aria-labelledby="gratuity-settings-header" data-bs-parent="#business-accordion">
      <div class="accordion-body">
        <div class="row px-4 py-4">
			<div class="col-md-12 mb-4">
				<h5>Tipping</h5>
			</div>
			<div class="col-sm-6 mb-4">
                <div class="form-check form-switch">
                    <input name="personal_tipping" class="form-check-input" type="checkbox" role="switch" id="personal-tipping"<?php echo ($biz["personal_tipping"] ? ' checked' : ''); ?>>
                    <label class="form-check-label" for="personal-tipping">Personal Tipping <span class="form-tooltip position-absolute" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="If this is selected then any staff members with an account will appear when a customer searches for your business. This will allow customers to tip single or multiple staff members of their choice. If you do not want individuals to be tipped then you should turn this off."><i class="material-icons">help_outline</i></span></label>
                </div>
					
				</label>
			</div>
			<div class="col-sm-6 mb-2">
				<div class="form-check form-switch">
                    <input name="all_staff_tipping" class="form-check-input" type="checkbox" role="switch" id="all-staff-tipping"<?php echo ($biz["all_staff_tipping"] ? ' checked' : ''); ?>>
                    <label class="form-check-label" for="all-staff-tipping">All Staff Tipping <span class="form-tooltip position-absolute" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="By selecting this you will generate a profile that will appear when your business is searched for. If this profile is used to pay a gratuity then the gratuity will be equally divided between all enabled staff members that you have assigned to All Staff Tipping in the Staff section below."><i class="material-icons">help_outline</i></span></label>
                </div>
			</div>
			<form method="post" id="all-staff-settings" class="row g-3 border-top needs-validation<?php echo ($biz["all_staff_tipping"]!='1' ? ' d-none' : ''); ?>" novalidate>
				
        <div class="col-md-6">
          <?php $chars = 255 - strlen($biz["all_staff_statement"]); ?>
          <div class="col-12">
            <label for="all-staff-statement" class="form-label">All staff statement<!--<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a message to your customer. They will see it if they search for you so make it cheery!"><i class="material-icons">help_outline</i></span>--></label>
            <small class="float-right"><span class="remain"><?php echo $chars; ?></span> characters remaining</small>
            <textarea name="all_staff_statement" id="all-staff-statement" class="form-control character-limit mb-3" placeholder="Enter all staff statement..." required><?php echo $biz["all_staff_statement"]; ?></textarea>
            <div class="invalid-feedback">
              Please enter all staff statement.
            </div>
          </div>
				</div>

        <div class="col-md-6">
					<div class="profile-photo-container">
						<div class="image-preview">
						<img src="<?php echo profile_photo($biz["all_staff_photo"]); ?>" />
						</div>
						<div class="profile-photo-inner">
						<label for="all-staff-photo-field" class="form-label">All staff photo<!--<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="A photo is a great way for a customer to recognise you to make sure they give gratuity to the right person. This photo will be visible to your customers so make sure its one that you are OK with them seeing!"><i class="material-icons">help_outline</i></span>--></label>
						<input type="file" name="all_staff_photo" class="form-control upload-image" id="all-staff-photo-field">
						<div class="invalid-feedback"></div>
						</div>
					</div>
				</div>

				<div class="col-12">
                    <input type="hidden" name="biz_id" value="<?php echo $biz_id; ?>">
					<button type="submit" name="update-all-staff" id="update-all-staff" class="btn btn-icon"><i class="material-icons">people</i>Update</button>
					<span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
					<span class="form-saved d-none"><i class="material-icons">done</i></span>
				</div>
			

      <div id="all-staff-qr-code">  
      
          <h5 class="mt-4">All Staff Links</h5>
          <div class="row mt-4">
            
            <?php 
            $url = SITE_URL.'gratuitee/'.$biz["slug"];
            if (!file_exists(SITE_PATH.'content/qr-codes/'.$biz["slug"].'-all-staff-qr-code.jpg')):
              $qrurl = 'https://api.qrserver.com/v1/create-qr-code/?data='.$url.'&amp;size=300x300';
              $img = SITE_PATH.'content/qr-codes/'.$biz["slug"].'-all-staff-qr-code.jpg';
              file_put_contents($img, file_get_contents($qrurl));
            endif;
            ?>
            <div class="col-md-6">
              <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-3 col-5">
                  <a download="<?php echo $biz["slug"].'-all-staff-qr-code'; ?>" href="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-all-staff-qr-code.jpg'; ?>" target="_blank"><img class="mb-4" src="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-all-staff-qr-code.jpg'; ?>" /></a>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-9 col-7">  
                  <h6 class="mt-1">All Staff QR Code</h6>
                  <p>Download this QR code to print into your own materials for all staff tipping.</p>
                  <a download="<?php echo $biz["slug"].'-business-qr-code'; ?>" href="<?php echo SITE_URL.'content/qr-codes/'.$biz["slug"].'-all-staff-qr-code.jpg'; ?>" target="_blank" class="btn btn-icon mb-5"><i class="material-icons">file_download</i>Download</a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <h6 class="mt-1">Unique All Staff URL</h6>
              <p>Use this Unique URL to share with your Gratuiters for all staff tipping.</p>
              <p><a href="<?php echo $url; ?>" target="_blank"><?php echo $url; ?></a></p>
            </div>

			</form>

          </div>
        </div>
		</div>

      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="manuel-payment-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manuel-payment" aria-expanded="false" aria-controls="manuel-payment">
        Manual Payment
      </button>
    </h2>
    <div id="manuel-payment" class="accordion-collapse collapse" aria-labelledby="manuel-payment-header" data-bs-parent="#business-accordion">
      <div class="accordion-body">
        <?php include(SITE_PATH.'includes/template-parts/manual-payment.php'); ?>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="staff-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#staff" aria-expanded="false" aria-controls="staff">
        Staff
      </button>
    </h2>
    <div id="staff" class="accordion-collapse collapse" aria-labelledby="staff-header" data-bs-parent="#business-accordion">
      <div class="accordion-body">
        <?php include(SITE_PATH.'includes/template-parts/staff.php'); ?>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="gratuity-received-admin-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#gratuity-received-admin-tab" aria-expanded="false" aria-controls="gratuity-received-admin-tab">
        Gratuity Received 
      </button>
    </h2>
    <div id="gratuity-received-admin-tab" class="accordion-collapse collapse" aria-labelledby="gratuity-received-admin-header" data-bs-parent="#business-accordion">
      <div class="accordion-body py-4">
        <?php include(SITE_PATH.'includes/template-parts/gratuity-received-admin.php'); ?>
      </div>
    </div>
  </div>
</div>