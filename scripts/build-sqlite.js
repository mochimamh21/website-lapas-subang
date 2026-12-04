/**
 * Membuat database SQLite dari schema.sqlite.sql (uji lokal).
 * Pemakaian: node scripts/build-sqlite.js
 */
const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');

const php = process.env.PHP_BIN || 'php';
const root = path.join(__dirname, '..');
const dbFile = path.join(root, 'database', 'lapas.sqlite');
const schemaFile = path.join(root, 'database', 'schema.sqlite.sql');

if (!fs.existsSync(schemaFile)) {
    console.error('schema.sqlite.sql belum ada. Jalankan: node scripts/mysql-to-sqlite.js');
    process.exit(1);
}

if (fs.existsSync(dbFile)) {
    fs.unlinkSync(dbFile);
    console.log('Database lama dihapus.');
}

const phpCode = `
$sql = file_get_contents(${JSON.stringify(schemaFile)});
$pdo = new PDO('sqlite:' . ${JSON.stringify(dbFile)});
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmts = array_filter(array_map('trim', explode(';', $sql)));
$ok = 0; $err = 0;
foreach ($stmts as $s) {
    if ($s === '') continue;
    try { $pdo->exec($s); $ok++; }
    catch (Throwable $e) { $err++; echo "ERR: " . substr($s,0,60) . " => " . $e->getMessage() . PHP_EOL; }
}
echo "OK: $ok, ERR: $err" . PHP_EOL;
`;

try {
    const out = execFileSync(php, ['-r', phpCode], { cwd: root, encoding: 'utf8' });
    console.log(out.trim());
    console.log('Database dibuat:', dbFile);
} catch (e) {
    console.error('Gagal:', e.stdout || e.message);
    process.exit(1);
}
