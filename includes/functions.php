<?php
/**
 * Helper umum: escaping, URL, tanggal, upload, flash message, paginasi.
 */

// ---------------------------------------------------------------------
// Escaping & URL
// ---------------------------------------------------------------------
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * URL aset statis dengan cache-busting (mtime file).
 * Mencegah browser memakai versi lama setelah file diperbarui.
 */
function asset(string $path): string
{
    $relative = ltrim($path, '/');
    $file     = dirname(__DIR__) . '/assets/' . $relative;

    $version = is_file($file) ? filemtime($file) : null;

    return base_url('assets/' . $relative) . ($version ? '?v=' . $version : '');
}

function upload_url(?string $path, string $folder = 'media'): string
{
    if (!$path) {
        return asset('img/placeholder.jpg');
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return base_url('uploads/' . trim($folder, '/') . '/' . ltrim($path, '/'));
}

/**
 * URL logo situs (fallback ke default bila belum diunggah).
 */
function logo_url(): string
{
    $logo = setting('site_logo');
    return $logo ? upload_url($logo, 'branding') : asset(DEFAULT_LOGO);
}

/**
 * URL favicon situs (fallback ke logo, lalu default).
 */
function favicon_url(): string
{
    $fav = setting('site_favicon');
    if ($fav) {
        return upload_url($fav, 'branding');
    }
    $logo = setting('site_logo');
    return $logo ? upload_url($logo, 'branding') : asset(DEFAULT_FAVICON);
}

function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#i', $path) ? $path : base_url($path)));
    exit;
}

function is_active_page(string $page): bool
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
    return $current === $page;
}

function old(string $key, string $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

// ---------------------------------------------------------------------
// Input
// ---------------------------------------------------------------------
function input(string $key, $default = null)
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $value;
}

function input_int(string $key, int $default = 0): int
{
    return (int) ($_POST[$key] ?? $_GET[$key] ?? $default);
}

