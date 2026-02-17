<?php 
if (me('id')!=''):
	header("Location: ".SITE_URL.'my-account/');
	exit;
endif;

$name = $surname = $email = $password = $password2 = $is_invalid = $email_is_invalid = $email_message = $name_is_invalid = $name_message = $surname_is_invalid = $surname_message = '';
$error = false;
$checked = '';

if (isset($_POST["signup"])):
  $checked = ' checked';
	if (isset($_POST["name"])): $name = strip_tags($_POST["name"]); endif;
	if (isset($_POST["surname"])): $surname = strip_tags($_POST["surname"]); endif;
	if (isset($_POST["email"])): $email = strip_tags($_POST["email"]); endif;
	if (isset($_POST["password"])): $password = md5($_POST["password"]); else: $password = ''; endif;
	if (isset($_POST["password2"])): $password2 = md5($_POST["password2"]); else: $password2 = ''; endif;

	if ($password!=$password2):
		$error = true;
		$is_invalid = ' is-invalid';
		$message = 'Passwords do not match.';
	elseif (strlen($password) < '8' || !preg_match("#[0-9]+#",$password) || !preg_match("#[a-z]+#",$password) || !preg_match('/[\'^£$%&*()}!{@#~?><>,|=_+¬-]/', $_POST["password"])):
		$error = true;
		$is_invalid = ' is-invalid';
		$message = "Your Password must contain at least 8 characters, at least 1 letter, 1 number and 1 special character";
	endif;

	if (strlen($name)<2):
		$error = true;
		$name_is_invalid = ' is-invalid';
		$name_message = "First name must have minimum of 2 characters.";
	endif;

	if (preg_match('~[0-9]+~', $name)):
		$error = true;
		$name_is_invalid = ' is-invalid';
		$name_message = "First name must not contain numbers.";
	endif;

	if (strlen($surname)<2):
		$error = true;
		$surname_is_invalid = ' is-invalid';
		$surname_message = "Surname must have minimum of 2 characters.";
	endif;

	if (preg_match('~[0-9]+~', $surname)):
		$error = true;
		$surname_is_invalid = ' is-invalid';
		$surname_message = "Surname must not contain numbers.";
	endif;

	if (!filter_var($email, FILTER_VALIDATE_EMAIL)):
		$error = true;
		$email_is_invalid = ' is-invalid';
		$email_message = "Please enter valid email.";
	endif;

	if (mysqli_num_rows(mysqli_query($myg_db, "select `id` from `myg_gratuitees` where `email` = '".mysqli_real_escape_string($myg_db, strip_tags($email))."'"))>0):
		$error = true;
		$email_is_invalid = ' is-invalid';
		$email_message = "There's already a gratuitee saved in our database using this email.";
	endif;

	if (!$error):
		$now = date('Y-m-d H:i:s');
		$save = mysqli_query($myg_db, "insert into `myg_gratuitees`
		(`name`,`surname`,`email`,`password`,`accepted_terms`,`registered_date`,`last_login`,`last_activity`)
		values ('".$name."','".$surname."','".$email."','".$password."','1','".$now."','".$now."','".$now."')") or die(mysqli_error($myg_db));
		
		$_SESSION['user'] = $hash = md5($email.$password);
		$_SESSION['email'] = $email;
		$_SESSION['tries'] = 0;

		send_email($email, "Verify your MyGratuity Account", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
		<p>Hi ".$name.",</p>
		<p>Great News! You are almost signed up for MyGratuity.</p>
		<p>We just need you to confirm that its actually you signing up. Simply click the button below to confirm finish setting up your account.</p>
		<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."verify?email=".$email."&hash=".$hash."'>Verify your account now</a></p>
		<p>Once your account is live you will be able to start receiving Gratuity from your customers right away so click the button now.</p>
		<p>Looking forward to having you on board</p>
		<p>The MyGratuity Team</p>");
		
		header("Location: ".SITE_URL.'personal-details/');
	endif;
	
endif;
?>

<!DOCTYPE html>
<html id="login">
<head>

    <title>Signup - MyGratuity</title>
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

                        <div class="row d-none d-lg-block">
                            <div class="col-12 text-end pt-4 pe-4">
                                <p>Already a member? <a href="<?php echo SITE_URL; ?>login/">Login</a></p>
							</div>
						</div>
						<div id="login-form" class="row">
                            <div class="col">
                                <form method="post" class="needs-validation" novalidate>

									<h3>Signup to MyGratuity</h3>
									<div class="row mt-4">
										<div class="col-6">
											<label for="name-field" class="form-label">First Name<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal first name"><i class="material-icons">help_outline</i></span></label>
											<input type="text" name="name" class="form-control<?php echo $name_is_invalid; ?>" id="name-field" value="<?php echo $name; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $name_is_invalid!=''): echo $name_message; else: echo "Please enter first name."; endif; ?>
											</div>
										</div>
										<div class="col-6">
											<label for="surname-field" class="form-label">Surname<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal surname"><i class="material-icons">help_outline</i></span></label>
											<input type="text" name="surname" class="form-control<?php echo $surname_is_invalid; ?>" id="surname-field" value="<?php echo $surname; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $surname_is_invalid!=''): echo $surname_message; else: echo "Please enter surname."; endif; ?>
											</div>
										</div>
										<div class="col-md-12">
											<label for="email-field" class="form-label">Email <span>(This will also be your account login)</span><span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Your email address is required so that we can let you know when you get any gratuity or need to send other important information"><i class="material-icons">help_outline</i></span></label>
											<input type="email" name="email" class="form-control<?php echo $email_is_invalid; ?>" id="email-field" value="<?php echo $email; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $email_is_invalid!=''): echo $email_message; else: echo "Please enter email."; endif; ?>
											</div>
										</div>
										<div class="col-md-6">
											<label for="password-field" class="form-label">Password<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Passwords must contain 1 letter, 1 number and 1 special character"><i class="material-icons">help_outline</i></span></label>
											<input type="password" name="password" class="form-control<?php echo $is_invalid; ?>" id="password-field" required>
											<div class="invalid-feedback">
												<?php if ($error && $is_invalid!=''): echo $message; else: echo "Please enter password."; endif; ?>
											</div>
										</div>
										<div class="col-md-6">
											<label for="password-confirm-field" class="form-label">Confirm password</label>
											<input type="password" name="password2" class="form-control<?php echo $is_invalid; ?>" id="password-confirm-field" required>
										</div>
										<div class="col-md-12">
											<input class="form-check-input" name="accept-terms" type="checkbox" id="accept-terms"<?php echo $checked; ?>>
											<label class="form-check-label" for="accept-terms">
												I accept MyGratuity <a target="blank" href="<?php echo SITE_URL.'terms-conditions/'; ?>">Terms & Conditions</a> and <a target="blank" href="<?php echo SITE_URL.'privacy/'; ?>">Privacy Policy</a>
											</label>
										</div>
										<div class="col-12">
											<button name="signup" id="signup" class="btn btn-success rounded-pill w-100 mt-3" type="submit" disabled>Signup</button>
										</div>
									</div>
									<div class="row d-block d-lg-none">
										<div class="col-12 text-center pt-4">
											<p>Already a member? <a href="<?php echo SITE_URL; ?>login/">Login</a></p>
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