<?php
/**
 * Uji alur fungsional end-to-end.
 * Pemakaian: php scripts/flow-test.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8080';
$jar  = sys_get_temp_dir() . '/lapas-flow-cookies.txt';
@unlink($jar);

function req(string $url, ?array $post = null, ?array $file = null): array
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
    $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    return ['code' => $code, 'body' => (string) $body, 'url' => $final];
}

function token(string $html): string
{
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

$failed = 0;
function check(string $label, bool $ok, string $extra = ''): void
{
    global $failed;
    printf("%-46s %s %s\n", $label, $ok ? 'OK  ' : 'FAIL', $extra);
    if (!$ok) {
        $failed++;
    }
}

// =====================================================================
echo "== ALUR PENDAFTARAN KUNJUNGAN ==\n";

$form = req("$base/kunjungan.php");
check('form kunjungan dapat dibuka', $form['code'] === 200);

preg_match('/name="schedule_id" value="(\d+)"/', $form['body'], $m);
$scheduleId = (int) ($m[1] ?? 0);
check('ada jadwal kunjungan tersedia', $scheduleId > 0, "schedule_id=$scheduleId");

$nik = '327101' . str_pad((string) random_int(1, 999999999), 10, '0', STR_PAD_LEFT);

$ktp = tempnam(sys_get_temp_dir(), 'ktp') . '.jpg';
file_put_contents($ktp, base64_decode(
    '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
  . 'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
  . 'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
));

$submit = req("$base/kunjungan.php", [
    '_token'            => token($form['body']),
    'nama_pengunjung'   => 'Budi Santoso',
    'nik'               => $nik,
    'no_hp'             => '081234567890',
    'hubungan'          => 'Anak',
    'nama_wbp'          => 'Contoh WBP Satu',
    'no_register_wbp'   => 'BI.142/2023',
    'schedule_id'       => $scheduleId,
    'jumlah_pengunjung' => 2,
    'setuju'            => 1,
], [
    'file_ktp' => new CURLFile($ktp, 'image/jpeg', 'ktp.jpg'),
]);

check('pendaftaran berhasil -> halaman tiket',
    str_contains($submit['body'], 'Tiket Kunjungan') || str_contains($submit['url'], 'tiket.php'),
    'HTTP ' . $submit['code']);

preg_match('/LPS-\d{6}-[A-Z0-9]{5}/', $submit['body'], $m);
$kodeTiket = $m[0] ?? '';
check('kode tiket terbentuk', $kodeTiket !== '', $kodeTiket);

$qrFile = __DIR__ . '/../uploads/qr/' . $kodeTiket . '.png';
check('file QR tersimpan di server', is_file($qrFile),
    is_file($qrFile) ? round(filesize($qrFile) / 1024) . ' KB' : 'tidak ada');

// =====================================================================
echo "\n== LACAK PENDAFTARAN ==\n";
$lacak = req("$base/lacak.php?kode=" . urlencode($kodeTiket));
check('lacak menemukan tiket', str_contains($lacak['body'], $kodeTiket));

// =====================================================================
echo "\n== ALUR PENGADUAN ==\n";
$pForm = req("$base/pengaduan.php");
$pPost = req("$base/pengaduan.php", [
    '_token'     => token($pForm['body']),
    'tipe'       => 'wbs',
    'nama'       => 'Pelapor Uji',
    'judul'      => 'Uji coba pelaporan sistem',
    'isi'        => 'Ini adalah uji coba pengiriman laporan pengaduan melalui sistem untuk memastikan alur berjalan dengan baik.',
    'is_rahasia' => 1,
]);
preg_match('/(?:ADU|WBS)-\d{6}-[A-Z0-9]{4}/', $pPost['body'], $m);
$kodeLaporan = $m[0] ?? '';
check('pengaduan terkirim', $kodeLaporan !== '', $kodeLaporan);

// =====================================================================
echo "\n== VERIFIKASI OLEH PETUGAS ==\n";
$login = req("$base/admin/login.php");
$logged = req("$base/admin/login.php", [
    '_token'   => token($login['body']),
    'username' => 'admin',
    'password' => 'Admin#2025',
]);
check('login admin', str_contains($logged['body'], 'Dashboard'));

$verif = req("$base/admin/verifikasi.php?status=pending");
check('pendaftaran muncul di antrean', str_contains($verif['body'], $kodeTiket));

preg_match_all('/aksi=detail(?:&amp;|&)id=(\d+)/', $verif['body'], $matches);
$visitId = 0;
foreach ($matches[1] as $candidate) {
    if ((int) $candidate > 0) {
        $visitId = (int) $candidate;
        break;
    }
}

$detail = req("$base/admin/verifikasi.php?aksi=detail&id=$visitId");
check('detail tiket dapat dibuka', str_contains($detail['body'], 'Detail Tiket'), "id=$visitId");

req("$base/admin/verifikasi.php", [
    '_token'    => token($detail['body']),
    'id'        => $visitId,
    'aksi_post' => 'setujui',
]);
$after = req("$base/admin/verifikasi.php?status=approved");
check('pendaftaran disetujui', str_contains($after['body'], $kodeTiket));

$lacak2 = req("$base/lacak.php?kode=" . urlencode($kodeTiket));
check('status publik menjadi Disetujui', str_contains($lacak2['body'], 'Disetujui'));

// =====================================================================
echo "\n== TULIS BERITA ==\n";
$bForm = req("$base/admin/berita.php?aksi=baru");
$judul = 'Berita Uji Otomatis ' . date('His');
req("$base/admin/berita.php", [
    '_token'  => token($bForm['body']),
    'id'      => 0,
    'judul'   => $judul,
    'konten'  => '<p>Isi berita uji otomatis untuk memvalidasi alur penyimpanan.</p>',
    'status'  => 'published',
    'penulis' => 'Tester',
]);
$bList = req("$base/admin/berita.php");
check('berita tersimpan di CMS', str_contains($bList['body'], $judul));

$bPublic = req("$base/berita.php");
check('berita tampil di halaman publik', str_contains($bPublic['body'], $judul));

// =====================================================================
echo "\n=================================\n";
echo $failed === 0 ? "SEMUA ALUR LULUS\n" : "ADA $failed PENGUJIAN GAGAL\n";

@unlink($ktp);
exit($failed === 0 ? 0 : 1);

check('status awal menunggu verifikasi', str_contains($lacak['body'], 'Menunggu Verifikasi'));
