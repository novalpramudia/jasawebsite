<?php
/**
 * admin/pesanan.php
 * Daftar seluruh pesanan, bisa difilter berdasarkan status & dicari.
 */
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$admin = currentAdmin();
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');
$validStatuses = ['menunggu', 'diproses', 'revisi', 'selesai', 'dibatalkan'];

$where = [];
$params = [];

if (in_array($statusFilter, $validStatuses, true)) {
    $where[] = 'o.status = ?';
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where[] = '(o.order_code LIKE ? OR o.full_name LIKE ? OR o.email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("
    SELECT o.*, s.name AS service_name
    FROM orders o LEFT JOIN services s ON o.service_id = s.id
    $whereSql
    ORDER BY o.created_at DESC
");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Kelola Pesanan - ' . APP_NAME;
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

                <div class="flex-1 space-y-5 min-w-0">
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Kelola Pesanan</h1>

                    <!-- Filter & Pencarian -->
                    <form method="GET" class="flex flex-col sm:flex-row gap-3 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-4">
                        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari kode / nama / email..."
                               class="flex-1 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                        <select name="status" class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Semua Status</option>
                            <?php foreach ($validStatuses as $s): ?>
                                <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors">Filter</button>
                        <?php if ($statusFilter || $search): ?>
                            <a href="<?= APP_URL ?>/admin/pesanan.php" class="px-5 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-600 dark:text-gray-300 hover:border-primary hover:text-primary transition-colors text-center">Reset</a>
                        <?php endif; ?>
                    </form>

                    <!-- Tabel Pesanan -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                        <th class="px-5 py-3 font-medium">Kode</th>
                                        <th class="px-5 py-3 font-medium">Pemesan</th>
                                        <th class="px-5 py-3 font-medium">Layanan</th>
                                        <th class="px-5 py-3 font-medium">Harga</th>
                                        <th class="px-5 py-3 font-medium">Tanggal</th>
                                        <th class="px-5 py-3 font-medium">Status</th>
                                        <th class="px-5 py-3 font-medium"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($orders)): ?>
                                        <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">Tidak ada pesanan yang cocok.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($orders as $o): ?>
                                        <tr class="border-b border-gray-50 dark:border-gray-800/50 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                            <td class="px-5 py-3 font-medium text-gray-900 dark:text-white whitespace-nowrap"><?= e($o['order_code']) ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300">
                                                <?= e($o['full_name']) ?>
                                                <p class="text-xs text-gray-400"><?= e($o['email']) ?></p>
                                            </td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300"><?= e($o['service_name'] ?? '-') ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap"><?= formatRupiah($o['total_price']) ?></td>
                                            <td class="px-5 py-3 text-gray-400 whitespace-nowrap"><?= formatTanggal($o['created_at']) ?></td>
                                            <td class="px-5 py-3">
                                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize <?= statusBadgeClass($o['status']) ?>"><?= e($o['status']) ?></span>
                                            </td>
                                            <td class="px-5 py-3 text-right">
                                                <a href="<?= APP_URL ?>/admin/pesanan-detail.php?code=<?= e($o['order_code']) ?>" class="text-primary text-xs font-semibold hover:underline whitespace-nowrap">Kelola →</a>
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
