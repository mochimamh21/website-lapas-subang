<?php
/**
 * Halaman 404.
 */
require_once __DIR__ . '/config/config.php';

http_response_code(404);

$page_title = 'Halaman Tidak Ditemukan';
$page_desc  = 'Halaman yang Anda cari tidak tersedia di portal Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-surface py-space-xl">
    <div class="container-site max-w-xl text-center">
        <span class="material-symbols-outlined text-[72px] text-slate-300">search_off</span>
        <h1 class="mt-3 text-headline-xl-mobile font-headline-xl-mobile text-primary-container">404</h1>
        <p class="text-title-lg font-title-lg text-on-surface">Halaman tidak ditemukan</p>
        <p class="mt-1 text-body-md text-slate-500">
            Tautan mungkin salah, sudah dipindahkan, atau halaman telah dihapus.
        </p>
        <div class="mt-space-md flex flex-wrap justify-center gap-2">
            <a href="<?= e(base_url('index.php')) ?>" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">home</span>
                Kembali ke Beranda
            </a>
            <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-secondary btn-md">Lihat Berita</a>
            <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-ghost btn-md">Laporkan Masalah</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
