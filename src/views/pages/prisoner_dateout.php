<?php
$pageTitle = 'Update Release Date';
$pdo = db();
$prisoners = $pdo->query("SELECT Prisoner_id,First_name,Last_name,Date_out FROM Prisoner WHERE Status_inout='in' ORDER BY Date_out ASC")->fetchAll();
$upcoming  = $pdo->query("SELECT p.*, s.Section_name FROM Prisoner p JOIN Section s ON p.Section_id=s.Section_id WHERE p.Status_inout='in' AND p.Date_out BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 365 DAY) ORDER BY p.Date_out ASC")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Update Release Date</div><div class="page-hdr-sub">Modify prisoner expected release date · Officer Function</div></div>
</div>

<div class="g2" style="display:grid;gap:18px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Date Out Update Form</span></div>
    <div style="padding:20px">
      <form method="POST" action="?page=prisoner-action">
        <input type="hidden" name="_action" value="prisoner">
        <input type="hidden" name="action"  value="update_dateout">
        <div style="display:flex;flex-direction:column;gap:14px">
          <div class="form-field">
            <div class="form-label">Prisoner *</div>
            <select class="form-select" name="prisoner_id" required>
              <option value="">— Select Prisoner —</option>
              <?php foreach ($prisoners as $p): ?>
                <option value="<?= e($p['Prisoner_id']) ?>">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?> · <?= e($p['First_name'].' '.$p['Last_name']) ?> (<?= e($p['Date_out']??'No date') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <div class="form-label">New Release Date *</div>
            <input class="form-input" type="date" name="date_out" required>
          </div>
          <button type="submit" class="btn btn-primary">Update Release Date</button>
        </div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Upcoming Releases (Next 365 Days)</span></div>
    <table class="tbl">
      <thead><tr><th>Name</th><th>Section</th><th>Release Date</th></tr></thead>
      <tbody>
      <?php if (!$upcoming): ?>
        <tr><td colspan="3"><div class="empty">No upcoming releases</div></td></tr>
      <?php else: foreach ($upcoming as $p): ?>
        <tr>
          <td><div class="p-name"><?= e($p['First_name'].' '.$p['Last_name']) ?></div></td>
          <td style="font-size:11.5px"><?= e($p['Section_name']) ?></td>
          <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--accent)"><?= e($p['Date_out']) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
