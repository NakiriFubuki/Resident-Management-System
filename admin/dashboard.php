<?php
require __DIR__ . '/../config.php';

// Admin and Security share this dashboard
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','security'])){
    header("Location: ../login.php");
    exit();
}
$roleLabel = ($_SESSION['role'] == 'admin') ? 'Admin' : 'Security';
$list = [];
$res = mysqli_query($conn, "
    SELECT v.id, v.visitor_name, v.unit_building, v.room_number, v.plate_number, v.qr_created_at, v.status, v.created_at,
           u.name AS resident_name
    FROM visitors v
    LEFT JOIN users u ON u.id = v.resident_id
    ORDER BY v.created_at DESC
");
if($res) while($row = mysqli_fetch_assoc($res)) $list[] = $row;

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
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Admin Dashboard</h2>
            <p class="user-info mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (<?php echo $roleLabel; ?>)</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <div class="d-flex gap-2">
            <a href="fix_scanned_by.php" class="btn btn-outline-secondary">Fix Scanned By</a>
            <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>
    <div class="dash-card mb-4">
        <h5 class="mb-3">Register Visitor (Generate QR Code)</h5>
        <p class="text-secondary small mb-3">Fill in visitor details to generate a QR code. Visitors can scan to check in/out; records are saved to history.</p>
        <form method="POST" action="add_visitor.php">
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label">Visitor Name</label>
                    <input type="text" name="visitor_name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit / Building</label>
                    <input type="text" name="unit_building" class="form-control" placeholder="e.g. Block A / Unit 1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Room Number</label>
                    <input type="text" name="room_number" class="form-control" placeholder="e.g. 101" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Plate Number</label>
                    <input type="text" name="plate_number" class="form-control" placeholder="e.g. ABC1234">
                </div>
                <div class="col-md-6">
                    <label class="form-label">QR Code Date</label>
                    <input type="date" name="qr_created_at" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Generate QR Code</button>
        </form>
    </div>
    <div class="dash-card mb-4">
        <h5 class="mb-3">Visitor List</h5>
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
    <div class="dash-card">
        <h5 class="mb-3">Scan History (Check-in / Check-out)</h5>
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
