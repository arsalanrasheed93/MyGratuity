<?php
if (me('id')==''):
	$get = 'login/?redirect=my-account';
	if (isset($_GET["section"])):
		$get .= '&section='.$_GET["section"];
	endif;
	if (isset($_GET["venue"])):
		$get .= '&venue='.$_GET["venue"];
	endif;
	header("Location: ".SITE_URL.$get);
	exit;
endif;

if (me('verified')!='1'):
	header("Location: ".SITE_URL.'verify');
	exit;
endif;

if (me('nickname')==''):
	header("Location: ".SITE_URL.'personal-details/');
	exit;
endif;

if (me('bank_account_name')=='' && !me('is_admin')):
	header("Location: ".SITE_URL.'bank-details/');
	exit;
endif;

$jobs = mysqli_query($myg_db, "select `id` from `myg_jobs` where `gratuitee_id` = '".me('id')."' and `ceased` != '1'") or die(mysqli_error($myg_db));
if (mysqli_num_rows($jobs)<1):
	$grats = mysqli_query($myg_db, "select `id` from `myg_gratuity_received` where `gratuitee_id` = '".me('id')."'") or die(mysqli_error($myg_db));
	if (mysqli_num_rows($grats)<1 && !me('is_admin')):
		header("Location: ".SITE_URL.'tell-us-about-your-job/');
		exit;
	endif;
endif;
?>
<!DOCTYPE html>
<html>
<head>

    <title>My Account - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "My Account";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main">

		<section id="my-account" class="bg-light">
			<div class="container py-5">
				<div class="row">
					<div class="col-12">
						<h1>My Account</h1>
            			<ul class="nav nav-tabs mt-4" id="my-account-tabs" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active" id="information-tab" data-bs-toggle="tab" data-bs-target="#information" type="button" role="tab" aria-controls="information" aria-selected="true">Information</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="gratuity-received-tab" data-bs-toggle="tab" data-bs-target="#gratuity-received" type="button" role="tab" aria-controls="gratuity-received" aria-selected="true">Gratuity Received</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Profile</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="resources-tab" data-bs-toggle="tab" data-bs-target="#resources" type="button" role="tab" aria-controls="resources" aria-selected="false">Resources</button>
							</li>
							<?php $biz_admin=false;
							if (mysqli_num_rows(mysqli_query($myg_db, "select `id` from `myg_jobs` where `gratuitee_id` = '".me('id')."' and `is_business_admin` = '1'"))): $biz_admin=true; endif;
							if ($biz_admin): ?>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="business-admin-tab" data-bs-toggle="tab" data-bs-target="#business-admin" type="button" role="tab" aria-controls="business-admin" aria-selected="true">Business Admin</button>
							</li>
							<?php endif; ?>
						</ul>
						<div class="tab-content" id="my-account-tab-content">
							
							<div class="tab-pane fade show active py-5" id="information" role="tabpanel" aria-labelledby="information-tab">
								
								<?php include(SITE_PATH.'includes/template-parts/information.php'); ?>

							</div>
							
							<div class="tab-pane fade py-5" id="gratuity-received" role="tabpanel" aria-labelledby="gratuity-received-tab">
								
								<?php include(SITE_PATH.'includes/template-parts/gratuity-received.php'); ?>

							</div>

							<div class="tab-pane fade py-5" id="profile" role="tabpanel" aria-labelledby="profile-tab">
								
                            	<?php include(SITE_PATH.'includes/template-parts/profile.php'); ?>
                
							</div>
							
							<div class="tab-pane fade py-5" id="resources" role="tabpanel" aria-labelledby="resources-tab">
								
								<?php include(SITE_PATH.'includes/template-parts/resources.php'); ?>
								
							</div>

							<?php if ($biz_admin): ?>
							
							<div class="tab-pane fade py-5" id="business-admin" role="tabpanel" aria-labelledby="business-admin-tab">
								
								<?php include(SITE_PATH.'includes/template-parts/business-admin.php'); ?>

							</div>

							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

    <?php include(SITE_PATH.'includes/footer.php'); ?>
    <script>
      function download_event() { $('#download-report').attr("href", "<?php echo SITE_URL; ?>csv/?date="+$('#datepicker span').html().replace(' - ', '-')); }
      $('#datepicker').on('apply.daterangepicker', function(ev, picker) { download_event(); });
      $(document).ready(function() { download_event(); });
    
      $('body').on('change', '#business-venue-change', function(){
          var venue = $(this).val();
          location.href = "<?php echo SITE_URL; ?>my-account?venue=" + venue + '#business-admin';
      });
	  <?php if (isset($_GET["section"])): ?>
	  $(document).ready(function (){
		var element = '#<?php echo $_GET["section"]; ?>';
		if ($('#<?php echo $_GET["section"]; ?>-header').length>0) {
			element = '#<?php echo $_GET["section"]; ?>-header';
	  	}
	  	$(element+' button').trigger('click');
		setTimeout(function(){
			var scrollto = $(element).offset();
			scrollto = scrollto.top;	
			$('html, body').animate({
				scrollTop: scrollto
			}, 500);
		}, 500);
	  });
	  <?php endif; ?>
    </script>

</body>
</html>