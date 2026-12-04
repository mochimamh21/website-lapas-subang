<?php
/**
 * Warta & Berita — daftar berita dengan filter kategori dan pencarian.
 */
require_once __DIR__ . '/config/config.php';

$active  = 'berita';
$page    = max(1, input_int('halaman', 1));
$kategori = input('kategori') ?: null;
$cari    = input('q', '');
$sort    = input('urut', 'terbaru');

$result   = get_news_paginated($page, 9, $kategori, $cari);
$items    = $result['items'];
$pager    = $result['pager'];
$kategoris = get_news_categories();

$featured = fetch_one(
    "SELECT n.*, c.nama AS kategori_nama
     FROM news n LEFT JOIN news_categories c ON c.id = n.category_id
     WHERE n.status = 'published' AND n.is_featured = 1
     ORDER BY n.published_at DESC LIMIT 1"
);

$arsip = fetch_all(
    "SELECT substr(published_at, 1, 7) AS periode, COUNT(*) AS jumlah
     FROM news WHERE status = 'published' AND published_at IS NOT NULL
     GROUP BY periode ORDER BY periode DESC LIMIT 6"
);

$page_title = 'Warta & Siaran Pers';
$page_desc  = 'Berita, siaran pers, dan informasi kegiatan Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <span class="inline-flex items-center gap-2 rounded-full border border-secondary-container/40 bg-white/5 px-3 py-1 text-label-md font-label-md uppercase tracking-wider text-secondary-container">
            <span class="material-symbols-outlined text-[16px]">verified</span>
            Kanal Warta &amp; Keterbukaan Informasi Publik (KIP)
        </span>
        <h1 class="mt-space-sm text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Warta Pemasyarakatan &amp; Siaran Pers Resmi
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Informasi terkini seputar kegiatan pembinaan, pengamanan berkala, transparansi layanan publik,
            dan siaran pers resmi Lapas Kelas IIA Subang.
        </p>
    </div>
</section>

