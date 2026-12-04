<?php
/**
 * Uji pembatasan hak akses (permission).
 * Pemakaian: php scripts/verify-permissions.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';

function loginAs(string $base, string $user, string $pass): string
{
    $jar = tempnam(sys_get_temp_dir(), 'lapas-perm');
    $ch = curl_init("$base/admin/login.php");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);

    preg_match('/name="_token" value="([^"]+)"/', (string) $body, $m);

    $ch = curl_init("$base/admin/login.php");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            '_token' => $m[1] ?? '',
            'username' => $user,
            'password' => $pass,
        ]),
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    curl_exec($ch);
    curl_close($ch);

    return $jar;
}

function get(string $url, string $jar): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string) $body];
}

$fail = 0;
function cek(string $label, bool $ok, string $extra = ''): void
{
    global $fail;
    printf("%-56s %s %s\n", $label, $ok ? 'OK  ' : 'FAIL', $extra);
    if (!$ok) {
        $fail++;
    }
}

// =====================================================================
echo "== ADMIN (akses penuh) ==\n";
$admin = loginAs($base, 'admin', 'Admin#2025');
$dash = get("$base/admin/index.php", $admin);
cek('dashboard', str_contains($dash['body'], 'Dashboard'));
cek('menu Branding terlihat', str_contains($dash['body'], 'Branding &amp; Logo') || str_contains($dash['body'], 'Branding & Logo'));
cek('menu Template Surat terlihat', str_contains($dash['body'], 'Template Surat'));
cek('menu Pengguna terlihat', str_contains($dash['body'], 'Manajemen Pengguna'));
cek('bisa buka pengguna.php', get("$base/admin/pengguna.php", $admin)['code'] === 200);

// =====================================================================
echo "\n== HUMAS (terbatas) ==\n";
$humas = loginAs($base, 'humas', 'Admin#2025');
$hd = get("$base/admin/index.php", $humas);
cek('dashboard dapat diakses', str_contains($hd['body'], 'Dashboard'));
cek('menu Berita terlihat', str_contains($hd['body'], 'Warta &amp; Berita') || str_contains($hd['body'], 'Warta & Berita'));
cek('menu Template Surat terlihat', str_contains($hd['body'], 'Template Surat'));
cek('menu Pengguna TIDAK terlihat', !str_contains($hd['body'], 'Manajemen Pengguna'));
cek('menu Branding TIDAK terlihat', !str_contains($hd['body'], 'Branding'));
cek('pengguna.php dialihkan (tidak bisa)', !str_contains(get("$base/admin/pengguna.php", $humas)['body'], 'Daftar Pengguna'));
cek('branding.php dialihkan', !str_contains(get("$base/admin/branding.php", $humas)['body'], 'Logo Situs'));
cek('berita.php tetap bisa', get("$base/admin/berita.php", $humas)['code'] === 200);

// =====================================================================
echo "\n== OPERATOR (minimal) ==\n";
$op = loginAs($base, 'operator', 'Admin#2025');
$od = get("$base/admin/index.php", $op);
cek('dashboard dapat diakses', str_contains($od['body'], 'Dashboard'));
cek('menu Integrasi terlihat', str_contains($od['body'], 'Usulan Integrasi'));
cek('menu Berita TIDAK terlihat', !str_contains($od['body'], 'Kategori Berita'));
cek('berita.php dialihkan', !str_contains(get("$base/admin/berita.php", $op)['body'], 'Tulis Berita'));
cek('integrasi.php tetap bisa', get("$base/admin/integrasi.php", $op)['code'] === 200);

echo "\n=================================\n";
echo $fail === 0 ? "PEMBATASAN HAK AKSES BEKERJA\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
