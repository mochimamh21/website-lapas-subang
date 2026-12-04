<?php
/**
 * Menjalankan schema.sql & seed.sql dari CLI.
 * Pemakaian: php database/migrate.php
 */
require_once dirname(__DIR__) . '/config/config.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Skrip ini hanya dapat dijalankan dari CLI.');
}

/**
 * Eksekusi file SQL dengan pemisah pernyataan (;).
 */
function run_sql_file(PDO $pdo, string $file): int
{
    if (!is_file($file)) {
        echo "  ! File tidak ditemukan: {$file}\n";
        return 0;
    }

    $sql = file_get_contents($file);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    $count = 0;
    foreach ($statements as $statement) {
        if ($statement === '') {
            continue;
        }
        $pdo->exec($statement);
        $count++;
    }

    return $count;
}

echo "== Migrasi Database Lapas Kelas IIA Subang ==\n";
echo 'Host : ' . DB_HOST . ' | DB : ' . DB_NAME . "\n\n";

try {
    $pdo = db();
} catch (Throwable $e) {
    exit('Gagal terhubung: ' . $e->getMessage() . "\n");
}

echo "[1/2] Memuat schema.sql ...\n";
$n = run_sql_file($pdo, __DIR__ . '/schema.sql');
echo "      {$n} pernyataan dieksekusi.\n";

echo "[2/2] Memuat seed.sql ...\n";
$n = run_sql_file($pdo, __DIR__ . '/seed.sql');
echo "      {$n} pernyataan dieksekusi.\n";

echo "\nSelesai. Akun CMS default:\n";
foreach (['admin', 'humas', 'operator'] as $u) {
    echo '  - ' . $u . ' / Admin#2025' . "\n";
}
echo "\nSEGERA ganti kata sandi setelah login pertama.\n";
