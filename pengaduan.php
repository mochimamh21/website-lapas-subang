<?php
/**
 * Halaman pengaduan masyarakat (aspirasi, PPID, WBS).
 */
require_once __DIR__ . '/config/config.php';

$active = 'pengaduan';

$tipeLabel = [
    'aspirasi' => 'Aspirasi & Saran',
    'ppid'     => 'Permohonan Informasi (PPID)',
    'wbs'      => 'Whistleblowing System (WBS)',
];

$errors  = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $tipe   = input('tipe', 'aspirasi');
    $nama   = input('nama');
    $judul  = input('judul');
    $isi    = input('isi');
    $rahasia = isset($_POST['is_rahasia']) ? 1 : 0;

    if (!isset($tipeLabel[$tipe])) {
        $tipe = 'aspirasi';
    }
    if (mb_strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter.';
    }
    if (mb_strlen($judul) < 5) {
        $errors[] = 'Judul laporan minimal 5 karakter.';
    }
    if (mb_strlen($isi) < 20) {
        $errors[] = 'Uraian laporan minimal 20 karakter agar dapat ditindaklanjuti.';
    }
    if (!captcha_verify($_POST['captcha'] ?? '')) {
        $errors[] = 'Jawaban verifikasi salah. Silakan coba lagi.';
    }

    $lampiran = null;
    if (!empty($_FILES['lampiran']['name'])) {
        $lampiran = upload_file($_FILES['lampiran'], 'lampiran', ALLOWED_DOC_EXT);
    }

    if (empty($errors)) {
        $kode  = generate_report_code(strtoupper(substr($tipe, 0, 3)));
        $token = generate_token();

        $id = db_insert('complaints', [
            'kode_laporan' => $kode,
            'token'        => $token,
            'tipe'         => $tipe,
            'nama'         => $nama,
            'nik'          => only_digits(input('nik')) ?: null,
            'email'        => input('email') ?: null,
            'no_hp'        => only_digits(input('no_hp')) ?: null,
            'alamat'       => input('alamat') ?: null,
            'terlapor'     => input('terlapor') ?: null,
            'judul'        => $judul,
            'isi'          => $isi,
            'lampiran'     => $lampiran,
            'is_rahasia'   => $rahasia,
            'status'       => 'baru',
        ]);

        $complaint = fetch_one('SELECT * FROM complaints WHERE id = ?', [$id]);

        // notifikasi WhatsApp ke pelapor
        wa_notify_complaint($complaint);

        // notifikasi ke admin
        $adminWa = setting('fonnte_admin_wa');
        if (wa_enabled() && $adminWa) {
            wa_send($adminWa, "PENGADUAN BARU\n\n"
                . "Kode: {$kode}\n"
                . "Jenis: " . strtoupper($tipe) . "\n"
                . "Judul: {$judul}\n"
                . "Pelapor: " . ($rahasia ? 'Dirahasiakan' : $nama) . "\n\n"
                . "Buka CMS: " . base_url('admin/pengaduan.php?id=' . $id));
        }

        log_activity('create', 'pengaduan', $id, 'Laporan ' . $kode);
        flash('success', 'Laporan Anda telah kami terima dengan kode ' . $kode . '. Simpan kode ini untuk menindaklanjuti.');
        redirect('pengaduan.php?sukses=' . urlencode($kode));
    }
}

$sukses = input('sukses', '');
$kanal  = fetch_all('SELECT * FROM complaint_channels ORDER BY urutan ASC');
$faqs   = get_faqs('pengaduan');

$page_title = 'Pengaduan & Aspirasi Masyarakat';
$page_desc  = 'Kanal pengaduan, aspirasi, PPID, dan whistleblowing system Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <span class="badge badge-gold">Whistleblowing System &amp; Zero Halinar</span>
        <h1 class="mt-space-sm text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Pengaduan &amp; Aspirasi Masyarakat
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Sampaikan aspirasi, permohonan informasi publik, atau laporan indikasi pelanggaran.
            Identitas pelapor WBS dijamin kerahasiaannya.
        </p>
    </div>
</section>

