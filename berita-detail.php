<?php
/**
 * Detail berita.
 */
require_once __DIR__ . '/config/config.php';

$active = 'berita';
$slug   = input('slug', '');

$berita = $slug ? get_news_by_slug($slug) : null;

if (!$berita) {
    http_response_code(404);
    $page_title = 'Berita Tidak Ditemukan';
    require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-surface py-space-xl">
        <div class="container-site max-w-2xl text-center">
            <span class="material-symbols-outlined text-[56px] text-slate-300">article</span>
            <h1 class="mt-3 text-headline-md font-headline-md text-on-surface">Berita tidak ditemukan</h1>
            <p class="mt-1 text-body-md text-slate-500">Tautan mungkin sudah kedaluwarsa atau berita telah dihapus.</p>
            <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-primary btn-md mt-space-md">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Kembali ke Daftar Berita
            </a>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

db_query('UPDATE news SET views = views + 1 WHERE id = ?', [$berita['id']]);

$terkait = $berita['category_id'] ? get_related_news((int) $berita['category_id'], (int) $berita['id']) : [];
$tags    = array_filter(array_map('trim', explode(',', (string) $berita['tags'])));

$page_title = $berita['meta_title'] ?: $berita['judul'];
$page_desc  = $berita['meta_description'] ?: excerpt($berita['ringkasan'] ?: $berita['konten'], 160);

// --- SEO khusus artikel ---
$page_type      = 'article';
$page_image     = $berita['gambar'] ? upload_url($berita['gambar']) : logo_url();
$page_published = $berita['published_at'] ?? $berita['created_at'];
$page_modified  = $berita['updated_at'] ?? null;
$page_keywords  = $berita['tags']
    ? str_replace(',', ', ', $berita['tags']) . ', lapas subang, pemasyarakatan'
    : setting('site_keywords', 'lapas subang, pemasyarakatan');
$page_canonical = base_url('berita-detail.php?slug=' . urlencode($berita['slug']));
$seo_title      = $berita['meta_title'] ?: $berita['judul'];

$page_jsonld = [
    '@context'         => 'https://schema.org',
    '@type'            => 'NewsArticle',
    'headline'         => excerpt($berita['judul'], 110),
    'description'      => $page_desc,
    'image'            => [$page_image],
    'datePublished'    => date('c', strtotime($berita['published_at'] ?? $berita['created_at'])),
    'dateModified'     => date('c', strtotime($berita['updated_at'] ?? $berita['published_at'] ?? $berita['created_at'])),
    'author'           => [
        '@type' => 'Person',
        'name'  => $berita['penulis'],
    ],
    'publisher'        => [
        '@type' => 'GovernmentOrganization',
        'name'  => setting('site_name', 'Lapas Kelas IIA Subang'),
        'logo'  => [
            '@type' => 'ImageObject',
            'url'   => logo_url(),
        ],
    ],
    'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id'   => $page_canonical,
    ],
    'articleSection'   => $berita['kategori_nama'] ?? 'Warta',
    'inLanguage'       => 'id-ID',
];

require_once __DIR__ . '/includes/header.php';
?>
<article class="bg-surface py-space-lg">
    <div class="container-site max-w-4xl">
        <nav aria-label="Breadcrumb" class="mb-space-sm flex flex-wrap items-center gap-1.5 text-label-md text-slate-500">
            <a href="<?= e(base_url('index.php')) ?>" class="hover:text-primary-container">Beranda</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a href="<?= e(base_url('berita.php')) ?>" class="hover:text-primary-container">Berita</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="truncate text-slate-700"><?= e(excerpt($berita['judul'], 60)) ?></span>
        </nav>

        <div class="mb-3 flex flex-wrap items-center gap-2 text-label-md">
            <span class="badge bg-primary-container text-on-primary"><?= e($berita['kategori_nama'] ?? 'Warta') ?></span>
            <span class="flex items-center gap-1 text-slate-500">
                <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                <?= e(tanggal_id($berita['published_at'] ?? $berita['created_at'], true)) ?>
            </span>
            <span class="flex items-center gap-1 text-slate-500">
                <span class="material-symbols-outlined text-[15px]">person</span>
                <?= e($berita['penulis']) ?>
            </span>
            <span class="flex items-center gap-1 text-slate-500">
                <span class="material-symbols-outlined text-[15px]">visibility</span>
                <?= number_format((int) $berita['views'] + 1, 0, ',', '.') ?> pembaca
            </span>
        </div>

        <h1 class="text-headline-lg-mobile font-headline-lg-mobile leading-tight text-on-surface md:text-headline-lg md:font-headline-lg">
            <?= e($berita['judul']) ?>
        </h1>

        <?php if ($berita['ringkasan']): ?>
            <p class="mt-space-sm border-l-4 border-secondary-container pl-4 text-body-lg font-medium text-slate-600">
                <?= e($berita['ringkasan']) ?>
            </p>
        <?php endif; ?>

        <figure class="mt-space-md overflow-hidden rounded-xl border border-slate-200 bg-surface-container">
            <img src="<?= e($berita['gambar'] ? upload_url($berita['gambar']) : asset('img/berita-razia.jpg')) ?>"
                 alt="<?= e($berita['judul']) ?>" class="h-auto w-full object-cover">
            <figcaption class="bg-white px-4 py-2 text-body-sm text-slate-500">
                Dokumentasi: <?= e($berita['penulis']) ?>
            </figcaption>
        </figure>

        <div class="prose-article mt-space-lg">
            <?= $berita['konten'] ?: '<p>' . e($berita['ringkasan']) . '</p>' ?>

        <?php if ($tags): ?>
            <div class="mt-space-lg flex flex-wrap items-center gap-2 border-t border-slate-200 pt-space-md">
                <span class="text-label-md font-bold uppercase tracking-wide text-slate-500">Tagar:</span>
                <?php foreach ($tags as $tag): ?>
                    <span class="badge badge-neutral">#<?= e($tag) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-space-md flex flex-wrap items-center justify-between gap-2 rounded-xl bg-surface-container p-space-md no-print">
            <p class="text-body-md text-slate-600">Bagikan berita ini:</p>
            <div class="flex flex-wrap gap-2">
                <?php $shareUrl = rawurlencode(base_url('berita-detail.php?slug=' . $berita['slug'])); ?>
                <a href="https://wa.me/?text=<?= $shareUrl ?>" target="_blank" rel="noopener" class="btn btn-secondary btn-md">
                    <span class="material-symbols-outlined text-[18px]">chat</span> WhatsApp
                </a>
                <button type="button" onclick="window.print()" class="btn btn-ghost btn-md">
                    <span class="material-symbols-outlined text-[18px]">print</span> Cetak
                </button>
            </div>
        </div>
    </div>
</article>

<?php if ($terkait): ?>
    <section class="bg-surface-container-low py-space-xl">
        <div class="container-site">
            <h2 class="mb-space-md text-headline-sm font-headline-sm text-on-surface">Berita Terkait</h2>
            <div class="grid grid-cols-1 gap-space-md md:grid-cols-3">
                <?php foreach ($terkait as $item): ?>
                    <?php include __DIR__ . '/includes/news-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

        </div>
