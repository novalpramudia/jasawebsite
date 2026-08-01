<?php
/**
 * 404.php - Halaman Not Found
 */
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/config/config.php';
}
http_response_code(404);
$pageTitle = 'Halaman Tidak Ditemukan - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>

    <section class="min-h-[70vh] flex items-center justify-center px-4">
        <div class="text-center max-w-md">
            <p class="text-8xl font-extrabold text-primary">404</p>
            <h1 class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">Halaman Tidak Ditemukan</h1>
            <p class="mt-3 text-gray-500 dark:text-gray-400">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
            <a href="<?= APP_URL ?>/index.php" class="inline-block mt-8 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
