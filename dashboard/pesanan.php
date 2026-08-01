<?php
/**
 * dashboard/pesanan.php - Daftar seluruh pesanan milik pengguna
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = currentUser();
$pageTitle = 'Pesanan Saya - ' . APP_NAME;

$stmt = getDB()->prepare("
    SELECT o.*, s.name AS service_name
    FROM orders o LEFT JOIN services s ON o.service_id = s.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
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
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Pesanan Saya</h1>
                <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="px-4 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors">
                    + Pesanan Baru
                </a>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <?php include __DIR__ . '/../components/dashboard-sidebar.php'; ?>

                <div class="flex-1">
                    <?php if (!$orders): ?>
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-12 text-center">
                            <p class="text-gray-500 dark:text-gray-400">Anda belum memiliki pesanan.</p>
                            <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="inline-block mt-4 px-6 py-2.5 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                                Buat Pesanan Pertama Anda
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($orders as $order): ?>
                            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-bold text-gray-900 dark:text-white"><?= e($order['order_code']) ?></p>
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= statusBadgeClass($order['status']) ?> capitalize">
                                            <?= e($order['status']) ?>
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= e($order['service_name']) ?></p>
                                    <p class="text-xs text-gray-400 mt-1">Dibuat pada <?= formatTanggal($order['created_at']) ?></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <p class="font-semibold text-primary"><?= formatRupiah($order['total_price']) ?></p>
                                    <a href="<?= APP_URL ?>/dashboard/status-pesanan.php?code=<?= e($order['order_code']) ?>"
                                       class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-600 dark:text-gray-300 hover:border-primary hover:text-primary transition-colors">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
