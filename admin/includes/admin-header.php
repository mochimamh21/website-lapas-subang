<?php
/**
 * Layout header CMS.
 * Variabel opsional: $page_title, $active_menu
 */
if (!defined('APP_NAME')) {
    require_once dirname(__DIR__) . '/config/config.php';
}

auth_required();
require_once __DIR__ . '/admin-functions.php';

$page_title  = $page_title ?? 'Dashboard';
$active_menu = $active_menu ?? 'dashboard';
$user        = auth_user();
$flashes     = get_flashes();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> — CMS <?= e(setting('site_name', 'Lapas Subang')) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="<?= e(favicon_url()) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>

<body class="bg-surface-container-low">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/admin-sidebar.php'; ?>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 md:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="adminMenuToggle"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-primary-container hover:bg-slate-100 lg:hidden"
                            aria-label="Buka menu">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-title-lg font-title-lg font-bold text-primary-container"><?= e($page_title) ?></h1>
                        <p class="truncate text-body-sm text-slate-500">CMS Lapas Kelas IIA Subang</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden rounded-full bg-success-container px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-on-success-container sm:inline-flex">
                        <?= e(role_label($user['role'])) ?>
                    </span>
                    <div class="flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-container text-on-primary">
                            <span class="text-label-lg font-bold"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
                        </div>
                        <div class="hidden leading-tight sm:block">
                            <p class="text-label-lg font-label-lg text-primary-container"><?= e($user['nama']) ?></p>
                            <p class="text-[11px] text-slate-500">@<?= e($user['username']) ?></p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-2 px-4 pt-4 md:px-6">
                <?php include __DIR__ . '/admin-flash.php'; ?>
            </div>

            <main class="flex-1 p-4 md:p-6">
