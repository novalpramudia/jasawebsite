<?php
/**
 * admin/process-login.php
 * Memproses login admin dengan email + password.
 */
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

if (!verifyCsrf()) {
    setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

$email = cleanInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Pesan error digeneralisasi (tidak membedakan "email salah" vs "password salah")
// agar tidak membocorkan informasi ke penyerang (mencegah user enumeration)
$genericError = 'Email atau password salah.';

if (!isValidEmail($email) || $password === '') {
    setFlash('error', $genericError);
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

$stmt = getDB()->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
$stmt->execute([$email]);
$admin = $stmt->fetch();

if (!$admin || !$admin['password'] || !password_verify($password, $admin['password'])) {
    setFlash('error', $genericError);
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

if ($admin['status'] !== 'active') {
    setFlash('error', 'Akun ini tidak aktif.');
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

// Login sukses: regenerasi session id untuk mencegah session fixation
session_regenerate_id(true);
$_SESSION['admin_id'] = $admin['id'];

header('Location: ' . APP_URL . '/admin/index.php');
exit;
