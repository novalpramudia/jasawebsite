<?php
/**
 * portofolio.php - Galeri portofolio proyek
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Portofolio - ' . APP_NAME;
$pageDescription = 'Lihat berbagai proyek website yang telah kami kerjakan untuk klien di berbagai industri.';

$services = getDB()->query("SELECT id, name, slug FROM services WHERE is_active = 1")->fetchAll();
$portfolios = getDB()->query("
    SELECT p.*, s.name AS service_name, s.slug AS service_slug
    FROM portfolios p LEFT JOIN services s ON p.service_id = s.id
    ORDER BY p.id DESC
")->fetchAll();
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
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Portofolio</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Karya yang Telah Kami Wujudkan</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter Kategori -->
            <div class="flex flex-wrap gap-2 justify-center mb-12" id="portfolio-filter">
                <button data-filter="all" class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-primary text-white">Semua</button>
                <?php foreach ($services as $s): ?>
                    <button data-filter="<?= e($s['slug']) ?>" class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20"><?= e($s['name']) ?></button>
                <?php endforeach; ?>
            </div>

            <?php if (!$portfolios): ?>
                <p class="text-center text-gray-500 dark:text-gray-400">Belum ada portofolio yang ditambahkan.</p>
            <?php endif; ?>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($portfolios as $p): ?>
                <div class="portfolio-item reveal card-hover rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800" data-category="<?= e($p['service_slug'] ?? '') ?>">
                    <img src="<?= e($p['thumbnail'] ?: 'https://images.unsplash.com/photo-1547658719-da2b51169166?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= e($p['title']) ?>" class="w-full h-52 object-cover">
                    <div class="p-5">
                        <?php if ($p['service_name']): ?>
                            <span class="text-xs font-semibold text-primary uppercase"><?= e($p['service_name']) ?></span>
                        <?php endif; ?>
                        <h3 class="font-bold text-gray-900 dark:text-white mt-1"><?= e($p['title']) ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= e($p['client_name']) ?></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 line-clamp-2"><?= e($p['description']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script>
        // Filter portofolio berdasarkan kategori layanan (client-side)
        document.querySelectorAll('.filter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('bg-primary', 'text-white'));
                document.querySelectorAll('.filter-btn').forEach((b) => b.classList.add('bg-gray-100', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-300'));
                btn.classList.add('bg-primary', 'text-white');
                btn.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-300');

                const filter = btn.dataset.filter;
                document.querySelectorAll('.portfolio-item').forEach((item) => {
                    item.style.display = (filter === 'all' || item.dataset.category === filter) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