<section class="bg-surface py-space-xl">
    <div class="container-site grid gap-space-lg lg:grid-cols-12">
        <!-- Konten utama -->
        <div class="lg:col-span-8">
            <form method="get" class="mb-space-md flex flex-col gap-2 sm:flex-row">
                <label class="relative flex-1">
                    <span class="sr-only">Cari berita</span>
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">search</span>
                    <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari judul atau ringkasan berita…"
                           class="field-input pl-10">
                </label>
                <?php if ($kategori): ?>
                    <input type="hidden" name="kategori" value="<?= e($kategori) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-md shrink-0">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    Cari
                </button>
            </form>

            <div class="mb-space-md flex flex-wrap gap-2">
                <a href="<?= e(base_url('berita.php')) ?>"
                   class="badge <?= $kategori === null ? 'bg-primary-container text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' ?>">
                    Semua Berita
                </a>
                <?php foreach ($kategoris as $k): ?>
                    <a href="<?= e(base_url('berita.php?kategori=' . urlencode($k['slug']))) ?>"
                       class="badge <?= $kategori === $k['slug'] ? 'bg-primary-container text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' ?>">
                        <?= e($k['nama']) ?>
                        <span class="opacity-70">(<?= (int) $k['jumlah'] ?>)</span>
                    </a>
                <?php endforeach; ?>

            <?php if ($featured && !$cari && !$kategori && $pager['current_page'] === 1): ?>
                <article class="mb-space-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                    <a href="<?= e(base_url('berita-detail.php?slug=' . urlencode($featured['slug']))) ?>" class="relative block aspect-[16/9] overflow-hidden bg-surface-container">
                        <img src="<?= e($featured['gambar'] ? upload_url($featured['gambar']) : asset('img/berita-razia.jpg')) ?>"
                             alt="<?= e($featured['judul']) ?>" class="h-full w-full object-cover transition-transform duration-300 hover:scale-105">
                        <span class="absolute left-3 top-3 rounded bg-secondary-container px-2.5 py-1 text-label-md font-bold uppercase tracking-wide text-on-secondary-container">
                            Sorotan Utama
                        </span>
                    </a>
                    <div class="p-space-lg">
                        <div class="mb-2 flex flex-wrap items-center gap-2 text-label-md text-slate-500">
                            <span class="rounded bg-primary-container px-2 py-0.5 font-bold uppercase tracking-wide text-on-primary"><?= e($featured['kategori_nama'] ?? 'Warta') ?></span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                <?= e(tanggal_id($featured['published_at'])) ?>
                            </span>
                            <span>•</span>
                            <span><?= e($featured['penulis']) ?></span>
                        </div>
                        <h2 class="text-headline-sm font-headline-sm text-on-surface">
                            <a href="<?= e(base_url('berita-detail.php?slug=' . urlencode($featured['slug']))) ?>" class="hover:text-primary-container">
                                <?= e($featured['judul']) ?>
                            </a>
                        </h2>
                        <p class="mt-1 text-body-md text-on-surface-variant line-clamp-3"><?= e(excerpt($featured['ringkasan'] ?: $featured['konten'], 200)) ?></p>
                    </div>
                </article>
            <?php endif; ?>

            <div class="mb-space-sm flex items-center justify-between">
                <h2 class="text-title-lg font-title-lg font-bold text-on-surface">
                    <?= $kategori ? e('Kategori: ' . ($kategoris[array_search($kategori, array_column($kategoris, 'slug'), true)]['nama'] ?? $kategori)) : 'Arsip Warta Terbaru' ?>
                </h2>
                <span class="text-label-md text-slate-500"><?= (int) $pager['total'] ?> berita</span>
            </div>

            <?php if ($items): ?>
                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <?php foreach ($items as $item): ?>
                        <?php include __DIR__ . '/includes/news-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($pager['total_pages'] > 1): ?>
                    <nav class="mt-space-lg flex items-center justify-center gap-1" aria-label="Navigasi halaman">
                        <?php
                        $queryBase = array_filter(['kategori' => $kategori, 'q' => $cari]);
                        $buildUrl = static function (int $p) use ($queryBase): string {
                            return base_url('berita.php?' . http_build_query(array_merge($queryBase, ['halaman' => $p])));
                        };
                        ?>
                        <?php if ($pager['current_page'] > 1): ?>
                            <a href="<?= e($buildUrl($pager['current_page'] - 1)) ?>" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                            </a>
                        <?php endif; ?>
                        <?php for ($p = 1; $p <= $pager['total_pages']; $p++): ?>
                            <a href="<?= e($buildUrl($p)) ?>"
                               class="flex h-9 min-w-9 items-center justify-center rounded-lg px-2 text-label-lg font-label-lg <?= $p === $pager['current_page'] ? 'bg-primary-container font-bold text-on-primary' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' ?>">
                                <?= $p ?>
                            </a>
                        <?php endfor; ?>
                        <?php if ($pager['current_page'] < $pager['total_pages']): ?>
                            <a href="<?= e($buildUrl($pager['current_page'] + 1)) ?>" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="rounded-xl border border-slate-200 bg-white p-space-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-slate-300">search_off</span>
                    <p class="mt-2 text-title-md font-title-md text-on-surface">Berita tidak ditemukan</p>
                    <p class="text-body-md text-slate-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            <?php endif; ?>
        </div>


        <!-- Sidebar -->
        <aside class="flex flex-col gap-space-md lg:col-span-4">
            <div class="rounded-xl border-l-4 border-warning bg-warning-container p-space-md">
                <span class="flex items-center gap-1.5 text-label-md font-bold uppercase tracking-wide text-on-warning-container">
                    <span class="material-symbols-outlined text-[18px]">campaign</span>
                    Pengumuman Pelayanan
                </span>
                <p class="mt-2 text-body-md text-on-warning-container">
                    Sehubungan dengan Hari Libur Nasional &amp; Cuti Bersama, layanan kunjungan tatap muka
                    ditiadakan pada tanggal 28–29 Oktober. Penitipan makanan tetap dibuka melalui loket P2U.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                <h3 class="text-title-md font-title-md font-bold text-on-surface">Arsip Berita Bulanan</h3>
                <ul class="mt-2 divide-y divide-slate-100">
                    <?php foreach ($arsip as $a): ?>
                        <li>
                            <a href="<?= e(base_url('berita.php?q=' . urlencode(''))) ?>"
                               class="flex items-center justify-between py-2 text-body-md text-slate-600 hover:text-primary-container">
                                <span><?= e(tanggal_id($a['periode'] . '-01')) ?></span>
                                <span class="badge badge-neutral"><?= (int) $a['jumlah'] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                <h3 class="text-title-md font-title-md font-bold text-on-surface">Unduh Dokumen Publik</h3>
                <p class="text-body-sm text-slate-500">Transparansi informasi publik (KIP/SPBE).</p>
                <div class="mt-2 flex flex-col gap-2">
                    <?php foreach (get_letter_templates('dokumen') as $doc): ?>
                        <a href="<?= $doc['file'] ? e(base_url('unduh-surat.php?id=' . (int) $doc['id'])) : '#' ?>"
                           class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-body-sm text-slate-700 hover:bg-slate-50">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">picture_as_pdf</span>
                            <span class="flex-1 truncate"><?= e($doc['nama']) ?></span>
                            <span class="text-[11px] text-slate-400"><?= e($doc['ukuran']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rounded-xl bg-primary-container p-space-md text-on-primary">
                <h3 class="text-title-md font-title-md font-bold text-secondary-container">Butuh Klarifikasi Informasi?</h3>
                <p class="mt-1 text-body-sm text-surface-variant">
                    Menemukan berita tidak resmi mengatasnamakan Lapas Subang? Konfirmasi ke Helpdesk Humas.
                </p>
                <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-gold btn-md mt-space-sm w-full">
                    <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    Hubungi Humas
                </a>
            </div>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

            </div>
