<?php
/**
 * Master layout wrapper.
 * Usage:  $pageTitle = '...'; $pageContent = '...'; include LAYOUT;
 */
$user     = $auth->getCurrentUser();
$role     = $user['type']     ?? 'guest';
$username = $user['username'] ?? '';
$initials = $username ? strtoupper(substr($username,0,1)) : '?';
$page     = $_GET['page'] ?? 'dashboard';

// Name map for display
$roleLabel = ['admin'=>'Administrator','officer'=>'Officer','warden'=>'Warden'][$role] ?? 'Guest';

// Flash messages
$flashSuccess = getFlash('success');
$flashError   = getFlash('error');

// Nav items per role
$nav = [
    'overview' => [
        ['page'=>'dashboard','label'=>'Dashboard','icon'=>'M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM14 12a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z'],
    ],
    'prisoners' => [
        ['page'=>'prisoners',        'label'=>'Prisoner Records', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['page'=>'add-prisoner',     'label'=>'Add Prisoner',     'icon'=>'M12 4v16m8-8H4', 'roles'=>['officer']],
        ['page'=>'prisoner-status',  'label'=>'Update Status',    'icon'=>'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4', 'roles'=>['officer']],
        ['page'=>'prisoner-dateout', 'label'=>'Update Date Out',  'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'roles'=>['officer']],
        ['page'=>'prisoner-section', 'label'=>'Transfer Section', 'icon'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'roles'=>['warden']],
    ],
    'crimes' => [
        ['page'=>'crimes',     'label'=>'Crime Records', 'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['page'=>'ipc',        'label'=>'IPC Sections',  'icon'=>'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3'],
        ['page'=>'ipc-update', 'label'=>'Add IPC to Prisoner', 'icon'=>'M12 4v16m8-8H4', 'roles'=>['officer']],
    ],
    'sections' => [
        ['page'=>'sections', 'label'=>'Prison Sections', 'icon'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
    ],
    'visitors' => [
        ['page'=>'visitors',    'label'=>'Visitor Logs',     'icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['page'=>'add-visitor', 'label'=>'Register Visitor', 'icon'=>'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'roles'=>['officer']],
    ],
    'staff' => [
        ['page'=>'officers',    'label'=>'Officers',       'icon'=>'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z', 'roles'=>['admin']],
        ['page'=>'wardens',     'label'=>'Wardens',        'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'roles'=>['admin']],
        ['page'=>'add-officer', 'label'=>'Add Officer',    'icon'=>'M12 4v16m8-8H4', 'roles'=>['admin']],
        ['page'=>'add-warden',  'label'=>'Add Warden',     'icon'=>'M12 4v16m8-8H4', 'roles'=>['admin']],
        ['page'=>'deleted-wardens','label'=>'Deleted Wardens Archive','icon'=>'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16', 'roles'=>['admin']],
    ],
];

function navItem(string $p, string $label, string $iconPath, string $current, string $role, ?array $roles): string {
    if ($roles && !in_array($role, $roles, true)) return '';
    $active = $p === $current ? 'nav-active' : '';
    return sprintf(
        '<a href="?page=%s" class="nav-item %s"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="%s"/></svg>%s</a>',
        e($p), $active, e($iconPath), e($label)
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'PMS') ?> — Prison Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#0a0c10;--surface:#111318;--surface2:#1a1d24;--border:#252830;--accent:#e8b84b;--accent-dim:rgba(232,184,75,.08);--accent-border:rgba(232,184,75,.2);--text:#e2e8f0;--muted:#6b7280;--dim:#9ca3af;--red:#ef4444;--orange:#f97316;--yellow:#eab308;--green:#22c55e;--blue:#3b82f6;--purple:#a855f7;--teal:#14b8a6}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);font-family:'IBM Plex Sans',sans-serif;min-height:100vh;display:flex}
a{text-decoration:none;color:inherit}

/* SIDEBAR */
.sidebar{width:230px;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100;overflow-y:auto}
.sidebar-logo{padding:18px 16px;border-bottom:1px solid var(--border)}
.logo-badge{display:inline-block;background:var(--accent);color:#000;font-family:'Bebas Neue',sans-serif;font-size:12px;letter-spacing:3px;padding:2px 7px;border-radius:3px;margin-bottom:5px}
.logo-title{font-family:'Bebas Neue',sans-serif;font-size:19px;letter-spacing:2px;line-height:1.1}
.logo-sub{font-family:'IBM Plex Mono',monospace;font-size:8px;color:var(--muted);letter-spacing:2px;margin-top:2px}
.nav-section{padding:0 10px;margin-top:8px}
.nav-label{font-family:'IBM Plex Mono',monospace;font-size:8px;letter-spacing:3px;color:var(--muted);padding:8px 8px 4px;text-transform:uppercase}
.nav-item{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:6px;color:var(--dim);font-size:12.5px;transition:all .15s;border:1px solid transparent;margin-bottom:1px}
.nav-item:hover{background:var(--surface2);color:var(--text)}
.nav-active{background:var(--accent-dim);border-color:var(--accent-border);color:var(--accent)}
.nav-icon{width:14px;height:14px;flex-shrink:0;opacity:.65}
.nav-active .nav-icon{opacity:1}
.sidebar-footer{padding:12px;border-top:1px solid var(--border);margin-top:auto}
.user-card{display:flex;align-items:center;gap:9px;padding:9px;border-radius:8px;background:var(--surface2)}
.user-av{width:32px;height:32px;border-radius:7px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:15px;color:#000;flex-shrink:0}
.user-name{font-size:12px;font-weight:500}
.user-role{font-size:10px;color:var(--muted);font-family:'IBM Plex Mono',monospace}
.logout-btn{width:100%;padding:8px;border-radius:6px;border:1px solid rgba(239,68,68,.2);background:rgba(239,68,68,.05);color:var(--red);font-size:12px;font-family:'IBM Plex Sans',sans-serif;font-weight:500;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;margin-bottom:8px;transition:background .15s}
.logout-btn:hover{background:rgba(239,68,68,.1)}

/* MAIN */
.main{margin-left:230px;flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{padding:13px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:var(--surface);position:sticky;top:0;z-index:50}
.topbar-title{font-family:'Bebas Neue',sans-serif;font-size:21px;letter-spacing:2px}
.topbar-bc{font-family:'IBM Plex Mono',monospace;font-size:9px;color:var(--muted);letter-spacing:1px;margin-top:2px}
.topbar-right{display:flex;align-items:center;gap:10px}
.tb-badge{font-family:'IBM Plex Mono',monospace;font-size:10px;padding:4px 9px;border-radius:4px}
.tb-red{background:rgba(239,68,68,.1);color:var(--red);border:1px solid rgba(239,68,68,.2)}
.tb-date{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted)}
.content{padding:24px;flex:1}

/* FLASH MESSAGES */
.flash{padding:10px 16px;border-radius:8px;font-size:12.5px;margin-bottom:18px;display:flex;align-items:center;gap:8px;font-family:'IBM Plex Mono',monospace;letter-spacing:.3px}
.flash-success{background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);color:var(--green)}
.flash-error{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);color:var(--red)}

/* PANELS & CARDS */
.panel{background:var(--surface);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:20px}
.panel-header{padding:13px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.panel-title{font-family:'IBM Plex Mono',monospace;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--dim)}

/* STAT CARDS */
.stat-grid{display:grid;gap:14px;margin-bottom:20px}
.g4{grid-template-columns:repeat(4,1fr)} .g3{grid-template-columns:repeat(3,1fr)} .g2{grid-template-columns:1fr 1fr}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:18px;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.sc-blue::before{background:var(--blue)} .sc-red::before{background:var(--red)}
.sc-green::before{background:var(--green)} .sc-orange::before{background:var(--orange)}
.sc-yellow::before{background:var(--yellow)} .sc-purple::before{background:var(--purple)} .sc-teal::before{background:var(--teal)}
.stat-label{font-family:'IBM Plex Mono',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);text-transform:uppercase;margin-bottom:8px}
.stat-value{font-family:'Bebas Neue',sans-serif;font-size:42px;line-height:1;letter-spacing:1px}
.stat-meta{font-size:10px;color:var(--muted);margin-top:4px}

/* TABLES */
.tbl-wrap{background:var(--surface);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:20px}
.tbl{width:100%;border-collapse:collapse}
.tbl th{font-family:'IBM Plex Mono',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);text-transform:uppercase;padding:11px 15px;text-align:left;border-bottom:1px solid var(--border);background:rgba(255,255,255,.01);white-space:nowrap}
.tbl td{padding:11px 15px;font-size:12.5px;border-bottom:1px solid rgba(37,40,48,.5);vertical-align:middle}
.tbl tbody tr{transition:background .12s}
.tbl tbody tr:hover{background:rgba(255,255,255,.025)}
.tbl tbody tr:last-child td{border-bottom:none}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;font-size:10px;padding:2px 7px;border-radius:4px;font-family:'IBM Plex Mono',monospace;text-transform:uppercase;white-space:nowrap}
.b-green{background:rgba(34,197,94,.1);color:var(--green)} .b-red{background:rgba(239,68,68,.1);color:var(--red)}
.b-blue{background:rgba(59,130,246,.1);color:var(--blue)} .b-orange{background:rgba(249,115,22,.1);color:var(--orange)}
.b-yellow{background:rgba(234,179,8,.1);color:var(--yellow)} .b-purple{background:rgba(168,85,247,.1);color:var(--purple)}
.b-gray{background:rgba(107,114,128,.1);color:var(--muted)}

/* FORMS */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-full{grid-column:1/-1}
.form-field{display:flex;flex-direction:column;gap:5px}
.form-label{font-family:'IBM Plex Mono',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);text-transform:uppercase}
.form-input,.form-select,.form-textarea{background:var(--surface2);border:1px solid var(--border);border-radius:7px;padding:9px 13px;color:var(--text);font-size:13px;font-family:'IBM Plex Sans',sans-serif;outline:none;transition:border-color .15s;width:100%}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--accent)}
.form-input::placeholder,.form-textarea::placeholder{color:var(--muted)}
.form-textarea{resize:vertical;min-height:80px}

