-- =========================================================
-- JasaWeb - Database Schema
-- Jasa Pembuatan Website Profesional
-- =========================================================

CREATE DATABASE IF NOT EXISTS jasaweb_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE jasaweb_db;

-- =========================================================
-- TABEL: users
-- Menyimpan data pengguna (login via OTP Email / Google OAuth)
-- =========================================================
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100)  NOT NULL,
    email           VARCHAR(150)  NOT NULL UNIQUE,
    password        VARCHAR(255)  NULL COMMENT 'Hash password_hash(), NULL jika login via OTP/Google saja',
    phone           VARCHAR(20)   NULL,
    avatar          VARCHAR(255)  NULL DEFAULT NULL,
    provider        ENUM('email_otp','google','manual') NOT NULL DEFAULT 'email_otp',
    google_id       VARCHAR(100)  NULL UNIQUE,
    role            ENUM('user','admin') NOT NULL DEFAULT 'user',
    is_verified     TINYINT(1)    NOT NULL DEFAULT 0,
    status          ENUM('active','banned') NOT NULL DEFAULT 'active',
    created_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: otp_codes
-- Menyimpan kode OTP login (berlaku 5 menit, sekali pakai)
-- =========================================================
CREATE TABLE otp_codes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(150) NOT NULL,
    otp_code        VARCHAR(6)   NOT NULL,
    is_used         TINYINT(1)   NOT NULL DEFAULT 0,
    expires_at      DATETIME     NOT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_otp (email, otp_code)
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: services (Jenis Layanan Website)
-- =========================================================
CREATE TABLE services (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150) NOT NULL,
    slug            VARCHAR(170) NOT NULL UNIQUE,
    icon            VARCHAR(100) NULL COMMENT 'nama icon (SVG/heroicon)',
    short_desc      VARCHAR(255) NULL,
    description     TEXT NULL,
    price_start     DECIMAL(12,2) NOT NULL DEFAULT 0,
    is_active       TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: pricing_packages (Paket Harga per Layanan)
