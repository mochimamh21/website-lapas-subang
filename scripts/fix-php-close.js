/**
 * Menambahkan `?>` setelah require header bila diikuti HTML mentah.
 * Pemakaian: node scripts/fix-php-close.js
 */
const fs = require('fs');
const path = require('path');

const patterns = [
    /(require_once __DIR__ \. '\/(?:includes\/)?(?:admin-)?header\.php';)\r?\n(\s*)(<)/,
    /(require_once __DIR__ \. '\/(?:includes\/)?(?:admin-)?footer\.php';)\r?\n(\s*)(<)/,
];

const roots = ['admin', '.'];
const files = [];

function walk(dir) {
    if (!fs.existsSync(dir)) return;
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        if (['node_modules', 'vendor', 'includes', 'uploads'].includes(entry.name) || entry.name.startsWith('.')) continue;
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walk(full);
        } else if (entry.name.endsWith('.php')) {
            files.push(full);
        }
    }
}

roots.forEach(walk);

let fixed = 0;
for (const file of files) {
    let code = fs.readFileSync(file, 'utf8');
    let changed = false;

    for (const re of patterns) {
        const before = code;
        code = code.replace(re, (m, require, space, lt) => {
            if (m.includes('?>')) return m;
            return require + "\n?>\n" + lt;
        });
        if (code !== before) changed = true;
    }

    if (changed) {
        fs.writeFileSync(file, code.replace(/^\uFEFF/, ''), 'utf8');
        console.log('Diperbaiki:', file);
        fixed++;
    }
}

console.log(`Selesai. ${fixed} file diperbaiki dari ${files.length} file.`);
