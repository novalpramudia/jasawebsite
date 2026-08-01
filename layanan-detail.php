<?php
/**
 * layanan-detail.php - Detail satu layanan berdasarkan slug
 */
require_once __DIR__ . '/config/config.php';

$slug = cleanInput($_GET['slug'] ?? '');

$stmt = getDB()->prepare("SELECT * FROM services WHERE slug = ? AND is_active = 1 LIMIT 1");
$stmt->execute([$slug]);
$service = $stmt->fetch();

// Jika layanan tidak ditemukan, arahkan ke halaman 404
if (!$service) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Ambil paket harga untuk layanan ini
$stmtPkg = getDB()->prepare("SELECT * FROM pricing_packages WHERE service_id = ? ORDER BY price ASC");
$stmtPkg->execute([$service['id']]);
$packages = $stmtPkg->fetchAll();

// Ambil portofolio terkait layanan ini
$stmtPortfolio = getDB()->prepare("SELECT * FROM portfolios WHERE service_id = ? ORDER BY id DESC LIMIT 3");
$stmtPortfolio->execute([$service['id']]);
$relatedPortfolios = $stmtPortfolio->fetchAll();

$pageTitle = $service['name'] . ' - ' . APP_NAME;
$pageDescription = $service['short_desc'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>

    <!-- Breadcrumb & Header -->
    <section class="bg-gray-50 dark:bg-gray-900/40 py-14 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                <a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary">Layanan</a> / <span class="text-gray-800 dark:text-gray-200"><?= e($service['name']) ?></span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white"><?= e($service['name']) ?></h1>
            <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl"><?= e($service['short_desc']) ?></p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose dark:prose-invert max-w-none">
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed"><?= nl2br(e($service['description'])) ?></p>
            </div>

            <!-- Paket Harga -->
            <?php if ($packages): ?>
            <div class="mt-14">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Pilihan Paket</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <?php foreach ($packages as $pkg):
                        $features = json_decode($pkg['features'] ?? '[]', true) ?: [];
                    ?>
                    <div class="rounded-2xl border <?= $pkg['is_popular'] ? 'border-primary shadow-lg shadow-primary/10 scale-[1.02]' : 'border-gray-100 dark:border-gray-800' ?> bg-white dark:bg-gray-900 p-6 relative">
                        <?php if ($pkg['is_popular']): ?>
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-full">Paling Populer</span>
                        <?php endif; ?>
                        <h3 class="font-bold text-lg text-gray-900 dark:text-white"><?= e($pkg['package_name']) ?></h3>
                        <p class="mt-2 text-2xl font-extrabold text-primary"><?= formatRupiah($pkg['price']) ?></p>
                        <ul class="mt-5 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                            <?php foreach ($features as $f): ?>
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 mt-0.5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <?= e($f) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php?service=<?= e($service['slug']) ?>&package=<?= $pkg['id'] ?>"
                           class="mt-6 block text-center py-2.5 rounded-lg font-semibold transition-colors <?= $pkg['is_popular'] ? 'bg-primary text-white hover:bg-primary-700' : 'border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 hover:border-primary hover:text-primary' ?>">
                            Pilih Paket
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- CTA -->
            <div class="mt-14 rounded-2xl bg-primary-50 dark:bg-primary-900/20 p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-lg">Tertarik dengan layanan ini?</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Mulai dari <?= formatRupiah($service['price_start']) ?>, konsultasi gratis.</p>
                </div>
                <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php?service=<?= e($service['slug']) ?>" class="px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors whitespace-nowrap">
                    Pesan Layanan Ini
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
