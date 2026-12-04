<?php
/**
 * Autentikasi CMS: session, login, logout, proteksi halaman.
 */

function session_start_safe(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // CLI tidak memerlukan sesi (skrip migrasi/seeder)
    if (PHP_SAPI === 'cli') {
        return;
    }

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (($_SERVER['HTTPS'] ?? '') === 'on'),
    ]);

    session_start();
}

function auth_user(): ?array
{
    session_start_safe();
    return $_SESSION['user'] ?? null;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function auth_role(): string
{
    return auth_user()['role'] ?? 'guest';
}

function auth_can(string ...$roles): bool
{
    return in_array(auth_role(), $roles, true);
}

/**
 * Wajib login. Jika belum, alihkan ke halaman login.
 */
function auth_required(): void
{
    if (!auth_check()) {
        flash('warning', 'Silakan masuk terlebih dahulu.');
        redirect('admin/login.php');
    }

    // sesi kedaluwarsa karena idle
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_LIFETIME) {
        auth_logout();
        flash('warning', 'Sesi Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
        redirect('admin/login.php');
    }

    $_SESSION['last_activity'] = time();
}

/**
 * Wajib salah satu role.
 */
function auth_required_role(string ...$roles): void
{
    auth_required();
    if (!auth_can(...$roles)) {
        http_response_code(403);
        flash('error', 'Anda tidak memiliki hak akses untuk halaman tersebut.');
        redirect('admin/index.php');
    }
}

/**
 * Coba login. Mengembalikan array [success, message].
 */
function auth_attempt(string $username, string $password): array
{
    session_start_safe();

    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'time' => 0];
    if ($attempts['count'] >= MAX_LOGIN_ATTEMPTS && (time() - $attempts['time']) < LOGIN_LOCKOUT_MINUTES * 60) {
        $sisa = ceil((LOGIN_LOCKOUT_MINUTES * 60 - (time() - $attempts['time'])) / 60);
        return [false, "Terlalu banyak percobaan gagal. Coba lagi dalam {$sisa} menit."];
    }

    $user = db_one('SELECT * FROM users WHERE username = ? LIMIT 1', [$username]);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $_SESSION['login_attempts'] = [
            'count' => ($attempts['count'] ?? 0) + 1,
            'time'  => time(),
        ];
        return [false, 'Username atau kata sandi salah.'];
    }

    if ((int) $user['is_active'] !== 1) {
        return [false, 'Akun Anda dinonaktifkan. Hubungi administrator.'];
    }

    // regenerasi ID sesi untuk mencegah session fixation
    session_regenerate_id(true);
    unset($_SESSION['login_attempts']);

    $_SESSION['user'] = [
        'id'          => (int) $user['id'],
        'nama'        => $user['nama'],
        'username'    => $user['username'],
        'role'        => $user['role'],
        'permissions' => $user['permissions'] ?? null,
    ];
    $_SESSION['last_activity'] = time();

    db_query('UPDATE users SET last_login_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $user['id']]);
    log_activity('login', 'auth', (int) $user['id'], 'Login berhasil');

    return [true, 'Berhasil masuk.'];
}

function auth_logout(): void
{
    session_start_safe();
    if (isset($_SESSION['user'])) {
        log_activity('logout', 'auth', (int) $_SESSION['user']['id'], 'Logout');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

/**
 * Label role untuk tampilan.
 */
function role_label(string $role): string
{
    return match ($role) {
        'admin'    => 'Administrator',
        'operator' => 'Operator',
        'humas'    => 'Humas',
        default    => ucfirst($role),
    };
}

// ---------------------------------------------------------------------
// Hak akses per modul (permission checkbox)
// ---------------------------------------------------------------------

/**
 * Daftar semua modul CMS yang dapat diberikan ke pengguna.
 */
function all_modules(): array
{
    return [
        'dashboard'  => 'Dashboard',
        'sambutan'   => 'Sambutan Kalapas',
        'pejabat'    => 'Pejabat Struktural',
        'profil'     => 'Sejarah & Tupoksi',
        'berita'     => 'Warta & Berita',
        'kategori'   => 'Kategori Berita',
        'galeri'     => 'Galeri Foto & Video',
        'produk'     => 'Produk SAE',
        'surat'      => 'Template Surat',
        'integrasi'  => 'Usulan Integrasi',
        'pengaduan'  => 'Pengaduan WBS',
        'pengaturan' => 'Identitas & Kontak',
        'footer'     => 'Pengaturan Footer',
        'branding'   => 'Branding & Logo',
        'faq'        => 'FAQ & Dokumen',
        'pengguna'   => 'Manajemen Pengguna',
    ];
}

/**
 * Permission milik pengguna saat ini.
 * Administrator selalu punya akses penuh.
 */
function auth_permissions(): array
{
    $user = auth_user();
    if (!$user) {
        return [];
    }
    if (($user['role'] ?? '') === 'admin') {
        return array_keys(all_modules());
    }

    $raw = $user['permissions'] ?? null;
    if (!$raw) {
        // fallback default per role
        return match ($user['role'] ?? '') {
            'humas'    => ['dashboard', 'berita', 'kategori', 'galeri', 'produk', 'surat'],
            'operator' => ['dashboard', 'integrasi', 'pengaduan'],
            default    => ['dashboard'],
        };
    }

    $list = json_decode($raw, true);
    return is_array($list) ? $list : [];
}

/**
 * Cek apakah pengguna boleh mengakses modul tertentu.
 */
function can_access(string $module): bool
{
    if (auth_role() === 'admin') {
        return true;
    }
    return in_array($module, auth_permissions(), true);
}

/**
 * Wajib punya akses modul; jika tidak, alihkan ke dashboard.
 */
function require_access(string $module): void
{
    auth_required();
    if (!can_access($module)) {
        flash('error', 'Anda tidak memiliki akses ke modul tersebut.');
        redirect('admin/index.php');
    }
}
