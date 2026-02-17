<div id="staff-content" class="py-4 px-4">

  <div class="row">
    <div class="col-lg-5 mb-4">
      <h4>Approve Staff<span class="form-tooltip position-absolute" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="You can use this feature if you wish to approve users before they are associated with your business. If you select to approve staff you will be notified when someone tries to associate with your business and you will need to approve them before they can start receiving gratuity. If you select not to approve staff then any user associating themselves with your business will be automatically enabled for your business."><i class="material-icons">help_outline</i></span></h4>
      <div class="form-check form-switch">
          <input name="approve_staff" class="form-check-input" type="checkbox" role="switch" id="approve-staff"<?php echo ($biz["approve_staff"] ? ' checked' : ''); ?>>
          <label class="form-check-label" for="approve-staff">Requires Approval</label>
      </div>
    </div>
    <div class="col-lg-7 mb-4">
      <form id="invite-staff">
        <div class="row">
          <div class="col-12">
              <h4>Invite Staff<span class="form-tooltip position-absolute" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="You can invite staff members to join MyGratuity and start receiving tips today. Simply add the email address of the person that you want to invite and they will receive an invite to set up an account."><i class="material-icons">help_outline</i></span></h4>
          </div>
          <div class="col-sm-9">
            <input type="email" class="form-control mb-3" id="invite-staff-email" placeholder="Enter Email" required>
          </div>
          <div class="col-sm-3">
            <button type="submit" class="btn btn-icon w-100 mb-3"><i class="material-icons">contact_mail</i>Invite</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="d-flex">
    <h4>Staff Accounts<span class="modal-box-button" data-modal="staff-help"><i class="material-icons">help_outline</i></span></h4>
    <div class="ms-auto">
      Order by: 
      <select class="form-select mt-3" name="order_staff" id="order-staff">
        <option value="G.nickname">Name</option>
        <option value="J.all_staff_included">All Staff</option>
        <option value="J.is_business_admin">Admin</option>
        <?php echo ($biz["approve_staff"] ? '<option value="J.status">Status</option>' : ''); ?>
      </select>
      <select class="form-select mt-3 ms-1" name="staff_order" id="staff-order">
        <option value="desc">DESC</option>
        <option value="asc">ASC</option>
      </select>
    </div>
  </div>
  <div id="staff-listing" class="flex-grid listing-grid staff-listing grid-1 gap-0 mt-4"></div>
  <div id="staff-help" class="modal-box d-none">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h3 class="mt-1">Staff Help</h3>
          <span class="modal-box-close"><i class="material-icons">close</i></span>
          <div class="row white-box mt-4 mb-4">
            <div class="col-12">
              <h4>Role:</h4>
              <p>Role helps you to identify each account holders access levels.</p>
              <p><strong>Admin:</strong> identifies users that can view and edit business information and preferences.<br>
              <strong>Staff:</strong> identifies users that do not have access to view or edit business information and preferences but are associated with your business.</p>
              <h4>Status:</h4>
              <p>Status gives an indication of each staff members current account status. As a business admin user you can change the status of any account holder in relation to your business as follows:</p>
              <p><strong>Enabled:</strong> this status means that they are an active staff member associated with your business<br>
              <strong>Approve:</strong> this means that an account holder has added that they work for your business and needs to be approved before they can be Enabled for your business. A staff member in Approve status will not receive gratuity associated with your business until they are approved and turned to Enabled.<br>
              <strong>Disabled:</strong> this means that they are no longer associated with your business and will not receive gratuity related to your business. This is typically used for staff members that no longer work for you. If a disabled user reassigns themselves to your business then they will either update to Enabled or Approve status deepening on your business settings (See Approve Staff? Option)<br>
              <strong>Blocked:</strong> - this means that you block the user from being able to associate themselves with your business in any format. They will not be able to receive gratuity associated with your business.</p>
              <h4>All Staff:</h4>
              <p>Staff checked in this section will be used to determine how gratuity is divided when the All staff tipping or Staff on Shift tipping options are used.</p>
              <p><strong>All Staff Tipping Option:</strong> gratuity will be equally shared between any enabled staff that are checked in this column.<br>
              <strong>Staff on Shift Tipping Option:</strong> gratuity will be equally shared between any enabled staff that are checked in this column AND are on shift at the time the gratuity is attributed to.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>