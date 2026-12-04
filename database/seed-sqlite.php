<?php
/**
 * Seeder SQLite untuk UJI LOKAL saja (bukan produksi).
 * Pemakaian: php database/seed-sqlite.php
 */
require_once dirname(__DIR__) . '/config/config.php';

if (PHP_SAPI !== 'cli') {
    exit("Hanya dari CLI.\n");
}
if (!db_is_sqlite()) {
    exit("DB_DRIVER harus 'sqlite'. Ubah di config/config.php.\n");
}

$pdo = db();
$pdo->beginTransaction();

$tables = [
    'activity_logs', 'complaints', 'visits', 'visit_schedules',
    'integration_applications', 'wbp', 'integration_steps',
    'integration_programs', 'services', 'gallery', 'gallery_albums',
    'products', 'news', 'news_categories', 'pages', 'pejabat',
    'history_timeline', 'faqs', 'complaint_channels', 'footer_links',
    'letter_templates', 'settings', 'users',
];
foreach ($tables as $t) {
    if (in_array($t, $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN), true)) {
        $pdo->exec("DELETE FROM \"$t\"");
    }
}

// reset AUTOINCREMENT agar id mulai dari 1 lagi
$pdo->exec("DELETE FROM sqlite_sequence");

$now = date('Y-m-d H:i:s');

// --- users ---
$hash = password_hash('Admin#2025', PASSWORD_BCRYPT);
$allModules = ['dashboard', 'sambutan', 'pejabat', 'profil', 'berita', 'kategori', 'galeri',
    'produk', 'surat', 'integrasi', 'pengaduan', 'pengaturan', 'footer', 'branding', 'faq', 'pengguna'];

$ins = $pdo->prepare('INSERT INTO users (nama, username, email, password_hash, role, permissions, is_active) VALUES (?,?,?,?,?,?,1)');
$ins->execute(['Administrator Lapas Subang', 'admin', 'admin@lapassubang.go.id', $hash, 'admin', json_encode($allModules)]);
$userId = (int) $pdo->lastInsertId();
$ins->execute(['Humas Lapas Subang', 'humas', 'humas@lapassubang.go.id', $hash, 'humas',
    json_encode(['dashboard', 'berita', 'kategori', 'galeri', 'produk', 'surat'])]);
$ins->execute(['Operator Kunjungan', 'operator', 'operator@lapassubang.go.id', $hash, 'operator',
    json_encode(['dashboard', 'integrasi', 'pengaduan'])]);

