<?php
/**
 * layanan.php - Daftar seluruh layanan
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Layanan Kami - ' . APP_NAME;
$pageDescription = 'Jelajahi berbagai jenis layanan pembuatan website yang kami tawarkan, mulai dari Company Profile hingga Website Custom.';

$services = getDB()->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-900/40 py-16 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Layanan</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Layanan Pembuatan Website</h1>
            <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Pilih jenis layanan yang paling sesuai dengan kebutuhan bisnis atau institusi Anda.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($services as $i => $service): ?>
                <div class="reveal card-hover group rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 overflow-hidden flex flex-col" style="transition-delay: <?= ($i % 3) * 80 ?>ms">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center mb-5 group-hover:bg-primary group-hover:text-white text-primary transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-lg"><?= e($service['name']) ?></h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 flex-1"><?= e($service['short_desc']) ?></p>
                        <p class="mt-4 text-sm font-semibold text-primary">Mulai dari <?= formatRupiah($service['price_start']) ?></p>
                    </div>
                    <a href="<?= APP_URL ?>/layanan-detail.php?slug=<?= e($service['slug']) ?>"
                       class="block text-center py-3 border-t border-gray-100 dark:border-gray-800 text-sm font-semibold text-primary hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors">
                        Lihat Detail &rarr;
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
