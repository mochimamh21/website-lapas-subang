<?php
/**
 * Lacak status pengaduan dengan token / kode laporan.
 */
require_once __DIR__ . '/config/config.php';

$active = 'pengaduan';

$token = input('token', '');
$kode  = input('kode', '');
$hasil = null;
$error = null;

$keyword = $token !== '' ? $token : $kode;

if ($keyword !== '') {
    $hasil = fetch_one(
        'SELECT * FROM complaints WHERE token = ? OR kode_laporan = ? LIMIT 1',
        [$keyword, strtoupper($keyword)]
    );

    if (!$hasil) {
        $error = 'Laporan tidak ditemukan. Periksa kembali kode laporan atau tautan Anda.';
    }
}

$page_title = 'Lacak Pengaduan';
$page_desc  = 'Pantau status dan tanggapan atas laporan pengaduan yang Anda ajukan.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-primary-container py-space-xl text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site max-w-2xl text-center">
        <span class="material-symbols-outlined text-[40px] text-secondary-container">fact_check</span>
        <h1 class="mt-2 text-headline-lg-mobile font-headline-lg-mobile md:text-headline-lg md:font-headline-lg">
            Lacak Pengaduan
        </h1>
        <p class="mt-2 text-body-md text-surface-variant">
            Masukkan kode laporan (contoh: WBS-261111-A1B2) untuk melihat status penanganan.
        </p>

        <form method="get" class="mt-space-md flex flex-col gap-2 sm:flex-row">
            <label class="flex-1">
                <span class="sr-only">Kode laporan</span>
                <input type="text" name="kode" value="<?= e($kode) ?>" required
                       placeholder="Kode laporan" class="field-input">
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
            <?php $st = badge_status_complaint($hasil['status']); ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="text-label-md uppercase tracking-wide text-slate-500">Kode Laporan</p>
                        <p class="text-title-lg font-title-lg font-bold tabular text-primary-container"><?= e($hasil['kode_laporan']) ?></p>
                    </div>
                    <span class="badge <?= e($st['class']) ?>">
                        <span class="material-symbols-outlined text-[14px]"><?= e($st['icon']) ?></span>
                        <?= e($st['label']) ?>
                    </span>
                </div>

                <h2 class="mt-space-md text-title-lg font-title-lg font-bold text-on-surface"><?= e($hasil['judul']) ?></h2>

                <dl class="mt-space-sm grid gap-3 text-body-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Jenis Laporan</dt>
                        <dd class="font-semibold text-on-surface"><?= e(strtoupper($hasil['tipe'])) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Tanggal Diajukan</dt>
                        <dd class="font-semibold text-on-surface"><?= e(waktu_id($hasil['created_at'])) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="font-semibold text-on-surface"><?= $hasil['is_rahasia'] ? 'Dirahasiakan' : e($hasil['nama']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Terakhir Diperbarui</dt>
                        <dd class="font-semibold text-on-surface"><?= e(waktu_id($hasil['ditanggapi_at'] ?: $hasil['created_at'])) ?></dd>
                    </div>
                </dl>


                <!-- Timeline status -->
                <div class="mt-space-md border-t border-slate-100 pt-space-md">
                    <p class="text-label-md font-bold uppercase tracking-wide text-slate-500">Progres Penanganan</p>
                    <ol class="mt-2 space-y-2">
                        <?php
                        $tahap = [
                            ['Laporan Diterima', 'Laporan tercatat di sistem dan menunggu verifikasi petugas.'],
                            ['Sedang Ditindaklanjuti', 'Petugas sedang menelusuri dan memproses laporan Anda.'],
                            ['Selesai', 'Laporan telah ditangani dan hasilnya disampaikan.'],
                        ];
                        $urutan  = ['baru' => 1, 'diproses' => 2, 'selesai' => 3, 'ditolak' => 0];
                        $current = $urutan[$hasil['status']] ?? 1;

                        foreach ($tahap as $i => $t):
                            $idx   = $i + 1;
                            $state = $idx < $current ? 'selesai' : ($idx === $current ? 'aktif' : 'menunggu');
                        ?>
                            <li class="flex gap-2 rounded-lg border p-2.5 <?= $state === 'selesai' ? 'border-success bg-success-container' : ($state === 'aktif' ? 'border-gold bg-[#fef9c3]' : 'border-slate-200 bg-white') ?>">
                                <span class="material-symbols-outlined text-[18px] <?= $state === 'selesai' ? 'text-on-success-container' : ($state === 'aktif' ? 'text-[#854d0e]' : 'text-slate-400') ?>">
                                    <?= $state === 'selesai' ? 'check_circle' : ($state === 'aktif' ? 'pending' : 'radio_button_unchecked') ?>
                                </span>
                                <div>
                                    <p class="text-body-sm font-semibold text-on-surface"><?= e($t[0]) ?></p>
                                    <p class="text-[11px] text-slate-600"><?= e($t[1]) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php if ($hasil['status'] === 'ditolak'): ?>
                    <p class="mt-space-sm rounded-lg bg-danger-container px-3 py-2 text-body-sm text-on-danger-container">
                        Laporan tidak dapat diproses. Hubungi meja informasi untuk keterangan lebih lanjut.
                    </p>
                <?php endif; ?>

                <?php if (!empty($hasil['tanggapan'])): ?>
                    <div class="mt-space-md rounded-xl border-l-4 border-primary-container bg-surface-container-low p-space-md">
                        <p class="flex items-center gap-1.5 text-label-md font-bold uppercase tracking-wide text-primary-container">
                            <span class="material-symbols-outlined text-[16px]">forum</span>
                            Tanggapan Petugas
                        </p>
                        <p class="mt-1 whitespace-pre-line text-body-md text-slate-700"><?= e($hasil['tanggapan']) ?></p>
                        <?php if ($hasil['ditanggapi_at']): ?>
                            <p class="mt-2 text-[11px] text-slate-500"><?= e(waktu_id($hasil['ditanggapi_at'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-space-md rounded-lg bg-surface-container-low px-3 py-2 text-body-sm text-slate-600">
                        Belum ada tanggapan. Petugas akan menindaklanjuti dalam 3 hari kerja.
                    </p>
                <?php endif; ?>

                <div class="mt-space-md flex flex-wrap gap-2 border-t border-slate-100 pt-space-md">
                    <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-secondary btn-md">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Buat Laporan Baru
                    </a>
                    <a href="https://wa.me/<?= e(setting('wa_kontak', '628112345789')) ?>?text=<?= rawurlencode('Halo, saya ingin menanyakan laporan ' . $hasil['kode_laporan']) ?>"
                       target="_blank" rel="noopener" class="btn btn-primary btn-md">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-xl border border-slate-200 bg-white p-space-lg text-center shadow-card">
                <span class="material-symbols-outlined text-[40px] text-slate-300">receipt_long</span>
                <p class="mt-2 text-title-md font-title-md text-on-surface">Belum ada laporan yang dilacak</p>
                <p class="text-body-md text-slate-500">Masukkan kode laporan pada kolom di atas.</p>
                <p class="mt-3 text-body-sm text-slate-500">
                    Kode laporan dikirim melalui WhatsApp saat Anda mengajukan pengaduan.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</section>
