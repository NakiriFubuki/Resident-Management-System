<?php
require __DIR__ . '/../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'visitor'){
    header("Location: ../login.php");
    exit();
}
// Scan path for JS redirect after scan
$scan_path = rtrim(BASE_PATH, '/') . '/scan.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visitor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../inc/top_nav.php'; ?>
<div class="container dash-page">
    <div class="dash-header">
        <div>
            <h2>Visitor</h2>
            <p class="user-info mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Visitor)</p>
        </div>
        <div class="system-time-wrap">Current time: <?php include __DIR__ . '/../inc/datetime_display.php'; ?></div>
        <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="dash-card mb-4">
        <h5 class="mb-2">Scan Visitor QR Code</h5>
        <p class="text-secondary small mb-3">Use the button below to open the camera and scan the visitor QR code provided by admin or resident. Your visitor pass will be shown after scanning.</p>
        <button type="button" class="btn btn-primary" id="btn-start-scan">Open Camera & Scan QR Code</button>
        <button type="button" class="btn btn-outline-secondary d-none" id="btn-stop-scan">Stop Scan</button>
    </div>

    <div class="dash-card d-none" id="scan-area">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Align QR code within the frame</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-close-scan">Close</button>
        </div>
        <div id="qr-reader" style="max-width:100%;"></div>
        <p class="small text-secondary mt-2 mb-0" id="scan-status">Waiting for scan…</p>
    </div>

    <div class="dash-card">
        <p class="text-secondary mb-0">Visitor home. After scanning your visitor QR code above, you can show the pass page to security.</p>
    </div>
</div>
<?php include __DIR__ . '/../inc/copyright_footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
(function(){
    var scanPath = <?php echo json_encode($scan_path); ?>;
    var baseUrl = window.location.origin;
    var scanUrlPattern = baseUrl + (scanPath.indexOf('/') === 0 ? scanPath : '/' + scanPath);
    var reader = null;
    var scanArea = document.getElementById('scan-area');
    var btnStart = document.getElementById('btn-start-scan');
    var btnStop = document.getElementById('btn-stop-scan');
    var btnClose = document.getElementById('btn-close-scan');
    var statusEl = document.getElementById('scan-status');

    function stopScan(){
        if(reader){
            try { reader.stop().catch(function(){}); } catch(e) {}
            reader = null;
        }
        scanArea.classList.add('d-none');
        btnStart.classList.remove('d-none');
        btnStop.classList.add('d-none');
    }

    function startScan(){
        scanArea.classList.remove('d-none');
        btnStart.classList.add('d-none');
        btnStop.classList.remove('d-none');
        statusEl.textContent = 'Waiting for scan…';
        var div = document.getElementById('qr-reader');
        div.innerHTML = '';
        reader = new Html5Qrcode('qr-reader');
        reader.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 250, height: 250 } },
            function(decodedText){
                if(!decodedText) return;
                if(decodedText.indexOf('scan.php') !== -1 && decodedText.indexOf('v=') !== -1){
                    statusEl.textContent = 'Recognized, redirecting…';
                    try { reader.stop().catch(function(){}); } catch(e) {}
                    reader = null;
                    window.location.href = decodedText;
                    return;
                }
                statusEl.textContent = 'Please scan a valid visitor QR code from this system.';
            },
            function(){}
        ).catch(function(err){
            statusEl.textContent = 'Cannot access camera. Please allow camera permission or use HTTPS.';
            console.error(err);
        });
    }

    btnStart.addEventListener('click', startScan);
    btnStop.addEventListener('click', stopScan);
    btnClose.addEventListener('click', stopScan);
})();
</script>
</body>
</html>