// --- settings ---
$settings = [
    ['site_name', 'Lapas Kelas IIA Subang', 'identitas'],
    ['site_org', 'Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia', 'identitas'],
    ['site_tagline', 'Portal Resmi Lembaga Pemasyarakatan Kelas IIA Subang', 'identitas'],
    ['site_description', 'Portal resmi Lapas Kelas IIA Subang: layanan kunjungan daring, informasi pembinaan warga binaan, program integrasi, dan kanal pengaduan masyarakat.', 'identitas'],
    ['site_badge', 'WBK / Menuju WBBM', 'identitas'],
    ['contact_address', 'Jl. Veteran No. 1, Pasirkareumbi, Kec. Subang, Kabupaten Subang, Jawa Barat 41211', 'kontak'],
    ['contact_phone', '(0260) 411033 / 411034', 'kontak'],
    ['contact_whatsapp', '0811-2345-789', 'kontak'],
    ['contact_email', 'lapas.subang@kemenimipas.go.id', 'kontak'],
    ['contact_maps', 'https://maps.google.com/?q=Lapas+Kelas+IIA+Subang', 'kontak'],
    ['facility_image', null, 'fasilitas'],
    ['facility_badge', 'Fasilitas Publik', 'fasilitas'],
    ['facility_caption', 'Ruang Tunggu Terpadu & Kiosk Antrean Kunjungan', 'fasilitas'],
    ['facility_subtitle', '(Kantor Wilayah Jawa Barat)', 'fasilitas'],
    ['facility_1_icon', 'child_care', 'fasilitas'],
    ['facility_1_title', 'Ruang Laktasi & Bermain', 'fasilitas'],
    ['facility_1_desc', 'Tersedia untuk ibu & anak', 'fasilitas'],
    ['facility_2_icon', 'accessible', 'fasilitas'],
    ['facility_2_title', 'Jalur Khusus Disabilitas', 'fasilitas'],
    ['facility_2_desc', 'Ramah lansia & kursi roda', 'fasilitas'],
    ['visit_hours', 'Senin-Kamis 08:00 - 11:30 WIB', 'kunjungan'],
    ['visit_max_pengunjung', '3', 'kunjungan'],
    ['footer_about', 'Satuan Kerja Pemasyarakatan berpredikat Wilayah Bebas dari Korupsi (WBK).', 'footer'],
    ['footer_badge', 'Standar Pelayanan Publik SPBE & ISO 9001:2015', 'footer'],
    ['footer_title_layanan', 'Layanan Prioritas', 'footer'],
    ['footer_title_tautan', 'Tautan Resmi', 'footer'],
    ['footer_title_kontak', 'Alamat & Kontak', 'footer'],
    ['footer_copyright', 'Hak Cipta Dilindungi.', 'footer'],
    ['footer_note', 'Keamanan Informasi SPBE', 'footer'],
    ['footer_cms_label', 'Masuk CMS', 'footer'],
    ['fonnte_enabled', '0', 'integrasi'],
    ['fonnte_token', '', 'integrasi'],
    ['fonnte_admin_wa', '628112345789', 'integrasi'],
    ['wa_kontak', '628112345789', 'kontak'],
    ['wa_kontak_label', 'Hubungi via WhatsApp', 'kontak'],
    ['instagram_url', '', 'kontak'],
    ['instagram_handle', '@lapassubang', 'kontak'],
    ['mail_enabled', '0', 'email'],
    ['smtp_host', 'smtp.hostinger.com', 'email'],
    ['smtp_port', '465', 'email'],
    ['smtp_user', '', 'email'],
    ['smtp_pass', '', 'email'],
    ['smtp_secure', 'ssl', 'email'],
    ['smtp_from', '', 'email'],
    ['smtp_from_name', 'Lapas Kelas IIA Subang', 'email'],
    ['kalapas_judul', 'Membangun Pembinaan yang Humanis, Mandiri, dan Berkeadilan', 'kalapas'],
    ['kalapas_sambutan', "Selamat datang di portal resmi Lembaga Pemasyarakatan Kelas IIA Subang. Fokus kami bukan semata-mata penahanan, melainkan proses reintegrasi sosial dan pembekalan keterampilan kemandirian warga binaan.\n\nKami tidak memberi ruang terhadap pelanggaran Halinar. Seluruh layanan bebas gratifikasi dan dapat diawasi bersama.", 'kalapas'],
    ['kalapas_pilar', 'Kepribadian|Kemandirian|Ketertiban', 'kalapas'],
];
$ins = $pdo->prepare('INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?,?,?)');
foreach ($settings as $s) {
    $ins->execute($s);
}

