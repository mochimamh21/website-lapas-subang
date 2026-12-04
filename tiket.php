<?php
/**
 * Tiket kunjungan digital (QR pass) — dapat dicetak.
 */
require_once __DIR__ . '/config/config.php';

$active = 'kunjungan';
$kode   = input('kode', '');

$visit = $kode ? fetch_one(
    'SELECT v.*, s.tanggal, s.sesi, s.jam_mulai, s.jam_selesai
     FROM visits v JOIN visit_schedules s ON s.id = v.schedule_id
     WHERE v.kode_tiket = ? LIMIT 1',
    [$kode]
) : null;

if (!$visit) {
    http_response_code(404);
    $page_title = 'Tiket Tidak Ditemukan';
    require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-surface py-space-xl">
        <div class="container-site max-w-xl text-center">
            <span class="material-symbols-outlined text-[56px] text-slate-300">confirmation_number</span>
            <h1 class="mt-3 text-headline-md font-headline-md text-on-surface">Tiket tidak ditemukan</h1>
            <p class="mt-1 text-body-md text-slate-500">Periksa kembali kode tiket Anda atau lakukan pendaftaran ulang.</p>
            <div class="mt-space-md flex justify-center gap-2">
                <a href="<?= e(base_url('lacak.php')) ?>" class="btn btn-secondary btn-md">Lacak Pendaftaran</a>
                <a href="<?= e(base_url('kunjungan.php')) ?>" class="btn btn-primary btn-md">Daftar Kunjungan</a>
            </div>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$status = badge_status_visit($visit['status']);
$qrPath = UPLOAD_PATH . DIRECTORY_SEPARATOR . 'qr' . DIRECTORY_SEPARATOR . $visit['kode_tiket'] . '.png';
$qrUrl  = is_file($qrPath) ? base_url('uploads/qr/' . $visit['kode_tiket'] . '.png') : null;

$page_title = 'Tiket Kunjungan ' . $visit['kode_tiket'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-surface-container-low py-space-lg">
    <div class="container-site max-w-3xl">
        <div class="mb-space-md flex flex-wrap items-center justify-between gap-2 no-print">
            <a href="<?= e(base_url('index.php')) ?>" class="inline-flex items-center gap-1 text-label-md text-slate-600 hover:text-primary-container">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke beranda
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">print</span>
                Cetak Tiket
            </button>
        </div>

        <div class="print-ticket overflow-hidden rounded-xl border border-slate-200 bg-white shadow-modal">
            <div class="bg-primary-container px-space-lg py-space-md text-on-primary">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <img src="<?= e(asset('img/logo-kemenimipas.png')) ?>" alt="Logo" class="h-10 w-auto">
                        <div>
                            <p class="text-label-md font-bold uppercase tracking-wider text-secondary-container">Lapas Kelas IIA Subang</p>
                            <p class="text-[11px] text-surface-variant">Kementerian Imigrasi dan Pemasyarakatan RI</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-secondary-container px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-on-secondary-container">
                        Tiket Kunjungan
                    </span>
                </div>
                <div class="mt-2 h-1 w-full rounded bg-gold"></div>
            </div>

            <div class="grid gap-space-lg p-space-lg sm:grid-cols-5">
                <div class="sm:col-span-3">
                    <p class="text-label-md uppercase tracking-wide text-slate-500">Kode Tiket</p>
                    <p class="text-headline-md font-headline-md font-bold tracking-tight text-primary-container tabular">
                        <?= e($visit['kode_tiket']) ?>
                    </p>

                    <div class="mt-2">
                        <span class="badge <?= e($status['class']) ?>">
                            <span class="material-symbols-outlined text-[14px]"><?= e($status['icon']) ?></span>
                            <?= e($status['label']) ?>
                        </span>
                    </div>

                    <dl class="mt-space-md grid grid-cols-2 gap-3 text-body-sm">
                        <div>
                            <dt class="text-slate-500">Nama Pengunjung</dt>
                            <dd class="font-semibold text-on-surface"><?= e($visit['nama_pengunjung']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">NIK</dt>
                            <dd class="font-semibold tabular text-on-surface"><?= e(substr($visit['nik'], 0, 6)) ?>******<?= e(substr($visit['nik'], -4)) ?></dd>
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
                            <dt class="text-slate-500">Tanggal</dt>
                            <dd class="font-semibold text-on-surface"><?= e(tanggal_id($visit['tanggal'], true)) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Sesi</dt>
                            <dd class="font-semibold text-on-surface"><?= e(substr($visit['jam_mulai'], 0, 5)) ?>–<?= e(substr($visit['jam_selesai'], 0, 5)) ?> WIB</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex flex-col items-center justify-center sm:col-span-2">
                    <?php if ($qrUrl): ?>
                        <img src="<?= e($qrUrl) ?>" alt="QR Code tiket <?= e($visit['kode_tiket']) ?>"
                             class="h-40 w-40 rounded-lg border border-slate-200 object-contain">
                    <?php else: ?>
                        <div class="flex h-40 w-40 items-center justify-center rounded-lg border border-dashed border-slate-300 text-slate-400">
                            <span class="material-symbols-outlined text-[40px]">qr_code_2</span>
                        </div>
                    <?php endif; ?>
                    <p class="mt-2 text-center text-[11px] leading-snug text-slate-500">
                        Tunjukkan QR ini kepada petugas P2U saat tiba.
                    </p>
                </div>
            </div>

            <div class="border-t border-dashed border-slate-300 bg-slate-50 px-space-lg py-2.5 text-[11px] text-slate-500">
                <p>Batas masuk: 15 menit sebelum sesi berakhir • Layanan gratis, tanpa pungutan.</p>
                <p class="mt-0.5">Diterbitkan <?= e(waktu_id($visit['created_at'])) ?></p>
            </div>
        </div>


        <?php if ($visit['status'] === 'rejected' && $visit['alasan_penolakan']): ?>
            <div class="mt-space-md rounded-xl border-l-4 border-danger bg-danger-container p-space-md no-print">
                <p class="flex items-center gap-1.5 text-label-md font-bold uppercase tracking-wide text-on-danger-container">
                    <span class="material-symbols-outlined text-[18px]">block</span>
                    Pendaftaran Ditolak
                </p>
                <p class="mt-1 text-body-sm text-on-danger-container"><?= e($visit['alasan_penolakan']) ?></p>
            </div>
        <?php endif; ?>

        <div class="mt-space-md rounded-xl border border-slate-200 bg-white p-space-md no-print">
            <p class="flex items-start gap-2 text-body-sm text-slate-600">
                <span class="material-symbols-outlined text-[18px] text-primary-container">info</span>
                <span>
                    Simpan halaman ini atau cetak tiket sebagai bukti pendaftaran. Status tiket dapat diperbarui
                    menjadi <strong>Disetujui</strong> setelah verifikasi petugas. Pantau melalui halaman
                    <a href="<?= e(base_url('lacak.php')) ?>" class="font-semibold text-primary-container hover:underline">Lacak Pendaftaran</a>.
                </span>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

