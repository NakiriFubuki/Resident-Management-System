<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'resident'){
    header("Location: ../login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);
$resident_id = (int)$_SESSION['user_id'];
$row = null;
if($id){
    $res = mysqli_query($conn, "SELECT id, visitor_name, unit_building, room_number, plate_number, qr_created_at, created_at FROM visitors WHERE id=$id AND resident_id=$resident_id");
    if($res && mysqli_num_rows($res)) $row = mysqli_fetch_assoc($res);
}
if(!$row){
    header("Location: dashboard.php");
    exit();
}

$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
// QR code must point to correct scan.php URL
if (SITE_PATH !== '') {
    $pathToRoot = rtrim(SITE_PATH, '/');
} else {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $pathToRoot = $reqPath !== false && $reqPath !== null ? rtrim(dirname(dirname($reqPath)), '/') : '';
}
$scanUrl = $baseUrl . $pathToRoot . '/scan.php?v=' . $row['id'];
$qrImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($scanUrl);
$qrDate = $row['qr_created_at'] ?: date('Y-m-d', strtotime($row['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visitor QR Code</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Visitor QR Code</h2>
            <p class="user-info mb-0"><?php echo htmlspecialchars($row['visitor_name']); ?></p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to List</a>
    </div>

    <div class="dash-card">
        <div class="row align-items-center">
            <div class="col-md-5 text-center">
                <img id="qrImg" src="<?php echo htmlspecialchars($qrImgUrl); ?>" alt="QR Code" class="img-fluid" style="max-width:220px;">
                <p class="small text-secondary mt-2">Scan to record check-in/out; details below will appear in history.</p>
                <a href="<?php echo htmlspecialchars($qrImgUrl); ?>" download="visitor_<?php echo (int)$row['id']; ?>_qr.png" class="btn btn-primary mt-2">Download QR Image</a>
            </div>
            <div class="col-md-7">
                <table class="table table-borderless">
                    <tr><th class="text-secondary" style="width:140px;">Visitor Name</th><td><?php echo htmlspecialchars($row['visitor_name']); ?></td></tr>
                    <tr><th class="text-secondary">Unit / Building</th><td><?php echo htmlspecialchars($row['unit_building'] ?? '-'); ?></td></tr>
                    <tr><th class="text-secondary">Room Number</th><td><?php echo htmlspecialchars($row['room_number'] ?? '-'); ?></td></tr>
                    <tr><th class="text-secondary">Plate Number</th><td><?php echo htmlspecialchars($row['plate_number'] ?? '-'); ?></td></tr>
                    <tr><th class="text-secondary">QR Code Date</th><td><?php echo htmlspecialchars($qrDate); ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../inc/copyright_footer.php'; ?>
</body>
</html>
