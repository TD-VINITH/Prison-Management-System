<?php
/**
 * Prison Management System — Configuration
 * ─────────────────────────────────────────
 * SETUP STEPS (phpMyAdmin):
 *   1. Open phpMyAdmin → Import tab → select prisondb.sql → Go
 *   2. Edit DB_USER and DB_PASS below to match your MySQL credentials
 *   3. Edit APP_URL to match where you placed this project
 *   4. Done — open http://localhost/pms/public/ in your browser
 */

define('DB_HOST',    'localhost');
define('DB_NAME',    'prisondb');
define('DB_USER',    'root');      // ← your phpMyAdmin username
define('DB_PASS',    '');          // ← your phpMyAdmin password (blank for XAMPP default)
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',    'Prison Management System');
define('APP_VERSION', '2.0');
define('APP_URL',     'http://localhost/pms/public/');  // ← adjust if needed

// Set to false before going live
if (!defined('DEBUG_MODE')) define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

date_default_timezone_set('Asia/Kolkata');

/**
 * Returns a singleton PDO connection to prisondb.
 * Make sure prisondb.sql has been imported via phpMyAdmin first.
 */
function getDBConnection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST
                . ";dbname=" . DB_NAME
                . ";charset=" . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        return $pdo;

    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die(
                "<div style='font-family:monospace;background:#1a0000;color:#ff6b6b;"
                . "padding:24px;border-radius:8px;margin:40px auto;max-width:600px'>"
                . "<b>Database Connection Failed</b><br><br>"
                . htmlspecialchars($e->getMessage())
                . "<hr style='border-color:#ff6b6b44;margin:16px 0'>"
                . "<b>Fix:</b><br>"
                . "1. Open <b>phpMyAdmin</b><br>"
                . "2. Click <b>Import</b> tab<br>"
                . "3. Choose <b>prisondb.sql</b> from this project folder<br>"
                . "4. Click <b>Go</b><br>"
                . "5. Then edit <b>config/config.php</b> — set DB_USER and DB_PASS"
                . "</div>"
            );
        }
        die("Database error. Please contact administrator.");
    }
}
