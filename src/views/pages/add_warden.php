<?php $pageTitle = 'Add Warden'; ?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Warden Registration</div><div class="page-hdr-sub">Add new section warden · Admin Function</div></div>
</div>

<form method="POST" action="?page=staff-action">
  <input type="hidden" name="_action" value="staff">
  <input type="hidden" name="action"  value="add_warden">

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Warden Details</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">First Name *</div><input class="form-input" name="f_name" required placeholder="First Name"></div>
        <div class="form-field"><div class="form-label">Last Name *</div><input class="form-input" name="l_name" required placeholder="Last Name"></div>
        <div class="form-field"><div class="form-label">Phone</div><input class="form-input" name="phone" placeholder="9876543210"></div>
        <div class="form-field"><div class="form-label">Email</div><input class="form-input" type="email" name="email" placeholder="warden@prison.gov.in"></div>
        <div class="form-field"><div class="form-label">Date of Birth</div><input class="form-input" type="date" name="dob"></div>
        <div class="form-field"><div class="form-label">Hire Date</div><input class="form-input" type="date" name="hire_date" value="<?= date('Y-m-d') ?>"></div>
        <div class="form-field"><div class="form-label">Username *</div><input class="form-input" name="username" required placeholder="warden6"></div>
        <div class="form-field"><div class="form-label">Password *</div><input class="form-input" type="password" name="password" required placeholder="Password"></div>
        <div class="form-field"><div class="form-label">Confirm Password *</div><input class="form-input" type="password" name="cfmpassword" required placeholder="Confirm Password"></div>
      </div>
      <div style="margin-top:18px;display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">➕ Register Warden</button>
        <a href="?page=wardens" class="btn btn-ghost">Cancel</a>
      </div>
    </div>
  </div>
</form>
