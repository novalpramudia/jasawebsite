<footer class="bg-gray-900 dark:bg-black text-gray-300 mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
        <!-- Brand -->
        <div class="md:col-span-1">
            <a href="<?= APP_URL ?>/index.php" class="flex items-center gap-2 font-extrabold text-xl text-white mb-3">
                <span class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-white text-sm">JW</span>
                <?= APP_NAME ?>
            </a>
            <p class="text-sm text-gray-400 leading-relaxed">Mitra digital untuk membangun website modern, cepat, dan profesional bagi bisnis Anda.</p>
            <div class="flex gap-3 mt-4">
                <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-primary flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12s.014 3.667.072 4.947c.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24s3.667-.014 4.947-.072c4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.688.073-4.947s-.014-3.667-.072-4.947C23.73 2.75 21.35.273 16.98.072 15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="#" aria-label="WhatsApp" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-primary flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.148-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12.001 0C5.373 0 0 5.373 0 12c0 2.116.552 4.101 1.516 5.824L0 24l6.335-1.489A11.94 11.94 0 0012.001 24C18.628 24 24 18.627 24 12S18.628 0 12.001 0zm0 21.938a9.9 9.9 0 01-5.05-1.378l-.362-.215-3.75.882.902-3.653-.235-.375A9.899 9.899 0 012.062 12c0-5.484 4.455-9.938 9.939-9.938 5.483 0 9.938 4.454 9.938 9.938 0 5.483-4.455 9.938-9.938 9.938z"/></svg>
                </a>
            </div>
        </div>

        <!-- Layanan -->
        <div>
            <h4 class="text-white font-semibold mb-4">Layanan</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary transition-colors">Company Profile</a></li>
                <li><a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary transition-colors">Toko Online</a></li>
                <li><a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary transition-colors">Website Sekolah</a></li>
                <li><a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary transition-colors">Landing Page</a></li>
                <li><a href="<?= APP_URL ?>/layanan.php" class="hover:text-primary transition-colors">Website Custom</a></li>
            </ul>
        </div>

        <!-- Perusahaan -->
        <div>
            <h4 class="text-white font-semibold mb-4">Perusahaan</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="<?= APP_URL ?>/tentang.php" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                <li><a href="<?= APP_URL ?>/portofolio.php" class="hover:text-primary transition-colors">Portofolio</a></li>
                <li><a href="<?= APP_URL ?>/blog.php" class="hover:text-primary transition-colors">Blog</a></li>
                <li><a href="<?= APP_URL ?>/faq.php" class="hover:text-primary transition-colors">FAQ</a></li>
                <li><a href="<?= APP_URL ?>/kontak.php" class="hover:text-primary transition-colors">Kontak</a></li>
            </ul>
        </div>

        <!-- Kontak -->
        <div>
            <h4 class="text-white font-semibold mb-4">Hubungi Kami</h4>
            <ul class="space-y-3 text-sm text-gray-400">
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Jakarta, Indonesia
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    halo@jasaweb.com
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                    +62 812-3456-7890
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Seluruh hak cipta dilindungi.</p>
            <p>Dibuat dengan <span class="text-primary">♥</span> di Indonesia</p>
        </div>
    </div>
</footer>
