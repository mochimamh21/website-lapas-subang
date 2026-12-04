<?php
/** Timeline sejarah admin. Variabel: $timeline, $timelineEdit */
?>
<div class="rounded-xl border border-slate-200 bg-white shadow-card">
    <div class="border-b border-slate-200 px-4 py-3">
        <h2 class="text-title-md font-title-md font-bold text-primary-container">Timeline Sejarah (<?= count($timeline) ?>)</h2>
    </div>
    <ul class="max-h-56 divide-y divide-slate-100 overflow-y-auto">
        <?php foreach ($timeline as $t): ?>
            <li class="flex items-center gap-2 px-3 py-2">
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-secondary"><?= e($t['periode']) ?></p>
                    <p class="truncate text-body-sm font-semibold text-on-surface"><?= e($t['judul']) ?></p>
                </div>
                <a href="<?= e(base_url('admin/profil.php?timeline=' . (int) $t['id'])) ?>"
                   class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-primary-container">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                </a>
                <form method="post" class="inline" data-delete="Hapus timeline ini?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi_post" value="hapus_timeline">
                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                    <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-danger-container hover:text-danger">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
        <?php if (!$timeline): ?>
            <li class="px-3 py-3 text-body-sm text-slate-500">Belum ada timeline.</li>
        <?php endif; ?>
    </ul>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
        <?= $timelineEdit ? 'Ubah Timeline' : 'Tambah Timeline' ?>
    </h2>
    <form method="post" class="flex flex-col gap-3">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi_post" value="timeline">
        <input type="hidden" name="id" value="<?= (int) ($timelineEdit['id'] ?? 0) ?>">
        <div>
            <label for="periode" class="field-label">Periode <span class="text-danger">*</span></label>
            <input type="text" id="periode" name="periode" class="field-input" required maxlength="60"
                   value="<?= e($timelineEdit['periode'] ?? '') ?>" placeholder="Tahun 1985">
        </div>
        <div>
            <label for="judul_tl" class="field-label">Judul <span class="text-danger">*</span></label>
            <input type="text" id="judul_tl" name="judul" class="field-input" required maxlength="160"
                   value="<?= e($timelineEdit['judul'] ?? '') ?>">
        </div>
        <div>
            <label for="deskripsi_tl" class="field-label">Deskripsi</label>
            <textarea id="deskripsi_tl" name="deskripsi" rows="4" class="field-textarea"><?= e($timelineEdit['deskripsi'] ?? '') ?></textarea>
        </div>
        <div>
            <label for="urutan_tl" class="field-label">Urutan</label>
            <input type="number" id="urutan_tl" name="urutan" class="field-input" min="0"
                   value="<?= (int) ($timelineEdit['urutan'] ?? 0) ?>">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary btn-md flex-1">
                <span class="material-symbols-outlined text-[18px]">save</span> Simpan
            </button>
            <?php if ($timelineEdit): ?>
                <a href="<?= e(base_url('admin/profil.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>
