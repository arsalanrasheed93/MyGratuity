<?php 
if (isset($_GET["logout"])):
	session_destroy();
	$redirect = (isset($_GET["redirect"]) ? '?redirect='.$_GET["redirect"] : '');
	header("Location: ".SITE_URL.'login/'.$redirect);
	exit();
endif;

if (me('id')!=''):
	header("Location: ".SITE_URL.'my-account/');
	exit;
endif;

$email = $is_invalid = '';
$error = $disabled = false;

if (!isset($_SESSION["tries"])): $_SESSION["tries"] = 0; endif;

if (isset($_POST["login"])):
	global $myg_db;

	if (isset($_POST["email"])): $email = strip_tags($_POST["email"]); endif;
	if (isset($_POST["password"])): $password = md5($_POST["password"]); else: $password = ''; endif;

	/*if ($_SESSION['tries']>2):
		$response = (isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : '');
		$url = 'https://www.google.com/recaptcha/api/siteverify';
		$data = array(
			'secret' => '6LcYerwUAAAAABFSUUB8gFYZblpqoukGo-0aqbBt',
			'response' => $response
		);
		$query = http_build_query($data);
		$options = array(
			'http' => array (
				'header' => "Content-Type: application/x-www-form-urlencoded\r\n".
	                    "Content-Length: ".strlen($query)."\r\n".
	                    "User-Agent:MyAgent/1.0\r\n",
				'method' => 'POST',
				'content' => $query
			)
		);
		$context  = stream_context_create($options);
		$verify = file_get_contents($url, false, $context);
		$captcha_success=json_decode($verify);
		
		if ($captcha_success->success==false):
			$error = $captcha_error = true;
			$message = "Please verify that you are not a robot.";
		endif;
	endif;*/

	if ($error!=true):
		$check = mysqli_query($myg_db, "select `id`, `disabled` from `myg_gratuitees` where `email` = '".mysqli_real_escape_string($myg_db, $email)."' and `password` = '".$password."'") or die(mysqli_error($crm_db));
		if (mysqli_num_rows($check)<1):
			$error = true;
			$is_invalid = ' is-invalid';
			$tries = $_SESSION['tries'];
			$_SESSION['tries'] = $tries + 1;
		else:
			$user = mysqli_fetch_assoc($check);
			if ($user["disabled"]=='1'):
				$disabled = true;
			else:
				$_SESSION['user'] = md5($email.$password);
				$_SESSION['email'] = $email;
				$_SESSION['tries'] = 0;
				$now = date('Y-m-d H:i:s');
				$login = mysqli_query($myg_db, "update `myg_gratuitees` set `last_login` = '".$now."' where `email` = '".mysqli_real_escape_string($myg_db, $email)."' and `password` = '".$password."'");
			
				$redirect = (isset($_GET["redirect"]) ? $_GET["redirect"] : 'my-account');
				if (isset($_GET["section"])):
					$redirect .= '?section='.$_GET["section"];
				endif;
				if (isset($_GET["venue"])):
					$redirect .= '&venue='.$_GET["venue"];
				endif;
				header("Location: ".SITE_URL.$redirect);
				exit;
			endif;
		endif;
	endif;
endif;
?>
<!DOCTYPE html>
<html id="login">
<head>

    <title>Login - MyGratuity</title>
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
                                <p>Not a member? <a href="<?php echo SITE_URL; ?>signup/">Sign up now</a></p>
							</div>
						</div>
						<div id="login-form" class="row">
                            <div class="col">
                                <form method="post" class="needs-validation" novalidate>

									<h3>Login to MyGratuity</h3>
									<div class="row mt-4">
										<div class="col-12 form-group">
											<label for="email-field" class="form-label">Email</label>
											<input type="email" class="form-control<?php echo ($disabled ? ' is-invalid' : ''); ?>" id="email-field" name="email" value="<?php echo $email; ?>" required>
											<div class="invalid-feedback">
												<?php if ($disabled): echo "Your account is disabled due to inactivity. Please send email to support@mygratuity.co.uk to re-enable your account."; else: echo "Please enter email."; endif; ?>
											</div>
										</div>
										<div class="col-12 form-group">
											<label for="password-field" class="form-label">Password</label>
											<a href="<?php echo SITE_URL; ?>forgot-password/" id="forgot-password">Forgot Password?</a>
											<input type="password" class="form-control<?php echo $is_invalid; ?>" id="password-field" name="password" required>
											<div class="invalid-feedback">
												<?php if ($error): echo "Please check your email and password and try again."; else: echo "Please enter password."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<button name="login" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Login</button>
										</div>
									</div>
									<div class="row d-block d-lg-none">
										<div class="col-12 text-center pt-4">
											<p>Not a member? <a href="<?php echo SITE_URL; ?>signup/">Sign up now</a></p>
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