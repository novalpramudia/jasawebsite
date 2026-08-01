<?php
/**
 * admin/pesanan-detail.php
 * Detail satu pesanan untuk admin: ubah status (dicatat di order_status_logs)
 * dan buat invoice untuk pesanan tersebut.
 */
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$admin = currentAdmin();
$pdo = getDB();

$code = trim($_GET['code'] ?? '');
if ($code === '') {
    header('Location: ' . APP_URL . '/admin/pesanan.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, s.name AS service_name, p.package_name
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.id
    LEFT JOIN pricing_packages p ON o.package_id = p.id
    WHERE o.order_code = ? LIMIT 1
");
$stmt->execute([$code]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Pesanan tidak ditemukan.');
    header('Location: ' . APP_URL . '/admin/pesanan.php');
    exit;
}

$validStatuses = ['menunggu', 'diproses', 'revisi', 'selesai', 'dibatalkan'];

// ------------------------------------------------------------
// Proses: Update Status Pesanan
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    if (!verifyCsrf()) {
        setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    } else {
        $newStatus = $_POST['status'] ?? '';
        $note = cleanInput($_POST['note'] ?? '');

        if (!in_array($newStatus, $validStatuses, true)) {
            setFlash('error', 'Status tidak valid.');
        } else {
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$newStatus, $order['id']]);
            $pdo->prepare("INSERT INTO order_status_logs (order_id, status, note) VALUES (?, ?, ?)")
                ->execute([$order['id'], $newStatus, $note !== '' ? $note : null]);
            setFlash('success', 'Status pesanan berhasil diperbarui.');
        }
    }
    header('Location: ' . APP_URL . '/admin/pesanan-detail.php?code=' . urlencode($code));
    exit;
}

// ------------------------------------------------------------
// Proses: Buat Invoice
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_invoice') {
    if (!verifyCsrf()) {
        setFlash('error', 'Sesi tidak valid, silakan coba lagi.');
    } else {
        $amount = (float) str_replace(['.', ','], ['', '.'], $_POST['amount'] ?? '0');
        $tax = (float) str_replace(['.', ','], ['', '.'], $_POST['tax'] ?? '0');
        $dueDate = $_POST['due_date'] ?? null;

        if ($amount <= 0) {
            setFlash('error', 'Jumlah invoice harus lebih dari 0.');
        } else {
            $total = $amount + $tax;
            $invoiceCode = generateInvoiceCode();
            $pdo->prepare("
                INSERT INTO invoices (invoice_code, order_id, user_id, amount, tax, total, due_date)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ")->execute([$invoiceCode, $order['id'], $order['user_id'], $amount, $tax, $total, $dueDate ?: null]);
            setFlash('success', "Invoice $invoiceCode berhasil dibuat.");
        }
    }
    header('Location: ' . APP_URL . '/admin/pesanan-detail.php?code=' . urlencode($code));
    exit;
}

// Ambil ulang data terbaru (setelah kemungkinan update di atas pada request sebelumnya)
$stmt->execute([$code]);
$order = $stmt->fetch();

// Riwayat status
$logStmt = $pdo->prepare("SELECT * FROM order_status_logs WHERE order_id = ? ORDER BY created_at DESC");
$logStmt->execute([$order['id']]);
$logs = $logStmt->fetchAll();

// Invoice terkait (jika sudah ada)
$invStmt = $pdo->prepare("SELECT * FROM invoices WHERE order_id = ? ORDER BY id DESC");
$invStmt->execute([$order['id']]);
$invoices = $invStmt->fetchAll();

