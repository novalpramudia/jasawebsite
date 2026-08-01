/**
 * assets/js/main.js
 * JavaScript utama: dark mode, navbar mobile, animasi scroll, loader halaman.
 * Vanilla JS murni, tanpa dependency eksternal.
 */

document.addEventListener('DOMContentLoaded', () => {
    initPageLoader();
    initThemeToggle();
    initMobileMenu();
    initScrollReveal();
    initFaqAccordion();
});

/* ------------------------------------------------------------
   Loading Spinner Halaman
   ------------------------------------------------------------ */
function initPageLoader() {
    const loader = document.getElementById('page-loader');
    if (!loader) return;
    window.addEventListener('load', () => {
        setTimeout(() => loader.classList.add('hide'), 250);
    });
}

/* ------------------------------------------------------------
   Dark Mode Toggle
   ------------------------------------------------------------ */
function initThemeToggle() {
    const toggleTheme = () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.theme = isDark ? 'dark' : 'light';
    };

    document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
    document.getElementById('theme-toggle-mobile')?.addEventListener('click', toggleTheme);
}

/* ------------------------------------------------------------
   Navbar Mobile Menu
   ------------------------------------------------------------ */
function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const iconHamburger = document.getElementById('icon-hamburger');
    const iconClose = document.getElementById('icon-close');
    if (!btn || !menu) return;

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        iconHamburger.classList.toggle('hidden');
        iconClose.classList.toggle('hidden');
    });
}

/* ------------------------------------------------------------
   Animasi Reveal saat Scroll (IntersectionObserver)
   ------------------------------------------------------------ */
function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    elements.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------
   FAQ Accordion
   ------------------------------------------------------------ */
function initFaqAccordion() {
    document.querySelectorAll('.faq-item').forEach((item) => {
        const btn = item.querySelector('.faq-question');
        const panel = item.querySelector('.faq-answer');
        const icon = item.querySelector('.faq-icon');
        if (!btn || !panel) return;

        btn.addEventListener('click', () => {
            const isOpen = !panel.classList.contains('hidden');

            // Tutup semua item lain
            document.querySelectorAll('.faq-item .faq-answer').forEach((p) => p.classList.add('hidden'));
            document.querySelectorAll('.faq-item .faq-icon').forEach((i) => i.classList.remove('rotate-180'));

            if (!isOpen) {
                panel.classList.remove('hidden');
                icon?.classList.add('rotate-180');
            }
        });
    });
}

/* ------------------------------------------------------------
   Utilitas: tampilkan tombol submit loading (dipakai form manapun)
   ------------------------------------------------------------ */
function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
        button.dataset.originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = `<span class="spinner spinner-sm inline-block align-middle mr-2"></span>${loadingText}`;
    } else {
        button.disabled = false;
        button.innerHTML = button.dataset.originalText || button.innerHTML;
    }
}

/* ------------------------------------------------------------
   Utilitas: validasi form sederhana (client-side)
   ------------------------------------------------------------ */
function validateRequired(form) {
    let valid = true;
    form.querySelectorAll('[required]').forEach((field) => {
        const errorEl = field.parentElement.querySelector('.field-error');
        if (!field.value.trim()) {
            valid = false;
            field.classList.add('border-red-500');
            if (errorEl) errorEl.classList.remove('hidden');
        } else {
            field.classList.remove('border-red-500');
            if (errorEl) errorEl.classList.add('hidden');
        }
    });
    return valid;
}
