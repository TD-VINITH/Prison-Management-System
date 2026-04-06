<?php
$pageTitle = 'Deleted Wardens Archive';
$pdo = db();
$records = $pdo->query("SELECT * FROM Deleted_wardens ORDER BY Deleted_date DESC")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Deleted Wardens Archive</div><div class="page-hdr-sub">Historical records · prisondb.Deleted_wardens</div></div>
</div>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>ID</th><th>Username</th><th>Name</th><th>Deleted Date</th><th>Deleted By</th><th>Reason</th></tr></thead>
    <tbody>
    <?php if (!$records): ?>
      <tr><td colspan="6"><div class="empty">NO_ARCHIVED_RECORDS — No wardens have been deleted yet</div></td></tr>
    <?php else: foreach ($records as $r): ?>
      <tr>
        <td><span class="pid">WAR<?= str_pad($r['Warden_id'],3,'0',STR_PAD_LEFT) ?></span></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px"><?= e($r['Warden_uname']) ?></td>
        <td><?= e($r['First_name'].' '.$r['Last_name']) ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($r['Deleted_date']) ?></td>
        <td style="font-size:11.5px"><?= e($r['Deleted_by'] ?? 'admin') ?></td>
        <td style="font-size:12px;color:var(--muted)"><?= e($r['Reason_for_deletion'] ?? '—') ?></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
