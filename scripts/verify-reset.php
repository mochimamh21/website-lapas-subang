<?php
/**
 * Uji alur lupa password -> reset -> login.
 * Pemakaian: php scripts/verify-reset.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
require dirname(__DIR__) . '/config/config.php';

function rc(string $url, ?array $post = null, string $jar = ''): array
{
    global $defaultJar;
    $useJar = $jar !== '' ? $jar : $defaultJar;

    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_COOKIEJAR      => $useJar,
        CURLOPT_COOKIEFILE     => $useJar,
    ];
    if ($post !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($post);
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string) $body];
}

function tk(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

$fail = 0;
function cek(string $l, bool $ok, string $x = ''): void
{
    global $fail;
    printf("%-52s %s %s\n", $l, $ok ? 'OK  ' : 'FAIL', $x);
    if (!$ok) $fail++;
}

$jar = sys_get_temp_dir() . '/lapas-rst.txt';
@unlink($jar);
$defaultJar = $jar;

// --- pakai user humas agar admin tidak terganggu
$user = fetch_one("SELECT * FROM users WHERE username = 'humas'");
cek('user humas ditemukan', (bool) $user);

$oldHash = $user['password_hash'];

// --- buat token reset langsung di DB
$token = bin2hex(random_bytes(32));
db_delete('password_resets', 'user_id = ?', [(int) $user['id']]);
db_insert('password_resets', [
    'user_id'    => (int) $user['id'],
    'token_hash' => hash('sha256', $token),
    'expires_at' => date('Y-m-d H:i:s', time() + 3600),
]);

echo "== HALAMAN RESET ==\n";
$page = rc("$base/admin/reset-password.php?token=" . urlencode($token));
cek('halaman reset terbuka', $page['code'] === 200 && str_contains($page['body'], 'Reset Kata Sandi'));
cek('form password tampil', str_contains($page['body'], 'name="password"'));
cek('form konfirmasi tampil', str_contains($page['body'], 'name="password_confirm"'));

echo "\n== VALIDASI ==\n";
$pendek = rc("$base/admin/reset-password.php", [
    '_token'           => tk($page['body']),
    'token'            => $token,
    'password'         => '123',
    'password_confirm' => '123',
]);
cek('password < 8 karakter ditolak', str_contains($pendek['body'], 'minimal 8 karakter'));

$page2 = rc("$base/admin/reset-password.php?token=" . urlencode($token));
$beda = rc("$base/admin/reset-password.php", [
    '_token'           => tk($page2['body']),
    'token'            => $token,
    'password'         => 'PasswordBaru123',
    'password_confirm' => 'PasswordLain456',
]);
cek('konfirmasi tidak sama ditolak', str_contains($beda['body'], 'tidak sama'));

echo "\n== SIMPAN PASSWORD BARU ==\n";
$page3 = rc("$base/admin/reset-password.php?token=" . urlencode($token));
$ok = rc("$base/admin/reset-password.php", [
    '_token'           => tk($page3['body']),
    'token'            => $token,
    'password'         => 'PasswordBaru123',
    'password_confirm' => 'PasswordBaru123',
]);
cek('password berhasil diubah', str_contains($ok['body'], 'berhasil diperbarui'));

$updated = fetch_one('SELECT password_hash FROM users WHERE id = ?', [(int) $user['id']]);
cek('hash berubah di database', $updated['password_hash'] !== $oldHash);
cek('password baru valid', password_verify('PasswordBaru123', $updated['password_hash']));

echo "\n== TOKEN SEKALI PAKAI ==\n";
$ulang = rc("$base/admin/reset-password.php?token=" . urlencode($token));
cek('token tidak bisa dipakai ulang', str_contains($ulang['body'], 'tidak valid'));

echo "\n== LOGIN DENGAN PASSWORD BARU ==\n";
$jar2 = sys_get_temp_dir() . '/lapas-rst2.txt';
@unlink($jar2);
$login = rc("$base/admin/login.php", null, $jar2);
$masuk = rc("$base/admin/login.php", [
    '_token'   => tk($login['body']),
    'username' => 'humas',
    'password' => 'PasswordBaru123',
], $jar2);
cek('login berhasil dengan password baru', str_contains($masuk['body'], 'Dashboard'));

echo "\n== KEMBALIKAN ==\n";
db_update('users', ['password_hash' => $oldHash], 'id = :wid', ['wid' => (int) $user['id']]);
db_delete('password_resets', 'user_id = ?', [(int) $user['id']]);
cek('password dikembalikan', true);

echo "\n=================================\n";
echo $fail === 0 ? "ALUR LUPA PASSWORD LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
