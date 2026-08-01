<?php
/**
 * dashboard/status-pesanan.php
 * Menampilkan detail & timeline status sebuah pesanan milik pengguna yang login.
 * Akses via ?code=JW-XXXXXXXX-0001
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = currentUser();
$code = trim($_GET['code'] ?? '');

if ($code === '') {
    header('Location: ' . APP_URL . '/dashboard/pesanan.php');
    exit;
}

// Ambil pesanan HANYA milik user yang sedang login (mencegah IDOR)
$stmt = getDB()->prepare("
    SELECT o.*, s.name AS service_name
    FROM orders o LEFT JOIN services s ON o.service_id = s.id
    WHERE o.order_code = ? AND o.user_id = ?
    LIMIT 1
");
$stmt->execute([$code, $user['id']]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Pesanan tidak ditemukan.');
    header('Location: ' . APP_URL . '/dashboard/pesanan.php');
    exit;
}

// Cek apakah invoice sudah tersedia untuk pesanan ini
$invStmt = getDB()->prepare("SELECT invoice_code FROM invoices WHERE order_id = ? LIMIT 1");
$invStmt->execute([$order['id']]);
$invoice = $invStmt->fetch();

// Urutan tahapan status untuk timeline
$steps = ['menunggu' => 'Menunggu Konfirmasi', 'diproses' => 'Diproses', 'revisi' => 'Revisi', 'selesai' => 'Selesai'];
$stepKeys = array_keys($steps);
$currentIndex = array_search($order['status'], $stepKeys, true);
$isCancelled = $order['status'] === 'dibatalkan';

$pageTitle = 'Status Pesanan - ' . APP_NAME;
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
            <div class="flex items-center gap-3 mb-8">
                <a href="<?= APP_URL ?>/dashboard/pesanan.php" class="text-gray-400 hover:text-primary transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </a>
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Status Pesanan</h1>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <?php include __DIR__ . '/../components/dashboard-sidebar.php'; ?>

                <div class="flex-1 space-y-6">
                    <!-- Ringkasan Pesanan -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-400">Kode Pesanan</p>
                                <p class="text-xl font-bold text-gray-900 dark:text-white"><?= e($order['order_code']) ?></p>
                            </div>
                            <span class="text-xs font-semibold px-3 py-1.5 rounded-full <?= statusBadgeClass($order['status']) ?> capitalize w-fit">
                                <?= e($order['status']) ?>
                            </span>
                        </div>

                        <!-- Timeline -->
                        <?php if (!$isCancelled): ?>
                        <div class="flex items-center justify-between relative mb-2">
                            <?php foreach ($stepKeys as $i => $key): ?>
                                <div class="flex-1 flex flex-col items-center relative z-10">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border-2
                                        <?= $i <= $currentIndex ? 'bg-primary border-primary text-white' : 'bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-400' ?>">
                                        <?php if ($i < $currentIndex): ?>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        <?php else: ?>
                                            <?= $i + 1 ?>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] sm:text-xs mt-2 text-center font-medium <?= $i <= $currentIndex ? 'text-primary' : 'text-gray-400' ?>"><?= $steps[$key] ?></p>
                                </div>
                                <?php if ($i < count($stepKeys) - 1): ?>
                                    <div class="flex-1 h-0.5 -mx-2 mt-[-20px] <?= $i < $currentIndex ? 'bg-primary' : 'bg-gray-200 dark:bg-gray-700' ?>"></div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-300 px-4 py-3 rounded-xl text-sm">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            Pesanan ini telah dibatalkan.
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6">
                        <h2 class="font-bold text-gray-900 dark:text-white mb-4">Detail Pesanan</h2>
                        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-400">Jenis Layanan</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200"><?= e($order['service_name'] ?? '-') ?></dd>
                            </div>
                            <div>
                                <dt class="text-gray-400">Nama Pemesan</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200"><?= e($order['full_name']) ?></dd>
                            </div>
                            <div>
                                <dt class="text-gray-400">Email</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200"><?= e($order['email']) ?></dd>
                            </div>
                            <div>
                                <dt class="text-gray-400">Nomor WhatsApp</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200"><?= e($order['whatsapp']) ?></dd>
                            </div>
                            <div>
                                <dt class="text-gray-400">Total Harga</dt>
                                <dd class="font-semibold text-primary"><?= formatRupiah($order['total_price']) ?></dd>
                            </div>
                            <div>
                                <dt class="text-gray-400">Tanggal Pesan</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200"><?= formatTanggal($order['created_at']) ?></dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-gray-400">Deskripsi Kebutuhan</dt>
                                <dd class="font-medium text-gray-800 dark:text-gray-200 whitespace-pre-line"><?= e($order['requirement']) ?></dd>
                            </div>
                            <?php if ($order['attachment_file']): ?>
                            <div class="sm:col-span-2">
                                <dt class="text-gray-400">File Lampiran</dt>
                                <dd>
                                    <a href="<?= UPLOAD_URL . e($order['attachment_file']) ?>" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-primary font-medium hover:underline">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H6a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        Lihat File
                                    </a>
                                </dd>
                            </div>
                            <?php endif; ?>
                        </dl>
                    </div>

                    <!-- Invoice -->
                    <?php if ($invoice): ?>
                    <div class="bg-primary-50 dark:bg-primary-900/20 border border-primary-100 dark:border-primary-900 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="font-bold text-gray-900 dark:text-white">Invoice Tersedia</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kode Invoice: <?= e($invoice['invoice_code']) ?></p>
                        </div>
                        <a href="<?= APP_URL ?>/dashboard/invoice.php?code=<?= e($invoice['invoice_code']) ?>"
                           class="px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors text-center">
                            Lihat / Download Invoice
                        </a>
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
