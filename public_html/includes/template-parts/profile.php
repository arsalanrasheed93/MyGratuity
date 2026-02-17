                <h3>Profile</h3>
                <small>Update your account details below.</small>
                <form method="post" id="profile" class="row g-3 mt-2 needs-validation" novalidate>
                  <div class="col-md-6">
                    <div class="profile-photo-container">
                      <div class="image-preview">
                        <img src="<?php echo profile_photo(me('profile_photo')); ?>" />
                      </div>
                      <div class="profile-photo-inner">
                      <label for="profile-photo-field" class="form-label">Profile photo<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="A photo is a great way for a customer to recognise you to make sure they give gratuity to the right person. This photo will be visible to your customers so make sure its one that you are OK with them seeing!"><i class="material-icons">help_outline</i></span></label>
                        <input type="file" class="form-control upload-image" id="profile-photo-field">
						<div class="invalid-feedback"></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="email-field" class="form-label">Email <span>(<a href="mailto:support@mygratuity.co.uk">Contact us</a> to change your email)</span><span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Your email address is required so that we can let you know when you get any gratuity or need to send other important information"><i class="material-icons">help_outline</i></span></label>
                    <input type="email" class="form-control" id="email-field" disabled value="<?php echo me('email'); ?>">
                  </div>
                  <div class="col-md-6">
                    <div class="row">
						<div class="col-12">
							<label for="name-field" class="form-label">First Name<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal first name"><i class="material-icons">help_outline</i></span></label>
							<input type="text" name="name" class="form-control mb-3" id="name-field" value="<?php echo me('name'); ?>" required>
							<div class="invalid-feedback">
								Please enter first name.
							</div>
						</div>
						<div class="col-12">
							<label for="surname-field" class="form-label">Surname<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This should be your legal surname"><i class="material-icons">help_outline</i></span></label>
							<input type="text" name="surname" class="form-control" id="surname-field" value="<?php echo me('surname'); ?>" required>
							<div class="invalid-feedback">
								Please enter surname.
							</div>
						</div>
                        <div class="col-12">
                            <label for="nickname-field" class="form-label">What name do you wish to be used for search results?<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="This is the name that will be used as search criteria and will display to your customers. If you do not wish for customers to see your full first name and surname then it is often a good idea to use the first letter of your surname e.g. John S instead of John Smith. This will give your customers a good chance of finding you without displaying your full name."><i class="material-icons">help_outline</i></span></label>
                            <input type="text" name="nickname" class="form-control" id="nickname-field" value="<?php echo (me('nickname')!='' ? me('nickname') : me('name')." ".me('surname')); ?>" required>
                            <div class="invalid-feedback">
                                Please enter a name.
                            </div>
                        </div>
					</div>
                  </div>
                  <div class="col-md-6">
                    <?php $chars = 255 - strlen(me('personal_statement')); ?>
                    <div class="col-12">
                        <label for="personal-statement" class="form-label">Personal statement<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a message to your customer. They will see it if they search for you so make it cheery!"><i class="material-icons">help_outline</i></span></label>
                        <small class="float-right"><span class="remain"><?php echo $chars; ?></span> characters remaining</small>
                        <textarea name="personal-statement" id="personal-statement" class="form-control character-limit" placeholder="Enter personal statement..."><?php echo me('personal_statement'); ?></textarea>
                        <div class="invalid-feedback">
                            Please enter personal statement.
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="username-field" class="form-label">Unique URL <span>(<a href="mailto:support@mygratuity.co.uk">Contact us</a> to change your unique URL)</span><span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="This will be your own personal unique link so that people can pay you directly using this link. Choose the final part of the link so that it is recognisable to be you. You could try your name or nickname e.g. JohnSmith or ChefJohn or anything that will be easy for you customers to find you."><i class="material-icons">help_outline</i></span></label>
                        <input type="username" class="form-control" id="username-field" disabled value="<?php echo SITE_URL.'gratuitee/'.me('username'); ?>">
                    </div>
                  </div>
                  <div class="col-12">
                    <button type="submit" name="update-profile" id="update-profile" class="btn btn-icon"><i class="material-icons">account_circle</i>Update profile</button>
					<span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
					<span class="form-saved d-none"><i class="material-icons">done</i></span>
                  </div>
                </form>

                <div id="bank-details" class="mt-5">
                  <h3>Bank Details</h3>
                  
                  <form method="post" id="bank" class="row g-3 mt-2 needs-validation" novalidate>
                    <div class="col-md-4 col-8">
                    	<label for="bank-name-field" class="form-label">Bank account name<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the name on the bank account that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
					    <input name="bank-account-name" type="text" class="form-control" id="bank-name-field" value="<?php echo me('bank_account_name'); ?>" required>
						<div class="invalid-feedback">
							Please enter bank account name.
						</div>
                    </div>
                    <div class="col-md-2 col-4">
                      	<label for="sort-code-field" class="form-label">Sort code<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the sort code of the bank account that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
					    <input name="sort-code" type="text" class="form-control" maxlength="8" id="sort-code-field" value="<?php echo me('sort_code'); ?>" required>
						<div class="invalid-feedback">
							Please enter sort code.
						</div>
                    </div>
                    <div class="col-md-6">
                      	<label for="bank-account-number-field" class="form-label">Bank account number<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is the bank account number that you want your gratuity to be paid into"><i class="material-icons">help_outline</i></span></label>
					    <input name="bank-account-number" type="number" class="form-control" maxlength="8" id="bank-account-number-field" value="<?php echo me('bank_account_number'); ?>" required>
						<div class="invalid-feedback">
							Please enter bank account number.
						</div>
                    </div>
                    <div class="col-12">
                      <button type="submit" name="update-bank-details" id="update-bank-details" class="btn btn-icon"><i class="material-icons">account_circle</i>Update bank details</button>
                      <span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
					  <span class="form-saved d-none"><i class="material-icons">done</i></span>
                    </div>
                  </form>
                </div>

				<?php
				$jobs = mysqli_query($myg_db, "select J.id, J.position, B.name, J.status, J.is_business_admin
				from `myg_jobs` J, `myg_businesses` B 
				where J.business_id = B.id and J.gratuitee_id = '".me('id')."' and J.ceased != '1'") or die(mysqli_error($myg_db));
				?>

                <div id="current-jobs" class="pt-7">
                  <h3>Current Jobs</h3>
                  <span class="add-new-job btn btn-icon mt-7<?php echo (mysqli_num_rows($jobs)>2 ? ' d-none': ''); ?>"><i class="material-icons">add_business</i>Add new job</span>
				  <div id="add-new-job-modal" class="d-none">
				  	<div class="container">
					  <div class="row">
						<form id="add-new-job" method="post" class="needs-validation" novalidate>
						<h3 class="mt-1">Add new job</h3>
						<span class="add-new-job-close"><i class="material-icons">close</i></span>
						<div class="row white-box mt-4 mb-4">
						<div class="col-md-12">
							<label for="position-field" class="form-label">Position<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Tell us what your role is"><i class="material-icons">help_outline</i></span></label>
							<input type="text" class="form-control" id="position-field" required>
							<div class="invalid-feedback">
								Please enter position.
							</div>
						</div>
						<div class="col-12" id="business-venue">
							<label for="business-field" class="form-label">Business / Venue<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="This is a great way for people to find you so make sure you have the right business name. If the business is already existing on this site then be sure to use that one as it will make it easier for people to find you!"><i class="material-icons">help_outline</i></span></label>
							<small id="not-in-the-list"><span class="d-none">Not in the list?</span> <a class="d-none add-new" href="#">Add New</a><a id="cancel-add-new" class="d-none" href="#">Cancel</a></small>
							<!--<select class="select2 form-control" name="business-field" id="business-field" required>
								<option value="">Select...</option>
                                <?php /*$businesses = mysqli_query($myg_db, "select `id`, `name`, `town` from `myg_businesses` order by `name` asc") or die(mysqli_error($myg_db));
                                while ($biz = mysqli_fetch_assoc($businesses)): ?>
								<option value="<?=$biz["id"]?>"><?=$biz["name"]?> (<?=$biz["town"]?>)</option>
                                <?php endwhile;*/ ?>
							</select>
							<div class="invalid-feedback">
								Please select business / venue.
							</div>-->
							<div id="business-name-container">
								<input type="search" autocomplete="off" name="business" class="form-control business-suggest" id="business-field" placeholder="Start typing to search..." required>
								<div class="invalid-feedback">
									Please enter business / venue.
								</div>
								<ul class="business-results"></ul>
								<input type="hidden" name="business_id" />
							</div>
						</div>
						<div class="col-12">
							<div id="add-new-business" class="row g-3 mx-0 hidden">
								<h6>Add a New Business / Venue</h6>
								<div class="col-12">
									<label for="business-name-field" class="form-label">Business / Venue Name</label>
									<input type="text" class="form-control" id="business-name-field">
									<div class="invalid-feedback">
										Please enter business / venue name.
									</div>
								</div>
								<div class="col-md-6">
									<label for="business-address-first-line-field" class="form-label">First line of address</label>
									<input type="text" class="form-control" id="business-address-first-line-field">
									<div class="invalid-feedback">
										Please enter address.
									</div>
								</div>
								<div class="col-md-6">
									<label for="business-address-second-line-field" class="form-label">Second line of address</label>
									<input type="text" class="form-control" id="business-address-second-line-field">
								</div>
								<div class="col-6">
									<label for="town-field" class="form-label">Town</label>
									<input type="text" class="form-control" id="town-field">
									<div class="invalid-feedback">
										Please enter town.
									</div>
								</div>
								<div class="col-6">
									<label for="postcode-field" class="form-label">Postcode</label>
									<input type="text" class="form-control" id="postcode-field">
									<div class="invalid-feedback">
										Please enter postcode.
									</div>
								</div>
								<div class="col-12">
									<label for="type-of-work-field-1" class="form-label">Type of work</label>
									<div class="row">
										<div class="col-6">
											<select name="type_of_work_1" class="form-control" id="type-of-work-field-1">
												<option value="">Select...</option>
												<option<?php if ("Food and drink"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Food and drink</option>
												<option<?php if ("Hotels and accommodation"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Hotels and accommodation</option>
												<option<?php if ("Attractions and leisure"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Attractions and leisure</option>
												<option<?php if ("Weddings and event venues/suppliers"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Weddings and event venues/suppliers</option>
												<option<?php if ("Media"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Media</option>
												<option<?php if ("Other services"==$type_of_work_1): echo ' selected="selected"'; endif; ?>>Other services</option>
											</select>
											<div class="invalid-feedback">
												Please select type of work.
											</div>
										</div>
										<div class="col-6">
											<select name="type_of_work_2" class="form-control d-none" id="type-of-work-field-2"></select>
											<div class="invalid-feedback">
												Please select type of work.
											</div>
											<select id="sub-types" class="d-none">
												<option data-category="Food and drink,Hotels and accommodation,Attractions and leisure,Weddings and event venues/suppliers,Media,Other services" value="">Select...</option>
												<option data-category="Food and drink"<?php if ("Pubs and bars"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Pubs and Bars</option>
												<option data-category="Food and drink"<?php if ("Restaurants"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Restaurants</option>
												<option data-category="Food and drink"<?php if ("Fast food"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Fast food</option>
												<option data-category="Food and drink"<?php if ("Cafe"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Cafe</option>
												<option data-category="Food and drink"<?php if ("Take away/delivery"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Take Away/Delivery</option>

												<option data-category="Hotels and accommodation"<?php if ("Hotel"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Hotel</option>
												<option data-category="Hotels and accommodation"<?php if ("Bed and breakfast"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Bed and breakfast</option>
												<option data-category="Hotels and accommodation"<?php if ("Holiday homes"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Holiday homes</option>
												<option data-category="Hotels and accommodation"<?php if ("Glamping"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Glamping</option>
												<option data-category="Hotels and accommodation"<?php if ("Camping and caravans"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Camping and caravans</option>

												<option data-category="Attractions and leisure"<?php if ("Tourist attraction"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Tourist attraction</option>
												<option data-category="Attractions and leisure"<?php if ("Sports facilities"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Sports facilities</option>
												<option data-category="Attractions and leisure"<?php if ("Sports tuition"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Sports tuition</option>
												<option data-category="Attractions and leisure"<?php if ("Public interest sites"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Public interest sites</option>
												<option data-category="Attractions and leisure"<?php if ("Common interest club / venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Common interest club / venue</option>

												<option data-category="Weddings and event venues/suppliers"<?php if ("Wedding venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Wedding venue</option>
												<option data-category="Weddings and event venues/suppliers"<?php if ("Special events venue"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Special events venue</option>
												<option data-category="Weddings and event venues/suppliers"<?php if ("Wedding supplies"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Wedding supplies</option>
												<option data-category="Weddings and event venues/suppliers"<?php if ("Event supplies"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Event supplies</option>

												<option data-category="Media"<?php if ("Video production"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Video production</option>
												<option data-category="Media"<?php if ("Live entertainment"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Live entertainment</option>
												<option data-category="Media"<?php if ("Artwork production"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Artwork production</option>

												<option data-category="Food and drink,Hotels and accommodation,Attractions and leisure,Weddings and event venues/suppliers,Media,Other services"<?php if ("Other"==$type_of_work_2): echo ' selected="selected"'; endif; ?>>Other</option>
											</select>
										</div>
									</div>
								</div>
								
							</div>
						</div>
						</div>
						<button id="add-new-job-button" class="btn btn-icon" type="submit"><i class="material-icons">add_business</i>Add new job</button>
						<span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
						</form>
					  </div>
					</div>
				  </div>

                  <div class="flex-grid listing-grid mt-4">

					<?php
					if (mysqli_num_rows($jobs)>0):
						while ($job = mysqli_fetch_assoc($jobs)):
							$admin_message = '';
							if ($job["is_business_admin"]!='1'):
								$admin_message = '<br><br><a href="mailto:support@mygratuity.co.uk">Contact us</a> if you own this business and do not have Business Admin status.';
							endif; ?>
						<div class="grid-item">
						<h4><?=$job["position"]?></h4>
						<small><?=$job["name"]?><i class="status-<?php echo $job["status"]; ?>"><?php echo ($job["status"]=='Approve' ? 'Awaiting Approval' : $job["status"]); ?></i><?php echo $admin_message; ?></small>
						<a href="#" id="job-<?=$job["id"]?>" class="cease-employment">Cease employment</a>
						</div>
						
                        <?php endwhile;
					else:
						echo '<p class="no-jobs">No Jobs Added.</h3>';
					endif;
					?>
                  </div>
                </div>

                <div id="update-password" class="mt-5">
                  <h3>Update Password</h3>
                  
                  <form method="post" id="password" class="row g-3 mt-2 needs-validation" novalidate>
                    <div class="col-md-6">
                      <label for="password-field" class="form-label">Password<span class="form-tooltip" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Passwords must contain 1 letter, 1 number and 1 special character"><i class="material-icons">help_outline</i></span></label>
					  <input name="password" type="password" class="form-control" id="password-field">
                      <div class="invalid-feedback">
                            Passwords do not match.
                        </div>
                    </div>
                    <div class="col-md-6">
                      <label for="password-confirm-field" class="form-label">Confirm password</label>
					    <input name="password2" type="password" class="form-control" id="password-confirm-field">
                    </div>
                    <div class="col-12">
                      <button type="submit" name="update-password" id="update-password-button" class="btn btn-icon"><i class="material-icons">vpn_key</i>Update password</button>
                      <span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
					  <span class="form-saved d-none"><i class="material-icons">done</i></span>
                    </div>
                  </form>
                </div>