<?php
$pageTitle = 'Update Prisoner Status';
$pdo = db();
$prisoners = $pdo->query("SELECT p.Prisoner_id, p.First_name, p.Last_name, p.Status_inout, p.Risk_level, p.Date_out, s.Section_name FROM Prisoner p JOIN Section s ON p.Section_id=s.Section_id ORDER BY p.Prisoner_id")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Update Prisoner Status</div><div class="page-hdr-sub">Change IN / OUT / Transferred / Released / Escaped · Officer Function</div></div>
</div>

<div class="g2" style="display:grid;gap:18px;margin-bottom:20px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Status Update Form</span></div>
    <div style="padding:20px">
      <form method="POST" action="?page=prisoner-action">
        <input type="hidden" name="_action" value="prisoner">
        <input type="hidden" name="action"  value="update_status">
        <div style="display:flex;flex-direction:column;gap:14px">
          <div class="form-field">
            <div class="form-label">Prisoner *</div>
            <select class="form-select" name="prisoner_id" required>
              <option value="">— Select Prisoner —</option>
              <?php foreach ($prisoners as $p): ?>
                <option value="<?= e($p['Prisoner_id']) ?>">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?> · <?= e($p['First_name'].' '.$p['Last_name']) ?> (<?= strtoupper($p['Status_inout']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <div class="form-label">New Status *</div>
            <select class="form-select" name="status" required>
              <option value="in">In — Currently Incarcerated</option>
              <option value="out">Out — Sentence Served</option>
              <option value="transferred">Transferred — Moved to Another Facility</option>
              <option value="released">Released — Early Release</option>
              <option value="escaped">Escaped — Alert Triggered</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Update Status</button>
        </div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">Status Reference</span></div>
    <div style="padding:16px;display:flex;flex-direction:column;gap:12px">
      <?php foreach ([
        ['b-green','IN','Prisoner is currently inside the prison facility.'],
        ['b-gray','OUT','Prisoner has completed sentence and been released.'],
        ['b-blue','TRANSFERRED','Prisoner has been moved to another facility.'],
        ['b-green','RELEASED','Prisoner released early — good conduct / parole.'],
        ['b-red','ESCAPED','Prisoner has escaped. Trigger alert immediately.'],
      ] as [$cls,$lbl,$desc]): ?>
      <div style="display:flex;gap:10px;align-items:flex-start">
        <span class="badge <?= e($cls) ?>" style="white-space:nowrap"><?= e($lbl) ?></span>
        <span style="font-size:12px;color:var(--dim)"><?= e($desc) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Current Overview -->
<div class="panel">
  <div class="panel-header"><span class="panel-title">All Prisoners — Current Status</span></div>
  <table class="tbl">
    <thead><tr><th>ID</th><th>Name</th><th>Section</th><th>Status</th><th>Risk</th><th>Expected Release</th></tr></thead>
    <tbody>
    <?php foreach ($prisoners as $p):
      $sc = ['in'=>'b-green','out'=>'b-gray','transferred'=>'b-blue','released'=>'b-green','escaped'=>'b-red'][$p['Status_inout']] ?? 'b-gray';
      $rc = ['Low'=>'r-low','Medium'=>'r-medium','High'=>'r-high','Maximum'=>'r-maximum'][$p['Risk_level']] ?? 'r-medium';
    ?>
      <tr>
        <td><span class="pid">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?></span></td>
        <td><?= e($p['First_name'].' '.$p['Last_name']) ?></td>
        <td style="font-size:11.5px"><?= e($p['Section_name']) ?></td>
        <td><span class="badge <?= e($sc) ?>"><?= e(strtoupper($p['Status_inout'])) ?></span></td>
        <td><span class="risk <?= e($rc) ?>"><?= e($p['Risk_level']) ?></span></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--accent)"><?= e($p['Date_out'] ?? '—') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
