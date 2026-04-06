<?php
require_once dirname(__DIR__, 3) . '/config/config.php';
require_once dirname(__DIR__, 3) . '/config/constants.php';
require_once __DIR__ . '/Auth.php';

$pdo  = getDBConnection();
$auth = new Auth($pdo);
$auth->logout();

header('Location: ?page=login');
exit();
