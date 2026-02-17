<?php 
if (me('id')!='' && isset($_GET["send-again"])):
    $email = me('email');
    $name = me('name');
    $hash = md5($email.me('password'));
    send_email($email, "Verify your MyGratuity Account", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
		<p>Hi ".$name.",</p>
		<p>Great News! You are almost signed up for MyGratuity.</p>
		<p>We just need you to confirm that its actually you signing up. Simply click the button below to confirm finish setting up your account.</p>
		<p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."verify?email=".$email."&hash=".$hash."'>Verify your account now</a></p>
		<p>Once your account is live you will be able to start receiving Gratuity from your customers right away so click the button now.</p>
		<p>Looking forward to having you on board</p>
		<p>The MyGratuity Team</p>");
endif;

if(isset($_GET["email"]) && isset($_GET["hash"])):
    $email = mysqli_real_escape_string($myg_db, $_GET["email"]);
    $me = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name`, `password`, `verified` from `myg_gratuitees` where `email` = '".$email."'"));
    if ($_GET["hash"]==md5($email.$me["password"])):
        if ($me["verified"]!='1'):
            mysqli_query($myg_db, "update `myg_gratuitees` set `verified` = '1' where `email` = '".$email."'");
            $name = $me["name"];
            send_email($email, "Your new MyGratuity Account", "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
            <p>Congratulations ".$name.",</p>
            <p>You have successfully signed up to MyGratuity and can now start receiving Gratuity from your customers.</p>
            <p>Your customers can now see you when they search MyGratuity so you need to make sure that you deliver great service and tell them how they can give Gratuity to you.</p>
            <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."login'>Log into your account now</a></p>
            <p>Here are some top tips for getting the most out of your new account:</p>
            <ol>
                <li>Head to the resources section of your account where you will find lots of promotional material to help advertise that you are now part of MyGratuity and how they can give to you.</li>
                <li>Get your employer involved! When they become engaged you will boost the awareness of your customers which will help increase your Gratuity earning potential.</li>
                <li>Get your colleagues involved - when everyone working at a business has a MyGratuity account you will see far more Gratuity coming from customers.</li>
                <li>Finally, keep offering the great service and see the Gratuity start rolling in!</li>
            </ol>
            <p>Its great to have you on board and look forward to supporting you.</p>
            <p>The MyGratuity Team</p>");
        endif;

        header("Location: ".SITE_URL.'personal-details?verified=1');
	    exit;
    endif;
endif;
?>
<!DOCTYPE html>
<html id="not-found">
<head>

    <title>Verify your account - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

    <div id="main">

        <section class="bg-light">
			<div class="container">
                <div class="row">
					<div class="col-12" style="max-width:333px">
                        <div class="not-found-icon"><span class="material-icons">workspace_premium</span></div>
						<h1>Verify your account</h1>
					    <p class="mb-3">We have sent you an email. Please click on the link in the email to verify your account. Please do not forget to check your spam folder.</p>
                        <?php if (me('id')!=''): ?>
                        <a href="<?php echo SITE_URL.'verify?send-again=1'; ?>" id="send-again" class="btn btn-primary rounded-pill d-none">Send Email Again</a>
                        <small id="countdown-timer"><strong>If you haven't received the verification email, you can request a new email after 300 seconds.</strong></small>
                        <?php endif; ?>
					</div>
                </div>
            </div>
        </section>

    </div>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	
    <?php if (me('id')!=''): ?>
    <script>
    $(document).ready(function() {
        var seconds = 300;
        setInterval(function(){
        seconds = seconds - 1;
        if (seconds===0) {
            $('#countdown-timer').html("").addClass('d-none');
            $('#send-again').removeClass('d-none');
        } else {
            $('#countdown-timer').html( "<strong>If you haven't received the verification email, you can request a new email after " + seconds + " seconds.</strong>");
        }
        }, 1000);
    });
    </script>
    <?php endif; ?>
</body>
</html>