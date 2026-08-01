<?php
/**
 * auth/login.php - Halaman Login (OTP Email / Google)
 */
require_once __DIR__ . '/../config/config.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard/profil.php');
    exit;
}

$pageTitle = 'Masuk - ' . APP_NAME;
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
                    <span class="inline-flex w-12 h-12 rounded-xl bg-primary items-center justify-center text-white font-bold text-lg mb-4">JW</span>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Masuk ke Akun Anda</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola pesanan website Anda dengan mudah</p>
                </div>

                <!-- Login via OTP Email -->
                <form action="<?= APP_URL ?>/auth/process-login-otp.php" method="POST" id="otp-request-form" class="space-y-4">
                    <?= csrfField() ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" required placeholder="nama@email.com"
                               class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <button type="submit" id="send-otp-btn" class="w-full py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                        Kirim Kode OTP
                    </button>
                </form>

                <div class="flex items-center gap-3 my-6">
                    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
                    <span class="text-xs text-gray-400">atau</span>
                    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
                </div>

                <!-- Login via Google -->
                <a href="<?= APP_URL ?>/auth/google-login.php"
                   class="w-full flex items-center justify-center gap-3 py-3 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3c-1.6 4.6-6 8-11.3 8-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l6-6C34 5.1 29.3 3 24 3 12.4 3 3 12.4 3 24s9.4 21 21 21 21-9.4 21-21c0-1.2-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.5 15.9 18.9 13 24 13c3.1 0 5.8 1.1 8 3l6-6C34 5.1 29.3 3 24 3c-7.7 0-14.3 4.3-17.7 10.7z"/><path fill="#4CAF50" d="M24 45c5.2 0 9.9-2 13.4-5.2l-6.2-5.2c-2 1.5-4.6 2.4-7.2 2.4-5.3 0-9.7-3.4-11.3-8l-6.5 5C9.6 40.7 16.3 45 24 45z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.2 4.2-4.1 5.6l6.2 5.2C40.8 36 44 30.5 44 24c0-1.2-.1-2.4-.4-3.5z"/></svg>
                    Masuk dengan Google
                </a>

                <p class="text-center text-xs text-gray-400 mt-8">
                    Dengan masuk, Anda menyetujui Syarat & Ketentuan serta Kebijakan Privasi kami.
                </p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script>
        document.getElementById('otp-request-form').addEventListener('submit', function () {
            setButtonLoading(document.getElementById('send-otp-btn'), true, 'Mengirim kode...');
        });
    </script>
</body>
</html>
