<?php 
if (!isset($_GET["email"]) || !isset($_GET["hash"])):
	header("Location: ".SITE_URL);
	exit;
endif;

$password = $password2 = $is_invalid = $is_invalid2 = '';
$email = strip_tags($_GET["email"]);
$hash = strip_tags($_GET["hash"]);

$user = mysqli_query($myg_db, "select `id`, `name`, `password` from `myg_gratuitees` where `email` = '".mysqli_real_escape_string($myg_db, $email)."'");
$check = mysqli_num_rows($user);
if ($check<1):
    header("Location: ".SITE_URL);
	exit;
endif;

$user = mysqli_fetch_assoc($user);
$the_hash = md5($email.$user["password"]);
if ($hash!=$the_hash):
	header("Location: ".SITE_URL);
	exit;
endif;

$error = $success = false;

if (isset($_POST["reset"])):
	
	if (isset($_POST["password"])): $password = strip_tags($_POST["password"]); endif;
	if (isset($_POST["password2"])): $password2 = strip_tags($_POST["password2"]); endif;
	
	if ($password!=$password2):
        $is_invalid2 = ' is-invalid';
        $error=true;
	endif;

	if (strlen($password) < '8' || !preg_match("#[0-9]+#",$password) || !preg_match("#[a-z]+#",$password) || !preg_match('/[\'^£$%&*()}!{@#~?><>,|=_+¬-]/', $_POST["password"])):
		$error = true;
		$is_invalid = ' is-invalid';
	endif;

    if (!$error):
		session_start();
		$_SESSION['user'] = md5($email.md5($password));
		$_SESSION['email'] = $email;
		$_SESSION['tries'] = 0;
		$now = time();
		mysqli_query($myg_db, "update `myg_gratuitees` set `last_login` = '".$now."', `password` = '".md5($password)."' where `email` = '".mysqli_real_escape_string($myg_db, $email)."'") or die(mysqli_error($myg_db));
		header("Location: ".SITE_URL.'my-account/');
		exit;
	endif;

endif;
?>
<!DOCTYPE html>
<html id="login">
<head>

    <title>Reset Password - MyGratuity</title>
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
                                <p>Remember your password? <a href="<?php echo SITE_URL; ?>login/">Login</a></p>
							</div>
						</div>
						<div id="login-form" class="row">
                            <div class="col">
                                <form method="post" class="needs-validation" novalidate>

                                    <h3>Reset Pasword</h3>
                                    <p>Please enter your new password below.</p>
                                    <div class="row mt-4">
										<div class="col-12 form-group">
											<label for="password-field" class="form-label">Password</label>
											<input type="password" class="form-control<?php echo $is_invalid; ?>" id="password-field" name="password" value="<?php echo $password; ?>" required>
											<div class="invalid-feedback">
												<?php if ($is_invalid!=''): echo 'Your Password must contain at least 8 characters, at least 1 letter, 1 number and 1 special character'; else: echo "Please enter new password.."; endif; ?>
											</div>
										</div>
										<div class="col-12 form-group">
											<label for="password2-field" class="form-label">Re-enter Password</label>
											<input type="password" class="form-control<?php echo $is_invalid2; ?>" id="password2-field" name="password2" value="<?php echo $password2; ?>" required>
											<div class="invalid-feedback">
												<?php if ($is_invalid2!=''): echo "The passwords do not match, please check."; else: echo "Please re-enter new password."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<button name="reset" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Reset Password</button>
										</div>
									</div>
									<div class="row d-block d-lg-none">
										<div class="col-12 text-center pt-4">
											<p>Remember your password? <a href="<?php echo SITE_URL; ?>login/">Login</a></p>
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