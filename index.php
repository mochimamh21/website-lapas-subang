<?php
/**
 * Beranda — Lapas Kelas IIA Subang
 *
 * Catatan: pendaftaran kunjungan TIDAK ditangani di sini.
 * Layanan kunjungan berada di subdomain terpisah: kunjungan.lpsubang.com
 */
require_once __DIR__ . '/config/config.php';

$active = 'beranda';

// ---------------------------------------------------------------------
// Data halaman
// ---------------------------------------------------------------------
$kalapas  = fetch_one('SELECT * FROM pejabat WHERE is_kalapas = 1 AND is_active = 1 LIMIT 1');
$sambutan = (string) setting('kalapas_sambutan', '');
$paragraf = array_values(array_filter(array_map('trim', preg_split('/\n+/', $sambutan))));

$berita = fetch_all(
    "SELECT n.*, c.nama AS kategori_nama
     FROM news n
     LEFT JOIN news_categories c ON c.id = n.category_id
     WHERE n.status = 'published'
     ORDER BY n.is_featured DESC, n.published_at DESC
     LIMIT 3"
);

$services = fetch_all('SELECT * FROM services WHERE is_active = 1 ORDER BY urutan ASC LIMIT 5');

$galeri = fetch_all(
    "SELECT g.*, a.nama AS album_nama, a.slug AS album_slug
     FROM gallery g LEFT JOIN gallery_albums a ON a.id = g.album_id
     WHERE g.tipe IN ('foto','instagram') AND g.is_active = 1
     ORDER BY g.is_featured DESC, g.urutan ASC
     LIMIT 4"
);

$statFoto  = fetch_count("SELECT COUNT(*) FROM gallery WHERE tipe = 'foto' AND is_active = 1");
$statVideo = fetch_count("SELECT COUNT(*) FROM gallery WHERE tipe = 'video' AND is_active = 1");
$statIg    = fetch_count("SELECT COUNT(*) FROM gallery WHERE tipe = 'instagram' AND is_active = 1");

$page_title = setting('site_tagline', 'Portal Resmi Lembaga Pemasyarakatan Kelas IIA Subang');
$page_desc  = setting('site_description', 'Portal resmi Lapas Kelas IIA Subang: informasi pembinaan warga binaan, berita, galeri kegiatan, dan pengaduan masyarakat.');