$pageTitle = 'Kelola Pesanan ' . $order['order_code'] . ' - ' . APP_NAME;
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

                <div class="flex-1 space-y-6 min-w-0">
                    <div class="flex items-center gap-3">
                        <a href="<?= APP_URL ?>/admin/pesanan.php" class="text-gray-400 hover:text-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </a>
                        <h1 class="text-xl font-extrabold text-gray-900 dark:text-white"><?= e($order['order_code']) ?></h1>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize <?= statusBadgeClass($order['status']) ?>"><?= e($order['status']) ?></span>
                    </div>

                    <div class="grid lg:grid-cols-3 gap-6">
                        <!-- Kolom kiri: detail pesanan -->
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                                <h2 class="font-bold text-gray-900 dark:text-white mb-4">Detail Pesanan</h2>
                                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                                    <div><dt class="text-gray-400">Nama Pemesan</dt><dd class="font-medium"><?= e($order['full_name']) ?></dd></div>
                                    <div><dt class="text-gray-400">Email</dt><dd class="font-medium"><?= e($order['email']) ?></dd></div>
                                    <div><dt class="text-gray-400">WhatsApp</dt><dd class="font-medium"><?= e($order['whatsapp']) ?></dd></div>
                                    <div><dt class="text-gray-400">Jenis Layanan</dt><dd class="font-medium"><?= e($order['service_name'] ?? '-') ?></dd></div>
                                    <div><dt class="text-gray-400">Paket</dt><dd class="font-medium"><?= e($order['package_name'] ?? '-') ?></dd></div>
                                    <div><dt class="text-gray-400">Total Harga</dt><dd class="font-semibold text-primary"><?= formatRupiah($order['total_price']) ?></dd></div>
                                    <div class="sm:col-span-2"><dt class="text-gray-400">Deskripsi Kebutuhan</dt><dd class="font-medium whitespace-pre-line"><?= e($order['requirement']) ?></dd></div>
                                    <?php if ($order['attachment_file']): ?>
                                    <div class="sm:col-span-2">
                                        <dt class="text-gray-400">File Lampiran</dt>
                                        <dd><a href="<?= UPLOAD_URL . e($order['attachment_file']) ?>" target="_blank" class="text-primary font-medium hover:underline">Lihat / Download File</a></dd>
                                    </div>
                                    <?php endif; ?>
                                </dl>
                            </div>

                            <!-- Riwayat Status -->
                            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                                <h2 class="font-bold text-gray-900 dark:text-white mb-4">Riwayat Status</h2>
                                <?php if (empty($logs)): ?>
                                    <p class="text-sm text-gray-400">Belum ada perubahan status tercatat.</p>
                                <?php else: ?>
                                    <ul class="space-y-3">
                                        <?php foreach ($logs as $log): ?>
                                            <li class="flex items-start gap-3 text-sm">
                                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full capitalize mt-0.5 <?= statusBadgeClass($log['status']) ?>"><?= e($log['status']) ?></span>
                                                <div class="flex-1">
                                                    <?php if ($log['note']): ?><p class="text-gray-600 dark:text-gray-300"><?= e($log['note']) ?></p><?php endif; ?>
                                                    <p class="text-xs text-gray-400"><?= formatTanggal($log['created_at']) ?></p>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Kolom kanan: aksi admin -->
                        <div class="space-y-6">
                            <!-- Ubah Status -->
                            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                                <h2 class="font-bold text-gray-900 dark:text-white mb-4">Ubah Status</h2>
                                <form method="POST" class="space-y-3">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <select name="status" required class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        <?php foreach ($validStatuses as $s): ?>
                                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <textarea name="note" rows="2" placeholder="Catatan (opsional)..." class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                                    <button type="submit" class="w-full py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors">Simpan Status</button>
                                </form>
                            </div>

                            <!-- Invoice -->
                            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                                <h2 class="font-bold text-gray-900 dark:text-white mb-4">Invoice</h2>

                                <?php if (!empty($invoices)): ?>
                                    <ul class="space-y-2 mb-4">
                                        <?php foreach ($invoices as $inv): ?>
                                            <li class="flex items-center justify-between text-sm border border-gray-100 dark:border-gray-800 rounded-xl px-3 py-2.5">
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white"><?= e($inv['invoice_code']) ?></p>
                                                    <p class="text-xs text-gray-400"><?= formatRupiah($inv['total']) ?></p>
                                                </div>
                                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full capitalize
                                                    <?= $inv['payment_status'] === 'paid' ? 'bg-green-100 text-green-700' : ($inv['payment_status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                                    <?= e($inv['payment_status']) ?>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <a href="<?= APP_URL ?>/admin/invoices.php" class="text-sm text-primary font-medium hover:underline">Kelola pembayaran di halaman Invoice →</a>
                                <?php else: ?>
                                    <form method="POST" class="space-y-3">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="create_invoice">
                                        <div>
                                            <label class="text-xs text-gray-400">Jumlah (Rp)</label>
                                            <input type="text" name="amount" required value="<?= (int) $order['total_price'] ?>"
                                                   class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-400">Pajak (Rp, opsional)</label>
                                            <input type="text" name="tax" value="0"
                                                   class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-400">Jatuh Tempo (opsional)</label>
                                            <input type="date" name="due_date"
                                                   class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        </div>
                                        <button type="submit" class="w-full py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors">Buat Invoice</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
