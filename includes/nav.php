<?php
/**
 * Navigasi utama publik.
 * Variabel: $active, $site_name, $site_org, $site_phone, $site_wa, $visit_hours, $logo_url
 *
 * Item dengan kunci 'external' => true akan membuka subdomain kunjungan
 * di tab baru (aplikasi terpisah di kunjungan.lpsubang.com).
 */
$menu = [
    'beranda'   => ['label' => 'Beranda', 'url' => base_url('index.php')],
    'profil'    => ['label' => 'Profil', 'url' => base_url('profil.php')],
    'kunjungan' => ['label' => 'Layanan & Kunjungan', 'url' => kunjungan_url(), 'external' => true],
    'berita'    => ['label' => 'Berita', 'url' => base_url('berita.php')],
    'galeri'    => ['label' => 'Galeri', 'url' => base_url('galeri.php')],
    'pengaduan' => ['label' => 'Pengaduan', 'url' => base_url('pengaduan.php')],
];
$extra = [
    'program-integrasi' => ['label' => 'Program Integrasi', 'url' => base_url('program-integrasi.php')],
    'lacak-pengaduan'   => ['label' => 'Lacak Pengaduan', 'url' => base_url('lacak-pengaduan.php')],
];
?>
<header class="fixed inset-x-0 top-0 z-50 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.06)]">
    <div class="hidden bg-primary-container text-surface md:block">
        <div class="container-site flex items-center justify-between py-1.5 text-label-md font-label-md">
            <div class="flex items-center gap-space-lg">
                <span class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[16px] text-secondary-container">call</span>
                    <span class="text-surface-variant">Hotline: <?= e($site_phone) ?></span>
                </span>
                <span class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[16px] text-secondary-container">chat</span>
                    <span class="text-surface-variant">WA Pengaduan: <?= e($site_wa) ?></span>
                </span>
                <span class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[16px] text-secondary-container">schedule</span>
                    <span class="text-surface-variant">Kunjungan: <?= e($visit_hours) ?></span>
                </span>
            </div>
            <span class="rounded-full bg-secondary-container px-space-sm py-0.5 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container">
                <?= e(setting('site_badge', 'WBK / Menuju WBBM')) ?>
            </span>
        </div>
    </div>

    <div class="container-site flex h-[74px] items-center justify-between gap-space-md">

        <!-- Identitas -->
        <a href="<?= e(base_url('index.php')) ?>" class="flex min-w-0 shrink items-center gap-3">
            <img src="<?= e($logo_url) ?>" alt="Logo <?= e($site_name) ?>" class="h-11 w-auto shrink-0 object-contain">
            <span class="flex min-w-0 flex-col justify-center">
                <span class="truncate text-[17px] font-extrabold uppercase leading-tight tracking-tight text-primary">
                    <?= e($site_name) ?>
                </span>
                <span class="truncate text-[10px] font-semibold uppercase leading-tight tracking-[0.06em] text-slate-500">
                    <?= e($site_org) ?>
                </span>
            </span>
        </a>

        <!-- Menu utama (tampil sejajar) -->
        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Navigasi utama">
            <?php foreach ($menu as $key => $item): ?>
                <a href="<?= e($item['url']) ?>"
                   <?= !empty($item['external']) ? 'target="_blank" rel="noopener"' : '' ?>
                   <?= $active === $key ? 'aria-current="page"' : '' ?>
                   class="whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-semibold transition-colors <?= $active === $key ? 'bg-primary-container font-bold text-on-primary' : 'text-slate-600 hover:bg-surface-container-high hover:text-primary-container' ?>">
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Aksi kanan -->
        <div class="flex shrink-0 items-center gap-2">
            <a href="<?= e(kunjungan_url()) ?>" target="_blank" rel="noopener"
               class="inline-flex h-10 items-center gap-1.5 whitespace-nowrap rounded-lg bg-secondary-container px-4 text-[13px] font-bold text-on-secondary-container transition-colors hover:bg-secondary-fixed">
                <span class="material-symbols-outlined text-[17px]">how_to_reg</span>
                <span>Daftar Kunjungan</span>
            </a>
            <button type="button" id="navToggle" aria-expanded="false" aria-controls="mobileNav" aria-label="Buka menu"
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-primary-container hover:bg-surface-container-high lg:hidden">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    <div id="mobileNav" class="hidden border-t border-slate-200 bg-surface-container-lowest lg:hidden">
        <nav class="container-site flex flex-col gap-1 py-space-md" aria-label="Navigasi seluler">
            <?php foreach ($menu + $extra as $key => $item): ?>
                <a href="<?= e($item['url']) ?>"
                   <?= !empty($item['external']) ? 'target="_blank" rel="noopener"' : '' ?>
                   class="flex items-center justify-between rounded-lg px-3 py-2.5 text-label-lg font-label-lg <?= $active === $key ? 'bg-primary-container font-bold text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-high' ?>">
                    <span><?= e($item['label']) ?></span>
                    <?php if (!empty($item['external'])): ?>
                        <span class="material-symbols-outlined text-[16px] opacity-60">open_in_new</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
