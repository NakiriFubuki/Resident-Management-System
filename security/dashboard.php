<?php
// Security uses same dashboard as Admin; redirect to admin dashboard
require __DIR__ . '/../config.php';
if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'security'){
    header("Location: ../admin/dashboard.php");
    exit();
}
header("Location: ../login.php");
exit();
?>
