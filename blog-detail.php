<?php
/**
 * blog-detail.php - Detail satu artikel blog berdasarkan slug
 */
require_once __DIR__ . '/config/config.php';

$slug = cleanInput($_GET['slug'] ?? '');

$stmt = getDB()->prepare("
    SELECT b.*, u.name AS author_name
    FROM blog_posts b LEFT JOIN users u ON b.author_id = u.id
    WHERE b.slug = ? AND b.is_published = 1 LIMIT 1
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Artikel terkait (acak, kecuali artikel ini sendiri)
$stmtRelated = getDB()->prepare("SELECT * FROM blog_posts WHERE is_published = 1 AND id != ? ORDER BY RAND() LIMIT 3");
$stmtRelated->execute([$post['id']]);
$relatedPosts = $stmtRelated->fetchAll();

$pageTitle = $post['title'] . ' - ' . APP_NAME;
$pageDescription = $post['excerpt'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>

    <article class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                <a href="<?= APP_URL ?>/blog.php" class="hover:text-primary">Blog</a> / <span class="text-gray-800 dark:text-gray-200">Artikel</span>
            </nav>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight"><?= e($post['title']) ?></h1>
            <div class="flex items-center gap-3 mt-5 text-sm text-gray-500 dark:text-gray-400">
                <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-xs font-semibold">
                    <?= e(strtoupper(substr($post['author_name'] ?? 'JW', 0, 1))) ?>
                </span>
                <span><?= e($post['author_name'] ?? 'Tim JasaWeb') ?></span>
                <span>&bull;</span>
                <span><?= $post['published_at'] ? formatTanggal($post['published_at']) : '' ?></span>
            </div>

            <?php if ($post['thumbnail']): ?>
                <img src="<?= e($post['thumbnail']) ?>" alt="<?= e($post['title']) ?>" class="w-full h-80 object-cover rounded-2xl mt-8">
            <?php endif; ?>

            <div class="prose dark:prose-invert max-w-none mt-10 text-gray-600 dark:text-gray-300 leading-relaxed">
                <?= nl2br(e($post['content'])) ?>
            </div>
        </div>
    </article>

    <?php if ($relatedPosts): ?>
    <section class="py-16 bg-gray-50 dark:bg-gray-900/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Artikel Lainnya</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($relatedPosts as $rp): ?>
                <a href="<?= APP_URL ?>/blog-detail.php?slug=<?= e($rp['slug']) ?>" class="card-hover rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900">
                    <img src="<?= e($rp['thumbnail'] ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= e($rp['title']) ?>" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 dark:text-white line-clamp-2 text-sm"><?= e($rp['title']) ?></h3>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
