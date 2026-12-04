<?php
/**
 * CMS — Pejabat Struktural.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('pejabat');

$page_title  = 'Pejabat Struktural';
$active_menu = 'pejabat';

$aksi = input('aksi', 'daftar');
$id   = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        $row = fetch_one('SELECT * FROM pejabat WHERE id = ?', [$id]);
        if ($row) {
            if ($row['foto'] && !$row['is_kalapas']) {
                delete_upload($row['foto']);
            }
            db_delete('pejabat', 'id = ?', [$id]);
            log_activity('hapus', 'pejabat', $id, 'Hapus pejabat: ' . $row['nama']);
            flash('success', 'Data pejabat dihapus.');
        }
        redirect('admin/pejabat.php');
    }

    $nama = input('nama');
    if (mb_strlen($nama) < 3) {
        flash('error', 'Nama pejabat minimal 3 karakter.');
        redirect('admin/pejabat.php' . ($id ? '?aksi=ubah&id=' . $id : '?aksi=baru'));
    }

    $eselon = input('eselon');
    $data = [
        'nama'       => $nama,
        'gelar'      => input('gelar') ?: null,
        'jabatan'    => input('jabatan') ?: '-',
        'eselon'     => in_array($eselon, ['II', 'III', 'IV', 'V'], true) ? $eselon : 'IV',
        'nip'        => input('nip') ?: null,
        'pendidikan' => input('pendidikan') ?: null,
        'kutipan'    => input('kutipan') ?: null,
        'is_active'  => isset($_POST['is_active']) ? 1 : 0,
        'urutan'     => input_int('urutan'),
    ];

    if (!empty($_FILES['foto']['name'])) {
        $foto = upload_file($_FILES['foto'], 'media');
        if ($foto) {
            if ($id) {
                $old = fetch_one('SELECT foto FROM pejabat WHERE id = ?', [$id]);
                if ($old && $old['foto']) {
                    delete_upload($old['foto']);
                }
            }
            $data['foto'] = $foto;
        }
    }

    if ($id) {
        db_update('pejabat', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Data pejabat diperbarui.');
    } else {
        db_insert('pejabat', $data);
        flash('success', 'Pejabat baru ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'pejabat', $id ?: null, 'Pejabat: ' . $nama);
    redirect('admin/pejabat.php');
}

$edit  = $id ? fetch_one('SELECT * FROM pejabat WHERE id = ?', [$id]) : [];
$items = fetch_all('SELECT * FROM pejabat ORDER BY is_kalapas DESC, urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<?php if ($aksi === 'baru' || $aksi === 'ubah'): ?>
    <?php admin_page_head(
        $id ? 'Ubah Pejabat' : 'Tambah Pejabat',
        'Lengkapi data pejabat struktural.',
        base_url('admin/pejabat.php'),
        'Kembali',
        'arrow_back'
    ); ?>

    <form method="post" enctype="multipart/form-data" class="grid gap-4 xl:grid-cols-3">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card xl:col-span-2">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama" class="field-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" class="field-input" required maxlength="120"
                           value="<?= e(field_value($edit, 'nama')) ?>">
                </div>
                <div>
                    <label for="gelar" class="field-label">Gelar</label>
                    <input type="text" id="gelar" name="gelar" class="field-input" maxlength="80"
                           value="<?= e(field_value($edit, 'gelar')) ?>" placeholder="S.H., M.Si.">
                </div>
                <div>
                    <label for="nip" class="field-label">NIP</label>
                    <input type="text" id="nip" name="nip" class="field-input tabular" maxlength="40"
                           value="<?= e(field_value($edit, 'nip')) ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="jabatan" class="field-label">Jabatan <span class="text-danger">*</span></label>
                    <input type="text" id="jabatan" name="jabatan" class="field-input" required maxlength="120"
                           value="<?= e(field_value($edit, 'jabatan')) ?>">
                </div>
                <div>
                    <label for="eselon" class="field-label">Eselon</label>
                    <select id="eselon" name="eselon" class="field-input">
                        <?php foreach (['II', 'III', 'IV', 'V'] as $es): ?>
                            <option value="<?= $es ?>" <?= field_value($edit, 'eselon', 'IV') === $es ? 'selected' : '' ?>><?= $es ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="urutan" class="field-label">Urutan Tampil</label>
                    <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                           value="<?= (int) field_value($edit, 'urutan', 0) ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="pendidikan" class="field-label">Pendidikan</label>
                    <input type="text" id="pendidikan" name="pendidikan" class="field-input" maxlength="120"
                           value="<?= e(field_value($edit, 'pendidikan')) ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="kutipan" class="field-label">Kutipan / Moto</label>
                    <textarea id="kutipan" name="kutipan" rows="2" class="field-textarea" maxlength="255"><?= e(field_value($edit, 'kutipan')) ?></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2 text-body-sm text-slate-600">
                        <input type="checkbox" name="is_active" value="1" <?= field_value($edit, 'is_active', 1) ? 'checked' : '' ?>>
                        Tampilkan di website
                    </label>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
                <h3 class="mb-3 text-label-md font-bold uppercase tracking-wide text-slate-500">Foto Resmi</h3>
                <img id="previewFotoPejabat" src="<?= e(upload_url(field_value($edit, 'foto') ?: null)) ?>"
                     alt="Pratinjau" class="mb-2 aspect-[3/4] w-full rounded-lg border border-slate-200 object-cover">
                <input type="file" name="foto" accept="image/*" data-preview="#previewFotoPejabat"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
                <p class="field-hint">Rasio 3:4, maks. 2 MB.</p>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-md flex-1">
                    <span class="material-symbols-outlined text-[18px]">save</span> Simpan
                </button>
                <a href="<?= e(base_url('admin/pejabat.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
            </div>
        </div>
    </form>


<?php else: ?>
    <?php admin_page_head(
        'Pejabat Struktural',
        'Total ' . count($items) . ' pejabat terdaftar.',
        base_url('admin/pejabat.php?aksi=baru'),
        'Tambah Pejabat',
        'person_add'
    ); ?>

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($items as $p): ?>
            <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                <div class="flex gap-3 p-3">
                    <img src="<?= e($p['foto'] ? upload_url($p['foto']) : asset('img/pejabat-2.jpg')) ?>"
                         alt="<?= e($p['nama']) ?>" class="h-24 w-20 shrink-0 rounded-lg object-cover object-top">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-1">
                            <span class="badge badge-neutral">Eselon <?= e($p['eselon']) ?></span>
                            <?php if ($p['is_kalapas']): ?>
                                <span class="badge badge-gold">Kalapas</span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 truncate text-title-md font-title-md font-bold text-on-surface">
                            <?= e($p['nama']) ?><?= $p['gelar'] ? ', ' . e($p['gelar']) : '' ?>
                        </p>
                        <p class="text-body-sm leading-snug text-primary-container"><?= e($p['jabatan']) ?></p>
                        <?php if (!$p['is_active']): ?>
                            <span class="badge badge-danger mt-1">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 px-3 py-2">
                    <span class="text-[11px] text-slate-400 tabular">Urutan <?= (int) $p['urutan'] ?></span>
                    <?= admin_actions(
                        base_url('admin/pejabat.php?aksi=ubah&id=' . (int) $p['id']),
                        base_url('admin/pejabat.php?id=' . (int) $p['id']),
                        'Hapus pejabat "' . $p['nama'] . '"?'
                    ) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$items): ?>
        <div class="rounded-xl border border-slate-200 bg-white shadow-card">
            <?php admin_empty('Belum ada data pejabat.', 'badge'); ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