// --- pejabat ---
$pejabat = [
    ['Nanang Kurniawan', 'Bc.I.P., S.H., M.Si.', 'Kepala Lembaga Pemasyarakatan Kelas IIA Subang', 'II', 'kalapas.jpg', 1, 1],
    ['Rahmat Hidayat', 'S.H.', 'Kepala Kesatuan Pengamanan (Ka. KPLP)', 'IV', 'pejabat-kplp.jpg', 0, 2],
    ['Deden Permana', 'S.Pd., M.A.', 'Kasi Bimbingan Narapidana & Anak Didik', 'IV', 'pejabat-binadik.jpg', 0, 3],
    ['Sri Wahyuni', 'S.Sos.', 'Kasi Administrasi Keamanan & Ketertiban', 'IV', 'pejabat-kamtib.jpg', 0, 4],
    ['Agus Setiawan', 'S.T.', 'Kasi Kegiatan Kerja (Giatja)', 'IV', 'pejabat-giatja.jpg', 0, 5],
    ['Iwan Kuswandi', 'S.E., M.M.', 'Kepala Subbagian Tata Usaha', 'IV', 'pejabat-tu.jpg', 0, 6],
    ['Hendra Gunawan', 'S.H.', 'Kasubsi Registrasi', 'V', 'pejabat-binadik.jpg', 0, 7],
    ['Rina Marlina', 'S.Sos.', 'Kasubsi Bimkemas', 'V', 'pejabat-kamtib.jpg', 0, 8],
    ['Yusuf Maulana', 'S.H.', 'Kasubsi Keamanan', 'V', 'pejabat-kplp.jpg', 0, 9],
    ['Dewi Kartika', 'S.A.P.', 'Kasubsi Pelaporan', 'V', 'pejabat-tu.jpg', 0, 10],
    ['Arif Rahman', 'S.T.', 'Kasubsi Bimker', 'V', 'pejabat-giatja.jpg', 0, 11],
    ['Siti Nurhaliza', 'S.Pd.', 'Kasubsi Sarana Kerja', 'V', 'pejabat-binadik.jpg', 0, 12],
];
$ins = $pdo->prepare('INSERT INTO pejabat (nama, gelar, jabatan, eselon, foto, is_kalapas, is_active, urutan) VALUES (?,?,?,?,?,?,1,?)');
foreach ($pejabat as $p) {
    $ins->execute($p);
}

// --- kategori berita ---
$kat = [
    ['Siaran Pers', 'siaran-pers', 'Rilis resmi kedinasan', 'campaign', 'primary', 1],
    ['Pembinaan WBP', 'pembinaan-wbp', 'Pembinaan kepribadian & kemandirian', 'handshake', 'secondary', 2],
    ['Sidak & Pengamanan', 'sidak-pengamanan', 'Deteksi dini dan ketertiban', 'security', 'danger', 3],
    ['Layanan Kunjungan', 'layanan-kunjungan', 'Informasi layanan publik', 'family_restroom', 'success', 4],
];
$ins = $pdo->prepare('INSERT INTO news_categories (nama, slug, deskripsi, ikon, warna, urutan) VALUES (?,?,?,?,?,?)');
foreach ($kat as $k) {
    $ins->execute($k);
}

// --- berita ---
$ins = $pdo->prepare('INSERT INTO news (category_id, judul, slug, ringkasan, konten, gambar, penulis, tags, status, is_featured, views, published_at, created_by) VALUES (?,?,?,?,?,?,?,?,\'published\',?,?,?,?)');
$berita = [
    [3, 'Razia Gabungan Kamar Hunian Tegakkan Zero Halinar', 'razia-gabungan-zero-halinar',
     'Jajaran Lapas Subang bersama Polres Subang dan Kodim 0605 menggelar razia blok hunian secara serentak.',
     '<p>Dalam rangka mewujudkan Lapas yang bersih dan tertib, jajaran Lapas Kelas IIA Subang menggelar razia penggeledahan blok kamar hunian secara serentak.</p>',
     'berita-razia.jpg', 'Humas Lapas Subang', 'zerohalinar,kamtib', 1, 2400, '2025-10-24 09:00:00'],
    [2, 'Pelatihan Manufaktur dan Pertanian Raih Sertifikasi BNSP', 'pelatihan-manufaktur-sertifikasi-bnsp',
     'Sebanyak 40 Warga Binaan resmi menyandang sertifikat keahlian kerja BNSP.',
     '<p>Sebanyak 40 Warga Binaan Pemasyarakatan resmi menyandang sertifikat keahlian kerja BNSP setelah menyelesaikan uji kompetensi.</p>',
     'berita-pelatihan.jpg', 'Bimker Subang', 'bnsp,pelatihan', 0, 1850, '2025-10-21 08:30:00'],
    [4, 'Pemeriksaan Kesehatan Berkala dan Skrining TBC', 'pemeriksaan-kesehatan-skrining-tbc',
     'Klinik Pratama Lapas Subang berkolaborasi dengan Dinkes Kabupaten Subang.',
     '<p>Guna menjamin hak kesehatan warga binaan, Klinik Pratama Lapas Subang menggelar pemeriksaan kesehatan berkala.</p>',
     'berita-kesehatan.jpg', 'Klinik Pratama', 'kesehatan,tbc', 0, 980, '2025-10-18 10:15:00'],
];
foreach ($berita as $b) {
    $b[] = $userId;
    $ins->execute($b);
}

