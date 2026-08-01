<?php
/**
 * includes/functions.php
 * Kumpulan fungsi bantu (helper) yang dipakai di seluruh aplikasi.
 */

// ---------------------------------------------------------
// KEAMANAN
// ---------------------------------------------------------

/** Membuat hidden input CSRF token untuk form */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
}

/** Memvalidasi CSRF token dari request POST */
function verifyCsrf(): bool
{
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/** Sanitasi output agar aman dari XSS */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/** Sanitasi input teks */
function cleanInput(string $data): string
{
    return trim(strip_tags($data));
}

/** Validasi format email */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// ---------------------------------------------------------
// AUTH / SESSION
// ---------------------------------------------------------

/** Mengecek apakah pengguna sudah login */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

/** Redirect ke halaman login jika belum login (dipakai di halaman dashboard) */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
        header('Location: ' . APP_URL . '/auth/login.php');
        exit;
    }
}

/** Mengambil data user yang sedang login */
function currentUser(): ?array
{
    if (!isLoggedIn()) return null;

    static $user = null;
    if ($user === null) {
        $stmt = getDB()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

// ---------------------------------------------------------
// FLASH MESSAGE (notifikasi sekali tampil)
// ---------------------------------------------------------

function setFlash(string $type, string $message): void
{
    $_SESSION['flash_' . $type] = $message;
}

function getFlash(string $type): ?string
{
    if (!empty($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

// ---------------------------------------------------------
// FORMAT & GENERATOR
// ---------------------------------------------------------

/** Format angka menjadi Rupiah */
function formatRupiah($number): string
{
    return 'Rp' . number_format((float) $number, 0, ',', '.');
}

/** Format tanggal ke format Indonesia */
function formatTanggal(string $date): string
{
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $timestamp = strtotime($date);
    return date('d', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

/** Generate kode unik untuk order, contoh: JW-20260731-0001 */
function generateOrderCode(): string
{
    $pdo = getDB();
    $prefix = 'JW-' . date('Ymd') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_code LIKE ?");
    $stmt->execute([$prefix . '%']);
    $count = (int) $stmt->fetchColumn() + 1;
    return $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
}

/** Generate kode unik untuk invoice, contoh: INV-20260731-0001 */
function generateInvoiceCode(): string
{
    $pdo = getDB();
    $prefix = 'INV-' . date('Ymd') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE invoice_code LIKE ?");
    $stmt->execute([$prefix . '%']);
    $count = (int) $stmt->fetchColumn() + 1;
    return $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
}

/** Generate OTP 6 digit */
function generateOtp(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

// ---------------------------------------------------------
// UPLOAD FILE AMAN
// ---------------------------------------------------------

/**
 * handleFileUpload()
 * Memvalidasi & memindahkan file upload dengan aman.
 * - Cek ekstensi & MIME type asli (bukan hanya dari nama file)
 * - Cek ukuran maksimum
 * - Rename file dengan nama acak agar tidak bisa ditebak/dieksekusi
 *
 * @return array{success:bool, filename?:string, error?:string}
 */
function handleFileUpload(array $file): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload file gagal.'];
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'error' => 'Ukuran file maksimal 5MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_UPLOAD_TYPES, true)) {
        return ['success' => false, 'error' => 'Tipe file tidak diizinkan.'];
    }

    // Validasi MIME type asli menggunakan finfo (bukan sekadar ekstensi)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMime = [
        'application/pdf', 'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg', 'image/png', 'application/zip', 'application/x-zip-compressed',
    ];
    if (!in_array($mime, $allowedMime, true)) {
        return ['success' => false, 'error' => 'Format file tidak valid.'];
    }

    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0755, true);
    }

    // Nama file acak agar aman dari path traversal / eksekusi script
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = UPLOAD_PATH . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'error' => 'Gagal menyimpan file.'];
    }

    return ['success' => true, 'filename' => $newName];
}

// ---------------------------------------------------------
// BADGE STATUS PESANAN (untuk UI)
// ---------------------------------------------------------
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'menunggu'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        'diproses'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
        'revisi'     => 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
        'selesai'    => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
        'dibatalkan' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
        default      => 'bg-gray-100 text-gray-700',
    };
}
