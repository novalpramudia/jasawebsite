<?php
/**
 * includes/admin_auth.php
 * Helper autentikasi & otorisasi khusus area Admin.
 * Session admin dipisah dari session user biasa (admin_id vs user_id)
 * supaya admin bisa tetap login walau juga sedang login sebagai user di tab lain.
 */

/** Mengecek apakah admin sudah login */
function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

/** Redirect ke halaman login admin jika belum login / bukan admin */
function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: ' . APP_URL . '/admin/login.php');
        exit;
    }
}

/** Mengambil data admin yang sedang login */
function currentAdmin(): ?array
{
    if (!isAdminLoggedIn()) return null;

    static $admin = null;
    if ($admin === null) {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE id = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch() ?: null;

        // Jika ternyata role sudah dicabut di database, paksa logout
        if ($admin === null) {
            unset($_SESSION['admin_id']);
        }
    }
    return $admin;
}
