<?php
/**
 * admin/login.php
 * Login khusus admin menggunakan email + password (terpisah dari login OTP pelanggan).
 */
require_once __DIR__ . '/../config/config.php';

if (isAdminLoggedIn()) {
    header('Location: ' . APP_URL . '/admin/index.php');
    exit;
}

$pageTitle = 'Login Admin - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-950 text-gray-200 font-sans min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-white font-extrabold">J</div>
                <span class="text-lg font-extrabold text-white">Jasa<span class="text-primary">Web</span> <span class="font-medium text-gray-400">Admin</span></span>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
            <?php $err = getFlash('error'); if ($err): ?>
                <div class="mb-4 bg-red-900/20 border border-red-900 text-red-300 text-sm rounded-xl p-3"><?= e($err) ?></div>
            <?php endif; ?>

            <form action="<?= APP_URL ?>/admin/process-login.php" method="POST" class="space-y-4">
                <?= csrfField() ?>
                <div>
                    <label class="text-sm font-medium text-gray-300">Email</label>
                    <input type="email" name="email" required autofocus
                           class="mt-1 w-full rounded-lg border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300">Password</label>
                    <input type="password" name="password" required
                           class="mt-1 w-full rounded-lg border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-500 mt-6">
            <a href="<?= APP_URL ?>/index.php" class="hover:text-primary">← Kembali ke Website</a>
        </p>
    </div>
</body>
</html>
