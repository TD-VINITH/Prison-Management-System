<?php
$pageTitle  = 'Dashboard';
$pdo        = db();
$stats      = $pdo->query("SELECT
  (SELECT COUNT(*) FROM Prisoner WHERE Status_inout='in') total_prisoners,
  (SELECT COUNT(*) FROM Prisoner WHERE Status_inout='in' AND Risk_level IN('High','Maximum')) high_risk,
  (SELECT COUNT(*) FROM Officer  WHERE Status='Active') officers,
  (SELECT COUNT(*) FROM Warden   WHERE Status='Active') wardens,
  (SELECT COUNT(*) FROM Section) sections,
  (SELECT COALESCE(SUM(Capacity),0) FROM Section) total_cap,
  (SELECT COALESCE(SUM(Current_population),0) FROM Section) total_pop,
  (SELECT COUNT(*) FROM Visit WHERE Date_visit=CURDATE()) today_visits,
  (SELECT COUNT(*) FROM Visit WHERE Status='Scheduled') scheduled_visits,
  (SELECT COUNT(*) FROM Prisoner WHERE Status_inout='in' AND Risk_level='Maximum') max_risk
")->fetch();
$sections     = $pdo->query("SELECT s.*,CONCAT(w.First_name,' ',w.Last_name) warden_name FROM Section s JOIN Warden w ON s.Warden_id=w.Warden_id ORDER BY s.Section_id")->fetchAll();
$crimeDist    = $pdo->query("SELECT Crime_category,COUNT(*) cnt FROM Prisoner WHERE Status_inout='in' GROUP BY Crime_category ORDER BY cnt DESC")->fetchAll();
$recentVisits = $pdo->query("SELECT v.*,CONCAT(vis.First_name,' ',vis.Last_name) vname,vis.Relationship_with_prisoner rel,CONCAT(p.First_name,' ',p.Last_name) pname FROM Visit v JOIN Visitor vis ON v.Visitor_aadhaar=vis.Aadhaar JOIN Prisoner p ON v.Prisoner_id=p.Prisoner_id ORDER BY v.Visit_id DESC LIMIT 6")->fetchAll();
$highRisk     = $pdo->query("SELECT p.*,s.Section_name FROM Prisoner p JOIN Section s ON p.Section_id=s.Section_id WHERE p.Risk_level IN('High','Maximum') AND p.Status_inout='in' ORDER BY FIELD(p.Risk_level,'Maximum','High') LIMIT 5")->fetchAll();
$ipcCount     = $pdo->query("SELECT COUNT(*) FROM Commits")->fetchColumn();
$occupancyPct = $stats['total_cap']>0 ? round(($stats['total_pop']/$stats['total_cap'])*100) : 0;
$catColors    = ['Violent'=>'#ef4444','White-Collar'=>'#f97316','Drug-Related'=>'#a855f7','Property'=>'#3b82f6','Non-Violent'=>'#22c55e','Sexual'=>'#ec4899'];
$slvClass     = ['Minimum'=>'b-green','Medium'=>'b-yellow','Maximum'=>'b-red','Super Maximum'=>'b-purple'];
$statusClass  = ['Scheduled'=>'b-blue','Completed'=>'b-green','Cancelled'=>'b-red','No-Show'=>'b-orange'];
$riskClass    = ['Low'=>'r-low','Medium'=>'r-medium','High'=>'r-high','Maximum'=>'r-maximum'];
$crimeColor   = ['Violent'=>'color:var(--red)','Non-Violent'=>'color:var(--green)','Drug-Related'=>'color:var(--purple)','White-Collar'=>'color:var(--orange)','Property'=>'color:var(--blue)','Sexual'=>'color:#ec4899'];
?>
<div class="stat-grid g4">
  <div class="stat-card sc-blue"><div class="stat-label">Total Prisoners</div><div class="stat-value"><?=e($stats['total_prisoners'])?></div><div class="stat-meta">Currently incarcerated</div></div>
  <div class="stat-card sc-red"><div class="stat-label">High / Max Risk</div><div class="stat-value"><?=e($stats['high_risk'])?></div><div class="stat-meta"><?=e($stats['max_risk'])?> maximum risk</div></div>
  <div class="stat-card sc-green"><div class="stat-label">Active Officers</div><div class="stat-value"><?=e($stats['officers'])?></div><div class="stat-meta">Across all departments</div></div>
  <div class="stat-card sc-orange"><div class="stat-label">Active Wardens</div><div class="stat-value"><?=e($stats['wardens'])?></div><div class="stat-meta"><?=e($stats['sections'])?> sections covered</div></div>
</div>
<div class="stat-grid g4">
  <div class="stat-card sc-teal"><div class="stat-label">Sections</div><div class="stat-value"><?=e($stats['sections'])?></div><div class="stat-meta">Capacity: <?=e($stats['total_cap'])?> beds</div></div>
  <div class="stat-card sc-yellow"><div class="stat-label">Occupancy</div><div class="stat-value"><?=e($occupancyPct)?>%</div><div class="stat-meta"><?=e($stats['total_pop'])?>/<?=e($stats['total_cap'])?> beds</div></div>
  <div class="stat-card sc-purple"><div class="stat-label">Scheduled Visits</div><div class="stat-value"><?=e($stats['scheduled_visits'])?></div><div class="stat-meta"><?=e($stats['today_visits'])?> today</div></div>
  <div class="stat-card sc-red"><div class="stat-label">IPC Charges</div><div class="stat-value"><?=e($ipcCount)?></div><div class="stat-meta">Crime records logged</div></div>
</div>
<div class="g2" style="display:grid;gap:18px;margin-bottom:20px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Section Occupancy</span><a href="?page=sections" style="font-size:11px;color:var(--accent);font-family:'IBM Plex Mono',monospace">View All →</a></div>
    <?php foreach($sections as $s):
      $pct=($s['Capacity']>0)?round(($s['Current_population']/$s['Capacity'])*100):0;
      $col=$pct>=90?'#ef4444':($pct>=70?'#f97316':($pct>=50?'#eab308':'#22c55e'));
      $slv=$slvClass[$s['Security_level']]??'b-gray'; ?>
    <div style="padding:10px 18px;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(37,40,48,.4)">
      <span class="badge <?=e($slv)?>" style="width:76px;justify-content:center"><?=e($s['Security_level'])?></span>
      <span style="font-size:12px;font-weight:500;flex:1"><?=e($s['Section_name'])?></span>
      <div class="cap-wrap" style="width:140px"><div class="cap-bar"><div class="cap-fill" style="width:<?=e($pct)?>%;background:<?=e($col)?>"></div></div><div class="cap-lbl"><?=e($pct)?>%</div></div>
      <span style="font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted)"><?=e($s['Current_population'])?>/<?=e($s['Capacity'])?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Crime Category Distribution</span></div>
    <div class="donut-wrap">
      <?php $circ=2*M_PI*42;$total=array_sum(array_column($crimeDist,'cnt'));$offset=0; ?>
      <svg width="110" height="110" viewBox="0 0 110 110">
        <circle cx="55" cy="55" r="42" fill="none" stroke="#1a1d24" stroke-width="18"/>
        <?php foreach($crimeDist as $cd):
          $dash=($total>0?$cd['cnt']/$total:0)*$circ;
          $col=$catColors[$cd['Crime_category']]??'#6b7280'; ?>
        <circle cx="55" cy="55" r="42" fill="none" stroke="<?=e($col)?>" stroke-width="18" stroke-dasharray="<?=e(round($dash,2))?> <?=e(round($circ,2))?>" stroke-dashoffset="<?=e(-round($offset,2))?>" transform="rotate(-90 55 55)"/>
        <?php $offset+=$dash; endforeach; ?>
        <text x="55" y="52" text-anchor="middle" fill="#e2e8f0" font-family="Bebas Neue" font-size="16"><?=e($stats['total_prisoners'])?></text>
        <text x="55" y="63" text-anchor="middle" fill="#6b7280" font-family="IBM Plex Mono" font-size="6">TOTAL</text>
      </svg>
      <div class="donut-legend">
        <?php foreach($crimeDist as $cd):$col=$catColors[$cd['Crime_category']]??'#6b7280'; ?>
        <div class="leg-item"><div class="leg-dot" style="background:<?=e($col)?>"></div><div class="leg-label"><?=e($cd['Crime_category'])?></div><div class="leg-cnt"><?=e($cd['cnt'])?></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<div class="panel">
  <div class="panel-header"><span class="panel-title">Recent Visit Schedule</span><a href="?page=visitors" style="font-size:11px;color:var(--accent);font-family:'IBM Plex Mono',monospace">View All →</a></div>
  <table class="tbl"><thead><tr><th>Visitor</th><th>Prisoner</th><th>Date</th><th>Time</th><th>Relation</th><th>Status</th></tr></thead><tbody>
  <?php if(!$recentVisits):?><tr><td colspan="6"><div class="empty">No visits yet</div></td></tr>
  <?php else:foreach($recentVisits as $v):$sc=$statusClass[$v['Status']]??'b-gray';?>
  <tr><td><?=e($v['vname'])?></td><td><?=e($v['pname'])?></td><td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--muted)"><?=e($v['Date_visit'])?></td><td style="font-family:'IBM Plex Mono',monospace;font-size:11px"><?=e($v['Time_slot'])?></td><td><?=e($v['rel'])?></td><td><span class="badge <?=e($sc)?>"><?=e($v['Status'])?></span></td></tr>
  <?php endforeach;endif;?>
  </tbody></table>
