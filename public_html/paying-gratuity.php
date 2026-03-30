<?php
$all_staff = false;
$comm = floatval(get_option('commission_rate'))/100;
if (isset($_GET["username"])):
	$user = explode(".", $_GET["username"]);
	$username = $user[0];
	$all_staff = true;
	$business = mysqli_query($myg_db, "select * from `myg_businesses` where `slug` = '".mysqli_real_escape_string($myg_db, strip_tags(trim($username)))."'") or die(mysqli_error($myg_db));
	if (mysqli_num_rows($business)<1):
		$all_staff = false;
		$selected = mysqli_query($myg_db, "select * from `myg_gratuitees` where `disabled` = '0' and `username` = '".mysqli_real_escape_string($myg_db, strip_tags(trim($username)))."'") or die(mysqli_error($myg_db));
    if (mysqli_num_rows($selected)<1):
			header("Location: ".SITE_URL.'search/');
			exit;
		endif;
	endif;

	if ($all_staff):
		$biz = mysqli_fetch_assoc($business);
    $biz_id = $biz["id"];
		$all = '';
		$all_query = mysqli_query($myg_db, "select `gratuitee_id` from `myg_jobs` where `business_id` = '".$biz["id"]."' and `all_staff_included` = '1' and `ceased` != '1' and `status` = 'Enabled'");
		$i=0;
		while ($gr = mysqli_fetch_assoc($all_query)):
			if ($i!=0): $all .= ','; endif;
			$all .= $gr["gratuitee_id"];
			$i++;
		endwhile;
		if ($all!=''):
			$selected = mysqli_query($myg_db, "select * from `myg_gratuitees` where `disabled` = '0' and `id` IN (".$all.")") or die(mysqli_error($myg_db));
		else:
			header("Location: ".SITE_URL.'search/');
			exit;
		endif;
	endif;
