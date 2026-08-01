<?php
/**
 * components/navbar.php
 * Navbar sticky, responsive, dengan dark mode toggle & menu akun.
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$user = isLoggedIn() ? currentUser() : null;

$navLinks = [
    'index.php'       => 'Beranda',
    'layanan.php'     => 'Layanan',
    'portofolio.php'  => 'Portofolio',
    'harga.php'       => 'Harga',
    'blog.php'        => 'Blog',
    'faq.php'         => 'FAQ',
    'tentang.php'     => 'Tentang Kami',
    'kontak.php'      => 'Kontak',
];
?>
<header class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-100 dark:border-gray-800 transition-colors">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= APP_URL ?>/index.php" class="flex items-center gap-2 font-extrabold text-xl text-gray-900 dark:text-white">
                <span class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-white text-sm">JW</span>
                <?= APP_NAME ?>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center gap-1">
                <?php foreach ($navLinks as $file => $label): ?>
                    <a href="<?= APP_URL ?>/<?= $file ?>"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors
                              <?= $currentPage === $file
                                    ? 'text-primary bg-primary-50 dark:bg-primary-900/20'
                                    : 'text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-primary-50 dark:hover:bg-primary-900/20' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Aksi Kanan -->
            <div class="hidden lg:flex items-center gap-3">
                <!-- Toggle Dark Mode -->
                <button id="theme-toggle" type="button" aria-label="Ganti tema"
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <svg id="icon-sun" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg id="icon-moon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>

                <?php if ($user): ?>
                    <div class="relative group">
                        <button class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-semibold">
                                <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                            </span>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-200"><?= e($user['name']) ?></span>
                        </button>
                        <div class="absolute right-0 mt-1 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <a href="<?= APP_URL ?>/dashboard/profil.php" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Profil Saya</a>
                            <a href="<?= APP_URL ?>/dashboard/pesanan.php" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Pesanan Saya</a>
                            <a href="<?= APP_URL ?>/auth/logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-50 dark:hover:bg-gray-700">Keluar</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/auth/login.php" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary transition-colors">Masuk</a>
                    <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-primary text-white hover:bg-primary-700 transition-colors shadow-sm shadow-primary/30">Pesan Sekarang</a>
                <?php endif; ?>
            </div>

            <!-- Tombol Menu Mobile -->
            <div class="flex items-center gap-2 lg:hidden">
                <button id="theme-toggle-mobile" type="button" aria-label="Ganti tema" class="p-2 rounded-lg text-gray-500 dark:text-gray-300">
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>
                <button id="mobile-menu-btn" type="button" aria-label="Buka menu" class="p-2 rounded-lg text-gray-600 dark:text-gray-300">
                    <svg id="icon-hamburger" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile (dropdown) -->
        <div id="mobile-menu" class="hidden lg:hidden pb-4 space-y-1">
            <?php foreach ($navLinks as $file => $label): ?>
                <a href="<?= APP_URL ?>/<?= $file ?>"
                   class="block px-3 py-2 rounded-lg text-sm font-medium <?= $currentPage === $file ? 'text-primary bg-primary-50 dark:bg-primary-900/20' : 'text-gray-600 dark:text-gray-300' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 mt-2 flex flex-col gap-2">
                <?php if ($user): ?>
                    <a href="<?= APP_URL ?>/dashboard/profil.php" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300">Profil Saya</a>
                    <a href="<?= APP_URL ?>/dashboard/pesanan.php" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300">Pesanan Saya</a>
                    <a href="<?= APP_URL ?>/auth/logout.php" class="px-3 py-2 text-sm text-red-500">Keluar</a>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/auth/login.php" class="px-3 py-2 text-sm font-medium text-gray-600 dark:text-gray-300">Masuk</a>
                    <a href="<?= APP_URL ?>/dashboard/pesanan-baru.php" class="mx-3 px-4 py-2 rounded-lg text-sm font-semibold bg-primary text-white text-center">Pesan Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
