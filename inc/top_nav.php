<?php
/**
 * Top bar with User Manual link (shown at the top of every page).
 */
if (!defined('SITE_PATH')) {
    $__sitePath = '';
} else {
    $__sitePath = rtrim(SITE_PATH, '/');
}
$__manualUrl = ($__sitePath !== '' ? $__sitePath : '') . '/user_manual.php';
$__homeUrl = ($__sitePath !== '' ? $__sitePath : '') . '/login.php';
$__isManualPage = (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'user_manual.php');
?>
<nav class="top-nav" aria-label="Main navigation">
    <a class="top-nav-brand" href="<?php echo htmlspecialchars($__homeUrl); ?>">Resident Management System</a>
    <div class="top-nav-links">
        <?php if ($__isManualPage): ?>
            <span class="top-nav-link is-active">User Manual</span>
        <?php else: ?>
            <a class="top-nav-link" href="<?php echo htmlspecialchars($__manualUrl); ?>">User Manual</a>
        <?php endif; ?>
    </div>
</nav>
