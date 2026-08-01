<?php
/**
 * faq.php - Pertanyaan yang sering diajukan
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'FAQ - ' . APP_NAME;
$pageDescription = 'Temukan jawaban atas pertanyaan yang sering diajukan seputar layanan JasaWeb.';

$faqs = getDB()->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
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
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">FAQ</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Pertanyaan yang Sering Diajukan</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <?php foreach ($faqs as $faq): ?>
            <div class="faq-item border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden bg-white dark:bg-gray-900">
                <button type="button" class="faq-question w-full flex items-center justify-between text-left px-6 py-5 font-semibold text-gray-900 dark:text-white">
                    <span><?= e($faq['question']) ?></span>
                    <svg class="faq-icon w-5 h-5 shrink-0 text-primary transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-answer hidden px-6 pb-5 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    <?= e($faq['answer']) ?>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (!$faqs): ?>
                <p class="text-center text-gray-500 dark:text-gray-400">Belum ada FAQ yang ditambahkan.</p>
            <?php endif; ?>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 text-center">
            <p class="text-gray-500 dark:text-gray-400">Masih ada pertanyaan lain?</p>
            <a href="<?= APP_URL ?>/kontak.php" class="inline-block mt-3 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">Hubungi Kami</a>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
