<?php
/**
 * Application Bootstrap
 */
if (session_status() === PHP_SESSION_NONE) session_start();

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/config/constants.php';
require_once SRC_PATH . '/includes/auth/Auth.php';

// Global PDO instance
$pdo  = getDBConnection();
$auth = new Auth($pdo);

// Session expiry check
if ($auth->isLoggedIn() && $auth->isSessionExpired()) {
    $auth->logout();
    redirect('signin-admin');
} elseif ($auth->isLoggedIn()) {
    $auth->refreshSession();
}

// ── Helpers ──────────────────────────────────────────────────

function redirect(string $page, array $params = []): void {
    $url = '?page=' . $page;
    if ($params) $url .= '&' . http_build_query($params);
    header("Location: $url");
    exit();
}

function e(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function old(string $key, mixed $default = ''): mixed {
    return $_SESSION['old'][$key] ?? $default;
}

function flash(string $key, string $msg): void {
    $_SESSION['flash'][$key] = $msg;
}

function getFlash(string $key): ?string {
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function requireRole(Auth $auth, string $role, string $loginPage = 'signin-admin'): void {
    if (!$auth->isLoggedIn() || !$auth->hasRole($role)) {
        redirect($loginPage);
    }
}

function db(): PDO {
    global $pdo;
    return $pdo;
}
