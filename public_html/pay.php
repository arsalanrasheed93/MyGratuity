<?php
$checkoutId = mysqli_real_escape_string($myg_db, strip_tags($_GET["checkout-id"]));
$check = mysqli_query($myg_db, "select `checkout_id` from `myg_checkouts` where `checkout_id` = '".$checkoutId."' and `transaction_id` != ''") or die(mysqli_error($myg_db));
if (mysqli_num_rows($check)>0):
	header("Location: ".SITE_URL);
	exit;
endif;
?>
<!DOCTYPE html>
<html>
<head>

    <title>Payment  - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Payment";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main" class="overflow-hidden">
        
        <div class="row">
            <div class="col-md-12 position-relative">
                <div id="sumup-card" style="width: 100%; max-width:100%">
                </div>
                <div id="pay-loading" class="d-none">Payment processing, please do not exit page...</div>
            </div>
        </div>

    </div>

	<?php include(SITE_PATH.'includes/footer.php'); ?>
	
    <script type="text/javascript" src="https://gateway.sumup.com/gateway/ecom/card/v2/sdk.js"></script>
    <script type="text/javascript">
        SumUpCard.mount({
            checkoutId: '<?php echo $checkoutId; ?>',
            onResponse: function(type, body) {
                console.log(body);
                if(type=='sent') { $('#pay-loading').removeClass('d-none'); }
                if((typeof(body.status) != "undefined" && body.status !== null) || type==='invalid' || type==='auth-screen') {
                    if (type!='invalid' && type!='auth-screen') {
                        if (body.status===409) { alert('This transaction is already completed! Please start a new transaction.'); location.href = '<?php echo SITE_URL; ?>'; }
                        else if (body.status==='PAID' || body.status==='PENDING') { location.href = '<?php echo SITE_URL; ?>confirmation?checkout_id='+body.id+'&transaction_code='+body.transaction_code+'&transaction_id='+body.transaction_id; }
                        else { alert('Payment is unsuccessful! Please try again.'); location.href = '<?php echo SITE_URL; ?>search'; }
                    }
                    $('#pay-loading').addClass('d-none');
                }
            }
        });
    </script>
</body>
</html>