<?php
/** Form tambah WBP + daftar. Variabel: $wbpList */
?>
<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Tambah Data WBP</h2>
    <form method="post" class="flex flex-col gap-3">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="wbp_baru">
        <div>
            <label for="no_register" class="field-label">No. Register <span class="text-danger">*</span></label>
            <input type="text" id="no_register" name="no_register" class="field-input tabular" required placeholder="BI.000/2025">
        </div>
        <div>
            <label for="nama" class="field-label">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="field-input" maxlength="120">
        </div>
        <div>
            <label for="nama_samaran" class="field-label">Nama Samaran (publik)</label>
            <input type="text" id="nama_samaran" name="nama_samaran" class="field-input" maxlength="60" placeholder="R*** S***">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label for="blok" class="field-label">Blok</label>
                <input type="text" id="blok" name="blok" class="field-input" maxlength="60">
            </div>
            <div>
                <label for="kamar" class="field-label">Kamar</label>
                <input type="text" id="kamar" name="kamar" class="field-input" maxlength="20">
            </div>
        </div>
        <div>
            <label for="perkara" class="field-label">Perkara</label>
            <input type="text" id="perkara" name="perkara" class="field-input" maxlength="180">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label for="lama_pidana" class="field-label">Lama Pidana</label>
                <input type="text" id="lama_pidana" name="lama_pidana" class="field-input" maxlength="60">
            </div>
            <div>
                <label for="ekspirasi" class="field-label">Ekspirasi</label>
                <input type="date" id="ekspirasi" name="ekspirasi" class="field-input">
            </div>
        </div>
        <div>
            <label for="predikat_sppn" class="field-label">Predikat SPPN</label>
            <select id="predikat_sppn" name="predikat_sppn" class="field-input">
                <?php foreach (['Sangat Baik', 'Baik', 'Cukup'] as $p): ?>
                    <option value="<?= e($p) ?>"><?= e($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-md">
            <span class="material-symbols-outlined text-[18px]">person_add</span> Tambah WBP
        </button>
    </form>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="mb-2 text-title-md font-title-md font-bold text-primary-container">Data WBP (<?= count($wbpList) ?>)</h2>
    <ul class="max-h-64 divide-y divide-slate-100 overflow-y-auto">
        <?php foreach ($wbpList as $w): ?>
            <li class="flex items-center justify-between gap-2 py-2">
                <div class="min-w-0">
                    <p class="truncate text-body-sm font-semibold text-on-surface"><?= e($w['nama']) ?></p>
                    <p class="text-[11px] text-slate-500 tabular"><?= e($w['no_register']) ?></p>
                </div>
                <form method="post" class="inline" data-delete="Hapus data WBP ini beserta usulannya?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $w['id'] ?>">
                    <input type="hidden" name="aksi" value="wbp_hapus">
                    <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-danger-container hover:text-danger">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
        <?php if (!$wbpList): ?>
            <li class="py-3 text-body-sm text-slate-500">Belum ada data WBP.</li>
        <?php endif; ?>
    </ul>
</div>
