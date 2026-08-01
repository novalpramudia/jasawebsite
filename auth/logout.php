<?php
/**
 * auth/logout.php
 * Menghancurkan session pengguna dengan aman.
 */
require_once __DIR__ . '/../config/config.php';

// Kosongkan seluruh data session
$_SESSION = [];

// Hapus cookie session di browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();

header('Location: ' . APP_URL . '/index.php');
exit;
