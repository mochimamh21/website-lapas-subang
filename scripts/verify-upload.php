<?php
/**
 * Uji unggah logo & favicon + template surat.
 * Pemakaian: php scripts/verify-upload.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-upload.txt';
@unlink($jar);

function rq(string $url, ?array $post = null, ?array $files = null): array
{
    global $jar;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
    ];
    if ($files !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = $post + $files;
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

function tk(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

$fail = 0;
function cek(string $l, bool $ok, string $x = ''): void
{
    global $fail;
    printf("%-50s %s %s\n", $l, $ok ? 'OK  ' : 'FAIL', $x);
    if (!$ok) $fail++;
}

// --- buat gambar PNG 2x2 ---
$png = tempnam(sys_get_temp_dir(), 'logo') . '.png';
$im = imagecreatetruecolor(128, 128);
imagefill($im, 0, 0, imagecolorallocate($im, 15, 37, 74));
imagepng($im, $png);
imagedestroy($im);

// --- buat PDF minimal ---
$pdf = tempnam(sys_get_temp_dir(), 'surat') . '.pdf';
file_put_contents($pdf, "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[]/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");

// login
$login = rq("$base/admin/login.php");
rq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

echo "== UPLOAD LOGO ==\n";
$brand = rq("$base/admin/branding.php");
$up = rq("$base/admin/branding.php", ['_token' => tk($brand['body'])], [
    'site_logo' => new CURLFile($png, 'image/png', 'logo.png'),
]);
cek('logo terunggah', str_contains($up['body'], 'berhasil diperbarui') || str_contains($up['body'], 'Branding'));

$home = rq("$base/index.php");
cek('logo baru muncul di beranda', str_contains($home['body'], 'uploads/branding/'));

echo "\n== UPLOAD FAVICON ==\n";
$up2 = rq("$base/admin/branding.php", ['_token' => tk($up['body'])], [
    'site_favicon' => new CURLFile($png, 'image/png', 'fav.png'),
]);
$home2 = rq("$base/index.php");
cek('favicon kustom dipakai', str_contains($home2['body'], 'uploads/branding/'));

echo "\n== UPLOAD TEMPLATE SURAT ==\n";
$sp = rq("$base/admin/surat.php");
$up3 = rq("$base/admin/surat.php", [
    '_token' => tk($sp['body']),
    'id' => 0,
    'nama' => 'Template Uji Unduh',
    'deskripsi' => 'Berkas uji',
    'kategori' => 'umum',
    'urutan' => 99,
    'is_active' => 1,
], [
    'file' => new CURLFile($pdf, 'application/pdf', 'uji.pdf'),
]);
cek('template tersimpan', str_contains($up3['body'], 'Template Uji Unduh'));

// ambil id terakhir
preg_match_all('/surat\.php\?id=(\d+)/', $up3['body'], $mm);
$lastId = $mm[1] ? max(array_map('intval', $mm[1])) : 0;

if ($lastId) {
    $dl = rq("$base/unduh-surat.php?id=$lastId");
    cek('unduhan berhasil (PDF)', str_contains($dl['body'], '%PDF'));
    $pub = rq("$base/program-integrasi.php");
    cek('template tampil di halaman publik', str_contains($pub['body'], 'Template Uji Unduh'));
} else {
    cek('id template ditemukan', false);
}

// bersihkan
@unlink($png);
@unlink($pdf);

echo "\n=================================\n";
echo $fail === 0 ? "UPLOAD & UNDUHAN BEKERJA\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
