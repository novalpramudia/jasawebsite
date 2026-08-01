# JasaWeb — Website Jasa Pembuatan Website

Website multipage untuk jasa pembuatan website: PHP 8 Native + MySQL (PDO) +
Tailwind CSS + Vanilla JavaScript. Login via **OTP Email** (PHPMailer) dan
**Google OAuth 2.0**. Dashboard pengguna dengan sistem pesanan & invoice.

## 1. Persyaratan

- PHP >= 8.0 (ekstensi: `pdo_mysql`, `fileinfo`, `openssl`, `mbstring`)
- MySQL 8+ / MariaDB
- Composer
- Web server (Apache/Nginx) — atau `php -S` untuk development

## 2. Instalasi

```bash
# 1. Masuk ke folder project
cd jasaweb

# 2. Install dependency (PHPMailer & Google API Client)
composer install

# 3. Import database
mysql -u root -p < database/schema.sql

# 4. Copy & sesuaikan konfigurasi
#    - config/config.php   -> ubah APP_URL sesuai domain/local Anda
#    - config/database.php -> ubah DB_HOST, DB_USER, DB_PASS
#    - config/mail.php     -> isi kredensial SMTP (disarankan App Password Gmail)
#    - config/google_oauth.php -> isi GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET
#      dari https://console.cloud.google.com/apis/credentials
#      Authorized redirect URI: {APP_URL}/auth/google-callback.php

# 5. Beri izin tulis untuk folder upload & log
chmod -R 755 uploads/ storage/

# 6. Jalankan server development (opsional, untuk testing cepat)
php -S localhost:8000
```

Lalu buka `http://localhost:8000` (atau domain yang Anda konfigurasikan).

## 3. Struktur Folder

```
jasaweb/
├── admin/            # Panel admin (kelola pesanan, invoice, pesan kontak)
├── assets/          # CSS, JS, gambar
├── auth/            # Login OTP Email, Google OAuth, logout
├── components/      # Bagian UI yang dipakai berulang (navbar, footer, dll)
├── config/          # Konfigurasi (DB, mail, OAuth, app)
├── dashboard/        # Halaman khusus pengguna login (profil, pesanan, invoice)
├── database/        # schema.sql
├── includes/        # Fungsi bantu (helper)
├── uploads/orders/   # File kebutuhan proyek yang diupload pengguna
├── storage/          # Log error
├── vendor/           # Dependency Composer (hasil `composer install`)
└── *.php             # Halaman publik (index, layanan, portofolio, blog, dll)
```

## 4. Panel Admin

Panel admin terpisah dari akun pelanggan (login pakai email + password, bukan OTP).

**Setup akun admin pertama kali:**

1. Buka `config/config.php`, ganti nilai `ADMIN_SETUP_KEY` dengan string acak
   rahasia milik Anda sendiri (jangan pakai nilai default).
2. Buka di browser: `http://localhost/jasaweb/admin/setup-admin.php?key=KUNCI_RAHASIA_ANDA`
3. Isi form nama, email, dan password untuk akun admin pertama.
4. Setelah berhasil, **hapus file `admin/setup-admin.php`** dari server (halaman
   ini otomatis terkunci begitu ada 1 admin, tapi lebih aman kalau dihapus sama sekali).
5. Login di `http://localhost/jasaweb/admin/login.php`.

**Fitur Admin:**
- Dashboard ringkasan (jumlah pesanan per status, pendapatan bulan ini)
- Kelola Pesanan — filter/cari pesanan, ubah status (tercatat di riwayat), buat invoice
- Kelola Invoice — tandai invoice lunas/batal, pilih metode pembayaran
- Pesan Kontak — lihat & tandai dibaca pesan dari form kontak publik

## 5. Cara Share / Push ke GitHub

Proyek ini sudah dilengkapi `.gitignore` yang otomatis mengecualikan file
berisi kredensial asli (`config/database.php`, `config/mail.php`,
`config/google_oauth.php`, `config/secrets.php`) dan folder `vendor/` —
jadi aman untuk di-push ke repo publik. Yang ikut ter-commit hanya versi
template-nya (`*.example.php`).

```bash
# 1. Masuk ke folder project
cd jasaweb

# 2. Inisialisasi Git (lewati kalau sudah pernah git init)
git init
git branch -M main

# 3. Cek dulu file apa saja yang AKAN ter-commit — pastikan
#    database.php, mail.php, google_oauth.php, secrets.php TIDAK muncul di daftar
git add .
git status

# 4. Commit pertama
git commit -m "Initial commit: JasaWeb - Jasa Pembuatan Website"

# 5. Buat repo baru di https://github.com/new (jangan centang "Add README",
#    karena project ini sudah punya README sendiri)

# 6. Hubungkan ke repo GitHub Anda (ganti URL sesuai repo Anda)
git remote add origin https://github.com/USERNAME/NAMA-REPO.git

# 7. Push
git push -u origin main
```

**Setelah di-clone orang lain (atau server baru), mereka wajib:**

```bash
composer install
cp config/database.example.php config/database.php       # lalu isi kredensial DB asli
cp config/mail.example.php config/mail.php                 # lalu isi kredensial SMTP asli
cp config/google_oauth.example.php config/google_oauth.php # lalu isi Google Client ID/Secret asli
cp config/secrets.example.php config/secrets.php           # lalu isi ADMIN_SETUP_KEY asli
mysql -u root -p < database/schema.sql
```

**Penting:** kalau proyek ini sebelumnya SUDAH pernah di-`git add`/commit
sebelum `.gitignore` ini ada, file kredensial mungkin sudah kepakai/ter-track
Git dan tidak otomatis ke-ignore. Cek dengan `git status` — kalau
`database.php` dkk masih muncul sebagai "tracked", jalankan dulu:
```bash
git rm --cached config/database.php config/mail.php config/google_oauth.php config/secrets.php
```
baru commit ulang.

## 6. Catatan Keamanan

- Password (jika ada) di-hash dengan `password_hash()`.
- Semua query database memakai PDO prepared statement.
- Setiap form POST dilindungi CSRF token (`csrfField()` / `verifyCsrf()`).
- Upload file divalidasi ekstensi + MIME asli, disimpan dengan nama acak.
- Session diberi `httponly`, `samesite`, regenerasi ID berkala.
- Set `display_errors` ke `0` di `config/config.php` saat production.

## 7. Akun & OTP saat Development

Jika SMTP belum dikonfigurasi, kode OTP tetap tersimpan di tabel `otp_codes`
sehingga bisa dicek langsung lewat database saat masih development/testing.
