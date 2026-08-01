<?php
/**
 * TEMPLATE - copy file ini menjadi database.php lalu isi kredensial database asli Anda.
 * Koneksi database menggunakan PDO + prepared statement.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'jasaweb_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * getDB()
 * Mengembalikan instance PDO (singleton) untuk digunakan di seluruh aplikasi.
 * Selalu gunakan prepared statement ($pdo->prepare()) untuk mencegah SQL Injection.
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // gunakan native prepared statement
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('DB Connection Error: ' . $e->getMessage());
            die('Koneksi database gagal. Silakan coba lagi nanti.');
        }
    }

    return $pdo;
}
