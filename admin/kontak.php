<?php
/**
 * admin/kontak.php
 * Daftar pesan masuk dari form kontak publik.
 */
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$admin = currentAdmin();
$pdo = getDB();

// Tandai sebagai sudah dibaca saat admin membuka detail pesan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mark_read') {
    if (verifyCsrf()) {
        $id = (int) ($_POST['id'] ?? 0);
        $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([$id]);
    }
    header('Location: ' . APP_URL . '/admin/kontak.php');
    exit;
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY is_read ASC, created_at DESC")->fetchAll();

$pageTitle = 'Pesan Kontak - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/../components/admin-navbar.php'; ?>

    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">
                <?php include __DIR__ . '/../components/admin-sidebar.php'; ?>

                <div class="flex-1 space-y-4 min-w-0">
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Pesan Kontak</h1>

                    <?php if (empty($contacts)): ?>
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-10 text-center text-gray-400">
                            Belum ada pesan masuk.
                        </div>
                    <?php endif; ?>

                    <?php foreach ($contacts as $c): ?>
                        <div class="bg-white dark:bg-gray-900 border rounded-2xl p-5 <?= $c['is_read'] ? 'border-gray-100 dark:border-gray-800' : 'border-primary-200 dark:border-primary-900 bg-primary-50/30 dark:bg-primary-900/10' ?>">
                            <div class="flex items-start justify-between gap-4 flex-wrap">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        <?= e($c['name']) ?>
                                        <?php if (!$c['is_read']): ?><span class="ml-2 text-xs font-semibold text-primary bg-primary-50 dark:bg-primary-900/30 px-2 py-0.5 rounded-full">Baru</span><?php endif; ?>
                                    </p>
                                    <p class="text-xs text-gray-400"><?= e($c['email']) ?> · <?= formatTanggal($c['created_at']) ?></p>
                                    <?php if ($c['subject']): ?><p class="text-sm font-medium text-gray-700 dark:text-gray-300 mt-2"><?= e($c['subject']) ?></p><?php endif; ?>
                                </div>
                                <?php if (!$c['is_read']): ?>
                                <form method="POST">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-500 hover:border-primary hover:text-primary">Tandai Dibaca</button>
                                </form>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-3 whitespace-pre-line"><?= e($c['message']) ?></p>
                            <a href="mailto:<?= e($c['email']) ?>" class="inline-block mt-3 text-xs font-semibold text-primary hover:underline">Balas via Email →</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
