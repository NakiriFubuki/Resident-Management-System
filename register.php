<?php
require __DIR__ . '/config.php';

if(isset($_POST['register'])){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plainPassword = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $allowedRoles = ['resident', 'visitor', 'admin'];

    if ($name === '' || $email === '' || $plainPassword === '' || !in_array($role, $allowedRoles, true)) {
        echo "<script>alert('Please fill all fields correctly.');</script>";
    } else {
        try {
            // Check duplicate email first, so user gets a friendly message.
            $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);
            $existing = mysqli_stmt_get_result($checkStmt);
            $alreadyExists = $existing && mysqli_num_rows($existing) > 0;
            mysqli_stmt_close($checkStmt);

            if ($alreadyExists) {
                echo "<script>alert('This email is already registered. Please use another email or log in.');window.location='register.php';</script>";
            } else {
                $password = password_hash($plainPassword, PASSWORD_DEFAULT);
                $insertStmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($insertStmt, "ssss", $name, $email, $password, $role);
                mysqli_stmt_execute($insertStmt);
                mysqli_stmt_close($insertStmt);

                echo "<script>alert('Registered successfully.');window.location='login.php';</script>";
            }
        } catch (Throwable $e) {
            // Avoid white-screen/fatal on production, show clear message instead.
            echo "<script>alert('Registration failed. Please try again.');window.location='register.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/inc/top_nav.php'; ?>

<div class="auth-wrap">
<div class="auth-card">
<h3>Register</h3>

<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<select name="role" class="form-select mb-3">
<option value="resident">Resident</option>
<option value="visitor">Visitor</option>
<option value="admin">Admin / Security</option>
</select>

<button type="submit" name="register" class="btn btn-primary w-100">Register</button>
</form>

<p class="mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
<p class="mt-2 mb-0 small text-secondary">Current time:<?php include __DIR__ . '/inc/datetime_display.php'; ?></p>
</div>
</div>
<?php include __DIR__ . '/inc/copyright_footer.php'; ?>
</body>
</html>
