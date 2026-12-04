/**
 * Hapus BOM (EF BB BF) dari file PHP.
 * Pemakaian: node scripts/strip-bom.js
 */
const fs = require('fs');
const path = require('path');

const roots = ['config', 'includes', 'admin', 'database', 'scripts', '.'];
const files = [];

function walk(dir) {
    if (!fs.existsSync(dir)) return;
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        if (entry.name === 'node_modules' || entry.name === 'vendor' || entry.name.startsWith('.')) continue;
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
    const buf = fs.readFileSync(file);
    if (buf.length >= 3 && buf[0] === 0xef && buf[1] === 0xbb && buf[2] === 0xbf) {
        fs.writeFileSync(file, buf.subarray(3));
        console.log('BOM dihapus:', file);
        fixed++;
    }
}

console.log(`Selesai. ${fixed} file dibersihkan dari ${files.length} file.`);
