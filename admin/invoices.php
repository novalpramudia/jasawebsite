<?php
/**
 * admin/invoices.php
 * Daftar semua invoice + aksi tandai lunas/batal.
 */
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$admin = currentAdmin();
$pdo = getDB();

// ------------------------------------------------------------
// Proses: Update Status Pembayaran
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_payment') {
    if (!verifyCsrf()) {
        setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    } else {
        $invoiceId = (int) ($_POST['invoice_id'] ?? 0);
        $newStatus = $_POST['payment_status'] ?? '';
        $method = cleanInput($_POST['payment_method'] ?? '');

        if (!in_array($newStatus, ['unpaid', 'paid', 'cancelled'], true)) {
            setFlash('error', 'Status pembayaran tidak valid.');
        } else {
            if ($newStatus === 'paid') {
                $pdo->prepare("UPDATE invoices SET payment_status = ?, payment_method = ?, paid_at = NOW() WHERE id = ?")
                    ->execute([$newStatus, $method ?: null, $invoiceId]);
            } else {
                $pdo->prepare("UPDATE invoices SET payment_status = ?, paid_at = NULL WHERE id = ?")
                    ->execute([$newStatus, $invoiceId]);
            }
            setFlash('success', 'Status pembayaran invoice diperbarui.');
        }
    }
    header('Location: ' . APP_URL . '/admin/invoices.php');
    exit;
}

$statusFilter = $_GET['status'] ?? '';
$validStatuses = ['unpaid', 'paid', 'cancelled'];

$where = '';
$params = [];
if (in_array($statusFilter, $validStatuses, true)) {
    $where = 'WHERE i.payment_status = ?';
    $params[] = $statusFilter;
}

$stmt = $pdo->prepare("
    SELECT i.*, o.order_code, o.full_name, o.email
    FROM invoices i JOIN orders o ON i.order_id = o.id
    $where
    ORDER BY i.created_at DESC
");
$stmt->execute($params);
$invoices = $stmt->fetchAll();

$pageTitle = 'Kelola Invoice - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/../components/admin-navbar.php'; ?>
    <?php include __DIR__ . '/../components/alert.php'; ?>

    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">
                <?php include __DIR__ . '/../components/admin-sidebar.php'; ?>

                <div class="flex-1 space-y-5 min-w-0">
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Kelola Invoice</h1>

                    <!-- Filter -->
                    <div class="flex gap-2 flex-wrap">
                        <a href="<?= APP_URL ?>/admin/invoices.php" class="px-4 py-2 rounded-lg text-sm font-medium <?= $statusFilter === '' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300' ?>">Semua</a>
                        <?php foreach ($validStatuses as $s): ?>
                            <a href="<?= APP_URL ?>/admin/invoices.php?status=<?= $s ?>" class="px-4 py-2 rounded-lg text-sm font-medium capitalize <?= $statusFilter === $s ? 'bg-primary text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300' ?>"><?= $s ?></a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Tabel Invoice -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                        <th class="px-5 py-3 font-medium">Invoice</th>
                                        <th class="px-5 py-3 font-medium">Pesanan</th>
                                        <th class="px-5 py-3 font-medium">Pelanggan</th>
                                        <th class="px-5 py-3 font-medium">Total</th>
                                        <th class="px-5 py-3 font-medium">Status</th>
                                        <th class="px-5 py-3 font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($invoices)): ?>
                                        <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada invoice.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($invoices as $inv): ?>
                                        <tr class="border-b border-gray-50 dark:border-gray-800/50 last:border-0">
                                            <td class="px-5 py-3 font-medium text-gray-900 dark:text-white whitespace-nowrap"><?= e($inv['invoice_code']) ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap"><?= e($inv['order_code']) ?></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300">
                                                <?= e($inv['full_name']) ?>
                                                <p class="text-xs text-gray-400"><?= e($inv['email']) ?></p>
                                            </td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap"><?= formatRupiah($inv['total']) ?></td>
                                            <td class="px-5 py-3">
                                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize
                                                    <?= $inv['payment_status'] === 'paid' ? 'bg-green-100 text-green-700' : ($inv['payment_status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                                    <?= e($inv['payment_status']) ?>
                                                </span>
                                            </td>
                                            <td class="px-5 py-3">
                                                <?php if ($inv['payment_status'] === 'unpaid'): ?>
                                                    <form method="POST" class="flex items-center gap-2">
                                                        <?= csrfField() ?>
                                                        <input type="hidden" name="action" value="update_payment">
                                                        <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
                                                        <select name="payment_method" class="text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-2 py-1.5">
                                                            <option value="Transfer Bank">Transfer Bank</option>
                                                            <option value="QRIS">QRIS</option>
                                                            <option value="E-Wallet">E-Wallet</option>
                                                            <option value="Tunai">Tunai</option>
                                                        </select>
                                                        <button type="submit" name="payment_status" value="paid" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 whitespace-nowrap">Tandai Lunas</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-xs text-gray-400">
                                                        <?= $inv['paid_at'] ? 'Dibayar ' . formatTanggal($inv['paid_at']) : '-' ?>
                                                    </span>
                                                <?php endif; ?>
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
