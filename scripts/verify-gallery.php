<?php
/**
 * Uji fitur galeri v4: kompresi gambar, thumbnail, dan Instagram.
 * Pemakaian: php scripts/verify-gallery.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-gal.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

function gq(string $url, ?array $post = null): array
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

// =====================================================================
echo "== HELPER INSTAGRAM ==\n";
cek('URL /p/ valid', ig_is_valid('https://www.instagram.com/p/ABC123xyz/'));
cek('URL /reel/ valid', ig_is_valid('https://www.instagram.com/reel/CxYz789/'));
cek('URL dengan query valid', ig_is_valid('https://instagram.com/p/AbC123/?utm_source=ig_web'));
cek('URL bukan IG ditolak', !ig_is_valid('https://facebook.com/p/abc'));
cek('URL profil ditolak', !ig_is_valid('https://www.instagram.com/lapassubang/'));
cek('shortcode diambil', ig_shortcode('https://www.instagram.com/p/ABC123xyz/') === 'ABC123xyz');
cek('kanonik tanpa query', ig_canonical('https://instagram.com/p/XyZ/?utm=x') === 'https://www.instagram.com/p/XyZ/');
cek('thumbnail terbentuk', str_contains((string) ig_thumbnail('https://www.instagram.com/p/ABC/'), 'ABC'));

// =====================================================================
echo "\n== KOMPRESI GAMBAR ==\n";
cek('GD tersedia', img_gd_available());

if (img_gd_available()) {
    $tmp = tempnam(sys_get_temp_dir(), 'big') . '.jpg';
    $im = imagecreatetruecolor(3000, 2000);
    imagefill($im, 0, 0, imagecolorallocate($im, 20, 60, 120));
    imagejpeg($im, $tmp, 95);
    imagedestroy($im);

    $before = filesize($tmp);
    $result = img_compress($tmp);

    cek('kompresi berhasil', (bool) $result);
    if ($result) {
        $info = getimagesize($result['path']);
        cek('lebar <= 1600px', $info[0] <= 1600, $info[0] . 'px');
        cek('tinggi <= 1600px', $info[1] <= 1600, $info[1] . 'px');
        cek('ukuran mengecil', $result['bytes'] < $before, human_size($before) . ' -> ' . human_size($result['bytes']));
        cek('konversi ke WebP', $result['ext'] === 'webp', $result['ext']);
        @unlink($result['path']);
    }
    @unlink($tmp);

    $src = tempnam(sys_get_temp_dir(), 'src') . '.jpg';
    $im = imagecreatetruecolor(1200, 800);
    imagefill($im, 0, 0, imagecolorallocate($im, 200, 100, 50));
    imagejpeg($im, $src, 90);
    imagedestroy($im);

    $dir = UPLOAD_PATH . '/media';
    $thumb = img_thumbnail($src, $dir, 480);
    cek('thumbnail dibuat', (bool) $thumb);
    if ($thumb) {
        $ti = getimagesize($dir . '/' . $thumb);
        cek('thumbnail persegi 480px', $ti[0] === 480 && $ti[1] === 480, $ti[0] . 'x' . $ti[1]);
        @unlink($dir . '/' . $thumb);
    }
    @unlink($src);

// =====================================================================
echo "\n== CMS GALERI ==\n";
$login = gq("$base/admin/login.php");
gq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

$page = gq("$base/admin/galeri.php");
cek('halaman galeri terbuka', $page['code'] === 200);
cek('opsi Instagram ada', str_contains($page['body'], 'Instagram (URL)'));
cek('filter Instagram ada', str_contains($page['body'], 'tipe=instagram'));
cek('field URL Instagram', str_contains($page['body'], 'ig_url'));

echo "\n== VALIDASI URL INSTAGRAM ==\n";
$bad = gq("$base/admin/galeri.php", [
    '_token'    => tk($page['body']),
    'id'        => 0,
    'judul'     => 'Uji IG salah',
    'tipe'      => 'instagram',
    'video_url' => 'https://facebook.com/salah',
    'is_active' => 1,
]);
cek('URL salah ditolak', str_contains($bad['body'], 'tidak valid'));

echo "\n== TAMBAH POST INSTAGRAM ==\n";
$page2 = gq("$base/admin/galeri.php");
$ok = gq("$base/admin/galeri.php", [
    '_token'    => tk($page2['body']),
    'id'        => 0,
    'judul'     => 'Post Instagram Uji',
    'deskripsi' => 'Uji integrasi',
    'tipe'      => 'instagram',
    'video_url' => 'https://www.instagram.com/p/TestAbc123/?utm_source=ig',
    'urutan'    => 99,
    'is_active' => 1,
]);
cek('post IG tersimpan', str_contains($ok['body'], 'Post Instagram Uji'));

$row = fetch_one("SELECT * FROM gallery WHERE judul = 'Post Instagram Uji'");
cek('tipe = instagram', ($row['tipe'] ?? '') === 'instagram');
cek('URL dinormalkan', ($row['video_url'] ?? '') === 'https://www.instagram.com/p/TestAbc123/');

echo "\n== TAMPIL DI PUBLIK ==\n";
$pub = gq("$base/galeri.php");
cek('kartu IG tampil', str_contains($pub['body'], 'Post Instagram Uji'));
cek('tautan IG benar', str_contains($pub['body'], 'instagram.com/p/TestAbc123'));

// bersihkan
if ($row) {
    db_delete('gallery', 'id = ?', [(int) $row['id']]);
}

echo "\n=================================\n";
echo $fail === 0 ? "FITUR GALERI LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);

}
