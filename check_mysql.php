<?php
/**
 * MySQL connection check (open check_mysql.php in browser)
 */
header('Content-Type: text/html; charset=utf-8');
$host = "127.0.0.1";
$user = "root";
$pass = "";
$port = 3306;

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>MySQL Connection Check</title>';
echo '<link href="css/style.css" rel="stylesheet"></head>';
echo '<body style="font-family:sans-serif;max-width:600px;margin:40px auto;padding:20px;">';
echo '<h2>MySQL Connection Check</h2>';

$conn = @mysqli_connect($host, $user, $pass, null, $port);
if ($conn) {
    echo '<p style="color:green;">&check; Connected. MySQL is running. You can use the system.</p>';
    echo '<p>Version: ' . htmlspecialchars(mysqli_get_server_info($conn)) . '</p>';
    mysqli_close($conn);
    echo '<p><a href="login.php">Go to Login</a></p>';
} else {
    echo '<p style="color:red;">&times; Connection failed: ' . htmlspecialchars(mysqli_connect_error()) . '</p>';
    echo '<h3>Start MySQL first:</h3>';
    echo '<ol style="line-height:1.8;">';
    echo '<li>Open <strong>XAMPP Control Panel</strong></li>';
    echo '<li>Click <strong>Start</strong> next to MySQL until it turns green</li>';
    echo '<li>Refresh this page</li>';
    echo '</ol>';
}
include __DIR__ . '/inc/copyright_footer.php';
echo '</body></html>';
