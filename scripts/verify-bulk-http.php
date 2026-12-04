<?php
/**
 * Uji alur bulk lewat HTTP (simulasi form submit).
 * Pemakaian: php scripts/verify-bulk-http.php [baseUrl]
 */
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$jar  = sys_get_temp_dir() . '/lapas-bh.txt';
@unlink($jar);

require dirname(__DIR__) . '/config/config.php';

function hq(string $url, ?array $post = null): array
{
    global $jar;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_HEADER => false,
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

// login
$login = hq("$base/admin/login.php");
hq("$base/admin/login.php", ['_token' => tk($login['body']), 'username' => 'admin', 'password' => 'Admin#2025']);

// =====================================================================
echo "== SIMULASI SUBMIT FORM BULK ==\n";

$page = hq("$base/admin/berita.php");
$token = tk($page['body']);
cek('token diambil', $token !== '');

$ids = array_map('intval', array_column(fetch_all("SELECT id FROM news ORDER BY id LIMIT 2"), 'id'));

// set ke draft
$res = hq("$base/admin/berita.php", [
    '_token' => $token,
    'aksi' => 'bulk',
    'bulk_action' => 'draft',
    'ids' => $ids,
]);

cek('POST diterima (200)', $res['code'] === 200);
cek('flash sukses muncul', str_contains($res['body'], 'berhasil dijadikan draf') || str_contains($res['body'], 'draf'));

$in = implode(',', $ids);
$statuses = fetch_all("SELECT id, status FROM news WHERE id IN ($in)");
$semuaDraft = count(array_filter($statuses, static fn($r) => $r['status'] === 'draft')) === count($ids);
cek('status di database berubah', $semuaDraft);

foreach ($statuses as $s) {
    echo "     id={$s['id']} status={$s['status']}\n";
}

// kembalikan
$page2 = hq("$base/admin/berita.php");
hq("$base/admin/berita.php", [
    '_token' => tk($page2['body']),
    'aksi' => 'bulk',
    'bulk_action' => 'publish',
    'ids' => $ids,
]);
$after = fetch_all("SELECT status FROM news WHERE id IN ($in)");
cek('dikembalikan ke published', count(array_filter($after, static fn($r) => $r['status'] === 'published')) === count($ids));

// =====================================================================
echo "\n== CEK FORM HTML ==\n";
$html = hq("$base/admin/berita.php")['body'];

cek('form punya method post', (bool) preg_match('/<form[^>]*method="post"[^>]*id="formBulkBerita"/i', $html));
cek('hidden aksi=bulk', str_contains($html, 'name="aksi" value="bulk"'));
cek('csrf field ada di form bulk', (bool) preg_match('/id="formBulkBerita">\s*<input type="hidden" name="_token"/s', $html));
cek('checkbox name ids[]', str_contains($html, 'name="ids[]"'));
cek('select name bulk_action', str_contains($html, 'name="bulk_action"'));
cek('script admin.js dimuat', (bool) preg_match('/assets\/js\/admin\.js\?v=\d+/', $html));

echo "\n=================================\n";
echo $fail === 0 ? "ALUR BULK HTTP LULUS\n" : "ADA $fail PENGUJIAN GAGAL\n";
exit($fail === 0 ? 0 : 1);
