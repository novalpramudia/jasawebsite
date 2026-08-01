<?php
/**
 * admin/setup-admin.php
 * Halaman SEKALI PAKAI untuk membuat akun admin pertama.
 * Dilindungi oleh ADMIN_SETUP_KEY (lihat config/config.php) dan otomatis
 * terkunci selamanya begitu ada 1 akun admin di database.
 *
 * Cara pakai: buka /admin/setup-admin.php?key=ADMIN_SETUP_KEY_ANDA
 * Setelah admin pertama dibuat, SANGAT DISARANKAN menghapus file ini.
 */
require_once __DIR__ . '/../config/config.php';

$pdo = getDB();

// Kunci otomatis jika sudah ada admin sama sekali
$existingAdminCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$locked = $existingAdminCount > 0;

// Validasi kunci rahasia dari URL
$providedKey = $_GET['key'] ?? $_POST['key'] ?? '';
$keyValid = hash_equals(ADMIN_SETUP_KEY, $providedKey) && ADMIN_SETUP_KEY !== 'ganti-dengan-kunci-rahasia-anda-sendiri';

$errors = [];
$success = false;

if (!$locked && $keyValid && $_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $name = cleanInput($_POST['name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($name === '') $errors[] = 'Nama wajib diisi.';
    if (!isValidEmail($email)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($password !== $passwordConfirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar sebagai pengguna. Gunakan email lain untuk admin.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, provider, is_verified, status)
            VALUES (?, ?, ?, 'admin', 'manual', 1, 'active')
        ");
        $stmt->execute([$name, $email, $hash]);
        $success = true;
        $locked = true; // halaman ini otomatis terkunci setelah ini
    }
}

$pageTitle = 'Setup Admin - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <?php if ($locked && !$success): ?>
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8 text-center">
                <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-500 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <h1 class="font-bold text-gray-900 dark:text-white mb-1">Halaman Terkunci</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Sudah ada akun admin terdaftar. Untuk keamanan, silakan hapus file <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded">admin/setup-admin.php</code> dari server, lalu login lewat <a href="<?= APP_URL ?>/admin/login.php" class="text-primary hover:underline">/admin/login.php</a>.</p>
            </div>
        <?php elseif ($success): ?>
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8 text-center">
                <div class="w-12 h-12 rounded-xl bg-green-50 dark:bg-green-900/30 text-green-500 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </div>
                <h1 class="font-bold text-gray-900 dark:text-white mb-1">Admin Berhasil Dibuat</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Silakan login dan segera hapus file <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded">admin/setup-admin.php</code> dari server untuk keamanan.</p>
                <a href="<?= APP_URL ?>/admin/login.php" class="inline-block px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700">Ke Halaman Login Admin</a>
            </div>
        <?php elseif (!$keyValid): ?>
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8 text-center">
                <h1 class="font-bold text-gray-900 dark:text-white mb-1">Akses Ditolak</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Tambahkan <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded">?key=ADMIN_SETUP_KEY</code> yang sesuai dengan <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded">config/config.php</code> pada URL.</p>
            </div>
        <?php else: ?>
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8">
                <h1 class="text-xl font-extrabold text-gray-900 dark:text-white mb-1">Buat Akun Admin Pertama</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Form ini hanya bisa dipakai satu kali.</p>

                <?php if (!empty($errors)): ?>
                    <div class="mb-4 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-300 text-sm rounded-xl p-3">
                        <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <?= csrfField() ?>
                    <input type="hidden" name="key" value="<?= e($providedKey) ?>">
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
                        <input type="text" name="name" required class="mt-1 w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" name="email" required class="mt-1 w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <input type="password" name="password" required minlength="8" class="mt-1 w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
                        <input type="password" name="password_confirm" required minlength="8" class="mt-1 w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">Buat Akun Admin</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
