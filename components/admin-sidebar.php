<?php
/**
 * components/admin-sidebar.php
 * Sidebar navigasi untuk area admin. Dipakai di semua halaman admin/*.php
 * Membutuhkan $admin (dari currentAdmin()) sudah tersedia di scope pemanggil.
 */
$currentPage = basename($_SERVER['SCRIPT_NAME']);

$adminMenu = [
    'index.php'    => ['Dashboard', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    'pesanan.php'  => ['Kelola Pesanan', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    'invoices.php' => ['Kelola Invoice', 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M17 21l-5-5-5 5V5a2 2 0 012-2h6a2 2 0 012 2v16z'],
    'kontak.php'   => ['Pesan Kontak', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
];
?>
<aside class="w-full lg:w-64 shrink-0">
    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-4 sticky top-24">
        <div class="flex items-center gap-3 px-2 pb-4 mb-2 border-b border-gray-100 dark:border-gray-800">
            <div class="w-10 h-10 rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary flex items-center justify-center font-bold">
                <?= e(strtoupper(substr($admin['name'] ?? 'A', 0, 1))) ?>
            </div>
            <div class="min-w-0">
                <p class="font-semibold text-gray-900 dark:text-white text-sm truncate"><?= e($admin['name'] ?? 'Admin') ?></p>
                <p class="text-xs text-gray-400 truncate"><?= e($admin['email'] ?? '') ?></p>
            </div>
        </div>

        <nav class="space-y-1">
            <?php foreach ($adminMenu as $file => [$label, $icon]): ?>
                <a href="<?= APP_URL ?>/admin/<?= $file ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors
                       <?= $currentPage === $file ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' ?>">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?>" /></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>

            <a href="<?= APP_URL ?>/admin/logout.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors mt-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Keluar
            </a>
        </nav>
    </div>
</aside>
