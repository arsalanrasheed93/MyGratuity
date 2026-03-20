<?php
$checkoutId = mysqli_real_escape_string($myg_db, strip_tags($_GET["checkout-id"]));
$check = mysqli_query($myg_db, "select `checkout_id` from `myg_checkouts` where `checkout_id` = '".$checkoutId."' and `transaction_id` != ''") or die(mysqli_error($myg_db));
if (mysqli_num_rows($check)>0):
	header("Location: ".SITE_URL);
	exit;
endif;

$checkout_row = mysqli_fetch_assoc(mysqli_query($myg_db, "select `amount`, `gratuiter_fee` from `myg_checkouts` where `checkout_id` = '".$checkoutId."' limit 1"));
if (!$checkout_row) {
	header("Location: ".SITE_URL);
	exit;
}
$total_amount = (float)$checkout_row['amount'] + (float)$checkout_row['gratuiter_fee'];
if ($total_amount <= 0) {
	header("Location: ".SITE_URL);
	exit;
}
$total_amount = number_format($total_amount, 2, '.', '');

// Payment wallet config from includes/setup.php from includes/setup.php
$su_merchant_code   = SUMUP_MERCHANT_CODE;
$su_merchant_name   = SUMUP_MERCHANT_NAME;
$gp_merchant_id     = PAY_GOOGLE_MERCHANT_ID;
$gp_google_env      = PAY_GOOGLE_ENV;
$gp_enabled         = ($su_merchant_code !== '' && $gp_merchant_id !== '');
$google_pay_config  = ($gp_merchant_id !== '' && $su_merchant_name !== '') ? ['merchantId' => $gp_merchant_id, 'merchantName' => $su_merchant_name] : null;
$ap_enabled         = true;
// $apple_pay_domain   = parse_url(SITE_URL, PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? '');
$apple_pay_domain   = APPLE_PAY_DOMAIN;
?>
<!DOCTYPE html>
<html>
<head>

    <title>Payment  - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>
	<style>
		.pay-wallet-card { margin: 0 auto 30px; max-width: 500px; width: 100%; box-sizing: border-box; }
		.pay-wallet-buttons { display: flex; flex-direction: row; align-items: center; gap: 12px; flex-wrap: nowrap; }
		.pay-wallet-buttons .wallet-btn,
		.pay-wallet-buttons .gpay-button-wrap { width: 100% !important; min-width: 0 !important; max-width: none !important; height: 48px !important; flex: 1 1 0 !important; box-sizing: border-box; }
		.pay-wallet-buttons .wallet-btn { background: #000; color: #fff; border: none; border-radius: 4px; font-size: 16px; font-family: inherit; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0 16px; }
		.pay-wallet-buttons .wallet-btn:hover { background: #333; color: #fff; }
		.pay-wallet-buttons .wallet-btn .wallet-btn-inner { display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
		.pay-wallet-buttons .wallet-btn .gpay-icon { width: 24px; height: 24px; flex-shrink: 0; display: inline-flex; align-items: center; }
		.pay-wallet-buttons .wallet-btn .gpay-icon svg { display: block; vertical-align: middle; }
		/* Google Pay: minimum 8dp clear space on all sides (brand guidelines) */
		.gpay-button-wrap { display: flex; align-items: center; min-height: 48px; padding: 8px 0; box-sizing: border-box; }
		.gpay-button-wrap > div { width: 100% !important; min-width: 0 !important; }
		.gpay-button-wrap button { min-height: 40px !important; }
		@media (max-width: 576px) {
			.pay-wallet-buttons { flex-direction: column; }
			.pay-wallet-buttons .wallet-btn,
			.pay-wallet-buttons .gpay-button-wrap { width: 100% !important; min-width: 100% !important; max-width: 100% !important; flex: 0 0 auto !important; }
		}
	</style>
</head>

<body class="bg-light">

	<?php 
	$header_title = "Payment";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main" class="overflow-hidden">
        
        <div class="row">
            <div class="col-md-12 pb-5 pt-5 position-relative px-2 px-md-3" style="max-width: 976px; margin: 0 auto; width: 100%; box-sizing: border-box;">
                <div id="sumup-card" style="width: 100%; max-width: 100%; min-height: 320px;"></div>
                <div id="sumup-card-error" class="d-none alert alert-warning mt-2" role="alert" style="max-width: 476px; margin: 0 auto;">
                    <strong>Card form unavailable.</strong> You can try refreshing the page, or use Google Pay / Apple Pay below. If it keeps happening, check that your SumUp domain and checkout are valid in the SumUp Dashboard.
                </div>
                <div id="pay-loading" class="d-none">Payment processing, please do not exit page...</div>
                
                <div class="pay-wallet-card">
                    <p class="mb-1 fw-bold">Total: £<?php echo htmlspecialchars($total_amount); ?></p>
                    <p class="mb-2 small text-muted">Or pay with</p>
                    <div class="pay-wallet-buttons">
                    <button type="button" id="apple-pay-button" class="wallet-btn">Pay with &#63743; Pay</button>
                    <div id="google-pay-button-container" class="gpay-button-wrap" aria-label="Google Pay" style="min-width:0;"></div>
                    </div>
                </div>
               
            </div>
        </div>

    </div>

	<?php include(SITE_PATH.'includes/footer.php'); ?>
	
    <script type="text/javascript" src="https://gateway.sumup.com/gateway/ecom/card/v2/sdk.js"></script>
    <?php if ($gp_enabled): ?>
    <script>
        window.initGooglePayWhenReady = function() {};
    </script>
    <script async src="https://pay.google.com/gp/p/js/pay.js" id="google-pay-js" onload="if(window.initGooglePayWhenReady) window.initGooglePayWhenReady();"></script>
    <?php endif; ?>
    <script type="text/javascript">
        var checkoutId = '<?php echo addslashes($checkoutId); ?>';
        var siteUrl = '<?php echo rtrim(SITE_URL, '/'); ?>' + '/';

        function onPaymentSuccess(res) {
            if (!res || !res.response) return;
            var r = res.response;
            if (r.status === 409) { alert('This transaction is already completed!'); location.href = siteUrl; return; }
            if (r.status === 'PAID' || r.status === 'PENDING') {
                location.href = siteUrl + 'confirmation?checkout_id=' + (r.id || checkoutId) + '&transaction_code=' + (r.transaction_code || '') + '&transaction_id=' + (r.transaction_id || '');
                return;
            }
            alert('Payment unsuccessful. Please try again.');
            location.href = siteUrl + 'search';
        }

        if (typeof SumUpCard !== 'undefined') {
        SumUpCard.mount({
            checkoutId: '<?php echo $checkoutId; ?>',
            onResponse: function(type, body) {
                if (type === 'sent') document.getElementById('pay-loading').classList.remove('d-none');
                if ((typeof body.status !== 'undefined' && body.status !== null) || type === 'invalid' || type === 'auth-screen') {
                    if (type !== 'invalid' && type !== 'auth-screen') {
                        if (body.status === 409) { alert('This transaction is already completed!'); location.href = siteUrl; }
                        else if (body.status === 'PAID' || body.status === 'PENDING') { location.href = siteUrl + 'confirmation?checkout_id=' + body.id + '&transaction_code=' + body.transaction_code + '&transaction_id=' + body.transaction_id; }
                        else { alert('Payment unsuccessful. Please try again.'); location.href = siteUrl + 'search'; }
                    }
                    document.getElementById('pay-loading').classList.add('d-none');
                }
            }
        });
        } else {
            document.getElementById('sumup-card-error').classList.remove('d-none');
        }

        <?php if ($gp_enabled): ?>
        function initGooglePay() {
            var total = '<?php echo addslashes($total_amount); ?>';
            var merchantName = '<?php echo addslashes($su_merchant_name); ?>';
            var gatewayMerchantId = '<?php echo addslashes($su_merchant_code); ?>';
            var googleMerchantId = '<?php echo addslashes($gp_merchant_id); ?>';
            var container = document.getElementById('google-pay-button-container');
            if (!container) return;
            if (typeof google === 'undefined' || !google.payments || !google.payments.api.PaymentsClient) {
                setTimeout(initGooglePay, 100);
                return;
            }

            var paymentsClient = new google.payments.api.PaymentsClient({
                environment: '<?php echo addslashes($gp_google_env); ?>',
                merchantInfo: { merchantId: googleMerchantId, merchantName: merchantName }
            });

            var paymentDataRequest = {
                apiVersion: 2,
                apiVersionMinor: 0,
                merchantInfo: { merchantId: googleMerchantId, merchantName: merchantName },
                allowedPaymentMethods: [{
                    type: 'CARD',
                    parameters: { allowedAuthMethods: ['PAN_ONLY', 'CRYPTOGRAM_3DS'], allowedCardNetworks: ['MASTERCARD', 'VISA'] },
                    tokenizationSpecification: { type: 'PAYMENT_GATEWAY', parameters: { gateway: 'sumup', gatewayMerchantId: gatewayMerchantId } }
                }],
                transactionInfo: { totalPriceStatus: 'FINAL', totalPriceLabel: 'Total', totalPrice: total, currencyCode: 'GBP', countryCode: 'GB' }
            };

            var isReadyRequest = {
                apiVersion: 2,
                apiVersionMinor: 0,
                allowedPaymentMethods: paymentDataRequest.allowedPaymentMethods
            };

            // function sendPaymentToBackend(paymentData) {
            //     document.getElementById('pay-loading').classList.remove('d-none');
            //     var form = new FormData();
            //     form.append('action', 'process_google_pay');
            //     form.append('checkout_id', checkoutId);
            //     form.append('google_pay', JSON.stringify(paymentData));
            //     fetch(siteUrl + 'ajax/sumup-wallet.php', { method: 'POST', body: form })
            //         .then(function(r) { return r.json(); })
            //         .then(function(data) {
            //             document.getElementById('pay-loading').classList.add('d-none');
            //             if (data && data.ok) onPaymentSuccess(data);
            //             else alert('Google Pay failed. Please try card below.');
            //         })
            //         .catch(function() {
            //             document.getElementById('pay-loading').classList.add('d-none');
            //             alert('Google Pay failed. Please try card below.');
            //         });
            // }

            function sendPaymentToBackend(paymentData) {
                document.getElementById('pay-loading').classList.remove('d-none');
                var form = new FormData();
                form.append('action', 'process_google_pay');
                form.append('checkout_id', checkoutId);
                form.append('google_pay', JSON.stringify(paymentData));
                fetch(siteUrl + 'ajax/sumup-wallet.php', { method: 'POST', body: form })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        document.getElementById('pay-loading').classList.add('d-none');
                        if (data && data.ok) {
                            var res = data.response;
                            // 3DS challenge required
                            if (res.status === 'PENDING' && res.next_step && res.next_step.url) {
                                handle3DS(res.next_step, res.id || checkoutId);
                            } else {
                                onPaymentSuccess(data);
                            }
                        } else {
                            alert('Google Pay failed. Please try card below.');
                        }
                    })
                    .catch(function() {
                        document.getElementById('pay-loading').classList.add('d-none');
                        alert('Google Pay failed. Please try card below.');
                    });
            }

            function handle3DS(nextStep, checkoutId) {
                // Step 1: fire the pre_action (fingerprinting) in a hidden iframe
                if (nextStep.pre_action && nextStep.pre_action.url) {
                    var fpForm = document.createElement('form');
                    fpForm.method = nextStep.pre_action.method || 'POST';
                    fpForm.action = nextStep.pre_action.url;
                    fpForm.target = 'fp-iframe';
                    // attach any pre_action payload fields
                    var prePayload = nextStep.pre_action.payload || {};
                    Object.keys(prePayload).forEach(function(k) {
                        var inp = document.createElement('input');
                        inp.type = 'hidden'; inp.name = k; inp.value = prePayload[k];
                        fpForm.appendChild(inp);
                    });
                    var fpIframe = document.createElement('iframe');
                    fpIframe.name = 'fp-iframe';
                    fpIframe.style.cssText = 'display:none;width:0;height:0;border:0;';
                    document.body.appendChild(fpIframe);
                    document.body.appendChild(fpForm);
                    fpForm.submit();
                }

                // Step 2: show the main 3DS challenge in a visible iframe overlay
                var overlay = document.createElement('div');
                overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:9999;display:flex;align-items:center;justify-content:center;';

                var box = document.createElement('div');
                box.style.cssText = 'background:#fff;border-radius:8px;padding:16px;width:90%;max-width:480px;';
                box.innerHTML = '<p style="margin:0 0 10px;font-weight:bold;">Bank verification required</p>';

                var iframe = document.createElement('iframe');
                iframe.name = '3ds-iframe';
                iframe.style.cssText = 'width:100%;height:400px;border:none;';

                box.appendChild(iframe);
                overlay.appendChild(box);
                document.body.appendChild(overlay);

                // POST to the 3DS URL inside the iframe
                var form = document.createElement('form');
                form.method = nextStep.method || 'POST';
                form.action = nextStep.url;
                form.target = '3ds-iframe';
                var payload = nextStep.payload || {};
                Object.keys(payload).forEach(function(k) {
                    var inp = document.createElement('input');
                    inp.type = 'hidden'; inp.name = k; inp.value = payload[k];
                    form.appendChild(inp);
                });
                document.body.appendChild(form);
                form.submit();

                // Step 3: poll SumUp until status changes from PENDING
                pollCheckoutStatus(checkoutId, overlay);
            }

            function pollCheckoutStatus(checkoutId, overlay) {
                var attempts = 0;
                var maxAttempts = 40; // 40 × 3s = 2 minutes max
                var timer = setInterval(function() {
                    attempts++;
                    var form = new FormData();
                    form.append('action', 'get_checkout_status');
                    form.append('checkout_id', checkoutId);
                    fetch(siteUrl + 'ajax/sumup-wallet.php', { method: 'POST', body: form })
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            if (data && data.status && data.status !== 'PENDING') {
                                clearInterval(timer);
                                if (overlay) overlay.remove();
                                onPaymentSuccess({ response: data });
                            } else if (attempts >= maxAttempts) {
                                clearInterval(timer);
                                if (overlay) overlay.remove();
                                alert('Payment timed out. Please check your email for confirmation.');
                                location.href = siteUrl;
                            }
                        });
                }, 3000);
            }

            function onGooglePaymentButtonClicked() {
                paymentsClient.loadPaymentData(paymentDataRequest)
                    .then(function(paymentData) {
                        sendPaymentToBackend(paymentData);
                    })
                    .catch(function(err) {
                        if (err.statusCode !== 'CANCELED') {
                            console.error('Google Pay error', err);
                            alert('Google Pay failed. Please try card below.');
                        }
                    });
            }

            paymentsClient.isReadyToPay(isReadyRequest).then(function(response) {
                if (response.result) {
                    var buttonOptions = {
                        buttonColor: 'black',
                        buttonType: 'pay',
                        buttonSizeMode: 'fill',
                        buttonRadius: 4,
                        onClick: onGooglePaymentButtonClicked
                    };
                    var button = paymentsClient.createButton(buttonOptions);
                    container.innerHTML = '';
                    container.appendChild(button);
                }
            }).catch(function(err) {
                console.error('Google Pay isReadyToPay', err);
            });
        }
        window.initGooglePayWhenReady = initGooglePay;
        <?php endif; ?>

        <?php if ($ap_enabled): ?>
        (function initApplePay() {
            var applePayBtn = document.getElementById('apple-pay-button');
            if (!applePayBtn) return;
            var totalAmount = '<?php echo addslashes($total_amount); ?>';
            var applePayDomain = '<?php echo addslashes($apple_pay_domain); ?>';

            applePayBtn.addEventListener('click', function() {
                if (!window.ApplePaySession) {
                    alert('Apple Pay is not supported in this browser.');
                    return;
                }
                if (!ApplePaySession.canMakePayments()) {
                    alert('Apple Pay is not available on this device.');
                    return;
                }
                var version = ApplePaySession.supportsVersion(3) ? 3 : 1;
                var request = {
                    countryCode: 'GB',
                    currencyCode: 'GBP',
                    supportedNetworks: ['visa', 'masterCard'],
                    merchantCapabilities: ['supports3DS'],
                    total: {
                        label: '<?php echo addslashes($su_merchant_name); ?>',
                        amount: totalAmount,
                        type: 'final'
                    }
                };
                var session = new ApplePaySession(version, request);

                session.onvalidatemerchant = function(event) {
                    var form = new FormData();
                    form.append('action', 'apple_pay_session');
                    form.append('checkout_id', checkoutId);
                    form.append('validation_url', event.validationURL);
                    form.append('context', applePayDomain);
                    fetch(siteUrl + 'ajax/sumup-wallet.php', { method: 'POST', body: form })
                        .then(function(r) { return r.json(); })
                        .then(function(merchantSession) {
                            session.completeMerchantValidation(merchantSession);
                        })
                        .catch(function(err) {
                            console.error('Apple Pay merchant validation failed', err);
                            session.abort();
                            alert('Apple Pay setup failed. Please try card or Google Pay.');
                        });
                };

                session.onpaymentauthorized = function(event) {
                    document.getElementById('pay-loading').classList.remove('d-none');
                    var token = event.payment.token;
                    var form = new FormData();
                    form.append('action', 'process_apple_pay');
                    form.append('checkout_id', checkoutId);
                    form.append('apple_pay', JSON.stringify(token));
                    fetch(siteUrl + 'ajax/sumup-wallet.php', { method: 'POST', body: form })
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            document.getElementById('pay-loading').classList.add('d-none');
                            if (data && data.ok) {
                                session.completePayment(ApplePaySession.STATUS_SUCCESS);
                                onPaymentSuccess(data);
                            } else {
                                session.completePayment(ApplePaySession.STATUS_FAILURE);
                                alert('Apple Pay failed. Please try card or Google Pay.');
                            }
                        })
                        .catch(function() {
                            document.getElementById('pay-loading').classList.add('d-none');
                            session.completePayment(ApplePaySession.STATUS_FAILURE);
                            alert('Apple Pay failed. Please try card or Google Pay.');
                        });
                };

                session.oncancel = function() { };

                session.begin();
            });
        })();
        <?php endif; ?>
    </script>
</body>
</html>