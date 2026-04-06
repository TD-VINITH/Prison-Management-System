<?php
$pageTitle = 'Crime Records';
$pdo = db();

$search  = trim($_GET['q']   ?? '');
$fCat    = $_GET['cat']      ?? '';
$fSev    = $_GET['sev']      ?? '';

$where = ['1=1']; $params = [];
if ($search) { $where[]="(cr.Description LIKE :q OR cr.IPC LIKE :q OR p.First_name LIKE :q OR p.Last_name LIKE :q)"; $params[':q']="%$search%"; }
if ($fCat)   { $where[]="cr.Category=:cat"; $params[':cat']=$fCat; }
if ($fSev)   { $where[]="cr.Severity=:sev"; $params[':sev']=$fSev; }

$sql = "SELECT cm.*, cr.Description, cr.Category, cr.Severity,
               CONCAT(p.First_name,' ',p.Last_name) prisoner_name, p.Prisoner_id
        FROM Commits cm
        JOIN Crime c2 ON cm.IPC = c2.IPC
        JOIN Crime cr ON cm.IPC = cr.IPC
        JOIN Prisoner p ON cm.Prisoner_id = p.Prisoner_id
        WHERE ".implode(' AND ',$where)."
        ORDER BY cm.Conviction_date DESC, p.Prisoner_id";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Crime Records</div><div class="page-hdr-sub">Prisoner–IPC commit records · prisondb.Commits</div></div>
</div>

<form method="GET">
  <input type="hidden" name="page" value="crimes">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?= e($search) ?>" placeholder="Search prisoner, IPC description…">
    </div>
    <select name="cat" class="sel" onchange="this.form.submit()">
      <option value="">All Categories</option>
      <?php foreach (['Violent','Non-Violent','Drug-Related','White-Collar','Property','Sexual','Cyber'] as $c): ?>
        <option value="<?= e($c) ?>" <?= $fCat===$c?'selected':'' ?>><?= e($c) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="sev" class="sel" onchange="this.form.submit()">
      <option value="">All Severity</option>
      <?php foreach (['Minor','Major','Serious','Very Serious'] as $s): ?>
        <option value="<?= e($s) ?>" <?= $fSev===$s?'selected':'' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <a href="?page=crimes" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>IPC §</th><th>Description</th><th>Category</th><th>Severity</th><th>Prisoner</th><th>Conviction Date</th><th>Sentence</th><th>Fine (₹)</th></tr></thead>
    <tbody>
    <?php if (!$records): ?>
      <tr><td colspan="8"><div class="empty">NO_CRIME_RECORDS — No matching records</div></td></tr>
    <?php else: foreach ($records as $r):
      $cc = ['Violent'=>'color:var(--red)','Non-Violent'=>'color:var(--green)','Drug-Related'=>'color:var(--purple)','White-Collar'=>'color:var(--orange)','Property'=>'color:var(--blue)','Sexual'=>'color:#ec4899'][$r['Category']] ?? '';
      $sc = ['Minor'=>'b-green','Major'=>'b-yellow','Serious'=>'b-orange','Very Serious'=>'b-red'][$r['Severity']] ?? 'b-gray';
    ?>
      <tr>
        <td><span style="font-family:'IBM Plex Mono',monospace;color:var(--red)">§<?= e($r['IPC']) ?></span></td>
        <td style="max-width:280px;font-size:12px;color:var(--dim)"><?= e($r['Description']) ?></td>
        <td><span style="font-size:10px;font-family:'IBM Plex Mono',monospace;<?= e($cc) ?>"><?= e($r['Category']) ?></span></td>
        <td><span class="badge <?= e($sc) ?>"><?= e($r['Severity']) ?></span></td>
        <td>
          <div class="p-name"><?= e($r['prisoner_name']) ?></div>
          <div class="pid">#<?= str_pad($r['Prisoner_id'],3,'0',STR_PAD_LEFT) ?></div>
        </td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?= e($r['Conviction_date'] ?? '—') ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px"><?= e($r['Sentence_length_months'] ? $r['Sentence_length_months'].' mo' : '—') ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px">₹<?= e(number_format($r['Fine_amount'] ?? 0, 0, '.', ',')) ?></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
  <div style="padding:11px 18px;font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted);border-top:1px solid var(--border)"><?= count($records) ?> record(s)</div>
</div>
