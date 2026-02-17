<?php
include('includes/setup.php');

$_GET["page"] = trim($_GET["page"]);

if (get_option('maintenance_mode')=='true' && me('is_admin')==''):
    $nope = false;
    if (isset($_GET["page"])):
		$page = str_replace('/', '', $_GET["page"]);
        if ($page=='login' || $page=='forgot-password' || $page=='reset-password'): $nope = true; endif;
    endif;
    if (!$nope):
	    include(SITE_PATH.'includes/template-parts/maintenance.php');
        exit();
    endif;
endif;

$show_home = true; 
if (isset($_GET["page"])):
	if ($_GET["page"]!=''):
		$pg = explode('?',$_GET["page"]);
        if($pg[1]): $_GET = $_REQUEST = explode('&', $pg[1]); endif;
        $page = str_replace('/','',$pg[0]);
		$show_home = false;
        if (me('id')!='' && me('disabled')=='1' && $page=='my-account'):
            header("Location: ".SITE_URL.'login/?logout');
            exit;
        endif;
        if (file_exists(SITE_PATH.$page.'.php')):
            include(SITE_PATH.$page.'.php');
        else:
        include(SITE_PATH.'404.php');
        endif;
	endif;
endif;

if ($show_home): ?>
<!DOCTYPE html>
<html>
<head>

    <title>MyGratuity - Had great service? Reward the people that made you feel special!</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Home";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main">
		<section id="home-hero" class="bg-light">
			<div class="container">
		  		<div class="row pt-1 d-flex d-lg-none">
					<div class="col-6 col-sm-6 col-md-5 pe-5 offset-6">
						<div class="text-right">
				      		<img class="my-auto w-100" src="<?php echo SITE_URL; ?>assets/images/home-hero-image.png" />
						</div>
				    </div>
				</div>
		  		<div class="row pt-1 d-none d-lg-flex">
				  	<div class="col-lg-7 pe-lg-5 pt-9 pb-9 home-text-column">
						<div id="hero-carousel" class="carousel slide  carousel-fade" data-bs-ride="carousel">
							<button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
								<span class="carousel-control-prev-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Previous</span>
							</button>
							<button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
								<span class="carousel-control-next-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Next</span>
							</button>
							<div class="carousel-inner">
								<div class="carousel-item active">
									<h1><span>Had great service?</span> Reward the people that made you feel special!</h1>
								</div>
							  	<div class="carousel-item">
									<h2><span>The easiest way to give</span> a little something back to those that have given you great service.</h2>
								</div>
								<div class="carousel-item">
									<h2><span>Directly reward people</span> in our service industry that have gone the extra mile and given you more.</h2>
								</div>
								<div class="carousel-item">
									<h2><span>Someone made you feel special?</span> Give them something back and make them feel special too.</h2>
								</div>
							</div>
						</div>
				    	<h3 class="mt-2">Search to pay Gratuity now:</h3>
						<small class="mb-4 d-block">Select one or multiple search criteria.</small>
                        <?php $businesses = mysqli_query($myg_db, "select `id`, `name`, `town` from `myg_businesses` order by `name` asc") or die(mysqli_error($myg_db)); 
                        $bz = array();
                        $i=0;
                        while ($biz = mysqli_fetch_assoc($businesses)):
                            $bz[$i]["id"] = $biz["id"];
                            $bz[$i]["name"] = $biz["name"];
                            $bz[$i]["town"] = $biz["town"];
                            $i++;
                        endwhile;
                        ?>
						<form id="home-search" action="<?php echo SITE_URL; ?>search/">
                			<div class="d-flex">
                  				<input name="gratuitee" class="form-control form-control-lg fs-6" type="search" placeholder="Search for Gratuitee" aria-label="Search">
                  				<div class="search-business-field">
                            <input class="form-control me-2 form-control-lg rounded-pill fs-6 business-suggest" autocomplete="off" type="search" placeholder="Business / Venue" aria-label="Search" name="business">
                            <ul class="business-results"></ul>
                            <input type="hidden" name="business_id" />
                          </div>
                  				<input name="location" class="form-control form-control-lg fs-6 location" type="search" placeholder="Location" aria-label="Location">
                                <span class="material-icons get-location">gps_fixed</span>
                			</div>
                			<button name="search" class="btn btn-success btn-lg rounded-pill fs-6 w-100 mt-3" type="submit">Search</button>
					    </form>
              			<!--<a class="learn-more mb-4" href="#what-is-mygratuity">Learn more</a>-->
				    </div>
				    <div class="col-lg-5">
						<div class="row h-100 justify-content-center">
				      		<img class="my-auto" src="<?php echo SITE_URL; ?>assets/images/home-hero-image.png" />
						</div>
				    </div>
				</div>
			</div>
		</section>

		<section id="mobile-search-form" class="bg-dark d-block d-lg-none pb-9 pt-3">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div id="hero-carousel-mobile" class="carousel slide  carousel-fade" data-bs-ride="carousel">
							<button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel-mobile" data-bs-slide="prev">
								<span class="carousel-control-prev-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Previous</span>
							</button>
							<button class="carousel-control-next" type="button" data-bs-target="#hero-carousel-mobile" data-bs-slide="next">
								<span class="carousel-control-next-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Next</span>
							</button>
							<div class="carousel-inner">
								<div class="carousel-item active">
									<h1><span>Had great service?</span> Reward the people that made you feel special!</h1>
								</div>
							  	<div class="carousel-item">
									<h2><span>The easiest way to give</span> a little something back to those that have given you great service.</h2>
								</div>
								<div class="carousel-item">
									<h2><span>Directly reward people</span> in our service industry that have gone the extra mile and given you more.</h2>
								</div>
								<div class="carousel-item">
									<h2><span>Someone made you feel special?</span> Give them something back and make them feel special too.</h2>
								</div>
							</div>
						</div>
				    	<h3 class="mt-2">Search to pay Gratuity now:</h3>
						  <small class="mb-4 d-block">Select one or multiple search criteria.</small>
						  <form id="home-search" action="<?php echo SITE_URL; ?>search/">
							<div class="d-flex">
							<input name="gratuitee" class="form-control form-control-lg fs-6" type="search" placeholder="Search for Gratuitee" aria-label="Search">
							<div class="search-business-field">
                <input class="form-control me-2 form-control-lg rounded-pill fs-6 business-suggest" autocomplete="off" type="search" placeholder="Business / Venue" aria-label="Search" name="business">
                <ul class="business-results"></ul>
                <input type="hidden" name="business_id" />
              </div>
							<input name="location" class="form-control form-control-lg fs-6 location" type="search" placeholder="Location" aria-label="Location">
                            <span class="material-icons get-location">gps_fixed</span>
							</div>
							<button name="search" class="btn btn-success btn-lg rounded-pill fs-6 w-100 mt-3" type="submit">Search</button>
					    </form>
					</div>
				</div>
			</div>
		</section>

		<section id="what-is-mygratuity" class="bg-white">
			<div class="container">
		  		<div class="row pt-9 pb-9">
		  			<div class="col-md-8 offset-md-2 text-center">
					  	<h3 class="mb-4">MyGratuity is a brilliant way to let you say thank you to anyone that has given you that little extra and made you feel super special.</h3>
					  	<p>Maybe they gave you great service in a restaurant, went above and beyond when fixing your car or even just smiled and made you feel happy. You may also want to send appreciation to people you come across that showcase their talents to encourage them to do more. MyGratuity lets you quickly and simply give a little something directly back to the person that you think are amazing or made you feel awesome.</p>
					</div>
		  		</div>
			</div>
		</section>

		<section id="how-it-works" class="bg-light">
			<div class="container">
		  		<div class="row pt-9 pb-9 text-center">
				  	<div class="col-md-12 mb-4">
					  	<h2 class="mb-4">How it Works</h2>
					</div>
		  			<div class="col-md-4">
		  				<img src="<?php echo SITE_URL; ?>assets/images/gratuiter-icon.png">
					  	<h3 class="mb-4 mt-4">Gratuiter</h3>
					  	<p>You (the Gratuiter) decide that you wish to reward great service you have received or talent you have recognised.</p>
					</div>
					<div class="col-md-4">
						<img src="<?php echo SITE_URL; ?>assets/images/gratuity-icon.png">
					  	<h3 class="mb-4 mt-4">Gratuity</h3>
					  	<p>Search for the person you wish to reward (The Gratutitee) through one of our innovative search options. Select an amount (The Gratuity) that you wish to give to the Gratuitee as a token of your appreciation.</p>
					</div>
					<div class="col-md-4">
						<img src="<?php echo SITE_URL; ?>assets/images/gratuitee-icon.png">
					  	<h3 class="mb-4 mt-4">Gratuitee</h3>
					  	<p>The Gratuitee receives your Gratuity as their reward making their epic work feel extremely worthwhile.</p>
					</div>
					<div class="col-md-4 offset-md-4 text-center">
					  	<a href="<?php echo SITE_URL; ?>search/" class="btn btn-success btn-lg rounded-pill fs-6 mt-5 w-100">Give Now!</a>
					</div>
		  		</div>
			</div>
		</section>

		<section id="how-to-make-gratuity" class="bg-white">
			<div class="container">
		  		<div class="row pt-9 pb-9">
            <div class="col-md-12 mb-4 text-center">
					  	<h2 class="mb-4">How to make a Gratuity:</h2>
					  </div>
		  			<div class="col-lg-6 text-center text-lg-end">
					  	<img src="<?php echo SITE_URL; ?>assets/images/how-to-give-gratuity.jpg" />
					  </div>
					<div class="col-lg-6">
						<p>It couldn’t be simpler to give a gratuity to anyone you wish (so long as they have an account with us), just find the person(s) that you wish to give to and we will guide you through the process, it takes less than a minute! You can also leave a personal message to the person to show your appreciation.</p>
						<p>To find a person to give to you can use one of our helpful search features.</p>
						<div class="how-to-item">
							<h1>1</h1>
							<p><strong>Unique QR code:</strong> Use the persons unique QR code to take you directly to their personal MyGratuity page.</p>
						</div>
						<div class="how-to-item">
							<h1>2</h1>
							<p><strong>Search function:</strong> Use the search function to search for the person based on their name, unique MyGratuity username, the company they work for or the location of the company they work for.</p>
						</div>
						<div class="how-to-item">
							<h1>3</h1>
							<p><strong>Business QR code:</strong> Use the QR code of the employer of the person works for and you will find a list of employees that you can select person(s) that you wish to give to from.</p>
						</div>
						<div class="how-to-item">
							<h1>4</h1>
							<p><strong>Direct URL:</strong> Use the persons direct URL link to their own Gratuity page</p>
						</div>
            <p>Once you find the person you wish to reward follow the on screen steps and within second you will have shown you appreciation for them.</p>
					</div>
					<div class="col-md-4 offset-md-4 text-center">
					  	<a href="<?php echo SITE_URL; ?>search/" class="btn btn-primary btn-lg rounded-pill fs-6 mt-5 w-100">Search for a Grauitee</a>
					</div>
		  		</div>
			</div>
		</section>

		<section id="benefits-of-mygratuity" class="bg-light">
			<div class="container">
		  
		  		<div class="row pt-9 pb-9">
				    <div class="col-12">
				    	<h2 class="mb-5 text-center">Benefits of MyGratuity</h2>
				    	<ul>
				    		<li><i class="material-icons">task_alt</i>Allows great service to be rewarded</li>
							<li><i class="material-icons">timer</i>Extremely simple and only takes minutes to give a Gratuity</li>
							<li><i class="material-icons">savings</i>Allows people serving you to achieve a worthwile salary in a typically lower paid industry</li>
							<li><i class="material-icons">favorite</i>You can leave personal appreciation messages when you give a MyGratuity</li>
							<li><i class="material-icons">people</i>You choose who to give to, whether only your server or multiple people across a business</li>
							<li><i class="material-icons">shield</i>Gratuity is handled through our secure payment portal so you can be sure that your details and payment are safe</li>
							<li><i class="material-icons">admin_panel_settings</i>You can discretely give to any of our account holders that you feel deserve the reward</li>
							<li><i class="material-icons">thumb_up_alt</i>Giving a little appreciation can make people feel awesome!</li>
							<li><i class="material-icons">engineering</i>Rewarding talented people can give them means to practice and perfect their skills</li>
							<li><i class="material-icons">storefront</i>Covering many industries, lots of people can benefit from giving that little extra</li>
				    	</ul>
				    </div>
					<div class="col-md-4 offset-md-4 text-center">
					  	<a href="<?php echo SITE_URL; ?>search/" class="btn btn-success btn-lg rounded-pill fs-6 mt-5 w-100">Give Gratuity Now</a>
					</div>
				  </div>
				</div>
			</div>
		</section>

		<!--<section id="brand-logos" class="bg-dark">
			<div class="container-fluid">
		  		<div class="row pt-9 pb-9 overflow-hidden">
		  			<div class="col-md-12 text-center">
					  	<h2>Trusted by employees of household brands</h2>
		  				<div id="brands-carousel" class="carousel slide mt-5" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#brands-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#brands-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <div class="flex-grid">
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-1.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-2.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-3.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-4.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-5.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-6.jpg" class="d-block w-100" alt="..."></div>
						      </div> 
						    </div>
						    <div class="carousel-item">
						      <div class="flex-grid">
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-7.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-2.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-3.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-4.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-5.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-6.jpg" class="d-block w-100" alt="..."></div>
						      </div>
						    </div>
						  </div>
						</div>
						<div id="brands-carousel-mobile" class="carousel slide mt-5" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#brands-carousel-mobile" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#brands-carousel-mobile" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#brands-carousel-mobile" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <div class="flex-grid">
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-1.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-2.jpg" class="d-block w-100" alt="..."></div>
						      </div>
						    </div>
						    <div class="carousel-item">
						      <div class="flex-grid">
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-3.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-4.jpg" class="d-block w-100" alt="..."></div>
						      </div> 
						    </div>
						    <div class="carousel-item">
						      <div class="flex-grid">
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-5.jpg" class="d-block w-100" alt="..."></div>
						      	<div class="grid-item"><img src="<?php echo SITE_URL; ?>assets/images/restaurants/restaurant-logo-6.jpg" class="d-block w-100" alt="..."></div>
						      </div>
						    </div>
						  </div>
						</div>
					</div>
		  		</div>
			</div>
		</section>-->

		<section id="testimonials" class="bg-white pb-4">
			<div class="container">
		  		<div class="row pt-9 pb-9">
		  			<div class="col-md-8 offset-md-2 text-center">
					  	<div class="quotation"><span>“</span></div>
		  				<h2>Testimonials</h2>
		  				<div id="testimonials-carousel" class="carousel slide mt-5" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#testimonials-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#testimonials-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo SITE_URL; ?>assets/images/craig_testamonial_photo.jpeg" />
						      <h3>Craig G</h3>
						      <small></small>
						      <p>Wow! How easy was that!?!</p>
							  <p>What a great service to be able to tip my waiter in a matter of seconds! MyGratuity made it so easy for me to find the person I want to tip and also to actually tip them. In a cashless society this is a great option to show my appreciation and ensure that it goes to the people who truly deserve it.</p>
							  <p>Thanks for your service guys!</p>
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo SITE_URL; ?>assets/images/tash_testamonial_photo.jpg" />
						      <h3>Tash M</h3>
						      <small></small>
						      <p>I used MyGratuity to tip my waiter by using his unique QR code. Such an easy way give a tip.</p>
							  <p>I love the fact that I can support workers in the hospitality industry to keep it alive. In difficult times in hospitality I am so grateful that I can give a little back to those that make my rare nights out so special.</p>
							  <p>Whenever I can I now use MyGratuity.</p>
						    </div>
						  </div>
						  <!--<button class="carousel-control-prev" type="button" data-bs-target="#testimonials-carousel" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#testimonials-carousel" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>-->
						</div>
					</div>
		  		</div>
			</div>
		</section>

		<section id="faq" class="bg-light">
			<div class="container">
		  		<div class="row pt-9 pb-9">
		  			<div class="col-md-10 offset-md-1">
		  				<h2 class="text-center pb-5">FAQ's</h2>
						<div class="accordion" id="fag-accordion">
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-1">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="false" aria-controls="collapse-1">How do I find the person I want to give a tip to?</button>
						    </h2>
						    <div id="collapse-1" class="accordion-collapse collapse" aria-labelledby="faq-1" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						        <p>Simple, just use one of these 3 methods to find your chosen Gratuitee easily:</p>
								<p>1. Use the search on our homepage for your chosen Gratuitee(s) by using their name, unique username, employer name and/or employer location and if they are registered with us you will be able to find them. </p>
								<p>2. Use the Gratuitee's employers unique QR code to show all employees for that business. You should find your chosen Gratuitee in the list.</p>
								<p>3. Even easier still, each Gratuitee has their own unique QR code that you can scan which takes you directly their own Gratuity page.</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-2">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2">
						        How does the person I am giving the gratuity to get paid?
						      </button>
						    </h2>
						    <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-2" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						        <p>Once your Gratuity has been received by us, we pay directly in to the bank account of your chosen Gratuitee(s).</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-3">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
						        How is my payment safe?
						      </button>
						    </h2>
						    <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-3" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>Our PCI DSS compliant payment gateway is the trusted and chosen solution for thousands of businesses. By using a payment gateway you can be sure that the latest industry standards are used. Additionally we do not ask you to enter any payment details directly onto our site but through our payment gateway to ensure that you are protected.</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-4">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
						        Can I give a Gratuity to more than one person at a time?
						      </button>
						    </h2>
						    <div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="faq-4" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>Absolutely! Simply look up the business that you wish to give Gratuity to its employees and you will see all current employees listed. Select the Gratuitees that you wish to reward and the Gratuity amount will be evenly shared between all selected Gratuitees.</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-5">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false" aria-controls="collapse-5">
						        Will I get confirmation of my gratuity?
						      </button>
						    </h2>
						    <div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="faq-5" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>Yes, if you have provided an email address you will receive an email confirming that your Gratuity has been successfully processed.</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-6">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false" aria-controls="collapse-6">
						        How can I claim expenses from my employer for my gratuity?
						      </button>
						    </h2>
						    <div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="faq-6" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>This will depend on your own employers policy however if you enter your email address you will receive confirmation that you have paid a Gratuity that you will be able to use as evidence of the payment.</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-7">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-7" aria-expanded="false" aria-controls="collapse-7">
						        Will the person know it’s me who leaves the gratuity?
						      </button>
						    </h2>
						    <div id="collapse-7" class="accordion-collapse collapse" aria-labelledby="faq-7" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>Its up to you! You have the option to enter your name and/or a personal message or leave blank for an anonymous Gratuity. Leaving a personal message can mean as much to Gratuitee as the Gratuity itself!</p>
						      </div>
						    </div>
						  </div>
						  <div class="accordion-item">
						    <h2 class="accordion-header" id="faq-8">
						      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-8" aria-expanded="false" aria-controls="collapse-8">
						        What if I cant find the person I want to give a gratuity to?
						      </button>
						    </h2>
						    <div id="collapse-8" class="accordion-collapse collapse" aria-labelledby="faq-8" data-bs-parent="#fag-accordion">
						      <div class="accordion-body">
						       	<p>Only people registered with an account on MyGratuity can receive a Gratuity through our system.</p>
								<p>If you can't find the person you wish to give Gratuity to then why not suggest they set up an account today, it literally only takes a few minutes!</p>
						      </div>
						    </div>
						  </div>
						</div>
					</div>
		  		</div>
			</div>
		</section>

   	 	<section id="cta" class="bg-light">
			<div class="container pb-9">
		  		<div class="row bg-dark">
		  			<div class="col-md-8">
              			<h2><span>Reward the people</span> that made you feel special!</h2>
              			<p>MyGratuity let’s you say thank you to those that gave you great service. The simple steps let you give a Gratuity in as little as 30 seconds. Give a Gratuity today and make some else feel special too!</p>
            		</div>
					<div class="col-md-1"></div>
            		<div class="col-md-3">
              			<a href="<?php echo SITE_URL; ?>search/" class="btn btn-success btn-lg rounded-pill fs-6 mt-5 w-100">Give Gratuity Now!</a>
            		</div>
          		</div>
      		</div>
    	</section>

		<section id="ctas" class="bg-white">
			<div class="container pb-9">
				<div class="row">
					<div class="col-12 pt-9">
						<div class="flex-grid listing-grid grid-2">
                  			<div class="grid-item">
                    			<a href="<?php echo SITE_URL; ?>become-a-gratuitee/">
                        			<img src="<?php echo SITE_URL; ?>assets/images/gratuitee-2.jpg" />
              						<h4>Work in the services industry and want to receive Gratuity?</h4>
                    			</a>
              					<a href="<?php echo SITE_URL; ?>become-a-gratuitee/" class="btn btn-icon"><i class="material-icons">face</i>Find out more</a>
                  			</div>
                  			<div class="grid-item">
                    			<a href="<?php echo SITE_URL; ?>for-business/">
                        			<img src="<?php echo SITE_URL; ?>assets/images/business-1.jpg" />
                        			<h4>Run a business and want your employees to benefit?</h4>
                    			</a>
                    			<a href="<?php echo SITE_URL; ?>for-business/" class="btn btn-icon"><i class="material-icons">storefront</i>Find out more</a>
                  			</div>
						</div>
            		</div>
          		</div>
			</div>
    	</section>

	</div>

	<?php 
	echo include(SITE_PATH.'includes/footer.php'); ?>

</body>
</html>
<?php endif; ?>