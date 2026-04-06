<?php
$pageTitle = 'Officers';
$pdo = db();
$search = trim($_GET['q']    ?? '');
$fDept  = $_GET['dept']      ?? '';

$where = ['1=1']; $params = [];
if ($search) { $where[] = "(o.First_name LIKE :q OR o.Last_name LIKE :q OR o.Title LIKE :q OR o.Email LIKE :q)"; $params[':q'] = "%$search%"; }
if ($fDept)  { $where[] = "o.Department=:d"; $params[':d'] = $fDept; }

$stmt = $pdo->prepare("SELECT o.*, op.Officer_phone FROM Officer o LEFT JOIN Officer_phone op ON o.Officer_id=op.Officer_id AND op.Phone_type='Primary' WHERE ".implode(' AND ',$where)." ORDER BY o.Officer_id");
$stmt->execute($params);
$officers = $stmt->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Officers</div><div class="page-hdr-sub">Law enforcement staff · prisondb.Officer</div></div>
  <a href="?page=add-officer" class="btn btn-primary">➕ Add Officer</a>
</div>

<form method="GET">
  <input type="hidden" name="page" value="officers">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?= e($search) ?>" placeholder="Search name, title, email…">
    </div>
    <select name="dept" class="sel" onchange="this.form.submit()">
      <option value="">All Departments</option>
      <?php foreach (['Security','Investigation','Administration','Medical'] as $d): ?>
        <option value="<?= e($d) ?>" <?= $fDept===$d?'selected':'' ?>><?= e($d) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <a href="?page=officers" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>ID</th><th>Name</th><th>Title</th><th>Department</th><th>DOB</th><th>Hire Date</th><th>Phone</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$officers): ?>
      <tr><td colspan="10"><div class="empty">NO_OFFICERS_FOUND</div></td></tr>
    <?php else: foreach ($officers as $o):
      $sc = $o['Status'] === 'Active' ? 'b-green' : 'b-red';
    ?>
      <tr>
        <td><span class="pid">OFF<?= str_pad($o['Officer_id'],3,'0',STR_PAD_LEFT) ?></span></td>
        <td><div class="p-name"><?= e($o['First_name'].' '.$o['Last_name']) ?></div></td>
        <td style="font-size:12px"><?= e($o['Title']) ?></td>
        <td><span class="tag tag-blue"><?= e($o['Department'] ?? '—') ?></span></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($o['Date_of_birth']) ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($o['Hire_date'] ?? '—') ?></td>
        <td><span class="tag tag-teal"><?= e($o['Officer_phone'] ?? '—') ?></span></td>
        <td style="font-size:11.5px;color:var(--muted)"><?= e($o['Email'] ?? '—') ?></td>
        <td><span class="badge <?= e($sc) ?>"><?= e($o['Status']) ?></span></td>
        <td>
          <div class="act">
            <form method="POST" action="?page=staff-action" onsubmit="return confirm('Delete this officer?')">
              <input type="hidden" name="_action" value="staff">
              <input type="hidden" name="action"  value="delete_officer">
              <input type="hidden" name="id"      value="<?= e($o['Officer_id']) ?>">
              <button type="submit" class="act-btn dng" title="Delete">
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
