<?php include('includes/setup.php'); ?>
<!DOCTYPE html>
<html>
<head>

    <title>Account Setup Wireframe</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body class="bg-light">

	<?php 
	$header_title = "Account Setup";
	include(SITE_PATH.'includes/header.php'); ?>

	<div id="main">

		<section id="account-setup" class="bg-light">

			<div class="container py-5">
				<div class="col-12">

					<h1>Gratuitee account setup</h1>
					<small>Please enter your details below to signup to MyGratuity. Creating a MyGratuity account lets your customers give Gratuity directly to you.</small>

					<form class="g-3 mt-2">
					  <h3 class="mt-5">Tell us about you</h3>
					<div class="row white-box mt-4">
					  <h6>Your Personal Details</h6>
					  <div class="col-6">
					    <label for="name-field" class="form-label">Name<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal first name">help_outline</i></label>
					    <input type="text" class="form-control" id="name-field">
					  </div>
					  <div class="col-6">
					    <label for="surname-field" class="form-label">Surname<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal surname">help_outline</i></label>
					    <input type="text" class="form-control" id="surname-field">
					  </div>
					  <div class="col-md-12">
					    <label for="email-field" class="form-label">Email <span>(This will also be your account login)</span><i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Your email address is required so that we can let you know when you get any gratuity or need to send other important information">help_outline</i></label>
					    <input type="email" class="form-control" id="email-field">
					  </div>
					  <div class="col-md-6">
					    <label for="password-field" class="form-label">Password<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Passwords must contain 1 letter, 1 number and 1 special character">help_outline</i></label>
					    <input type="password" class="form-control" id="password-field">
					  </div>
					  <div class="col-md-6">
					    <label for="password-confirm-field" class="form-label">Confirm password</label>
					    <input type="password" class="form-control" id="password-confirm-field">
					  </div>
            		  <div class="col-md-6">
					  	<div class="profile-photo-container">
						  	<div class="image-preview">
								<img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBwgHBhAIBwgQDQ4ICgoYCgkJBxsIFQsWFR0WIiAdHx8kKCggJCYlGxMTITEhJSkrLi4uFx8zODMsNygtLisBCgoKBQUFDgUFDisZExkrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrKysrK//AABEIAMgAyAMBIgACEQEDEQH/xAAbAAEAAgMBAQAAAAAAAAAAAAAABAUCAwYBB//EADIQAQABAgIHBwMEAwEAAAAAAAABAgMEEQUSITFBkdETFCJCUVNxYYGhMlJiwSOx4RX/xAAUAQEAAAAAAAAAAAAAAAAAAAAA/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8A+wgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABnAAAAAAAAAAAAAAAAAAAAAACt0ri5ojsLc7ao8dUcI9AZYzSdNqdSzGtVG+rhHVV3cXfuznXcn4idWPw0gPdad+f5bbWKv2pzouT8TOtHJpAXOE0nTcnUvxqzO6uN09Fi5VbaJxc1T2Fyd0f46p/0C0AAAAAAAAAAAAAAAAABjXVFFE1T5YnNzN2ubtya6p21zObocfMxg65j9kucAAAAAZUVTRXFVM7aZ2SxAdRariu3FceemJZI+jpmcFRM/t/tIAAAAAAAAAAAAAAAABrxFHaWKqI81E5fOTmZja6pQ6Tw02b+tEeG5OcfSeMAhgAAAAl6Nw0378TMeGic6p9fSAXOEom3hqaJ8tEZtwAAAAAAAAAAAAAAAA8mYpjOZyiI2zPAHqPdqw+ImcPVVEzl+mJ2x8fVW47SNV2Zt2Jyp41Rvq6QgRM0znE7Y3THAEjF4K5hpzmM6eFcbvv6Iyzw2lZiNTE05/zpjb94bps6PxO2iqImeFNepPKQUwuP/Ksb+2q5w9ixo/Dba6omY/dXr/iAV2EwdzE1eGMqeNc7o6rq1OHwuViKoiZjdM7Zn1lBxOlYy1cNTl/OqN3xCsqqmqrWqnOZnbM75B1IpMDpGqzPZ3pzo4Txp/4uqaoqp1qZziqNkxxB6AAAAAAAAAAAAAApdKYyblfY258NE+KY809E/SWI7DD7J8Veyn6esqAAAAADOfUAAABP0ZjJs19lXPgrnZM+WeiAA6oQ9F4ib2H1ap8VvZP1jhKYAAAAAAAAAAAACj0vd18VqxOy3GX34oLZfqmu/VVPmrnPP5awAAAAAAAAAATNFXezxcRnsuRlP9L5zFqqabsVR5aoyy+XTgAAAAAAAAAAAA0XMJh7tetXaiZnfP6c2PcML7Mc56pICN3DC+zHOep3DC+zHOeqSAjdwwvsxznqdwwvsxznqkgI3cML7Mc56ncML7Mc56pICN3DC+zHOep3DC+zHOeqSAjdwwvsxznqdwwvsxznqkgNFGDw9uvWotRnG6f1ZN4AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA/9k=" />
							</div>
					    	<div class="profile-photo-inner">
                  			<label for="profile-photo-field" class="form-label">Profile photo<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="A photo is a great way for a customer to recognise you to make sure they give gratuity to the right person. This photo will be visible to your customers so make sure its one that you are OK with them seeing!">help_outline</i></label>
					    	  <input type="file" class="form-control upload-image" id="profile-photo-field">
                			</div>
						  </div>
					  </div>
					  <div class="col-md-6">
						<label for="personal-statement-field" class="form-label">Personal statement<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a message to your customer. They will see it if they search for you so make it cheery!">help_outline</i></label>
						<textarea id="personal-statement-field" class="form-control character-limit" placeholder="Enter personal statement..."></textarea>
						<small><span class="remain">255</span> characters remaining</small>
					</div>
					<h6 class="mt-5">Your Bank Account</h6>
					  <div class="col-md-4 col-8">
					    <label for="bank-name-field" class="form-label">Bank account name<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the name on the bank account that you want your gratuity to be paid into">help_outline</i></label>
					    <input type="text" class="form-control" id="bank-name-field">
					  </div>
					  <div class="col-md-2 col-4">
					    <label for="sort-code-field" class="form-label">Sort code<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the sort code of the bank account that you want your gratuity to be paid into">help_outline</i></label>
					    <input type="text" class="form-control" id="sort-code-field">
					  </div>
					  <div class="col-md-6">
					    <label for="bank-account-number-field" class="form-label">Bank account number<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the bank account number that you want your gratuity to be paid into">help_outline</i></label>
					    <input type="text" class="form-control" id="bank-account-number-field">
					  </div>
					</div>
					<h3 class="mt-5">Tell us about your job</h3>
					<div class="row white-box mt-4">
					  <div class="col-md-6">
						<label for="nickname-field" class="form-label">What name are you known as at work?<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the name that will show on your profile for customers to see">help_outline</i></label>
						<input type="text" class="form-control" id="nickname-field">
					  </div>
					  <div class="col-md-6">
						<label for="position-field" class="form-label">Position<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Tell us what your role is">help_outline</i></label>
						<input type="text" class="form-control" id="position-field">
					  </div>
					  <div class="col-12" id="business-venue">
						<label for="business-field" class="form-label">Business / Venue<i class="material-icons" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a great way for people to find you so make sure you have the right business name. If the business is already existing on this site then be sure to use that one as it will make it easier for people to find you!">help_outline</i></label>
						<small id="not-in-the-list"><span>Not in the list?</span> <a id="add-new" href="#">Add New</a><a id="cancel-add-new" class="d-none" href="#">Cancel</a></small>
						<select class="select2 form-control" name="business-field" id="business-field">
							<option value="">Select...</option>
							<option>Rounder Pizza</option>
							<option>Wormify</option>
							<option>Chimpy</option>
							<option>Chikky</option>
							<option>Muzikal</option>
							<option>5quare</option>
						</select>
					  </div>
					  <div class="col-12">
						<div id="add-new-business" class="row g-3 mx-0 hidden">
							<h6>Add a New Business / Venue</h6>
							<div class="col-12">
								<label for="business-name-field" class="form-label">Business / Venue Name</label>
								<input type="text" class="form-control" id="business-name-field">
							</div>
							<div class="col-md-6">
								<label for="business-address-first-line-field" class="form-label">First line of address</label>
								<input type="text" class="form-control" id="business-address-first-line-field">
							</div>
              				<div class="col-md-6">
								<label for="business-address-second-line-field" class="form-label">Second line of address</label>
								<input type="text" class="form-control" id="business-address-second-line-field">
							</div>
              				<div class="col-6">
								<label for="town-field" class="form-label">Town</label>
								<input type="text" class="form-control" id="town-field">
							</div>
              				<div class="col-6">
								<label for="postcode-field" class="form-label">Postcode</label>
								<input type="text" class="form-control" id="postcode-field">
							</div>
							<div class="col-12">
								<label for="type-of-work-field-1" class="form-label">Type of work</label>
                				<div class="row">
                  					<div class="col-6">
									    <select class="form-control" id="type-of-work-field-1">
                     						<option value="">Select...</option>
                    					</select>
                  					</div>
                  					<div class="col-6">
								    	<select class="form-control" id="type-of-work-field-2">
                      						<option value="">Select...</option>
                    					</select>
                  					</div>
                				</div>
							</div>
							
						</div>
					  </div>
					  
					</div>
					
					<div class="form-check mt-4">
					      <input class="form-check-input" type="checkbox" id="gridCheck">
					      <label class="form-check-label" for="gridCheck">
					        I accept MyGratuity <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
					      </label>
					    </div>
					<button href="#" class="btn btn-icon mt-4 w-100" type="submit"><i class="material-icons">account_circle</i>Create account</button>
					</form>

				</div>
			</div>

		</section>

	</div>

    <?php include(SITE_PATH.'includes/footer.php'); ?>

</body>
</html>