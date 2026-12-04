<?php
/**
 * Pendaftaran kunjungan tatap muka (form + validasi + simpan).
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/qr.php';

$active = 'kunjungan';

$jadwal = get_open_schedules();
$layanan = fetch_all('SELECT * FROM services WHERE is_active = 1 ORDER BY urutan ASC');
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $scheduleId = input_int('schedule_id');
    $nama       = input('nama_pengunjung');
    $nik        = only_digits(input('nik'));
    $noHp       = only_digits(input('no_hp'));
    $hubungan   = input('hubungan');
    $namaWbp    = input('nama_wbp');
    $regWbp     = input('no_register_wbp');
    $jumlah     = input_int('jumlah_pengunjung', 1);
    $setuju     = isset($_POST['setuju']);

    $schedule = $scheduleId ? fetch_one(
        'SELECT * FROM visit_schedules WHERE id = ? AND is_open = 1',
        [$scheduleId]
    ) : null;

    if (!$schedule) {
        $errors[] = 'Jadwal kunjungan tidak valid atau sudah ditutup.';
    }

    if ($nama === '' || mb_strlen($nama) < 3) {
        $errors[] = 'Nama pengunjung minimal 3 karakter.';
    }
    if (strlen($nik) !== 16) {
        $errors[] = 'NIK harus terdiri dari 16 digit.';
    }
    if (strlen($noHp) < 10) {
        $errors[] = 'Nomor HP tidak valid (minimal 10 digit).';
    }
    if ($hubungan === '') {
        $errors[] = 'Hubungan dengan WBP wajib dipilih.';
    }
    if ($namaWbp === '') {
        $errors[] = 'Nama WBP wajib diisi.';
    }
    if ($jumlah < 1 || $jumlah > 3) {
        $errors[] = 'Jumlah pengunjung maksimal 3 orang per sesi.';
    }
    if (!$setuju) {
        $errors[] = 'Anda harus menyetujui pernyataan kebenaran data.';
    }

    // cek sisa kuota
    if ($schedule) {
        $terpakai = fetch_count(
            "SELECT COUNT(*) FROM visits WHERE schedule_id = ? AND status IN ('approved','pending','checked_in')",
            [$scheduleId]
        );
        if ($terpakai >= (int) $schedule['kuota']) {
            $errors[] = 'Kuota sesi ini sudah penuh. Silakan pilih sesi lain.';
        }
    }

    // cek duplikat NIK pada tanggal yang sama
    if ($schedule && strlen($nik) === 16) {
        $dupe = fetch_count(
            'SELECT COUNT(*) FROM visits v JOIN visit_schedules s ON s.id = v.schedule_id
             WHERE v.nik = ? AND s.tanggal = ?',
            [$nik, $schedule['tanggal']]
        );
        if ($dupe > 0) {
            $errors[] = 'NIK ini sudah terdaftar pada tanggal kunjungan tersebut.';
        }
    }

    // upload KTP (wajib)
    $fileKtp = null;
    if (empty($errors)) {
        if (empty($_FILES['file_ktp']['name'])) {
            $errors[] = 'Unggah foto KTP wajib dilampirkan.';
        } else {
            $fileKtp = upload_file($_FILES['file_ktp'], 'ktp', ALLOWED_DOC_EXT);
            if (!$fileKtp) {
                $errors[] = 'Berkas KTP gagal diunggah.';
            }
        }
    }

    $fileKk    = !empty($_FILES['file_kk']['name']) ? upload_file($_FILES['file_kk'], 'ktp', ALLOWED_DOC_EXT) : null;
    $fileSehat = !empty($_FILES['file_sehat']['name']) ? upload_file($_FILES['file_sehat'], 'ktp', ALLOWED_DOC_EXT) : null;

    if (empty($errors)) {
        $token = generate_token();
        $visitId = db_insert('visits', [
            'kode_tiket'       => generate_ticket_code(),
            'schedule_id'      => $scheduleId,
            'nama_pengunjung'  => $nama,
            'nik'              => $nik,
            'no_hp'            => $noHp,
            'email'            => input('email') ?: null,
            'alamat'           => input('alamat') ?: null,
            'hubungan'         => $hubungan,
            'nama_wbp'         => $namaWbp,
            'no_register_wbp'  => $regWbp ?: null,
            'jumlah_pengunjung' => $jumlah,
            'file_ktp'         => $fileKtp,
            'file_kk'          => $fileKk,
            'file_sehat'       => $fileSehat,
            'catatan'          => input('catatan') ?: null,
            'status'           => 'pending',
            'token'            => $token,
        ]);

        $visit = fetch_one('SELECT * FROM visits WHERE id = ?', [$visitId]);
        qr_generate(qr_ticket_payload($visit), $visit['kode_tiket'] . '.png');

        log_activity('create', 'kunjungan', $visitId, 'Pendaftaran kunjungan ' . $visit['kode_tiket']);
        redirect('tiket.php?kode=' . urlencode($visit['kode_tiket']));
    }
}

$page_title = 'Pendaftaran Kunjungan Tatap Muka';
$page_desc  = 'Daftar kunjungan tatap muka Lapas Kelas IIA Subang secara daring, gratis, dan bebas pungli.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <span class="badge badge-gold">Gratis / Rp 0 • Bebas Pungli</span>
        <h1 class="mt-space-sm text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Pendaftaran Kunjungan Tatap Muka
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Isi formulir berikut untuk memperoleh tiket kunjungan digital ber-QR. Tiket diverifikasi petugas
            maksimal 1×24 jam sebelum jadwal kunjungan.
        </p>
    </div>
</section>

<section class="bg-surface py-space-xl">
    <div class="container-site grid gap-space-lg lg:grid-cols-12">
        <div class="lg:col-span-8">
            <?php if ($errors): ?>
                <div class="mb-space-md rounded-xl border-l-4 border-danger bg-danger-container p-space-md">
                    <p class="flex items-center gap-1.5 text-title-md font-title-md font-bold text-on-danger-container">
                        <span class="material-symbols-outlined text-[20px]">error</span>
                        Periksa kembali data Anda
                    </p>
                    <ul class="mt-2 list-disc space-y-1 pl-6 text-body-sm text-on-danger-container">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white shadow-card">
                <?= csrf_field() ?>

                <div class="border-b border-slate-200 p-space-lg">
                    <div class="mb-space-md flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary">1</span>
                        <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Identitas Pengunjung</h2>
                    </div>
                    <div class="grid gap-space-sm sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="nama_pengunjung" class="field-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="nama_pengunjung" name="nama_pengunjung" class="field-input"
                                   value="<?= e(old('nama_pengunjung')) ?>" required maxlength="120">
                        </div>
                        <div>
                            <label for="nik" class="field-label">NIK (16 digit) <span class="text-danger">*</span></label>
                            <input type="text" id="nik" name="nik" class="field-input tabular" inputmode="numeric"
                                   pattern="[0-9]{16}" maxlength="16" value="<?= e(old('nik')) ?>" required>
                        </div>
                        <div>
                            <label for="no_hp" class="field-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" id="no_hp" name="no_hp" class="field-input tabular" inputmode="numeric"
                                   value="<?= e(old('no_hp')) ?>" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div>
                            <label for="email" class="field-label">Email (opsional)</label>
                            <input type="email" id="email" name="email" class="field-input" value="<?= e(old('email')) ?>">
                        </div>
                        <div>
                            <label for="hubungan" class="field-label">Hubungan dengan WBP <span class="text-danger">*</span></label>
                            <select id="hubungan" name="hubungan" class="field-input" required>
                                <option value="">— Pilih hubungan —</option>
                                <?php foreach (['Orang Tua', 'Suami/Istri', 'Anak', 'Saudara', 'Penasihat Hukum', 'Lainnya'] as $h): ?>
                                    <option value="<?= e($h) ?>" <?= old('hubungan') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="alamat" class="field-label">Alamat Domisili</label>
                            <input type="text" id="alamat" name="alamat" class="field-input" value="<?= e(old('alamat')) ?>" maxlength="255">
                        </div>
                    </div>
                </div>


                <div class="border-b border-slate-200 p-space-lg">
                    <div class="mb-space-md flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary">2</span>
                        <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Data Warga Binaan</h2>
                    </div>
                    <div class="grid gap-space-sm sm:grid-cols-2">
                        <div>
                            <label for="nama_wbp" class="field-label">Nama WBP <span class="text-danger">*</span></label>
                            <input type="text" id="nama_wbp" name="nama_wbp" class="field-input"
                                   value="<?= e(old('nama_wbp')) ?>" required maxlength="120">
                        </div>
                        <div>
                            <label for="no_register_wbp" class="field-label">Nomor Register WBP</label>
                            <input type="text" id="no_register_wbp" name="no_register_wbp" class="field-input tabular"
                                   value="<?= e(old('no_register_wbp')) ?>" placeholder="Contoh: BI.142/2023">
                        </div>
                    </div>
                </div>

                <div class="border-b border-slate-200 p-space-lg">
                    <div class="mb-space-md flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary">3</span>
                        <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Jadwal &amp; Sesi Kunjungan</h2>
                    </div>

                    <?php if ($jadwal): ?>
                        <label class="field-label">Pilih sesi kunjungan <span class="text-danger">*</span></label>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <?php foreach ($jadwal as $j): ?>
                                <?php $sisa = sisa_kuota($j); $penuh = $sisa <= 0; ?>
                                <label class="flex cursor-pointer items-start gap-2 rounded-lg border border-slate-300 p-3 transition-colors hover:border-primary-container has-[:checked]:border-primary-container has-[:checked]:bg-surface-container">
                                    <input type="radio" name="schedule_id" value="<?= (int) $j['id'] ?>"
                                           class="mt-1" <?= $penuh ? 'disabled' : '' ?>
                                           <?= (string) input('schedule_id') === (string) $j['id'] ? 'checked' : '' ?> required>
                                    <span class="flex-1">
                                        <span class="block text-body-md font-semibold text-on-surface"><?= e(tanggal_id($j['tanggal'], true)) ?></span>
                                        <span class="block text-label-md text-slate-500">
                                            <?= e(substr($j['jam_mulai'], 0, 5)) ?>–<?= e(substr($j['jam_selesai'], 0, 5)) ?> WIB • <?= e(ucfirst($j['sesi'])) ?>
                                        </span>
                                        <span class="mt-1 inline-block badge <?= $penuh ? 'badge-danger' : ($sisa <= 5 ? 'badge-warning' : 'badge-success') ?>">
                                            <?= $penuh ? 'Kuota penuh' : $sisa . ' slot tersedia' ?>
                                        </span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-2">
                            <label for="jumlah_pengunjung" class="field-label">Jumlah Pengunjung (maks. 3)</label>
                            <select id="jumlah_pengunjung" name="jumlah_pengunjung" class="field-input max-w-xs">
                                <?php for ($n = 1; $n <= 3; $n++): ?>
                                    <option value="<?= $n ?>" <?= (string) input('jumlah_pengunjung', '1') === (string) $n ? 'selected' : '' ?>><?= $n ?> orang</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <p class="rounded-lg border border-warning bg-warning-container p-3 text-body-sm text-on-warning-container">
                            Belum ada jadwal kunjungan yang dibuka. Silakan hubungi layanan informasi.
                        </p>
                    <?php endif; ?>
                </div>


                <div class="border-b border-slate-200 p-space-lg">
                    <div class="mb-space-md flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary">4</span>
                        <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Unggah Dokumen</h2>
                    </div>
                    <div class="grid gap-space-sm sm:grid-cols-3">
                        <div>
                            <label for="file_ktp" class="field-label">Foto KTP <span class="text-danger">*</span></label>
                            <input type="file" id="file_ktp" name="file_ktp" accept="image/*,application/pdf"
                                   class="w-full rounded-lg border border-dashed border-slate-400 bg-slate-50 px-3 py-2 text-body-sm">
                            <p class="field-hint">JPG/PNG/PDF, maks. 2 MB</p>
                        </div>
                        <div>
                            <label for="file_kk" class="field-label">Kartu Keluarga</label>
                            <input type="file" id="file_kk" name="file_kk" accept="image/*,application/pdf"
                                   class="w-full rounded-lg border border-dashed border-slate-400 bg-slate-50 px-3 py-2 text-body-sm">
                        </div>
                        <div>
                            <label for="file_sehat" class="field-label">Surat Keterangan Sehat</label>
                            <input type="file" id="file_sehat" name="file_sehat" accept="image/*,application/pdf"
                                   class="w-full rounded-lg border border-dashed border-slate-400 bg-slate-50 px-3 py-2 text-body-sm">
                        </div>
                    </div>
                    <div class="mt-space-sm">
                        <label for="catatan" class="field-label">Catatan Tambahan</label>
                        <textarea id="catatan" name="catatan" rows="3" class="field-textarea" maxlength="255"><?= e(old('catatan')) ?></textarea>
                    </div>
                </div>

                <div class="p-space-lg">
                    <label class="flex items-start gap-2 rounded-lg bg-surface-container-low p-3">
                        <input type="checkbox" name="setuju" value="1" class="mt-1" required>
                        <span class="text-body-sm text-slate-600">
                            Saya menyatakan seluruh data yang diisi benar dan bersedia mengikuti ketentuan kunjungan
                            Lapas Kelas IIA Subang. Saya memahami layanan ini <strong>gratis</strong> dan tidak memerlukan perantara.
                        </span>
                    </label>

                    <div class="mt-space-md flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                            Kirim &amp; Dapatkan Tiket
                        </button>
                        <a href="<?= e(base_url('lacak.php')) ?>" class="btn btn-secondary btn-lg">
                            <span class="material-symbols-outlined text-[20px]">search</span>
                            Lacak Pendaftaran
                        </a>
                    </div>
                </div>
            </form>
        </div>


        <aside class="flex flex-col gap-space-md lg:col-span-4">
            <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                <h2 class="text-title-md font-title-md font-bold text-on-surface">Ketentuan Kunjungan</h2>
                <ul class="mt-2 space-y-2">
                    <?php
                    $aturan = [
                        'Membawa KTP asli dan Kartu Keluarga.',
                        'Maksimal 3 pengunjung per sesi.',
                        'Hadir 15 menit sebelum sesi dimulai.',
                        'Pakaian sopan, tidak membawa barang terlarang.',
                        'Penitipan barang wajib dicatat petugas P2U.',
                    ];
                    foreach ($aturan as $a): ?>
                        <li class="flex items-start gap-1.5 text-body-sm text-slate-600">
                            <span class="material-symbols-outlined text-[15px] text-success">check_circle</span>
                            <span><?= e($a) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="rounded-xl border-l-4 border-gold bg-[#fef9c3] p-space-md">
                <p class="flex items-center gap-1.5 text-label-md font-bold uppercase tracking-wide text-[#854d0e]">
                    <span class="material-symbols-outlined text-[18px]">info</span>
                    Jadwal Layanan
                </p>
                <p class="mt-1 text-body-sm text-[#854d0e]">
                    <?= e(setting('visit_hours', 'Senin-Kamis 08:00 - 11:30 WIB')) ?>. Kunjungan pada hari libur nasional ditiadakan.
                </p>
            </div>

            <div class="rounded-xl bg-primary-container p-space-md text-on-primary">
                <h2 class="text-title-md font-title-md font-bold text-secondary-container">Butuh Bantuan?</h2>
                <p class="mt-1 text-body-sm text-surface-variant">Hubungi meja informasi kunjungan:</p>
                <p class="mt-1 text-title-md font-title-md font-bold"><?= e(setting('contact_phone', '(0260) 411033')) ?></p>
                <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-gold btn-md mt-space-sm w-full">
                    <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    Laporkan Kendala
                </a>
            </div>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

