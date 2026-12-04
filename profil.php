<?php
/**
 * Profil Lembaga — sambutan, visi-misi, pejabat, sejarah, struktur, tupoksi
 */
require_once __DIR__ . '/config/config.php';

$active = 'profil';

$kalapas    = fetch_one('SELECT * FROM pejabat WHERE is_kalapas = 1 AND is_active = 1 LIMIT 1');
$pejabat    = get_pejabat_list();
$pejabatIV  = array_values(array_filter($pejabat, static fn($p) => (int) $p['is_kalapas'] === 0));
$sambutan   = get_page('profil-sambutan');
$visiMisi   = get_page('visi-misi');
$tupoksi    = get_page('tupoksi');
$timeline   = fetch_all('SELECT * FROM history_timeline ORDER BY urutan ASC');

$page_title = 'Profil Lembaga';
$page_desc  = 'Profil, visi-misi, struktur organisasi, dan sejarah Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <nav aria-label="Breadcrumb" class="mb-space-sm flex items-center gap-1.5 text-label-md text-surface-variant">
            <a href="<?= e(base_url('index.php')) ?>" class="hover:text-on-primary">Beranda</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-primary">Profil</span>
        </nav>
        <span class="inline-flex items-center gap-2 rounded-full border border-secondary-container/40 bg-white/5 px-3 py-1 text-label-md font-label-md uppercase tracking-wider text-secondary-container">
            <span class="material-symbols-outlined text-[16px]">verified_user</span>
            Wilayah Bebas dari Korupsi (WBK) • Menuju WBBM
        </span>
        <h1 class="mt-space-sm text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Profil Lembaga Pemasyarakatan Kelas IIA Subang
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Satuan kerja pelaksana teknis pemasyarakatan wilayah Jawa Barat di bawah naungan Kementerian Imigrasi
            dan Pemasyarakatan Republik Indonesia.
        </p>
    </div>
</section>

<!-- Sub-navigasi -->
<nav class="sticky top-[74px] z-20 border-b border-slate-200 bg-white/95 backdrop-blur md:top-[102px]">
    <div class="container-site flex gap-1 overflow-x-auto py-2">
        <?php
        $anchors = [
            'pengantar-kalapas' => 'Sambutan',
            'visi-misi'         => 'Visi & Misi',
            'profil-pejabat'    => 'Pejabat',
            'sejarah-lapas'     => 'Sejarah',
            'struktur-organisasi' => 'Struktur',
            'tupoksi'           => 'Tupoksi',
        ];
        foreach ($anchors as $id => $label): ?>
            <a href="#<?= e($id) ?>" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-label-md font-label-md text-slate-600 hover:bg-slate-100 hover:text-primary-container">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

