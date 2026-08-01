<?php
/**
 * components/head.php
 * Dipanggil di bagian <head> setiap halaman.
 * Variabel opsional yang bisa di-set sebelum include:
 * $pageTitle, $pageDescription
 */
$pageTitle = $pageTitle ?? APP_NAME . ' - Jasa Pembuatan Website Profesional';
$pageDescription = $pageDescription ?? 'JasaWeb membantu bisnis Anda hadir di dunia digital dengan website modern, cepat, dan profesional.';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e($pageDescription) ?>">
<title><?= e($pageTitle) ?></title>

<!-- Favicon -->
<link rel="icon" type="image/png" href="<?= APP_URL ?>/assets/img/favicon.png">

<!-- Dark mode: cegah "flash" tema salah dengan set class sebelum render -->
<script>
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
</script>

<!-- Tailwind CSS (Play CDN, tanpa proses build) -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: {
                        DEFAULT: '#2563EB',
                        50: '#EFF6FF', 100: '#DBEAFE', 200: '#BFDBFE',
                        300: '#93C5FD', 400: '#60A5FA', 500: '#3B82F6',
                        600: '#2563EB', 700: '#1D4ED8', 800: '#1E40AF', 900: '#1E3A8A',
                    },
                },
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui'],
                },
                animation: {
                    'fade-in-up': 'fadeInUp 0.6s ease-out both',
                    'fade-in': 'fadeIn 0.6s ease-out both',
                },
                keyframes: {
                    fadeInUp: { '0%': { opacity: 0, transform: 'translateY(16px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                    fadeIn: { '0%': { opacity: 0 }, '100%': { opacity: 1 } },
                },
            },
        },
    };
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
