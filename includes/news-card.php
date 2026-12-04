<?php
/**
 * Partial kartu berita. Variabel: $item (array berita), $variant ('default'|'compact')
 */
$variant = $variant ?? 'default';
$link    = base_url('berita-detail.php?slug=' . urlencode($item['slug']));
$gambar  = $item['gambar'] ? upload_url($item['gambar']) : asset('img/berita-razia.jpg');
$kategori = $item['kategori_nama'] ?? 'Warta';
?>
<article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-surface-container-lowest shadow-card transition-shadow hover:shadow-hover">
    <a href="<?= e($link) ?>" class="relative block h-48 w-full overflow-hidden bg-surface-container-high">
        <img src="<?= e($gambar) ?>" alt="<?= e($item['judul']) ?>" loading="lazy"
             class="h-full w-full object-cover transition-transform duration-300 hover:scale-105">
        <span class="absolute left-3 top-3 rounded bg-primary-container px-2.5 py-1 text-label-md font-label-md font-bold uppercase tracking-wider text-on-primary">
            <?= e($kategori) ?>
        </span>
    </a>
    <div class="flex flex-1 flex-col justify-between p-space-lg">
        <div>
            <div class="mb-space-xs flex flex-wrap items-center gap-space-sm text-label-md font-label-md text-on-surface-variant">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                    <?= e(tanggal_id($item['published_at'] ?? $item['created_at'])) ?>
                </span>
                <span aria-hidden="true">•</span>
                <span><?= e($item['penulis']) ?></span>
            </div>
            <h3 class="mb-space-xs text-title-lg font-title-lg font-bold text-on-surface">
                <a href="<?= e($link) ?>" class="line-clamp-2 transition-colors hover:text-primary-container"><?= e($item['judul']) ?></a>
            </h3>
            <?php if ($variant === 'default'): ?>
                <p class="mb-space-md text-body-md text-on-surface-variant line-clamp-3"><?= e(excerpt($item['ringkasan'] ?: $item['konten'], 150)) ?></p>
            <?php endif; ?>
        </div>
        <a href="<?= e($link) ?>" class="inline-flex items-center gap-1 text-label-md font-label-md font-bold text-primary-container hover:underline">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        </a>
    </div>
</article>
