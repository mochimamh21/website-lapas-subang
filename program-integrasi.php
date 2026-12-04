<?php
/**
 * Program Integrasi PB/CB/CMB/Asimilasi.
 * Catatan: fitur pelacakan status usulan (tracker) dinonaktifkan sementara.
 */
require_once __DIR__ . '/config/config.php';

$active   = 'program-integrasi';
$programs = fetch_all('SELECT * FROM integration_programs WHERE is_active = 1 ORDER BY urutan ASC');
$steps    = fetch_all('SELECT * FROM integration_steps ORDER BY urutan ASC');
$dokumen  = get_letter_templates('dokumen');
$surat    = get_letter_templates('surat');
$faqs     = get_faqs('integrasi');
$kanal    = fetch_all('SELECT * FROM complaint_channels ORDER BY urutan ASC');

$page_title = 'Program Integrasi WBP';
$page_desc  = 'Persyaratan, alur, dan template surat untuk pengusulan Pembebasan Bersyarat, Cuti Bersyarat, CMB, dan Asimilasi di Lapas Kelas IIA Subang.';

require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-primary-container text-on-primary">
    <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-site relative z-10 py-space-xl">
        <nav aria-label="Breadcrumb" class="mb-space-sm flex items-center gap-1.5 text-label-md text-surface-variant">
            <a href="<?= e(base_url('index.php')) ?>" class="hover:text-on-primary">Beranda</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a href="<?= e(base_url('kunjungan.php')) ?>" class="hover:text-on-primary">Layanan</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-primary">Program Integrasi</span>
        </nav>
        <h1 class="text-headline-xl-mobile font-headline-xl-mobile md:text-headline-xl md:font-headline-xl">
            Program Integrasi Warga Binaan
        </h1>
        <p class="mt-space-sm max-w-3xl text-body-lg text-surface-variant">
            Informasi persyaratan, alur sidang TPP, dan template surat pengusulan SK Pembebasan Bersyarat (PB),
            Cuti Bersyarat (CB), Cuti Menjelang Bebas (CMB), serta Asimilasi.
        </p>
        <div class="mt-space-md flex flex-wrap gap-2">
            <span class="badge badge-gold">SPBE Terintegrasi SDP</span>
            <span class="badge badge-gold">Biaya Rp 0</span>
            <span class="badge badge-gold">Zona Integritas WBK</span>
        </div>
    </div>
</section>


<!-- Katalog program -->
<section class="bg-surface-container-low py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Hak Integrasi Sosial</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                Empat Program Integrasi
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-space-md md:grid-cols-2">
            <?php foreach ($programs as $p): ?>
                <?php $syarat = array_filter(array_map('trim', explode('|', (string) $p['persyaratan']))); ?>
                <article class="flex flex-col rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-primary-container text-secondary-container">
                            <span class="material-symbols-outlined text-[24px]"><?= e($p['ikon']) ?></span>
                        </span>
                        <div>
                            <span class="badge badge-neutral"><?= e($p['kode']) ?></span>
                            <h3 class="mt-1 text-title-lg font-title-lg font-bold text-on-surface"><?= e($p['nama']) ?></h3>
                        </div>
                    </div>
                    <p class="mt-2 text-body-md text-on-surface-variant"><?= e($p['deskripsi']) ?></p>
                    <p class="mt-space-sm text-label-md font-bold uppercase tracking-wide text-slate-500">Persyaratan:</p>
                    <ul class="mt-1 space-y-1">
                        <?php foreach ($syarat as $s): ?>
                            <li class="flex items-start gap-1.5 text-body-sm text-slate-600">
                                <span class="material-symbols-outlined text-[15px] text-success">check</span>
                                <span><?= e($s) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Template Surat Unduhan -->
<section class="bg-surface py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg flex flex-col justify-between gap-space-md md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">
                    <span class="material-symbols-outlined text-[18px]">description</span>
                    Berkas Pendukung
                </span>
                <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                    Template Surat untuk Keluarga
                </h2>
                <p class="mt-1 max-w-2xl text-body-md text-on-surface-variant">
                    Unduh dan cetak formulir berikut sebelum mengajukan usulan integrasi.
                    Seluruh berkas gratis dan dapat diisi secara mandiri.
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-success-container px-3 py-1.5 text-label-md font-bold uppercase tracking-wider text-on-success-container">
                <span class="material-symbols-outlined text-[16px]">download</span>
                Gratis Diunduh
            </span>
        </div>

        <?php if ($surat): ?>
            <div class="grid grid-cols-1 gap-space-md md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($surat as $s): ?>
                    <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-space-lg shadow-card transition-shadow hover:shadow-hover">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-danger-container text-danger">
                                    <span class="material-symbols-outlined text-[24px]">picture_as_pdf</span>
                                </span>
                                <span class="badge badge-neutral"><?= e(ucfirst($s['kategori'])) ?></span>
                            </div>
                            <h3 class="mt-3 text-title-lg font-title-lg font-bold leading-snug text-on-surface"><?= e($s['nama']) ?></h3>
                            <p class="mt-1 text-body-md text-on-surface-variant"><?= e($s['deskripsi']) ?></p>
                        </div>
                        <div class="mt-space-md flex items-center justify-between border-t border-slate-100 pt-space-sm">
                            <span class="flex items-center gap-1 text-label-md text-slate-500">
                                <span class="material-symbols-outlined text-[15px]">download</span>
                                <?= number_format((int) $s['unduhan'], 0, ',', '.') ?> unduhan
                                <?php if ($s['ukuran']): ?>
                                    &bull; <?= e($s['ukuran']) ?>
                                <?php endif; ?>
                            </span>
                            <?php if ($s['file']): ?>
                                <a href="<?= e(base_url('unduh-surat.php?id=' . (int) $s['id'])) ?>"
                                   class="inline-flex items-center gap-1 rounded-lg bg-primary-container px-3 py-2 text-label-md font-bold text-on-primary transition-colors hover:bg-primary-hover">
                                    <span class="material-symbols-outlined text-[16px]">download</span>
                                    Unduh
                                </a>
                            <?php else: ?>
                                <span class="rounded-lg bg-slate-100 px-3 py-2 text-label-md font-semibold text-slate-400">
                                    Belum tersedia
                                </span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="rounded-xl border border-slate-200 bg-white p-space-lg text-body-md text-slate-500">
                Template surat belum tersedia. Silakan hubungi meja informasi layanan.
            </p>
        <?php endif; ?>

        <div class="mt-space-md rounded-xl border-l-4 border-gold bg-[#fef9c3] p-space-md">
            <p class="flex items-start gap-2 text-body-sm text-[#854d0e]">
                <span class="material-symbols-outlined text-[18px]">info</span>
                <span>
                    Setelah diisi lengkap, serahkan berkas ke Wali Pemasyarakatan atau loket layanan.
                    Pengurusan integrasi <strong>tidak dipungut biaya</strong> dan tidak memerlukan perantara.
                </span>
            </p>
        </div>
    </div>