/* BUTTONS */
.btn{padding:9px 16px;border-radius:7px;font-size:12.5px;font-family:'IBM Plex Sans',sans-serif;font-weight:500;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;transition:all .15s;white-space:nowrap}
.btn-primary{background:var(--accent);color:#000}.btn-primary:hover{background:#f5ca70}
.btn-ghost{background:transparent;color:var(--dim);border:1px solid var(--border)}.btn-ghost:hover{border-color:var(--muted);color:var(--text)}
.btn-danger{background:transparent;color:var(--red);border:1px solid rgba(239,68,68,.3)}.btn-danger:hover{background:rgba(239,68,68,.08)}
.btn-sm{padding:6px 12px;font-size:11.5px}

/* ACTION BUTTONS */
.act{display:flex;gap:5px}
.act-btn{width:26px;height:26px;border-radius:5px;display:flex;align-items:center;justify-content:center;cursor:pointer;border:1px solid var(--border);background:transparent;color:var(--muted);transition:all .15s;flex-shrink:0}
.act-btn:hover{border-color:var(--accent);color:var(--accent);background:var(--accent-dim)}
.act-btn.dng:hover{border-color:var(--red);color:var(--red);background:rgba(239,68,68,.05)}

/* TOOLBAR */
.toolbar{display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.search-wrap{flex:1;min-width:200px;position:relative}
.search-input{width:100%;background:var(--surface);border:1px solid var(--border);border-radius:7px;padding:9px 12px 9px 35px;color:var(--text);font-size:12.5px;font-family:'IBM Plex Sans',sans-serif;outline:none;transition:border-color .15s}
.search-input:focus{border-color:var(--accent)}
.search-input::placeholder{color:var(--muted)}
.search-ico{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none}
.sel{background:var(--surface);border:1px solid var(--border);border-radius:7px;padding:9px 12px;color:var(--dim);font-size:12px;font-family:'IBM Plex Sans',sans-serif;outline:none;cursor:pointer;transition:border-color .15s}
.sel:focus{border-color:var(--accent)}

/* PAGE HEADER */
.page-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
.page-hdr-title{font-family:'Bebas Neue',sans-serif;font-size:26px;letter-spacing:2px}
.page-hdr-sub{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted);letter-spacing:1px;margin-top:2px}

/* CAPACITY BARS */
.cap-wrap{display:flex;align-items:center;gap:8px}
.cap-bar{flex:1;height:5px;background:var(--surface2);border-radius:3px;overflow:hidden}
.cap-fill{height:100%;border-radius:3px}
.cap-lbl{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted);width:32px;text-align:right}

