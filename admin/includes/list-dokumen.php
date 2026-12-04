<?php
/** Daftar + form dokumen. Variabel: $dokumen, $editDok */
?>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
    <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
        <h2 class="text-title-md font-title-md font-bold text-primary-container">Dokumen &amp; Template</h2>
        <span class="badge badge-neutral"><?= count($dokumen) ?></span>
    </div>
    <?php if ($dokumen): ?>
        <ul class="divide-y divide-slate-100">
            <?php foreach ($dokumen as $d): ?>
                <li class="flex items-center gap-2 px-4 py-3">
                    <span class="material-symbols-outlined text-[20px] text-primary-container">picture_as_pdf</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-body-md font-semibold text-on-surface"><?= e($d['nama']) ?></p>
                        <p class="text-[11px] text-slate-500">
                            <?= e($d['kategori']) ?><?= $d['ukuran'] ? ' • ' . e($d['ukuran']) : '' ?>
                            <?= $d['file'] ? '' : ' • belum ada berkas' ?>
                        </p>
                    </div>
                    <a href="<?= e(base_url('admin/faq.php?edit_dok=' . (int) $d['id'])) ?>"
                       class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-primary-container">
                        <span class="material-symbols-outlined text-[16px]">edit</span>
                    </a>
                    <form method="post" class="inline" data-delete="Hapus dokumen ini?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                        <input type="hidden" name="jenis" value="dokumen">
                        <input type="hidden" name="aksi" value="hapus">
                        <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-danger-container hover:text-danger">
                            <span class="material-symbols-outlined text-[16px]">delete</span>
                        </button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <?php admin_empty('Belum ada dokumen.', 'folder'); ?>
    <?php endif; ?>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
        <?= $editDok ? 'Ubah Dokumen' : 'Tambah Dokumen' ?>
    </h2>
    <form method="post" enctype="multipart/form-data" class="flex flex-col gap-3">
        <?= csrf_field() ?>
        <input type="hidden" name="jenis" value="dokumen">
        <input type="hidden" name="id" value="<?= (int) ($editDok['id'] ?? 0) ?>">
        <div>
            <label for="nama_dok" class="field-label">Nama Dokumen <span class="text-danger">*</span></label>
            <input type="text" id="nama_dok" name="nama" class="field-input" required maxlength="160"
                   value="<?= e($editDok['nama'] ?? '') ?>">
        </div>
        <div>
            <label for="deskripsi_dok" class="field-label">Deskripsi</label>
            <input type="text" id="deskripsi_dok" name="deskripsi" class="field-input" maxlength="255"
                   value="<?= e($editDok['deskripsi'] ?? '') ?>">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label for="kategori_dok" class="field-label">Kategori</label>
                <select id="kategori_dok" name="kategori" class="field-input">
                    <?php foreach (['template', 'panduan', 'regulasi'] as $k): ?>
                        <option value="<?= $k ?>" <?= ($editDok['kategori'] ?? 'template') === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="ukuran_dok" class="field-label">Ukuran</label>
                <input type="text" id="ukuran_dok" name="ukuran" class="field-input" maxlength="30"
                       value="<?= e($editDok['ukuran'] ?? '') ?>" placeholder="120 KB">
            </div>
        </div>
        <div>
            <label for="file_dok" class="field-label">Berkas (PDF)</label>
            <input type="file" id="file_dok" name="file" accept="application/pdf,image/*"
                   class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary btn-md flex-1">
                <span class="material-symbols-outlined text-[18px]">save</span> Simpan
            </button>
            <?php if ($editDok): ?>
                <a href="<?= e(base_url('admin/faq.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>
