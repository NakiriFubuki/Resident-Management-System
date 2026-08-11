<?php
/**
 * cPanel / production config sample
 * 1. Copy this file to config.local.php (do not commit config.local.php)
 * 2. Create MySQL database and user in cPanel, grant all on that database
 * 3. Import database.sql via phpMyAdmin
 * 4. Set $skip_db_creation = true and fill in DB details below
 * 5. If site is in a subdirectory (e.g. yourdomain.com/resident/), set BASE_PATH = '/resident'
 */

$host = "localhost";       // usually localhost on cPanel
$user = "your_mysql_user";
$pass = "your_mysql_password";
$db   = "your_cpanel_database_name";  // e.g. engchoonhao_resident

$skip_db_creation = true;  // required on cPanel

// If site is in subdirectory, path is usually auto-detected.
// Only set manually if QR links are wrong:
// define('SITE_PATH', '/Resident management system/Resident management system');

// --- Email (password reset verification code) ---
// Use real SMTP on production. Run: composer install (includes PHPMailer).
// define('SMTP_ENABLED', true);
// define('SMTP_HOST', 'smtp.gmail.com');
// define('SMTP_PORT', 587);
// define('SMTP_SECURE', 'tls'); // tls or ssl (465 often uses ssl)
// define('SMTP_USER', 'your@gmail.com');
// define('SMTP_PASS', 'your_app_password');
// define('MAIL_FROM_EMAIL', 'your@gmail.com');
// define('MAIL_FROM_NAME', 'Resident Management System');
// Local testing without mail server: show code on screen if send fails
// define('MAIL_DEV_SHOW_CODE', true);