-- =========================================================
CREATE TABLE pricing_packages (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_id      INT UNSIGNED NOT NULL,
    package_name    VARCHAR(100) NOT NULL COMMENT 'Basic / Standard / Premium',
    price           DECIMAL(12,2) NOT NULL,
    features        TEXT NULL COMMENT 'JSON array fitur paket',
    is_popular      TINYINT(1) NOT NULL DEFAULT 0,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pricing_service FOREIGN KEY (service_id) REFERENCES services(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: portfolios (Portofolio Proyek)
-- =========================================================
CREATE TABLE portfolios (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_id      INT UNSIGNED NULL,
    title           VARCHAR(150) NOT NULL,
    slug            VARCHAR(170) NOT NULL UNIQUE,
    client_name     VARCHAR(150) NULL,
    thumbnail       VARCHAR(255) NULL,
    description     TEXT NULL,
    project_url     VARCHAR(255) NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_portfolio_service FOREIGN KEY (service_id) REFERENCES services(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: blog_posts (Artikel Blog)
-- =========================================================
CREATE TABLE blog_posts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_id       INT UNSIGNED NULL,
    title           VARCHAR(200) NOT NULL,
    slug            VARCHAR(220) NOT NULL UNIQUE,
    thumbnail       VARCHAR(255) NULL,
    excerpt         VARCHAR(300) NULL,
    content         LONGTEXT NOT NULL,
    is_published    TINYINT(1) NOT NULL DEFAULT 1,
    published_at    DATETIME NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_blog_author FOREIGN KEY (author_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: testimonials
-- =========================================================
CREATE TABLE testimonials (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_name     VARCHAR(150) NOT NULL,
    client_role     VARCHAR(150) NULL,
    client_avatar   VARCHAR(255) NULL,
    rating          TINYINT UNSIGNED NOT NULL DEFAULT 5,
    message         TEXT NOT NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: faqs
-- =========================================================
CREATE TABLE faqs (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question        VARCHAR(255) NOT NULL,
    answer          TEXT NOT NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    is_active       TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: orders (Pesanan Website)
-- =========================================================
CREATE TABLE orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code      VARCHAR(30)  NOT NULL UNIQUE COMMENT 'contoh: JW-20260731-0001',
    user_id         INT UNSIGNED NOT NULL,
    service_id      INT UNSIGNED NOT NULL,
    package_id      INT UNSIGNED NULL,
    full_name       VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    whatsapp        VARCHAR(20)  NOT NULL,
    requirement     TEXT NOT NULL,
    attachment_file VARCHAR(255) NULL,
    status          ENUM('menunggu','diproses','revisi','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
    total_price     DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_service FOREIGN KEY (service_id) REFERENCES services(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_order_package FOREIGN KEY (package_id) REFERENCES pricing_packages(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: order_status_logs (riwayat perubahan status pesanan)
-- =========================================================
CREATE TABLE order_status_logs (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        INT UNSIGNED NOT NULL,
    status          ENUM('menunggu','diproses','revisi','selesai','dibatalkan') NOT NULL,
    note            VARCHAR(255) NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_order FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: invoices
-- =========================================================
CREATE TABLE invoices (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_code    VARCHAR(30)  NOT NULL UNIQUE COMMENT 'contoh: INV-20260731-0001',
    order_id        INT UNSIGNED NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    tax             DECIMAL(12,2) NOT NULL DEFAULT 0,
    total           DECIMAL(12,2) NOT NULL,
    payment_status  ENUM('unpaid','paid','cancelled') NOT NULL DEFAULT 'unpaid',
    payment_method  VARCHAR(50) NULL,
    paid_at         DATETIME NULL,
    due_date        DATE NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoice_order FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_invoice_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL: contacts (Pesan dari Form Kontak)
-- =========================================================
CREATE TABLE contacts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    subject         VARCHAR(200) NULL,
    message         TEXT NOT NULL,
    is_read         TINYINT(1) NOT NULL DEFAULT 0,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- SEED DATA (contoh data awal)
-- =========================================================
INSERT INTO services (name, slug, icon, short_desc, description, price_start) VALUES
('Company Profile', 'company-profile', 'building-office', 'Website resmi untuk profil perusahaan Anda', 'Website Company Profile membantu membangun citra profesional bisnis Anda di dunia digital.', 1500000),
('Landing Page', 'landing-page', 'rocket-launch', 'Halaman promosi produk/jasa dengan konversi tinggi', 'Landing Page dirancang khusus untuk kampanye marketing dan meningkatkan konversi penjualan.', 800000),
('Website Sekolah', 'website-sekolah', 'academic-cap', 'Website informasi dan profil sekolah', 'Website Sekolah lengkap dengan berita, agenda, galeri, dan informasi PPDB.', 2000000),
('Website Kampus (SIAKAD)', 'website-kampus-siakad', 'building-library', 'Sistem informasi akademik kampus', 'SIAKAD membantu pengelolaan data akademik mahasiswa, dosen, dan nilai secara terintegrasi.', 5000000),
('Website Toko Online', 'website-toko-online', 'shopping-cart', 'Platform jualan online lengkap dengan keranjang', 'Website Toko Online dengan katalog produk, keranjang belanja, dan integrasi pembayaran.', 3000000),
('Website Booking Tiket', 'website-booking-tiket', 'ticket', 'Sistem pemesanan tiket online', 'Website Booking Tiket untuk event, transportasi, atau wisata dengan sistem reservasi real-time.', 3500000),
('Website Blog', 'website-blog', 'pencil-square', 'Platform publikasi artikel dan konten', 'Website Blog dengan sistem manajemen konten yang mudah digunakan.', 1200000),
('Website Portofolio', 'website-portofolio', 'briefcase', 'Showcase karya dan portofolio pribadi', 'Website Portofolio untuk menampilkan karya, pengalaman, dan keahlian Anda secara profesional.', 1000000),
('Website Custom', 'website-custom', 'code-bracket', 'Solusi website sesuai kebutuhan spesifik', 'Website Custom dikembangkan dari nol sesuai kebutuhan unik bisnis Anda.', 5000000);

INSERT INTO faqs (question, answer, sort_order) VALUES
('Berapa lama proses pembuatan website?', 'Waktu pengerjaan bervariasi tergantung kompleksitas, mulai dari 3 hari untuk Landing Page hingga 30 hari untuk sistem kompleks seperti SIAKAD.', 1),
('Apakah bisa request desain custom?', 'Tentu, setiap paket bisa disesuaikan dengan kebutuhan desain khusus Anda.', 2),
('Bagaimana cara pembayaran?', 'Pembayaran dapat dilakukan melalui transfer bank dengan sistem DP 50% di awal dan pelunasan setelah website selesai.', 3),
('Apakah website sudah termasuk hosting dan domain?', 'Paket tertentu sudah termasuk hosting dan domain 1 tahun, silakan cek detail masing-masing paket.', 4),
('Apakah ada garansi revisi?', 'Ya, kami memberikan garansi revisi minor selama 14 hari setelah website selesai dikerjakan.', 5);
