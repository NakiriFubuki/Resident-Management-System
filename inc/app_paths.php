<?php
/**
 * Auto-detect web path to application root (works on XAMPP and cPanel).
 */
if (!function_exists('app_detect_site_path')) {
    function app_detect_site_path()
    {
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : '';
        $siteRoot = realpath(SITE_ROOT);

        if ($docRoot && $siteRoot && strpos($siteRoot, $docRoot) === 0) {
            $rel = substr($siteRoot, strlen($docRoot));
            $rel = str_replace('\\', '/', $rel);
            return rtrim($rel, '/');
        }

        $scriptRaw = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $script = str_replace('\\', '/', $scriptRaw);
        if ($script !== '') {
            return rtrim(str_replace('\\', '/', dirname($script)), '/');
        }

        return '';
    }
}
