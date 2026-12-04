/**
 * Memeriksa nested <form> pada HTML hasil render halaman admin.
 * Nested form tidak valid dan membuat tombol bulk gagal.
 *
 * Pemakaian: node scripts/check-nested-form.js
 */
const fs = require('fs');
const path = require('path');
const { JSDOM } = require('jsdom');
const http = require('http');

const base = process.argv[2] || 'http://127.0.0.1:8000';

function get(url, cookie) {
    return new Promise((resolve, reject) => {
        const req = http.get(url, { headers: cookie ? { Cookie: cookie } : {} }, (res) => {
            let data = '';
            res.on('data', (c) => { data += c; });
            res.on('end', () => resolve({ status: res.statusCode, body: data, headers: res.headers }));
        });
        req.on('error', reject);
        req.setTimeout(15000, () => { req.destroy(new Error('timeout')); });
    });
}

function post(url, body, cookie) {
    return new Promise((resolve, reject) => {
        const data = new URLSearchParams(body).toString();
        const req = http.request(url, {
            method: 'POST',
            headers: Object.assign(
                { 'Content-Type': 'application/x-www-form-urlencoded', 'Content-Length': Buffer.byteLength(data) },
                cookie ? { Cookie: cookie } : {}
            ),
        }, (res) => {
            let out = '';
            res.on('data', (c) => { out += c; });
            res.on('end', () => resolve({ status: res.statusCode, body: out, headers: res.headers }));
        });
        req.on('error', reject);
        req.write(data);
        req.end();
    });
}

function token(html) {
    const m = html.match(/name="_token" value="([^"]+)"/);
    return m ? m[1] : '';
}

function cookieFrom(res) {
    const set = res.headers['set-cookie'];
    return set ? set.map((c) => c.split(';')[0]).join('; ') : '';
}

(async () => {
    let fail = 0;
    const cek = (label, ok, extra = '') => {
        console.log(label.padEnd(52) + (ok ? 'OK  ' : 'FAIL') + ' ' + extra);
        if (!ok) fail++;
    };

    // login
    const loginPage = await get(base + '/admin/login.php');
    const loginRes = await post(base + '/admin/login.php', {
        _token: token(loginPage.body),
        username: 'admin',
        password: 'Admin#2025',
    }, cookieFrom(loginPage));
    // session_regenerate_id() mengirim cookie baru pada respons login
    const cookie = cookieFrom(loginRes) || cookieFrom(loginPage);

    const pages = ['berita.php', 'galeri.php', 'kategori.php', 'pejabat.php', 'produk.php', 'integrasi.php'];

    for (const p of pages) {
        const res = await get(base + '/admin/' + p, cookie);
        const dom = new JSDOM(res.body);
        const forms = dom.window.document.querySelectorAll('form');

        // cek nested form
        let nested = 0;
        forms.forEach((f) => {
            if (f.querySelector('form')) nested++;
        });

        cek('admin/' + p + ' tanpa nested form', nested === 0, nested ? `(${nested} ditemukan)` : '');

        // untuk halaman bulk: pastikan form bulk ada
        if (p === 'berita.php' || p === 'galeri.php') {
            const id = p === 'berita.php' ? 'formBulkBerita' : 'formBulkGaleri';
            cek('  form bulk utuh', dom.window.document.getElementById(id) !== null);

            const btn = dom.window.document.querySelector('[data-row-delete]');
            cek('  tombol hapus pakai data-row-delete', btn !== null);
        }
    }

    console.log('\n' + (fail === 0 ? 'STRUKTUR FORM VALID' : `ADA ${fail} MASALAH`));
    process.exit(fail === 0 ? 0 : 1);
})();
