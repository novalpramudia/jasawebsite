<?php
/**
 * dashboard/invoice.php
 * Menampilkan invoice pesanan. Bisa dicetak/disimpan sebagai PDF via window.print().
 * Akses via ?code=INV-XXXXXXXX-0001
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = currentUser();
$code = trim($_GET['code'] ?? '');

if ($code === '') {
    header('Location: ' . APP_URL . '/dashboard/pesanan.php');
    exit;
}

// Ambil invoice + order, pastikan invoice milik user yang login (mencegah IDOR)
$stmt = getDB()->prepare("
    SELECT i.*, o.order_code, o.full_name, o.email, o.whatsapp, o.package_id, o.user_id,
           s.name AS service_name, p.package_name
    FROM invoices i
    JOIN orders o ON i.order_id = o.id
    LEFT JOIN services s ON o.service_id = s.id
    LEFT JOIN pricing_packages p ON o.package_id = p.id
    WHERE i.invoice_code = ? AND o.user_id = ?
    LIMIT 1
");
$stmt->execute([$code, $user['id']]);
$invoice = $stmt->fetch();

if (!$invoice) {
    setFlash('error', 'Invoice tidak ditemukan.');
    header('Location: ' . APP_URL . '/dashboard/pesanan.php');
    exit;
}

$pageTitle = 'Invoice ' . $invoice['invoice_code'] . ' - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
    <style>
        /* Sembunyikan elemen non-invoice saat dicetak / disimpan sebagai PDF */
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .invoice-box { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/../components/loader.php'; ?>
    <div class="no-print"><?php include __DIR__ . '/../components/navbar.php'; ?></div>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-6 no-print">
                <a href="<?= APP_URL ?>/dashboard/status-pesanan.php?code=<?= e($invoice['order_code']) ?>" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    Kembali ke Status Pesanan
                </a>
                <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-700 transition-colors inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Download / Cetak PDF
                </button>
            </div>

            <div class="invoice-box bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8 sm:p-10">
                <!-- Header Invoice -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-8 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-white font-extrabold">J</div>
                            <span class="text-lg font-extrabold text-gray-900 dark:text-white">Jasa<span class="text-primary">Web</span></span>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">JasaWeb Digital Solutions</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">support@jasaweb.id</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">INVOICE</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400"><?= e($invoice['invoice_code']) ?></p>
                        <span class="inline-block mt-2 text-xs font-semibold px-3 py-1 rounded-full capitalize
                            <?= $invoice['payment_status'] === 'paid' ? 'bg-green-100 text-green-700' : ($invoice['payment_status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                            <?= e($invoice['payment_status']) ?>
                        </span>
                    </div>
                </div>

                <!-- Info Tagihan -->
                <div class="grid sm:grid-cols-2 gap-6 py-8 border-b border-gray-100 dark:border-gray-800 text-sm">
                    <div>
                        <p class="text-gray-400 mb-1">Ditagihkan kepada</p>
                        <p class="font-semibold text-gray-900 dark:text-white"><?= e($invoice['full_name']) ?></p>
                        <p class="text-gray-500 dark:text-gray-400"><?= e($invoice['email']) ?></p>
                        <p class="text-gray-500 dark:text-gray-400"><?= e($invoice['whatsapp']) ?></p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-gray-400 mb-1">Kode Pesanan</p>
                        <p class="font-semibold text-gray-900 dark:text-white"><?= e($invoice['order_code']) ?></p>
                        <p class="text-gray-400 mt-3 mb-1">Tanggal Terbit</p>
                        <p class="font-medium text-gray-700 dark:text-gray-300"><?= formatTanggal($invoice['created_at']) ?></p>
                        <?php if ($invoice['due_date']): ?>
                        <p class="text-gray-400 mt-3 mb-1">Jatuh Tempo</p>
                        <p class="font-medium text-gray-700 dark:text-gray-300"><?= formatTanggal($invoice['due_date']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Rincian Item -->
                <div class="py-8">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                <th class="pb-3 font-medium">Deskripsi</th>
                                <th class="pb-3 font-medium text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-4">
                                    <p class="font-medium text-gray-900 dark:text-white"><?= e($invoice['service_name'] ?? 'Layanan Pembuatan Website') ?></p>
                                    <?php if ($invoice['package_name']): ?>
                                        <p class="text-gray-400 text-xs mt-0.5">Paket <?= e($invoice['package_name']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 text-right font-medium text-gray-800 dark:text-gray-200"><?= formatRupiah($invoice['amount']) ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="flex justify-end mt-4">
                        <div class="w-full sm:w-64 space-y-2 text-sm">
                            <div class="flex justify-between text-gray-500 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span><?= formatRupiah($invoice['amount']) ?></span>
                            </div>
                            <div class="flex justify-between text-gray-500 dark:text-gray-400">
                                <span>Pajak</span>
                                <span><?= formatRupiah($invoice['tax']) ?></span>
                            </div>
                            <div class="flex justify-between font-bold text-gray-900 dark:text-white text-base pt-2 border-t border-gray-100 dark:border-gray-800">
                                <span>Total</span>
                                <span class="text-primary"><?= formatRupiah($invoice['total']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 dark:border-gray-800 text-xs text-gray-400 text-center">
                    Terima kasih telah menggunakan layanan JasaWeb. Invoice ini dibuat secara otomatis oleh sistem.
                </div>
            </div>
        </div>
    </section>

    <div class="no-print"><?php include __DIR__ . '/../components/footer.php'; ?></div>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