// --- halaman statis ---
$ins = $pdo->prepare('INSERT INTO pages (slug, judul, ringkasan, konten) VALUES (?,?,?,?)');
$ins->execute(['profil-sambutan', 'Sambutan Kepala Lembaga Pemasyarakatan',
    'Meneguhkan Pemasyarakatan Humanis, Bersih, dan Berorientasi Pelayanan Publik',
    '<p>Selamat datang di laman resmi Lapas Kelas IIA Subang. Portal ini kami hadirkan sebagai jendela transparansi dan saluran interaksi cepat dengan masyarakat.</p><p>Kami tidak memberi ruang terhadap pelanggaran Halinar.</p>']);
$ins->execute(['visi-misi', 'Visi & Misi Satuan Kerja', 'Landasan filosofis dan operasional',
    '<p><strong>Visi:</strong> Terwujudnya Penegakan Hukum dan Pembinaan Pemasyarakatan yang Berkeadilan, Humanis, dan Berintegritas.</p><h3>Misi</h3><ol><li>Melaksanakan program rehabilitasi rohani dan pelatihan vokasional bersertifikasi.</li><li>Menjaga stabilitas ketertiban melalui deteksi dini.</li><li>Menyelenggarakan loket kunjungan terintegrasi daring tanpa biaya.</li></ol>']);
$ins->execute(['tupoksi', 'Tugas Pokok & Rincian Fungsi', 'Berlandaskan UU No. 22 Tahun 2022',
    '<p><strong>Tugas Pokok:</strong> Melaksanakan pemasyarakatan dan perawatan tahanan serta pembinaan warga binaan.</p><h3>Rincian Fungsi</h3><ol><li>Pelayanan tahanan & narapidana.</li><li>Pembinaan narapidana & bimbingan klien.</li><li>Pengelolaan keamanan dan ketertiban.</li><li>Fasilitasi hak integrasi sosial.</li><li>Pengelolaan tata usaha & rumah tangga.</li></ol>']);
$ins->execute(['sejarah', 'Sejarah Lembaga Pemasyarakatan Subang', 'Perjalanan institusi sejak era rumah penjara',
    '<p>Institusi ini bermula sebagai rumah tahanan distrik Subang. Pada 1985 berpindah ke Jl. Veteran No. 1 Pasirkareumbi, lalu 2018 status meningkat menjadi Lapas Kelas IIA.</p>']);

// --- timeline ---
$ins = $pdo->prepare('INSERT INTO history_timeline (periode, judul, deskripsi, urutan) VALUES (?,?,?,?)');
$ins->execute(['Tahun 1948 - 1964', 'Era Rumah Penjara & Peralihan Pasca Kemerdekaan', 'Awal mula institusi difungsikan sebagai rumah tahanan distrik Subang.', 1]);
$ins->execute(['Tahun 1985', 'Relokasi ke Jl. Veteran No. 1 Pasirkareumbi', 'Perpindahan ke lokasi baru untuk memperluas kapasitas hunian.', 2]);
$ins->execute(['Tahun 2018', 'Peningkatan Kelas Menjadi Lapas Kelas IIA', 'Status organisasi ditingkatkan dari IIB menjadi IIA.', 3]);
$ins->execute(['Era Digitalisasi', 'Zona Integritas WBK & Digitalisasi Terpadu SPBE', 'Meraih predikat WBK dan mengalihkan layanan kunjungan ke sistem digital.', 4]);


