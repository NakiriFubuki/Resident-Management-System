<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'resident'){
    header("Location: ../login.php");
    exit();
}

$resident_id = (int)$_SESSION['user_id'];

// Resident: generate visitor record without form, then show QR page
$visitor_name = 'Visitor-' . strtoupper(bin2hex(random_bytes(4)));
$unit_building = '-';
$room_number = '-';
$qr_created_at = date('Y-m-d');

$vn = mysqli_real_escape_string($conn, $visitor_name);
$ub = mysqli_real_escape_string($conn, $unit_building);
$rn = mysqli_real_escape_string($conn, $room_number);
$qd = mysqli_real_escape_string($conn, $qr_created_at);

$sql = "INSERT INTO visitors (resident_id, visitor_name, unit_building, room_number, qr_created_at, status) 
        VALUES ($resident_id, '$vn', '$ub', '$rn', '$qd', 'pending')";
if(mysqli_query($conn, $sql)){
    $vid = (int)mysqli_insert_id($conn);
    header("Location: visitor_qr.php?id=$vid");
    exit();
}
header("Location: dashboard.php?err=1");
exit();
