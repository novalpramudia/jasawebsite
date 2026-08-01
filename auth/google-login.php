<?php
/**
 * auth/google-login.php
 * Mengarahkan pengguna ke halaman consent Google OAuth 2.0.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/google_oauth.php';

if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard/profil.php');
    exit;
}

$client = getGoogleClient();

// Simpan state anti-CSRF khusus untuk OAuth
$state = bin2hex(random_bytes(16));
$_SESSION['google_oauth_state'] = $state;
$client->setState($state);

$authUrl = $client->createAuthUrl();
header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
exit;
