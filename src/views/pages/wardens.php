<?php
$pageTitle = 'Wardens';
$pdo = db();
$search = trim($_GET['q'] ?? '');
$where = ['1=1']; $params = [];
if ($search) { $where[] = "(w.First_name LIKE :q OR w.Last_name LIKE :q OR w.Email LIKE :q)"; $params[':q'] = "%$search%"; }

$stmt = $pdo->prepare("SELECT w.*, wp.Warden_phone, s.Section_name, s.Security_level FROM Warden w LEFT JOIN Warden_phone wp ON w.Warden_id=wp.Warden_id AND wp.Phone_type='Primary' LEFT JOIN Section s ON s.Warden_id=w.Warden_id WHERE ".implode(' AND ',$where)." ORDER BY w.Warden_id");
$stmt->execute($params);
$wardens = $stmt->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Wardens</div><div class="page-hdr-sub">Section wardens · prisondb.Warden</div></div>
  <a href="?page=add-warden" class="btn btn-primary">➕ Add Warden</a>
</div>

<form method="GET">
  <input type="hidden" name="page" value="wardens">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?= e($search) ?>" placeholder="Search warden name or email…">
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <a href="?page=wardens" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>DOB</th><th>Hire Date</th><th>Status</th><th>Assigned Section</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$wardens): ?>
      <tr><td colspan="9"><div class="empty">NO_WARDENS_FOUND</div></td></tr>
    <?php else: foreach ($wardens as $w):
      $sc = $w['Status'] === 'Active' ? 'b-green' : 'b-red';
      $slv = ['Minimum'=>'b-green','Medium'=>'b-yellow','Maximum'=>'b-red','Super Maximum'=>'b-purple'][$w['Security_level']??''] ?? 'b-gray';
    ?>
      <tr>
        <td><span class="pid">WAR<?= str_pad($w['Warden_id'],3,'0',STR_PAD_LEFT) ?></span></td>
        <td><div class="p-name"><?= e($w['First_name'].' '.$w['Last_name']) ?></div></td>
        <td><span class="tag tag-teal"><?= e($w['Warden_phone'] ?? '—') ?></span></td>
        <td style="font-size:11.5px;color:var(--muted)"><?= e($w['Email'] ?? '—') ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($w['Date_of_birth'] ?? '—') ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($w['Hire_date'] ?? '—') ?></td>
        <td><span class="badge <?= e($sc) ?>"><?= e($w['Status']) ?></span></td>
        <td>
          <?php if ($w['Section_name']): ?>
            <div style="font-size:11.5px"><?= e($w['Section_name']) ?></div>
            <span class="badge <?= e($slv) ?>" style="margin-top:2px"><?= e($w['Security_level']) ?></span>
          <?php else: ?><span style="color:var(--muted);font-size:11px">Unassigned</span><?php endif; ?>
        </td>
        <td>
          <div class="act">
            <form method="POST" action="?page=staff-action" onsubmit="return confirm('Delete this warden? They will be archived.')">
              <input type="hidden" name="_action" value="staff">
              <input type="hidden" name="action"  value="delete_warden">
              <input type="hidden" name="id"      value="<?= e($w['Warden_id']) ?>">
              <button type="submit" class="act-btn dng" title="Delete &amp; Archive">
                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </form>
          </div>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