// --- layanan ---
$ins = $pdo->prepare('INSERT INTO services (nama, kategori, deskripsi, ikon, link, label_jadwal, biaya, urutan) VALUES (?,?,?,?,?,?,?,?)');
$ins->execute(['Penitipan Barang & Makanan', 'Pintu Utama (P2U)', 'Penitipan barang dan makanan melalui pemeriksaan ketat P2U.', 'inventory_2', 'p2u', 'Setiap hari layanan', 'Gratis / Rp 0', 1]);
$ins->execute(['Integrasi PB, CB, CMB & Asimilasi', 'Layanan Integrasi', 'Pengusulan hak integrasi sosial WBP secara transparan melalui SDP.', 'sync_alt', 'program-integrasi.php', 'Sesuai jadwal TPP', 'Gratis / Rp 0', 2]);
$ins->execute(['Pengaduan Masyarakat & WBS', 'Pengawasan', 'Kanal pengaduan masyarakat dan whistleblowing system.', 'campaign', 'pengaduan.php', '24 jam daring', 'Gratis / Rp 0', 3]);
$ins->execute(['Konsultasi Bantuan Hukum & Litmas', 'Layanan Hukum', 'Pendampingan hukum dan penelitian kemasyarakatan bagi WBP.', 'gavel', 'pengaduan.php', 'Sesuai janji temu', 'Gratis / Rp 0', 4]);
$ins->execute(['Katalog Karya & Produk WBP', 'Kemandirian', 'Etalase hasil karya warga binaan dari program SAE.', 'storefront', 'galeri.php', 'Senin - Jumat', 'Sesuai katalog', 5]);

// --- album & galeri ---
$ins = $pdo->prepare('INSERT INTO gallery_albums (nama, slug, deskripsi, urutan) VALUES (?,?,?,?)');
$ins->execute(['Kegiatan Pembinaan', 'kegiatan-pembinaan', 'Dokumentasi pembinaan', 1]);
$ins->execute(['Layanan Publik', 'layanan-publik', 'Fasilitas layanan', 2]);
$ins->execute(['Pengamanan & Ketertiban', 'pengamanan-ketertiban', 'Kegiatan kamtib', 3]);
$ins->execute(['Video Kedinasan', 'video-kedinasan', 'Video resmi', 4]);

