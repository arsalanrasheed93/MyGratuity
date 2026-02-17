<?php 
require_once('vendor/autoload.php');
require_once('vendor/convertapi/convertapi-php/lib/ConvertApi/autoload.php');

use \ConvertApi\ConvertApi;

if (me('id')==''):
	header("Location: ".SITE_URL.(isset($_GET["verified"]) ? 'login/' : 'signup/'));
	exit;
endif;

if (me('verified')!='1'):
	header("Location: ".SITE_URL.'verify');
	exit;
endif;

if (me('nickname')!='' && !isset($_GET["edit"])):
	header("Location: ".SITE_URL.'bank-details/');
	exit;
endif;

$image = $personal_statement = $nickname = $username = $image_query = '';
$image_is_invalid = $username_is_invalid = '';
$image_message = $username_message = '';
$error = false;

if (isset($_GET["edit"])):
    $personal_statement = me('personal_statement');
    $nickname = me('nickname');
    $username = me('username');
endif;

if (isset($_POST["personal-details"])):
	if (isset($_POST["personal_statement"])): $personal_statement = strip_tags($_POST["personal_statement"]); endif;
	if (isset($_POST["nickname"])): $nickname = strip_tags($_POST["nickname"]); endif;
	if (isset($_POST["username"])): $username = strip_tags($_POST["username"]); endif;

    $check = mysqli_query($myg_db, "select `id` from `myg_gratuitees` where `username` = '".mysqli_real_escape_string($myg_db, $username)."' and `id` != '".me('id')."'");
    if (mysqli_num_rows($check)>0):
        $error = true;
        $username_is_invalid = ' is-invalid';
        $username_message .= "This username is already in use. Please enter another username.";
    endif;

    if (!$error):
        if (isset($_FILES['profile_photo'])):
            $file_name = $_FILES['profile_photo']['name'];
            if ($file_name!=''):

                $ext = explode('.',$file_name);
                $file_ext=strtolower(end($ext));
                $extensions= array("jpeg","jpg","png","heic");
                if(in_array($file_ext,$extensions)=== false):
                    $error = $image_error = true;
                    $image_is_invalid = ' is-invalid';
                    $image_message .= "Please choose an image file (JPEG, PNG, HEIC).";
                endif;

                if (!$error):
                    include(SITE_PATH.'includes/class.upload.php');

                    // Initiate the upload object based on the uploaded file field
                    $handle = new \Verot\Upload\Upload($_FILES['profile_photo']);

                    $file_name = md5(rand());

                    // Only proceed if the file has been uploaded
                    if($handle->uploaded) {
                        if ($file_ext!='heic'):
                            // Set the new filename of the uploaded image
                            $handle->file_new_name_body   = $file_name;
                            $handle->image_resize         = true;
                            $handle->image_x              = 400;
                            $handle->image_ratio_y        = true;
                            $handle->process(SITE_PATH."/content/avatars/");
                            if($handle->processed) {
                                if (me('profile_photo')!=''):
                                    $old_file = SITE_PATH."/content/avatars/".me('profile_photo');
                                if (file_exists($old_file)):
                                        unlink($old_file);
                                    endif;
                                endif;
                                $image_query .= ",`profile_photo` = '".$file_name.".".$file_ext."'";
                                $handle->clean();
                            }else{
                                $error = $image_error = true;
                                $image_message = 'Error : ' . $handle->error;
                            }
                        else:
                            $handle->file_new_name_body   = $file_name;
                            $handle->process(SITE_PATH."/content/avatars/");
                            if($handle->processed) {
                                if (me('profile_photo')!=''):
                                    $old_file = SITE_PATH."/content/avatars/".me('profile_photo');
                                    if (file_exists($old_file)):
                                        unlink($old_file);
                                    endif;
                                endif;
                                $image_query .= ",`profile_photo` = '".$file_name.".jpg'";
                                
                                ConvertApi::setApiSecret('UpebuLD9LWCNWXvx');
                                $result = ConvertApi::convert('jpg', [
                                        'File' => SITE_PATH."/content/avatars/".$file_name.".".$file_ext,
                                    ], 'heic'
                                );
                                $result->saveFiles(SITE_PATH.'content/avatars/');
                                $heic_file = SITE_PATH."/content/avatars/".$file_name.".".$file_ext;
                                if (file_exists($heic_file)):
                                    unlink($heic_file);
                                endif;
                                $img = resize_image(SITE_PATH."/content/avatars/".$file_name.".jpg", 400, 400, true);
                                
                                $handle->clean();
                            }else{
                                $error = $image_error = true;
                                $image_is_invalid = ' is-invalid';
                                $image_message = 'Error : ' . $handle->error;
                            }
                        endif;
                    }
                endif;
            endif;
        endif;
    endif;

	if (!$error):
		$save = mysqli_query($myg_db, "update `myg_gratuitees` set
		`personal_statement` = '".$personal_statement."',
        `nickname` = '".$nickname."',
        `username` = '".$username."'
        ".$image_query."
		where `id` = '".me('id')."'") or die(mysqli_error($myg_db));
		
		header("Location: ".SITE_URL.'bank-details/');
	endif;
	
endif;

if ($nickname==''): $nickname = me('name')." ".me('surname'); endif;
if ($username==''): $username = check_double_username(seoUrl(me('name')." ".me('surname'))); endif;
?>

<!DOCTYPE html>
<html id="login">
<head>

    <title>Personal Details - MyGratuity</title>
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
                                    <li><a class="active" href="#">Personal Details</a></li>
                                    <li><a <?php echo (me('nickname')!='' ? 'href="'.SITE_URL.'bank-details/?edit"' : 'class="disabled" href="#"'); ?>>Bank Details</a></li>
                                    <li><a <?php echo (me('bank_account_number')!='' ? 'href="'.SITE_URL.'tell-us-about-your-job/?edit"' : 'class="disabled" href="#"'); ?>>Job Details</a></li>
                              </ul>

                                <form method="post" enctype="multipart/form-data" class="needs-validation white-box" novalidate>

									<h3>Personal Details</h3>
									<div class="row mt-4">
										<div class="col-md-12">
											<div class="profile-photo-container">
											<div class="image-preview">
												<img src="<?php echo profile_photo(me('profile_photo')); ?>" />
											</div>
											<div class="profile-photo-inner">
											<label for="profile-photo-field" class="form-label">Profile photo<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="A photo is a great way for a customer to recognise you to make sure they give gratuity to the right person. This photo will be visible to your customers so make sure its one that you are OK with them seeing!"><i class="material-icons">help_outline</i></span></label>
												<input type="file" name="profile_photo" class="form-control upload-image<?php echo $image_is_invalid; ?>" id="profile-photo-field">
												<div class="invalid-feedback"><?php echo $image_message; ?></div>
											</div>
											</div>
										</div>
										<div class="col-md-12">
											<label for="nickname-field" class="form-label">What name do you wish to be used for search results?<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the name that will be used as search criteria and will display to your customers. If you do not wish for customers to see your full first name and surname then it is often a good idea to use the first letter of your surname e.g. John S instead of John Smith. This will give your customers a good chance of finding you without displaying your full name."><i class="material-icons">help_outline</i></span></label>
											<input type="text" name="nickname" class="form-control" id="nickname-field" value="<?php echo $nickname; ?>" required>
											<div class="invalid-feedback">
												Please enter a name.
											</div>
										</div>
										<div class="col-md-12">
											<label for="signup-username-field" class="form-label">Unique URL<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This will be your own personal unique link so that people can pay you directly using this link. Choose the final part of the link so that it is recognisable to be you. You could try your name or nickname e.g. JohnSmith or ChefJohn or anything that will be easy for you customers to find you."><i class="material-icons">help_outline</i></span></label>
											<input type="text" name="username" class="form-control<?php echo $username_is_invalid; ?>" id="signup-username-field" value="<?php echo $username; ?>" required>
											<label for="signup-username-field" class="url">mygratuity.co.uk/gratuitee/</label>
											<div class="invalid-feedback">
												<?php if ($error && $username_is_invalid!=''): echo $username_message; else: echo "Please enter a unique username for URL."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<label for="personal-statement" class="form-label">Personal statement<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a message to your customer. They will see it if they search for you so make it cheery!"><i class="material-icons">help_outline</i></span></label>
											<small class="float-right"><span class="remain">255</span> characters remaining</small>
											<textarea name="personal_statement" id="personal-statement" class="form-control character-limit" placeholder="Enter personal statement..."><?php echo $personal_statement; ?></textarea>
										</div>
										<div class="col-12">
											<button name="personal-details" id="personal-details" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Next</button>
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
</body>
</html>