<?php
/**
 * Jadwal & kuota kunjungan.
 */
require_once __DIR__ . '/config/config.php';

$active = 'kunjungan';

$rows = fetch_all(
    "SELECT s.*, (SELECT COUNT(*) FROM visits v
                  WHERE v.schedule_id = s.id AND v.status IN ('approved','pending','checked_in')) AS terpakai
     FROM visit_schedules s
     WHERE s.tanggal >= ?
     ORDER BY s.tanggal ASC, s.sesi ASC",
    [date('Y-m-d')]
);

$perTanggal = [];
foreach ($rows as $r) {
    $perTanggal[$r['tanggal']][] = $r;
}

$page_title = 'Jadwal & Kuota Kunjungan';
$page_desc  = 'Jadwal dan sisa kuota kunjungan tatap muka Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-primary-container py-space-xl text-on-primary">
    <div class="container-site">
        <h1 class="text-headline-lg-mobile font-headline-lg-mobile md:text-headline-lg md:font-headline-lg">
            Jadwal &amp; Kuota Kunjungan
        </h1>
        <p class="mt-2 max-w-3xl text-body-md text-surface-variant">
            Kuota diperbarui otomatis ketika pendaftaran diverifikasi. Pilih sesi dengan ketersediaan slot
            sebelum melakukan pendaftaran.
        </p>
    </div>
</section>

<section class="bg-surface py-space-xl">
    <div class="container-site">
        <?php if ($perTanggal): ?>
            <div class="flex flex-col gap-space-md">
                <?php foreach ($perTanggal as $tanggal => $sesiList): ?>
                    <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                        <div class="mb-space-sm flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary-container text-label-md font-bold text-on-primary">
                                <?= e(date('d', strtotime($tanggal))) ?>
                            </span>
                            <div>
                                <p class="text-title-md font-title-md font-bold text-on-surface"><?= e(tanggal_id($tanggal, true)) ?></p>
                                <p class="text-body-sm text-slate-500"><?= count($sesiList) ?> sesi layanan</p>
                            </div>
                        </div>

                        <div class="grid gap-space-sm sm:grid-cols-2">
                            <?php foreach ($sesiList as $s): ?>
                                <?php
                                $sisa = sisa_kuota($s);
                                $persen = (int) $s['kuota'] > 0 ? min(100, (int) round((int) $s['terpakai'] / (int) $s['kuota'] * 100)) : 100;
                                ?>
                                <div class="rounded-lg border border-slate-200 p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-title-md font-title-md font-semibold text-on-surface">
                                            <?= e(substr($s['jam_mulai'], 0, 5)) ?>–<?= e(substr($s['jam_selesai'], 0, 5)) ?> WIB
                                        </p>
                                        <span class="badge <?= !$s['is_open'] ? 'badge-neutral' : ($sisa <= 0 ? 'badge-danger' : ($sisa <= 5 ? 'badge-warning' : 'badge-success')) ?>">
                                            <?= !$s['is_open'] ? 'Ditutup' : ($sisa <= 0 ? 'Penuh' : $sisa . ' slot') ?>
                                        </span>
                                    </div>
                                    <p class="text-label-md uppercase tracking-wide text-slate-500">Sesi <?= e(ucfirst($s['sesi'])) ?></p>
                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full rounded-full <?= $persen >= 100 ? 'bg-danger' : 'bg-primary-container' ?>" style="width: <?= $persen ?>%"></div>
                                    </div>
                                    <p class="mt-1 text-[11px] text-slate-500"><?= (int) $s['terpakai'] ?> / <?= (int) $s['kuota'] ?> terpakai</p>

                                    <?php if ($s['is_open'] && $sisa > 0): ?>
                                        <a href="<?= e(base_url('kunjungan.php')) ?>" class="mt-2 inline-flex items-center gap-1 text-label-md font-bold text-primary-container hover:underline">
                                            Daftar sesi ini
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-xl text-center">
                <span class="material-symbols-outlined text-[44px] text-slate-300">event_busy</span>
                <p class="mt-2 text-title-md font-title-md text-on-surface">Belum ada jadwal kunjungan</p>
                <p class="text-body-md text-slate-500">Jadwal baru ditampilkan setelah dibuka oleh petugas.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
