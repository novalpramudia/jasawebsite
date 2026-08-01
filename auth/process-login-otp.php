<?php
/**
 * auth/process-login-otp.php
 * Memproses permintaan OTP: generate kode, simpan ke DB, kirim email.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/mail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

if (!verifyCsrf()) {
    setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

$email = cleanInput($_POST['email'] ?? '');

if (!isValidEmail($email)) {
    setFlash('error', 'Format email tidak valid.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

$pdo = getDB();

// Rate limit sederhana: batasi 1 permintaan OTP per 60 detik per email
$stmtLast = $pdo->prepare("SELECT created_at FROM otp_codes WHERE email = ? ORDER BY id DESC LIMIT 1");
$stmtLast->execute([$email]);
$last = $stmtLast->fetchColumn();
if ($last && (time() - strtotime($last)) < 60) {
    setFlash('error', 'Silakan tunggu beberapa saat sebelum meminta kode baru.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

// Generate & simpan OTP baru
$otp = generateOtp();
$expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));

try {
    // Tandai semua OTP lama untuk email ini sebagai "used" agar tidak ada
    // kode ganda yang membingungkan (hanya 1 kode aktif per email)
    $invalidate = $pdo->prepare("UPDATE otp_codes SET is_used = 1 WHERE email = ? AND is_used = 0");
    $invalidate->execute([$email]);

    $stmt = $pdo->prepare("INSERT INTO otp_codes (email, otp_code, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$email, $otp, $expiresAt]);

    // Kirim email OTP (di lingkungan development, jika SMTP belum dikonfigurasi,
    // OTP tetap tersimpan di DB dan bisa dicek manual)
    sendOtpEmail($email, $otp);

    $_SESSION['otp_email'] = $email; // simpan sementara untuk halaman verifikasi
    setFlash('success', 'Kode OTP telah dikirim ke email Anda.');
    header('Location: ' . APP_URL . '/auth/verify-otp.php');
    exit;
} catch (PDOException $e) {
    error_log('OTP request error: ' . $e->getMessage());
    setFlash('error', 'Terjadi kesalahan, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}
