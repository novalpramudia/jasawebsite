<?php
/**
 * config/config.php
 * Konfigurasi utama aplikasi JasaWeb.
 * File ini WAJIB di-include paling atas di setiap halaman.
 */

// ---------------------------------------------------------
// Timezone (WAJIB di-set agar waktu PHP konsisten dengan MySQL,
// terutama untuk perhitungan masa berlaku OTP)
// ---------------------------------------------------------
date_default_timezone_set('Asia/Jakarta');

// ---------------------------------------------------------
// Session security (harus sebelum session_start())
// ---------------------------------------------------------
ini_set('session.cookie_httponly', 1);   // cookie session tidak bisa diakses JS
ini_set('session.use_strict_mode', 1);   // tolak session id sembarangan
ini_set('session.cookie_samesite', 'Lax');

// Aktifkan cookie secure jika berjalan di HTTPS
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', 1);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerasi session id secara berkala untuk mencegah session fixation
if (empty($_SESSION['last_regenerate'])) {
    $_SESSION['last_regenerate'] = time();
} elseif (time() - $_SESSION['last_regenerate'] > 900) { // tiap 15 menit
    session_regenerate_id(true);
    $_SESSION['last_regenerate'] = time();
}

// ---------------------------------------------------------
// Error reporting (matikan display_errors di production!)
// ---------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', 1); // ubah ke 0 saat production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/error.log');

// ---------------------------------------------------------
// Konstanta Aplikasi
// ---------------------------------------------------------
define('APP_NAME', 'JasaWeb');
define('APP_URL', 'http://localhost/jasaweb'); // ganti sesuai domain
define('APP_VERSION', '1.0.0');

define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads/orders/');
define('UPLOAD_URL', APP_URL . '/uploads/orders/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_UPLOAD_TYPES', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip']);

define('OTP_EXPIRY_MINUTES', 5);

// Kredensial rahasia (ADMIN_SETUP_KEY, dll) disimpan terpisah di config/secrets.php
// agar file ini aman untuk di-commit ke Git tanpa membocorkan kunci rahasia.
require_once __DIR__ . '/secrets.php';

// ---------------------------------------------------------
// Autoload Composer (PHPMailer, Google Client, dsb.)
// ---------------------------------------------------------
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

// ---------------------------------------------------------
// Helper & Koneksi Database
// ---------------------------------------------------------
require_once __DIR__ . '/database.php';
require_once BASE_PATH . '/includes/functions.php';
require_once BASE_PATH . '/includes/admin_auth.php';

// ---------------------------------------------------------
// CSRF Token (dibuat sekali per session)
// ---------------------------------------------------------
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
