<?php $pages = array('Home','Become a Gratuitee','MyGratuity for Business','Terms & Conditions','Privacy Policy'); ?>
    <footer class="py-5 bg-dark<?php if (!in_array($header_title, $pages)): ?> d-none d-md-block<?php endif; ?>">
	  <div class="container py-5">
	    <div class="row">
	      <div class="col-12 col-lg-3 mb-3">
	        <a class="footer-logo" href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>assets/images/mygratuity-logo.png" /></a>
	        <ul class="list-unstyled small text-muted">
	          <li class="mb-2">MyGratuity is a brilliant way to let you say thank you to anyone that has given you that little extra and made you feel super special.</li>
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>">Read more</a></li>
	        </ul>
	      </div>
	      <div class="col-6 col-sm-4 col-lg-2 offset-lg-3 mb-3">
	        <h5>Gratuitees</h5>
	        <ul class="list-unstyled">
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>become-a-gratuitee">Become a Gratuitee</a></li>
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>for-business">MyGratuity For Business</a></li>
			  <li class="mb-2"><a href="<?php echo SITE_URL; ?>signup">Signup</a></li>
	        </ul>
	      </div>
	      <div class="col-6 col-sm-4 col-lg-2 mb-3">
	        <h5>Gratuiters</h5>
	        <ul class="list-unstyled">
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>">What is MyGratuity?</a></li>
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>search">Give Gratuity</a></li>
	        </ul>
	      </div>
	      <div class="col-6 col-sm-4 col-lg-2 mb-3">
	        <h5>Links</h5>
	        <ul class="list-unstyled">
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>terms-conditions">Terms & Conditions</a></li>
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>privacy">Privacy Policy</a></li>
	          <li class="mb-2"><a href="<?php echo SITE_URL; ?>login">Login</a></li>
	        </ul>
	      </div>
	    </div>
	  </div>
	</footer>

	<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	
	<script type="text/javascript" src="<?php echo SITE_URL; ?>assets/js/scripts.js?v=2.08"></script>