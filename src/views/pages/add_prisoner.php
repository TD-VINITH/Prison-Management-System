<?php
$pageTitle = 'Add Prisoner';
$pdo = db();
$ipcList   = $pdo->query("SELECT IPC, Description FROM Crime ORDER BY IPC")->fetchAll();
$sections  = $pdo->query("SELECT Section_id, Section_name FROM Section ORDER BY Section_id")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Crime &amp; Prisoner Registration</div><div class="page-hdr-sub">Add new prisoner with crime details · Officer Function</div></div>
</div>

<form method="POST" action="?page=prisoner-action">
  <input type="hidden" name="_action" value="prisoner">
  <input type="hidden" name="action"  value="add">

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Personal Details</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">First Name *</div><input class="form-input" name="f_name" placeholder="First Name" required value="<?= e(old('f_name')) ?>"></div>
        <div class="form-field"><div class="form-label">Last Name *</div><input class="form-input" name="l_name" placeholder="Last Name" required value="<?= e(old('l_name')) ?>"></div>
        <div class="form-field"><div class="form-label">Date of Birth *</div><input class="form-input" type="date" name="dob" required value="<?= e(old('dob')) ?>"></div>
        <div class="form-field"><div class="form-label">Height (cm) *</div><input class="form-input" type="number" name="height" placeholder="175" min="100" max="250" required value="<?= e(old('height')) ?>"></div>
        <div class="form-field"><div class="form-label">Weight (kg)</div><input class="form-input" type="number" name="weight" placeholder="70" min="30" max="300" value="<?= e(old('weight')) ?>"></div>
        <div class="form-field"><div class="form-label">Emergency Contact</div><input class="form-input" name="emergency" placeholder="Name - Phone" value="<?= e(old('emergency')) ?>"></div>
        <div class="form-field form-full"><div class="form-label">Address *</div><textarea class="form-textarea" name="address" placeholder="Full address…" required><?= e(old('address')) ?></textarea></div>
        <div class="form-field form-full"><div class="form-label">Medical Conditions</div><input class="form-input" name="medical" placeholder="None / Diabetes / Hypertension…" value="<?= e(old('medical','None')) ?>"></div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Incarceration Details</span></div>
    <div style="padding:22px">
      <div class="form-grid">
        <div class="form-field"><div class="form-label">Date In *</div><input class="form-input" type="date" name="date_in" required value="<?= e(old('date_in', date('Y-m-d'))) ?>"></div>
        <div class="form-field"><div class="form-label">Expected Release Date</div><input class="form-input" type="date" name="date_out" value="<?= e(old('date_out')) ?>"></div>
        <div class="form-field"><div class="form-label">Section *</div>
          <select class="form-select" name="section_id" required>
            <option value="">— Select Section —</option>
            <?php foreach ($sections as $s): ?>
              <option value="<?= e($s['Section_id']) ?>" <?= old('section_id')==$s['Section_id']?'selected':'' ?>><?= e($s['Section_id'].' · '.$s['Section_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field"><div class="form-label">Crime Category *</div>
          <select class="form-select" name="crime_category" required>
            <?php foreach (['Violent','Non-Violent','Drug-Related','White-Collar','Property','Sexual'] as $cat): ?>
              <option value="<?= e($cat) ?>" <?= old('crime_category')===$cat?'selected':'' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field"><div class="form-label">Risk Level *</div>
          <select class="form-select" name="risk_level" required>
            <?php foreach (['Low','Medium','High','Maximum'] as $rl): ?>
              <option value="<?= e($rl) ?>" <?= old('risk_level')===$rl?'selected':'' ?>><?= e($rl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field"><div class="form-label">IPC Section (Primary Charge)</div>
          <select class="form-select" name="ipc">
            <option value="">— Select IPC —</option>
            <?php foreach ($ipcList as $ipc): ?>
              <option value="<?= e($ipc['IPC']) ?>" <?= old('ipc')==$ipc['IPC']?'selected':'' ?>>§<?= e($ipc['IPC']) ?> · <?= e(substr($ipc['Description'],0,60)) ?>…</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:18px;display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">➕ Register Prisoner</button>
        <a href="?page=prisoners" class="btn btn-ghost">Cancel</a>
      </div>
    </div>
  </div>
</form>
