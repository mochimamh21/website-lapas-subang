<?php
/**
 * CMS — Sambutan & Identitas Kalapas.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('sambutan');

$page_title  = 'Sambutan Kalapas';
$active_menu = 'sambutan';

$kalapas = fetch_one('SELECT * FROM pejabat WHERE is_kalapas = 1 ORDER BY id LIMIT 1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $fields = [
        'kalapas_judul'    => input('kalapas_judul'),
        'kalapas_sambutan' => (string) ($_POST['kalapas_sambutan'] ?? ''),
        'kalapas_pilar'    => input('kalapas_pilar'),
    ];

    foreach ($fields as $key => $value) {
        $exists = fetch_count('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key]);
        if ($exists) {
            db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$value, $key]);
        } else {
            db_insert('settings', [
                'setting_key'   => $key,
                'setting_value' => $value,
                'setting_group' => 'kalapas',
            ]);
        }
    }

    if ($kalapas) {
        $data = [
            'nama'    => input('nama') ?: $kalapas['nama'],
            'gelar'   => input('gelar') ?: null,
            'jabatan' => input('jabatan') ?: $kalapas['jabatan'],
            'nip'     => input('nip') ?: null,
            'kutipan' => input('kutipan') ?: null,
        ];

        if (!empty($_FILES['foto']['name'])) {
            $foto = upload_file($_FILES['foto'], 'media');
            if ($foto) {
                if ($kalapas['foto']) {
                    delete_upload($kalapas['foto']);
                }
                $data['foto'] = $foto;
            }
        }

        db_update('pejabat', $data, 'id = :wid', ['wid' => $kalapas['id']]);
    }

    log_activity('ubah', 'sambutan', $kalapas['id'] ?? null, 'Perbarui sambutan Kalapas');
    flash('success', 'Sambutan dan identitas Kalapas berhasil disimpan.');
    redirect('admin/sambutan.php');
}

$kalapas = fetch_one('SELECT * FROM pejabat WHERE is_kalapas = 1 ORDER BY id LIMIT 1');
$pilar   = (string) setting('kalapas_pilar', 'Kepribadian|Kemandirian|Ketertiban');

require_once __DIR__ . '/includes/admin-header.php';
?>
<form method="post" enctype="multipart/form-data" class="grid gap-4 xl:grid-cols-3">
    <?= csrf_field() ?>

    <div class="flex flex-col gap-4 xl:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Teks Sambutan</h2>
            <div class="flex flex-col gap-3">
                <div>
                    <label for="kalapas_judul" class="field-label">Judul Sambutan</label>
                    <input type="text" id="kalapas_judul" name="kalapas_judul" class="field-input" maxlength="200"
                           value="<?= e(setting('kalapas_judul', 'Membangun Pembinaan yang Humanis, Mandiri, dan Berkeadilan')) ?>">
                </div>
                <div>
                    <label for="kalapas_sambutan" class="field-label">Isi Sambutan</label>
                    <textarea id="kalapas_sambutan" name="kalapas_sambutan" rows="14" class="field-textarea"
                              data-counter="#hitungSambutan"><?= e(setting('kalapas_sambutan', '')) ?></textarea>
                    <p class="field-hint">
                        Pisahkan paragraf dengan baris kosong.
                        <span id="hitungSambutan" class="tabular font-semibold text-slate-600">0</span> karakter.
                    </p>
                </div>
                <div>
                    <label for="kalapas_pilar" class="field-label">Tiga Pilar Komitmen</label>
                    <input type="text" id="kalapas_pilar" name="kalapas_pilar" class="field-input" maxlength="255"
                           value="<?= e($pilar) ?>">
                    <p class="field-hint">Pisahkan dengan tanda <code>|</code> — contoh: Kepribadian|Kemandirian|Ketertiban</p>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">
            <span class="material-symbols-outlined text-[20px]">save</span>
            Simpan Perubahan
        </button>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Identitas Kalapas</h2>
        <img id="previewFoto" src="<?= e($kalapas && $kalapas['foto'] ? upload_url($kalapas['foto']) : asset('img/kalapas.jpg')) ?>"
             alt="Foto Kalapas" class="mb-3 aspect-[4/5] w-full rounded-lg border border-slate-200 object-cover">
        <div class="flex flex-col gap-3">
            <div>
                <label for="foto" class="field-label">Ganti Foto</label>
                <input type="file" id="foto" name="foto" accept="image/*" data-preview="#previewFoto"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
            </div>
            <div>
                <label for="nama" class="field-label">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="field-input" maxlength="120" value="<?= e($kalapas['nama'] ?? '') ?>">
            </div>
            <div>
                <label for="gelar" class="field-label">Gelar</label>
                <input type="text" id="gelar" name="gelar" class="field-input" maxlength="80" value="<?= e($kalapas['gelar'] ?? '') ?>">
            </div>
            <div>
                <label for="jabatan" class="field-label">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" class="field-input" maxlength="120"
                       value="<?= e($kalapas['jabatan'] ?? 'Kepala Lembaga Pemasyarakatan Kelas IIA Subang') ?>">
            </div>
            <div>
                <label for="nip" class="field-label">NIP</label>
                <input type="text" id="nip" name="nip" class="field-input tabular" maxlength="40" value="<?= e($kalapas['nip'] ?? '') ?>">
            </div>
            <div>
                <label for="kutipan" class="field-label">Kutipan Singkat</label>
                <textarea id="kutipan" name="kutipan" rows="2" class="field-textarea" maxlength="255"><?= e($kalapas['kutipan'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

