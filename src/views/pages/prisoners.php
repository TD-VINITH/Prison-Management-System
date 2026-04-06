<?php
$pageTitle = 'Prisoner Records';
$pdo       = db();
$search    = trim($_GET['q']      ?? '');
$fRisk     = $_GET['risk']        ?? '';
$fSec      = (int)($_GET['section'] ?? 0);
$fCrime    = $_GET['crime']       ?? '';
$fStatus   = $_GET['status']      ?? '';
$where=[]; $params=[];
if($search){ $where[]='(p.First_name LIKE :q OR p.Last_name LIKE :q OR p.Address LIKE :q OR CONCAT(p.First_name," ",p.Last_name) LIKE :q)'; $params[':q']="%$search%"; }
if($fRisk)  { $where[]='p.Risk_level=:r';     $params[':r']=$fRisk; }
if($fSec)   { $where[]='p.Section_id=:s';     $params[':s']=$fSec; }
if($fCrime) { $where[]='p.Crime_category=:c'; $params[':c']=$fCrime; }
if($fStatus){ $where[]='p.Status_inout=:st';  $params[':st']=$fStatus; }
$whereStr = $where ? 'WHERE '.implode(' AND ',$where) : '';
$stmt = $pdo->prepare("SELECT p.*,s.Section_name FROM Prisoner p JOIN Section s ON p.Section_id=s.Section_id $whereStr ORDER BY p.Prisoner_id DESC");
$stmt->execute($params); $prisoners=$stmt->fetchAll();
$sections = $pdo->query("SELECT Section_id,Section_name FROM Section ORDER BY Section_id")->fetchAll();
$riskClass=['Low'=>'r-low','Medium'=>'r-medium','High'=>'r-high','Maximum'=>'r-maximum'];
$statusClass=['in'=>'b-green','out'=>'b-gray','transferred'=>'b-blue','released'=>'b-green','escaped'=>'b-red'];
$crimeColor=['Violent'=>'color:var(--red)','Non-Violent'=>'color:var(--green)','Drug-Related'=>'color:var(--purple)','White-Collar'=>'color:var(--orange)','Property'=>'color:var(--blue)','Sexual'=>'color:#ec4899'];
$totalIn = $pdo->query("SELECT COUNT(*) FROM Prisoner WHERE Status_inout='in'")->fetchColumn();
$totalHighRisk = $pdo->query("SELECT COUNT(*) FROM Prisoner WHERE Risk_level IN('High','Maximum') AND Status_inout='in'")->fetchColumn();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Prisoner Records</div><div class="page-hdr-sub">All incarcerated individuals · prisondb.Prisoner</div></div>
  <a href="?page=add-prisoner" class="btn btn-primary">➕ Add Prisoner</a>
</div>
<div style="display:flex;gap:1px;background:var(--border);border:1px solid var(--border);border-radius:8px;overflow:hidden;margin-bottom:18px">
  <?php foreach([['Total Records',count($prisoners),''],['Currently IN',$totalIn,'var(--green)'],['High/Max Risk',$totalHighRisk,'var(--red)']] as [$l,$v,$c]): ?>
  <div style="flex:1;padding:11px 16px;background:var(--surface)"><div style="font-family:'Bebas Neue',sans-serif;font-size:20px;<?=$c?'color:'.$c:''?>"><?=e($v)?></div><div style="font-size:10px;color:var(--muted)"><?=e($l)?></div></div>
  <?php endforeach; ?>
</div>
<form method="GET" action="?page=prisoners">
  <div class="toolbar">
    <div class="search-wrap">
      <svg class="search-ico" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input class="search-input" name="q" value="<?=e($search)?>" placeholder="Search name, address…" autofocus>
    </div>
    <select name="risk" class="sel" onchange="this.form.submit()"><option value="">All Risk</option><?php foreach(['Low','Medium','High','Maximum'] as $r):?><option value="<?=e($r)?>" <?=$fRisk===$r?'selected':''?>><?=e($r)?></option><?php endforeach;?></select>
    <select name="section" class="sel" onchange="this.form.submit()"><option value="">All Sections</option><?php foreach($sections as $s):?><option value="<?=e($s['Section_id'])?>" <?=$fSec==$s['Section_id']?'selected':''?>><?=e($s['Section_name'])?></option><?php endforeach;?></select>
    <select name="crime" class="sel" onchange="this.form.submit()"><option value="">All Crime Types</option><?php foreach(['Violent','Non-Violent','Drug-Related','White-Collar','Property','Sexual'] as $c):?><option value="<?=e($c)?>" <?=$fCrime===$c?'selected':''?>><?=e($c)?></option><?php endforeach;?></select>
    <select name="status" class="sel" onchange="this.form.submit()"><option value="">All Status</option><?php foreach(['in','out','transferred','released','escaped'] as $st):?><option value="<?=e($st)?>" <?=$fStatus===$st?'selected':''?>><?=strtoupper($st)?></option><?php endforeach;?></select>
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <a href="?page=prisoners" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>
<div class="tbl-wrap">
  <table class="tbl"><thead><tr><th>ID</th><th>Name</th><th>DOB</th><th>Date In</th><th>Date Out</th><th>Section</th><th>Crime</th><th>Risk</th><th>Status</th></tr></thead>
  <tbody>
  <?php if(!$prisoners):?><tr><td colspan="9"><div class="empty">NO_RECORDS_FOUND — Adjust your filters</div></td></tr>
  <?php else:foreach($prisoners as $p):
    $rc=$riskClass[$p['Risk_level']]??'r-medium';
    $sc=$statusClass[$p['Status_inout']]??'b-gray';
    $cc=$crimeColor[$p['Crime_category']]??''; ?>
  <tr>
    <td><span class="pid">#<?=str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT)?></span></td>
    <td><div class="p-name"><?=e($p['First_name'].' '.$p['Last_name'])?></div></td>
    <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?=e($p['Dob'])?></td>
    <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?=e($p['Date_in'])?></td>
    <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?=e($p['Date_out']??'—')?></td>
    <td style="font-size:11.5px"><?=e($p['Section_name'])?></td>
    <td><span style="font-size:10px;font-family:'IBM Plex Mono',monospace;<?=e($cc)?>"><?=e($p['Crime_category'])?></span></td>
    <td><span class="risk <?=e($rc)?>"><?=e($p['Risk_level'])?></span></td>
    <td><span class="badge <?=e($sc)?>"><?=e(strtoupper($p['Status_inout']))?></span></td>
  </tr>
  <?php endforeach;endif;?>
  </tbody></table>
  <div style="padding:11px 18px;font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted);border-top:1px solid var(--border)">Showing <?=count($prisoners)?> record(s)</div>
</div>
