<?php
/** Sidebar navigasi CMS. Variabel: $active_menu, $user */

/**
 * Modul yang bisa diatur per pengguna.
 * Kunci => label tampil
 */
function admin_modules(): array
{
    return [
        'dashboard'  => 'Dashboard',
        'sambutan'   => 'Sambutan Kalapas',
        'pejabat'    => 'Pejabat Struktural',
        'profil'     => 'Sejarah & Tupoksi',
        'berita'     => 'Warta & Berita',
        'kategori'   => 'Kategori Berita',
        'galeri'     => 'Galeri Foto & Video',
        'produk'     => 'Produk SAE',
        'surat'      => 'Template Surat',
        'wa'         => 'Integrasi WA & Email',
        'integrasi'  => 'Usulan Integrasi',
        'pengaduan'  => 'Pengaduan WBS',
        'pengaturan' => 'Identitas & Kontak',
        'footer'     => 'Pengaturan Footer',
        'branding'   => 'Branding & Logo',
        'faq'        => 'FAQ & Dokumen',
        'pengguna'   => 'Manajemen Pengguna',
    ];
}

$menuGroups = [
    'Ikhtisar & Metrik' => [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'url' => 'index.php'],
    ],
    'Kelola Konten Profil' => [
        ['key' => 'sambutan', 'label' => 'Sambutan Kalapas', 'icon' => 'flag', 'url' => 'sambutan.php'],
        ['key' => 'pejabat', 'label' => 'Pejabat Struktural', 'icon' => 'badge', 'url' => 'pejabat.php'],
        ['key' => 'profil', 'label' => 'Sejarah & Tupoksi', 'icon' => 'auto_stories', 'url' => 'profil.php'],
    ],
    'Konten Publikasi' => [
        ['key' => 'berita', 'label' => 'Warta & Berita', 'icon' => 'newspaper', 'url' => 'berita.php'],
        ['key' => 'kategori', 'label' => 'Kategori Berita', 'icon' => 'category', 'url' => 'kategori.php'],
    ],
    'Media & Dokumen' => [
        ['key' => 'galeri', 'label' => 'Galeri Foto & Video', 'icon' => 'photo_library', 'url' => 'galeri.php'],
        ['key' => 'produk', 'label' => 'Produk SAE/WBP', 'icon' => 'storefront', 'url' => 'produk.php'],
        ['key' => 'surat', 'label' => 'Template Surat', 'icon' => 'description', 'url' => 'surat.php'],
    ],
    'Layanan & Pengaduan' => [
        ['key' => 'integrasi', 'label' => 'Usulan Integrasi', 'icon' => 'sync_alt', 'url' => 'integrasi.php'],
        ['key' => 'pengaduan', 'label' => 'Pengaduan WBS', 'icon' => 'support_agent', 'url' => 'pengaduan.php'],
    ],
    'Pengaturan Situs' => [
        ['key' => 'pengaturan', 'label' => 'Identitas & Kontak', 'icon' => 'desk', 'url' => 'pengaturan.php'],
        ['key' => 'footer', 'label' => 'Pengaturan Footer', 'icon' => 'view_agenda', 'url' => 'footer.php'],
        ['key' => 'branding', 'label' => 'Branding & Logo', 'icon' => 'palette', 'url' => 'branding.php'],
        ['key' => 'wa', 'label' => 'Integrasi WA & Email', 'icon' => 'forum', 'url' => 'wa.php'],
        ['key' => 'faq', 'label' => 'FAQ', 'icon' => 'help', 'url' => 'faq.php'],
        ['key' => 'pengguna', 'label' => 'Manajemen Pengguna', 'icon' => 'manage_accounts', 'url' => 'pengguna.php'],
    ],
];
?>

<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-200 bg-white lg:static lg:flex">
    <div class="flex h-16 items-center gap-2.5 border-b border-slate-200 px-4">
        <img src="<?= e(logo_url()) ?>" alt="Logo" class="h-8 w-auto max-w-[36px] object-contain">
        <div class="min-w-0">
            <p class="truncate text-label-lg font-label-lg font-bold text-primary-container">CMS Lapas</p>
            <p class="truncate text-[10px] uppercase tracking-wide text-slate-500">Kelas IIA Subang</p>
        </div>
        <button type="button" id="adminSidebarClose" class="ml-auto text-slate-400 hover:text-slate-600 lg:hidden" aria-label="Tutup menu">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <nav class="flex-1 space-y-4 overflow-y-auto p-3">
        <?php foreach ($menuGroups as $group => $menuItems): ?>
            <?php
            // saring item yang tidak diizinkan
            $allowed = array_values(array_filter($menuItems, static fn($it) => can_access($it['key'])));
            if (!$allowed) {
                continue;
            }
            ?>
            <div>
                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400"><?= e($group) ?></p>
                <?php foreach ($allowed as $item): ?>
                    <a href="<?= e(base_url('admin/' . $item['url'])) ?>"
                       class="admin-link <?= $active_menu === $item['key'] ? 'admin-link-active' : '' ?>">
                        <span class="material-symbols-outlined text-[20px]"><?= e($item['icon']) ?></span>
                        <span class="truncate"><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="border-t border-slate-200 p-3">
        <a href="<?= e(kunjungan_url()) ?>" target="_blank" rel="noopener" class="admin-link">
            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
            <span class="flex-1">CMS Kunjungan</span>
            <span class="material-symbols-outlined text-[14px] opacity-50">open_in_new</span>
        </a>
        <a href="<?= e(base_url('index.php')) ?>" target="_blank" rel="noopener" class="admin-link">
            <span class="material-symbols-outlined text-[20px]">open_in_new</span>
            <span>Lihat Website</span>
        </a>
        <a href="<?= e(base_url('admin/logout.php')) ?>" class="admin-link text-danger hover:bg-danger-container">
            <span class="material-symbols-outlined text-[20px]">logout</span>
            <span>Keluar</span>
        </a>
    </div>
</aside>
<div id="adminOverlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>
