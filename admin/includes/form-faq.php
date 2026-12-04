<?php
/** Form tambah/ubah FAQ. Variabel: $editFaq */
?>
<h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
    <?= !empty($editFaq) ? 'Ubah FAQ' : 'Tambah FAQ' ?>
</h2>
<form method="post" class="flex flex-col gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($editFaq['id'] ?? 0) ?>">

    <div class="grid grid-cols-2 gap-2">
        <div>
            <label for="kategori" class="field-label">Kategori</label>
            <select id="kategori" name="kategori" class="field-input">
                <?php foreach (['umum', 'kunjungan', 'integrasi', 'pengaduan'] as $k): ?>
                    <option value="<?= $k ?>" <?= ($editFaq['kategori'] ?? 'umum') === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="urutan" class="field-label">Urutan</label>
            <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                   value="<?= (int) ($editFaq['urutan'] ?? 0) ?>">
        </div>
    </div>
    <div>
        <label for="pertanyaan" class="field-label">Pertanyaan <span class="text-danger">*</span></label>
        <input type="text" id="pertanyaan" name="pertanyaan" class="field-input" required maxlength="255"
               value="<?= e($editFaq['pertanyaan'] ?? '') ?>">
    </div>
    <div>
        <label for="jawaban" class="field-label">Jawaban</label>
        <textarea id="jawaban" name="jawaban" rows="4" class="field-textarea" required><?= e($editFaq['jawaban'] ?? '') ?></textarea>
    </div>
    <label class="flex items-center gap-2 text-body-sm text-slate-600">
        <input type="checkbox" name="is_active" value="1" <?= ($editFaq['is_active'] ?? 1) ? 'checked' : '' ?>>
        Tampilkan di website
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-md flex-1">
            <span class="material-symbols-outlined text-[18px]">save</span> Simpan
        </button>
        <?php if (!empty($editFaq)): ?>
            <a href="<?= e(base_url('admin/faq.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
        <?php endif; ?>
    </div>
</form>
