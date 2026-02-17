<?php 
$email = $is_invalid = '';
$error = $success = false;

if (isset($_POST["reset"])):
	global $myg_db;

    if (isset($_POST["email"])): $email = strip_tags($_POST["email"]); endif;

    $user = mysqli_query($myg_db, "select `id`, `name`, `password` from `myg_gratuitees` where `email` = '".mysqli_real_escape_string($myg_db, $email)."'");
    $check = mysqli_num_rows($user);

    if ($check>0):
        $user = mysqli_fetch_assoc($user);
        $to = $email;
        $hash = md5($email.$user["password"]);
        $subject = "Reset Your Password";
        $body = '<p>Hello '.$user["name"].'</p>
        <p>Please visit the link below to reset your password:</p>
        <p><a style="background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block" href="'.SITE_URL.'reset-password/?email='.$email.'&hash='.$hash.'">Reset Password</a></p>
        <p>If the link does not work, you can copy the url below:</p>
		<p>'.SITE_URL.'reset-password/?email='.$email.'&hash='.$hash.'</p>
		<p>Best Regards,</p>
        <p>The MyGratuity Team</p>';
        send_email($to, $subject, $body);
        $success = true;
    else:
        $is_invalid = ' is-invalid';
        $error=true;
    endif;
    /*$error = true;
    $is_invalid = ' is-invalid';*/
    $success = true;

endif;
?>
<!DOCTYPE html>
<html id="login">
<head>

    <title>Forgot Password - MyGratuity</title>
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

									<?php if ($success): echo '<p class="success-message mt-3">
                                        <i class="material-icons">mark_email_read</i>
                                        An email has been sent to reset your password. Please check your inbox or spam folder.
                                    </p>'; else: ?>
                                    <h3>Forgot Pasword?</h3>
                                    <p>Please enter your email in order to reset your password.</p>
                                    <div class="row mt-4">
										<div class="col-12 form-group">
											<label for="email-field" class="form-label">Email</label>
											<input type="email" class="form-control<?php echo $is_invalid; ?>" id="email-field" name="email" value="<?php echo $email; ?>" required>
											<div class="invalid-feedback">
											<?php if ($error): echo "This email could not be found in our database."; else: echo "Please enter email."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<button name="reset" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Reset Password</button>
										</div>
									</div>
                                    <?php endif; ?>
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