/* IPC */
.pid{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted)}
.p-name{font-weight:500}
.p-sub{font-size:11px;color:var(--muted);margin-top:1px}
.tag{display:inline-block;padding:2px 7px;border-radius:4px;font-size:10px;font-family:'IBM Plex Mono',monospace}
.tag-blue{background:rgba(59,130,246,.1);color:var(--blue)}
.tag-teal{background:rgba(20,184,166,.1);color:var(--teal)}

/* EMPTY */
.empty{text-align:center;padding:40px;color:var(--muted);font-family:'IBM Plex Mono',monospace;font-size:12px}

/* RISK */
.risk{font-family:'IBM Plex Mono',monospace;font-size:10px;padding:2px 7px;border-radius:3px;letter-spacing:1px}
.r-low{background:rgba(34,197,94,.1);color:var(--green)}
.r-medium{background:rgba(234,179,8,.1);color:var(--yellow)}
.r-high{background:rgba(249,115,22,.1);color:var(--orange)}
.r-maximum{background:rgba(239,68,68,.12);color:var(--red);border:1px solid rgba(239,68,68,.2)}

/* DONUT */
.donut-wrap{padding:18px;display:flex;align-items:center;gap:20px}
.donut-legend{flex:1;display:flex;flex-direction:column;gap:9px}
.leg-item{display:flex;align-items:center;gap:9px}
.leg-dot{width:9px;height:9px;border-radius:2px;flex-shrink:0}
.leg-label{font-size:12px;color:var(--dim);flex:1}
.leg-cnt{font-family:'IBM Plex Mono',monospace;font-size:12px;font-weight:600}

