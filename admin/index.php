<?php
/**
 * Dashboard CMS — ringkasan metrik & aktivitas.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('dashboard');

$page_title  = 'Dashboard';
$active_menu = 'dashboard';

$stats = get_stats();

$pengaduanBaru = fetch_all(
    "SELECT * FROM complaints WHERE status = 'baru' ORDER BY created_at DESC LIMIT 5"
);

$beritaTerbaru = fetch_all(
    "SELECT n.*, c.nama AS kategori_nama
     FROM news n LEFT JOIN news_categories c ON c.id = n.category_id
     ORDER BY n.created_at DESC LIMIT 5"
);

$logTerbaru = fetch_all(
    'SELECT l.*, u.nama FROM activity_logs l
     LEFT JOIN users u ON u.id = l.user_id
     ORDER BY l.created_at DESC LIMIT 8'
);

require_once __DIR__ . '/includes/admin-header.php';
?>
<!-- Metrik -->
<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <?php
    $cards = [
        ['Berita Terbit', $stats['berita'], 'newspaper', 'primary', base_url('admin/berita.php')],
        ['Pejabat Aktif', $stats['pejabat'], 'badge', 'success', base_url('admin/pejabat.php')],
        ['Pengaduan Baru', $stats['pengaduan'], 'support_agent', 'danger', base_url('admin/pengaduan.php')],
        ['Produk SAE', $stats['produk'], 'storefront', 'gold', base_url('admin/produk.php')],
    ];
    foreach ($cards as $c): ?>
        <a href="<?= e($c[4]) ?>" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card transition-shadow hover:shadow-hover">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wide text-slate-500"><?= e($c[0]) ?></p>
                    <p class="mt-1 text-headline-md font-headline-md font-bold text-primary-container"><?= (int) $c[1] ?></p>
                </div>
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-<?= $c[3] ?>-container text-on-<?= $c[3] ?>-container">
                    <span class="material-symbols-outlined text-[22px]"><?= e($c[2]) ?></span>
                </span>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<!-- Panel layanan kunjungan (subdomain terpisah) -->
<section class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
    <div class="grid gap-4 p-4 md:grid-cols-3 md:items-center">
        <div class="md:col-span-2">
            <div class="flex items-center gap-2">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-container text-secondary-container">
                    <span class="material-symbols-outlined text-[22px]">how_to_reg</span>
                </span>
                <div>
                    <h2 class="text-title-md font-title-md font-bold text-primary-container">Layanan Kunjungan</h2>
                    <p class="text-body-sm text-slate-500">Dikelola pada aplikasi terpisah</p>
                </div>
            </div>
            <p class="mt-3 text-body-md text-slate-600">
                Pendaftaran kunjungan, jadwal &amp; kuota, verifikasi tiket, serta pencetakan QR pass
                dikelola sepenuhnya di subdomain kunjungan. CMS ini hanya menangani konten publikasi.
            </p>
            <p class="mt-2 flex items-center gap-1.5 text-label-md font-label-md text-slate-500">
                <span class="material-symbols-outlined text-[16px]">link</span>
                <?= e(KUNJUNGAN_URL) ?>
            </p>
        </div>
        <div class="flex flex-col gap-2">
            <a href="<?= e(kunjungan_url()) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-md w-full">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                Buka CMS Kunjungan
            </a>
            <a href="<?= e(kunjungan_url('jadwal.php')) ?>" target="_blank" rel="noopener" class="btn btn-secondary btn-md w-full">
                <span class="material-symbols-outlined text-[18px]">event_available</span>
                Lihat Jadwal
            </a>
        </div>
    </div>
</section>

<div class="mt-4 grid gap-4 xl:grid-cols-2">
    <!-- Pengaduan baru -->
    <section class="rounded-xl border border-slate-200 bg-white shadow-card">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="text-title-md font-title-md font-bold text-primary-container">Pengaduan Terbaru</h2>
            <a href="<?= e(base_url('admin/pengaduan.php')) ?>" class="text-label-md font-bold text-primary-container hover:underline">Lihat semua</a>
        </div>
        <?php if ($pengaduanBaru): ?>
            <ul class="divide-y divide-slate-100">
                <?php foreach ($pengaduanBaru as $p): ?>
                    <li class="flex items-start gap-2 px-4 py-3">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-slate-400">mail</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-body-md font-semibold text-on-surface"><?= e($p['judul']) ?></p>
                            <p class="text-body-sm text-slate-500">
                                <?= e($p['kode_laporan']) ?> • <?= e(strtoupper($p['tipe'])) ?> • <?= e(tanggal_id($p['created_at'])) ?>
                            </p>
                        </div>
                        <span class="badge badge-warning">Baru</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="p-4 text-body-md text-slate-500">Belum ada pengaduan baru.</p>
        <?php endif; ?>
    </section>

    <!-- Log aktivitas -->
    <section class="rounded-xl border border-slate-200 bg-white shadow-card">
        <div class="border-b border-slate-200 px-4 py-3">
            <h2 class="text-title-md font-title-md font-bold text-primary-container">Log Aktivitas Terakhir</h2>
        </div>
        <?php if ($logTerbaru): ?>
            <ul class="divide-y divide-slate-100">
                <?php foreach ($logTerbaru as $l): ?>
                    <li class="flex items-center justify-between gap-2 px-4 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-body-sm text-on-surface">
                                <span class="font-semibold"><?= e($l['nama'] ?? 'Sistem') ?></span>
                                — <?= e($l['aksi']) ?> <span class="text-slate-500"><?= e($l['modul']) ?></span>
                            </p>
                            <p class="text-[11px] text-slate-400"><?= e(waktu_id($l['created_at'])) ?></p>
                        </div>
                        <span class="badge badge-neutral"><?= e($l['modul']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="p-4 text-body-md text-slate-500">Belum ada aktivitas tercatat.</p>
        <?php endif; ?>
    </section>
</div>


<!-- Berita terbaru -->
<section class="mt-4 rounded-xl border border-slate-200 bg-white shadow-card">
    <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
        <h2 class="text-title-md font-title-md font-bold text-primary-container">Berita Terbaru</h2>
        <a href="<?= e(base_url('admin/berita.php')) ?>" class="text-label-md font-bold text-primary-container hover:underline">Kelola berita</a>
    </div>
    <?php if ($beritaTerbaru): ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($beritaTerbaru as $b): ?>
                        <tr>
                            <td class="max-w-md">
                                <a href="<?= e(base_url('admin/berita.php?aksi=ubah&id=' . (int) $b['id'])) ?>"
                                   class="font-semibold text-primary-container hover:underline line-clamp-2"><?= e($b['judul']) ?></a>
                            </td>
                            <td><?= e($b['kategori_nama'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= $b['status'] === 'published' ? 'badge-success' : ($b['status'] === 'review' ? 'badge-warning' : 'badge-neutral') ?>">
                                    <?= e($b['status']) ?>
                                </span>
                            </td>
                            <td class="whitespace-nowrap"><?= e(tanggal_id($b['published_at'] ?? $b['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="p-4 text-body-md text-slate-500">Belum ada berita. <a href="<?= e(base_url('admin/berita.php?aksi=baru')) ?>" class="font-semibold text-primary-container hover:underline">Tulis berita baru</a>.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

</div>
