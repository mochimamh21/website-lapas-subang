/**
 * Memastikan setiap `require header.php` diikuti `?>` sebelum HTML.
 *
 * header.php & admin-header.php TIDAK diakhiri `?>` (masih mode PHP),
 * sehingga file pemanggil WAJIB menutupnya sebelum menulis HTML.
 *
 * Pemakaian: node scripts/fix-php-tags.js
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
    let text = fs.readFileSync(file, 'utf8');
    const before = text;

    const lines = text.split(/\r?\n/);
    const out = [];

    for (let i = 0; i < lines.length; i++) {
        const line = lines[i];
        out.push(line);

        // deteksi require header
        if (/require_once __DIR__ \. '\/(?:includes\/)?(?:admin-)?header\.php';/.test(line)) {
            // cari baris berikutnya yang tidak kosong
            let j = i + 1;
            while (j < lines.length && lines[j].trim() === '') {
                out.push(lines[j]);
                j++;
            }

            if (j < lines.length) {
                const next = lines[j].trim();

                // jika baris berikut BUKAN penutup PHP, sisipkan ?>
                if (next !== '?>' && !next.startsWith('<?php')) {
                    out.push('?>');
                }
            }

            i = j - 1;
        }
    }

    text = out.join('\n');

    if (text !== before) {
        fs.writeFileSync(file, text.replace(/^\uFEFF/, ''), 'utf8');
        console.log('Diperbaiki:', path.relative(process.cwd(), file));
        fixed++;
    }
}

console.log(`Selesai. ${fixed} file diperbaiki dari ${files.length} file.`);
