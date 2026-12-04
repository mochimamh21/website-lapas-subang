<?php
/**
 * Konfigurasi aplikasi Lapas Kelas IIA Subang.
 *
 * CARA PAKAI DI HOSTINGER:
 * 1. Buat database di hPanel > Databases > MySQL Databases.
 * 2. Isi DB_NAME, DB_USER, DB_PASS sesuai data dari hPanel.
 * 3. Sesuaikan BASE_URL dengan domain Anda (tanpa trailing slash).
 */

// ---------------------------------------------------------------------
// Mode aplikasi
// ---------------------------------------------------------------------
define('APP_ENV', 'production');          // production | development
define('APP_DEBUG', false);               // true HANYA saat development
define('APP_NAME', 'Lapas Kelas IIA Subang');
define('APP_ORG', 'Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia');
define('APP_TIMEZONE', 'Asia/Jakarta');
define('APP_SECRET', 'ganti-dengan-string-acak-minimal-32-karakter');

// ---------------------------------------------------------------------
// Driver database: 'mysql' (produksi/Hostinger) atau 'sqlite' (uji lokal)
// ---------------------------------------------------------------------
define('DB_DRIVER', 'mysql');

// MySQL (Hostinger: hPanel > Databases > MySQL Databases)
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'u123456789_knjp_lapas');
define('DB_USER', 'u123456789_petugas_lp');
define('DB_PASS', 'ISI_PASSWORD_DATABASE_DARI_HPANEL');
define('DB_CHARSET', 'utf8mb4');

// SQLite (hanya dipakai bila DB_DRIVER = 'sqlite')
define('DB_SQLITE_PATH', dirname(__DIR__) . '/database/lapas.sqlite');


// ---------------------------------------------------------------------
// Base URL — sesuaikan dengan domain Anda
// Contoh: https://lapassubang.go.id  atau  https://domain.com/lapas-subang
// ---------------------------------------------------------------------
define('BASE_URL', 'https://lpsubang.com');

// ---------------------------------------------------------------------
// Subdomain layanan kunjungan (aplikasi terpisah)
// ---------------------------------------------------------------------
define('KUNJUNGAN_URL', 'https://kunjungan.lpsubang.com');

/**
 * URL layanan kunjungan eksternal (subdomain terpisah).
 */
function kunjungan_url(string $path = ''): string
{
    return rtrim(KUNJUNGAN_URL, '/') . '/' . ltrim($path, '/');
}

// ---------------------------------------------------------------------
// Keamanan & session
// ---------------------------------------------------------------------
define('SESSION_NAME', 'LAPASSUBANG_SESS');
define('SESSION_LIFETIME', 7200);         // detik (2 jam)
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);

// ---------------------------------------------------------------------
// Upload
// ---------------------------------------------------------------------
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);   // 2 MB
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp', 'svg']);
define('ALLOWED_DOC_EXT', ['jpg', 'jpeg', 'png', 'pdf']);
define('ALLOWED_LETTER_EXT', ['pdf', 'doc', 'docx']);

// ---------------------------------------------------------------------
// Branding default (dapat diganti dari CMS > Branding)
// ---------------------------------------------------------------------
define('DEFAULT_LOGO', 'img/logo-kemenimipas.png');
define('DEFAULT_FAVICON', 'img/logo-kemenimipas.png');

// ---------------------------------------------------------------------
// Kuota kunjungan default
// ---------------------------------------------------------------------
define('VISIT_QUOTA_DEFAULT', 40);
define('VISIT_SESSIONS', [
    'pagi'  => ['mulai' => '08:00', 'selesai' => '10:00', 'label' => 'Sesi Pagi (08.00 - 10.00 WIB)'],
    'siang' => ['mulai' => '10:00', 'selesai' => '11:30', 'label' => 'Sesi Siang (10.00 - 11.30 WIB)'],
]);

// ---------------------------------------------------------------------
// Zona waktu & error handling
// ---------------------------------------------------------------------
date_default_timezone_set(APP_TIMEZONE);

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

// ---------------------------------------------------------------------
// Bootstrap
// ---------------------------------------------------------------------
require_once __DIR__ . '/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/queries.php';
require_once dirname(__DIR__) . '/includes/captcha.php';
require_once dirname(__DIR__) . '/includes/mailer.php';
require_once dirname(__DIR__) . '/includes/fonnte.php';
require_once dirname(__DIR__) . '/includes/image.php';
require_once dirname(__DIR__) . '/includes/instagram.php';
require_once dirname(__DIR__) . '/includes/youtube.php';

// Session harus aktif agar CSRF token & flash message bekerja
session_start_safe();



