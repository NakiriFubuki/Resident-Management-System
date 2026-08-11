<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','security'])){
    header("Location: ../login.php");
    exit();
}

$updated = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Normalize broken/unknown scanner names to readable English values.
    $sql = "
        UPDATE users
        SET name = CONCAT('User #', id)
        WHERE name IS NULL
           OR TRIM(name) = ''
           OR TRIM(name) = '??'
           OR TRIM(name) = '?'
    ";
    if (mysqli_query($conn, $sql)) {
        $updated = mysqli_affected_rows($conn);
    } else {
        $error = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fix Scanned By Names</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Fix Scanned By Names</h2>
            <p class="user-info mb-0">Repair legacy broken names such as "??"</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="dash-card">
        <p class="mb-3">
            This tool will update records in <code>users</code> where <code>name</code> is empty or unreadable
            (<code>??</code>, <code>?</code>) and replace them with <code>User #ID</code>.
        </p>

        <?php if ($updated !== null): ?>
            <div class="alert alert-success">Done. Updated <?php echo (int)$updated; ?> user record(s).</div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">Failed: <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <button type="submit" class="btn btn-primary">Run Repair</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../inc/copyright_footer.php'; ?>
</body>
</html>
