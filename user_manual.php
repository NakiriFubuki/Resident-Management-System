<?php
/**
 * User Manual — step-by-step guide (English).
 * Loads config for SITE_PATH / CSS paths; if DB fails, still show the guide.
 */
define('SITE_ROOT', __DIR__);
if (file_exists(SITE_ROOT . '/inc/app_paths.php')) {
    require_once SITE_ROOT . '/inc/app_paths.php';
}
if (file_exists(SITE_ROOT . '/config.local.php')) {
    require SITE_ROOT . '/config.local.php';
}
if (!defined('SITE_PATH')) {
    define('SITE_PATH', function_exists('app_detect_site_path') ? app_detect_site_path() : '');
}
if (!defined('BASE_PATH')) {
    define('BASE_PATH', '');
}

$base = rtrim(SITE_PATH, '/');
$cssHref = ($base !== '' ? $base : '') . '/css/style.css';
$loginHref = ($base !== '' ? $base : '') . '/login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>User Manual — Resident Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo htmlspecialchars($cssHref); ?>" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/inc/top_nav.php'; ?>

<div class="container dash-page manual-page">
    <div class="dash-card mb-4">
        <h1 class="h3 mb-2">User Manual</h1>
        <p class="text-secondary mb-0">A step-by-step guide to using the Resident Management System. Follow the sections below based on your role.</p>
        <p class="mt-3 mb-0"><a href="<?php echo htmlspecialchars($loginHref); ?>" class="btn btn-outline-primary btn-sm">Back to Login</a></p>
    </div>

    <div class="dash-card mb-4">
        <h2 class="h5">Table of Contents</h2>
        <ol class="mb-0">
            <li><a href="#overview">System Overview</a></li>
            <li><a href="#getting-started">Getting Started</a></li>
            <li><a href="#register">How to Register</a></li>
            <li><a href="#login">How to Log In</a></li>
            <li><a href="#forgot-password">Forgot Password</a></li>
            <li><a href="#admin">Admin / Security Guide</a></li>
            <li><a href="#resident">Resident Guide</a></li>
            <li><a href="#visitor">Visitor Guide</a></li>
            <li><a href="#workflow">Typical Visit Workflow</a></li>
            <li><a href="#tips">Tips &amp; Troubleshooting</a></li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="overview">
        <h2 class="h5">1. System Overview</h2>
        <p>This project helps residential communities manage visitor access with QR codes.</p>
        <ul>
            <li><strong>Admin / Security</strong> — register visitors, generate QR codes, view visitor lists and check-in/out history.</li>
            <li><strong>Resident</strong> — generate a visitor QR code for guests.</li>
            <li><strong>Visitor</strong> — enter without a full account (or register), then scan a QR code to check in and check out.</li>
        </ul>
    </div>

    <div class="dash-card mb-4" id="getting-started">
        <h2 class="h5">2. Getting Started</h2>
        <ol>
            <li>Make sure XAMPP (Apache + MySQL) is running.</li>
            <li>Open the project in your browser, for example:<br>
                <code>http://localhost/Resident%20management%20system/login.php</code>
            </li>
            <li>Use the <strong>User Manual</strong> link at the top of any page to return here anytime.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="register">
        <h2 class="h5">3. How to Register</h2>
        <ol>
            <li>On the Login page, click <strong>Register</strong>.</li>
            <li>Enter your <strong>Name</strong>, <strong>Email</strong>, and <strong>Password</strong>.</li>
            <li>Choose a role:
                <ul>
                    <li><strong>Resident</strong> — for residents who invite visitors.</li>
                    <li><strong>Visitor</strong> — for guests who will scan QR codes.</li>
                    <li><strong>Admin / Security</strong> — for staff who manage visitors and history.</li>
                </ul>
            </li>
            <li>Click <strong>Register</strong>.</li>
            <li>When registration succeeds, go to the Login page and sign in with your new email and password.</li>
        </ol>
        <p class="small text-secondary mb-0">Note: Each email can only be registered once.</p>
    </div>

    <div class="dash-card mb-4" id="login">
        <h2 class="h5">4. How to Log In</h2>
        <ol>
            <li>Open the Login page.</li>
            <li>Enter your registered <strong>Email</strong> and <strong>Password</strong>.</li>
            <li>Click <strong>Login</strong>.</li>
            <li>You will be redirected to the dashboard for your role (Admin, Resident, or Visitor).</li>
        </ol>
        <p class="mt-3 mb-2"><strong>Enter as Visitor (no account required)</strong></p>
        <ol>
            <li>On the Login page, click <strong>Enter as Visitor</strong>.</li>
            <li>You will open the Visitor home page, where you can scan a visitor QR code.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="forgot-password">
        <h2 class="h5">5. Forgot Password</h2>
        <ol>
            <li>On the Login page, click <strong>Forgot password?</strong></li>
            <li>Enter your registered email and click <strong>Send verification code</strong>.</li>
            <li>Enter the 6-digit code from your email.</li>
            <li>Type a new password, confirm it, then click <strong>Verify and reset password</strong>.</li>
            <li>Return to Login and sign in with the new password.</li>
        </ol>
        <p class="small text-secondary mb-0">Email delivery requires SMTP settings in <code>config.local.php</code>. On local testing, a development option may show the code on screen if configured.</p>
    </div>

    <div class="dash-card mb-4" id="admin">
        <h2 class="h5">6. Admin / Security Guide</h2>
        <p>After logging in as Admin or Security, you see the Admin Dashboard.</p>

        <h3 class="h6 mt-3">6.1 Register a visitor and generate a QR code</h3>
        <ol>
            <li>Fill in <strong>Visitor Name</strong>, <strong>Unit / Building</strong>, <strong>Room Number</strong>, and optional <strong>Plate Number</strong>.</li>
            <li>Set the <strong>QR Code Date</strong> (defaults to today).</li>
            <li>Click <strong>Generate QR Code</strong>.</li>
            <li>Open or download the QR code and share it with the visitor (print, photo, or message).</li>
        </ol>

        <h3 class="h6 mt-3">6.2 View the visitor list</h3>
        <ol>
            <li>Scroll to <strong>Visitor List</strong> on the dashboard.</li>
            <li>Check each visitor’s status: <em>Pending</em>, <em>Checked In</em>, or <em>Checked Out</em>.</li>
            <li>Click <strong>View / Download QR</strong> to open that visitor’s QR code again.</li>
        </ol>

        <h3 class="h6 mt-3">6.3 View scan history</h3>
        <ol>
            <li>Scroll to <strong>Scan History (Check-in / Check-out)</strong>.</li>
            <li>Review check-in time, check-out time, and who was recorded as the scanner.</li>
        </ol>

        <h3 class="h6 mt-3">6.4 Log out</h3>
        <ol>
            <li>Click <strong>Logout</strong> in the top area of the dashboard when you finish.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="resident">
        <h2 class="h5">7. Resident Guide</h2>
        <ol>
            <li>Log in with a <strong>Resident</strong> account.</li>
            <li>On the Resident Dashboard, click <strong>Generate QR Code</strong>.</li>
            <li>The system creates a visitor QR code for your guest.</li>
            <li>Open the QR page, then show or send the QR code to your visitor.</li>
            <li>Ask the visitor to scan the QR code at the gate (or via the Visitor page) to check in and later check out.</li>
            <li>Click <strong>Logout</strong> when done.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="visitor">
        <h2 class="h5">8. Visitor Guide</h2>
        <ol>
            <li>On the Login page, click <strong>Enter as Visitor</strong> (or log in with a Visitor account).</li>
            <li>On the Visitor page, click <strong>Open Camera &amp; Scan QR Code</strong>.</li>
            <li>Allow camera permission when the browser asks.</li>
            <li>Point the camera at the visitor QR code provided by Admin or Resident.</li>
            <li>When the code is recognized, you are redirected to the pass / check-in page.</li>
            <li>
                Scanning behavior:
                <ul>
                    <li><strong>First valid scan</strong> — check-in (status becomes Checked In).</li>
                    <li><strong>Second valid scan</strong> — check-out (status becomes Checked Out).</li>
                </ul>
            </li>
            <li>Show the pass screen to security if requested.</li>
            <li>Click <strong>Logout</strong> when you leave.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="workflow">
        <h2 class="h5">9. Typical Visit Workflow</h2>
        <ol>
            <li><strong>Admin or Resident</strong> generates a visitor QR code.</li>
            <li>The QR code is shared with the guest.</li>
            <li><strong>Visitor</strong> opens the system and scans the QR code → check-in.</li>
            <li>When leaving, the visitor scans again → check-out.</li>
            <li><strong>Admin / Security</strong> reviews the visitor list and scan history on the dashboard.</li>
        </ol>
    </div>

    <div class="dash-card mb-4" id="tips">
        <h2 class="h5">10. Tips &amp; Troubleshooting</h2>
        <ul>
            <li><strong>Database error on login</strong> — Start MySQL in XAMPP. For local use, <code>config.local.php</code> should use user <code>root</code> and an empty password (unless you set one).</li>
            <li><strong>Camera will not open</strong> — Allow camera permission. Some browsers require HTTPS for camera access (localhost is usually allowed).</li>
            <li><strong>Invalid QR code</strong> — Only scan QR codes generated by this system.</li>
            <li><strong>Wrong dashboard after login</strong> — Your account role controls which page you see. Register again with the correct role if needed, or ask an admin to create the right account.</li>
            <li><strong>User Manual</strong> — Always available via the link at the top of every page.</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/inc/copyright_footer.php'; ?>
</body>
</html>
