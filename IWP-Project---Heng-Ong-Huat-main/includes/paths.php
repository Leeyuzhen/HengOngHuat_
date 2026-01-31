<?php
/**
 * Base path for hrefs – works when the project is in a subfolder (e.g. IWP-Project---Heng-Ong-Huat-main).
 * Include this in header_user.php so all nav/footer links resolve correctly.
 */
if (!defined('PATHS_LOADED')) {
    $base = '';
    if (!empty($_SERVER['SCRIPT_NAME'])) {
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($base === '/' || $base === '' || $base === '.' || $base === '.\\') $base = '';
    }
    function base_url($path) {
        global $base;
        $path = ltrim($path, '/');
        return $base === '' ? $path : $base . '/' . $path;
    }
    define('PATHS_LOADED', 1);
}
