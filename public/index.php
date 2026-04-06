<?php
/**
 * Prison Management System — Main Entry Point
 * All URLs route through ?page=xxx
 */
require_once dirname(__DIR__) . '/src/includes/init.php';

$page = trim($_GET['page'] ?? 'login');

// ── Handle POST actions (redirect-after-post) ──────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';
    switch ($action) {
        case 'login':
            require SRC_PATH . '/includes/auth/login_handler.php'; exit();
        case 'prisoner':
            require SRC_PATH . '/includes/database/prisoner.php';  exit();
        case 'staff':
            require SRC_PATH . '/includes/database/staff.php';     exit();
        case 'visitor':
            require SRC_PATH . '/includes/database/visitor.php';   exit();
        default:
            redirect('dashboard');
    }
}

// ── GET: protected pages need login ───────────────────────
$publicPages = ['login'];
if (!in_array($page, $publicPages, true) && !$auth->isLoggedIn()) {
    redirect('login');
}

// ── Logout ─────────────────────────────────────────────────
if ($page === 'logout') {
    $auth->logout();
    redirect('login');
}

// ── Role guards per page ───────────────────────────────────
$officerOnly  = ['add-prisoner','prisoner-status','prisoner-dateout','ipc-update','add-visitor'];
$wardenOnly   = ['prisoner-section'];
$adminOnly    = ['officers','wardens','add-officer','add-warden','deleted-wardens'];

if (in_array($page, $officerOnly, true)  && !$auth->hasRole(ROLE_OFFICER) && !$auth->hasRole(ROLE_ADMIN)) redirect('dashboard');
if (in_array($page, $wardenOnly, true)   && !$auth->hasRole(ROLE_WARDEN)  && !$auth->hasRole(ROLE_ADMIN)) redirect('dashboard');
if (in_array($page, $adminOnly, true)    && !$auth->hasRole(ROLE_ADMIN)) redirect('dashboard');

// ── Render page content ────────────────────────────────────
ob_start();
switch ($page) {
    case 'login':            require SRC_PATH . '/views/pages/login.php';            break;
    case 'dashboard':        require SRC_PATH . '/views/pages/dashboard.php';        break;
    case 'prisoners':        require SRC_PATH . '/views/pages/prisoners.php';        break;
    case 'add-prisoner':     require SRC_PATH . '/views/pages/add_prisoner.php';     break;
    case 'prisoner-status':  require SRC_PATH . '/views/pages/prisoner_status.php';  break;
    case 'prisoner-dateout': require SRC_PATH . '/views/pages/prisoner_dateout.php'; break;
    case 'prisoner-section': require SRC_PATH . '/views/pages/prisoner_section.php'; break;
    case 'crimes':           require SRC_PATH . '/views/pages/crimes.php';           break;
    case 'ipc':              require SRC_PATH . '/views/pages/ipc.php';              break;
    case 'ipc-update':       require SRC_PATH . '/views/pages/ipc_update.php';       break;
    case 'sections':         require SRC_PATH . '/views/pages/sections.php';         break;
    case 'visitors':         require SRC_PATH . '/views/pages/visitors.php';         break;
    case 'add-visitor':      require SRC_PATH . '/views/pages/add_visitor.php';      break;
    case 'officers':         require SRC_PATH . '/views/pages/officers.php';         break;
    case 'add-officer':      require SRC_PATH . '/views/pages/add_officer.php';      break;
    case 'wardens':          require SRC_PATH . '/views/pages/wardens.php';          break;
    case 'add-warden':       require SRC_PATH . '/views/pages/add_warden.php';       break;
    case 'deleted-wardens':  require SRC_PATH . '/views/pages/deleted_wardens.php';  break;
    default:
        http_response_code(404);
        require SRC_PATH . '/views/pages/404.php';
}
$pageContent = ob_get_clean();

// Login page uses its own full layout
if ($page === 'login') {
    echo $pageContent;
} else {
    require SRC_PATH . '/views/layouts/layout.php';
}
