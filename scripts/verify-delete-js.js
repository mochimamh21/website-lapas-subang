/**
 * Uji sisi klien tombol Hapus pada HTML asli hasil render CMS.
 * Memastikan: 1 dialog konfirmasi, payload benar, aksi bulk tidak bocor.
 * Pemakaian: node scripts/verify-delete-js.js [baseUrl]
 */
const fs = require('fs');
const path = require('path');
const http = require('http');
const { JSDOM } = require('jsdom');

const base = process.argv[2] || 'http://127.0.0.1:8000';
const root = path.join(__dirname, '..');

function req(url, method, body, cookie) {
    return new Promise((res, rej) => {
        const u = new URL(url);
        const headers = Object.assign({ Connection: 'close' }, cookie ? { Cookie: cookie } : {});
        let data = null;
        if (method === 'POST') {
            const p = new URLSearchParams();
            Object.keys(body || {}).forEach((k) => p.append(k, body[k]));
            data = p.toString();
            headers['Content-Type'] = 'application/x-www-form-urlencoded';
            headers['Content-Length'] = Buffer.byteLength(data);
        }
        const r = http.request({
            hostname: u.hostname, port: u.port, path: u.pathname + u.search,
            method, headers, agent: false,
        }, (resp) => {
            let d = '';
            resp.on('data', (c) => { d += c; });
            resp.on('end', () => res({ status: resp.statusCode, body: d, headers: resp.headers }));
        });
        r.on('error', rej);
        if (data) r.write(data);
        r.end();
    });
}

const token = (h) => (h.match(/name="_token" value="([^"]+)"/) || [])[1] || '';
const cookieOf = (r) => (r.headers['set-cookie'] || []).map((c) => c.split(';')[0]).join('; ');

let fail = 0;
const cek = (label, ok, extra = '') => {
    console.log('  ' + (ok ? 'OK  ' : 'FAIL') + ' ' + label.padEnd(42) + (extra ? ' ' + extra : ''));
    if (!ok) fail++;
};

(async () => {
    const lp = await req(base + '/admin/login.php', 'GET', null, '');
    const lr = await req(base + '/admin/login.php', 'POST', {
        _token: token(lp.body), username: 'admin', password: 'Admin#2025',
    }, cookieOf(lp));
    const cookie = cookieOf(lr) || cookieOf(lp);

    for (const page of ['galeri.php', 'berita.php']) {
        console.log('\n== ' + page + ' ==');
        const res = await req(base + '/admin/' + page, 'GET', null, cookie);
        cek('halaman terbuka', res.status === 200, 'HTTP ' + res.status);
        if (res.status !== 200) continue;

        const dom = new JSDOM(res.body, { runScripts: 'outside-only', url: base + '/admin/' + page });
        const { window } = dom;
        const dialogs = [];
        window.confirm = (m) => { dialogs.push(m); return true; };
        window.alert = (m) => { dialogs.push('ALERT: ' + m); };

        const submits = [];
        const snap = (f) => Array.from(f.querySelectorAll('input[type=hidden]'))
            .reduce((a, i) => Object.assign(a, { [i.name]: i.value }), {});
        window.HTMLFormElement.prototype.submit = function () { submits.push(snap(this)); };
        window.addEventListener('submit', (ev) => {
            ev.preventDefault();
            submits.push(snap(ev.target));
        });

        window.eval(fs.readFileSync(path.join(root, 'assets', 'js', 'app.js'), 'utf8'));
        window.eval(fs.readFileSync(path.join(root, 'assets', 'js', 'admin.js'), 'utf8'));

        const doc = window.document;
        const isGaleri = page === 'galeri.php';
        const rowSel = isGaleri ? '.checkRowGaleri' : '.checkRowBerita';
        const applyId = isGaleri ? 'bulkApplyGaleri' : 'bulkApplyBerita';
        const actionId = isGaleri ? 'bulkActionGaleri' : 'bulkActionBerita';
        const formId = isGaleri ? 'formBulkGaleri' : 'formBulkBerita';

        // --- tombol hapus per baris
        const del = doc.querySelector('[data-row-delete]');
        cek('tombol hapus per baris ada', !!del);
        if (!del) {
            console.log('  (tidak ada data — sisa uji dilewati)');
            continue;
        }
        {
            dialogs.length = 0;
            submits.length = 0;
            del.dispatchEvent(new window.MouseEvent('click', { bubbles: true, cancelable: true }));
            cek('hanya 1 dialog konfirmasi', dialogs.length === 1, '(' + dialogs.length + ' dialog)');
            const s = submits[submits.length - 1] || {};
            cek('payload aksi=hapus', s.aksi === 'hapus');
            cek('payload menyertakan id', !!s.id, 'id=' + (s.id || '-'));
        }

        // --- bulk: pilih 2 baris + aksi Hapus + Terapkan
        const rows = Array.from(doc.querySelectorAll(rowSel));
        const apply = doc.getElementById(applyId);
        const action = doc.getElementById(actionId);
        rows.slice(0, 2).forEach((c) => {
            c.checked = true;
            c.dispatchEvent(new window.Event('change', { bubbles: true }));
        });
        action.value = 'hapus';
        action.dispatchEvent(new window.Event('change', { bubbles: true }));

        dialogs.length = 0;
        apply.dispatchEvent(new window.MouseEvent('click', { bubbles: true, cancelable: true }));
        cek('bulk: 1 dialog konfirmasi', dialogs.length === 1, '(' + dialogs.length + ' dialog)');

        const bulkForm = doc.getElementById(formId);
        const aksiVal = bulkForm.querySelector('input[name="aksi"]').value;
        cek('bulk: hidden aksi=bulk', aksiVal === 'bulk', 'aksi=' + aksiVal);
        cek('bulk: bulk_action=hapus',
            bulkForm.querySelector('select[name="bulk_action"]').value === 'hapus');
        cek('bulk: 2 ids[] terkirim',
            bulkForm.querySelectorAll('input[name="ids[]"]:checked').length === 2);
    }

    console.log('\n' + (fail === 0 ? 'UJI HAPUS (JS) LULUS' : 'ADA ' + fail + ' UJI GAGAL'));
    process.exit(fail === 0 ? 0 : 1);
})();
