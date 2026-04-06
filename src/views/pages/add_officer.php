<?php $pageTitle = 'Add Officer'; ?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Officer Registration</div><div class="page-hdr-sub">Add new law enforcement officer · Admin Function</div></div>
</div>

<form method="POST" action="?page=staff-action">
  <input type="hidden" name="_action" value="staff">
  <input type="hidden" name="action"  value="add_officer">

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Officer Details</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">First Name *</div><input class="form-input" name="f_name" required placeholder="First Name"></div>
        <div class="form-field"><div class="form-label">Last Name *</div><input class="form-input" name="l_name" required placeholder="Last Name"></div>
        <div class="form-field"><div class="form-label">Title *</div><input class="form-input" name="title" required placeholder="Senior Inspector"></div>
        <div class="form-field"><div class="form-label">Department</div>
          <select class="form-select" name="department">
            <?php foreach (['Security','Investigation','Administration','Medical'] as $d): ?>
              <option value="<?= e($d) ?>"><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field"><div class="form-label">Date of Birth *</div><input class="form-input" type="date" name="dob" required></div>
        <div class="form-field"><div class="form-label">Hire Date</div><input class="form-input" type="date" name="hire_date" value="<?= date('Y-m-d') ?>"></div>
        <div class="form-field"><div class="form-label">Phone</div><input class="form-input" name="phone" placeholder="9876543210"></div>
        <div class="form-field"><div class="form-label">Email</div><input class="form-input" type="email" name="email" placeholder="officer@prison.gov.in"></div>
        <div class="form-field"><div class="form-label">Username *</div><input class="form-input" name="username" required placeholder="officer6"></div>
        <div class="form-field"><div class="form-label">Password *</div><input class="form-input" type="password" name="password" required placeholder="Password"></div>
        <div class="form-field"><div class="form-label">Confirm Password *</div><input class="form-input" type="password" name="cfmpassword" required placeholder="Confirm Password"></div>
      </div>
      <div style="margin-top:18px;display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">➕ Register Officer</button>
        <a href="?page=officers" class="btn btn-ghost">Cancel</a>
      </div>
    </div>
  </div>
</form>
