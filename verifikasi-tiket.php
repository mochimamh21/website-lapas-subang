<?php
/**
 * Verifikasi tiket via QR (dipakai petugas P2U).
 * URL di dalam QR: verifikasi-tiket.php?token=xxxx
 */
require_once __DIR__ . '/config/config.php';

$token = input('token', '');
$visit = $token ? fetch_one(
    'SELECT v.*, s.tanggal, s.sesi, s.jam_mulai, s.jam_selesai, s.kuota
     FROM visits v JOIN visit_schedules s ON s.id = v.schedule_id
     WHERE v.token = ? LIMIT 1',
    [$token]
) : null;

$page_title = 'Verifikasi Tiket Kunjungan';
require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-surface py-space-xl">
    <div class="container-site max-w-xl">
        <?php if (!$visit): ?>
            <div class="rounded-xl border-l-4 border-danger bg-danger-container p-space-lg text-center">
                <span class="material-symbols-outlined text-[48px] text-danger">gpp_bad</span>
                <h1 class="mt-2 text-headline-sm font-headline-sm text-on-danger-container">Tiket Tidak Valid</h1>
                <p class="mt-1 text-body-md text-on-danger-container">
                    Token tidak dikenali. Tiket mungkin palsu atau sudah tidak berlaku.
                </p>
            </div>
        <?php else: ?>
            <?php
            $status = badge_status_visit($visit['status']);
            $valid  = in_array($visit['status'], ['approved', 'checked_in'], true);
            ?>
            <div class="overflow-hidden rounded-xl border <?= $valid ? 'border-success' : 'border-warning' ?> bg-white shadow-modal">
                <div class="<?= $valid ? 'bg-success-container' : 'bg-warning-container' ?> px-space-lg py-space-md text-center">
                    <span class="material-symbols-outlined text-[48px] <?= $valid ? 'text-on-success-container' : 'text-on-warning-container' ?>">
                        <?= $valid ? 'verified' : 'pending' ?>
                    </span>
                    <h1 class="mt-1 text-headline-sm font-headline-sm <?= $valid ? 'text-on-success-container' : 'text-on-warning-container' ?>">
                        <?= $valid ? 'Tiket Sah' : 'Belum Terverifikasi' ?>
                    </h1>
                    <p class="text-body-sm <?= $valid ? 'text-on-success-container' : 'text-on-warning-container' ?>">
                        <?= e($visit['kode_tiket']) ?>
                    </p>
                </div>

                <div class="p-space-lg">
                    <dl class="grid gap-3 text-body-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-slate-500">Nama Pengunjung</dt>
                            <dd class="font-semibold text-on-surface"><?= e($visit['nama_pengunjung']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">NIK</dt>
                            <dd class="font-semibold tabular text-on-surface"><?= e($visit['nik']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Nama WBP</dt>
                            <dd class="font-semibold text-on-surface"><?= e($visit['nama_wbp']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Jumlah Pengunjung</dt>
                            <dd class="font-semibold text-on-surface"><?= (int) $visit['jumlah_pengunjung'] ?> orang</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Jadwal</dt>
                            <dd class="font-semibold text-on-surface"><?= e(tanggal_id($visit['tanggal'], true)) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Sesi</dt>
                            <dd class="font-semibold text-on-surface"><?= e(substr($visit['jam_mulai'], 0, 5)) ?>–<?= e(substr($visit['jam_selesai'], 0, 5)) ?> WIB</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Status</dt>
                            <dd><span class="badge <?= e($status['class']) ?>"><?= e($status['label']) ?></span></dd>
                        </div>
                    </dl>

                    <p class="mt-4 rounded-lg bg-surface-container-low px-3 py-2 text-[11px] text-slate-500">
                        Data verifikasi diambil langsung dari basis data resmi Lapas Kelas IIA Subang.
                        Dicetak pada <?= e(waktu_id(date('Y-m-d H:i:s'))) ?>.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
