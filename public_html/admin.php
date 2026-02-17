<?php 
if (me('is_admin')!='1'):
    header("Location: ".SITE_URL.'login/?logout&redirect=admin');
	exit;
endif;

if (isset($_GET["maintenance"])):
	$maintenance = mysqli_real_escape_string($myg_db, $_GET["maintenance"]);
	mysqli_query($myg_db, "update `myg_options` set `value` = '".$maintenance."' where `option` = 'maintenance_mode'");
	header("Location: ".SITE_URL.'admin/');
	exit;
endif;
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Admin";
	include(SITE_PATH.'includes/header.php'); ?>

    <div id="main">

		<section id="admin" class="bg-light">
			<div class="container py-5">
				<div class="row">
					<div class="col-12">
						<h1>MyGratuity Admin</h1>
            			<ul class="nav nav-tabs mt-4" id="my-account-tabs" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab" aria-controls="reports" aria-selected="true">Reports</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="resources-tab" data-bs-toggle="tab" data-bs-target="#resources" type="button" role="tab" aria-controls="resources" aria-selected="false">Resources</button>
							</li>
						</ul>
						<div class="tab-content" id="my-account-tab-content">
							<div class="tab-pane fade show active py-5" id="reports" role="tabpanel" aria-labelledby="reports-tab">
                            	<?php include(SITE_PATH.'includes/template-parts/reports.php'); ?>
							</div>
							<div class="tab-pane fade py-5" id="resources" role="tabpanel" aria-labelledby="resources-tab">
								<?php include(SITE_PATH.'includes/template-parts/resources-admin.php'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

    <?php include(SITE_PATH.'includes/footer.php'); ?>
	<script>
    function download_event() { $('#download-report').attr("href", "<?php echo SITE_URL; ?>csv/?admin=1&date="+$('#datepicker span').html().replace(' - ', '-')); }
    $('#datepicker').on('apply.daterangepicker', function(ev, picker) { download_event(); });
    $(document).ready(function() { download_event(); });
    </script>

</body>
</html>