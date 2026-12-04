<?php
/**
 * Uji upload foto end-to-end: kompresi + thumbnail + tampil di publik.
 * Pemakaian: php scripts/verify-upload-gallery.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-upgal.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

function uq(string $url, ?array $post = null, ?array $files = null): array
{
    global $jar;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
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

// --- siapkan gambar uji besar ---
$tmp = tempnam(sys_get_temp_dir(), 'upl') . '.jpg';
$im = imagecreatetruecolor(2800, 1800);
imagefill($im, 0, 0, imagecolorallocate($im, 15, 37, 74));
imagejpeg($im, $tmp, 92);
imagedestroy($im);
$beforeSize = filesize($tmp);

echo "== UPLOAD FOTO ==\n";
$login = uq("$base/admin/login.php");
uq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

$page = uq("$base/admin/galeri.php");
$judul = 'Foto Uji Kompresi ' . date('His');

$res = uq("$base/admin/galeri.php", [
    '_token'           => tk($page['body']),
    'id'               => 0,
    'judul'            => $judul,
    'deskripsi'        => 'Uji kompresi otomatis',
    'tipe'             => 'foto',
    'album_id'         => 1,
    'tanggal_kegiatan' => date('Y-m-d'),
    'urutan'           => 98,
    'is_active'        => 1,
], [
    'file' => new CURLFile($tmp, 'image/jpeg', 'uji.jpg'),
]);

cek('upload berhasil', str_contains($res['body'], $judul));

$row = fetch_one("SELECT * FROM gallery WHERE judul = ?", [$judul]);
cek('data tersimpan', (bool) $row);

if ($row) {
    $filePath = UPLOAD_PATH . '/media/' . $row['file'];
    cek('file ada di server', is_file($filePath));

    if (is_file($filePath)) {
        $info = getimagesize($filePath);
        cek('dikompres <= 1600px', $info[0] <= 1600, $info[0] . 'x' . $info[1]);
        cek('ukuran mengecil', filesize($filePath) < $beforeSize,
            human_size($beforeSize) . ' -> ' . human_size((int) filesize($filePath)));
        cek('format WebP', str_ends_with($row['file'], '.webp'), $row['file']);
    }

    cek('thumbnail dibuat', !empty($row['thumb']));
    if (!empty($row['thumb'])) {
        $tp = UPLOAD_PATH . '/media/' . $row['thumb'];
        cek('file thumbnail ada', is_file($tp));
        if (is_file($tp)) {
            $ti = getimagesize($tp);
            cek('thumbnail 480x480', $ti[0] === 480 && $ti[1] === 480, $ti[0] . 'x' . $ti[1]);
        }
    }

    echo "\n== TAMPIL DI PUBLIK ==\n";
    $pub = uq("$base/galeri.php");
    cek('judul tampil di galeri', str_contains($pub['body'], $judul));
    cek('pakai thumbnail', str_contains($pub['body'], (string) $row['thumb']));

    echo "\n== HAPUS ==\n";
    $adminPage = uq("$base/admin/galeri.php");
    uq("$base/admin/galeri.php", [
        '_token' => tk($adminPage['body']),
        'id'     => (int) $row['id'],
        'aksi'   => 'hapus',
    ]);
    $gone = fetch_one("SELECT * FROM gallery WHERE id = ?", [(int) $row['id']]);
    cek('data terhapus', $gone === null);
    cek('file terhapus', !is_file($filePath));
}

@unlink($tmp);

echo "\n=================================\n";
echo $fail === 0 ? "UPLOAD GALERI LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
