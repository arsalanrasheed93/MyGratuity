<?php
if (me('id')==''):
	header("Location: ".SITE_URL.'signup/');
	exit;
endif;

if (me('verified')!='1'):
	header("Location: ".SITE_URL.'verify');
	exit;
endif;

if (me('bank_account_number')!='' && !isset($_GET["edit"])):
	header("Location: ".SITE_URL.'tell-us-about-your-job/');
	exit;
endif;

$bank_account_name = $sort_code = $bank_account_number = '';
$bank_account_name_is_invalid = $sort_code_is_invalid = $bank_account_number_is_invalid = '';
$bank_account_name_message = $sort_code_message = $bank_account_number_message = '';
$error = false;

if (isset($_GET["edit"])):
    $bank_account_name = me('bank_account_name');
    $sort_code = me('sort_code');
    $bank_account_number = me('bank_account_number');
endif;

if (isset($_POST["bank-details"])):
	if (isset($_POST["bank_account_name"])): $bank_account_name = strip_tags($_POST["bank_account_name"]); endif;
    if (isset($_POST["sort_code"])): $sort_code = strip_tags($_POST["sort_code"]); endif;
    if (isset($_POST["bank_account_number"])): $bank_account_number = strip_tags($_POST["bank_account_number"]); endif;

    if (preg_match('~[0-9]+~', $bank_account_name)):
		$error = true;
        $bank_account_name_is_invalid = ' is-invalid';
		$bank_account_name_message = "Bank account name must not contain numbers.";
	endif;
    if (strlen($sort_code)<8):
		$error = true;
        $sort_code_is_invalid = ' is-invalid';
		$sort_code_message = "Sort code must be 6 digits.";
	endif;
    if (strlen($bank_account_number)<8):
		$error = true;
        $bank_account_number_is_invalid = ' is-invalid';
		$bank_account_number_message = "Bank account number must have 8 numbers.";
	endif;

	if (!$error):
		$save = mysqli_query($myg_db, "update `myg_gratuitees` set
        `bank_account_name` = '".$bank_account_name."',
        `sort_code` = '".$sort_code."',
        `bank_account_number` = '".$bank_account_number."'
		where `id` = '".me('id')."'") or die(mysqli_error($myg_db));
		
		header("Location: ".SITE_URL.'tell-us-about-your-job/');
	endif;
	
endif;
?>

<!DOCTYPE html>
<html id="login">
<head>

    <title>Bank Details - MyGratuity</title>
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
                                    <li><a <?php echo (me('nickname')!='' ? 'class="completed" href="'.SITE_URL.'personal-details/?edit"' : 'class="disabled" href="#"'); ?>>Personal Details</a></li>
                                    <li><a class="active" href="#">Bank Details</a></li>
                                    <li><a <?php echo (me('bank_account_number')!='' ? 'href="'.SITE_URL.'tell-us-about-your-job/?edit"' : 'class="disabled" href="#"'); ?>>Job Details</a></li>
                                </ul>

                                <form method="post" class="needs-validation white-box" novalidate>

									<h3>Bank Details</h3>
									<div class="row mt-4">
										<div class="col-7">
											<label for="bank-name-field" class="form-label">Bank account name<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the name on the bank account that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
											<input name="bank_account_name" type="text" class="form-control<?php echo $bank_account_name_is_invalid; ?>" id="bank-name-field" value="<?php echo $bank_account_name; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $bank_account_name_is_invalid!=''): echo $bank_account_name_message; else: echo "Please enter bank account name."; endif; ?>
											</div>
										</div>
										<div class="col-5">
											<label for="sort-code-field" class="form-label">Sort code<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the sort code of the bank account that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
											<input name="sort_code" type="text" class="form-control<?php echo $sort_code_is_invalid; ?>" maxlength="8" id="sort-code-field" value="<?php echo $sort_code; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $sort_code_is_invalid!=''): echo $sort_code_message; else: echo "Please enter sort code."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<label for="bank-account-number-field" class="form-label">Bank account number<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the bank account number that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
											<input name="bank_account_number" type="number" class="form-control<?php echo $bank_account_number_is_invalid; ?>" maxlength="8" id="bank-account-number-field" value="<?php echo $bank_account_number; ?>" required>
											<div class="invalid-feedback">
												<?php if ($error && $bank_account_number_is_invalid!=''): echo $bank_account_number_message; else: echo "Please enter bank account number."; endif; ?>
											</div>
										</div>
										<div class="col-12">
											<button name="bank-details" id="bank-details" class="btn btn-success rounded-pill w-100 mt-3" type="submit">Next</button>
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