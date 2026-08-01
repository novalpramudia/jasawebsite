<?php
/**
 * TEMPLATE - copy file ini menjadi google_oauth.php lalu isi Google Client ID/Secret asli Anda.
 * Konfigurasi Google OAuth 2.0.
 * Dapatkan Client ID & Secret dari https://console.cloud.google.com/apis/credentials
 * Jalankan `composer require google/apiclient` sebelum digunakan.
 */

// Muat autoloader Composer (wajib, agar class Google_Client bisa ditemukan)
require_once __DIR__ . '/../vendor/autoload.php';

define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
define('GOOGLE_REDIRECT_URI', APP_URL . '/auth/google-callback.php');

/**
 * getGoogleClient()
 * Mengembalikan instance Google_Client yang sudah dikonfigurasi.
 */
function getGoogleClient(): \Google_Client
{
    $client = new \Google_Client();
    $client->setClientId(GOOGLE_CLIENT_ID);
    $client->setClientSecret(GOOGLE_CLIENT_SECRET);
    $client->setRedirectUri(GOOGLE_REDIRECT_URI);
    $client->addScope('email');
    $client->addScope('profile');

    return $client;
}
