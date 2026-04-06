<?php
$pageTitle = 'Transfer Section';
$pdo = db();
$prisoners = $pdo->query("SELECT p.Prisoner_id,p.First_name,p.Last_name,p.Section_id,s.Section_name FROM Prisoner p JOIN Section s ON p.Section_id=s.Section_id WHERE p.Status_inout='in' ORDER BY p.Prisoner_id")->fetchAll();
$sections  = $pdo->query("SELECT s.*,CONCAT(w.First_name,' ',w.Last_name) warden_name FROM Section s JOIN Warden w ON s.Warden_id=w.Warden_id ORDER BY s.Section_id")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Transfer Prisoner Section</div><div class="page-hdr-sub">Move prisoner between sections · Warden Function</div></div>
</div>

<div class="g2" style="display:grid;gap:18px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Section Transfer Form</span></div>
    <div style="padding:20px">
      <form method="POST" action="?page=prisoner-action">
        <input type="hidden" name="_action" value="prisoner">
        <input type="hidden" name="action"  value="transfer_section">
        <div style="display:flex;flex-direction:column;gap:14px">
          <div class="form-field">
            <div class="form-label">Prisoner *</div>
            <select class="form-select" name="prisoner_id" required>
              <option value="">— Select Prisoner —</option>
              <?php foreach ($prisoners as $p): ?>
                <option value="<?= e($p['Prisoner_id']) ?>">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?> · <?= e($p['First_name'].' '.$p['Last_name']) ?> → <?= e($p['Section_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <div class="form-label">Transfer to Section *</div>
            <select class="form-select" name="section_id" required>
              <option value="">— Select New Section —</option>
              <?php foreach ($sections as $s): ?>
                <option value="<?= e($s['Section_id']) ?>"><?= e($s['Section_id'].' · '.$s['Section_name']) ?> (<?= e($s['Security_level']) ?>) — <?= e($s['Current_population'].'/'.$s['Capacity']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Confirm Transfer</button>
        </div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Section Capacity Summary</span></div>
    <?php foreach ($sections as $s):
      $pct = $s['Capacity'] > 0 ? round(($s['Current_population']/$s['Capacity'])*100) : 0;
      $col = $pct>=90?'#ef4444':($pct>=70?'#f97316':($pct>=50?'#eab308':'#22c55e'));
      $slv = ['Minimum'=>'b-green','Medium'=>'b-yellow','Maximum'=>'b-red','Super Maximum'=>'b-purple'][$s['Security_level']]??'b-gray';
    ?>
      <div style="padding:10px 18px;display:flex;align-items:center;gap:12px;border-bottom:1px solid rgba(37,40,48,.4)">
        <span class="badge <?= e($slv) ?>"><?= e($s['Security_level']) ?></span>
        <span style="font-size:12px;font-weight:500;flex:1"><?= e($s['Section_name']) ?></span>
        <div class="cap-wrap" style="width:120px"><div class="cap-bar"><div class="cap-fill" style="width:<?= e($pct) ?>%;background:<?= e($col) ?>"></div></div><div class="cap-lbl"><?= e($pct) ?>%</div></div>
        <span style="font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted)"><?= e($s['Current_population'].'/'.$s['Capacity']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
