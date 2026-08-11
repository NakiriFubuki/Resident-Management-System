<?php
require __DIR__ . '/config.php';
require_once __DIR__ . '/inc/email_send.php';

$message = '';
$messageType = '';
$step = (!empty($_SESSION['reset_email']) && !empty($_SESSION['reset_step']) && (int)$_SESSION['reset_step'] === 2) ? 2 : 1;

if (!defined('RESET_RATE_SECONDS')) {
    define('RESET_RATE_SECONDS', 60);
}

if (isset($_GET['cancel'])) {
    unset($_SESSION['reset_email'], $_SESSION['reset_step']);
    header('Location: forgot_password.php');
    exit;
}

if (isset($_POST['send_code'])) {
    $email = trim($_POST['email'] ?? '');
    $step = 1;
    $ok = true;

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'danger';
        $ok = false;
    }

    if ($ok) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if (!$user) {
            $message = 'No account found with this email.';
            $messageType = 'danger';
            $ok = false;
        }
    }

    if ($ok) {
        $esc = mysqli_real_escape_string($conn, $email);
        $r = mysqli_query($conn, "SELECT created_at FROM password_reset_codes WHERE email='$esc' ORDER BY id DESC LIMIT 1");
        if ($r && mysqli_num_rows($r)) {
            $row = mysqli_fetch_assoc($r);
            if (time() - strtotime($row['created_at']) < RESET_RATE_SECONDS) {
                $message = 'Please wait ' . RESET_RATE_SECONDS . ' seconds before requesting another code.';
                $messageType = 'danger';
                $ok = false;
            }
        }
    }

    if ($ok) {
        $code = (string)random_int(100000, 999999);
        $hash = password_hash($code, PASSWORD_DEFAULT);
        $expires = date('Y-m-d H:i:s', time() + 15 * 60);

        mysqli_query($conn, "DELETE FROM password_reset_codes WHERE email='" . mysqli_real_escape_string($conn, $email) . "'");

        $ins = mysqli_prepare($conn, "INSERT INTO password_reset_codes (email, code_hash, expires_at) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($ins, "sss", $email, $hash, $expires);
        mysqli_stmt_execute($ins);
        mysqli_stmt_close($ins);

        $sent = send_password_reset_email($email, $code);

        if (!$sent && defined('MAIL_DEV_SHOW_CODE') && MAIL_DEV_SHOW_CODE) {
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_step'] = 2;
            $step = 2;
            $message = 'Email could not be sent (dev mode). Your code is: ' . htmlspecialchars($code);
            $messageType = 'warning';
        } elseif (!$sent) {
            mysqli_query($conn, "DELETE FROM password_reset_codes WHERE email='" . mysqli_real_escape_string($conn, $email) . "'");
            $message = 'Could not send email. Configure SMTP in config.local.php (see config.local.sample.php), or enable MAIL_DEV_SHOW_CODE for local testing.';
            $messageType = 'danger';
        } else {
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_step'] = 2;
            $step = 2;
            $message = 'A verification code has been sent to your email. Enter it below with your new password.';
            $messageType = 'success';
        }
    }
}

if (isset($_POST['verify_reset'])) {
    $email = trim($_POST['email'] ?? '');
    $code = preg_replace('/\D/', '', trim($_POST['code'] ?? ''));
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $step = 2;

    if (empty($_SESSION['reset_email']) || $_SESSION['reset_email'] !== $email) {
        $message = 'Session expired or email mismatch. Please request a new code.';
        $messageType = 'danger';
        unset($_SESSION['reset_email'], $_SESSION['reset_step']);
        $step = 1;
    } elseif (strlen($code) !== 6) {
        $message = 'Please enter the 6-digit code from your email.';
        $messageType = 'danger';
    } elseif (strlen($newPassword) < 6) {
        $message = 'Password must be at least 6 characters.';
        $messageType = 'danger';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Passwords do not match.';
        $messageType = 'danger';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, code_hash, expires_at FROM password_reset_codes WHERE email = ? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if (!$row || strtotime($row['expires_at']) < time()) {
            $message = 'Invalid or expired code. Please request a new code.';
            $messageType = 'danger';
        } elseif (!password_verify($code, $row['code_hash'])) {
            $message = 'Invalid verification code.';
            $messageType = 'danger';
        } else {
            try {
                $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
                mysqli_stmt_bind_param($upd, "ss", $hashed, $email);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);

                mysqli_query($conn, "DELETE FROM password_reset_codes WHERE email='" . mysqli_real_escape_string($conn, $email) . "'");
                unset($_SESSION['reset_email'], $_SESSION['reset_step']);

                $message = 'Password updated successfully. You can now log in.';
                $messageType = 'success';
                $step = 1;
            } catch (Throwable $e) {
                $message = 'Unable to update password. Please try again.';
                $messageType = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/inc/top_nav.php'; ?>

<div class="auth-wrap">
<div class="auth-card">
<h3>Forgot Password</h3>

<?php if ($message !== ''): ?>
    <?php
    $alertClass = 'danger';
    if ($messageType === 'success') $alertClass = 'success';
    elseif ($messageType === 'warning') $alertClass = 'warning';
    ?>
    <div class="alert alert-<?php echo $alertClass; ?> py-2 small">
        <?php echo $messageType === 'warning' ? $message : htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php if ($step === 1): ?>
<p class="text-secondary small mb-3">Enter your registered email. We will send a 6-digit code. You must verify the code before you can set a new password.</p>
<form method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Registered email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
<button type="submit" name="send_code" class="btn btn-primary w-100">Send verification code</button>
</form>
<?php else: ?>
<p class="text-secondary small mb-3">Enter the code sent to <strong><?php echo htmlspecialchars($_SESSION['reset_email'] ?? ''); ?></strong>, then choose a new password.</p>
<form method="POST">
<input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['reset_email'] ?? ''); ?>">
<input type="text" name="code" class="form-control mb-2" placeholder="6-digit code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required autocomplete="one-time-code">
<input type="password" name="new_password" class="form-control mb-2" placeholder="New password" required minlength="6">
<input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm new password" required minlength="6">
<button type="submit" name="verify_reset" class="btn btn-primary w-100">Verify and reset password</button>
</form>
<p class="mt-2 mb-0 text-center"><a href="forgot_password.php?cancel=1">Start over</a></p>
<?php endif; ?>

<p class="mt-3 mb-0"><a href="login.php">Back to Login</a></p>
<p class="mt-2 mb-0 small text-secondary">Current time:<?php include __DIR__ . '/inc/datetime_display.php'; ?></p>
</div>
</div>
<?php include __DIR__ . '/inc/copyright_footer.php'; ?>
</body>
</html>
