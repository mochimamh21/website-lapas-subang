<?php
/** Detail pengaduan. Variabel: $detail */
?>
<div class="mb-4 rounded-xl border border-slate-200 bg-white shadow-card">
    <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-200 px-4 py-3">
        <div>
            <h2 class="text-title-md font-title-md font-bold text-primary-container"><?= e($detail['judul']) ?></h2>
            <p class="text-body-sm text-slate-500 tabular">
                <?= e($detail['kode_laporan']) ?> • <?= e(strtoupper($detail['tipe'])) ?> • <?= e(waktu_id($detail['created_at'])) ?>
            </p>
        </div>
        <a href="<?= e(base_url('admin/pengaduan.php')) ?>" class="text-label-md font-bold text-slate-500 hover:text-primary-container">Tutup</a>
    </div>

    <div class="grid gap-4 p-4 md:grid-cols-2">
        <div>
            <p class="text-label-md font-bold uppercase tracking-wide text-slate-500">Isi Laporan</p>
            <p class="mt-1 whitespace-pre-line text-body-md text-slate-700"><?= e($detail['isi']) ?></p>

            <?php if ($detail['lampiran']): ?>
                <a href="<?= e(base_url('uploads/lampiran/' . $detail['lampiran'])) ?>" target="_blank" rel="noopener"
                   class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-body-sm hover:bg-slate-50">
                    <span class="material-symbols-outlined text-[18px] text-primary-container">attachment</span>
                    Lihat Lampiran
                </a>
            <?php endif; ?>
        </div>

        <dl class="grid grid-cols-2 gap-3 text-body-sm">
            <div>
                <dt class="text-slate-500">Pelapor</dt>
                <dd class="font-semibold text-on-surface">
                    <?= $detail['is_rahasia'] ? '<span class="text-slate-400">Dirahasiakan</span>' : e($detail['nama']) ?>
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Kontak</dt>
                <dd class="font-semibold text-on-surface">
                    <?= $detail['is_rahasia'] ? '<span class="text-slate-400">Dirahasiakan</span>' : e($detail['no_hp'] ?: ($detail['email'] ?: '-')) ?>
                </dd>
            </div>
            <div class="col-span-2">
                <dt class="text-slate-500">Terlapor</dt>
                <dd class="font-semibold text-on-surface"><?= e($detail['terlapor'] ?: '-') ?></dd>
            </div>
        </dl>

        <form method="post" class="flex flex-col gap-3 border-t border-slate-100 pt-3 md:col-span-2">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <div class="grid gap-2 sm:grid-cols-3">
                <div>
                    <label for="status" class="field-label">Status</label>
                    <select id="status" name="status" class="field-input">
                        <?php foreach (['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $detail['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="tanggapan" class="field-label">Tanggapan</label>
                    <textarea id="tanggapan" name="tanggapan" rows="2" class="field-textarea" maxlength="2000"><?= e($detail['tanggapan'] ?? '') ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-md self-start">
                <span class="material-symbols-outlined text-[18px]">send</span> Simpan Tanggapan
            </button>
        </form>
    </div>
</div>
