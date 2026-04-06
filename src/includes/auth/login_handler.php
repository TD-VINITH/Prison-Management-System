<?php
require_once dirname(__DIR__, 3) . '/config/config.php';
require_once dirname(__DIR__, 3) . '/config/constants.php';
require_once __DIR__ . '/Auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ?page=login'); exit();
}

$pdo  = getDBConnection();
$auth = new Auth($pdo);

$type     = trim($_POST['user_type'] ?? '');
$username = trim($_POST['username']  ?? '');
$password = $_POST['password']       ?? '';

$result = $auth->login($type, $username, $password);

if ($result['success']) {
    header('Location: ' . $result['redirect']);
} else {
    header('Location: ?page=login&error=' . $result['error'] . '&type=' . urlencode($type));
}
exit();
