<?php
/**
 * tentang.php - Halaman Tentang Kami
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Tentang Kami - ' . APP_NAME;
$pageDescription = 'Kenali lebih dekat JasaWeb, tim di balik pembuatan website profesional untuk bisnis Anda.';

$team = [
    ['Dimas Pratama', 'Founder & Lead Developer'],
    ['Nadia Putri', 'UI/UX Designer'],
    ['Rafi Hidayat', 'Backend Engineer'],
    ['Clara Amelia', 'Project Manager'],
];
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
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Tentang Kami</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Mengenal JasaWeb Lebih Dekat</h1>
        </div>
    </section>

    <!-- Cerita -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-14 items-center">
            <div class="reveal">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80" alt="Tim JasaWeb" class="rounded-2xl shadow-xl w-full h-96 object-cover">
            </div>
            <div class="reveal">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Cerita Kami</h2>
                <p class="mt-5 text-gray-500 dark:text-gray-400 leading-relaxed">
                    JasaWeb hadir dengan misi membantu pelaku usaha, sekolah, kampus, hingga instansi di seluruh Indonesia untuk memiliki kehadiran digital yang profesional. Berawal dari tim kecil developer yang peduli terhadap kualitas dan kepuasan klien, kini kami telah dipercaya oleh ratusan klien dari berbagai latar belakang industri.
                </p>
                <p class="mt-4 text-gray-500 dark:text-gray-400 leading-relaxed">
                    Kami percaya bahwa website yang baik bukan hanya soal tampilan, tetapi juga performa, keamanan, dan kemudahan penggunaan.
                </p>
            </div>
        </div>
    </section>

    <!-- Visi Misi -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-8">
            <div class="reveal bg-white dark:bg-gray-900 rounded-2xl p-8 border border-gray-100 dark:border-gray-800">
                <h3 class="font-bold text-xl text-gray-900 dark:text-white">Visi</h3>
                <p class="mt-3 text-gray-500 dark:text-gray-400 leading-relaxed">Menjadi mitra digital terpercaya bagi bisnis dan institusi di Indonesia dalam membangun kehadiran online yang berkualitas.</p>
            </div>
            <div class="reveal bg-white dark:bg-gray-900 rounded-2xl p-8 border border-gray-100 dark:border-gray-800">
                <h3 class="font-bold text-xl text-gray-900 dark:text-white">Misi</h3>
                <p class="mt-3 text-gray-500 dark:text-gray-400 leading-relaxed">Memberikan layanan pembuatan website yang modern, aman, dan sesuai kebutuhan, dengan proses kerja yang transparan dan profesional.</p>
            </div>
        </div>
    </section>

    <!-- Tim -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto reveal">
                <p class="text-primary font-semibold text-sm uppercase tracking-wide">Tim Kami</p>
                <h2 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white">Orang-Orang di Balik JasaWeb</h2>
            </div>
            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($team as $member): ?>
                <div class="reveal text-center">
                    <div class="w-24 h-24 mx-auto rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary flex items-center justify-center text-2xl font-bold">
                        <?= e(strtoupper(substr($member[0], 0, 1))) ?>
                    </div>
                    <h4 class="mt-4 font-semibold text-gray-900 dark:text-white"><?= e($member[0]) ?></h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?= e($member[1]) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
