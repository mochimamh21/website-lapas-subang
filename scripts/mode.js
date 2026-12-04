/**
 * Mengubah mode config antara produksi (mysql) dan uji lokal (sqlite).
 * Pemakaian:
 *   node scripts/mode.js local     -> sqlite + http://127.0.0.1:8000
 *   node scripts/mode.js prod      -> mysql + https://lpsubang.com
 */
const fs = require('fs');
const path = require('path');

const cfgPath = path.join(__dirname, '..', 'config', 'config.php');
const mode = (process.argv[2] || '').toLowerCase();

if (!['local', 'prod'].includes(mode)) {
    console.error('Pemakaian: node scripts/mode.js [local|prod]');
    process.exit(1);
}

let cfg = fs.readFileSync(cfgPath, 'utf8');

if (mode === 'local') {
    cfg = cfg.replace(/define\('DB_DRIVER',\s*'[^']*'\);/, "define('DB_DRIVER', 'sqlite');");
    cfg = cfg.replace(/define\('BASE_URL',\s*'[^']*'\);/, "define('BASE_URL', 'http://127.0.0.1:8000');");
    console.log('Mode: LOKAL (sqlite + http://127.0.0.1:8000)');
} else {
    cfg = cfg.replace(/define\('DB_DRIVER',\s*'[^']*'\);/, "define('DB_DRIVER', 'mysql');");
    cfg = cfg.replace(/define\('BASE_URL',\s*'[^']*'\);/, "define('BASE_URL', 'https://lpsubang.com');");
    console.log('Mode: PRODUKSI (mysql + https://lpsubang.com)');
}

// tulis tanpa BOM
fs.writeFileSync(cfgPath, cfg.replace(/^\uFEFF/, ''), 'utf8');
