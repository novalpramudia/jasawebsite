<?php
/**
 * kontak.php - Halaman Kontak
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Kontak - ' . APP_NAME;
$pageDescription = 'Hubungi tim JasaWeb untuk konsultasi gratis seputar kebutuhan website Anda.';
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

    <section class="bg-gray-50 dark:bg-gray-900/40 py-16 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-primary font-semibold text-sm uppercase tracking-wide">Kontak</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Mari Diskusikan Kebutuhan Anda</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-5 gap-10">
            <!-- Info Kontak -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 dark:bg-primary-900/30 text-primary flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Alamat</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Jakarta, Indonesia</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 dark:bg-primary-900/30 text-primary flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Email</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">halo@jasaweb.com</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 dark:bg-primary-900/30 text-primary flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">WhatsApp</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">+62 812-3456-7890</p>
                    </div>
                </div>
            </div>

            <!-- Form Kontak -->
            <div class="lg:col-span-3">
                <form action="<?= APP_URL ?>/process-contact.php" method="POST" id="contact-form" class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-8 space-y-5">
                    <?= csrfField() ?>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                            <p class="field-error hidden text-xs text-red-500 mt-1">Wajib diisi</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                            <p class="field-error hidden text-xs text-red-500 mt-1">Wajib diisi</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Subjek</label>
                        <input type="text" name="subject" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Pesan</label>
                        <textarea name="message" rows="5" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                        <p class="field-error hidden text-xs text-red-500 mt-1">Wajib diisi</p>
                    </div>

                    <button type="submit" id="contact-submit-btn" class="w-full py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script>
        // Validasi ringan sebelum submit + tampilkan loading pada tombol
        document.getElementById('contact-form').addEventListener('submit', function (e) {
            if (!validateRequired(this)) {
                e.preventDefault();
                return;
            }
            setButtonLoading(document.getElementById('contact-submit-btn'), true, 'Mengirim...');
        });
    </script>
</body>
</html>
