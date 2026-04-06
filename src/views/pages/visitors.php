<?php
$pageTitle = 'Visitor Logs';
$pdo = db();
$search  = trim($_GET['q']     ?? '');
$fStatus = $_GET['status']     ?? '';

$where = ['1=1']; $params = [];
if ($search) { $where[] = "(vis.First_name LIKE :q OR vis.Last_name LIKE :q OR vis.Aadhaar LIKE :q OR p.First_name LIKE :q OR p.Last_name LIKE :q)"; $params[':q'] = "%$search%"; }
if ($fStatus) { $where[] = "v.Status=:st"; $params[':st'] = $fStatus; }

$stmt = $pdo->prepare("
  SELECT v.*, CONCAT(vis.First_name,' ',vis.Last_name) vname, vis.Phone vphone, vis.Aadhaar,
         vis.Relationship_with_prisoner rel,
         CONCAT(p.First_name,' ',p.Last_name) pname, p.Prisoner_id
  FROM Visit v
  JOIN Visitor vis ON v.Visitor_aadhaar = vis.Aadhaar
  JOIN Prisoner p  ON v.Prisoner_id     = p.Prisoner_id
  WHERE " . implode(' AND ', $where) . "
  ORDER BY v.Date_visit DESC, v.Visit_id DESC
");
$stmt->execute($params);
$visits = $stmt->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Visitor Logs</div><div class="page-hdr-sub">Visit schedule and history · prisondb.Visit</div></div>
  <a href="?page=add-visitor" class="btn btn-primary">➕ Register Visit</a>
</div>

<form method="GET">
  <input type="hidden" name="page" value="visitors">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?= e($search) ?>" placeholder="Search visitor, prisoner, Aadhaar…">
    </div>
    <select name="status" class="sel" onchange="this.form.submit()">
      <option value="">All Status</option>
      <?php foreach (['Scheduled','Completed','Cancelled','No-Show'] as $st): ?>
        <option value="<?= e($st) ?>" <?= $fStatus===$st?'selected':'' ?>><?= e($st) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <a href="?page=visitors" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>ID</th><th>Visitor</th><th>Aadhaar</th><th>Date</th><th>Time Slot</th><th>Prisoner</th><th>Relation</th><th>Status</th><th>Notes</th></tr></thead>
    <tbody>
    <?php if (!$visits): ?>
      <tr><td colspan="9"><div class="empty">NO_VISIT_RECORDS</div></td></tr>
    <?php else: foreach ($visits as $v):
      $sc = ['Scheduled'=>'b-blue','Completed'=>'b-green','Cancelled'=>'b-red','No-Show'=>'b-orange'][$v['Status']] ?? 'b-gray';
    ?>
      <tr>
        <td><span class="pid">#<?= str_pad($v['Visit_id'],3,'0',STR_PAD_LEFT) ?></span></td>
        <td>
          <div class="p-name"><?= e($v['vname']) ?></div>
          <div class="p-sub"><?= e($v['vphone'] ?? '') ?></div>
        </td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted)"><?= e($v['Aadhaar']) ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px"><?= e($v['Date_visit']) ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px"><?= e($v['Time_slot']) ?></td>
        <td>
          <div class="p-name"><?= e($v['pname']) ?></div>
          <div class="pid">#<?= str_pad($v['Prisoner_id'],3,'0',STR_PAD_LEFT) ?></div>
        </td>
        <td style="font-size:12px"><?= e($v['rel'] ?? '—') ?></td>
        <td><span class="badge <?= e($sc) ?>"><?= e($v['Status']) ?></span></td>
        <td style="font-size:11px;color:var(--muted);max-width:140px"><?= e($v['Notes'] ?? '—') ?></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
  <div style="padding:11px 18px;font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted);border-top:1px solid var(--border)"><?= count($visits) ?> record(s)</div>
</div>
