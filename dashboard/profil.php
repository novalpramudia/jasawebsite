<?php
/**
 * dashboard/profil.php - Halaman profil pengguna (lihat & ubah)
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = currentUser();
$pageTitle = 'Profil Saya - ' . APP_NAME;

// ---------------------------------------------------------
// Proses update profil (form di halaman ini sendiri)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    if (!verifyCsrf()) {
        setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    } else {
        $name  = cleanInput($_POST['name'] ?? '');
        $phone = cleanInput($_POST['phone'] ?? '');

        if (!$name) {
            setFlash('error', 'Nama tidak boleh kosong.');
        } else {
            $stmt = getDB()->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $user['id']]);
            setFlash('success', 'Profil berhasil diperbarui.');
        }
    }
    header('Location: ' . APP_URL . '/dashboard/profil.php');
    exit;
}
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

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-8">Profil Saya</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <?php include __DIR__ . '/../components/dashboard-sidebar.php'; ?>

                <div class="flex-1 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6 sm:p-8">
                    <div class="flex items-center gap-4 mb-8">
                        <span class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold">
                            <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                        </span>
                        <div>
                            <h2 class="font-bold text-lg text-gray-900 dark:text-white"><?= e($user['name']) ?></h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= e($user['email']) ?></p>
                            <span class="inline-block mt-1 text-xs font-medium px-2 py-0.5 rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary capitalize">
                                <?= e(str_replace('_', ' ', $user['provider'])) ?>
                            </span>
                        </div>
                    </div>

                    <form method="POST" class="space-y-5 max-w-lg">
                        <?= csrfField() ?>
                        <input type="hidden" name="update_profile" value="1">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" value="<?= e($user['name']) ?>" required
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                            <input type="email" value="<?= e($user['email']) ?>" disabled
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800/50 text-gray-500 cursor-not-allowed">
                            <p class="text-xs text-gray-400 mt-1">Email tidak dapat diubah.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
