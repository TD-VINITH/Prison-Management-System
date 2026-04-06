<?php
$pageTitle = 'Add IPC to Prisoner';
$pdo = db();
$prisoners = $pdo->query("SELECT Prisoner_id,First_name,Last_name FROM Prisoner WHERE Status_inout='in' ORDER BY Prisoner_id")->fetchAll();
$ipcList   = $pdo->query("SELECT IPC,Description,Severity FROM Crime ORDER BY IPC")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Add IPC to Prisoner</div><div class="page-hdr-sub">Link new crime charge to existing prisoner · Officer Function</div></div>
</div>

<div class="g2" style="display:grid;gap:18px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">IPC Assignment Form</span></div>
    <div style="padding:20px">
      <form method="POST" action="?page=prisoner-action">
        <input type="hidden" name="_action" value="prisoner">
        <input type="hidden" name="action"  value="add_ipc">
        <div style="display:flex;flex-direction:column;gap:14px">
          <div class="form-field">
            <div class="form-label">Prisoner *</div>
            <select class="form-select" name="prisoner_id" required>
              <option value="">— Select Prisoner —</option>
              <?php foreach ($prisoners as $p): ?>
                <option value="<?= e($p['Prisoner_id']) ?>">#<?= str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT) ?> · <?= e($p['First_name'].' '.$p['Last_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <div class="form-label">IPC Section *</div>
            <select class="form-select" name="ipc" required>
              <option value="">— Select IPC Section —</option>
              <?php foreach ($ipcList as $ipc): ?>
                <option value="<?= e($ipc['IPC']) ?>">§<?= e($ipc['IPC']) ?> · <?= e(substr($ipc['Description'],0,55)) ?>…</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <div class="form-label">Conviction Date</div>
            <input class="form-input" type="date" name="conviction_date" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="form-field">
            <div class="form-label">Sentence Length (months)</div>
            <input class="form-input" type="number" name="sentence" placeholder="e.g. 36" min="1">
          </div>
          <div class="form-field">
            <div class="form-label">Fine Amount (₹)</div>
            <input class="form-input" type="number" name="fine" placeholder="e.g. 50000" min="0" step="0.01">
          </div>
          <button type="submit" class="btn btn-primary">Add IPC Charge</button>
        </div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><span class="panel-title">IPC Quick Reference</span></div>
    <div style="max-height:480px;overflow-y:auto">
      <table class="tbl">
        <thead><tr><th>§</th><th>Description</th><th>Severity</th></tr></thead>
        <tbody>
        <?php foreach ($ipcList as $ipc):
          $sc = ['Minor'=>'b-green','Major'=>'b-yellow','Serious'=>'b-orange','Very Serious'=>'b-red'][$ipc['Severity']] ?? 'b-gray';
        ?>
          <tr>
            <td style="font-family:'IBM Plex Mono',monospace;color:var(--accent)">§<?= e($ipc['IPC']) ?></td>
            <td style="font-size:11px;color:var(--dim)"><?= e($ipc['Description']) ?></td>
            <td><span class="badge <?= e($sc) ?>"><?= e($ipc['Severity']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
