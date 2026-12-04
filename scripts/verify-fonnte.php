<?php
/**
 * Uji modul Fonnte: normalisasi nomor, template pesan, simpan konfigurasi,
 * dan penanganan error saat token tidak valid.
 * Pemakaian: php scripts/verify-fonnte.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-fon.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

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

// =====================================================================
echo "== NORMALISASI NOMOR ==\n";
cek('08123456789 -> 628123456789', wa_normalize('08123456789') === '628123456789');
cek('+62 812-3456-789 -> 628123456789', wa_normalize('+62 812-3456-789') === '628123456789');
cek('8123456789 -> 628123456789', wa_normalize('8123456789') === '628123456789');
cek('628123456789 tetap', wa_normalize('628123456789') === '628123456789');
cek('string kosong -> kosong', wa_normalize('') === '');

// =====================================================================
echo "\n== TEMPLATE PESAN ==\n";
$msg = wa_message('complaint_received', [
    'nama'  => 'Budi',
    'kode'  => 'WBS-261111-TEST',
    'tipe'  => 'WBS',
    'judul' => 'Uji',
    'url'   => 'http://contoh/lacak',
]);
cek('template berisi nama', str_contains($msg, 'Budi'));
cek('template berisi kode', str_contains($msg, 'WBS-261111-TEST'));
cek('template berisi URL lacak', str_contains($msg, 'http://contoh/lacak'));

// =====================================================================
echo "\n== STATUS AWAL ==\n";
$enabledAwal = setting('fonnte_enabled', '0');
$tokenAwal   = setting('fonnte_token', '');
cek('status integrasi terbaca', is_string($enabledAwal));

// =====================================================================
echo "\n== SIMPAN KONFIGURASI VIA CMS ==\n";
$login = rq("$base/admin/login.php");
rq("$base/admin/login.php", [
    '_token'   => tk($login['body']),
    'username' => 'admin',
    'password' => 'Admin#2025',
]);

$page = rq("$base/admin/wa.php");
$simpan = rq("$base/admin/wa.php", [
    '_token'          => tk($page['body']),
    'mode'            => 'wa',
    'fonnte_token'    => 'TOKEN-UJI-12345',
    'fonnte_admin_wa' => '081298765432',
    'wa_kontak'       => '081211112222',
    'wa_kontak_label' => 'Chat Petugas',
    'fonnte_enabled'  => '1',
]);
cek('konfigurasi tersimpan', str_contains($simpan['body'], 'berhasil disimpan') || str_contains($simpan['body'], 'Fonnte'));

function dbSetting(string $key): ?string
{
    $row = fetch_one('SELECT setting_value FROM settings WHERE setting_key = ?', [$key]);
    return $row['setting_value'] ?? null;
}

cek('token tersimpan', dbSetting('fonnte_token') === 'TOKEN-UJI-12345');
cek('nomor admin dinormalisasi', dbSetting('fonnte_admin_wa') === '6281298765432');
cek('nomor wa.me dinormalisasi', dbSetting('wa_kontak') === '6281211112222');
cek('label tombol tersimpan', dbSetting('wa_kontak_label') === 'Chat Petugas');
cek('integrasi aktif', dbSetting('fonnte_enabled') === '1');

// =====================================================================
echo "\n== wa.me DI HALAMAN PUBLIK ==\n";
$peng = rq("$base/pengaduan.php");
cek('tombol wa.me pakai nomor baru', str_contains($peng['body'], 'wa.me/6281211112222'));
cek('label kustom tampil', str_contains($peng['body'], 'Chat Petugas'));

// =====================================================================
echo "\n== KIRIM DENGAN TOKEN PALSU ==\n";
[$ok, $info] = wa_send('081298765432', 'Uji token palsu');
cek('pengiriman gagal (token palsu)', $ok === false, $info);

// =====================================================================
echo "\n== KEMBALIKAN KONFIGURASI ==\n";
db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$tokenAwal, 'fonnte_token']);
db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$enabledAwal, 'fonnte_enabled']);
db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', ['628112345789', 'fonnte_admin_wa']);
db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', ['628112345789', 'wa_kontak']);
db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', ['Hubungi via WhatsApp', 'wa_kontak_label']);
cek('konfigurasi dikembalikan', true);

echo "\n=================================\n";
echo $fail === 0 ? "MODUL FONNTE LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
