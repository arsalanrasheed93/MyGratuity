<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$comm = floatval(get_option('commission_rate'))/100;

if (!isset($_GET["checkout_id"]) || !isset($_GET["transaction_code"]) || !isset($_GET["transaction_id"])):
    header("Location: ".SITE_URL);
	exit;
endif;
$checkoutId = mysqli_real_escape_string($myg_db, strip_tags($_GET["checkout_id"]));
$transaction = mysqli_query($myg_db, "select * from `myg_checkouts` where `checkout_id` = '".$checkoutId."' and `transaction_code` = '' and `transaction_id` = ''") or die(mysqli_error($myg_db));
if (mysqli_num_rows($transaction)<1):
    header("Location: ".SITE_URL);
	exit;
endif;

$tr = mysqli_fetch_assoc($transaction);
$gratuitees = json_decode($tr["gratuitees"]);

$i=0;
$in='';
foreach ($gratuitees as $grat):
    $in .= ($i!=0 ? ',' : '').$grat;
    $i++;
endforeach;

if ($in!=''):
    $amount = $tr["amount"];
    $gratuiter_fee = $tr["gratuiter_fee"];
    $name = mysqli_real_escape_string($myg_db, strip_tags($tr["name"]));
    $personal_message = $tr["personal_message"];
    $confirmation = mysqli_real_escape_string($myg_db, strip_tags($tr["confirmation"]));
    $transaction_code = mysqli_real_escape_string($myg_db, strip_tags($_GET["transaction_code"]));
    $transaction_id = mysqli_real_escape_string($myg_db, strip_tags($_GET["transaction_id"]));
    
    $now = date('Y-m-d H:i:s');

    mysqli_query($myg_db, "update `myg_checkouts` set `name` = '".$name."', `date` = '".$now."', `transaction_code` = '".$transaction_code."', `transaction_id` = '".$transaction_id."' where `checkout_id` = '".$checkoutId."'") or die(mysqli_error($myg_db));

    $grts = mysqli_query($myg_db, "select `id`, `email`, `name`, `nickname` from `myg_gratuitees` where `id` IN (".$in.")") or die(mysqli_error($myg_db));
    $i=0;
    $names = '';
    $nog = mysqli_num_rows($grts);
    while ($sv = mysqli_fetch_assoc($grts)):
        $gratuitee_id = $sv["id"];
        $total_amount = formatMoney($amount / $nog);
        if ($gratuiter_fee!=0):
            $fee = 0;
            $gr_fee = formatMoney($gratuiter_fee / $nog);
        else:
            $fee = formatMoney($total_amount * $comm);
            $gr_fee = 0;
        endif;
        $retained_amount = $total_amount - $fee;
        
        $save = mysqli_query($myg_db, "insert into `myg_gratuity_received`
        (`gratuitee_id`,`gratuiter_name`,`date`,`personal_message`,`total_amount`,`fee`,`gratuiter_fee`,`retained_amount`,`payment_confirmation_id`,`confirmation_email`)
        values ('".$gratuitee_id."','".$name."','".$now."','".$personal_message."','".formatMoney($total_amount)."','".formatMoney($fee)."','".formatMoney($gr_fee)."','".formatMoney($retained_amount)."','".$transaction_code."','".$confirmation."')") or die(mysqli_error($myg_db));

        $email = $sv["email"];
        $myname = $sv["name"];
        $names .= ($i!=0 ? ' and ' : '').$sv["nickname"];
        $i++;

        $last = mysqli_query($myg_db, "update `myg_gratuitees` set `last_activity` = '".$now."' where `id` = '".$gratuitee_id."'") or die(mysqli_error($myg_db));

        send_email($email, "You have a new Gratuity", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
        <p>Hi ".stripslashes(stripslashes($myname))."!</p>
        <p>Great News. You have just received a Gratuity!</p>
        <p>".($name!='' ? stripslashes(stripslashes($name)) : 'Someone anonymous')." has given you £".formatMoney($total_amount)." for your great work.</p>
        ".($personal_message!='' ? "<p>They also left you a personal message for you:</p>
        <p style='border:1px solid #ccc;border-radius:5px;background-color:#F5F5F5;padding:20px;margin:20px 0'>".stripslashes(nl2br(str_replace('\r\n', '<br><br>', $personal_message)))."</p>" : "")."
        <p>Log in to your account for full details of your gratuities.</p>
        <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."login'>Log in now</a></p>
        <p>Best wishes</p>
        <p>The MyGratuity Team</p>");

    endwhile;

    if ($confirmation!=''):
        $all_staff = $tr["all_staff"];
		if ($all_staff):
			if ($tr["business_id"]!='0'):
				$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name` from `myg_businesses` where `id` = '".$tr["business_id"]."'"));
				$biz_name = " at ".$biz["name"];
			else:
				$biz_name = '';
			endif;
		endif;
        send_email($confirmation, "Your Gratuity Confirmation", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
        <p>Hello".($name!='' ? ' '.stripslashes(stripslashes($name)) : '').",</p>
        <p>You have successfully given your gratuity of £".formatMoney($amount)." to ".($all_staff ? 'all staff'.$biz_name : stripslashes(stripslashes($names)))."</p>
        <p>They will be so pleased that you appreciate their hard work!</p>
        <p>Keep up the good work and reward others that make you feel special.</p>
        <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."'>Click here to return to MyGratuity</a></p>
        <p>Best Wishes</p>
        <p>The MyGratuity Team</p>");
    endif;
endif;
?>
<!DOCTYPE html>
<html>
<head>

    <title>Confirmation  - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Confirmation";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main">

        <section id="confirmation">
            <div class="container">
                <div class="row pt-9 pb-9">
                    <div class="col-12 py-5 text-center">
        
                        <h1 class="mb-5">Payment Successful!</h1>

                        <h3>Your Gratuity is now winging its way over to your chosen Gratuitee(s)</h3>

                        <p class="mb-5">They will be so pleased with your thanks for their hard work. Life's a little better when we reward good things. Please note your transaction code in case you need it:</p>

                        <h2 class="mb-5"><?php echo $transaction_code; ?></h2>

                        <p><a href="<?php echo SITE_URL.'search/'; ?>" class="btn btn-primary rounded-pill">Return to search page</a></p>

                    </div>
                </div>
            </div>
        </section>

    </div>

	<?php include(SITE_PATH.'includes/footer.php'); ?>
	
</body>
</html>