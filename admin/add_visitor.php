<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','security'])){
    header("Location: ../login.php");
    exit();
}

$resident_id = (int)$_SESSION['user_id'];
$visitor_name = trim($_POST['visitor_name'] ?? '');
$unit_building = trim($_POST['unit_building'] ?? '');
$room_number = trim($_POST['room_number'] ?? '');
$plate_number = trim($_POST['plate_number'] ?? '');
$qr_created_at = $_POST['qr_created_at'] ?? date('Y-m-d');

if($visitor_name === '' || $unit_building === '' || $room_number === ''){
    header("Location: dashboard.php?err=1");
    exit();
}

$vn = mysqli_real_escape_string($conn, $visitor_name);
$ub = mysqli_real_escape_string($conn, $unit_building);
$rn = mysqli_real_escape_string($conn, $room_number);
$pn = mysqli_real_escape_string($conn, $plate_number);
$qd = mysqli_real_escape_string($conn, $qr_created_at);

$sql = "INSERT INTO visitors (resident_id, visitor_name, unit_building, room_number, plate_number, qr_created_at, status) 
        VALUES ($resident_id, '$vn', '$ub', '$rn', '$pn', '$qd', 'pending')";
if(mysqli_query($conn, $sql)){
    $vid = (int)mysqli_insert_id($conn);
    header("Location: visitor_qr.php?id=$vid");
    exit();
}
header("Location: dashboard.php?err=2");
exit();
