<?php
/**
 * Uji 6 fitur baru (v2).
 * Pemakaian: php scripts/verify-features.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-v2.txt';
@unlink($jar);

function r(string $url, ?array $post = null, ?array $file = null): array
{
    global $jar;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
    ];
    if ($file !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = $post + $file;
    } elseif ($post !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($post);
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string) $body];
}

function tok(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

$fail = 0;
function cek(string $label, bool $ok, string $extra = ''): void
{
    global $fail;
    printf("%-52s %s %s\n", $label, $ok ? 'OK  ' : 'FAIL', $extra);
    if (!$ok) {
        $fail++;
    }
}

// =====================================================================
echo "== 1. BRANDING (logo & favicon) ==\n";
$home = r("$base/index.php");
cek('favicon terpasang di head', str_contains($home['body'], 'rel="icon"'));
cek('apple-touch-icon ada', str_contains($home['body'], 'apple-touch-icon'));
cek('logo dirender', str_contains($home['body'], 'logo-kemenimipas'));

$login = r("$base/admin/login.php");
r("$base/admin/login.php", ['_token' => tok($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

$brand = r("$base/admin/branding.php");
cek('halaman Branding dapat dibuka', $brand['code'] === 200 && str_contains($brand['body'], 'Logo Situs'));
cek('form favicon tersedia', str_contains($brand['body'], 'site_favicon'));

// =====================================================================
echo "\n== 2. TATA NILAI PRIMA ==\n";
$profil = r("$base/profil.php");
cek('judul "Tata Nilai PRIMA"', str_contains($profil['body'], 'Tata Nilai PRIMA'));
cek('tidak ada lagi "PASTI"', !str_contains($profil['body'], 'Tata Nilai PASTI'));
foreach (['Profesional', 'Responsif', 'Integritas', 'Modern', 'Akuntabel'] as $v) {
    cek("nilai $v ada", str_contains($profil['body'], $v));
}

// =====================================================================
echo "\n== 3. TRACKER INTEGRASI DIHAPUS ==\n";
$integ = r("$base/program-integrasi.php");
cek('form cek status TIDAK ada', !str_contains($integ['body'], 'Cek Status Usulan'));
cek('teks tracker TIDAK ada', !str_contains($integ['body'], 'Nomor Register WBP / NIK Penjamin'));

// =====================================================================
echo "\n== 4. TEMPLATE SURAT ==\n";
cek('section template surat tampil', str_contains($integ['body'], 'Template Surat untuk Keluarga'));
cek('template contoh muncul', str_contains($integ['body'], 'Surat Jaminan Keluarga'));

$suratAdmin = r("$base/admin/surat.php");
cek('CMS Template Surat dapat dibuka', $suratAdmin['code'] === 200 && str_contains($suratAdmin['body'], 'Daftar Template'));

// =====================================================================
echo "\n== 5. PERMISSION CHECKBOX ==\n";
$users = r("$base/admin/pengguna.php");
cek('halaman Pengguna dapat dibuka', $users['code'] === 200);
cek('checkbox permission ada', str_contains($users['body'], 'permissions[]'));
cek('label "Hak Akses Modul"', str_contains($users['body'], 'Hak Akses Modul'));
cek('tombol Pilih semua', str_contains($users['body'], 'Pilih semua'));

// =====================================================================
echo "\n== 6. SEO BERITA ==\n";
preg_match('/berita-detail\.php\?slug=([a-z0-9-]+)/', $home['body'], $m);
$slug = $m[1] ?? 'razia-gabungan-zero-halinar';
$detail = r("$base/berita-detail.php?slug=" . urlencode($slug));

cek('canonical tag', str_contains($detail['body'], 'rel="canonical"'));
cek('og:type article', str_contains($detail['body'], 'og:type" content="article'));
cek('og:image', str_contains($detail['body'], 'og:image'));
cek('twitter:card', str_contains($detail['body'], 'twitter:card'));
cek('JSON-LD NewsArticle', str_contains($detail['body'], 'NewsArticle'));
cek('article:published_time', str_contains($detail['body'], 'article:published_time'));
cek('meta keywords', str_contains($detail['body'], 'name="keywords"'));
cek('meta robots', str_contains($detail['body'], 'name="robots"'));

echo "\n=================================\n";
echo $fail === 0 ? "SEMUA FITUR V2 LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
