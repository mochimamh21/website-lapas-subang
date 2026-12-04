/**
 * Memindai sisa karakter mojibake (UTF-8 double-encoded) di file project.
 * Pemakaian: node scripts/check-encoding.js
 */
const fs = require('fs');
const path = require('path');

const BAD = ['\u00E2\u0082\u00AC', '\u00C3\u0097', '\u00C3\u00A9', '\u00C2\u00A9', '\u00E2\u0080'];
const roots = ['config', 'includes', 'admin', 'database', 'scripts', '.'];
const files = [];

function walk(dir) {
    if (!fs.existsSync(dir)) return;
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        if (['node_modules', 'vendor'].includes(entry.name) || entry.name.startsWith('.')) continue;
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walk(full);
        } else if (/\.(php|js|css|md|sql)$/.test(entry.name)) {
            files.push(full);
        }
    }
}

roots.forEach(walk);

let bad = 0;
for (const file of files) {
    const text = fs.readFileSync(file, 'utf8');
    const lines = text.split(/\r?\n/);
    lines.forEach((line, i) => {
        for (const token of BAD) {
            if (line.includes(token)) {
                console.log(`${path.relative(process.cwd(), file)}:${i + 1}  ${line.trim().slice(0, 90)}`);
                bad++;
                break;
            }
        }
    });
}

console.log(bad === 0 ? 'BERSIH: tidak ada mojibake.' : `DITEMUKAN ${bad} baris bermasalah.`);
process.exit(bad === 0 ? 0 : 1);
