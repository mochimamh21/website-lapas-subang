<?php
/**
 * Uji bulk action berita & galeri + validasi logo PNG.
 * Pemakaian: php scripts/verify-bulk.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-bulk.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

function bq(string $url, ?array $post = null): array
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

$login = bq("$base/admin/login.php");
bq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

echo "== UI BULK BERITA ==\n";
$berita = bq("$base/admin/berita.php");
cek('form bulk ada', str_contains($berita['body'], 'formBulkBerita'));
cek('checkbox pilih semua', str_contains($berita['body'], 'checkAllBerita'));
cek('checkbox per baris', str_contains($berita['body'], 'checkRowBerita'));
cek('dropdown aksi', str_contains($berita['body'], 'bulkActionBerita'));
cek('opsi Terbitkan', str_contains($berita['body'], 'value="publish"'));
cek('opsi Hapus', str_contains($berita['body'], 'value="hapus"'));

echo "\n== UI BULK GALERI ==\n";
$galeri = bq("$base/admin/galeri.php");
cek('form bulk ada', str_contains($galeri['body'], 'formBulkGaleri'));
cek('checkbox pilih semua', str_contains($galeri['body'], 'checkAllGaleri'));
cek('checkbox per kartu', str_contains($galeri['body'], 'checkRowGaleri'));
cek('opsi Aktifkan', str_contains($galeri['body'], 'value="aktif"'));

echo "\n== UJI BULK BERITA ==\n";
$rows = fetch_all("SELECT id FROM news ORDER BY id LIMIT 2");
$ids  = array_map('intval', array_column($rows, 'id'));

if (count($ids) >= 2) {
    $in = implode(',', $ids);

    bq("$base/admin/berita.php", [
        '_token' => tk($berita['body']),
        'aksi' => 'bulk', 'bulk_action' => 'draft', 'ids' => $ids,
    ]);
    $after = fetch_all("SELECT status FROM news WHERE id IN ($in)");
    cek('bulk jadikan draf', count(array_filter($after, static fn($r) => $r['status'] === 'draft')) === count($ids));

    bq("$base/admin/berita.php", [
        '_token' => tk(bq("$base/admin/berita.php")['body']),
        'aksi' => 'bulk', 'bulk_action' => 'publish', 'ids' => $ids,
    ]);
    $after2 = fetch_all("SELECT status FROM news WHERE id IN ($in)");
    cek('bulk terbitkan', count(array_filter($after2, static fn($r) => $r['status'] === 'published')) === count($ids));
} else {
    cek('data berita cukup', false);
}

echo "\n== UJI BULK GALERI ==\n";
$gRows = fetch_all("SELECT id FROM gallery ORDER BY id LIMIT 2");
$gIds  = array_map('intval', array_column($gRows, 'id'));

if (count($gIds) >= 2) {
    $gIn = implode(',', $gIds);

    bq("$base/admin/galeri.php", [
        '_token' => tk(bq("$base/admin/galeri.php")['body']),
        'aksi' => 'bulk', 'bulk_action' => 'nonaktif', 'ids' => $gIds,
    ]);
    $gAfter = fetch_all("SELECT is_active FROM gallery WHERE id IN ($gIn)");
    cek('bulk nonaktifkan', count(array_filter($gAfter, static fn($r) => (int) $r['is_active'] === 0)) === count($gIds));

    bq("$base/admin/galeri.php", [
        '_token' => tk(bq("$base/admin/galeri.php")['body']),
        'aksi' => 'bulk', 'bulk_action' => 'aktif', 'ids' => $gIds,
    ]);
    $gAfter2 = fetch_all("SELECT is_active FROM gallery WHERE id IN ($gIn)");
    cek('bulk aktifkan', count(array_filter($gAfter2, static fn($r) => (int) $r['is_active'] === 1)) === count($gIds));
} else {
    cek('data galeri cukup', false);
}

echo "\n== BULK TANPA PILIH ==\n";
$kosong = bq("$base/admin/berita.php", [
    '_token' => tk(bq("$base/admin/berita.php")['body']),
    'aksi' => 'bulk', 'bulk_action' => 'publish',
]);
cek('tanpa pilih -> peringatan', str_contains($kosong['body'], 'Pilih minimal satu'));

echo "\n== LOGO PNG ==\n";
$branding = bq("$base/admin/branding.php");
cek('accept PNG pada logo', str_contains($branding['body'], 'accept="image/png,.png"'));
cek('keterangan hanya PNG', str_contains($branding['body'], 'Hanya berkas'));
cek('favicon terima PNG/ICO', str_contains($branding['body'], 'image/x-icon'));

echo "\n== FOOTER ==\n";
$home = bq("$base/index.php");
cek('Masuk CMS hilang', !str_contains($home['body'], 'Masuk CMS'));
cek('catatan SPBE tetap ada', str_contains($home['body'], 'Keamanan Informasi SPBE'));

echo "\n=================================\n";
echo $fail === 0 ? "SEMUA FITUR BULK LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
