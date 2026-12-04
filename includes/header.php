<?php
/**
 * Layout header publik.
 */
if (!defined('APP_NAME')) {
    require_once dirname(__DIR__) . '/config/config.php';
}

$page_title = $page_title ?? setting('site_tagline', 'Portal Resmi Lembaga Pemasyarakatan');
$page_desc  = $page_desc ?? setting('site_description', 'Portal resmi Lapas Kelas IIA Subang.');
$active     = $active ?? 'beranda';

$site_name   = setting('site_name', 'Lapas Kelas IIA Subang');
$site_org    = setting('site_org', 'Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia');
$site_phone  = setting('contact_phone', '(0260) 411033');
$site_wa     = setting('contact_whatsapp', '0811-2345-789');
$visit_hours = setting('visit_hours', 'Senin-Kamis 08:00 - 11:30 WIB');
$logo_url    = logo_url();
$favicon_url = favicon_url();

session_start_safe();
$flashes = get_flashes();

// ---------------------------------------------------------------------
// SEO (dapat di-override per halaman)
// ---------------------------------------------------------------------
$page_type      = $page_type ?? 'website';
$page_image     = $page_image ?? logo_url();
$page_robots    = $page_robots ?? 'index, follow';
$page_canonical = $page_canonical ?? base_url(ltrim($_SERVER['REQUEST_URI'] ?? '', '/'));
$page_published = $page_published ?? null;
$page_modified  = $page_modified ?? null;
$page_keywords  = $page_keywords ?? setting('site_keywords', 'lapas subang, lapas kelas iia subang, kemenimipas, pemasyarakatan, kunjungan wbp, integrasi pb cb');
$seo_title      = $page_seo_title ?? $page_title . ' — ' . $site_name;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO -->
    <title><?= e($seo_title) ?></title>
    <meta name="description" content="<?= e(excerpt($page_desc, 158)) ?>">
    <meta name="keywords" content="<?= e($page_keywords) ?>">
    <meta name="robots" content="<?= e($page_robots) ?>">
    <meta name="author" content="<?= e($site_org) ?>">
    <meta name="theme-color" content="#0f254a">
    <link rel="canonical" href="<?= e($page_canonical) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="<?= e($page_type) ?>">
    <meta property="og:site_name" content="<?= e($site_name) ?>">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e(excerpt($page_desc, 200)) ?>">
    <meta property="og:url" content="<?= e($page_canonical) ?>">
    <meta property="og:image" content="<?= e($page_image) ?>">
    <meta property="og:image:alt" content="<?= e($page_title) ?>">
    <?php if ($page_published): ?>
        <meta property="article:published_time" content="<?= e(date('c', strtotime($page_published))) ?>">
    <?php endif; ?>
    <?php if ($page_modified): ?>
        <meta property="article:modified_time" content="<?= e(date('c', strtotime($page_modified))) ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e(excerpt($page_desc, 200)) ?>">
    <meta name="twitter:image" content="<?= e($page_image) ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?= e($favicon_url) ?>" type="image/png" sizes="any">
    <link rel="shortcut icon" href="<?= e($favicon_url) ?>">
    <link rel="apple-touch-icon" href="<?= e($favicon_url) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">

    <?php if (!empty($page_jsonld)): ?>
        <script type="application/ld+json"><?= json_encode($page_jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php else: ?>
        <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'GovernmentOrganization',
            'name'     => $site_name,
            'url'      => base_url(),
            'logo'     => logo_url(),
            'address'  => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => setting('contact_address', 'Jl. Veteran No. 1'),
                'addressLocality' => 'Subang',
                'addressRegion'   => 'Jawa Barat',
                'addressCountry'  => 'ID',
            ],
            'telephone' => $site_phone,
            'email'     => setting('contact_email', 'lapas.subang@kemenimipas.go.id'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
        </script>
    <?php endif; ?>
</head>

<body class="flex min-h-screen flex-col bg-background">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-primary-container focus:px-4 focus:py-2 focus:text-on-primary">Lewati ke konten utama</a>

    <?php include __DIR__ . '/nav.php'; ?>
    <?php include __DIR__ . '/flash.php'; ?>

    <main id="konten-utama" class="flex-1 pt-[74px] md:pt-[102px]">
