<?php
/**
 * Uji helper YouTube & integrasi form galeri tipe video.
 * Pemakaian: php scripts/verify-youtube.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-yt.txt';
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
    printf("%-58s %s %s\n", $l, $ok ? 'OK  ' : 'FAIL', $x);
    if (!$ok) $fail++;
}

// =====================================================================
echo "== HELPER YOUTUBE: EKSTRAKSI ID ==\n";
cek('watch?v= diterima', yt_is_valid('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
cek('watch dengan param lain', yt_is_valid('https://www.youtube.com/watch?list=abc&v=dQw4w9WgXcQ'));
cek('youtu.be/ diterima', yt_is_valid('https://youtu.be/dQw4w9WgXcQ'));
cek('shorts/ diterima', yt_is_valid('https://www.youtube.com/shorts/dQw4w9WgXcQ'));
cek('embed/ (sudah benar) diterima', yt_is_valid('https://www.youtube.com/embed/dQw4w9WgXcQ'));
cek('URL bukan YouTube ditolak', !yt_is_valid('https://vimeo.com/12345678'));
cek('URL kosong ditolak', !yt_is_valid(''));

echo "\n== HELPER YOUTUBE: KONVERSI KE EMBED ==\n";
cek(
    'watch?v= -> embed',
    yt_canonical('https://www.youtube.com/watch?v=dQw4w9WgXcQ') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);
cek(
    'watch dengan query lain -> embed (ID tetap benar)',
    yt_canonical('https://www.youtube.com/watch?list=abc&v=dQw4w9WgXcQ&t=10s') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);
cek(
    'youtu.be/ -> embed',
    yt_canonical('https://youtu.be/dQw4w9WgXcQ') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);
cek(
    'shorts/ -> embed',
    yt_canonical('https://www.youtube.com/shorts/dQw4w9WgXcQ') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);
cek(
    'embed/ tetap embed (idempoten)',
    yt_canonical('https://www.youtube.com/embed/dQw4w9WgXcQ') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);
cek(
    'URL non-YouTube dikembalikan apa adanya',
    yt_canonical('https://vimeo.com/12345678') === 'https://vimeo.com/12345678'
);

// =====================================================================
echo "\n== CMS GALERI: LOGIN ==\n";
$login = gq("$base/admin/login.php");
gq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);
$page = gq("$base/admin/galeri.php");
cek('halaman galeri terbuka', $page['code'] === 200);
cek('opsi Video ada', str_contains($page['body'], 'Video (YouTube)'));

echo "\n== VALIDASI URL YOUTUBE (SALAH) ==\n";
$bad = gq("$base/admin/galeri.php", [
    '_token'    => tk($page['body']),
    'id'        => 0,
    'judul'     => 'Uji Video Salah',
    'tipe'      => 'video',
    'video_url' => 'https://vimeo.com/salah',
    'is_active' => 1,
]);
cek('URL non-YouTube ditolak', str_contains($bad['body'], 'tidak valid'));

$row = fetch_one("SELECT * FROM gallery WHERE judul = 'Uji Video Salah'");
cek('video salah TIDAK tersimpan ke DB', $row === null);

echo "\n== TAMBAH VIDEO DENGAN LINK 'WATCH' BIASA ==\n";
$page2 = gq("$base/admin/galeri.php");
$ok = gq("$base/admin/galeri.php", [
    '_token'    => tk($page2['body']),
    'id'        => 0,
    'judul'     => 'Video Uji Watch',
    'deskripsi' => 'Uji konversi otomatis',
    'tipe'      => 'video',
    'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    'urutan'    => 1,
    'is_active' => 1,
]);
cek('video tersimpan', str_contains($ok['body'], 'Video Uji Watch'));

$row = fetch_one("SELECT * FROM gallery WHERE judul = 'Video Uji Watch'");
cek('tipe = video', ($row['tipe'] ?? '') === 'video');
cek(
    'link "watch" dikonversi jadi embed di DB',
    ($row['video_url'] ?? '') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);

echo "\n== TAMBAH VIDEO DENGAN LINK youtu.be (SHORT LINK) ==\n";
$page3 = gq("$base/admin/galeri.php");
$ok2 = gq("$base/admin/galeri.php", [
    '_token'    => tk($page3['body']),
    'id'        => 0,
    'judul'     => 'Video Uji Youtube.be',
    'tipe'      => 'video',
    'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
    'urutan'    => 98,
    'is_active' => 1,
]);
cek('video tersimpan', str_contains($ok2['body'], 'Video Uji Youtube.be'));
$row2 = fetch_one("SELECT * FROM gallery WHERE judul = 'Video Uji Youtube.be'");
cek(
    'link youtu.be dikonversi jadi embed di DB',
    ($row2['video_url'] ?? '') === 'https://www.youtube.com/embed/dQw4w9WgXcQ'
);

echo "\n== TAMPIL DI HALAMAN PUBLIK ==\n";
$pub = gq("$base/galeri.php");
cek('kartu video tampil', str_contains($pub['body'], 'Video Uji Watch'));
cek(
    'iframe pakai URL embed (bukan watch)',
    str_contains($pub['body'], 'src="https://www.youtube.com/embed/dQw4w9WgXcQ"')
);
cek('TIDAK ada link watch?v= bocor ke iframe', !str_contains($pub['body'], 'watch?v='));

// bersihkan data uji
foreach (['Uji Video Salah', 'Video Uji Watch', 'Video Uji Youtube.be'] as $judul) {
    $r = fetch_one('SELECT id FROM gallery WHERE judul = ?', [$judul]);
    if ($r) {
        db_delete('gallery', 'id = ?', [(int) $r['id']]);
    }
}

echo "\n=================================\n";
echo $fail === 0 ? "FITUR VIDEO YOUTUBE LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
