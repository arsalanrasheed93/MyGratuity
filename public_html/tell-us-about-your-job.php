<?php 
if (me('id')==''):
	header("Location: ".SITE_URL.'signup/');
	exit;
endif;

if (me('verified')!='1'):
	header("Location: ".SITE_URL.'verify');
	exit;
endif;

$jobs = mysqli_query($myg_db, "select `id` from `myg_jobs` where `gratuitee_id` = '".me('id')."' and `ceased` != '1'") or die(mysqli_error($myg_db));
if (mysqli_num_rows($jobs)>0):
	header("Location: ".SITE_URL.'my-account/#profile');
	exit;
endif;

$error = false;
$business_is_invalid = $business_message = $business_suggest_is_invalid = $business_suggest_message = $position = $business = $business_name = $business_address_1 = $business_address_2 = $town = $postcode = $type_of_work_1 = $type_of_work_2 = '';

if (isset($_POST["add-job"])):
    if (isset($_POST["position"])): $position = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["position"]))); endif;
    if (isset($_POST["business"])): $business = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["business"]))); endif;
    if (isset($_POST["business_id"])): $business_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["business_id"]))); endif;
    if (isset($_POST["business_name"])): $business_name = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["business_name"]))); endif;
    if (isset($_POST["business_address_1"])): $business_address_1 = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["business_address_1"]))); endif;
    if (isset($_POST["business_address_2"])): $business_address_2 = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["business_address_2"]))); endif;
    if (isset($_POST["town"])): $town = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["town"]))); endif;
    if (isset($_POST["postcode"])): $postcode = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["postcode"]))); endif;
    if (isset($_POST["type_of_work_1"])): $type_of_work_1 = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["type_of_work_1"]))); endif;
    if (isset($_POST["type_of_work_2"])): $type_of_work_2 = mysqli_real_escape_string($myg_db, strip_tags(trim($_POST["type_of_work_2"]))); endif;

    $new_business = false;
    if ($business==''):
        $location = get_lat_long($business_address_1." ".$business_address_2." ".$town." ".$postcode." UK");
        $loc = explode(',', $location);
        $lat = trim($loc[0]);
        $long = trim($loc[1]);
        $slug = seoUrl($business_name."-".$town);
        $check = mysqli_query($myg_db, "select `id` from `myg_businesses` where `slug` = '".$slug."' and `postal_code` = '".$postcode."'") or die(mysqli_error($myg_db));
        if (mysqli_num_rows($check)>0):
            $error = true;
            $business_is_invalid = ' is-invalid';
            $business_message = "This business / venue already exists.";
        else:
            $business = mysqli_query($myg_db, "insert into `myg_businesses` 
            (`name`,`slug`,`location`,`lat`,`long`,`address_line_1`,`address_line_2`,`town`,`postal_code`,`type_of_work_1`,`type_of_work_2`) 
            values ('".$business_name."','".$slug."','".$location."','".$lat."','".$long."','".$business_address_1."','".$business_address_2."','".$town."','".$postcode."','".$type_of_work_1."','".$type_of_work_2."')") or die(mysqli_error($myg_db));
            $business = mysqli_insert_id($myg_db);
            $new_business = true;
        endif;
    else:
        $check = mysqli_query($myg_db, "select `id` from `myg_businesses` where `name` = '".$business."' and `id` = '".$business_id."' order by `id` desc limit 1") or die(mysqli_error($myg_db));
        if (mysqli_num_rows($check)<1):
            $error = true;
            $business_suggest_is_invalid = ' is-invalid';
            $business_suggest_message = "This business / venue does not exist in our database, please add details below:";
        else:
            $biz = mysqli_fetch_assoc($check);
            $business = $biz["id"];
        endif;
    endif;

    if (!$error):
        $status = 'Enabled';
        $biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name`, `approve_staff` from `myg_businesses` where `id` = '".$business."'"));
        if ($new_business): 
            $admin = '1'; 
        else: 
            $admin = '0'; 
            if ($biz["approve_staff"]=='1'): 
                $status = 'Approve'; 
                $admins = mysqli_query($myg_db, "select G.email, G.name from `myg_gratuitees` G, `myg_jobs` J where G.id = J.gratuitee_id and J.business_id = '".$business."' and J.is_business_admin = '1' and J.status = 'Enabled'") or die(mysqli_error($myg_db));
                while ($adm = mysqli_fetch_assoc($admins)):
                    send_email($adm["email"], me('nickname')." has requested approval to join your business", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
                    <p>Hi ".$adm["name"].",</p>
                    <p>".me('nickname')." has added a role at ".$biz["name"]." that requires your approval.</p>
                    <p>Click the button below to log into your account and enable ".me("name")." to join your business account.</p>
                    <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."my-account?venue=".$business."&section=staff#business-admin'>Log in now</a></p>
                    <p>If ".me('nickname')."  does not work for your business then you can also block them so they cannot be connected to your business.</p>
                    <p>Best wishes</p>
                    <p>The MyGratuity Team</p>");
                endwhile;
            endif;
        endif;
        $save = mysqli_query($myg_db, "insert into `myg_jobs` 
        (`position`,`business_id`,`gratuitee_id`, `is_business_admin`, `status`) 
        values ('".$position."','".$business."','".me('id')."', '".$admin."', '".$status."')") or die(mysqli_error($myg_db));

        header("Location: ".SITE_URL.'my-account/#profile');
    endif;

endif;
?>

<!DOCTYPE html>
<html id="login" class="about-your-job">
<head>

    <title>Tell us about your job - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

    <div id="main">

        <section class="bg-light">
			<div class="container-fluid">

                <div class="row">

                    <?php include(SITE_PATH.'includes/template-parts/login-side.php'); ?>
					
                    <div id="login-main" class="col-lg-7 col-xl-8">

						<a class="navbar-brand d-block d-lg-none" href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>assets/images/mygratuity-logo.png"></a>
						<a class="logout-link" href="<?php echo SITE_URL.'login/?logout'; ?>">Logout</a>

                        <div id="login-form" class="row">
                            <div class="col">

                                <ul id="signup-steps">
                                    <li><a class="completed" href="<?php echo SITE_URL.'personal-details/?edit'; ?>">Personal Details</a></li>
                                    <li><a class="completed" href="<?php echo SITE_URL.'bank-details/?edit'; ?>">Bank Details</a></li>
                                    <li><a class="active" href="#">Job Details</a></li>
                                </ul>

                                <form id="add-new-job" method="post" class="needs-validation white-box" novalidate>

								          	        <h3>Tell us about your job</h3>
                                    <p>You can add more jobs later.</p>
									                  <div class="row mt-4">
                                        <div class="col-md-12">
                                            <label for="position-field" class="form-label">Position<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Tell us what your role is"><i class="material-icons">help_outline</i></span></label>
                                            <input type="text" name="position" class="form-control" id="position-field" value="<?php echo stripslashes($position); ?>" required>
                                            <div class="invalid-feedback">
                                                Please enter position.
                                            </div>
                                        </div>
                                        <div class="col-12" id="business-venue">
                                            <label for="business-field" class="form-label">Business / Venue<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a great way for people to find you so make sure you have the right business name. If the business is already existing on this site then be sure to use that one as it will make it easier for people to find you!"><i class="material-icons">help_outline</i></span></label>
                                            <small id="not-in-the-list"><span class="d-none">Not in the list?</span> <a class="d-none add-new" href="#">Add New</a><a id="cancel-add-new" class="d-none" href="#">Cancel</a></small>
                                            <!--<select class="select2 form-control" name="business" id="business-field" required>
                                                <option value="">Select...</option>
                                                <?php $businesses = mysqli_query($myg_db, "select `id`, `name`, `town` from `myg_businesses` order by `name` asc") or die(mysqli_error($myg_db));
                                                while ($biz = mysqli_fetch_assoc($businesses)): ?>
                                                <option value="<?=$biz["id"]?>"<?php if ($biz["id"]==$business): echo ' selected="selected"'; endif; ?>><?=$biz["name"]?> (<?=$biz["town"]?>)</option>
                                                <?php endwhile; ?>
                                            </select>-->
											<div id="business-name-container">
												<input type="search" autocomplete="off" name="business" class="form-control business-suggest<?php echo $business_suggest_is_invalid; ?>" id="business-field" value="<?php echo stripslashes($business); ?>" placeholder="Start typing to search..." required>
												<div class="invalid-feedback">
													<?php echo ($error ? $business_suggest_message : 'Please enter business / venue.'); ?>
												</div>
												<ul class="business-results"></ul>
												<input type="hidden" name="business_id" value="<?php echo $business; ?>" />
											</div>
                                        </div>
                                        <div class="col-12">
                                            <div id="add-new-business" class="row g-3 mx-0 hidden">
                                                <h6>Add a New Business / Venue</h6>
                                                <div class="col-12">
                                                    <label for="business-name-field" class="form-label">Business / Venue Name</label>
                                                    <input type="text" name="business_name" class="form-control<?php echo $business_is_invalid; ?>" id="business-name-field" value="<?php echo stripslashes($business_name); ?>">
                                                    <div class="invalid-feedback">
                                                        <?php echo ($error ? $business_message : 'Please enter business / venue name.'); ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="business-address-first-line-field" class="form-label">First line of address</label>
                                                    <input type="text" name="business_address_1" class="form-control" id="business-address-first-line-field" value="<?php echo $business_address_1; ?>">
                                                    <div class="invalid-feedback">
                                                        Please enter address.
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="business-address-second-line-field" class="form-label">Second line of address</label>
                                                    <input type="text" name="business_address_2" class="form-control" id="business-address-second-line-field" value="<?php echo $business_address_2; ?>">
                                                </div>
                                                <div class="col-6">
                                                    <label for="town-field" class="form-label">Town</label>
                                                    <input type="text" name="town" class="form-control" id="town-field" value="<?php echo $town; ?>">
                                                    <div class="invalid-feedback">
                                                        Please enter town.
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <label for="postcode-field" class="form-label">Postcode</label>
                                                    <input type="text" name="postcode" class="form-control" id="postcode-field" value="<?php echo $postcode; ?>">
                                                    <div class="invalid-feedback">
                                                        Please enter postcode.
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label for="type-of-work-field-1" class="form-label">Type of work</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <select name="type_of_work_1" class="form-control" id="type-of-work-field-1">
                                                                <option value="">Select...</option>
                                                                <option<?php if ("Food and drink"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Food and drink</option>
                                                                <option<?php if ("Hotels and accommodation"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Hotels and accommodation</option>
                                                                <option<?php if ("Attractions and leisure"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Attractions and leisure</option>
                                                                <option<?php if ("Weddings and event venues/suppliers"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Weddings and event venues/suppliers</option>
                                                                <option<?php if ("Media"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Media</option>
                                                                <option<?php if ("Other services"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Other services</option>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please select type of work.
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <select name="type_of_work_2" class="form-control d-none" id="type-of-work-field-2">
															</select>
															<div class="invalid-feedback">
                                                                Please select type of work.
                                                            </div>
															<select id="sub-types" class="d-none">
                                                                <option data-category="Food and drink,Hotels and accommodation,Attractions and leisure,Weddings and event venues/suppliers,Media,Other services" value="">Select...</option>
                                                                <option data-category="Food and drink"<?php if ("Pubs and bars"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Pubs and Bars</option>
                                                                <option data-category="Food and drink"<?php if ("Restaurants"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Restaurants</option>
                                                                <option data-category="Food and drink"<?php if ("Fast food"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Fast food</option>
                                                                <option data-category="Food and drink"<?php if ("Cafe"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Cafe</option>
                                                                <option data-category="Food and drink"<?php if ("Take away/delivery"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Take Away/Delivery</option>

                                                                <option data-category="Hotels and accommodation"<?php if ("Hotel"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Hotel</option>
                                                                <option data-category="Hotels and accommodation"<?php if ("Bed and breakfast"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Bed and breakfast</option>
                                                                <option data-category="Hotels and accommodation"<?php if ("Holiday homes"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Holiday homes</option>
                                                                <option data-category="Hotels and accommodation"<?php if ("Glamping"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Glamping</option>
                                                              	<option data-category="Hotels and accommodation"<?php if ("Camping and caravans"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Camping and caravans</option>

                                                                <option data-category="Attractions and leisure"<?php if ("Tourist attraction"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Tourist attraction</option>
                                                                <option data-category="Attractions and leisure"<?php if ("Sports facilities"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Sports facilities</option>
                                                                <option data-category="Attractions and leisure"<?php if ("Sports tuition"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Sports tuition</option>
                                                                <option data-category="Attractions and leisure"<?php if ("Public interest sites"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Public interest sites</option>
                                                                <option data-category="Attractions and leisure"<?php if ("Common interest club / venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Common interest club / venue</option>

                                                                <option data-category="Weddings and event venues/suppliers"<?php if ("Wedding venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Wedding venue</option>
                                                                <option data-category="Weddings and event venues/suppliers"<?php if ("Special events venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Special events venue</option>
                                                                <option data-category="Weddings and event venues/suppliers"<?php if ("Wedding supplies"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Wedding supplies</option>
                                                                <option data-category="Weddings and event venues/suppliers"<?php if ("Event supplies"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Event supplies</option>

                                                                <option data-category="Media"<?php if ("Video production"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Video production</option>
                                                                <option data-category="Media"<?php if ("Live entertainment"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Live entertainment</option>
                                                                <option data-category="Media"<?php if ("Artwork production"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Artwork production</option>

                                                                <option data-category="Food and drink,Hotels and accommodation,Attractions and leisure,Weddings and event venues/suppliers,Media,Other services"<?php if ("Other"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Other</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    <div class="col-12">
                                      <button name="add-job" id="add-job" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Next</button>
                                    </div>
                                  </div>

                                </form>
                                
                            </div>
                        </div>

                    </div>
                    
                </div>

            </div>
        </section>

    </div>

	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<script type="text/javascript" src="<?php echo SITE_URL; ?>assets/js/scripts.js"></script>
    <?php if ($error): 
      echo "<script>";
      if ($business_suggest_is_invalid!=''):
          echo "$('#business-name-field').val('".$business."');";
      endif;
      echo "$('.add-new').trigger('click'); $('#business-field + .invalid-feedback').addClass('mt-1');</script>"; 
    endif; ?>
</body>
</html>