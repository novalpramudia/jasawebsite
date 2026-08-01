<?php
/**
 * harga.php - Daftar harga seluruh layanan
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Harga - ' . APP_NAME;
$pageDescription = 'Daftar harga paket pembuatan website JasaWeb yang transparan dan sesuai kebutuhan.';

$services = getDB()->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price_start ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>

    <section class="bg-gray-50 dark:bg-gray-900/40 py-16 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Harga</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Harga Transparan, Tanpa Biaya Tersembunyi</h1>
            <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Pilih layanan sesuai kebutuhan Anda. Semua harga dapat disesuaikan lebih lanjut lewat konsultasi.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($services as $i => $service): ?>
                <div class="reveal card-hover rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 flex flex-col" style="transition-delay: <?= ($i % 3) * 80 ?>ms">
                    <h3 class="font-bold text-gray-900 dark:text-white text-lg"><?= e($service['name']) ?></h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex-1"><?= e($service['short_desc']) ?></p>
                    <p class="mt-5 text-3xl font-extrabold text-primary">
                        <?= formatRupiah($service['price_start']) ?>
                        <span class="text-sm font-normal text-gray-400">/ mulai dari</span>
                    </p>
                    <a href="<?= APP_URL ?>/layanan-detail.php?slug=<?= e($service['slug']) ?>"
                       class="mt-6 text-center py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-semibold hover:border-primary hover:text-primary transition-colors">
                        Lihat Detail Paket
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-16 rounded-2xl bg-primary-50 dark:bg-primary-900/20 p-8 text-center">
                <h3 class="font-bold text-gray-900 dark:text-white text-xl">Butuh kebutuhan khusus di luar paket standar?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Konsultasikan kebutuhan Website Custom Anda dengan tim kami secara gratis.</p>
                <a href="<?= APP_URL ?>/kontak.php" class="inline-block mt-5 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">Konsultasi Gratis</a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
