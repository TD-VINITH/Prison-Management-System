<?php
$error    = $_GET['error'] ?? '';
$selRole  = $_GET['type']  ?? 'admin';
$pageTitle = 'Sign In';

$errorMsgs = [
    'emptyfields'      => 'Empty fields — please enter both username and password.',
    'wrongcredentials' => 'Wrong username or password. Please try again.',
    'dberror'          => 'Database error. Contact administrator.',
    'invalidtype'      => 'Invalid user type.',
];
$errorText = $errorMsgs[$error] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — Prison Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=IBM+Plex+Mono:wght@400;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#0a0c10;--surface:#111318;--surface2:#1a1d24;--border:#252830;--accent:#e8b84b;--text:#e2e8f0;--muted:#6b7280;--dim:#9ca3af;--red:#ef4444}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);font-family:'IBM Plex Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center}
.bg-grid{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:0}
.bg-grid svg{opacity:.04;width:100%;height:100%}
.blob{position:absolute;border-radius:50%}
.blob1{top:-100px;left:-100px;width:400px;height:400px;background:radial-gradient(circle,rgba(232,184,75,.06),transparent 70%)}
.blob2{bottom:-80px;right:-80px;width:500px;height:500px;background:radial-gradient(circle,rgba(59,130,246,.05),transparent 70%)}
.wrap{width:420px;max-width:96vw;position:relative;z-index:1;padding:0 12px}
.logo{text-align:center;margin-bottom:28px}
.logo-icon{width:44px;height:44px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px}
.logo-name{font-family:'Bebas Neue',sans-serif;font-size:22px;letter-spacing:3px}
.logo-sub{font-family:'IBM Plex Mono',monospace;font-size:9px;color:var(--muted);letter-spacing:2px;margin-top:3px}
.tabs{display:flex;gap:2px;background:var(--surface2);border-radius:8px;padding:4px;margin-bottom:18px;border:1px solid var(--border)}
.tab{flex:1;padding:8px;border-radius:6px;border:none;cursor:pointer;font-family:'IBM Plex Mono',monospace;font-size:11px;letter-spacing:1px;transition:all .2s}
.tab-active{background:var(--accent);color:#000;font-weight:700}
.tab-inactive{background:transparent;color:var(--muted)}
.card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:26px;box-shadow:0 24px 80px rgba(0,0,0,.5)}
.card-title{font-family:'Bebas Neue',sans-serif;font-size:24px;letter-spacing:2px;margin-bottom:4px}
.card-sub{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--muted);margin-bottom:22px;letter-spacing:.5px}
.error-box{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:9px 13px;margin-bottom:16px;font-size:12px;color:var(--red);font-family:'IBM Plex Mono',monospace}
.field{margin-bottom:14px}
.field-label{font-family:'IBM Plex Mono',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);text-transform:uppercase;margin-bottom:5px}
.field-wrap{position:relative}
.field-ico{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none}
.field-input{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:10px 36px;color:var(--text);font-size:13px;font-family:'IBM Plex Sans',sans-serif;outline:none;transition:border-color .15s}
.field-input:focus{border-color:var(--accent)}
.field-input::placeholder{color:var(--muted)}
.eye-btn{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;padding:2px}
.sign-btn{width:100%;padding:12px;border-radius:8px;border:none;background:var(--accent);color:#000;font-size:14px;font-family:'IBM Plex Sans',sans-serif;font-weight:600;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:8px;letter-spacing:.3px;margin-top:4px}
.sign-btn:hover{background:#f5ca70}
.hint{margin-top:18px;padding:12px;background:var(--surface2);border-radius:8px;border:1px solid var(--border)}
.hint-label{font-family:'IBM Plex Mono',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);margin-bottom:6px}
.hint-text{font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--dim);line-height:1.8}
.hint-text b{color:var(--accent)}
.footer-note{text-align:center;margin-top:14px;font-family:'IBM Plex Mono',monospace;font-size:8px;color:var(--muted);letter-spacing:1px;opacity:.5}
</style>
</head>
<body>
<div class="bg-grid">
  <svg viewBox="0 0 1440 900" xmlns="http://www.w3.org/2000/svg">
    <defs><pattern id="g" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="#e8b84b" stroke-width=".5"/></pattern></defs>
    <rect width="100%" height="100%" fill="url(#g)"/>
  </svg>
  <div class="blob blob1"></div>
  <div class="blob blob2"></div>