require_once __DIR__ . '/includes/header.php';
?>
<!-- ================= SAMBUTAN KALAPAS ================= -->
<section class="w-full bg-primary-container py-space-xl text-on-primary">
    <div class="container-site grid items-center gap-space-xl lg:grid-cols-12">

        <!-- Foto Kalapas -->
        <div class="lg:col-span-5">
            <div class="relative aspect-[4/5] overflow-hidden rounded-2xl border border-white/20 bg-surface-container-high shadow-xl">
                <img src="<?= e($kalapas && $kalapas['foto'] ? upload_url($kalapas['foto']) : asset('img/kalapas.jpg')) ?>"
                     alt="Foto resmi Kepala Lapas Kelas IIA Subang"
                     class="h-full w-full object-cover" loading="lazy">
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-primary-container via-primary-container/80 to-transparent p-space-lg">
                    <span class="mb-2 inline-block rounded bg-secondary-container px-2.5 py-1 text-label-md font-label-md font-bold uppercase tracking-wider text-on-secondary-container">
                        Kepala Lembaga Pemasyarakatan
                    </span>
                    <p class="text-title-lg font-title-lg font-bold text-on-primary">
                        <?= e($kalapas['nama'] ?? 'Kepala Lapas Kelas IIA Subang') ?><?= !empty($kalapas['gelar']) ? ', ' . e($kalapas['gelar']) : '' ?>
                    </p>
                    <p class="text-label-md text-surface-variant">
                        <?= e($kalapas['jabatan'] ?? 'Kepala Lapas Kelas IIA Subang') ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Teks Sambutan -->
        <div class="flex flex-col gap-space-md lg:col-span-7">
            <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary-container">
                <span class="material-symbols-outlined text-[20px]">format_quote</span>
                Sambutan Kepala Lapas Kelas IIA Subang
            </span>

            <h1 class="text-headline-lg-mobile font-headline-lg-mobile tracking-tight text-on-primary md:text-headline-lg md:font-headline-lg">
                <?= e(setting('kalapas_judul', 'Membangun Pembinaan yang Humanis, Mandiri, dan Berkeadilan')) ?>
            </h1>

            <div class="space-y-space-md text-body-lg leading-relaxed text-surface-variant">
                <?php if ($paragraf): ?>
                    <?php foreach (array_slice($paragraf, 0, 3) as $p): ?>
                        <p class="text-surface-container-high"><?= e($p) ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-surface-container-high">
                        Selamat datang di portal resmi Lembaga Pemasyarakatan Kelas IIA Subang. Melalui portal ini
                        kami berikhtiar mempertegas komitmen reformasi birokrasi dan keterbukaan informasi publik.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Tiga Pilar -->
            <div class="grid grid-cols-1 gap-space-md pt-space-xs sm:grid-cols-3">
                <?php
                $pilars = [
                    ['ikon' => 'psychology', 'judul' => 'Kepribadian', 'teks' => 'Bimbingan mental & rohani intensif'],
                    ['ikon' => 'handyman',   'judul' => 'Kemandirian', 'teks' => 'Pelatihan bersertifikat BNSP'],
                    ['ikon' => 'policy',     'judul' => 'Ketertiban',  'teks' => 'Zero Halinar & mitigasi risiko'],
                ];
                foreach ($pilars as $p): ?>
                    <div class="rounded-lg border border-white/20 bg-white/5 p-space-md shadow-sm backdrop-blur-sm">
                        <span class="material-symbols-outlined mb-1 text-[26px] text-secondary-container"><?= e($p['ikon']) ?></span>
                        <span class="block text-title-md font-title-md font-bold text-on-primary"><?= e($p['judul']) ?></span>
                        <span class="text-label-md text-surface-variant"><?= e($p['teks']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pt-space-xs">
                <a href="<?= e(base_url('profil.php')) ?>" class="btn btn-gold btn-md">
                    <span>Pelajari Visi, Misi &amp; Struktur Organisasi</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ================= BERITA ================= -->
<section class="w-full bg-surface py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg flex flex-col justify-between gap-space-md md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">
                    <span class="material-symbols-outlined text-[18px]">newspaper</span>
                    Kabar Lembaga &amp; Publikasi
                </span>
                <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    Berita &amp; Kegiatan Terbaru Lapas Subang
                </h2>
            </div>
            <a href="<?= e(base_url('berita.php')) ?>"
               class="inline-flex items-center gap-1.5 rounded-lg bg-primary-container px-4 py-2 text-label-md font-label-md font-bold text-on-primary transition-colors hover:bg-primary-hover">
                Lihat Semua Berita
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <?php if ($berita): ?>
            <div class="grid grid-cols-1 gap-space-md md:grid-cols-3">
                <?php foreach ($berita as $item): ?>
                    <?php include __DIR__ . '/includes/news-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="rounded-xl border border-slate-200 bg-white p-space-lg text-body-md text-slate-500">
                Belum ada berita yang dipublikasikan.
            </p>
        <?php endif; ?>
    </div>
</section>


<!-- ================= LAYANAN ================= -->
<section class="w-full border-t border-outline-variant/20 bg-surface-container py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg flex flex-col justify-between gap-space-md md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    Akses Terbuka &amp; Akuntabel
                </span>
                <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    Layanan Prioritas &amp; Unggulan Lapas Subang
                </h2>
                <p class="mt-1 max-w-2xl text-body-md text-on-surface-variant">
                    Seluruh layanan publik di Lapas Kelas IIA Subang berpedoman pada standar SPBE,
                    kepastian waktu, dan bebas dari segala bentuk pungutan liar.
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-secondary-container px-3 py-1.5 text-label-md font-bold uppercase tracking-wider text-on-secondary-container shadow-sm">
                <span class="material-symbols-outlined text-[16px]">lock_open</span>
                Bebas Pungli &bull; Biaya Rp 0
            </span>
        </div>

        <div class="grid grid-cols-1 gap-space-md md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($services as $s): ?>
                <div class="flex flex-col justify-between rounded-xl border border-outline-variant/30 bg-surface-container-lowest p-space-lg shadow-card transition-shadow hover:shadow-hover">
                    <div class="flex flex-col gap-space-sm">
                        <div class="mb-space-sm flex h-12 w-12 items-center justify-center rounded-xl bg-primary-container text-secondary-container">
                            <span class="material-symbols-outlined text-[26px]"><?= e($s['ikon']) ?></span>
                        </div>
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <span class="rounded bg-primary-container px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider text-on-primary"><?= e($s['kategori']) ?></span>
                            <span class="rounded bg-secondary-container px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container"><?= e($s['biaya']) ?></span>
                        </div>
                        <h3 class="text-title-lg font-title-lg font-bold text-on-surface"><?= e($s['nama']) ?></h3>
                        <p class="text-body-md leading-relaxed text-on-surface-variant"><?= e($s['deskripsi']) ?></p>
                    </div>
                    <div class="mt-space-sm flex items-center justify-between border-t border-outline-variant/20 pt-space-md">
                        <span class="flex items-center gap-1 text-label-md font-label-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>
                            <?= e($s['label_jadwal'] ?: 'Sesuai jam layanan') ?>
                        </span>
                        <?php
                        // Tautan kunjungan diarahkan ke subdomain terpisah
                        $isVisit = in_array($s['link'], ['kunjungan.php', 'lacak.php', 'jadwal.php'], true);
                        $href = $isVisit ? kunjungan_url() : base_url($s['link'] ?: 'index.php');
                        ?>
                        <a href="<?= e($href) ?>" <?= $isVisit ? 'target="_blank" rel="noopener"' : '' ?>
                           class="inline-flex items-center gap-1 text-label-lg font-label-lg font-bold text-primary-container hover:underline">
                            <?= $isVisit ? 'Buka Layanan' : 'Selengkapnya' ?>
                            <span class="material-symbols-outlined text-[16px]"><?= $isVisit ? 'open_in_new' : 'arrow_forward' ?></span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ================= GALERI ================= -->
<section class="w-full bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg flex flex-col justify-between gap-space-md md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">
                    <span class="material-symbols-outlined text-[18px]">photo_library</span>
                    Dokumentasi &amp; Publikasi Visual
                </span>
                <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    Galeri Kegiatan &amp; Karya Warga Binaan
                </h2>
                <p class="mt-1 max-w-2xl text-body-md text-on-surface-variant">
                    Liputan resmi kegiatan pembinaan, ketertiban, dan hasil karya pelatihan masyarakat.
                </p>
            </div>
            <a href="<?= e(base_url('galeri.php')) ?>"
               class="inline-flex items-center gap-1.5 rounded-lg border-[1.5px] border-primary-container px-4 py-2 text-label-md font-label-md font-bold text-primary-container transition-colors hover:bg-primary-container hover:text-on-primary">
                Lihat Semua Galeri
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <?php if ($galeri): ?>
            <div class="grid grid-cols-2 gap-space-sm md:grid-cols-4">
                <?php foreach ($galeri as $g): ?>
                    <?php $compact = true; include __DIR__ . '/includes/gallery-item.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="rounded-xl border border-slate-200 bg-white p-space-lg text-body-md text-slate-500">
                Belum ada foto yang diunggah.
            </p>
        <?php endif; ?>

        <!-- Statistik galeri -->
        <div class="mt-space-md flex flex-wrap items-center justify-between gap-space-sm rounded-xl border border-slate-200 bg-white p-space-md">
            <div class="flex flex-wrap items-center gap-space-lg text-label-md font-label-md text-on-surface-variant">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary-container">photo_camera</span>
                    <?= number_format($statFoto, 0, ',', '.') ?>+ Arsip Foto Terdokumentasi
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary-container">smart_display</span>
                    <?= number_format($statVideo, 0, ',', '.') ?> Video Dokumenter
                </span>
                <?php if ($statIg > 0): ?>
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary-container">photo_camera</span>
                        <?= number_format($statIg, 0, ',', '.') ?> dari Instagram
                    </span>
                <?php endif; ?>
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-success">verified_user</span>
                    100% Bebas Biaya &amp; Transparan
                </span>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php if (setting('instagram_url')): ?>
                    <a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-lg border-[1.5px] border-primary-container px-4 py-2 text-label-md font-label-md font-bold text-primary-container transition-colors hover:bg-primary-container hover:text-on-primary">
                        <span class="material-symbols-outlined text-[16px]">photo_camera</span>
                        <?= e(setting('instagram_handle', 'Instagram')) ?>
                    </a>
                <?php endif; ?>
                <a href="<?= e(base_url('galeri.php')) ?>"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-primary-container px-4 py-2 text-label-md font-label-md font-bold text-on-primary transition-colors hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[16px]">video_library</span>
                    Tonton Video Profil Lapas
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ================= FASILITAS & LOKASI ================= -->
<section class="w-full bg-surface py-space-xl">
    <div class="container-site">
        <div class="grid items-center gap-space-xl rounded-xl border border-slate-200 bg-white p-space-lg shadow-card lg:grid-cols-12 md:p-space-xl">
            <div class="relative aspect-[16/10] overflow-hidden rounded-xl bg-surface-container-high lg:col-span-6">
                <img src="<?= e(setting('facility_image') ? upload_url(setting('facility_image')) : asset('img/fasilitas-ruang-tunggu.jpg')) ?>"
                     alt="<?= e(setting('facility_caption', 'Ruang Tunggu Terpadu & Kiosk Antrean Kunjungan')) ?>"
                     class="h-full w-full object-cover" loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-primary-container/85 via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-on-primary">
                    <span class="mb-1 inline-block rounded bg-secondary-container px-2 py-0.5 text-label-md font-label-md font-bold uppercase text-on-secondary-container">
                        <?= e(setting('facility_badge', 'Fasilitas Publik')) ?>
                    </span>
                    <h3 class="text-title-lg font-title-lg font-bold"><?= e(setting('facility_caption', 'Ruang Tunggu Terpadu & Kiosk Antrean Kunjungan')) ?></h3>
                </div>
            </div>

            <div class="flex flex-col gap-space-md lg:col-span-6">
                <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    Lokasi Unit Layanan
                </span>
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    <?= e(setting('site_name', 'Lapas Kelas IIA Subang')) ?>
                    <span class="block text-title-lg font-title-lg text-on-surface-variant"><?= e(setting('facility_subtitle', '(Kantor Wilayah Jawa Barat)')) ?></span>
                </h2>
                <p class="text-body-md leading-relaxed text-on-surface-variant">
                    Beralamat di <strong class="text-on-surface"><?= e(setting('contact_address', 'Jl. Veteran No. 1, Pasirkareumbi, Kec. Subang, Kabupaten Subang, Jawa Barat 41211')) ?></strong>.
                    Aksesibilitas mudah dijangkau kendaraan umum dan pribadi dengan area parkir terpisah yang diawasi CCTV 24 jam.
                </p>

                <div class="grid grid-cols-1 gap-space-sm pt-space-xs sm:grid-cols-2">
                    <div class="flex items-center gap-space-sm rounded-lg bg-surface-container-low p-space-sm">
                        <span class="material-symbols-outlined text-[22px] text-primary-container"><?= e(setting('facility_1_icon', 'child_care')) ?></span>
                        <div class="flex flex-col">
                            <span class="text-label-lg font-label-lg font-semibold text-on-surface"><?= e(setting('facility_1_title', 'Ruang Laktasi & Bermain')) ?></span>
                            <span class="text-label-md text-on-surface-variant"><?= e(setting('facility_1_desc', 'Tersedia untuk ibu & anak')) ?></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm rounded-lg bg-surface-container-low p-space-sm">
                        <span class="material-symbols-outlined text-[22px] text-primary-container"><?= e(setting('facility_2_icon', 'accessible')) ?></span>
                        <div class="flex flex-col">
                            <span class="text-label-lg font-label-lg font-semibold text-on-surface"><?= e(setting('facility_2_title', 'Jalur Khusus Disabilitas')) ?></span>
                            <span class="text-label-md text-on-surface-variant"><?= e(setting('facility_2_desc', 'Ramah lansia & kursi roda')) ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-space-md pt-space-sm">
                    <a href="<?= e(setting('contact_maps', 'https://maps.google.com/?q=Lapas+Kelas+IIA+Subang')) ?>"
                       target="_blank" rel="noopener" class="btn btn-primary btn-md">
                        <span class="material-symbols-outlined text-[18px]">directions</span>
                        Petunjuk Arah Google Maps
                    </a>
                    <span class="flex items-center gap-1.5 text-label-md font-label-md text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px] text-secondary">phone_in_talk</span>
                        Petugas Meja Informasi: <?= e(setting('contact_phone', '(0260) 411033')) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ================= CTA PENGADUAN ================= -->
<section class="w-full bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="flex flex-col items-center justify-between gap-space-lg rounded-xl bg-surface-container p-space-lg md:flex-row md:p-space-xl">
            <div class="flex items-center gap-space-md">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-[32px]">campaign</span>
                </div>
                <div>
                    <h2 class="text-headline-sm font-headline-sm text-on-surface">Melihat Indikasi Pelanggaran Zero Halinar?</h2>
                    <p class="text-body-md text-on-surface-variant">
                        Layanan Whistleblowing System (WBS) dan SP4N LAPOR! Lapas Subang siap menindaklanjuti laporan
                        Anda secara anonim dan terjamin perlindungan kerahasiaannya.
                    </p>
                </div>
            </div>
            <a href="<?= e(base_url('pengaduan.php')) ?>" class="btn btn-primary btn-lg shrink-0">
                <span class="material-symbols-outlined text-[20px]">send</span>
                Kirim Laporan Pengaduan
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

