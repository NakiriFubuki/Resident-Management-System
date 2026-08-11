<?php
require __DIR__ . '/config.php';

$defaultEmail = 'choonhao0987@gmail.com';
$defaultPassword = 'admin123';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);
    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    }else{
        echo "<script>alert('Invalid Login');</script>";
    }
}

// Visitor entry without login
if(isset($_POST['visitor_enter'])){
    $res = mysqli_query($conn, "SELECT id, name, role FROM users WHERE role='visitor' LIMIT 1");
    $guest = $res ? mysqli_fetch_assoc($res) : null;
    if(!$guest){
        $pass = password_hash('visitor_guest_' . time(), PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('Guest', 'visitor_guest@system.local', '" . mysqli_real_escape_string($conn, $pass) . "', 'visitor')";
        if(mysqli_query($conn, $sql)){
            $guest = ['id' => (int)mysqli_insert_id($conn), 'name' => 'Guest', 'role' => 'visitor'];
        }
    }
    if($guest){
        $_SESSION['user_id'] = $guest['id'];
        $_SESSION['role'] = $guest['role'];
        $_SESSION['name'] = $guest['name'];
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/inc/top_nav.php'; ?>

<div class="auth-wrap">
<div class="auth-card">
<h3>Login</h3>

<form method="POST">
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required value="<?= htmlspecialchars($defaultEmail, ENT_QUOTES, 'UTF-8') ?>">
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required value="<?= htmlspecialchars($defaultPassword, ENT_QUOTES, 'UTF-8') ?>">
<button type="submit" name="login" class="btn btn-success w-100">Login</button>
</form>
<p class="mt-2 mb-0 text-end"><a href="forgot_password.php">Forgot password?</a></p>

<hr class="my-3">
<p class="small text-secondary mb-2">Visitors can enter without an account:</p>
<form method="POST">
<button type="submit" name="visitor_enter" value="1" class="btn btn-outline-primary w-100">Enter as Visitor</button>
</form>

<p class="mt-3 mb-0">No account? <a href="register.php">Register</a></p>
<p class="mt-2 mb-0 small text-secondary">Current time:<?php include __DIR__ . '/inc/datetime_display.php'; ?></p>
</div>
</div>

<?php include __DIR__ . '/inc/copyright_footer.php'; ?>

</body>
</html>
