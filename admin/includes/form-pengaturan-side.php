<?php
/** Sidebar pengaturan. Variabel: $data */
?>
<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Logo Situs</h2>
    <img src="<?= e(setting('site_logo') ? upload_url(setting('site_logo')) : asset('img/logo-kemenimipas.png')) ?>"
         alt="Logo" class="mb-2 h-20 w-auto rounded-lg border border-slate-200 bg-white object-contain p-2">
    <input type="file" name="site_logo" accept="image/*"
           class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
    <p class="field-hint">PNG transparan, maks. 2 MB.</p>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Kunjungan</h2>
    <div class="flex flex-col gap-3">
        <div>
            <label for="visit_hours" class="field-label">Jam Layanan</label>
            <input type="text" id="visit_hours" name="visit_hours" class="field-input" maxlength="80"
                   value="<?= e($data['kunjungan']['visit_hours'] ?? '') ?>">
        </div>
        <div>
            <label for="visit_max_pengunjung" class="field-label">Maks. Pengunjung / Sesi</label>
            <input type="number" id="visit_max_pengunjung" name="visit_max_pengunjung" class="field-input" min="1" max="10"
                   value="<?= (int) ($data['kunjungan']['visit_max_pengunjung'] ?? 3) ?>">
        </div>
    </div>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Footer</h2>
    <div class="flex flex-col gap-3">
        <div>
            <label for="footer_about" class="field-label">Tentang Singkat</label>
            <textarea id="footer_about" name="footer_about" rows="3" class="field-textarea" maxlength="255"><?= e($data['footer']['footer_about'] ?? '') ?></textarea>
        </div>
        <div>
            <label for="footer_badge" class="field-label">Badge Footer</label>
            <input type="text" id="footer_badge" name="footer_badge" class="field-input" maxlength="120"
                   value="<?= e($data['footer']['footer_badge'] ?? '') ?>">
        </div>
    </div>
</div>

<button type="submit" class="btn btn-primary btn-lg w-full">
    <span class="material-symbols-outlined text-[20px]">save</span>
    Simpan Pengaturan
</button>
