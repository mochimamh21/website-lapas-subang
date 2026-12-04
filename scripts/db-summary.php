<?php
require dirname(__DIR__) . '/config/config.php';

$tables = fetch_all("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
echo 'Tabel: ' . count($tables) . PHP_EOL;
foreach ($tables as $t) {
    $n = fetch_count('SELECT COUNT(*) FROM "' . $t['name'] . '"');
    printf("  %-26s %d baris\n", $t['name'], $n);
}

echo PHP_EOL . 'Konfigurasi:' . PHP_EOL;
foreach (['fonnte_enabled', 'wa_kontak', 'mail_enabled', 'smtp_host'] as $k) {
    printf("  %-18s = %s\n", $k, var_export(setting($k), true));
}
