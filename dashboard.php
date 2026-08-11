<?php
require __DIR__ . '/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Admin and Security use same dashboard
if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'security'){
    header("Location: admin/dashboard.php");
}
elseif($_SESSION['role'] == 'resident'){
    header("Location: resident/dashboard.php");
}
elseif($_SESSION['role'] == 'visitor'){
    header("Location: visitor/dashboard.php");
}
exit();
?>
