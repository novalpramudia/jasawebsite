<?php
/**
 * blog.php - Daftar artikel blog dengan pagination sederhana
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Blog - ' . APP_NAME;
$pageDescription = 'Tips, insight, dan berita seputar dunia website dan digital marketing dari tim JasaWeb.';

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$total = (int) getDB()->query("SELECT COUNT(*) FROM blog_posts WHERE is_published = 1")->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));

$stmt = getDB()->prepare("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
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
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Blog</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Artikel & Wawasan Digital</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if (!$posts): ?>
                <p class="text-center text-gray-500 dark:text-gray-400">Belum ada artikel yang dipublikasikan.</p>
            <?php endif; ?>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($posts as $post): ?>
                <a href="<?= APP_URL ?>/blog-detail.php?slug=<?= e($post['slug']) ?>" class="reveal card-hover rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 flex flex-col">
                    <img src="<?= e($post['thumbnail'] ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= e($post['title']) ?>" class="w-full h-44 object-cover">
                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-xs text-gray-400"><?= $post['published_at'] ? formatTanggal($post['published_at']) : '' ?></p>
                        <h3 class="font-bold text-gray-900 dark:text-white mt-2 line-clamp-2"><?= e($post['title']) ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 line-clamp-3 flex-1"><?= e($post['excerpt']) ?></p>
                        <span class="mt-4 text-sm font-semibold text-primary">Baca Selengkapnya &rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="flex justify-center gap-2 mt-14">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium <?= $i === $page ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
