<?php
/**
 * auth/process-verify-otp.php
 * Memvalidasi kode OTP, lalu login (atau membuat akun baru otomatis).
 */
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['otp_email'])) {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

if (!verifyCsrf()) {
    setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/verify-otp.php');
    exit;
}

$email = $_SESSION['otp_email'];
$otpInput = cleanInput($_POST['otp_combined'] ?? '');

if (!preg_match('/^\d{6}$/', $otpInput)) {
    setFlash('error', 'Kode OTP harus 6 digit angka.');
    header('Location: ' . APP_URL . '/auth/verify-otp.php');
    exit;
}

$pdo = getDB();

// Cari kode OTP yang cocok, belum digunakan, dan belum kedaluwarsa
$stmt = $pdo->prepare("
    SELECT * FROM otp_codes
    WHERE email = ? AND otp_code = ? AND is_used = 0 AND expires_at >= NOW()
    ORDER BY id DESC LIMIT 1
");
$stmt->execute([$email, $otpInput]);
$otpRow = $stmt->fetch();

if (!$otpRow) {
    setFlash('error', 'Kode OTP salah atau sudah kedaluwarsa.');
    header('Location: ' . APP_URL . '/auth/verify-otp.php');
    exit;
}

$pdo->beginTransaction();
try {
    // Tandai OTP sudah digunakan (sekali pakai)
    $pdo->prepare("UPDATE otp_codes SET is_used = 1 WHERE id = ?")->execute([$otpRow['id']]);

    // Cek apakah user sudah ada
    $stmtUser = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmtUser->execute([$email]);
    $user = $stmtUser->fetch();

    if (!$user) {
        // Akun belum ada -> buat otomatis
        $name = explode('@', $email)[0];
        $stmtInsert = $pdo->prepare("
            INSERT INTO users (name, email, provider, is_verified) VALUES (?, ?, 'email_otp', 1)
        ");
        $stmtInsert->execute([ucfirst($name), $email]);
        $userId = (int) $pdo->lastInsertId();
    } else {
        $userId = (int) $user['id'];
        // Pastikan status verified true
        $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?")->execute([$userId]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log('OTP verify error: ' . $e->getMessage());
    setFlash('error', 'Terjadi kesalahan, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/verify-otp.php');
    exit;
}

// Set session login & regenerasi session id (cegah session fixation)
session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
unset($_SESSION['otp_email']);

setFlash('success', 'Login berhasil, selamat datang!');
header('Location: ' . APP_URL . '/dashboard/profil.php');
exit;