</section>


<!-- Alur prosedur -->
<section class="bg-surface py-space-xl">
    <div class="container-site">
        <div class="mb-space-lg">
            <span class="text-label-md font-label-md font-bold uppercase tracking-wider text-secondary">Alur Transparan</span>
            <h2 class="mt-1 text-headline-lg-mobile font-headline-lg-mobile text-on-surface md:text-headline-lg md:font-headline-lg">
                Lima Tahap Pengusulan Integrasi
            </h2>
        </div>

        <ol class="grid gap-space-sm md:grid-cols-5">
            <?php foreach ($steps as $i => $s): ?>
                <li class="rounded-xl border border-slate-200 bg-white p-space-md shadow-card">
                    <div class="flex items-center justify-between">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-container text-label-md font-bold text-on-primary"><?= (int) $s['urutan'] ?></span>
                        <span class="material-symbols-outlined text-[22px] text-secondary"><?= e($s['ikon']) ?></span>
                    </div>
                    <h3 class="mt-2 text-title-md font-title-md font-bold leading-snug text-on-surface"><?= e($s['judul']) ?></h3>
                    <p class="mt-1 text-body-sm text-on-surface-variant"><?= e($s['deskripsi']) ?></p>
                    <?php if ($s['durasi']): ?>
                        <p class="mt-2 inline-flex items-center gap-1 text-[11px] text-slate-500">
                            <span class="material-symbols-outlined text-[13px]">schedule</span>
                            <?= e($s['durasi']) ?>
                        </p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>


<!-- Dokumen & FAQ -->
<section class="bg-surface-container-low py-space-xl">
    <div class="container-site grid gap-space-lg lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
            <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Unduh Template Resmi</h2>
            <p class="text-body-sm text-slate-500">Format dokumen persyaratan integrasi.</p>
            <div class="mt-space-md flex flex-col gap-2">
                <?php foreach ($dokumen as $d): ?>
                    <a href="<?= $d['file'] ? e(upload_url($d['file'])) : '#' ?>"
                       class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2.5 hover:bg-slate-50">
                        <span class="material-symbols-outlined text-[20px] text-primary-container">download</span>
                        <span class="flex-1">
                            <span class="block text-body-md font-semibold text-on-surface"><?= e($d['nama']) ?></span>
                            <span class="text-[11px] text-slate-500"><?= e($d['deskripsi']) ?></span>
                        </span>
                        <span class="text-[11px] text-slate-400"><?= e($d['ukuran']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-space-lg shadow-card">
            <h2 class="text-title-lg font-title-lg font-bold text-on-surface">Pertanyaan yang Sering Diajukan</h2>
            <div class="mt-space-md divide-y divide-slate-100">
                <?php foreach ($faqs as $j => $f): ?>
                    <details class="group py-3" <?= $j === 0 ? 'open' : '' ?>>
                        <summary class="flex cursor-pointer items-center justify-between gap-2 text-body-md font-semibold text-on-surface">
                            <?= e($f['pertanyaan']) ?>
                            <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-2 text-body-sm leading-relaxed text-on-surface-variant"><?= e($f['jawaban']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Zero pungli -->
<section class="bg-primary-container py-space-xl text-on-primary">
    <div class="container-site">
        <div class="mb-space-lg text-center">
            <h2 class="text-headline-md font-headline-md text-secondary-container">Seluruh Tahapan Gratis — Tanpa Perantara</h2>
            <p class="mx-auto mt-1 max-w-2xl text-body-md text-surface-variant">
                Lapas Kelas IIA Subang tidak memungut biaya apa pun. Laporkan jika ada pihak yang menjanjikan
                kemudahan dengan imbalan.
            </p>
        </div>
        <div class="grid gap-space-md md:grid-cols-3">
            <?php foreach ($kanal as $k): ?>
                <a href="<?= e($k['url']) ?>" target="_blank" rel="noopener"
                   class="rounded-xl border border-white/15 bg-white/5 p-space-md transition-colors hover:bg-white/10">
                    <span class="material-symbols-outlined text-[26px] text-secondary-container"><?= e($k['ikon']) ?></span>
                    <p class="mt-1 text-title-md font-title-md font-bold"><?= e($k['nama']) ?></p>
                    <p class="mt-1 text-body-sm text-surface-variant"><?= e($k['deskripsi']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

            </form>
