<?php
/**
 * Uji fitur v3: WA Fonnte, lupa password, captcha, lacak pengaduan,
 * wa.me kontak, dan konsolidasi tabel dokumen.
 * Pemakaian: php scripts/verify-v3.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-v3.txt';
@unlink($jar);

function rq(string $url, ?array $post = null, ?string $jarFile = null): array
{
    global $jar;
    $useJar = $jarFile ?? $jar;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_COOKIEJAR      => $useJar,
        CURLOPT_COOKIEFILE     => $useJar,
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

/** Ambil jawaban captcha dari soal "a + b = ?" atau "a x b = ?" */
function jawabCaptcha(string $html): string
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
function cek(string $label, bool $ok, string $extra = ''): void
{
    global $fail;
    printf("%-54s %s %s\n", $label, $ok ? 'OK  ' : 'FAIL', $extra);
    if (!$ok) {
        $fail++;
    }
}

$anon = sys_get_temp_dir() . '/lapas-v3-anon.txt';
@unlink($anon);

// =====================================================================
echo "== 1. HALAMAN LUPA PASSWORD ==\n";
$lupa = rq("$base/admin/lupa-password.php", null, $anon);
cek('halaman dapat dibuka', $lupa['code'] === 200 && str_contains($lupa['body'], 'Lupa Kata Sandi'));
cek('ada field captcha', str_contains($lupa['body'], 'name="captcha"'));
cek('ada field identifier', str_contains($lupa['body'], 'name="identifier"'));

$bad = rq("$base/admin/lupa-password.php", [
    '_token'     => tk($lupa['body']),
    'identifier' => 'admin',
    'captcha'    => '999',
], $anon);
cek('captcha salah ditolak', str_contains($bad['body'], 'verifikasi salah'));

$lupa2 = rq("$base/admin/lupa-password.php", null, $anon);
$benar = rq("$base/admin/lupa-password.php", [
    '_token'     => tk($lupa2['body']),
    'identifier' => 'admin',
    'captcha'    => jawabCaptcha($lupa2['body']),
], $anon);
cek('captcha benar diterima', str_contains($benar['body'], 'Jika akun terdaftar'));

// =====================================================================
echo "\n== 2. HALAMAN RESET PASSWORD ==\n";
$reset = rq("$base/admin/reset-password.php?token=" . str_repeat('a', 64), null, $anon);

// =====================================================================
echo "\n== 3. CAPTCHA DI FORM PENGADUAN ==\n";
$peng = rq("$base/pengaduan.php", null, $anon);
cek('form pengaduan punya captcha', str_contains($peng['body'], 'name="captcha"'));
cek('teks verifikasi tampil', str_contains($peng['body'], 'Verifikasi'));

$gagal = rq("$base/pengaduan.php", [
    '_token'  => tk($peng['body']),
    'tipe'    => 'wbs',
    'nama'    => 'Uji Captcha',
    'judul'   => 'Uji tanpa captcha',
    'isi'     => 'Laporan uji tanpa menjawab captcha seharusnya ditolak oleh sistem.',
    'captcha' => '',
], $anon);
cek('pengaduan tanpa captcha ditolak', str_contains($gagal['body'], 'verifikasi salah'));

// =====================================================================
echo "\n== 4. LACAK PENGADUAN ==\n";
$lacak = rq("$base/lacak-pengaduan.php", null, $anon);
cek('halaman lacak dapat dibuka', $lacak['code'] === 200 && str_contains($lacak['body'], 'Lacak Pengaduan'));

$tidakAda = rq("$base/lacak-pengaduan.php?kode=WBS-000000-XXXX", null, $anon);
cek('kode tidak ada -> pesan error', str_contains($tidakAda['body'], 'tidak ditemukan'));

// =====================================================================
echo "\n== 5. WHATSAPP wa.me DI PENGADUAN ==\n";
cek('tombol wa.me tampil', str_contains($peng['body'], 'wa.me/'));
cek('label tombol WA ada', str_contains($peng['body'], 'Hubungi via WhatsApp'));

// =====================================================================
echo "\n== 6. CMS INTEGRASI WA & EMAIL ==\n";
$login = rq("$base/admin/login.php", null, $anon);
rq("$base/admin/login.php", [
    '_token'   => tk($login['body']),
    'username' => 'admin',
    'password' => 'Admin#2025',
], $anon);

$wa = rq("$base/admin/wa.php", null, $anon);
cek('halaman WA dapat dibuka', $wa['code'] === 200 && str_contains($wa['body'], 'Fonnte'));
cek('field token Fonnte', str_contains($wa['body'], 'name="fonnte_token"'));
cek('field nomor admin', str_contains($wa['body'], 'name="fonnte_admin_wa"'));
cek('field nomor wa.me', str_contains($wa['body'], 'name="wa_kontak"'));
cek('form SMTP tersedia', str_contains($wa['body'], 'name="smtp_host"'));
cek('form uji WA', str_contains($wa['body'], 'test_wa'));
cek('form uji email', str_contains($wa['body'], 'test_email'));

// =====================================================================
echo "\n== 7. KONSOLIDASI TABEL DOKUMEN ==\n";
$surat = rq("$base/admin/surat.php", null, $anon);
cek('CMS Template Surat dapat dibuka', $surat['code'] === 200);
cek('pilihan grup surat/dokumen', str_contains($surat['body'], 'name="grup"'));
cek('label "Dokumen Publik"', str_contains($surat['body'], 'Dokumen Publik'));

$integ = rq("$base/program-integrasi.php", null, $anon);
cek('template surat tampil di publik', str_contains($integ['body'], 'Template Surat untuk Keluarga'));

$faq = rq("$base/admin/faq.php", null, $anon);
cek('CMS FAQ tanpa form dokumen', !str_contains($faq['body'], 'name="jenis"'));

// =====================================================================
echo "\n=================================\n";
echo $fail === 0 ? "SEMUA FITUR V3 LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);

cek('token palsu ditolak', str_contains($reset['body'], 'tidak valid'));
