<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','security'])){
    header("Location: ../login.php");
    exit();
}

$logs = [];
$res = mysqli_query($conn, "
    SELECT l.id, l.visitor_id, l.check_in_time, l.check_out_time, l.scanned_by,
           v.visitor_name, v.unit_building, v.room_number, v.plate_number, v.qr_created_at, v.created_at AS visitor_created,
           u.name AS scanner_name
    FROM visit_logs l
    LEFT JOIN visitors v ON v.id = l.visitor_id
    LEFT JOIN users u ON u.id = l.scanned_by
    ORDER BY l.check_in_time DESC
");
if($res) while($row = mysqli_fetch_assoc($res)) $logs[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visit History</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Visit History</h2>
            <p class="user-info mb-0">Check-in and check-out times are recorded</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="dash-card">
        <?php if(empty($logs)): ?>
            <p class="text-secondary mb-0">No scan records yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Visitor Name</th>
                            <th>Unit / Building</th>
                            <th>Room</th>
                            <th>Plate</th>
                            <th>QR Date</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Scanned By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $r): 
                            $qrDate = !empty($r['qr_created_at']) ? $r['qr_created_at'] : (!empty($r['visitor_created']) ? date('Y-m-d', strtotime($r['visitor_created'])) : '-');
                            $scannerDisplay = trim((string)($r['scanner_name'] ?? ''));
                            if ($scannerDisplay === '' || $scannerDisplay === '??') {
                                $scannerDisplay = !empty($r['scanned_by']) ? ('User #' . (int)$r['scanned_by']) : '-';
                            }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['visitor_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($r['unit_building'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($r['room_number'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($r['plate_number'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($qrDate); ?></td>
                            <td><?php echo $r['check_in_time'] ? date('Y-m-d H:i', strtotime($r['check_in_time'])) : '-'; ?></td>
                            <td><?php echo $r['check_out_time'] ? date('Y-m-d H:i', strtotime($r['check_out_time'])) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($scannerDisplay); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../inc/copyright_footer.php'; ?>
</body>
</html>
