<?php
/**
 * Partial kartu galeri. Mendukung 3 tipe: foto, video, instagram.
 * Variabel: $g (baris gallery), $compact (bool, opsional)
 */
$compact = $compact ?? false;
$tipe    = $g['tipe'] ?? 'foto';
$judul   = $g['judul'] ?? 'Dokumentasi';
$album   = $g['album_nama'] ?? 'Galeri';
$slug    = $g['album_slug'] ?? 'lainnya';

// --- Tentukan sumber gambar ---
$imgUrl = asset('img/galeri-kegiatan.jpg');
if ($tipe === 'foto') {
    $imgUrl = $g['thumb'] ? upload_url($g['thumb']) : ($g['file'] ? upload_url($g['file']) : $imgUrl);
} elseif ($tipe === 'instagram') {
    $imgUrl = ig_thumbnail((string) $g['video_url']) ?: $imgUrl;
}
?>
<figure data-category="<?= e($slug) ?>"
        class="group overflow-hidden rounded-xl border border-slate-200 bg-surface-container-lowest shadow-card">

    <?php if ($tipe === 'instagram'): ?>
        <!-- Kartu Instagram -->
        <a href="<?= e(ig_canonical((string) $g['video_url'])) ?>" target="_blank" rel="noopener"
           class="relative block aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#833ab4] via-[#fd1d1d] to-[#fcb045]">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($judul) ?>" loading="lazy"
                 class="h-full w-full object-cover opacity-95 transition-transform duration-300 group-hover:scale-110"
                 onerror="this.style.display='none'">
            <span class="absolute left-2 top-2 inline-flex items-center gap-1 rounded bg-black/60 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-sm">
                <span class="material-symbols-outlined text-[13px]">photo_camera</span>
                Instagram
            </span>
            <span class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity group-hover:opacity-100">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-[#0f254a]">
                    <span class="material-symbols-outlined text-[22px]">open_in_new</span>
                </span>
            </span>
        </a>

    <?php elseif ($tipe === 'video'): ?>
        <!-- Kartu Video -->
        <div class="relative aspect-video overflow-hidden bg-primary-container">
            <?php if ($g['video_url']): ?>
                <iframe class="h-full w-full" src="<?= e($g['video_url']) ?>" title="<?= e($judul) ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen loading="lazy"></iframe>
            <?php else: ?>
                <div class="flex h-full items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined text-[40px]">smart_display</span>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- Kartu Foto -->
        <div class="aspect-[4/3] overflow-hidden bg-surface-container-high">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($judul) ?>" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110">
        </div>
    <?php endif; ?>

    <figcaption class="p-3">
        <p class="text-label-md font-bold uppercase tracking-wide text-secondary"><?= e($album) ?></p>
        <p class="mt-0.5 text-body-md font-semibold leading-snug text-on-surface line-clamp-2"><?= e($judul) ?></p>
        <?php if (!$compact): ?>
            <p class="mt-1 text-[11px] text-slate-500"><?= e(tanggal_id($g['tanggal_kegiatan'])) ?></p>
        <?php endif; ?>
    </figcaption>
</figure>
