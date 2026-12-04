<?php
/** Form tambah/ubah template surat. Variabel: $edit */
?>
<h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
    <?= !empty($edit) ? 'Ubah Template' : 'Tambah Template' ?>
</h2>

<form method="post" enctype="multipart/form-data" class="flex flex-col gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">

    <div>
        <label for="nama" class="field-label">Nama Template <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" class="field-input" required maxlength="160"
               value="<?= e($edit['nama'] ?? '') ?>" placeholder="Surat Jaminan Keluarga">
    </div>
    <div>
        <label for="deskripsi" class="field-label">Deskripsi Singkat</label>
        <textarea id="deskripsi" name="deskripsi" rows="2" class="field-textarea" maxlength="300"><?= e($edit['deskripsi'] ?? '') ?></textarea>
    </div>
    <div class="grid grid-cols-2 gap-2">
        <div>
            <label for="grup" class="field-label">Grup</label>
            <select id="grup" name="grup" class="field-input">
                <option value="surat" <?= ($edit['grup'] ?? 'surat') === 'surat' ? 'selected' : '' ?>>Template Surat</option>
                <option value="dokumen" <?= ($edit['grup'] ?? '') === 'dokumen' ? 'selected' : '' ?>>Dokumen Publik</option>
            </select>
        </div>
        <div>
            <label for="kategori" class="field-label">Kategori</label>
            <select id="kategori" name="kategori" class="field-input">
                <?php foreach (['umum' => 'Umum', 'pb' => 'PB', 'cb' => 'CB', 'cmb' => 'CMB', 'asimilasi' => 'Asimilasi', 'panduan' => 'Panduan', 'regulasi' => 'Regulasi'] as $k => $v): ?>
                    <option value="<?= e($k) ?>" <?= ($edit['kategori'] ?? 'umum') === $k ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div>
        <label for="urutan" class="field-label">Urutan</label>
        <input type="number" id="urutan" name="urutan" class="field-input" min="0"
               value="<?= (int) ($edit['urutan'] ?? 0) ?>">
    </div>
    <div>
        <label for="file" class="field-label">Berkas</label>
        <input type="file" id="file" name="file" accept=".pdf,.doc,.docx"
               class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
        <p class="field-hint">PDF/DOC/DOCX, maks. 2 MB. Ukuran terisi otomatis.</p>
        <?php if (!empty($edit['file'])): ?>
            <p class="mt-1 flex items-center gap-1 text-[11px] text-slate-500">
                <span class="material-symbols-outlined text-[14px]">attach_file</span>
                <?= e($edit['file']) ?> (<?= e($edit['ukuran'] ?: '-') ?>)
            </p>
        <?php endif; ?>
    </div>
    <div>
        <label for="ukuran" class="field-label">Label Ukuran (opsional)</label>
        <input type="text" id="ukuran" name="ukuran" class="field-input" maxlength="30"
               value="<?= e($edit['ukuran'] ?? '') ?>" placeholder="otomatis dari berkas">
    </div>
    <label class="flex items-center gap-2 text-body-sm text-slate-600">
        <input type="checkbox" name="is_active" value="1" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
        Tampilkan di halaman publik
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-md flex-1">
            <span class="material-symbols-outlined text-[18px]">save</span> Simpan
        </button>
        <?php if (!empty($edit)): ?>
            <a href="<?= e(base_url('admin/surat.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
        <?php endif; ?>
    </div>
</form>
