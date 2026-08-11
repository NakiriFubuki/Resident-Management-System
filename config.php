<?php
/** Project root (for stable include paths, cPanel deployment) */
define('SITE_ROOT', __DIR__);

if (file_exists(SITE_ROOT . '/inc/app_paths.php')) {
    require_once SITE_ROOT . '/inc/app_paths.php';
}

if (!function_exists('app_detect_site_path')) {
    function app_detect_site_path()
    {
        $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
        if ($script !== '') {
            return rtrim(dirname($script), '/');
        }
        return '';
    }
}

/** Load config.local.php if present (database, BASE_PATH, etc.) */
$skip_db_creation = false;
if (file_exists(SITE_ROOT . '/config.local.php')) {
    require SITE_ROOT . '/config.local.php';
}
if (!isset($skip_db_creation)) {
    $skip_db_creation = false;
}
if (!defined('BASE_PATH')) define('BASE_PATH', '');
/** QR scan link base path; auto-detected unless set in config.local.php */
if (!defined('SITE_PATH')) define('SITE_PATH', app_detect_site_path());

$host = isset($host) ? $host : "localhost";
$user = isset($user) ? $user : "root";
$pass = isset($pass) ? $pass : "";
$db   = isset($db)   ? $db   : "resident_management_system";
$port = isset($port) ? (int)$port : 3306;
$serverName = isset($_SERVER['SERVER_NAME']) ? strtolower($_SERVER['SERVER_NAME']) : '';
$isLocalServer = in_array($serverName, array('localhost', '127.0.0.1', '::1'));
if (!$isLocalServer && empty($skip_db_creation)) {
    // Shared hosting usually does not allow CREATE DATABASE.
    $skip_db_creation = true;
}

if (!function_exists('mysqli_connect')) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Server Configuration Error</title></head><body style="font-family:sans-serif;max-width:680px;margin:40px auto;padding:20px;">';
    echo '<h2>PHP mysqli extension is not enabled</h2>';
    echo '<p>This server cannot run database operations yet. Please enable <code>mysqli</code> in cPanel PHP settings.</p>';
    echo '<p>In cPanel: <strong>Select PHP Version</strong> -> enable <code>mysqli</code> and <code>nd_mysqli</code> (if available), then save.</p>';
    echo '</body></html>';
    exit;
}

// Connect to MySQL (try 127.0.0.1 if localhost fails). Catch exceptions (PHP 8+).
$conn = null;
$connectErr = '';
try {
    $conn = @mysqli_connect($host, $user, $pass, null, $port);
} catch (Throwable $e) {
    $connectErr = $e->getMessage();
}
if (!$conn && ($host === 'localhost' || $host === '127.0.0.1')) {
    $alt = ($host === 'localhost') ? '127.0.0.1' : 'localhost';
    try {
        $conn = @mysqli_connect($alt, $user, $pass, null, $port);
        if ($conn) $host = $alt;
    } catch (Throwable $e) {
        $connectErr = $e->getMessage();
    }
}
if (!$conn) {
    $err = $connectErr !== '' ? $connectErr : mysqli_connect_error();
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Database Connection Failed</title></head><body style="font-family:sans-serif;max-width:680px;margin:40px auto;padding:20px;">';
    echo '<h2>Cannot connect to MySQL</h2>';
    echo '<p><strong>Error:</strong> ' . htmlspecialchars($err) . '</p>';
    echo '<h3>Check these values in <code>config.local.php</code>:</h3>';
    echo '<ul style="line-height:1.8;">';
    echo '<li><code>$host</code> — XAMPP: <code>localhost</code></li>';
    echo '<li><code>$user</code> — XAMPP: <code>root</code> / hosting: your DB username</li>';
    echo '<li><code>$pass</code> — XAMPP: usually empty <code>""</code></li>';
    echo '<li><code>$db</code> — e.g. <code>resident_management_system</code></li>';
    echo '<li><code>$skip_db_creation = false</code> on XAMPP; <code>true</code> on shared hosting</li>';
    echo '</ul>';
    echo '</body></html>';
    exit;
}

// cPanel: do not create DB/tables, use existing database
if (!empty($skip_db_creation)) {
    if (!mysqli_select_db($conn, $db)) {
        die("Database not found: " . htmlspecialchars($db) . ". Create/select it in hosting panel and import database_tables_only.sql");
    }
} else {
    // Local/dev: auto-create database and tables
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    mysqli_select_db($conn, $db);

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        role ENUM('admin','security','resident','visitor'),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    @mysqli_query($conn, "ALTER TABLE users MODIFY role ENUM('admin','security','resident','visitor')");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS visitors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resident_id INT,
        visitor_name VARCHAR(100),
        unit_building VARCHAR(100),
        room_number VARCHAR(50),
        plate_number VARCHAR(30),
        qr_created_at DATE,
        phone VARCHAR(20),
        ic_passport VARCHAR(50),
        visit_date DATE,
        purpose TEXT,
        status ENUM('pending','checked_in','checked_out') DEFAULT 'pending',
        qr_code VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (resident_id) REFERENCES users(id)
    )");
    $visitors_cols = [];
    $r = @mysqli_query($conn, "SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='$db' AND TABLE_NAME='visitors'");
    if($r) while($row = mysqli_fetch_assoc($r)) $visitors_cols[$row['COLUMN_NAME']] = true;
    if(empty($visitors_cols['unit_building'])) mysqli_query($conn, "ALTER TABLE visitors ADD COLUMN unit_building VARCHAR(100) AFTER visitor_name");
    if(empty($visitors_cols['room_number']))     mysqli_query($conn, "ALTER TABLE visitors ADD COLUMN room_number VARCHAR(50) AFTER unit_building");
    if(empty($visitors_cols['plate_number']))    mysqli_query($conn, "ALTER TABLE visitors ADD COLUMN plate_number VARCHAR(30) AFTER room_number");
    if(empty($visitors_cols['qr_created_at']))  mysqli_query($conn, "ALTER TABLE visitors ADD COLUMN qr_created_at DATE AFTER room_number");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS visit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visitor_id INT,
        check_in_time DATETIME,
        check_out_time DATETIME,
        scanned_by INT,
        FOREIGN KEY (visitor_id) REFERENCES visitors(id),
        FOREIGN KEY (scanned_by) REFERENCES users(id)
    )");
}

// Password reset verification codes (email)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS password_reset_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Defaults for SMTP (override in config.local.php)
if (!defined('SMTP_ENABLED')) define('SMTP_ENABLED', false);
if (!defined('SMTP_HOST')) define('SMTP_HOST', '');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_SECURE')) define('SMTP_SECURE', 'tls');
if (!defined('SMTP_USER')) define('SMTP_USER', '');
if (!defined('SMTP_PASS')) define('SMTP_PASS', '');
if (!defined('MAIL_FROM_EMAIL')) define('MAIL_FROM_EMAIL', 'noreply@localhost');
if (!defined('MAIL_FROM_NAME')) define('MAIL_FROM_NAME', 'Resident Management System');
if (!defined('MAIL_DEV_SHOW_CODE')) define('MAIL_DEV_SHOW_CODE', false);

session_start();
?>