</div>

<div class="wrap">
  <div class="logo">
    <div class="logo-icon">
      <svg width="24" height="24" fill="none" stroke="#000" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
    </div>
    <div class="logo-name">Prison Management System</div>
    <div class="logo-sub">GOV.IN · PRISONDB v2.0 · SECURE ACCESS</div>
  </div>

  <!-- Role Tabs -->
  <div class="tabs" id="tabs">
    <button class="tab <?= $selRole==='admin'  ?'tab-active':'tab-inactive' ?>" onclick="setRole('admin')">ADMIN</button>
    <button class="tab <?= $selRole==='officer'?'tab-active':'tab-inactive' ?>" onclick="setRole('officer')">OFFICER</button>
    <button class="tab <?= $selRole==='warden' ?'tab-active':'tab-inactive' ?>" onclick="setRole('warden')">WARDEN</button>
  </div>

  <div class="card">
    <div class="card-title" id="cardTitle">
      <?= $selRole==='admin'?'Admin Sign In':($selRole==='officer'?'Officer Sign In':'Warden Sign In') ?>
    </div>
    <div class="card-sub" id="cardSub">
      <?= $selRole==='admin'?'Full system access — Administrator credentials required':($selRole==='officer'?'Law enforcement officer credentials required':'Section warden credentials required') ?>
    </div>

    <?php if ($errorText): ?>
      <div class="error-box"><?= htmlspecialchars($errorText) ?></div>
    <?php endif; ?>

    <form method="POST" action="?page=login" id="loginForm">
      <input type="hidden" name="_action" value="login">
      <input type="hidden" name="user_type" id="userTypeField" value="<?= htmlspecialchars($selRole) ?>">

      <div class="field">
        <div class="field-label">Username</div>
        <div class="field-wrap">
          <svg class="field-ico" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <input class="field-input" type="text" name="username" placeholder="Enter username" required autofocus>
        </div>
      </div>

      <div class="field">
        <div class="field-label">Password</div>
        <div class="field-wrap">
          <svg class="field-ico" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          <input class="field-input" type="password" id="pwdField" name="password" placeholder="Enter password" required>
          <button type="button" class="eye-btn" onclick="togglePwd()">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          </button>
        </div>
      </div>

      <button type="submit" class="sign-btn">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
        Sign In
      </button>
    </form>

    <div class="hint">
      <div class="hint-label">DEMO CREDENTIALS</div>
      <div class="hint-text" id="hintText">
        Username: <b>admin</b> &nbsp; Password: <b>password</b>
      </div>
    </div>
  </div>

  <div class="footer-note">AUTHORISED ACCESS ONLY · ALL ACTIVITY IS MONITORED AND LOGGED</div>
</div>

<script>
const hints = {
  admin:   'Username: <b>admin</b>&nbsp; Password: <b>password</b>',
  officer: 'Username: <b>officer1</b>–<b>officer5</b>&nbsp; Password: same as username',
  warden:  'Username: <b>warden1</b>–<b>warden5</b>&nbsp; Password: same as username',
};
const titles = {
  admin:   ['Admin Sign In',   'Full system access — Administrator credentials required'],
  officer: ['Officer Sign In', 'Law enforcement officer credentials required'],
  warden:  ['Warden Sign In',  'Section warden credentials required'],
};
function setRole(r) {
  document.getElementById('userTypeField').value = r;
  document.getElementById('cardTitle').textContent = titles[r][0];
  document.getElementById('cardSub').textContent   = titles[r][1];
  document.getElementById('hintText').innerHTML    = hints[r];
  document.querySelectorAll('.tab').forEach(t => {
    t.className = 'tab ' + (t.getAttribute('onclick').includes("'"+r+"'") ? 'tab-active' : 'tab-inactive');
  });
}
function togglePwd() {
  const f = document.getElementById('pwdField');
  f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
