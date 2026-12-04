/**
 * Uji logika bulk action dengan DOM tiruan (jsdom).
 * Memastikan checkbox, counter, dan tombol bekerja.
 *
 * Pemakaian: node scripts/test-bulk-js.js
 */
const fs = require('fs');
const path = require('path');
const { JSDOM } = require('jsdom');

const html = `<!DOCTYPE html><html><body>
<form method="post" id="formBulkBerita">
  <select name="bulk_action" id="bulkActionBerita">
    <option value="">— Pilih aksi —</option>
    <option value="publish">Terbitkan</option>
    <option value="hapus">Hapus</option>
  </select>
  <button type="submit" id="bulkApplyBerita" disabled>Terapkan</button>
  <span id="bulkCountBerita">0</span>
  <input type="checkbox" id="checkAllBerita">
  <input type="checkbox" class="checkRowBerita" value="1">
  <input type="checkbox" class="checkRowBerita" value="2">
  <input type="checkbox" class="checkRowBerita" value="3">
</form>
<form method="post" id="formBulkGaleri">
  <select name="bulk_action" id="bulkActionGaleri">
    <option value="">— Pilih aksi —</option>
    <option value="aktif">Aktifkan</option>
  </select>
  <button type="submit" id="bulkApplyGaleri" disabled>Terapkan</button>
  <span id="bulkCountGaleri">0</span>
  <input type="checkbox" id="checkAllGaleri">
  <input type="checkbox" class="checkRowGaleri" value="1">
  <input type="checkbox" class="checkRowGaleri" value="2">
</form>
</body></html>`;

const dom = new JSDOM(html, { runScripts: 'outside-only', url: 'http://localhost/' });
const { window } = dom;

// stub yang tidak tersedia di jsdom
window.confirm = () => true;
window.alert = () => {};
window.fetch = () => Promise.resolve({ json: () => Promise.resolve({ ok: true }) });

// jalankan admin.js
const code = fs.readFileSync(path.join(__dirname, '..', 'assets', 'js', 'admin.js'), 'utf8');
window.eval(code);

const $ = (id) => window.document.getElementById(id);
const rows = () => Array.from(window.document.querySelectorAll('.checkRowBerita'));

let fail = 0;
function cek(label, ok, extra = '') {
    console.log(`${label.padEnd(50)} ${ok ? 'OK  ' : 'FAIL'} ${extra}`);
    if (!ok) fail++;
}

const apply = $('bulkApplyBerita');
const counter = $('bulkCountBerita');
const checkAll = $('checkAllBerita');
const action = $('bulkActionBerita');

// 1. kondisi awal
cek('awal: tombol disabled', apply.disabled === true);
cek('awal: counter 0', counter.textContent === '0');

// 2. centang 1 baris
rows()[0].checked = true;
rows()[0].dispatchEvent(new window.Event('change'));
cek('1 dipilih: counter = 1', counter.textContent === '1');
cek('1 dipilih: tombol masih disabled (aksi kosong)', apply.disabled === true);

// 3. pilih aksi
action.value = 'publish';
action.dispatchEvent(new window.Event('change'));
cek('aksi dipilih: tombol aktif', apply.disabled === false);

// 4. pilih semua
checkAll.checked = true;
checkAll.dispatchEvent(new window.Event('change'));
cek('pilih semua: 3 baris tercentang', rows().filter((c) => c.checked).length === 3);
cek('pilih semua: counter = 3', counter.textContent === '3');

// 5. batal satu
rows()[1].checked = false;
rows()[1].dispatchEvent(new window.Event('change'));
cek('batal 1: counter = 2', counter.textContent === '2');
cek('batal 1: checkAll indeterminate', checkAll.indeterminate === true);

// 6. hapus semua centang
rows().forEach((c) => {
    c.checked = false;
    c.dispatchEvent(new window.Event('change'));
});
cek('tanpa pilih: tombol disabled lagi', apply.disabled === true);

// 7. form galeri
const gApply = $('bulkApplyGaleri');
const gCounter = $('bulkCountGaleri');
const gRows = Array.from(window.document.querySelectorAll('.checkRowGaleri'));

gRows[0].checked = true;
gRows[0].dispatchEvent(new window.Event('change'));
cek('galeri: counter = 1', gCounter.textContent === '1');

$('bulkActionGaleri').value = 'aktif';
$('bulkActionGaleri').dispatchEvent(new window.Event('change'));
cek('galeri: tombol aktif', gApply.disabled === false);

console.log('\n' + (fail === 0 ? 'LOGIKA BULK JS LULUS' : `ADA ${fail} PENGUJIAN GAGAL`));
process.exit(fail === 0 ? 0 : 1);
