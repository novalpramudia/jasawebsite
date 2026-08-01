<?php
/**
 * TEMPLATE - copy file ini menjadi mail.php lalu isi kredensial SMTP asli Anda.
 * Konfigurasi & helper pengiriman email OTP menggunakan PHPMailer.
 * Jalankan `composer require phpmailer/phpmailer` sebelum digunakan.
 */

// Muat autoloader Composer (wajib, agar class PHPMailer bisa ditemukan)
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ---------------------------------------------------------
// Ganti kredensial SMTP sesuai penyedia email Anda
// (Gmail SMTP contoh: gunakan App Password, bukan password akun biasa)
// ---------------------------------------------------------
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'youremail@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_FROM_EMAIL', 'noreply@jasaweb.com');
define('SMTP_FROM_NAME', 'JasaWeb');

/**
 * sendOtpEmail()
 * Mengirim kode OTP ke email tujuan.
 *
 * @param string $toEmail
 * @param string $otpCode
 * @return bool
 */
function sendOtpEmail(string $toEmail, string $otpCode): bool
{
    $mail = new PHPMailer(true);

    try {
        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Pengirim & Penerima
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($toEmail);

        // Konten Email
        $mail->isHTML(true);
        $mail->Subject = 'Kode OTP Login - ' . APP_NAME;
        $mail->Body    = "
            <div style='font-family:Arial,sans-serif;max-width:480px;margin:auto'>
                <h2 style='color:#2563EB'>" . APP_NAME . "</h2>
                <p>Gunakan kode OTP berikut untuk login ke akun Anda:</p>
                <div style='font-size:32px;font-weight:bold;letter-spacing:8px;color:#2563EB;padding:16px;background:#EFF6FF;border-radius:8px;text-align:center'>
                    {$otpCode}
                </div>
                <p style='margin-top:16px;color:#555'>Kode ini berlaku selama " . OTP_EXPIRY_MINUTES . " menit dan hanya dapat digunakan satu kali.</p>
                <p style='color:#999;font-size:12px'>Jika Anda tidak meminta kode ini, abaikan email ini.</p>
            </div>
        ";
        $mail->AltBody = "Kode OTP Anda: {$otpCode} (berlaku " . OTP_EXPIRY_MINUTES . " menit)";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}
