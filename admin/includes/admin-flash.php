<?php
/** Flash message CMS. Variabel: $flashes */
if (empty($flashes)) {
    return;
}
?>
<?php foreach ($flashes as $f): ?>
    <?php
    $tone = match ($f['type']) {
        'success' => 'border-success bg-success-container text-on-success-container',
        'error'   => 'border-danger bg-danger-container text-on-danger-container',
        'warning' => 'border-warning bg-warning-container text-on-warning-container',
        default   => 'border-slate-300 bg-white text-slate-700',
    };
    $icon = match ($f['type']) {
        'success' => 'check_circle',
        'error'   => 'error',
        'warning' => 'warning',
        default   => 'info',
    };
    ?>
    <div class="flash-item flex items-start gap-3 rounded-lg border-l-4 px-4 py-3 text-body-md <?= $tone ?>">
        <span class="material-symbols-outlined text-[20px]"><?= $icon ?></span>
        <p class="flex-1"><?= e($f['message']) ?></p>
        <button type="button" class="flash-close opacity-60 hover:opacity-100" aria-label="Tutup">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
<?php endforeach; ?>
