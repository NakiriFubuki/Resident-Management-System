<?php
require __DIR__ . '/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
// Admin/Security can register check-in/out; Visitor can view pass
if(!in_array($_SESSION['role'], ['admin','security','visitor'])){
    header("Location: login.php");
    exit();
}

$vid = (int)($_GET['v'] ?? 0);
$visitor = null;
$alreadyCheckedIn = false;
$checkOutDone = false;
$isVisitorRole = ($_SESSION['role'] === 'visitor');

if($vid){
    $res = mysqli_query($conn, "SELECT id, visitor_name, unit_building, room_number, plate_number, qr_created_at, created_at, status FROM visitors WHERE id=$vid");
    if($res && mysqli_num_rows($res)) $visitor = mysqli_fetch_assoc($res);
    if($visitor){
        if($isVisitorRole){
            // Visitor: first scan = check-in, second scan = check-out
            if($visitor['status'] === 'pending'){
                mysqli_query($conn, "UPDATE visitors SET status='checked_in' WHERE id=$vid");
                $uid = (int)$_SESSION['user_id'];
                mysqli_query($conn, "INSERT INTO visit_logs (visitor_id, check_in_time, scanned_by) VALUES ($vid, NOW(), $uid)");
                $visitor['status'] = 'checked_in';
            } else if($visitor['status'] === 'checked_in'){
                $logRes = mysqli_query($conn, "SELECT id FROM visit_logs WHERE visitor_id=$vid AND check_out_time IS NULL ORDER BY id DESC LIMIT 1");
                if($logRes && mysqli_num_rows($logRes)){
                    $logRow = mysqli_fetch_assoc($logRes);
                    $logId = (int)$logRow['id'];
                    mysqli_query($conn, "UPDATE visit_logs SET check_out_time=NOW() WHERE id=$logId");
                    mysqli_query($conn, "UPDATE visitors SET status='checked_out' WHERE id=$vid");
                    $visitor['status'] = 'checked_out';
                    $checkOutDone = true;
                }
            }
            $alreadyCheckedIn = ($visitor['status'] === 'checked_in');
        } else {
            // Admin/Security: check-in and check-out
            $alreadyCheckedIn = ($visitor['status'] === 'checked_in');
            if(!$alreadyCheckedIn){
                mysqli_query($conn, "UPDATE visitors SET status='checked_in' WHERE id=$vid");
                $uid = (int)$_SESSION['user_id'];
                mysqli_query($conn, "INSERT INTO visit_logs (visitor_id, check_in_time, scanned_by) VALUES ($vid, NOW(), $uid)");
            } else {
                $logRes = mysqli_query($conn, "SELECT id FROM visit_logs WHERE visitor_id=$vid AND check_out_time IS NULL ORDER BY id DESC LIMIT 1");
                if($logRes && mysqli_num_rows($logRes)){
                    $logRow = mysqli_fetch_assoc($logRes);
                    $logId = (int)$logRow['id'];
                    mysqli_query($conn, "UPDATE visit_logs SET check_out_time=NOW() WHERE id=$logId");
                    mysqli_query($conn, "UPDATE visitors SET status='checked_out' WHERE id=$vid");
                    $checkOutDone = true;
                }
            }
        }
    }
}

$qrDate = $visitor && isset($visitor['qr_created_at']) && $visitor['qr_created_at'] 
    ? $visitor['qr_created_at'] 
    : ($visitor && isset($visitor['created_at']) ? date('Y-m-d', strtotime($visitor['created_at'])) : '-');

// Base path for back links
$basePathForLinks = (SITE_PATH !== '') ? rtrim(SITE_PATH, '/') : '';
if ($basePathForLinks === '') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if ($reqPath !== false && $reqPath !== null) {
        $basePathForLinks = rtrim(dirname($reqPath), '/');
    }
}
$baseUrlForLinks = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePathForLinks;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Scan Check-in</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Scan Check-in</h2>
            <p class="user-info mb-0"><?php echo htmlspecialchars($_SESSION['name']); ?></p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/inc/datetime_display.php'; ?></div>
        <?php if ($isVisitorRole): ?>
        <a href="<?php echo htmlspecialchars($baseUrlForLinks . '/visitor/dashboard.php'); ?>" class="btn btn-outline-secondary">Back to Visitor Home</a>
        <?php else: ?>
        <a href="<?php echo htmlspecialchars($baseUrlForLinks . '/admin/dashboard.php'); ?>" class="btn btn-outline-secondary">Back to Dashboard</a>
        <?php endif; ?>
    </div>

    <div class="dash-card">
        <?php if(!$visitor): ?>
            <p class="text-secondary mb-0">Invalid visitor link. Please scan a valid QR code.</p>
        <?php elseif($isVisitorRole && $checkOutDone): ?>
            <p class="text-success fw-bold mb-3">Check-out recorded. Check-in and check-out times have been saved to history.</p>
            <table class="table table-borderless">
                <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($visitor['visitor_name']); ?></td></tr>
                <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($visitor['unit_building'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($visitor['room_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($visitor['plate_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
            </table>
        <?php elseif($isVisitorRole): ?>
            <?php if($alreadyCheckedIn): ?>
            <p class="text-warning mb-2">You are already checked in. Scan the same QR code again when leaving to record check-out.</p>
            <?php else: ?>
            <p class="text-success fw-bold mb-3">Check-in recorded. Scan the same QR code again when leaving to record check-out.</p>
            <?php endif; ?>
            <table class="table table-borderless">
                <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($visitor['visitor_name']); ?></td></tr>
                <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($visitor['unit_building'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($visitor['room_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($visitor['plate_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
            </table>
        <?php elseif($checkOutDone): ?>
            <p class="text-success fw-bold mb-3">Check-out recorded. Check-in and check-out times have been saved to history.</p>
            <table class="table table-borderless">
                <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($visitor['visitor_name']); ?></td></tr>
                <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($visitor['unit_building'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($visitor['room_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($visitor['plate_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
            </table>
        <?php elseif($alreadyCheckedIn): ?>
            <p class="text-warning mb-2">This visitor is already checked in.</p>
            <table class="table table-borderless">
                <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($visitor['visitor_name']); ?></td></tr>
                <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($visitor['unit_building'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($visitor['room_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($visitor['plate_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
            </table>
        <?php else: ?>
            <p class="text-success fw-bold mb-3">Check-in recorded. Scan again when leaving to record check-out time.</p>
            <table class="table table-borderless">
                <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($visitor['visitor_name']); ?></td></tr>
                <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($visitor['unit_building'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($visitor['room_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($visitor['plate_number'] ?? '-'); ?></td></tr>
                <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/inc/copyright_footer.php'; ?>
</body>
</html>
