<?php
/**
 * Uji HTTP semua halaman (publik + admin) memakai cookie jar.
 * Pemakaian: php scripts/smoke-test.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8080';
$jar  = sys_get_temp_dir() . '/lapas-cookies.txt';
@unlink($jar);

function http(string $url, ?array $post = null, ?string $jar = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_USERAGENT      => 'LapasSmokeTest/1.0',
    ]);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'body' => (string) $body];
}

$public = [
    'index.php', 'profil.php', 'berita.php', 'galeri.php',
    'program-integrasi.php', 'pengaduan.php', 'lacak-pengaduan.php', 'sitemap.php',
];

$admin = [
    'index.php', 'sambutan.php', 'pejabat.php', 'profil.php', 'berita.php',
    'kategori.php', 'galeri.php', 'produk.php', 'surat.php',
    'integrasi.php', 'pengaduan.php', 'pengaturan.php', 'footer.php',
    'branding.php', 'wa.php', 'faq.php', 'pengguna.php',
    'berita.php?aksi=baru', 'pejabat.php?aksi=baru', 'faq.php?edit_faq=1',
];

$authPages = ['lupa-password.php', 'reset-password.php'];

// Halaman kunjungan kini berada di subdomain terpisah — hanya dicek di lokal
$visitPages = ['kunjungan.php', 'jadwal.php', 'lacak.php', 'tiket.php', 'verifikasi-tiket.php'];

$ok = 0;
$fail = [];

// --- halaman publik ---
echo "== HALAMAN PUBLIK ==\n";
foreach ($public as $p) {
    $r = http("$base/$p", null, $jar);
    $pass = $r['code'] === 200 && strlen($r['body']) > 500;
    printf("%-28s %s  (%d bytes)\n", $p, $pass ? 'OK  ' : 'FAIL', strlen($r['body']));
    $pass ? $ok++ : $fail[] = "publik: $p (HTTP {$r['code']})";
}

// --- halaman kunjungan (legacy, masih tersedia di lokal) ---
echo "\n== HALAMAN KUNJUNGAN (legacy lokal) ==\n";
foreach ($visitPages as $p) {
    $r = http("$base/$p", null, $jar);
    $pass = $r['code'] === 200;
    printf("%-28s %s  (HTTP %d)\n", $p, $pass ? 'OK  ' : 'SKIP', $r['code']);
    if ($pass) {
        $ok++;
    }
}

// --- login ---
echo "\n== LOGIN CMS ==\n";
$login = http("$base/admin/login.php", null, $jar);
preg_match('/name="_token" value="([^"]+)"/', $login['body'], $m);
$token = $m[1] ?? '';

$post = http("$base/admin/login.php", [
    '_token'   => $token,
    'username' => 'admin',
    'password' => 'Admin#2025',
], $jar);

$loggedIn = str_contains($post['body'], 'Dashboard') || str_contains($post['body'], 'CMS Lapas');
echo $loggedIn ? "login          OK\n" : "login          FAIL (HTTP {$post['code']})\n";
$loggedIn ? $ok++ : $fail[] = 'login gagal';

// --- halaman admin (butuh login) ---
echo "\n== HALAMAN CMS ==\n";
foreach ($admin as $p) {
    $r = http("$base/admin/$p", null, $jar);
    $pass = $r['code'] === 200 && strlen($r['body']) > 1000;
    printf("%-28s %s  (%d bytes)\n", $p, $pass ? 'OK  ' : 'FAIL', strlen($r['body']));
    $pass ? $ok++ : $fail[] = "admin: $p (HTTP {$r['code']})";
}

// --- halaman autentikasi publik (tanpa login) ---
echo "\n== HALAMAN AUTENTIKASI ==\n";
$anon = sys_get_temp_dir() . '/lapas-anon.txt';
@unlink($anon);
foreach ($authPages as $p) {
    $r = http("$base/admin/$p", null, $anon);
    $pass = $r['code'] === 200 && strlen($r['body']) > 1000;
    printf("%-28s %s  (%d bytes)\n", $p, $pass ? 'OK  ' : 'FAIL', strlen($r['body']));
    $pass ? $ok++ : $fail[] = "auth: $p (HTTP {$r['code']})";
}

// --- ringkasan ---
echo "\n=================================\n";
echo "LULUS : $ok\n";
echo 'GAGAL : ' . count($fail) . "\n";
foreach ($fail as $f) {
    echo "  - $f\n";
}
exit(count($fail) ? 1 : 0);
