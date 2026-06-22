<?php
// Admin Authentication Middleware
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/login.php'));
    exit;
}

if (!function_exists('adminIsSuperAdmin')) {
    function adminIsSuperAdmin() {
        return ($_SESSION['admin_mobile'] ?? '') === '9709059007'
            || ($_SESSION['admin_role'] ?? '') === 'superadmin';
    }
}

try {
    $stmtAdminAuth = $pdo->prepare("SELECT `name`, `email`, `mobile` FROM `users` WHERE `id` = ? LIMIT 1");
    $stmtAdminAuth->execute([$_SESSION['admin_id']]);
    $currentAdminAuth = $stmtAdminAuth->fetch();
    if ($currentAdminAuth) {
        $_SESSION['admin_name'] = $currentAdminAuth['name'];
        $_SESSION['admin_email'] = $currentAdminAuth['email'];
        $_SESSION['admin_mobile'] = $currentAdminAuth['mobile'] ?? '';
        $_SESSION['admin_role'] = ($currentAdminAuth['mobile'] ?? '') === '9709059007' ? 'superadmin' : 'admin';
    }
} catch (Exception $e) {
    // Keep existing session data if a lightweight auth refresh fails.
}
