<?php
/** Sidebar form berita. Variabel: $row, $kategoris */
$pubAt = field_value($row, 'published_at');
?>
<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h3 class="mb-3 text-label-md font-bold uppercase tracking-wide text-slate-500">Publikasi</h3>
    <div class="flex flex-col gap-3">
        <div>
            <label for="status" class="field-label">Status</label>
            <select id="status" name="status" class="field-input">
                <?php foreach (['draft' => 'Draf', 'review' => 'Menunggu Review', 'published' => 'Terbit'] as $k => $v): ?>
                    <option value="<?= $k ?>" <?= field_value($row, 'status', 'draft') === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="category_id" class="field-label">Kategori</label>
            <select id="category_id" name="category_id" class="field-input">
                <option value="">— Tanpa kategori —</option>
                <?php foreach ($kategoris as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (string) field_value($row, 'category_id') === (string) $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="published_at" class="field-label">Tanggal Terbit</label>
            <input type="datetime-local" id="published_at" name="published_at" class="field-input"
                   value="<?= $pubAt ? e(date('Y-m-d\TH:i', strtotime($pubAt))) : '' ?>">
        </div>
        <label class="flex items-center gap-2 text-body-sm text-slate-600">
            <input type="checkbox" name="is_featured" value="1" <?= field_value($row, 'is_featured') ? 'checked' : '' ?>>
            Jadikan sorotan utama
        </label>
    </div>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h3 class="mb-3 text-label-md font-bold uppercase tracking-wide text-slate-500">Gambar Utama</h3>
    <img id="previewGambar" src="<?= e(upload_url(field_value($row, 'gambar') ?: null)) ?>"
         alt="Pratinjau" class="mb-2 aspect-video w-full rounded-lg border border-slate-200 object-cover">
    <input type="file" name="gambar" accept="image/*" data-preview="#previewGambar"
           class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
    <p class="field-hint">JPG/PNG/WEBP maks. 2 MB.</p>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h3 class="mb-3 text-label-md font-bold uppercase tracking-wide text-slate-500">Redaksi &amp; SEO</h3>
    <div class="flex flex-col gap-3">
        <div>
            <label for="penulis" class="field-label">Penulis</label>
            <input type="text" id="penulis" name="penulis" class="field-input" maxlength="100"
                   value="<?= e(field_value($row, 'penulis', auth_user()['nama'] ?? 'Humas Lapas Subang')) ?>">
        </div>
        <div>
            <label for="tags" class="field-label">Tagar</label>
            <input type="text" id="tags" name="tags" class="field-input" maxlength="255"
                   value="<?= e(field_value($row, 'tags')) ?>" placeholder="kamtib,zerohalinar">
            <p class="field-hint">Pisahkan dengan koma.</p>
        </div>
        <div>
            <label for="meta_title" class="field-label">Meta Title</label>
            <input type="text" id="meta_title" name="meta_title" class="field-input" maxlength="160"
                   value="<?= e(field_value($row, 'meta_title')) ?>">
        </div>
        <div>
            <label for="meta_description" class="field-label">Meta Description</label>
            <textarea id="meta_description" name="meta_description" rows="2" class="field-textarea" maxlength="255"><?= e(field_value($row, 'meta_description')) ?></textarea>
        </div>
    </div>
</div>
