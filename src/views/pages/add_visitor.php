<?php
$pageTitle = 'Register Visitor';
$pdo = db();
$prisoners = $pdo->query("SELECT Prisoner_id,First_name,Last_name FROM Prisoner WHERE Status_inout='in' ORDER BY Prisoner_id")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Visitor Registration</div><div class="page-hdr-sub">Schedule a new visit · Officer Function</div></div>
</div>

<form method="POST" action="?page=visitor-action">
  <input type="hidden" name="_action" value="visitor">
  <input type="hidden" name="action"  value="add_visit">

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Visitor Details</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">First Name *</div><input class="form-input" name="f_name" placeholder="First Name" required value="<?= e(old('f_name')) ?>"></div>
        <div class="form-field"><div class="form-label">Last Name *</div><input class="form-input" name="l_name" placeholder="Last Name" required value="<?= e(old('l_name')) ?>"></div>
        <div class="form-field"><div class="form-label">Aadhaar Number * (12 digits)</div><input class="form-input" name="aadhaar" placeholder="123456789012" maxlength="12" pattern="\d{12}" required value="<?= e(old('aadhaar')) ?>"></div>
        <div class="form-field"><div class="form-label">Phone</div><input class="form-input" name="phone" placeholder="9876543210" value="<?= e(old('phone')) ?>"></div>
        <div class="form-field"><div class="form-label">Email</div><input class="form-input" type="email" name="email" placeholder="visitor@email.com" value="<?= e(old('email')) ?>"></div>
        <div class="form-field"><div class="form-label">Relationship</div>
          <select class="form-select" name="relation">
            <?php foreach (['Wife','Husband','Mother','Father','Sister','Brother','Son','Daughter','Friend','Lawyer','Other'] as $r): ?>
              <option value="<?= e($r) ?>" <?= old('relation')===$r?'selected':'' ?>><?= e($r) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field form-full"><div class="form-label">Address</div><textarea class="form-textarea" name="address" placeholder="Visitor's address…"><?= e(old('address')) ?></textarea></div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Visit Schedule</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">Prisoner to Visit *</div>
          <select class="form-select" name="prisoner_id" required>
            <option value="">— Select Prisoner —</option>
            <?php foreach ($prisoners as $p): ?>
              <option value="<?= e($p['Prisoner_id']) ?>">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?> · <?= e($p['First_name'].' '.$p['Last_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field"><div class="form-label">Date of Visit *</div><input class="form-input" type="date" name="date_visit" required min="<?= date('Y-m-d') ?>" value="<?= e(old('date_visit')) ?>"></div>
        <div class="form-field"><div class="form-label">Time Slot *</div>
          <select class="form-select" name="time_slot" required>
            <?php foreach (['09:00-10:00','10:00-11:00','11:00-12:00','14:00-15:00','15:00-16:00','16:00-17:00'] as $slot): ?>
              <option value="<?= e($slot) ?>"><?= e($slot) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:18px;display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">➕ Register Visit</button>
        <a href="?page=visitors" class="btn btn-ghost">Cancel</a>
      </div>
    </div>
  </div>
</form>
