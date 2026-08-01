<?php
/**
 * components/dashboard-sidebar.php
 * Sidebar navigasi untuk halaman dashboard pengguna (butuh login).
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    'profil.php'        => ['Profil Saya', 'M5.121 17.804A9 9 0 1118.879 6.196 9 9 0 015.121 17.804zM15 10a3 3 0 11-6 0 3 3 0 016 0z'],
    'pesanan.php'        => ['Pesanan Saya', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    'pesanan-baru.php'   => ['Buat Pesanan Baru', 'M12 4v16m8-8H4'],
];
?>
<aside class="lg:w-64 shrink-0">
    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-4 lg:sticky lg:top-24">
        <nav class="flex lg:flex-col gap-1 overflow-x-auto lg:overflow-visible">
            <?php foreach ($menuItems as $file => [$label, $icon]): ?>
                <a href="<?= APP_URL ?>/dashboard/<?= $file ?>"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium whitespace-nowrap transition-colors
                          <?= $currentPage === $file ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:text-primary' ?>">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?>" /></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
            <a href="<?= APP_URL ?>/auth/logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 whitespace-nowrap transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Keluar
            </a>
        </nav>
    </div>
</aside>