<!-- Sambutan Kalapas -->
<section id="pengantar-kalapas" class="bg-surface-container-lowest py-space-xl">
    <div class="container-site grid gap-space-xl lg:grid-cols-12">
        <div class="lg:col-span-4">
            <div class="lg:sticky lg:top-[172px]">
                <div class="aspect-[4/5] overflow-hidden rounded-2xl border border-slate-200 bg-surface-container shadow-card">
                    <img src="<?= e($kalapas && $kalapas['foto'] ? upload_url($kalapas['foto']) : asset('img/kalapas.jpg')) ?>"
                         alt="Kepala Lapas Kelas IIA Subang" class="h-full w-full object-cover" loading="lazy">
                </div>
                <div class="mt-space-md rounded-xl border border-gold/40 bg-[#fef9c3] p-space-md">
                    <span class="flex items-center gap-1.5 text-label-md font-bold uppercase tracking-wide text-[#854d0e]">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        Pakta Integritas Zero Halinar
                    </span>
                    <p class="mt-1 text-title-md font-title-md font-bold text-slate-800"><?= e($kalapas['nama'] ?? '') ?></p>
                    <p class="text-body-sm text-slate-600"><?= e($kalapas['jabatan'] ?? 'Kepala Lapas Kelas IIA Subang') ?></p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Sambutan Kepala Lembaga</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                <?= e($sambutan['ringkasan'] ?? 'Meneguhkan Pemasyarakatan Humanis dan Berorientasi Pelayanan Publik') ?>
            </h2>
            <div class="prose-article mt-space-md">
                <?= $sambutan['konten'] ?? '<p>Sambutan belum tersedia.</p>' ?>
            </div>
            <div class="mt-space-lg border-t border-slate-200 pt-space-md">
                <p class="text-body-md text-slate-600">Subang, <?= e(tanggal_id(setting('sambutan_tanggal', date('Y-m-d')))) ?></p>
                <p class="mt-3 text-title-md font-title-md font-bold text-primary-container"><?= e($kalapas['nama'] ?? '') ?></p>
                <p class="text-body-sm text-slate-500"><?= e($kalapas['jabatan'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>


<!-- Visi & Misi -->
<section id="visi-misi" class="bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg text-center">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Landasan Filosofis &amp; Operasional</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">Visi &amp; Misi Satuan Kerja</h2>
            <p class="mx-auto mt-2 max-w-2xl text-body-md text-on-surface-variant">
                Pedoman fundamental dalam setiap kebijakan pengamanan, pembinaan kemandirian, dan tata kelola administrasi.
            </p>
        </div>

        <div class="grid gap-space-md lg:grid-cols-3">
            <div class="rounded-xl border-l-4 border-gold bg-primary-container p-space-lg text-on-primary shadow-card">
                <span class="material-symbols-outlined mb-2 text-[28px] text-secondary-container">flag</span>
                <h3 class="text-title-lg font-title-lg font-bold">Visi</h3>
                <p class="mt-2 text-body-md leading-relaxed text-surface-variant">
                    Terwujudnya Penegakan Hukum dan Pembinaan Pemasyarakatan yang Berkeadilan, Humanis, dan Berintegritas
                    Guna Membentuk Warga Binaan yang Mandiri dan Taat Hukum.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card lg:col-span-2">
                <span class="material-symbols-outlined mb-2 text-[28px] text-primary-container">route</span>
                <h3 class="text-title-lg font-title-lg font-bold text-on-surface">5 Misi Utama</h3>
                <ol class="mt-space-sm space-y-3">
                    <?php
                    $misi = [
                        ['Pembinaan Kepribadian & Kemandirian', 'Rehabilitasi rohani, konseling psikologis, dan pelatihan vokasional bersertifikasi secara berkesinambungan.'],
                        ['Keamanan Berbasis Hak Asasi Manusia', 'Deteksi dini, pengawasan cerdas, dan penegakan disiplin humanis tanpa kekerasan fisik.'],
                        ['Pelayanan Publik Terpadu Bebas Pungli', 'Loket kunjungan daring, penitipan makanan amanah, dan pengurusan integrasi tanpa biaya.'],
                        ['Sinergi Aparat Penegak Hukum & Pemda', 'Kolaborasi dengan Polres Subang, Kodim 0605, Kejari, PN, BNNK, dan Pemerintah Daerah.'],
                        ['SDM Unggul, Profesional & Akuntabel', 'Peningkatan kompetensi, kedisiplinan kode etik, dan budaya pelayanan prima.'],
                    ];
                    foreach ($misi as $i => $m): ?>
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary"><?= $i + 1 ?></span>
                            <div>
                                <p class="text-title-md font-title-md text-on-surface"><?= e($m[0]) ?></p>
                                <p class="text-body-md text-on-surface-variant"><?= e($m[1]) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>

        <div class="mt-space-md rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
            <h3 class="text-title-lg font-title-lg font-bold text-on-surface">Tata Nilai PRIMA</h3>
            <p class="text-body-sm text-slate-500">Panduan etika moral aparatur Pemasyarakatan Kemenimipas dalam melayani bangsa.</p>
            <div class="mt-space-md grid gap-space-sm sm:grid-cols-2 lg:grid-cols-3">
                <?php
                $nilai = [
                    ['P', 'Profesional', 'Menjalankan tugas dan fungsi sesuai keahlian, kompetensi, dan bidang ilmu, dengan pendekatan humanis serta menjunjung tinggi nilai kemanusiaan.'],
                    ['R', 'Responsif', 'Memberikan pelayanan yang cepat, tepat, serta tanggap terhadap kebutuhan di bidang keimigrasian dan pemasyarakatan.'],
                    ['I', 'Integritas', 'Bersikap dan bertindak jujur serta adil dalam penegakan hukum.'],
                    ['M', 'Modern', 'Memanfaatkan sistem dan teknologi informasi yang modern serta transparan.'],
                    ['A', 'Akuntabel', 'Bertanggung jawab penuh sesuai dengan hukum dan peraturan yang berlaku.'],
                ];
                foreach ($nilai as $n): ?>
                    <div class="flex gap-3 rounded-lg border border-slate-200 bg-surface-container-low p-space-sm">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-container text-title-md font-bold text-on-primary">
                            <?= e($n[0]) ?>
                        </span>
                        <div class="min-w-0">
                            <p class="text-label-lg font-label-lg font-bold text-primary-container"><?= e($n[1]) ?></p>
                            <p class="mt-0.5 text-[11px] leading-snug text-slate-600"><?= e($n[2]) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>


<!-- Pejabat Struktural -->
<section id="profil-pejabat" class="bg-surface-container-lowest py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Pejabat Struktural Eselon IV &amp; V</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">Pimpinan &amp; Pejabat Lapas Subang</h2>
            <p class="mt-1 text-body-md text-on-surface-variant">Jajaran pejabat struktural yang menjalankan fungsi teknis pemasyarakatan.</p>
        </div>

        <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($pejabatIV as $p): ?>
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition-shadow hover:shadow-hover">
                    <div class="aspect-[3/4] overflow-hidden bg-surface-container">
                        <img src="<?= e($p['foto'] ? upload_url($p['foto']) : asset('img/pejabat-2.jpg')) ?>"
                             alt="Foto <?= e($p['nama']) ?>" loading="lazy"
                             class="h-full w-full object-cover object-top transition-transform duration-300 hover:scale-105">
                    </div>
                    <div class="p-space-md">
                        <span class="badge badge-neutral">Eselon <?= e($p['eselon'] ?: 'IV') ?></span>
                        <h3 class="mt-2 text-title-lg font-title-lg font-bold text-on-surface"><?= e($p['nama']) ?><?= $p['gelar'] ? ', ' . e($p['gelar']) : '' ?></h3>
                        <p class="text-label-md font-label-lg text-primary-container"><?= e($p['jabatan']) ?></p>
                        <?php if ($p['nip']): ?>
                            <p class="mt-1 text-body-sm text-slate-500 tabular">NIP. <?= e($p['nip']) ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sejarah -->
<section id="sejarah-lapas" class="bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Jejak Langkah Institusi</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">Sejarah Lembaga Pemasyarakatan Subang</h2>
        </div>

        <ol class="relative space-y-space-md border-l-2 border-slate-300 pl-6 md:pl-8">
            <?php foreach ($timeline as $t): ?>
                <li class="relative">
                    <span class="absolute -left-[31px] top-1 flex h-5 w-5 items-center justify-center rounded-full border-2 border-white bg-primary-container md:-left-[39px]">
                        <span class="h-1.5 w-1.5 rounded-full bg-secondary-container"></span>
                    </span>
                    <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
                        <span class="text-label-md font-bold uppercase tracking-wide text-secondary"><?= e($t['periode']) ?></span>
                        <h3 class="mt-1 text-title-lg font-title-lg font-bold text-on-surface"><?= e($t['judul']) ?></h3>
                        <p class="mt-1 text-body-md leading-relaxed text-on-surface-variant"><?= e($t['deskripsi']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>


<!-- Struktur Organisasi -->
<section id="struktur-organisasi" class="bg-surface-container-lowest py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Hierarki Komando &amp; Koordinasi</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">Bagan Struktur Organisasi Resmi</h2>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
            <div class="min-w-[820px]">
                <!-- Eselon II -->
                <div class="mx-auto w-64 rounded-lg border-2 border-gold bg-primary-container p-3 text-center text-on-primary">
                    <p class="text-label-sm uppercase tracking-wider text-secondary-container">Eselon III</p>
                    <p class="text-title-md font-title-md font-bold">Kepala Lapas</p>
                    <p class="text-body-sm text-surface-variant"><?= e($kalapas['nama'] ?? '-') ?></p>
                </div>
                <div class="mx-auto h-6 w-0.5 bg-slate-300"></div>
                <div class="mx-auto h-0.5 w-4/5 bg-slate-300"></div>

                <!-- Eselon IV -->
                <div class="grid grid-cols-5 gap-3">
                    <?php
                    $unit = [
                        [
                            'nama' => 'Kasubbag TU',
                            'teks' => 'Kepegawaian, Keuangan & Umum',
                        ],
                        [
                            'nama' => 'Ka. KPLP',
                            'teks' => 'Keamanan, Ketertiban & Pelaporan',
                        ],
                        [
                            'nama' => 'Kasi Binadik',
                            'teks' => 'Registrasi, Bimkemas & Perawatan',
                        ],
                        [
                            'nama' => 'Kasi Adm. Kamtib',
                            'teks' => 'Administrasi Keamanan',
                        ],
                        [
                            'nama' => 'Kasi Giatja',
                            'teks' => 'Kegiatan Kerja & Kemandirian',
                        ],
                    ];

                    foreach ($unit as $u): ?>
                        <div class="flex flex-col items-center">
                            <div class="h-6 w-0.5 bg-slate-300"></div>

                            <div class="w-full rounded-lg border border-slate-200 bg-surface-container-low p-2.5 text-center">
                                <p class="text-label-sm uppercase tracking-wide text-secondary">Eselon IV</p>
                                <p class="text-label-lg font-label-lg font-bold text-primary-container"><?= e($u['nama']) ?></p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500"><?= e($u['teks']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Legenda -->
                <div class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-slate-100 pt-4 text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm border-2 border-gold bg-primary-container"></span>
                        Eselon III
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm border border-slate-200 bg-surface-container-low"></span>
                        Eselon IV
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Tupoksi -->
<section id="tupoksi" class="bg-surface-container-low py-space-xl">
    <div class="container-site grid gap-space-lg lg:grid-cols-3">
        <div class="rounded-xl bg-primary-container p-space-lg text-on-primary shadow-card">
            <span class="material-symbols-outlined mb-2 text-[28px] text-secondary-container">gavel</span>
            <h2 class="text-title-lg font-title-lg font-bold">Tugas Pokok</h2>
            <p class="mt-2 text-body-md leading-relaxed text-surface-variant">
                Melaksanakan pemasyarakatan dan perawatan tahanan serta pembinaan warga binaan berdasarkan
                ketentuan peraturan perundang-undangan demi mempersiapkan mereka menjadi manusia seutuhnya
                yang mandiri, taat hukum, dan produktif.
            </p>
            <p class="mt-3 text-label-md uppercase tracking-wide text-secondary-container">UU No. 22 Tahun 2022</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card lg:col-span-2">
            <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Rincian 5 Fungsi Teknis</h2>
            <div class="mt-space-sm divide-y divide-slate-100">
                <?php
                $fungsi = [
                    ['Pelayanan Tahanan & Narapidana', 'Registrasi, administrasi penahanan, hak makanan sesuai standar gizi, perawatan kesehatan, dan layanan kunjungan.'],
                    ['Pembinaan Narapidana & Bimbingan Klien', 'Pembinaan kepribadian dan kemandirian kerja melalui bengkel kerja produktif.'],
                    ['Pengelolaan Keamanan dan Ketertiban', 'Pengawasan P2U, patroli blok, inspeksi kamar hunian humanis, dan penjagaan 24 jam.'],
                    ['Fasilitasi Hak Integrasi Sosial', 'Pengusulan PB, CB, CMB, dan remisi secara daring transparan melalui SDP tanpa biaya.'],
                    ['Pengelolaan Tata Usaha & Rumah Tangga', 'Anggaran DIPA, pelaporan SAKTI, pengelolaan BMN, disiplin kepegawaian, dan kehumasan.'],
                ];
                foreach ($fungsi as $i => $f): ?>
                    <div class="flex gap-3 py-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-secondary-container text-label-md font-bold text-on-secondary-container"><?= $i + 1 ?></span>
                        <div>
                            <p class="text-title-md font-title-md text-on-surface"><?= e($f[0]) ?></p>
                            <p class="text-body-md text-on-surface-variant"><?= e($f[1]) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-surface py-space-xl">
    <div class="container-site">
        <div class="flex flex-col items-center justify-between gap-space-md rounded-xl bg-primary-container p-space-lg text-on-primary md:flex-row md:p-space-xl">
            <div>
                <h3 class="text-headline-sm font-headline-sm">Membutuhkan Informasi Tambahan atau Konsultasi Resmi?</h3>
                <p class="text-body-md text-surface-variant">Meja informasi dan pengaduan Lapas Kelas IIA Subang siap melayani masyarakat.</p>
            </div>
            <div class="flex shrink-0 gap-2">
                <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-gold btn-md">
                    <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    Hubungi Kami
                </a>
                <a href="<?= e(base_url('kunjungan.php')) ?>" class="btn btn-md border-[1.5px] border-white/40 text-on-primary hover:bg-white/10">
                    Daftar Kunjungan
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</nav>