else:
	if (isset($_GET["gratuitees"])):
		if (is_array($_GET["gratuitees"])):
			$cnt = count($_GET["gratuitees"]);
			$gras = $_GET["gratuitees"];
			if ($cnt>1):
				$gratuitees = $gratuitees2 = '';
				$i=0;
				foreach($gras as $gra):
					if ($i!=0): $gratuitees .= ','; $gratuitees2 .= ','; endif;
					$gratuitees2 .= "'".$gra."'";

					$gr = explode('-',$gra);
					$gra = $gr[1];
					$biz_id = $gr[0];
								
					$gratuitees .= "'".$gra."'";

					$i++;
				endforeach;
			else:
				$gr = explode('-',$gras[0]);
				$gra = $gr[1];
				$user = mysqli_query($myg_db, "select `username` from `myg_gratuitees` where `disabled` = '0' and `id` = '".mysqli_real_escape_string($myg_db, strip_tags(trim($gra)))."'") or die(mysqli_error($myg_db));
				if (mysqli_num_rows($user)>0):
					$user = mysqli_fetch_assoc($user);
					$username = $user["username"];
					header("Location: ".SITE_URL.'gratuitee/'.$username);
					exit;
				else:
					header("Location: ".SITE_URL.'search/');
					exit;
				endif;
			endif;
		endif;
		$selected = mysqli_query($myg_db, "select
		`id`, `username`, `nickname`, `personal_statement`, `profile_photo`, `email`, `name` from
		`myg_gratuitees` where `disabled` = '0' and `id` IN (".$gratuitees.")") or die(mysqli_error($myg_db));

		if (mysqli_num_rows($selected)<1):
			header("Location: ".SITE_URL.'search/');
			exit;
		elseif (mysqli_num_rows($selected)==1):
			$user = mysqli_fetch_assoc($selected);
			$username = $user["username"];
			header("Location: ".SITE_URL.'gratuitee/'.$username);
			exit;
		endif;
	else:
		header("Location: ".SITE_URL.'search/');
		exit;
	endif;
endif;

$amount = $name = $personal_message = $confirmation = '';

if (isset($_POST["give"])):
  $amount = mysqli_real_escape_string($myg_db, strip_tags($_POST["amount"]=='custom' ? $_POST["custom-amount"] : $_POST["amount"]));
  $name = mysqli_real_escape_string($myg_db, strip_tags($_POST["name"]));
  $personal_message = mysqli_real_escape_string($myg_db, strip_tags($_POST["personal_message"]));
  $confirmation = mysqli_real_escape_string($myg_db, strip_tags($_POST["confirmation"]));
  $previous_date_time_check = (isset($_POST["previous_date_time_check"]) ? mysqli_real_escape_string($myg_db, strip_tags($_POST["previous_date_time_check"])) : '0');
  $previous_date_time = (isset($_POST["previous_date_time"]) ? mysqli_real_escape_string($myg_db, strip_tags($_POST["previous_date_time"])) : '');
  if (!$previous_date_time_check): $previous_date_time = '1970-01-01 00:00:00'; endif;
  $pay_processing_fee = isset($_POST["pay_processing_fee"]) ? $_POST["pay_processing_fee"] : '0';
  $gratuiter_fee = 0;

  if (!is_numeric($amount)):
	$error = true;
    $amount_error = true;
    $amount_message = "Please enter a number.";
  elseif ($amount<2):
    $error = true;
    $amount_error = true;
    $amount_message = "Please enter minimun £2.";
  endif;

  $tbp = floatval($amount);
  if ($pay_processing_fee=='1'):
	$tbp = round(floatval($amount)/(1-$comm), 2);
	$gratuiter_fee = number_format($tbp - floatval($amount), 2);
  endif;
  $amount = number_format($amount, 2);

  $grats = $gratus = array();
  if(!$error):
    
    $nog = mysqli_num_rows($selected);
	if ($nog==1):
        $sel = mysqli_fetch_assoc($selected);
        $gratus[0] = $sel["id"];
		$grats[0] = $sel;
	else:
		$i=0;
		while($sv = mysqli_fetch_assoc($selected)):
            $gratus[$i] = $sv["id"];
			$grats[$i] = $sv;
			$i++;
		endwhile;
	endif;

    //print_r($gratus);

	if (count($grats)>0 && !$error):

		require_once('vendor/autoload.php');
		require_once('vendor/sumup/sumup-ecom-php-sdk/src/SumUp/SumUp.php');

        $checkoutId='';
        $check = mysqli_query($myg_db, "select `checkout_id`, `checkout_reference` from `myg_checkouts` where `amount` = '".$amount."' and `gratuiter_fee` = '".$gratuiter_fee."' and `name` = '".$name."' and `personal_message` = '".$personal_message."' and `confirmation` = '".$confirmation."' and `gratuitees` = '".json_encode($gratus)."' and `previous_date` = '".$previous_date_time."' and `transaction_id` = ''") or die(mysqli_error($myg_db));
		
     if (mysqli_num_rows($check)>0):
			$ch = mysqli_fetch_assoc($check);
			$checkout_reference = $ch["checkout_reference"];
			$checkoutId = $ch["checkout_id"];
		endif;
		if ($checkoutId==''):
			$checkout_reference = md5(time());
			try {
				$sumup = new \SumUp\SumUp([
					'app_id'     => 'cc_classic_0VuLp4k1zLzbytGjT0e2MaHrLDxyU',
					'app_secret' => 'cc_sk_classic_nVAzue1HycdY9pCwwO0eENY4Ly8DoDLq5gEsJYAU3MU2vnYG2V',
					'grant_type' => 'client_credentials'
				]);
				$accessToken = $sumup->getAccessToken();
				$value = $accessToken->getValue();

				$checkoutService = $sumup->getCheckoutService();
				$checkoutResponse = $checkoutService->create($tbp, 'GBP', $checkout_reference, 'nathan_j_abbott@hotmail.com', 'Gratuity Payment #'.$checkout_reference);
				$checkoutId = $checkoutResponse->getBody()->id;
			} catch (\SumUp\Exceptions\SumUpAuthenticationException $e) {
				$error = true;
				$checkout_message = 'Authentication error: ' . $e->getMessage();
			} catch (\SumUp\Exceptions\SumUpResponseException $e) {
				$error = true;
				$checkout_message = 'Response error: ' . $e->getMessage();
			} catch(\SumUp\Exceptions\SumUpSDKException $e) {
				$error = true;
				$checkout_message = 'SDK error: ' . $e->getMessage();
			}

			if (!$error):
				mysqli_query($myg_db, "insert into `myg_checkouts` 
                (`checkout_id`, `checkout_reference`, `amount`, `gratuiter_fee`, `name`, `personal_message`, `confirmation`, `gratuitees`, `previous_date`, `all_staff`, `business_id`) values
                ('".$checkoutId."','".$checkout_reference."','".$amount."', '".$gratuiter_fee."', '".$name."', '".$personal_message."', '".$confirmation."', '".json_encode($gratus)."', '".$previous_date_time."', '".($all_staff ? '1' : '0')."', '".($all_staff ? $biz_id : '0')."')") or die(mysqli_error($myg_db));
			endif;

		endif;

		if(!$error):

            if (isset($checkoutId)):

                header("Location: ".SITE_URL.'pay/?checkout-id='.$checkoutId);
			    exit;

            endif;
      
		endif;
	endif;
  endif;
endif;
if (isset($_GET["username"])):
    $sel = mysqli_fetch_assoc($selected);
endif;
?>
<!DOCTYPE html>
<html>
<head>

    <title><?php echo (isset($_GET["username"]) ? ($all_staff ? $sel["name"]." - " : ($sel["nickname"]!='' ? $sel["nickname"] : $sel["name"]." ".$sel["surname"])." - ") : ''); ?>Paying Gratuity  - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Payment";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main">

		<section id="paying-gratuity" class="bg-light">

      <form method="post" class="needs-validation" novalidate>

			<div class="container py-5">
			    <div class="row">
			    	<div class="col-md-8 offset-md-2 mb-5">

			    		<div id="paying-for">
							<?php if ($all_staff): ?>
								<h2 class="mb-4">Paying gratuity for</h2>
								<div class="white-box px-4">
									<div class="row">
										<div class="col-4">
											<span class="profile-image" style="background:url('<?php echo profile_photo($biz["all_staff_photo"]); ?>')"></span>
										</div>
										<div class="col">
											<h4 class="mt-2"><?php echo $biz["name"]." ".$biz["town"]; ?></h4>
											<p><strong>All Staff</strong></p>
											<?php if ($biz["all_staff_statement"]!=''): ?>
											<small><strong>Business Statement:</strong><br><?php echo nl2br($biz["all_staff_statement"]); ?></small>
											<?php endif; ?>
										</div>
									</div>
								</div>  
							<?php elseif (isset($_GET["username"])): ?>
								<h2 class="mb-4">Paying gratuity for</h2>
								<div class="white-box px-4">
									<div class="row">
										<div class="col-4">
											<span class="profile-image" style="background:url('<?php echo profile_photo($sel["profile_photo"]); ?>')"></span>
										</div>
										<div class="col">
											<h4 class="mt-2"><?php echo ($sel["nickname"]!='' ? $sel["nickname"] : $sel["name"]." ".$sel["surname"]); ?></h4>
											<?php $jobs = mysqli_query($myg_db, "select J.position, B.name, B.town
											from `myg_jobs` J, `myg_businesses` B
											where J.business_id = B.id and J.gratuitee_id = '".$sel["id"]."' and J.ceased != '1' and J.status = 'Enabled' group by J.id order by J.id asc") or die(mysqli_error($myg_db));
											while ($job = mysqli_fetch_assoc($jobs)):
												echo '<p><strong>'.$job["position"]; ?></strong> in <?php echo $job["name"].' ('.$job["town"].')</p>';
											endwhile;
											if ($sel["personal_statement"]!=''): ?>
											<small><strong>Personal Statement:</strong><br><?php echo nl2br($sel["personal_statement"]); ?></small>
											<?php endif; ?>
										</div>
									</div>
								</div>  
							<?php else: ?>
				    		<h3>Paying gratuity for</h3>
				    		<small>Your chosen Gratuitees <a href="<?php echo SITE_URL.'search/?gratuitees='.str_replace("'", '', $gratuitees2).'&gratuitee='.$_GET["gratuitee"].'&business='.$biz_id.'&bounds='.(isset($_GET["bounds"]) ? $_GET["bounds"] : '').'&search=Search'; ?> ">Change selection</a></small>

				    		<div class="flex-grid listing-grid mt-3">
								<?php while ($sel = mysqli_fetch_assoc($selected)): ?>
				      			<div class="grid-item">
				      				<span class="profile-image" style="background:url('<?php echo profile_photo($sel["profile_photo"]); ?>"></span>
				      				<h4><?php echo $sel["nickname"]; ?></h4>
									<?php $jobs = mysqli_query($myg_db, "select
									J.position, B.name, B.town, J.business_id from `myg_jobs` J, `myg_businesses` B where
									J.gratuitee_id = '".$sel["id"]."' and B.id = J.business_id and J.ceased = '0' group by J.id order by B.name asc");
									while ($job = mysqli_fetch_assoc($jobs)):
										echo '<p><strong>'.$job["position"]; ?></strong> in <?php echo $job["name"].' ('.$job["town"].')</p>';
									endwhile;
									echo ($sel["personal_statement"]!='' ? '<small>'.nl2br($sel["personal_statement"]).'</small>' : ''); ?>
				      			</div>
								<?php endwhile; ?>
				      		</div>
							<?php endif; ?>

				      	</div>

			      		<div id="payment-amount" class="mt-5">

			      			<h3>Tip amount</h3>
                  			<?php if (!isset($_GET["username"])): ?>
							    <small>The amount will be equally split between selected people.</small>
                  			<?php endif; ?>

			      			<div class="d-flex mt-3">

				      			<input id="pay-20" name="amount" value="20" type="radio"<?php echo ($amount_error ? '' : ' checked'); ?> /><label for="pay-20">£20</label>
				      			<input id="pay-10" name="amount" value="10" type="radio" /><label for="pay-10">£10</label>
				      			<input id="pay-5" name="amount" value="5" type="radio" /><label for="pay-5">£5</label>
				      			<input id="pay-custom" name="amount" value="custom" type="radio"<?php echo ($amount_error ? ' checked' : ''); ?> /><label for="pay-custom"<?php echo ($amount_error ? ' class="d-none"' : ''); ?>>Custom</label>

                                <div id="pay-custom-field"<?php echo ($amount_error ? '' : ' class="d-none"'); ?>>
                                <span>£</span>
                                    <input name="custom-amount"<?php echo ($amount_error ? ' class="is-invalid"' : ''); ?> id="custom-amount" type="text" placeholder="Enter Amount (min £2)" value="<?php echo $amount; ?>" />
                                    <div class="invalid-feedback">
                                        <?php if ($amount_error): echo $amount_message; else: echo "Please enter an amount."; endif; ?>
                                    </div>
                                </div>

				      		</div>
							
							<div class="d-flex mt-3">
								<div class="form-check form-switch">
									<input class="form-check-input" checked name="pay_processing_fee" value="1" type="checkbox" role="switch" id="pay-processing-fee">
									<label class="form-check-label" for="pay-processing-fee">Pay processing fee on behalf of Gratuitee</label>
								</div>
                                <div class="ms-auto" id="total-payable">Total payable is <span>£<?php echo formatMoney(floatval($tbp)); ?></span></div>
							</div>

                            <input type="hidden" name="theamount" value="20">

			      		</div>

						<div id="your-name" class="mt-5">

							<h3>Your Name <span>(Optional)</span></h3>
							<small>If you leave this field empty, the Gratuity will be displayed as Anonymous.</small>

							<input type="text" value="<?php echo $name; ?>" name="name" class="form-control mt-3" placeholder="Enter your name">
              
						</div>

            			<div id="personal-message" class="mt-5">

							<h3>Personal message <span>(Optional)</span></h3>

							<textarea id="personal-message-field" name="personal_message" class="form-control character-limit" placeholder="Give your Gratuitee a personal message...."><?php echo $personal_message; ?></textarea>
							<small><span class="remain">255</span> characters remaining</small>

						</div>

						<?php if ($all_staff): ?>
						<div id="previous-date-time" class="mt-5 white-box ps-3 pe-3 py-3">
							<div class="form-check form-switch">
                            <input class="form-check-input" name="previous_date_time_check" type="checkbox" role="switch" id="previous-date-time-check">
                                <label class="form-check-label" for="previous-date-time-check">Paying Gratuity for a previous visit? <span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="If you are giving a gratuity for a previous visit or experience then it is important that you provide the date and time of your visit so that you can be sure that the staff working when you visited will receive your gratuity."><i class="material-icons">help_outline</i></span></label>
                            </div>
                            <div class="clear"></div>
							<div id="datepicker-single" class="d-none mt-4">
								<i class="material-icons">calendar_today</i>&nbsp;
								<span></span> <i class="material-icons">expand_more</i>
							</div>
							<input type="text" class="d-none" id="previous-date-time-text" name="previous_date_time">
						</div>
						<?php endif; ?>

						<div id="receive-confirmation" class="mt-5 white-box ps-3 pe-3 py-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input"<?php echo ($confirmation!='' ? ' checked' : ''); ?> type="checkbox" role="switch" id="receive-confirmation-check">
                            <label class="form-check-label" for="receive-confirmation-check">Receive Confirmation Email?</label>
                        </div>
						<input value="<?php echo $confirmation; ?>" type="text" name="confirmation" class="form-control mb-2 mt-4<?php echo ($confirmation!='' ? '' : ' d-none'); ?>" placeholder="Enter Email">
						</div>

                        <button href="#" name="give" class="btn btn-icon w-100 mt-5" type="submit"><i class="material-icons">credit_card</i>Tip Now!</button>
                        <?php echo ($checkout_message!='' ? '<div class="mt-4 text-danger">'.$checkout_message.'</div>' : ''); ?>

			      		<?php /*<div id="payment-information">

			      			<h3>Payment information</h3>
			      			<small><i class="secure-icon material-icons">lock</i> Your data and transaction is secured with ssl certificate</small>
			      			
							<!--<div id="sumup-card" class="white-box"></div>
							<script type="text/javascript" src="https://gateway.sumup.com/gateway/ecom/card/v2/sdk.js"></script>
							<script type="text/javascript">
								SumUpCard.mount({
									checkoutId: '2ceffb63-cbbe-4227-87cf-0409dd191a98',
									onResponse: function(type, body) {
										console.log('Type', type);
										console.log('Body', body);
									}
								});
							</script>-->

				            <div class="card mt-3">
				                
				                <div class="card-body">
				                    <div class="row">
				                        <div class="col-sm-12">
				                            <div class="form-group">
				                                <label for="name">Name on card</label>
				                                <input class="form-control" id="name" type="text" placeholder="Enter your name" required>
                                                <div class="invalid-feedback">
                                                    Please enter your name on card.
                                                </div>
				                            </div>
				                        </div>
				                    </div>
				                    <div class="row">
				                        <div class="col-sm-12">
				                            <div class="form-group">
				                                <label for="ccnumber">Card number</label>
				                                <div class="input-group">
				                                    <input class="form-control" name="cardnumber" type="text" placeholder="0000 0000 0000 0000" autocomplete="cc-number" required>
                                                    <div class="invalid-feedback">
                                                        Please enter card number.
                                                    </div>
				                                    <div class="input-group-append">
				                                        <span class="input-group-text">
				                                            <i class="credit-card material-icons">credit_card</i>
				                                        </span>
				                                    </div>
				                                </div>
				                            </div>
				                        </div>
				                    </div>
				                    <div class="row">
				                        <div class="col-sm-6">
				                            <div class="form-group">
				                                <label for="cvv">Expiration date</label>
				                                <input class="form-control" name="cc-exp" id="exp" type="text" placeholder="MM/YYYY" autocomplete="cc-exp" required>
                                                <div class="invalid-feedback">
                                                    Please enter expiration date.
                                                </div>
				                            </div>
				                        </div>
				                        <div class="col-sm-6">
				                            <div class="form-group">
				                                <label for="cvc">Security code</label>
				                                <input class="form-control" name="cvc" id="cvc" type="text" placeholder="123" autocomplete="cc-csc" required>
                                                <div class="invalid-feedback">
                                                    Please enter security code.
                                                </div>
				                            </div>
				                        </div>
				                    </div>
				                    <div class="row">
				                        <div class="col-sm-12">
				                            <div class="form-group">
												<button href="#" name="give" class="btn btn-icon w-100" type="submit"><i class="material-icons">credit_card</i>Give</button>
												<?php echo ($checkout_message!='' ? $checkout_message : ''); ?>
				                            </div>
				                        </div>
				                    </div>
				                </div>
				                
				            </div>

				      	</div>*/?>

			      	</div>
			    </div>
			</div>
			
            </form>
            
		</section>

	</div>

	<?php include(SITE_PATH.'includes/footer.php'); ?>
	<script type="text/javascript" src="<?php echo SITE_URL; ?>assets/js/jquery.formatCurrency-1.4.0.js"></script>
	<script>
	$(document).ready(function(){
		$('#custom-amount').blur(function(){
			$('#custom-amount').formatCurrency({'symbol':''});
		});.		

		// ✅MHZ: added this to recalculate total on page load (handles browser back button)
		function recalculateTotal() {
			var selectedAmount = $('input[name="amount"]:checked').val();
			var amount;

			if (selectedAmount === 'custom') {
				amount = parseFloat($('input[name="custom-amount"]').val());
			} else {
				amount = parseFloat(selectedAmount);
			}

			if (!isNaN(amount) && amount > 0) {
				$('input[name="theamount"]').val(amount);
				if ($('#pay-processing-fee').is(':checked')) {
					amount = amount / (1 - <?php echo $comm; ?>);
				}
				amount = amount.toFixed(2);
				$('#total-payable span').html('£' + amount);
			}
		}

		recalculateTotal();

	});
    
    $('input[name="amount"],input[name="custom-amount"]').change(function(){
        var amount = $(this).val();
        if (amount==='custom') {
            amount = $('input[name="custom-amount"]').val();
        }
        if (amount!=='') {
            $('input[name="theamount"]').val(amount);
            amount = parseFloat(amount);
            if ($('#pay-processing-fee').is(':checked')) {
                amount = amount / (1-<?php echo $comm; ?>);
            }                
            amount = amount.toFixed(2);
            $('#total-payable span').html('£'+amount);
        }
    });
    $('#pay-processing-fee').click(function() {
        var amount = parseFloat($('input[name="theamount"]').val());
        if ($(this).is(':checked')) {
            amount = amount / (1-<?php echo $comm; ?>);
        }
        amount = amount.toFixed(2);
        $('#total-payable span').html('£'+amount);
    });
        
	</script>
</body>
</html>