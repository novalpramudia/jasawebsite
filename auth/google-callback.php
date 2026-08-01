<?php
/**
 * auth/google-callback.php
 * Menangani callback dari Google setelah pengguna menyetujui akses,
 * lalu membuat/mengambil akun dan login otomatis.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/google_oauth.php';

// Validasi state anti-CSRF
if (empty($_GET['state']) || empty($_SESSION['google_oauth_state']) || $_GET['state'] !== $_SESSION['google_oauth_state']) {
    setFlash('error', 'Permintaan tidak valid, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}
unset($_SESSION['google_oauth_state']);

if (empty($_GET['code'])) {
    setFlash('error', 'Login Google dibatalkan.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

$client = getGoogleClient();

try {
    // Tukar authorization code dengan access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (isset($token['error'])) {
        throw new Exception($token['error_description'] ?? 'Gagal mengambil token Google.');
    }
    $client->setAccessToken($token);

    // Ambil informasi profil pengguna dari Google
    $oauth2 = new \Google_Service_Oauth2($client);
    $googleUser = $oauth2->userinfo->get();

    $googleId = $googleUser->id;
    $email    = $googleUser->email;
    $name     = $googleUser->name ?: explode('@', $email)[0];
    $avatar   = $googleUser->picture ?? null;

    $pdo = getDB();

    // Cek berdasarkan google_id ATAU email (jika user pernah daftar lewat OTP dengan email sama)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE google_id = ? OR email = ? LIMIT 1");
    $stmt->execute([$googleId, $email]);
    $user = $stmt->fetch();

    if (!$user) {
        // Akun belum ada -> buat otomatis
        $stmtInsert = $pdo->prepare("
            INSERT INTO users (name, email, google_id, avatar, provider, is_verified)
            VALUES (?, ?, ?, ?, 'google', 1)
        ");
        $stmtInsert->execute([$name, $email, $googleId, $avatar]);
        $userId = (int) $pdo->lastInsertId();
    } else {
        $userId = (int) $user['id'];
        // Lengkapi google_id jika user sebelumnya daftar via OTP
        if (empty($user['google_id'])) {
            $pdo->prepare("UPDATE users SET google_id = ?, avatar = COALESCE(avatar, ?) WHERE id = ?")
                ->execute([$googleId, $avatar, $userId]);
        }
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;

    setFlash('success', 'Login dengan Google berhasil!');
    header('Location: ' . APP_URL . '/dashboard/profil.php');
    exit;
} catch (Exception $e) {
    error_log('Google OAuth error: ' . $e->getMessage());
    setFlash('error', 'Login dengan Google gagal, silakan coba lagi.');
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}
