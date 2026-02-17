    <header>
		<nav class="navbar navbar-expand-lg navbar-light bg-white">
		  <div class="container">
		    <a class="navbar-brand<?php if ($header_title != "Home"): ?> d-none d-lg-block<?php endif; ?>" href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>assets/images/mygratuity-logo.png" /></a>
		    <?php if ($header_title != "Home"): ?>
				<button onclick="history.back()" class="back-button d-block d-lg-none"><i class="material-icons">chevron_left</i></button>
				<a class="navbar-brand mobile-logo<?php if ($header_title != "Home"): ?> d-block d-lg-none<?php endif; ?>" href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>assets/images/mygratuity-logo.png" /></a>
			<?php endif; ?>
			<button class="navbar-toggler collapsed ps-0 pe-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		      <span class="material-icons">drag_handle</span>
		    </button>
		    <!--<form class="d-flex w-50">
		        <input class="form-control me-2 rounded-pill" type="search" placeholder="Search" aria-label="Search">
		        <button class="btn btn-outline-success rounded-pill" type="submit">Search</button>
		    </form>-->
		    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 me-2">
			  	<li class="nav-item">
		          <a class="nav-link<?php if($header_title=='Home'): echo ' active'; endif; ?>" aria-current="page" href="<?php echo SITE_URL; ?>">Home</a>
		        </li>
            	<li class="nav-item">
		          <a class="nav-link<?php if($header_title=='Give Gratuity'): echo ' active'; endif; ?>" href="<?php echo SITE_URL; ?>search/">Give Gratuity</a>
		        </li>
		        <?php if (me('id')): ?>
				<?php if (me('is_admin')=='1'):
				$maintenance = (get_option('maintenance_mode')=='true' ? 'on' : 'off'); ?>
				<li class="nav-item maintenance">
				  <a class="nav-link" href="<?php echo SITE_URL.'admin/?maintenance='.(get_option('maintenance_mode')=='true' ? 'false' : 'true'); ?>">Maintenance Mode<span class="maintenance-<?php echo $maintenance; ?>"><?php echo ucfirst($maintenance); ?></span></a>
				</li>
				<?php endif; ?>
				<li class="nav-item">
					<a id="header-profile" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
						<span style="background:url('<?php echo profile_photo(me('profile_photo')); ?>')"></span>
						Hello <strong><?php echo me('name'); ?></strong>
					</a>
					<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="header-profile">
						<li><a class="dropdown-item<?php if($header_title=='My Account'): echo ' active'; endif; ?>" href="<?php echo SITE_URL; ?>my-account/"><i class="material-icons">person</i>My Account</a></li>
						<?php if (me('is_admin')): ?>
						<li><a class="dropdown-item<?php if($header_title=='Admin'): echo ' active'; endif; ?>" href="<?php echo SITE_URL; ?>admin/"><i class="material-icons">admin_panel_settings</i>Admin</a></li>
						<?php endif; ?>
						<li><a class="dropdown-item" href="<?php echo SITE_URL; ?>login/?logout"><i class="material-icons">logout</i>Logout</a></li>
					</ul>
				</li>
				<?php else: ?>
				<li class="nav-item">
		          <a class="nav-link<?php if($header_title=='Become a Gratuitee'): echo ' active'; endif; ?>" href="<?php echo SITE_URL; ?>become-a-gratuitee/">Become a Gratuitee</a>
		        </li>
				<li class="nav-item">
		          <a class="nav-link<?php if($header_title=='MyGratuity for Business'): echo ' active'; endif; ?>" href="<?php echo SITE_URL; ?>for-business/">For Business</a>
		        </li>
				<li class="nav-item signup-link">
		          <a class="btn btn-icon w-100" href="<?php echo SITE_URL; ?>signup/"><i class="material-icons">person_add_alt</i>Signup</a>
		        </li>
		        <!--<li class="nav-item">
		          <a class="nav-link" href="#">Business Signup</a>
		        </li>-->
		        <li class="nav-item">
		          <a class="btn btn-icon w-100" href="<?php echo SITE_URL; ?>login/"><i class="material-icons">login</i>Log In</a>
		        </li>
				<?php endif; ?>
		      </ul>
		    </div>
		  </div>
		</nav>
	</header>