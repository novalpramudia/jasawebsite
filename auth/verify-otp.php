<?php
/**
 * auth/verify-otp.php - Halaman verifikasi kode OTP
 */
require_once __DIR__ . '/../config/config.php';

// Email harus tersedia dari proses request OTP sebelumnya
if (empty($_SESSION['otp_email'])) {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}
$email = $_SESSION['otp_email'];

// Ambil sisa waktu berlaku OTP yang SEBENARNYA dari database
// (bukan hardcode 5 menit), agar timer di layar akurat walau halaman di-reload
$otpStmt = getDB()->prepare("
    SELECT expires_at FROM otp_codes
    WHERE email = ? AND is_used = 0
    ORDER BY id DESC LIMIT 1
");
$otpStmt->execute([$email]);
$otpRow = $otpStmt->fetch();

$remainingSeconds = 0;
if ($otpRow) {
    $remainingSeconds = max(0, strtotime($otpRow['expires_at']) - time());
}

$pageTitle = 'Verifikasi OTP - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/../components/loader.php'; ?>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/alert.php'; ?>

    <section class="min-h-[80vh] flex items-center justify-center px-4 py-16">
        <div class="w-full max-w-md">
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-xl shadow-primary-900/5 p-8">
                <div class="text-center mb-8">
                    <span class="inline-flex w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary-900/30 text-primary items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9" /></svg>
                    </span>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Verifikasi Kode OTP</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kode telah dikirim ke <span class="font-semibold text-gray-700 dark:text-gray-200"><?= e($email) ?></span></p>
                </div>

                <form action="<?= APP_URL ?>/auth/process-verify-otp.php" method="POST" id="otp-form" class="space-y-6">
                    <?= csrfField() ?>
                    <input type="hidden" name="otp_combined" id="otp_combined">

                    <div class="flex justify-center gap-2 sm:gap-3">
                        <?php for ($i = 0; $i < 6; $i++): ?>
                            <input type="text" inputmode="numeric" maxlength="1" class="otp-input rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                        <?php endfor; ?>
                    </div>

                    <div class="text-center text-sm text-gray-500 dark:text-gray-400">
                        Kode berlaku dalam <span id="otp-countdown" class="font-semibold text-primary">5:00</span>
                    </div>

                    <button type="submit" id="verify-otp-btn" class="w-full py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors" data-remaining="<?= (int) $remainingSeconds ?>">
                        Verifikasi & Masuk
                    </button>
                </form>

                <form action="<?= APP_URL ?>/auth/process-login-otp.php" method="POST" class="mt-4">
                    <?= csrfField() ?>
                    <input type="hidden" name="email" value="<?= e($email) ?>">
                    <button type="submit" id="resend-otp-btn" disabled
                            class="w-full py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 text-sm font-medium disabled:opacity-50 hover:enabled:border-primary hover:enabled:text-primary transition-colors">
                        Kirim Ulang Kode
                    </button>
                </form>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script src="<?= APP_URL ?>/assets/js/otp.js"></script>
</body>
</html>
