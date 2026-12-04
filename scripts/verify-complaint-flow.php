<?php
/**
 * Uji alur pengaduan end-to-end: submit (captcha) -> token -> lacak -> tanggapi.
 * Pemakaian: php scripts/verify-complaint-flow.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-cf.txt';
@unlink($jar);

function rq(string $url, ?array $post = null): array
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
    $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    return ['code' => $code, 'body' => (string) $body, 'url' => $final];
}

function tk(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

function jawab(string $html): string
{
    if (preg_match('/(\d+)\s*\+\s*(\d+)\s*=\s*\?/u', $html, $m)) {
        return (string) ((int) $m[1] + (int) $m[2]);
    }
    if (preg_match('/(\d+)\s*×\s*(\d+)\s*=\s*\?/u', $html, $m)) {
        return (string) ((int) $m[1] * (int) $m[2]);
    }
    return '';
}

$fail = 0;
function cek(string $l, bool $ok, string $x = ''): void
{
    global $fail;
    printf("%-50s %s %s\n", $l, $ok ? 'OK  ' : 'FAIL', $x);
    if (!$ok) $fail++;
}

// =====================================================================
echo "== KIRIM PENGADUAN (dengan captcha) ==\n";
$form = rq("$base/pengaduan.php");
$submit = rq("$base/pengaduan.php", [
    '_token'     => tk($form['body']),
    'tipe'       => 'wbs',
    'nama'       => 'Pelapor Uji V3',
    'no_hp'      => '081234567890',
    'judul'      => 'Uji alur pengaduan lengkap',
    'isi'        => 'Ini adalah uji alur pengaduan end-to-end untuk memastikan token dan halaman lacak bekerja.',
    'is_rahasia' => 1,
    'captcha'    => jawab($form['body']),
]);

preg_match('/(?:WBS|ASP|PPI)-\d{6}-[A-Z0-9]{4}/', $submit['body'], $m);
$kode = $m[0] ?? '';
cek('pengaduan terkirim', $kode !== '', $kode);
cek('halaman sukses tampil', str_contains($submit['body'], 'Laporan berhasil dikirim'));
cek('tombol lacak tersedia', str_contains($submit['body'], 'Lacak Status Laporan'));

// =====================================================================
echo "\n== LACAK DENGAN KODE ==\n";
$lacak = rq("$base/lacak-pengaduan.php?kode=" . urlencode($kode));
cek('laporan ditemukan', str_contains($lacak['body'], $kode));
cek('judul laporan tampil', str_contains($lacak['body'], 'Uji alur pengaduan lengkap'));
cek('status baru', str_contains($lacak['body'], 'Baru'));
cek('timeline progres ada', str_contains($lacak['body'], 'Progres Penanganan'));
cek('identitas dirahasiakan', str_contains($lacak['body'], 'Dirahasiakan'));

// =====================================================================
echo "\n== ADMIN TANGGAPI ==\n";
$login = rq("$base/admin/login.php");
rq("$base/admin/login.php", [
    '_token'   => tk($login['body']),
    'username' => 'admin',
    'password' => 'Admin#2025',
]);

$list = rq("$base/admin/pengaduan.php");
preg_match_all('/pengaduan\.php\?id=(\d+)/', $list['body'], $mm);
$id = $mm[1] ? max(array_map('intval', $mm[1])) : 0;
cek('laporan muncul di CMS', $id > 0, "id=$id");

$detail = rq("$base/admin/pengaduan.php?id=$id");
cek('detail dapat dibuka', str_contains($detail['body'], 'Uji alur pengaduan lengkap'));

rq("$base/admin/pengaduan.php", [
    '_token'     => tk($detail['body']),
    'id'         => $id,
    'status'     => 'diproses',
    'tanggapan'  => 'Laporan sedang kami telusuri. Terima kasih atas informasi Anda.',
]);

$after = rq("$base/lacak-pengaduan.php?kode=" . urlencode($kode));
cek('status berubah jadi Diproses', str_contains($after['body'], 'Diproses'));
cek('tanggapan tampil ke pelapor', str_contains($after['body'], 'sedang kami telusuri'));
cek('label tanggapan petugas', str_contains($after['body'], 'Tanggapan Petugas'));

// =====================================================================
echo "\n=================================\n";
echo $fail === 0 ? "ALUR PENGADUAN LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
