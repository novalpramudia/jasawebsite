<?php
/**
 * includes/process_contact.php
 * Memproses submit form kontak dari kontak.php
 */
require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/kontak.php');
    exit;
}

// Validasi CSRF
if (!verifyCsrf()) {
    setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    header('Location: ' . APP_URL . '/kontak.php');
    exit;
}

$name    = cleanInput($_POST['name'] ?? '');
$email   = cleanInput($_POST['email'] ?? '');
$subject = cleanInput($_POST['subject'] ?? '');
$message = cleanInput($_POST['message'] ?? '');

// Validasi input
if (!$name || !$email || !$message) {
    setFlash('error', 'Nama, email, dan pesan wajib diisi.');
    header('Location: ' . APP_URL . '/kontak.php');
    exit;
}

if (!isValidEmail($email)) {
    setFlash('error', 'Format email tidak valid.');
    header('Location: ' . APP_URL . '/kontak.php');
    exit;
}

try {
    $stmt = getDB()->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $subject, $message]);

    setFlash('success', 'Pesan Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.');
} catch (PDOException $e) {
    error_log('Contact form error: ' . $e->getMessage());
    setFlash('error', 'Terjadi kesalahan, silakan coba lagi.');
}

header('Location: ' . APP_URL . '/kontak.php');
exit;
