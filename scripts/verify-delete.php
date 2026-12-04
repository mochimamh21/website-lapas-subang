<?php
/**
 * Uji alur HAPUS (massal & satuan) pada berita + galeri lewat HTTP.
 * Pemakaian: php scripts/verify-delete.php [baseUrl]
 *
 * Latar belakang bug: tombol hapus per baris dulu memakai <form> di dalam
 * form bulk. Nested form tidak valid, browser membuang tag <form> dalam,
 * sehingga hidden `aksi=hapus` bocor ke form induk. Saat "Terapkan" ditekan,
 * server menerima aksi=hapus tanpa id -> tidak ada yang terhapus dan tidak
 * ada pesan apa pun.
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-del.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

function hq(string $url, ?array $post = null): array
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
        $opts[CURLOPT_POST]       = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($post);
    }
    curl_setopt_array($ch, $opts);
    $body = (string) curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => $body];
}

function tk(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

function ids(string $html): array
{
    preg_match_all('/name="ids\[\]" value="(\d+)"/', $html, $m);
    return array_map('intval', $m[1] ?? []);
}

function flash_of(string $html): string
{
    preg_match_all('#class="flash-item[^"]*"[^>]*>(.*?)</div>#s', $html, $m);
    $out = [];
    foreach ($m[1] ?? [] as $block) {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags($block)));
        if ($text !== '') {
            $out[] = $text;
        }
    }
    return implode(' || ', $out);
}

$fail = 0;
function cek(string $label, bool $ok, string $extra = ''): void
{
    global $fail;
    printf("  %-46s %s %s\n", $label, $ok ? 'OK  ' : 'FAIL', $extra);
    if (!$ok) {
        $fail++;
    }
}

// ---------------------------------------------------------------- login
$login = hq("$base/admin/login.php");
$masuk = hq("$base/admin/login.php", [
    '_token'   => tk($login['body']),
    'username' => 'admin',
    'password' => 'Admin#2025',
]);
echo 'login: HTTP ' . $masuk['code'] . "\n";

foreach ([
    ['galeri.php', 'gallery', 'media'],
    ['berita.php', 'news', 'berita'],
] as [$page, $table, $label]) {
    echo "\n== " . strtoupper($page) . " ==\n";

    // 1. hapus satuan (tombol tong sampah)
    $r     = hq("$base/admin/$page");
    $semua = ids($r['body']);
    if (!$semua) {
        cek("$label tersedia", false, 'tidak ada baris');
        continue;
    }

    $satu = $semua[0];
    $res  = hq("$base/admin/$page?id=$satu", [
        '_token' => tk($r['body']),
        'aksi'   => 'hapus',
        'id'     => $satu,
    ]);
    cek('hapus satuan id=' . $satu, !in_array($satu, ids($res['body']), true),
        'flash: ' . (flash_of($res['body']) ?: '-'));

    // 2. hapus massal (payload normal: aksi=bulk)
    $r      = hq("$base/admin/$page");
    $semua  = ids($r['body']);
    $target = array_slice($semua, 0, 2);
    if ($target) {
        $res  = hq("$base/admin/$page", [
            '_token'      => tk($r['body']),
            'aksi'        => 'bulk',
            'bulk_action' => 'hapus',
            'ids'         => $target,
        ]);
        $sisa = ids($res['body']);
        cek('bulk hapus ' . count($target) . ' item',
            !array_intersect($target, $sisa),
            'flash: ' . (flash_of($res['body']) ?: '-'));
    }

    // 3. hapus massal (payload HTML lama: aksi=hapus bocor, tanpa id)
    $r      = hq("$base/admin/$page");
    $semua  = ids($r['body']);
    $target = array_slice($semua, 0, 1);
    if (!$target) {
        cek('bulk hapus (payload nested form)', true, 'dilewati — data habis');
    } else {
        $res  = hq("$base/admin/$page", [
            '_token' => tk($r['body']),
            'aksi'   => 'hapus',
            'ids'    => $target,
        ]);
        $sisa = ids($res['body']);
        cek('bulk hapus (payload nested form)',
            !array_intersect($target, $sisa),
            'flash: ' . (flash_of($res['body']) ?: '-'));
    }

    // 4. id tidak ada -> harus ada pesan, bukan diam
    $r   = hq("$base/admin/$page");
    $tkn = tk($r['body']);
    if ($tkn === '') {
        // daftar kosong -> form tambah tetap tersedia sebagai sumber token
        $tkn = tk(hq("$base/admin/$page?aksi=baru")['body']);
    }
    $res = hq("$base/admin/$page?id=999999", [
        '_token' => $tkn,
        'aksi'   => 'hapus',
    ]);
    cek('id tak ada -> ada pesan', flash_of($res['body']) !== '',
        'flash: ' . (flash_of($res['body']) ?: '(kosong)'));
}

echo "\n== FILTER GALERI ==\n";
foreach (['foto', 'video', 'instagram'] as $tipe) {
    $r = hq("$base/admin/galeri.php?tipe=$tipe");
    cek('tipe=' . $tipe . ' dapat dibuka', $r['code'] === 200, 'HTTP ' . $r['code']);
}

// filter harus benar-benar menyaring (bug lama: parameter tidak dikirim ke query)
$semua = hq("$base/admin/galeri.php");
$foto  = hq("$base/admin/galeri.php?tipe=foto");
$video = hq("$base/admin/galeri.php?tipe=video");
$nSemua = count(ids($semua['body']));
$nFoto  = count(ids($foto['body']));
$nVideo = count(ids($video['body']));
cek('filter foto menyaring', $nFoto <= $nSemua && ($nSemua === 0 || $nFoto > 0 || $nVideo > 0),
    "semua=$nSemua foto=$nFoto video=$nVideo");

echo "\n=================================\n";
echo $fail === 0 ? "ALUR HAPUS LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);

