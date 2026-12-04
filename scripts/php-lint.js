/**
 * Pemeriksa sintaks PHP sederhana berbasis php-parser.
 * Pemakaian: node scripts/php-lint.js
 * Berguna karena PHP tidak tersedia di mesin build.
 */
const fs = require('fs');
const path = require('path');
const parser = require('php-parser');

const engine = new parser({
    parser: { extractDoc: true, suppressErrors: false },
    ast: { withPositions: true },
});

const roots = ['config', 'includes', 'admin', 'kunjungan', '.'];
const files = [];

function walk(dir) {
    if (!fs.existsSync(dir)) return;
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        if (entry.name === 'node_modules' || entry.name.startsWith('.')) continue;
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walk(full);
        } else if (entry.name.endsWith('.php')) {
            files.push(full);
        }
    }
}

roots.forEach(walk);

let ok = 0;
const errors = [];

for (const file of files) {
    const code = fs.readFileSync(file, 'utf8');
    try {
        engine.parseCode(code, file);
        ok++;
    } catch (err) {
        errors.push({ file, message: err.message, line: err.lineNumber });
    }
}

console.log(`Diperiksa: ${files.length} file PHP — OK: ${ok}, Gagal: ${errors.length}`);
errors.forEach((e) => console.log(`  ✗ ${e.file}:${e.line ?? '?'} — ${e.message}`));

process.exit(errors.length ? 1 : 0);