function only_digits(?string $value): string
{
    return preg_replace('/\D+/', '', (string) $value);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): string
{
    $base = $slug;
    $i = 2;

    while (true) {
        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE slug = ?";
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        if ((int) db_value($sql, $params) === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

// ---------------------------------------------------------------------
// Flash message
// ---------------------------------------------------------------------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// ---------------------------------------------------------------------
// Tanggal & teks
// ---------------------------------------------------------------------
define('HARI_ID', ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
define('BULAN_ID', [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
]);


function tanggal_id(?string $date, bool $withDay = false): string
{
    if (!$date || $date === '0000-00-00') {
        return '-';
    }
    $ts = strtotime($date);
    if (!$ts) {
        return '-';
    }
    $text = date('j', $ts) . ' ' . BULAN_ID[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $withDay ? HARI_ID[(int) date('w', $ts)] . ', ' . $text : $text;
}

function waktu_id(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    return tanggal_id($datetime) . ' • ' . date('H:i', strtotime($datetime)) . ' WIB';
}

function excerpt(?string $text, int $limit = 160): string
{
    $text = trim(strip_tags((string) $text));
    $text = preg_replace('/\s+/', ' ', $text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $limit), ' ,.;:') . '…';
}

function rupiah($number): string
{
    if ($number === null || $number === '') {
        return '-';
    }
    return 'Rp ' . number_format((float) $number, 0, ',', '.');
}

function badge_status_visit(?string $status): array
{
    return match ($status ?? '') {
        'approved'   => ['label' => 'Disetujui', 'class' => 'badge-success', 'icon' => 'check_circle'],
        'pending'    => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-warning', 'icon' => 'hourglass_top'],
        'rejected'   => ['label' => 'Ditolak', 'class' => 'badge-danger', 'icon' => 'cancel'],
        'checked_in' => ['label' => 'Sudah Check-in', 'class' => 'badge-gold', 'icon' => 'qr_code_scanner'],
        'done'       => ['label' => 'Selesai', 'class' => 'badge-neutral', 'icon' => 'task_alt'],
        default      => ['label' => ucfirst($status), 'class' => 'badge-neutral', 'icon' => 'info'],
    };
}

function badge_status_complaint(?string $status): array
{
    return match ($status ?? '') {
        'baru'     => ['label' => 'Baru', 'class' => 'badge-warning', 'icon' => 'fiber_new'],
        'diproses' => ['label' => 'Diproses', 'class' => 'badge-gold', 'icon' => 'autorenew'],
        'selesai'  => ['label' => 'Selesai', 'class' => 'badge-success', 'icon' => 'task_alt'],
        'ditolak'  => ['label' => 'Ditolak', 'class' => 'badge-danger', 'icon' => 'block'],
        default    => ['label' => ucfirst($status), 'class' => 'badge-neutral', 'icon' => 'info'],
    };
}

// ---------------------------------------------------------------------
// Upload file
// ---------------------------------------------------------------------
function upload_file(array $file, string $folder, array $allowedExt = ALLOWED_IMAGE_EXT, bool $compress = true): ?string
{
    if (!isset($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        flash('error', 'Gagal mengunggah berkas (kode: ' . $file['error'] . ').');
        return null;
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        flash('error', 'Ukuran berkas melebihi batas ' . (MAX_UPLOAD_SIZE / 1024 / 1024) . ' MB.');
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        flash('error', 'Format berkas tidak diizinkan. Gunakan: ' . implode(', ', $allowedExt) . '.');
        return null;
    }

    $dir = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR . trim($folder, '/\\');
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        flash('error', 'Folder unggahan tidak dapat dibuat.');
        return null;
    }

    $filename = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $dir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        flash('error', 'Berkas gagal disimpan di server.');
        return null;
    }

    // --- Kompresi gambar (resize + WebP) ---
    if ($compress && in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
        $result = img_compress($target);
        if ($result) {
            $filename = basename($result['path']);
        }
    }

    return $filename;
}

function delete_upload(?string $filename, string $folder = 'media'): void
{
    if (!$filename) {
        return;
    }
    $path = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR . trim($folder, '/\\') . DIRECTORY_SEPARATOR . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

// ---------------------------------------------------------------------
// Token & kode
// ---------------------------------------------------------------------
function generate_token(): string
{
    return bin2hex(random_bytes(16));
}

function generate_ticket_code(): string
{
    return 'LPS-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
}

function generate_report_code(string $prefix = 'ADU'): string
{
    return $prefix . '-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
}

// ---------------------------------------------------------------------
// Paginasi
// ---------------------------------------------------------------------
function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($total / max(1, $perPage)));
    $currentPage = min(max(1, $currentPage), $totalPages);

    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => ($currentPage - 1) * $perPage,
        'from'         => $total === 0 ? 0 : (($currentPage - 1) * $perPage) + 1,
        'to'           => min($currentPage * $perPage, $total),
    ];
}

// ---------------------------------------------------------------------
// Pengaturan situs
// ---------------------------------------------------------------------
function setting(string $key, $default = null)
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        try {
            foreach (db_all('SELECT setting_key, setting_value FROM settings') as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }

    return $cache[$key] ?? $default;
}

function settings_group(string $group): array
{
    $result = [];
    foreach (db_all('SELECT setting_key, setting_value FROM settings WHERE setting_group = ?', [$group]) as $row) {
        $result[$row['setting_key']] = $row['setting_value'];
    }
    return $result;
}

// ---------------------------------------------------------------------
// Log aktivitas
// ---------------------------------------------------------------------
function log_activity(string $aksi, string $modul, ?int $refId = null, ?string $keterangan = null): void
{
    try {
        db_insert('activity_logs', [
            'user_id'    => $_SESSION['user']['id'] ?? null,
            'aksi'       => $aksi,
            'modul'      => $modul,
            'ref_id'     => $refId,
            'keterangan' => $keterangan,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        // log tidak boleh menghentikan alur utama
    }
}

// ---------------------------------------------------------------------
// CSRF
// ---------------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

