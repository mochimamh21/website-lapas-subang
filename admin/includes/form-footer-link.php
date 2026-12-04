<?php
/** Form tautan footer. Variabel: $edit, $grupLabel */
$editId = (int) ($edit['id'] ?? 0);
?>
<h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
    <?= $editId ? 'Ubah Tautan' : 'Tambah Tautan' ?>
</h2>
<form method="post" class="flex flex-col gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi_post" value="simpan">
    <input type="hidden" name="id" value="<?= $editId ?>">

    <div>
        <label for="label" class="field-label">Label <span class="text-danger">*</span></label>
        <input type="text" id="label" name="label" class="field-input" required maxlength="120"
               value="<?= e($edit['label'] ?? '') ?>">
    </div>
    <div>
        <label for="url" class="field-label">URL <span class="text-danger">*</span></label>
        <input type="text" id="url" name="url" class="field-input" required maxlength="255"
               value="<?= e($edit['url'] ?? '') ?>" placeholder="pengaduan.php">
        <p class="field-hint">
            Halaman internal: <code>pengaduan.php</code> &middot;
            Kunjungan: <code>kunjungan</code> &middot;
            Luar: <code>https://...</code>
        </p>
    </div>
    <div class="grid grid-cols-2 gap-2">
        <div>
            <label for="grup" class="field-label">Kolom</label>
            <select id="grup" name="grup" class="field-input">
                <?php foreach ($grupLabel as $k => $v): ?>
                    <option value="<?= e($k) ?>" <?= ($edit['grup'] ?? 'layanan') === $k ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="urutan" class="field-label">Urutan</label>
            <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                   value="<?= (int) ($edit['urutan'] ?? 0) ?>">
        </div>
    </div>

    <label class="flex items-center gap-2 text-body-sm text-slate-600">
        <input type="checkbox" name="is_external" value="1" <?= !empty($edit['is_external']) ? 'checked' : '' ?>>
        Buka di tab baru
    </label>
    <label class="flex items-center gap-2 text-body-sm text-slate-600">
        <input type="checkbox" name="is_active" value="1" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
        Tampilkan di footer
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-md flex-1">
            <span class="material-symbols-outlined text-[18px]">save</span> Simpan
        </button>
        <?php if ($editId): ?>
            <a href="<?= e(base_url('admin/footer.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
        <?php endif; ?>
    </div>
</form>