</div>
<div class="g2" style="display:grid;gap:18px">
  <div class="panel">
    <div class="panel-header"><span class="panel-title">High / Max Risk Prisoners</span></div>
    <table class="tbl"><thead><tr><th>Name</th><th>Risk</th><th>Crime</th><th>Section</th></tr></thead><tbody>
    <?php if(!$highRisk):?><tr><td colspan="4"><div class="empty">None flagged</div></td></tr>
    <?php else:foreach($highRisk as $p):$rc=$riskClass[$p['Risk_level']]??'r-medium';$cc=$crimeColor[$p['Crime_category']]??'';?>
    <tr><td><div class="p-name"><?=e($p['First_name'].' '.$p['Last_name'])?></div><div class="pid">#<?=str_pad($p['Prisoner_id'],3,'0',STR_PAD_LEFT)?></div></td><td><span class="risk <?=e($rc)?>"><?=e($p['Risk_level'])?></span></td><td><span style="font-size:10px;font-family:'IBM Plex Mono',monospace;<?=e($cc)?>"><?=e($p['Crime_category'])?></span></td><td style="font-size:11.5px"><?=e($p['Section_name'])?></td></tr>
    <?php endforeach;endif;?>
    </tbody></table>
  </div>
  <div class="panel">
    <div class="panel-header"><span class="panel-title">Quick Actions</span></div>
    <div style="padding:16px;display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <a href="?page=add-prisoner"     class="btn btn-primary">➕ Add Prisoner</a>
      <a href="?page=add-visitor"      class="btn btn-ghost">👤 Register Visitor</a>
      <a href="?page=prisoner-status"  class="btn btn-ghost">🔄 Update Status</a>
      <a href="?page=prisoner-dateout" class="btn btn-ghost">📅 Update Date Out</a>
      <a href="?page=ipc-update"       class="btn btn-ghost">⚖ Add IPC Charge</a>
      <a href="?page=prisoner-section" class="btn btn-ghost">🔁 Transfer Section</a>
    </div>
  </div>
</div>
