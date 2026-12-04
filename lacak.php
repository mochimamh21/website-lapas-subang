<?php
/**
 * Lacak status pendaftaran kunjungan berdasarkan kode tiket / NIK.
 */
require_once __DIR__ . '/config/config.php';

$active = 'kunjungan';
$kode   = input('kode', '');
$hasil  = null;
$error  = null;

if ($kode !== '') {
    $hasil = fetch_one(
        'SELECT v.*, s.tanggal, s.sesi, s.jam_mulai, s.jam_selesai
         FROM visits v JOIN visit_schedules s ON s.id = v.schedule_id
         WHERE v.kode_tiket = ? OR v.nik = ?
         ORDER BY v.created_at DESC LIMIT 1',
        [$kode, only_digits($kode) ?: $kode]
    );

    if (!$hasil) {
        $error = 'Data pendaftaran tidak ditemukan. Periksa kembali kode tiket atau NIK Anda.';
    }
}

$page_title = 'Lacak Pendaftaran Kunjungan';
$page_desc  = 'Pantau status verifikasi tiket kunjungan Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-primary-container py-space-xl text-on-primary">
    <div class="container-site max-w-2xl text-center">
        <span class="material-symbols-outlined text-[40px] text-secondary-container">search</span>
        <h1 class="mt-2 text-headline-lg-mobile font-headline-lg-mobile md:text-headline-lg md:font-headline-lg">
            Lacak Pendaftaran Kunjungan
        </h1>
        <p class="mt-2 text-body-md text-surface-variant">
            Masukkan kode tiket (contoh: LPS-251105-A1B2C) atau NIK yang digunakan saat mendaftar.
        </p>

        <form method="get" class="mt-space-md flex flex-col gap-2 sm:flex-row">
            <label class="flex-1">
                <span class="sr-only">Kode tiket atau NIK</span>
                <input type="text" name="kode" value="<?= e($kode) ?>" required
                       placeholder="Kode tiket atau NIK" class="field-input">
            </label>
            <button type="submit" class="btn btn-gold btn-md shrink-0">
                <span class="material-symbols-outlined text-[18px]">search</span>
                Lacak
            </button>
        </form>
    </div>

<section class="bg-surface py-space-xl">
    <div class="container-site max-w-2xl">
        <?php if ($error): ?>
            <div class="flex items-start gap-2 rounded-xl border-l-4 border-danger bg-danger-container p-space-md text-body-sm text-on-danger-container">
                <span class="material-symbols-outlined text-[20px]">error</span>
                <p><?= e($error) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($hasil): ?>
            <?php $status = badge_status_visit($hasil['status']); ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="text-label-md uppercase tracking-wide text-slate-500">Kode Tiket</p>
                        <p class="text-title-lg font-title-lg font-bold tabular text-primary-container"><?= e($hasil['kode_tiket']) ?></p>
                    </div>
                    <span class="badge <?= e($status['class']) ?>">
                        <span class="material-symbols-outlined text-[14px]"><?= e($status['icon']) ?></span>
                        <?= e($status['label']) ?>
                    </span>
                </div>

                <dl class="mt-space-md grid gap-3 text-body-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Nama Pengunjung</dt>
                        <dd class="font-semibold text-on-surface"><?= e($hasil['nama_pengunjung']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Nama WBP</dt>
                        <dd class="font-semibold text-on-surface"><?= e($hasil['nama_wbp']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Tanggal Kunjungan</dt>
                        <dd class="font-semibold text-on-surface"><?= e(tanggal_id($hasil['tanggal'], true)) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Sesi</dt>
                        <dd class="font-semibold text-on-surface"><?= e(substr($hasil['jam_mulai'], 0, 5)) ?>–<?= e(substr($hasil['jam_selesai'], 0, 5)) ?> WIB</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jumlah Pengunjung</dt>
                        <dd class="font-semibold text-on-surface"><?= (int) $hasil['jumlah_pengunjung'] ?> orang</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Waktu Daftar</dt>
                        <dd class="font-semibold text-on-surface"><?= e(waktu_id($hasil['created_at'])) ?></dd>
                    </div>
                </dl>

                <?php if ($hasil['alasan_penolakan']): ?>
                    <p class="mt-space-sm rounded-lg bg-danger-container px-3 py-2 text-body-sm text-on-danger-container">
                        <strong>Alasan penolakan:</strong> <?= e($hasil['alasan_penolakan']) ?>
                    </p>
                <?php endif; ?>

                <div class="mt-space-md flex flex-wrap gap-2 border-t border-slate-100 pt-space-md">
                    <a href="<?= e(base_url('tiket.php?kode=' . urlencode($hasil['kode_tiket']))) ?>" class="btn btn-primary btn-md">
                        <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                        Lihat Tiket
                    </a>
                    <a href="<?= e(base_url('kunjungan.php')) ?>" class="btn btn-secondary btn-md">Daftar Kunjungan Baru</a>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-lg text-center shadow-card">
                <span class="material-symbols-outlined text-[40px] text-slate-300">qr_code_2</span>
                <p class="mt-2 text-title-md font-title-md text-on-surface">Belum ada data yang dilacak</p>
                <p class="text-body-md text-slate-500">Masukkan kode tiket atau NIK pada kolom di atas.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</section>
