<?php
/**
 * admin/index.php
 * Dashboard utama admin: ringkasan statistik & pesanan terbaru.
 */
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$admin = currentAdmin();
$pdo = getDB();

// Statistik ringkas
$totalOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'menunggu'")->fetchColumn();
$processingOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('diproses','revisi')")->fetchColumn();
$doneOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'selesai'")->fetchColumn();

$revenueThisMonth = (float) $pdo->query("
    SELECT COALESCE(SUM(total), 0) FROM invoices
    WHERE payment_status = 'paid' AND MONTH(paid_at) = MONTH(CURRENT_DATE()) AND YEAR(paid_at) = YEAR(CURRENT_DATE())
")->fetchColumn();

$unpaidInvoices = (int) $pdo->query("SELECT COUNT(*) FROM invoices WHERE payment_status = 'unpaid'")->fetchColumn();
$unreadContacts = (int) $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();

// 8 pesanan terbaru
$recentOrders = $pdo->query("
    SELECT o.*, s.name AS service_name
    FROM orders o LEFT JOIN services s ON o.service_id = s.id
    ORDER BY o.created_at DESC LIMIT 8
")->fetchAll();

$pageTitle = 'Dashboard Admin - ' . APP_NAME;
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

                <div class="flex-1 space-y-6 min-w-0">
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Dashboard</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Ringkasan aktivitas JasaWeb hari ini.</p>
                    </div>

                    <!-- Kartu Statistik -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                            <p class="text-xs text-gray-400 mb-1">Total Pesanan</p>
                            <p class="text-2xl font-extrabold text-gray-900 dark:text-white"><?= $totalOrders ?></p>
                        </div>
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                            <p class="text-xs text-gray-400 mb-1">Menunggu Konfirmasi</p>
                            <p class="text-2xl font-extrabold text-yellow-500"><?= $pendingOrders ?></p>
                        </div>
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                            <p class="text-xs text-gray-400 mb-1">Sedang Diproses</p>
                            <p class="text-2xl font-extrabold text-blue-500"><?= $processingOrders ?></p>
                        </div>
                        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                            <p class="text-xs text-gray-400 mb-1">Selesai</p>
                            <p class="text-2xl font-extrabold text-green-500"><?= $doneOrders ?></p>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="bg-primary rounded-2xl p-5 text-white">
                            <p class="text-xs text-primary-100 mb-1">Pendapatan Bulan Ini (Lunas)</p>
                            <p class="text-xl font-extrabold"><?= formatRupiah($revenueThisMonth) ?></p>
                        </div>
                        <a href="<?= APP_URL ?>/admin/invoices.php" class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5 hover:border-primary transition-colors">
                            <p class="text-xs text-gray-400 mb-1">Invoice Belum Dibayar</p>
                            <p class="text-xl font-extrabold text-gray-900 dark:text-white"><?= $unpaidInvoices ?></p>
                        </a>
                        <a href="<?= APP_URL ?>/admin/kontak.php" class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5 hover:border-primary transition-colors">
                            <p class="text-xs text-gray-400 mb-1">Pesan Kontak Belum Dibaca</p>
                            <p class="text-xl font-extrabold text-gray-900 dark:text-white"><?= $unreadContacts ?></p>
                        </a>
                    </div>

                    <!-- Pesanan Terbaru -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-gray-800">
                            <h2 class="font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h2>
                            <a href="<?= APP_URL ?>/admin/pesanan.php" class="text-sm text-primary font-medium hover:underline">Lihat Semua</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                        <th class="px-5 py-3 font-medium">Kode</th>
                                        <th class="px-5 py-3 font-medium">Pemesan</th>
                                        <th class="px-5 py-3 font-medium">Layanan</th>
                                        <th class="px-5 py-3 font-medium">Status</th>
                                        <th class="px-5 py-3 font-medium"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recentOrders)): ?>
                                        <tr><td colspan="5" class="px-5 py-6 text-center text-gray-400">Belum ada pesanan.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($recentOrders as $o): ?>
                                        <tr class="border-b border-gray-50 dark:border-gray-800/50 last:border-0">
                                            <td class="px-5 py-3 font-medium text-gray-900 dark:text-white whitespace-nowrap"><?= e($o['order_code']) ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300"><?= e($o['full_name']) ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300"><?= e($o['service_name'] ?? '-') ?></td>
                                            <td class="px-5 py-3">
                                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize <?= statusBadgeClass($o['status']) ?>"><?= e($o['status']) ?></span>
                                            </td>
                                            <td class="px-5 py-3 text-right">
                                                <a href="<?= APP_URL ?>/admin/pesanan-detail.php?code=<?= e($o['order_code']) ?>" class="text-primary text-xs font-semibold hover:underline">Kelola</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