<section class="bg-surface py-space-xl">
    <div class="container-site">
        <?php if ($sukses): ?>
            <div class="mb-space-lg rounded-xl border border-success bg-success-container p-space-lg">
                <p class="flex items-center gap-2 text-title-md font-title-md font-bold text-on-success-container">
                    <span class="material-symbols-outlined">check_circle</span>
                    Laporan berhasil dikirim
                </p>
                <p class="mt-1 text-body-md text-on-success-container">
                    Kode laporan Anda: <strong class="tabular text-title-md"><?= e($sukses) ?></strong>.
                    Simpan kode ini untuk menanyakan perkembangan laporan.
                </p>
                <div class="mt-space-sm flex flex-wrap gap-2">
                    <a href="<?= e(base_url('lacak-pengaduan.php?kode=' . urlencode($sukses))) ?>"
                       class="btn btn-primary btn-md">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        Lacak Status Laporan
                    </a>
                    <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-secondary btn-md">
                        Buat Laporan Lain
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid gap-space-lg lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="rounded-xl border border-slate-200 bg-white shadow-card">
                    <div class="border-b border-slate-200 p-space-md">
                        <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Formulir Laporan</h2>
                        <p class="text-body-sm text-slate-500">Seluruh kolom bertanda * wajib diisi.</p>
                    </div>

                    <?php if ($errors): ?>
                        <div class="mx-space-md mt-space-md rounded-lg border-l-4 border-danger bg-danger-container px-3 py-2">
                            <ul class="list-disc space-y-1 pl-4 text-body-sm text-on-danger-container">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data" class="flex flex-col gap-space-md p-space-md">
                        <?= csrf_field() ?>

                        <div>
                            <label for="tipe" class="field-label">Tipe Laporan <span class="text-danger">*</span></label>
                            <select id="tipe" name="tipe" class="field-input">
                                <?php foreach ($tipeLabel as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= input('tipe', 'aspirasi') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grid gap-space-sm sm:grid-cols-2">
                            <div>
                                <label for="nama" class="field-label">Nama Pelapor <span class="text-danger">*</span></label>
                                <input type="text" id="nama" name="nama" class="field-input" value="<?= e(input('nama')) ?>" required maxlength="120">
                            </div>
                            <div>
                                <label for="nik" class="field-label">NIK (opsional)</label>
                                <input type="text" id="nik" name="nik" class="field-input tabular" inputmode="numeric" maxlength="16" value="<?= e(input('nik')) ?>">
                            </div>
                            <div>
                                <label for="email" class="field-label">Email</label>
                                <input type="email" id="email" name="email" class="field-input" value="<?= e(input('email')) ?>">
                            </div>
                            <div>
                                <label for="no_hp" class="field-label">Nomor HP / WA</label>
                                <input type="tel" id="no_hp" name="no_hp" class="field-input tabular" value="<?= e(input('no_hp')) ?>">
                            </div>
                        </div>


                        <div>
                            <label for="terlapor" class="field-label">Pihak Terlapor (opsional)</label>
                            <input type="text" id="terlapor" name="terlapor" class="field-input" value="<?= e(input('terlapor')) ?>" maxlength="160">
                        </div>

                        <div>
                            <label for="judul" class="field-label">Judul Laporan <span class="text-danger">*</span></label>
                            <input type="text" id="judul" name="judul" class="field-input" value="<?= e(input('judul')) ?>" required maxlength="180">
                        </div>

                        <div>
                            <label for="isi" class="field-label">Uraian Laporan <span class="text-danger">*</span></label>
                            <textarea id="isi" name="isi" rows="6" class="field-textarea" required maxlength="5000"
                                      placeholder="Jelaskan kronologi, waktu, tempat, dan pihak yang terlibat…"><?= e(input('isi')) ?></textarea>
                            <p class="field-hint">Minimal 20 karakter.</p>
                        </div>

                        <div>
                            <label for="lampiran" class="field-label">Lampiran Bukti (opsional)</label>
                            <input type="file" id="lampiran" name="lampiran" accept="image/*,application/pdf"
                                   class="w-full rounded-lg border border-dashed border-slate-400 bg-slate-50 px-3 py-2 text-body-sm">
                            <p class="field-hint">JPG/PNG/PDF, maksimal 2 MB.</p>
                        </div>

                        <label class="flex items-start gap-2 rounded-lg bg-surface-container-low p-3">
                            <input type="checkbox" name="is_rahasia" value="1" class="mt-1" checked>
                            <span class="text-body-sm text-slate-600">
                                Rahasiakan identitas saya. Laporan yang disampaikan dengan iktikad baik dilindungi
                                ketentuan perlindungan pelapor.
                            </span>
                        </label>

                        <?= captcha_field() ?>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                            Kirim Laporan
                        </button>
                    </form>
                </div>
            </div>


            <aside class="flex flex-col gap-space-md lg:col-span-5">
                <!-- Tombol WhatsApp langsung -->
                <?php if (setting('wa_kontak')): ?>
                    <div class="rounded-xl border border-success/30 bg-success-container p-space-md">
                        <p class="text-title-md font-title-md font-bold text-on-success-container">
                            Butuh Respons Cepat?
                        </p>
                        <p class="mt-1 text-body-sm text-on-success-container">
                            Hubungi petugas pengaduan melalui WhatsApp pada jam layanan.
                        </p>
                        <a href="https://wa.me/<?= e(setting('wa_kontak')) ?>?text=<?= rawurlencode('Halo, saya ingin menyampaikan pengaduan terkait layanan Lapas Subang.') ?>"
                           target="_blank" rel="noopener"
                           class="btn btn-md mt-space-sm w-full bg-[#25D366] text-white hover:bg-[#1eb455]">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <?= e(setting('wa_kontak_label', 'Hubungi via WhatsApp')) ?>
                        </a>
                        <p class="mt-2 text-center text-[11px] text-on-success-container">
                            <?= e(setting('wa_kontak', '')) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                    <h2 class="text-title-md font-title-md font-bold text-on-surface">Lokasi &amp; Kontak</h2>
                    <div class="mt-2 flex flex-col gap-2 text-body-sm text-slate-600">
                        <p class="flex items-start gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">location_on</span>
                            <?= e(setting('contact_address', 'Jl. Veteran No. 1, Pasirkareumbi, Kec. Subang')) ?>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">call</span>
                            <?= e(setting('contact_phone', '(0260) 411033')) ?>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">chat</span>
                            WA Pengaduan: <?= e(setting('contact_whatsapp', '0811-2345-789')) ?>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">mail</span>
                            <?= e(setting('contact_email', 'lapas.subang@kemenimipas.go.id')) ?>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">schedule</span>
                            <?= e(setting('visit_hours', 'Senin-Kamis 08:00 - 11:30 WIB')) ?>
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-primary-container p-space-md text-on-primary">
                    <h2 class="text-title-md font-title-md font-bold text-secondary-container">Alur Penanganan Laporan</h2>
                    <ol class="mt-2 space-y-2 text-body-sm text-surface-variant">
                        <?php foreach ([
                            'Laporan diterima dan memperoleh kode unik.',
                            'Verifikasi awal oleh petugas (maks. 3 hari kerja).',
                            'Penelusuran dan tindak lanjut unit terkait.',
                            'Penyampaian hasil penanganan kepada pelapor.',
                        ] as $i => $alur): ?>
                            <li class="flex gap-2">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-secondary-container text-[10px] font-bold text-on-secondary-container"><?= $i + 1 ?></span>
                                <span><?= e($alur) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                    <h2 class="text-title-md font-title-md font-bold text-on-surface">Kanal Pengaduan Eksternal</h2>
                    <div class="mt-2 flex flex-col gap-2">
                        <?php foreach ($kanal as $k): ?>
                            <a href="<?= e($k['url']) ?>" target="_blank" rel="noopener"
                               class="flex items-start gap-2 rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">
                                <span class="material-symbols-outlined text-[20px] text-primary-container"><?= e($k['ikon']) ?></span>
                                <span class="flex-1">
                                    <span class="block text-body-md font-semibold text-on-surface"><?= e($k['nama']) ?></span>
                                    <span class="text-[11px] leading-snug text-slate-500"><?= e($k['deskripsi']) ?></span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($faqs): ?>
                    <div class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                        <h2 class="text-title-md font-title-md font-bold text-on-surface">Pertanyaan Umum</h2>
                        <div class="mt-1 divide-y divide-slate-100">
                            <?php foreach ($faqs as $f): ?>
                                <details class="py-2">
                                    <summary class="cursor-pointer text-body-sm font-semibold text-on-surface"><?= e($f['pertanyaan']) ?></summary>
                                    <p class="mt-1 text-body-sm text-slate-600"><?= e($f['jawaban']) ?></p>
                                </details>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

