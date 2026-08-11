<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'resident'){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resident Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Resident Dashboard</h2>
            <p class="user-info mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Resident)</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="dash-card">
        <h5 class="mb-3">Generate Visitor QR Code</h5>
        <p class="text-secondary mb-4">Click the button below to generate a visitor QR code instantly (no form required).</p>
        <a href="add_visitor.php" class="btn btn-primary btn-lg">Generate QR Code</a>
    </div>
</div>
<?php include __DIR__ . '/../inc/copyright_footer.php'; ?>
</body>
</html>
