/**
 * Memperbaiki karakter UTF-8 rusak (double-encoded) ke karakter yang benar.
 * Pemakaian: node scripts/fix-encoding.js
 */
const fs = require('fs');
const path = require('path');

const fixes = [
    [/•/g, '\u2022'],
    [/–/g, '\u2013'],
    [/—/g, '\u2014'],
    [/…/g, '\u2026'],
    [/’/g, '\u2019'],
    [/‘/g, '\u2018'],
    [/“/g, '\u201C'],
    [/â€\u009d/g, '\u201D'],
    [/×/g, '\u00D7'],
    [/é/g, '\u00E9'],
    [/©/g, '\u00A9'],
    [/®/g, '\u00AE'],
    [/°/g, '\u00B0'],
];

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

let changed = 0;
const report = [];

for (const file of files) {
    let text = fs.readFileSync(file, 'utf8');
    const before = text;
    const hits = [];

    for (const [pattern, replacement] of fixes) {
        const matches = text.match(pattern);
        if (matches) {
            hits.push(matches.length + 'x');
            text = text.replace(pattern, replacement);
        }
    }

    if (text !== before) {
        fs.writeFileSync(file, text.replace(/^\uFEFF/, ''), 'utf8');
        report.push({ file: path.relative(process.cwd(), file), hits: hits.join(',') });
        changed++;
    }
}

report.forEach((r) => console.log('Diperbaiki: ' + r.file + '  (' + r.hits + ')'));
console.log('Selesai. ' + changed + ' file diperbaiki dari ' + files.length + ' file.');
