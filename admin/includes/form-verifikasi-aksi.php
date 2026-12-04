<?php
/** Tombol aksi verifikasi. Variabel: $detail */
?>
<div class="mt-2 flex flex-wrap gap-2">
    <?php if ($detail['status'] === 'pending'): ?>
        <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <input type="hidden" name="aksi_post" value="setujui">
            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> Setujui
            </button>
        </form>
        <form method="post" class="inline" onsubmit="return confirm('Tolak pendaftaran ini?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <input type="hidden" name="aksi_post" value="tolak">
            <button type="submit" class="btn btn-danger btn-md">
                <span class="material-symbols-outlined text-[18px]">cancel</span> Tolak
            </button>
        </form>
    <?php elseif ($detail['status'] === 'approved'): ?>
        <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <input type="hidden" name="aksi_post" value="checkin">
            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span> Check-in
            </button>
        </form>
    <?php elseif ($detail['status'] === 'checked_in'): ?>
        <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <input type="hidden" name="aksi_post" value="selesai">
            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">task_alt</span> Tandai Selesai
            </button>
        </form>
    <?php endif; ?>
</div>
