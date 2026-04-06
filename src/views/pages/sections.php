<?php
$pageTitle = 'Prison Sections';
$pdo = db();
$sections = $pdo->query("
  SELECT s.*, CONCAT(w.First_name,' ',w.Last_name) warden_name, w.Email warden_email,
         wp.Warden_phone,
         ROUND((s.Current_population/s.Capacity)*100,1) occupancy_pct,
         (s.Capacity - s.Current_population) available_beds
  FROM Section s
  JOIN Warden w ON s.Warden_id = w.Warden_id
  JOIN Warden_phone wp ON w.Warden_id = wp.Warden_id
  WHERE wp.Phone_type = 'Primary'
  ORDER BY s.Section_id
")->fetchAll();
?>
<div class="page-hdr">
  <div><div class="page-hdr-title">Prison Sections</div><div class="page-hdr-sub">Blocks and wards · prisondb.Section</div></div>
</div>

<div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>ID</th><th>Section Name</th><th>Security Level</th><th>Capacity</th><th>Population</th><th>Occupancy</th><th>Available</th><th>Warden</th><th>Contact</th></tr></thead>
    <tbody>
    <?php foreach ($sections as $s):
      $pct = $s['occupancy_pct'];
      $col = $pct >= 90 ? '#ef4444' : ($pct >= 70 ? '#f97316' : ($pct >= 50 ? '#eab308' : '#22c55e'));
      $slv = ['Minimum'=>'b-green','Medium'=>'b-yellow','Maximum'=>'b-red','Super Maximum'=>'b-purple'][$s['Security_level']] ?? 'b-gray';
    ?>
      <tr>
        <td><span style="font-family:'IBM Plex Mono',monospace;color:var(--accent)">SEC<?= e($s['Section_id']) ?></span></td>
        <td><div class="p-name"><?= e($s['Section_name']) ?></div></td>
        <td><span class="badge <?= e($slv) ?>"><?= e($s['Security_level']) ?></span></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:12px"><?= e($s['Capacity']) ?></td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:12px"><?= e($s['Current_population']) ?></td>
        <td style="min-width:150px">
          <div class="cap-wrap">
            <div class="cap-bar"><div class="cap-fill" style="width:<?= e($pct) ?>%;background:<?= e($col) ?>"></div></div>
            <div class="cap-lbl"><?= e($pct) ?>%</div>
          </div>
        </td>
        <td style="font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--green)"><?= e($s['available_beds']) ?></td>
        <td>
          <div class="p-name"><?= e($s['warden_name']) ?></div>
          <div class="p-sub"><?= e($s['warden_email']) ?></div>
        </td>
        <td><span class="tag tag-teal"><?= e($s['Warden_phone']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
