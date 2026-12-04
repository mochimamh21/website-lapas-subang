<?php
/**
 * Sitemap XML dinamis.
 */
require_once __DIR__ . '/config/config.php';

header('Content-Type: application/xml; charset=utf-8');

$pages = [
    ['loc' => base_url('index.php'), 'priority' => '1.0', 'freq' => 'daily'],
    ['loc' => base_url('profil.php'), 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => base_url('kunjungan.php'), 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => base_url('jadwal.php'), 'priority' => '0.8', 'freq' => 'daily'],
    ['loc' => base_url('lacak.php'), 'priority' => '0.6', 'freq' => 'weekly'],
    ['loc' => base_url('program-integrasi.php'), 'priority' => '0.8', 'freq' => 'weekly'],
    ['loc' => base_url('berita.php'), 'priority' => '0.9', 'freq' => 'daily'],
    ['loc' => base_url('galeri.php'), 'priority' => '0.7', 'freq' => 'weekly'],
    ['loc' => base_url('pengaduan.php'), 'priority' => '0.7', 'freq' => 'monthly'],
];

$berita = fetch_all(
    "SELECT slug, updated_at FROM news WHERE status = 'published' ORDER BY published_at DESC LIMIT 500"
);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p): ?>
    <url>
        <loc><?= e($p['loc']) ?></loc>
        <changefreq><?= e($p['freq']) ?></changefreq>
        <priority><?= e($p['priority']) ?></priority>
    </url>
<?php endforeach; ?>
<?php foreach ($berita as $b): ?>
    <url>
        <loc><?= e(base_url('berita-detail.php?slug=' . urlencode($b['slug']))) ?></loc>
        <lastmod><?= e(date('Y-m-d', strtotime($b['updated_at']))) ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
<?php endforeach; ?>
</urlset>