::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-badge">GOV.IN</div>
    <div class="logo-title">Prison Management System</div>
    <div class="logo-sub">PRISONDB v2.0 · <?= strtoupper($roleLabel) ?></div>
  </div>

  <?php foreach ($nav as $section => $items): ?>
  <div class="nav-section">
    <div class="nav-label"><?= e(ucfirst($section)) ?></div>
    <?php foreach ($items as $item): ?>
      <?= navItem($item['page'], $item['label'], $item['icon'], $page, $role, $item['roles'] ?? null) ?>
    <?php endforeach; ?>
  </div>
  <?php endforeach; ?>

  <div class="sidebar-footer">
    <a href="?page=logout" class="logout-btn">
      <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Sign Out
    </a>
    <div class="user-card">
      <div class="user-av"><?= e($initials) ?></div>
      <div>
        <div class="user-name"><?= e($username) ?></div>
        <div class="user-role"><?= e(strtoupper($roleLabel)) ?> · prisondb</div>
      </div>
    </div>
  </div>
</aside>

<div class="main">
  <header class="topbar">
    <div>
      <div class="topbar-title"><?= e($pageTitle ?? 'Dashboard') ?></div>
      <div class="topbar-bc">PMS / <?= e($pageTitle ?? 'Overview') ?></div>
    </div>
    <div class="topbar-right">
      <span class="tb-badge tb-red">prisondb</span>
      <span class="tb-date"><?= date('D, d M Y') ?></span>
    </div>
  </header>

  <div class="content">
    <?php if ($flashSuccess): ?>
      <div class="flash flash-success">✓ <?= e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if ($flashError): ?>
      <div class="flash flash-error">✗ <?= e($flashError) ?></div>
    <?php endif; ?>

    <?= $pageContent ?? '' ?>
  </div>
</div>

</body>
</html>
