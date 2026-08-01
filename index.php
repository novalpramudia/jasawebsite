<?php
/**
 * index.php - Halaman Beranda
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'JasaWeb - Jasa Pembuatan Website Profesional & Modern';
$pageDescription = 'Wujudkan website impian bisnis Anda bersama JasaWeb. Cepat, modern, responsif, dan dikerjakan oleh tim profesional.';

// Ambil beberapa layanan unggulan
$services = getDB()->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id ASC LIMIT 6")->fetchAll();

// Ambil testimoni aktif
$testimonials = getDB()->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT 3")->fetchAll();

// Ambil portofolio terbaru
$portfolios = getDB()->query("SELECT * FROM portfolios ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/components/head.php'; ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">

    <?php include __DIR__ . '/components/loader.php'; ?>
    <?php include __DIR__ . '/components/navbar.php'; ?>
    <?php include __DIR__ . '/components/alert.php'; ?>

    <!-- ============================================================
         HERO SECTION
    ============================================================ -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-white dark:from-primary-900/20 dark:via-gray-950 dark:to-gray-950"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary-200/40 dark:bg-primary-800/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 lg:pt-24 lg:pb-32 grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-xs font-semibold px-3 py-1.5 rounded-full mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary-600 animate-pulse"></span>
                    Dipercaya 500+ Bisnis di Indonesia
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white leading-tight tracking-tight">
                    Website Profesional untuk <span class="text-primary">Bisnis Anda</span> Naik Kelas
                </h1>
                <p class="mt-6 text-lg text-gray-600 dark:text-gray-400 leading-relaxed max-w-xl">
                    JasaWeb membantu Anda membangun website modern, cepat, dan responsif — mulai dari Company Profile hingga Sistem Informasi Akademik yang kompleks.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="px-6 py-3.5 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors shadow-lg shadow-primary/30">
                        Mulai Proyek Anda
                    </a>
                    <a href="<?= APP_URL ?>/portofolio.php" class="px-6 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-semibold hover:border-primary hover:text-primary transition-colors">
                        Lihat Portofolio
                    </a>
                </div>
                <div class="mt-10 flex items-center gap-8">
                    <div>
                        <p class="text-2xl font-extrabold text-gray-900 dark:text-white">500+</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Proyek Selesai</p>
                    </div>
                    <div class="w-px h-10 bg-gray-200 dark:bg-gray-800"></div>
                    <div>
                        <p class="text-2xl font-extrabold text-gray-900 dark:text-white">4.9/5</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Rating Klien</p>
                    </div>
                    <div class="w-px h-10 bg-gray-200 dark:bg-gray-800"></div>
                    <div>
                        <p class="text-2xl font-extrabold text-gray-900 dark:text-white">24/7</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Dukungan</p>
                    </div>
                </div>
            </div>

            <div class="relative animate-fade-in">
                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 shadow-2xl shadow-primary-900/10 bg-white dark:bg-gray-900 p-3">
                    <div class="flex gap-1.5 px-2 py-2">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                        <span class="w-3 h-3 rounded-full bg-green-400"></span>
                    </div>
                    <img src="https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=900&q=80" alt="Ilustrasi tampilan website" class="rounded-lg w-full h-80 object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 px-5 py-4 hidden sm:block">
                    <p class="text-xs text-gray-400">Status Proyek</p>
                    <p class="text-sm font-semibold text-green-600 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500"></span> Selesai Tepat Waktu</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         LAYANAN UNGGULAN
    ============================================================ -->
    <section class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto reveal">
                <p class="text-primary font-semibold text-sm uppercase tracking-wide">Layanan Kami</p>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Solusi Website untuk Setiap Kebutuhan</h2>
                <p class="mt-4 text-gray-500 dark:text-gray-400">Dari usaha kecil hingga institusi besar, kami punya solusi yang tepat.</p>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($services as $i => $service): ?>
                <a href="<?= APP_URL ?>/layanan-detail.php?slug=<?= e($service['slug']) ?>"
                   class="reveal card-hover group p-6 rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900" style="transition-delay: <?= $i * 60 ?>ms">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center mb-5 group-hover:bg-primary group-hover:text-white text-primary transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-lg"><?= e($service['name']) ?></h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2"><?= e($service['short_desc']) ?></p>
                    <p class="mt-4 text-sm font-semibold text-primary">Mulai dari <?= formatRupiah($service['price_start']) ?></p>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="<?= APP_URL ?>/layanan.php" class="inline-flex items-center gap-2 text-primary font-semibold hover:gap-3 transition-all">
                    Lihat Semua Layanan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================================
         KEUNGGULAN
    ============================================================ -->
    <section class="py-20 bg-gray-50 dark:bg-gray-900/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-14 items-center">
            <div class="reveal">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80" alt="Tim developer bekerja" class="rounded-2xl shadow-xl w-full h-96 object-cover">
            </div>
            <div class="reveal">
                <p class="text-primary font-semibold text-sm uppercase tracking-wide">Kenapa JasaWeb</p>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Mitra Digital yang Bisa Anda Percaya</h2>
                <div class="mt-8 space-y-6">
                    <?php
                    $keunggulan = [
                        ['Pengerjaan Cepat', 'Proses pengembangan efisien tanpa mengorbankan kualitas.'],
                        ['Desain Modern & Responsif', 'Tampil maksimal di semua perangkat, dari desktop hingga mobile.'],
                        ['Dukungan Purnajual', 'Tim kami siap membantu revisi dan pemeliharaan setelah website rilis.'],
                    ];
                    foreach ($keunggulan as $item): ?>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 shrink-0 rounded-full bg-primary text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white"><?= e($item[0]) ?></h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= e($item[1]) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         PORTOFOLIO TERBARU
    ============================================================ -->
    <?php if ($portfolios): ?>
    <section class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto reveal">
                <p class="text-primary font-semibold text-sm uppercase tracking-wide">Portofolio</p>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Karya Terbaru Kami</h2>
            </div>
            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($portfolios as $p): ?>
                <div class="reveal card-hover rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800">
                    <img src="<?= e($p['thumbnail'] ?: 'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= e($p['title']) ?>" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 dark:text-white"><?= e($p['title']) ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= e($p['client_name']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================================
         TESTIMONI
    ============================================================ -->
    <section class="py-20 bg-primary-900 dark:bg-gray-900 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto reveal">
                <p class="text-primary-200 font-semibold text-sm uppercase tracking-wide">Testimoni</p>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Apa Kata Klien Kami</h2>
            </div>
            <div class="mt-14 grid md:grid-cols-3 gap-6">
                <?php
                $defaultTestimonials = [
                    ['Budi Santoso', 'Pemilik Toko Online', 'Website yang dibuat sangat membantu meningkatkan penjualan kami secara online.'],
                    ['Siti Rahma', 'Kepala Sekolah', 'Proses pengerjaan cepat dan hasilnya sangat profesional, sesuai kebutuhan sekolah kami.'],
                    ['Andi Wijaya', 'Founder Startup', 'Tim JasaWeb sangat responsif dan hasil akhirnya melebihi ekspektasi kami.'],
                ];
                $displayTestimonials = $testimonials ?: array_map(fn($t) => ['client_name' => $t[0], 'client_role' => $t[1], 'message' => $t[2], 'rating' => 5], $defaultTestimonials);
                foreach ($displayTestimonials as $t): ?>
                <div class="reveal bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <?php for ($i = 0; $i < ($t['rating'] ?? 5); $i++): ?>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.287 3.957c.299.921-.755 1.688-1.539 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-200 text-sm leading-relaxed">"<?= e($t['message']) ?>"</p>
                    <div class="mt-5 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-primary-600 flex items-center justify-center text-white font-semibold">
                            <?= e(strtoupper(substr($t['client_name'], 0, 1))) ?>
                        </span>
                        <div>
                            <p class="text-white font-semibold text-sm"><?= e($t['client_name']) ?></p>
                            <p class="text-primary-200 text-xs"><?= e($t['client_role'] ?? '') ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============================================================
         CTA
    ============================================================ -->
    <section class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Siap Membangun Website Impian Anda?</h2>
            <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-xl mx-auto">Konsultasikan kebutuhan Anda dengan tim kami secara gratis, tanpa komitmen.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="px-6 py-3.5 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors shadow-lg shadow-primary/30">Pesan Sekarang</a>
                <a href="<?= APP_URL ?>/kontak.php" class="px-6 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-semibold hover:border-primary hover:text-primary transition-colors">Hubungi Kami</a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
