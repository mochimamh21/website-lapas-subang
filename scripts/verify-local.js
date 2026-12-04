/**
 * Menjalankan seluruh rangkaian uji lokal (SQLite).
 * Pemakaian: node scripts/verify-local.js
 *
 * Skrip ini akan:
 *  1. sementara mengubah config ke sqlite + localhost
 *  2. membangun database & seed
 *  3. menjalankan php -S
 *  4. menjalankan smoke-test.php & flow-test.php
 *  5. mengembalikan config ke mysql + domain produksi
 */
const fs = require('fs');
const path = require('path');
const { spawn, execFileSync } = require('child_process');

const root = path.join(__dirname, '..');
const cfgPath = path.join(root, 'config', 'config.php');
const original = fs.readFileSync(cfgPath, 'utf8');
const php = process.env.PHP_BIN || 'php';

const sqliteCfg = original
    .replace("define('DB_DRIVER', 'mysql');", "define('DB_DRIVER', 'sqlite');")
    .replace("define('BASE_URL', 'https://lpsubang.com');", "define('BASE_URL', 'http://127.0.0.1:8099');");

function restore() {
    fs.writeFileSync(cfgPath, original, 'utf8');
    console.log('\n[config] dikembalikan ke MySQL + https://lpsubang.com');
}

let exitCode = 0;
let server = null;

try {
    console.log('[1/4] Mengubah config ke mode uji...');
    fs.writeFileSync(cfgPath, sqliteCfg, 'utf8');

    console.log('[2/4] Membangun database SQLite...');
    console.log(execFileSync(process.execPath, [path.join(__dirname, 'build-sqlite.js')], { encoding: 'utf8' }).trim());
    console.log(execFileSync(php, [path.join(root, 'database', 'seed-sqlite.php')], { encoding: 'utf8' }).trim());

    console.log('[3/4] Menjalankan server uji di port 8099...');
    server = spawn(php, ['-S', '127.0.0.1:8099', '-t', root], { cwd: root, stdio: 'ignore' });

    // tunggu server siap
    execFileSync(php, ['-r', 'usleep(2500000);'], { cwd: root });

    console.log('[4/4] Menjalankan pengujian...\n');
    const smoke = execFileSync(php, [path.join(__dirname, 'smoke-test.php'), 'http://127.0.0.1:8099'], {
        encoding: 'utf8', cwd: root,
    });
    console.log(smoke);

    const flow = execFileSync(php, [path.join(__dirname, 'flow-test.php'), 'http://127.0.0.1:8099'], {
        encoding: 'utf8', cwd: root,
    });
    console.log(flow);
} catch (e) {
    if (e.stdout) console.log(e.stdout);
    if (e.stderr) console.log(e.stderr);
    exitCode = 1;
} finally {
    if (server) server.kill();
    restore();

    const dbFile = path.join(root, 'database', 'lapas.sqlite');
    if (fs.existsSync(dbFile)) fs.unlinkSync(dbFile);
}

process.exit(exitCode);
