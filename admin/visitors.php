<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','security'])){
    header("Location: ../login.php");
    exit();
}

$list = [];
$res = mysqli_query($conn, "
    SELECT v.id, v.visitor_name, v.unit_building, v.room_number, v.plate_number, v.qr_created_at, v.status, v.created_at,
           u.name AS resident_name
    FROM visitors v
    LEFT JOIN users u ON u.id = v.resident_id
    ORDER BY v.created_at DESC
");
if($res) while($row = mysqli_fetch_assoc($res)) $list[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visitor List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Visitor List</h2>
            <p class="user-info mb-0">All visitors (name, unit, room, QR date, status)</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="dash-card">
        <?php if(empty($list)): ?>
            <p class="text-secondary mb-0">No visitors yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Unit / Building</th>
                            <th>Room</th>
                            <th>Plate</th>
                            <th>QR Date</th>
                            <th>Status</th>
                            <th>Registered By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($list as $v): 
                            $st = $v['status'];
                            $stText = $st === 'pending' ? 'Pending' : ($st === 'checked_in' ? 'Checked In' : 'Checked Out');
                            $date = $v['qr_created_at'] ?: (!empty($v['created_at']) ? date('Y-m-d', strtotime($v['created_at'])) : '-');
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($v['visitor_name']); ?></td>
                            <td><?php echo htmlspecialchars($v['unit_building'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($v['room_number'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($v['plate_number'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($date); ?></td>
                            <td><span class="badge bg-<?php echo $st==='pending'?'warning':($st==='checked_in'?'info':'secondary'); ?>"><?php echo $stText; ?></span></td>
                            <td><?php echo htmlspecialchars($v['resident_name'] ?? '-'); ?></td>
                            <td><a href="visitor_qr.php?id=<?php echo (int)$v['id']; ?>" class="btn btn-sm btn-outline-primary">View / Download QR</a></td>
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
