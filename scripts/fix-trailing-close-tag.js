/**
 * Menghapus `?>` nyasar di AKHIR file yang mengikuti require footer.
 *
 * Footer sudah menutup HTML (</html>), jadi `?>` setelahnya akan
 * tercetak sebagai teks di halaman.
 *
 * Pemakaian: node scripts/fix-trailing-close-tag.js
 */
const fs = require('fs');
const path = require('path');

const roots = ['.', 'admin'];
const files = [];

function walk(dir) {
    if (!fs.existsSync(dir)) return;
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        if (['node_modules', 'vendor', 'includes', 'scripts', 'assets', 'uploads'].includes(entry.name)) continue;
        if (entry.name.startsWith('.')) continue;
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
    const text = fs.readFileSync(file, 'utf8');
    const lines = text.split(/\r?\n/);

    // cari baris terakhir yang bukan kosong
    let last = lines.length - 1;
    while (last >= 0 && lines[last].trim() === '') last--;

    if (last < 0 || lines[last].trim() !== '?>') continue;

    // cek apakah sebelumnya ada require footer
    let prev = last - 1;
    while (prev >= 0 && lines[prev].trim() === '') prev--;

    if (prev < 0) continue;

    const prevLine = lines[prev];
    const isFooterRequire = /require_once __DIR__ \. '\/(?:includes\/)?(?:admin-)?footer\.php';/.test(prevLine);

    if (isFooterRequire) {
        lines.splice(last, 1);
        fs.writeFileSync(file, lines.join('\n').replace(/^\uFEFF/, ''), 'utf8');
        console.log('Diperbaiki:', path.relative(process.cwd(), file));
        fixed++;
    }
}

console.log(`Selesai. ${fixed} file diperbaiki dari ${files.length} file.`);