$ins = $pdo->prepare('INSERT INTO gallery (album_id, judul, deskripsi, tipe, file, video_url, tanggal_kegiatan, is_featured, is_active, urutan) VALUES (?,?,?,?,?,?,?,?,1,?)');
$ins->execute([2, 'Ruang Tunggu Terpadu & Kiosk Antrean', 'Fasilitas ruang tunggu kunjungan.', 'foto', 'galeri-ruang-tunggu.jpg', null, '2025-09-12', 1, 1]);
$ins->execute([1, 'Pembinaan Rohani Masjid At-Taubah', 'Pembinaan kerohanian warga binaan.', 'foto', 'galeri-rohani.jpg', null, '2025-09-18', 1, 2]);
$ins->execute([3, 'Pemeriksaan Sinar-X P2U', 'Deteksi dini barang terlarang.', 'foto', 'galeri-xray.jpg', null, '2025-09-22', 0, 3]);
$ins->execute([1, 'Upacara Hari Bakti Pemasyarakatan', 'Upacara peringatan.', 'foto', 'galeri-upacara.jpg', null, '2025-09-27', 0, 4]);
$ins->execute([1, 'Seni Tradisional Jaipong', 'Pentas seni warga binaan.', 'foto', 'galeri-jaipong.jpg', null, '2025-10-02', 0, 5]);
$ins->execute([1, 'Olahraga Bersama Petugas & WBP', 'Kegiatan olahraga bersama.', 'foto', 'galeri-olahraga.jpg', null, '2025-10-05', 0, 6]);
$ins->execute([4, 'Video Profil Lapas Subang', 'Profil resmi lembaga.', 'video', null, 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2025-08-17', 1, 7]);
$ins->execute([1, 'Dokumentasi Kegiatan di Instagram', 'Sorotan kegiatan terbaru dari akun Instagram resmi.', 'instagram', null, 'https://www.instagram.com/p/CzXyAbCdEfG/', '2025-10-25', 0, 8]);

// --- produk ---
$ins = $pdo->prepare('INSERT INTO products (nama, kategori, deskripsi, harga, satuan, gambar, kontak_wa, is_active, urutan) VALUES (?,?,?,?,?,?,?,1,?)');
$ins->execute(['Anyaman Bambu Tradisional', 'Kerajinan', 'Kerajinan anyaman bambu khas Sunda.', 75000, 'pcs', 'produk-anyaman.jpg', '628112345789', 1]);
$ins->execute(['Ukiran Kayu Khas Sunda', 'Kerajinan', 'Ukiran kayu jati motif tradisional.', 250000, 'pcs', 'produk-ukiran.jpg', '628112345789', 2]);
$ins->execute(['Bibit Tanaman & Hortikultura', 'Agribisnis', 'Bibit dari Sarana Asimilasi dan Edukasi.', 15000, 'polybag', 'produk-bibit.jpg', '628112345789', 3]);
$ins->execute(['Konveksi Seragam Kerja', 'Konveksi', 'Jahitan seragam kerja dari bengkel konveksi.', 120000, 'pcs', 'produk-konveksi.jpg', '628112345789', 4]);
$ins->execute(['Roti & Pastry Higienis', 'Kuliner', 'Produk roti dari pelatihan tata boga.', 25000, 'box', 'produk-roti.jpg', '628112345789', 5]);


// --- program integrasi ---
$ins = $pdo->prepare('INSERT INTO integration_programs (kode, nama, deskripsi, persyaratan, ikon, urutan) VALUES (?,?,?,?,?,?)');
$ins->execute(['PB', 'Pembebasan Bersyarat (PB)', 'Pembebasan setelah menjalani minimal 2/3 masa pidana.', 'Berita acara TPP|Salinan putusan|Surat jaminan|Hasil Litmas', 'assignment_turned_in', 1]);
$ins->execute(['CB', 'Cuti Bersyarat (CB)', 'Cuti bagi narapidana yang memenuhi syarat administratif.', 'Salinan putusan|Surat jaminan|Hasil Litmas|Berita acara TPP', 'event_available', 2]);
$ins->execute(['CMB', 'Cuti Menjelang Bebas (CMB)', 'Cuti bagi narapidana yang akan segera bebas.', 'Salinan putusan|Hasil Litmas|Berita acara TPP', 'hourglass_bottom', 3]);
$ins->execute(['ASIMILASI', 'Asimilasi (Rumah & Kerja Luar)', 'Pembinaan dengan membaurkan WBP ke tengah masyarakat.', 'Hasil Litmas|Rekomendasi TPP|Surat jaminan|Kontrak kerja', 'travel_explore', 4]);

// --- tahapan integrasi ---
$ins = $pdo->prepare('INSERT INTO integration_steps (urutan, judul, deskripsi, ikon, durasi) VALUES (?,?,?,?,?)');
$ins->execute([1, 'Pemberkasan Dokumen', 'Verifikasi KTP, KK, surat jaminan, dan putusan pengadilan.', 'description', '1-3 hari kerja']);
$ins->execute([2, 'Penilaian SPPN & Litmas', 'Penilaian perilaku dan penyusunan Litmas oleh Bapas.', 'fact_check', '5-10 hari kerja']);
$ins->execute([3, 'Sidang TPP Lapas', 'Sidang Tim Pengamat Pemasyarakatan.', 'groups', '1 hari kerja']);
$ins->execute([4, 'Unggah SDP & Verifikasi Kanwil', 'Pemeriksaan berkas daring oleh Kanwil Jawa Barat.', 'verified_user', '7-14 hari kerja']);
$ins->execute([5, 'Penerbitan SK Ditjenpas', 'Penerbitan SK dan penyerahan kepada WBP.', 'gavel', '5-10 hari kerja']);

// --- WBP ---
$ins = $pdo->prepare('INSERT INTO wbp (no_register, nama, nama_samaran, blok, kamar, perkara, lama_pidana, ekspirasi, predikat_sppn) VALUES (?,?,?,?,?,?,?,?,?)');
$ins->execute(['BI.142/2023', 'Contoh WBP Satu', 'C*** W*** S***', 'Bima', '04', 'Pasal 363 KUHP', '2 Tahun 6 Bulan', '2025-04-18', 'Baik']);
$ins->execute(['BI.087/2024', 'Contoh WBP Dua', 'C*** W*** D***', 'Arjuna', '02', 'Pasal 127 UU Narkotika', '4 Tahun', '2026-02-11', 'Sangat Baik']);

$ins = $pdo->prepare('INSERT INTO integration_applications (wbp_id, program_id, nomor_usulan, status, progres, tanggal_berkas, tanggal_litmas, tanggal_kanwil, catatan) VALUES (?,?,?,?,?,?,?,?,?)');
$ins->execute([1, 1, 'USL-PB-2025-0142', 'kanwil', 85, '2024-12-12', '2025-01-05', '2025-01-28', 'Menunggu penerbitan SK Ditjenpas.']);
$ins->execute([2, 3, 'USL-CMB-2025-0087', 'litmas', 40, '2025-02-01', '2025-02-14', null, 'Dalam proses penilaian SPPN.']);

// --- FAQ & kanal pengaduan ---
$ins = $pdo->prepare('INSERT INTO faqs (kategori, pertanyaan, jawaban, urutan, is_active) VALUES (?,?,?,?,1)');
$ins->execute(['kunjungan', 'Apakah pendaftaran kunjungan dikenakan biaya?', 'Tidak. Seluruh layanan kunjungan bebas biaya (Rp 0).', 1]);
$ins->execute(['kunjungan', 'Berapa jumlah maksimal pengunjung?', 'Maksimal 3 orang per sesi dengan membawa KTP asli.', 2]);
$ins->execute(['integrasi', 'Berapa lama proses pengusulan PB?', 'Rata-rata 21-30 hari kerja sejak berkas lengkap.', 3]);
$ins->execute(['pengaduan', 'Apakah identitas pelapor dirahasiakan?', 'Ya. Laporan melalui WBS dan SP4N-LAPOR! dijamin kerahasiaannya.', 4]);

$ins = $pdo->prepare('INSERT INTO complaint_channels (nama, deskripsi, url, ikon, urutan) VALUES (?,?,?,?,?)');
$ins->execute(['SP4N-LAPOR! RI', 'Kanal aspirasi dan pengaduan resmi pemerintah.', 'https://www.lapor.go.id', 'open_in_new', 1]);
$ins->execute(['WBS Kemenimipas', 'Whistleblowing System Kementerian.', 'https://kemenimipas.go.id', 'shield', 2]);
$ins->execute(['Satgas Saber Pungli Jabar', 'Satuan Tugas Sapu Bersih Pungutan Liar.', 'https://saberpungli.jabarprov.go.id', 'gavel', 3]);

// --- tautan footer ---
$ins = $pdo->prepare('INSERT INTO footer_links (grup, label, url, is_external, is_active, urutan) VALUES (?,?,?,?,1,?)');
$footerLinks = [
    ['layanan', 'Pendaftaran Kunjungan Tatap Muka', 'kunjungan', 1, 1],
    ['layanan', 'Penitipan Barang & Makanan', 'kunjungan', 1, 2],
    ['layanan', 'Pengurusan Integrasi PB / CB / CMB', 'program-integrasi.php', 0, 3],
    ['layanan', 'Whistleblowing System (WBS)', 'pengaduan.php', 0, 4],
    ['layanan', 'SP4N LAPOR! Lapas Subang', 'pengaduan.php', 0, 5],
    ['layanan', 'Lacak Pengaduan', 'lacak-pengaduan.php', 0, 6],
    ['tautan', 'Kementerian Imigrasi & Pemasyarakatan', 'https://kemenimipas.go.id', 1, 1],
    ['tautan', 'Direktorat Jenderal Pemasyarakatan', 'http://ditjenpas.go.id', 1, 2],
    ['tautan', 'Sistem Database Pemasyarakatan (SDP)', 'http://sdp.ditjenpas.go.id', 1, 3],
    ['tautan', 'Layanan Aspirasi Pengaduan SP4N LAPOR!', 'https://lapor.go.id', 1, 4],
];
foreach ($footerLinks as $fl) {
    $ins->execute($fl);
}

// --- jadwal kunjungan ---
$ins = $pdo->prepare('INSERT INTO visit_schedules (tanggal, sesi, jam_mulai, jam_selesai, kuota, is_open) VALUES (?,?,?,?,?,1)');
for ($i = 1; $i <= 14; $i++) {
    $tgl = date('Y-m-d', strtotime("+$i day"));
    if (in_array((int) date('w', strtotime($tgl)), [0, 6], true)) {
        continue;
    }
    $ins->execute([$tgl, 'pagi', '08:00:00', '10:00:00', 40]);
    $ins->execute([$tgl, 'siang', '10:00:00', '11:30:00', 40]);
}

// --- template surat & dokumen ---
$ins = $pdo->prepare('INSERT INTO letter_templates (grup, nama, deskripsi, kategori, file, ukuran, unduhan, is_active, urutan) VALUES (?,?,?,?,?,?,0,1,?)');
$templates = [
    ['surat', 'Surat Jaminan Keluarga', 'Surat pernyataan jaminan dari keluarga bermeterai untuk pengusulan integrasi.', 'umum', null, '48 KB', 1],
    ['surat', 'Surat Keterangan Usaha', 'Keterangan usaha dari kelurahan/desa untuk program asimilasi kerja luar.', 'asimilasi', null, '42 KB', 2],
    ['surat', 'Formulir Permohonan Litmas', 'Formulir permohonan penelitian kemasyarakatan ke Bapas.', 'umum', null, '56 KB', 3],
    ['surat', 'Surat Permohonan Cuti Bersyarat', 'Format permohonan CB yang diajukan WBP melalui Wali Pemasyarakatan.', 'cb', null, '38 KB', 4],
    ['surat', 'Surat Pernyataan Tidak Mengulangi Tindak Pidana', 'Pernyataan WBP untuk kelengkapan berkas PB/CB.', 'pb', null, '35 KB', 5],
    ['surat', 'Surat Keterangan Sehat', 'Format surat keterangan sehat dari fasilitas kesehatan.', 'umum', null, '30 KB', 6],
    ['dokumen', 'Panduan Alur Integrasi 2025', 'Panduan lengkap alur dan persyaratan program integrasi.', 'panduan', null, '320 KB', 7],
    ['dokumen', 'LAKIP Lapas Kelas IIA Subang', 'Laporan Akuntabilitas Kinerja Instansi Pemerintah.', 'regulasi', null, '1.2 MB', 8],
    ['dokumen', 'Standar Pelayanan Publik', 'Dokumen standar pelayanan berdasarkan SPBE.', 'regulasi', null, '480 KB', 9],
];
foreach ($templates as $t) {
    $ins->execute($t);
}

$pdo->commit();

echo "Seed SQLite selesai.\n";
echo "  Pengguna : admin / humas / operator\n";
echo "  Password : Admin#2025\n";

