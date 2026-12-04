<?php
/**
 * Galeri dokumentasi & produk SAE.
 */
require_once __DIR__ . '/config/config.php';

$active  = 'galeri';
$albums  = fetch_all('SELECT * FROM gallery_albums ORDER BY urutan ASC');
$media   = fetch_all("SELECT g.*, a.nama AS album_nama, a.slug AS album_slug
                      FROM gallery g LEFT JOIN gallery_albums a ON a.id = g.album_id
                      WHERE g.tipe IN ('foto','instagram') AND g.is_active = 1
                      ORDER BY g.is_featured DESC, g.urutan ASC");
$videos  = fetch_all("SELECT * FROM gallery WHERE tipe = 'video' AND is_active = 1 ORDER BY urutan ASC LIMIT 2");
$produk  = fetch_all('SELECT * FROM products WHERE is_active = 1 ORDER BY urutan ASC');

$jumlahIg = count(array_filter($media, static fn($m) => ($m['tipe'] ?? '') === 'instagram'));

$page_title = 'Galeri Dokumentasi & Karya WBP';
$page_desc  = 'Dokumentasi kegiatan, fasilitas, serta produk karya warga binaan Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <span class="inline-flex items-center gap-2 rounded-full border border-secondary-container/40 bg-white/5 px-3 py-1 text-label-md font-label-md uppercase tracking-wider text-secondary-container">
            <span class="material-symbols-outlined text-[16px]">photo_library</span>
            Transparansi Visual &amp; Karya WBP
        </span>
        <h1 class="mt-space-sm text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Galeri Dokumentasi Lapas Subang
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Dokumentasi resmi kegiatan pembinaan, fasilitas pelayanan publik, serta etalase produk
            Sarana Asimilasi dan Edukasi (SAE) karya warga binaan.
        </p>
    </div>
</section>

<!-- Statistik -->
<section class="border-b border-slate-200 bg-surface">
    <div class="container-site grid grid-cols-2 gap-space-md py-space-lg md:grid-cols-4">
        <?php
        $stats = [
            [count(array_filter($media, static fn($m) => ($m['tipe'] ?? '') === 'foto')), 'Foto Terarsip', 'photo_camera'],
            [(string) count($albums), 'Album Kegiatan', 'collections'],
            [(string) count($videos), 'Video Kedinasan', 'smart_display'],
            [(string) $jumlahIg, 'Dari Instagram', 'photo_camera_front'],
        ];
        foreach ($stats as [$val, $label, $icon]): ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-md text-center shadow-card">
                <span class="material-symbols-outlined text-[24px] text-primary-container"><?= e($icon) ?></span>
                <p class="text-headline-md font-headline-md text-primary-container"><?= e((string) $val) ?></p>
                <p class="text-label-md uppercase tracking-wide text-slate-500"><?= e($label) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Filter -->
<section class="bg-surface pt-space-lg">
    <div class="container-site flex flex-wrap gap-2" data-filter-group="#gridGaleri">
        <button type="button" data-filter="semua"
                class="badge bg-primary-container text-on-primary">Semua Foto</button>
        <?php foreach ($albums as $a): ?>
            <button type="button" data-filter="<?= e($a['slug']) ?>"
                    class="badge bg-surface-container text-on-surface-variant hover:bg-surface-container-high">
                <?= e($a['nama']) ?>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<!-- Grid media (foto & instagram) -->
<section class="bg-surface py-space-lg">
    <div class="container-site">
        <div id="gridGaleri" class="grid grid-cols-2 gap-space-sm md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($media as $g): ?>
                <?php include __DIR__ . '/includes/gallery-item.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if (!$media): ?>
            <p class="rounded-xl border border-slate-200 bg-white p-space-lg text-body-md text-slate-500">
                Belum ada media yang diunggah.
            </p>
        <?php endif; ?>
    </div>
</section>
<!-- Produk SAE -->
<section class="bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Kemandirian Warga Binaan</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                Koleksi Produk Unggulan Karya WBP
            </h2>
            <p class="mt-1 text-body-md text-on-surface-variant">
                Produk Sarana Asimilasi dan Edukasi (SAE) hasil pembinaan kemandirian, siap dipasarkan dan dipesan langsung.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($produk as $p): ?>
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition-shadow hover:shadow-hover">
                    <div class="aspect-[4/3] overflow-hidden bg-surface-container-high">
                        <img src="<?= e($p['gambar'] ? upload_url($p['gambar']) : asset('img/galeri-kerajinan.jpg')) ?>"
                             alt="<?= e($p['nama']) ?>" loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-300 hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-space-md">
                        <div>
                            <span class="badge badge-gold"><?= e($p['kategori']) ?></span>
                            <h3 class="mt-2 text-title-lg font-title-lg font-bold text-on-surface"><?= e($p['nama']) ?></h3>
                            <p class="mt-1 text-body-md text-on-surface-variant"><?= e($p['deskripsi']) ?></p>
                        </div>
                        <div class="mt-space-sm flex items-center justify-between border-t border-slate-100 pt-space-sm">
                            <div>
                                <p class="text-title-md font-title-md font-bold text-primary-container">
                                    <?= $p['harga'] ? e(rupiah($p['harga'])) : 'Hubungi Kami' ?>
                                </p>
                                <p class="text-[11px] text-slate-500">per <?= e($p['satuan']) ?></p>
                            </div>
                            <a href="https://wa.me/<?= e($p['kontak_wa'] ?: '628112345789') ?>?text=<?= rawurlencode('Halo Admin Lapas Subang, saya ingin memesan ' . $p['nama']) ?>"
                               target="_blank" rel="noopener" class="btn btn-primary btn-md">
                                <span class="material-symbols-outlined text-[18px]">chat</span>
                                Pesan
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Video -->
<?php if ($videos): ?>
    <section class="bg-surface py-space-xl">
        <div class="container-site">
            <div class="mb-space-lg">
                <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Media Edukasi</span>
                <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    Video Profil &amp; Tutorial Resmi
                </h2>
            </div>

            <div class="grid gap-space-md md:grid-cols-2">
                <?php foreach ($videos as $v): ?>
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="aspect-video bg-primary-container">
                            <?php if ($v['video_url']): ?>
                                <iframe class="h-full w-full" src="<?= e($v['video_url']) ?>" title="<?= e($v['judul']) ?>"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen loading="lazy"></iframe>
                            <?php else: ?>
                                <div class="flex h-full items-center justify-center text-on-primary">
                                    <span class="material-symbols-outlined text-[48px]">smart_display</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-space-md">
                            <h3 class="text-title-lg font-title-lg font-bold text-on-surface"><?= e($v['judul']) ?></h3>
                            <p class="text-body-md text-on-surface-variant"><?= e($v['deskripsi']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="bg-surface-container-low py-space-lg">
    <div class="container-site">
        <div class="flex flex-col items-start gap-2 rounded-xl border-l-4 border-gold bg-white p-space-md md:flex-row md:items-center md:justify-between">
            <p class="text-body-md text-slate-600">
                Seluruh dokumentasi merupakan milik Lapas Kelas IIA Subang. Penggunaan untuk kepentingan komersial
                wajib memperoleh izin tertulis dari bagian Humas.
            </p>
            <a href="mailto:<?= e(setting('contact_email', 'lapas.subang@kemenimipas.go.id')) ?>?subject=Permohonan%20Materi%20Dokumentasi%20Humas"
               class="btn btn-secondary btn-md shrink-0">
                <span class="material-symbols-outlined text-[18px]">mail</span>
                Minta Izin Materi
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</section>
