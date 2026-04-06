<?php
$pageTitle = 'IPC Sections';
$pdo = db();
$search = trim($_GET['q']  ?? '');
$fCat   = $_GET['cat']     ?? '';
$fSev   = $_GET['sev']     ?? '';

$where = ['1=1']; $params = [];
if ($search) { $where[] = "(Description LIKE :q OR IPC LIKE :q)"; $params[':q'] = "%$search%"; }
if ($fCat)   { $where[] = "Category=:cat"; $params[':cat'] = $fCat; }
if ($fSev)   { $where[] = "Severity=:sev"; $params[':sev'] = $fSev; }

$stmt = $pdo->prepare("SELECT * FROM Crime WHERE ".implode(' AND ',$where)." ORDER BY IPC");
$stmt->execute($params);
$ipcList = $stmt->fetchAll();
$total   = $pdo->query("SELECT COUNT(*) FROM Crime")->fetchColumn();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">IPC Sections</div><div class="page-hdr-sub">Indian Penal Code reference · prisondb.Crime</div></div>
</div>

<form method="GET">
  <input type="hidden" name="page" value="ipc">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?= e($search) ?>" placeholder="Search section number or description…">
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
    <a href="?page=ipc" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>Section §</th><th>Description</th><th>Category</th><th>Severity</th></tr></thead>
    <tbody>
    <?php if (!$ipcList): ?>
      <tr><td colspan="4"><div class="empty">NO_IPC_RECORDS</div></td></tr>
    <?php else: foreach ($ipcList as $ipc):
      $cc = ['Violent'=>'color:var(--red)','Non-Violent'=>'color:var(--green)','Drug-Related'=>'color:var(--purple)','White-Collar'=>'color:var(--orange)','Property'=>'color:var(--blue)','Sexual'=>'color:#ec4899','Cyber'=>'color:var(--teal)'][$ipc['Category']] ?? '';
      $sc = ['Minor'=>'b-green','Major'=>'b-yellow','Serious'=>'b-orange','Very Serious'=>'b-red'][$ipc['Severity']] ?? 'b-gray';
    ?>
      <tr>
        <td><span style="font-family:'IBM Plex Mono',monospace;font-size:13px;color:var(--accent)">§<?= e($ipc['IPC']) ?></span></td>
        <td style="max-width:420px;font-size:12.5px;color:var(--dim)"><?= e($ipc['Description']) ?></td>
        <td><span style="font-size:10px;font-family:'IBM Plex Mono',monospace;<?= e($cc) ?>"><?= e($ipc['Category']) ?></span></td>
        <td><span class="badge <?= e($sc) ?>"><?= e($ipc['Severity']) ?></span></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
  <div style="padding:11px 18px;font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted);border-top:1px solid var(--border)"><?= count($ipcList) ?> of <?= e($total) ?> sections</div>
</div>
