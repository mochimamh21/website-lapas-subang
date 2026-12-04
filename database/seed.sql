-- =====================================================================
-- Seed data Lapas Kelas IIA Subang
-- Jalankan SETELAH schema.sql
-- Password admin default: Admin#2025  (WAJIB diganti setelah login)
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. Pengguna
-- ---------------------------------------------------------------------
INSERT INTO `users` (`nama`, `username`, `email`, `password_hash`, `role`, `is_active`) VALUES
('Administrator Lapas Subang', 'admin', 'admin@lapassubang.go.id',
 '$2y$10$2h8/6ZSKesAy/WWhCKKikuUTtC6v8ZSFT4xshHr2dMiCaphSGStYa', 'admin', 1),
('Humas Lapas Subang', 'humas', 'humas@lapassubang.go.id',
 '$2y$10$2h8/6ZSKesAy/WWhCKKikuUTtC6v8ZSFT4xshHr2dMiCaphSGStYa', 'humas', 1),
('Operator Kunjungan', 'operator', 'operator@lapassubang.go.id',
 '$2y$10$2h8/6ZSKesAy/WWhCKKikuUTtC6v8ZSFT4xshHr2dMiCaphSGStYa', 'operator', 1);

-- ---------------------------------------------------------------------
-- 2. Pengaturan situs
-- ---------------------------------------------------------------------
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'Lapas Kelas IIA Subang', 'identitas'),
('site_org', 'Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia', 'identitas'),
('site_tagline', 'Portal Resmi Lembaga Pemasyarakatan Kelas IIA Subang', 'identitas'),
('site_description', 'Portal resmi Lapas Kelas IIA Subang: layanan kunjungan daring, informasi pembinaan warga binaan, program integrasi, dan kanal pengaduan masyarakat yang transparan serta bebas pungli.', 'identitas'),
('site_badge', 'WBK / Menuju WBBM', 'identitas'),
('site_logo', NULL, 'identitas'),
('site_favicon', NULL, 'identitas'),
('site_keywords', 'lapas subang, lapas kelas iia subang, kemenimipas, pemasyarakatan, kunjungan wbp, integrasi pb cb, cuti bersyarat', 'identitas'),
('contact_address', 'Jl. Veteran No. 1, Pasirkareumbi, Kec. Subang, Kabupaten Subang, Jawa Barat 41211', 'kontak'),
('contact_phone', '(0260) 411033 / 411034', 'kontak'),
('contact_whatsapp', '0811-2345-789', 'kontak'),
('contact_email', 'lapas.subang@kemenimipas.go.id', 'kontak'),
('contact_maps', 'https://maps.google.com/?q=Lapas+Kelas+IIA+Subang', 'kontak'),
('facility_image', NULL, 'fasilitas'),
('facility_badge', 'Fasilitas Publik', 'fasilitas'),
('facility_caption', 'Ruang Tunggu Terpadu & Kiosk Antrean Kunjungan', 'fasilitas'),
('facility_subtitle', '(Kantor Wilayah Jawa Barat)', 'fasilitas'),
('facility_1_icon', 'child_care', 'fasilitas'),
('facility_1_title', 'Ruang Laktasi & Bermain', 'fasilitas'),
('facility_1_desc', 'Tersedia untuk ibu & anak', 'fasilitas'),
('facility_2_icon', 'accessible', 'fasilitas'),
('facility_2_title', 'Jalur Khusus Disabilitas', 'fasilitas'),
('facility_2_desc', 'Ramah lansia & kursi roda', 'fasilitas'),
('visit_hours', 'Senin-Kamis 08:00 - 11:30 WIB', 'kunjungan'),
('visit_max_pengunjung', '3', 'kunjungan'),
('visit_min_hari_depan', '1', 'kunjungan'),
('visit_max_hari_depan', '14', 'kunjungan'),
('footer_about', 'Satuan Kerja Pemasyarakatan berpredikat Wilayah Bebas dari Korupsi (WBK). Memberikan pelayanan pembinaan pemasyarakatan yang transparan, akuntabel, dan humanis.', 'footer'),
('footer_badge', 'Standar Pelayanan Publik SPBE & ISO 9001:2015', 'footer'),
('footer_title_layanan', 'Layanan Prioritas', 'footer'),
('footer_title_tautan', 'Tautan Resmi', 'footer'),
('footer_title_kontak', 'Alamat & Kontak', 'footer'),
('footer_copyright', 'Hak Cipta Dilindungi.', 'footer'),
('footer_note', 'Keamanan Informasi SPBE', 'footer'),
('footer_cms_label', 'Masuk CMS', 'footer'),
-- Integrasi WhatsApp (Fonnte)
('fonnte_enabled', '0', 'integrasi'),
('fonnte_token', '', 'integrasi'),
('fonnte_admin_wa', '628112345789', 'integrasi'),
-- Kontak WhatsApp langsung (wa.me)
('wa_kontak', '628112345789', 'kontak'),
('wa_kontak_label', 'Hubungi via WhatsApp', 'kontak'),
('instagram_url', '', 'kontak'),
('instagram_handle', '@lapassubang', 'kontak'),
-- Email SMTP
('mail_enabled', '0', 'email'),
('smtp_host', 'smtp.hostinger.com', 'email'),
('smtp_port', '465', 'email'),
('smtp_user', '', 'email'),
('smtp_pass', '', 'email'),
('smtp_secure', 'ssl', 'email'),
('smtp_from', '', 'email'),
('smtp_from_name', 'Lapas Kelas IIA Subang', 'email'),
('kalapas_judul', 'Membangun Pembinaan yang Humanis, Mandiri, dan Berkeadilan', 'kalapas'),
('kalapas_sambutan', 'Assalamu''alaikum Warahmatullahi Wabarakatuh, Salam Pemasyarakatan. Selamat datang di portal resmi Lembaga Pemasyarakatan Kelas IIA Subang. Melalui kehadiran portal pelayanan digital ini, kami terus berikhtiar mempertegas komitmen reformasi birokrasi dan keterbukaan informasi publik.

Fokus kami bukan semata-mata penahanan, melainkan proses reintegrasi sosial dan pembekalan keterampilan kemandirian warga binaan agar siap kembali berkarya di tengah masyarakat Subang secara terhormat.

Kami tidak memberi ruang sekecil apa pun terhadap pelanggaran Halinar (Handphone, Pungutan Liar, dan Narkotika). Seluruh layanan bebas gratifikasi, transparan, dan dapat diawasi bersama oleh masyarakat.', 'kalapas'),
('kalapas_pilar', 'Kepribadian|Kemandirian|Ketertiban', 'kalapas');

-- ---------------------------------------------------------------------
-- 3. Pejabat struktural
-- ---------------------------------------------------------------------
INSERT INTO `pejabat` (`nama`, `gelar`, `jabatan`, `eselon`, `nip`, `foto`, `pendidikan`, `kutipan`, `is_kalapas`, `urutan`) VALUES
('Nanang Kurniawan', 'Bc.I.P., S.H., M.Si.', 'Kepala Lembaga Pemasyarakatan Kelas IIA Subang', 'II', '19780512 200003 1 001', 'kalapas.jpg', 'S1 Ilmu Hukum, S2 Manajemen', 'Pemasyarakatan humanis, bersih, dan berorientasi pelayanan publik.', 1, 1),
('Rahmat Hidayat', 'S.H.', 'Kepala Kesatuan Pengamanan (Ka. KPLP)', 'IV', '19820317 200604 1 002', 'pejabat-kplp.jpg', 'S1 Ilmu Hukum', 'Deteksi dini dan sinergi aparat penegak hukum adalah kunci kamtib.', 0, 2),
('Deden Permana', 'S.Pd., M.A.', 'Kasi Bimbingan Narapidana & Anak Didik', 'IV', '19850122 200902 1 003', 'pejabat-binadik.jpg', 'S1 Pendidikan, S2 Administrasi', 'Pembinaan kepribadian menopang kemandirian warga binaan.', 0, 3),
('Sri Wahyuni', 'S.Sos.', 'Kasi Administrasi Keamanan & Ketertiban', 'IV', '19861104 201001 2 004', 'pejabat-kamtib.jpg', 'S1 Ilmu Sosial', 'Tata kelola administrasi kamtib yang tertib dan akuntabel.', 0, 4),
('Agus Setiawan', 'S.T.', 'Kasi Kegiatan Kerja (Giatja)', 'IV', '19870923 201101 1 005', 'pejabat-giatja.jpg', 'S1 Teknik', 'Keterampilan kerja membuka jalan reintegrasi sosial.', 0, 5),
('Iwan Kuswandi', 'S.E., M.M.', 'Kepala Subbagian Tata Usaha', 'IV', '19801215 200312 1 006', 'pejabat-tu.jpg', 'S1 Ekonomi, S2 Manajemen', 'Dukungan tata usaha yang cepat, tepat, dan transparan.', 0, 6),
('Hendra Gunawan', 'S.H.', 'Kasubsi Registrasi', 'V', '19890504 201203 1 007', 'pejabat-binadik.jpg', 'S1 Ilmu Hukum', 'Registrasi yang tertib adalah pintu masuk layanan yang akuntabel.', 0, 7),
('Rina Marlina', 'S.Sos.', 'Kasubsi Bimkemas', 'V', '19900318 201404 2 008', 'pejabat-kamtib.jpg', 'S1 Ilmu Sosial', 'Bimbingan kemasyarakatan menyiapkan WBP kembali ke masyarakat.', 0, 8),
('Yusuf Maulana', 'S.H.', 'Kasubsi Keamanan', 'V', '19880712 201205 1 009', 'pejabat-kplp.jpg', 'S1 Ilmu Hukum', 'Pengamanan humanis tanpa mengabaikan standar prosedur.', 0, 9),
('Dewi Kartika', 'S.A.P.', 'Kasubsi Pelaporan', 'V', '19910225 201503 2 010', 'pejabat-tu.jpg', 'S1 Administrasi Publik', 'Pelaporan yang akurat mendukung keputusan yang tepat.', 0, 10),
('Arif Rahman', 'S.T.', 'Kasubsi Bimker', 'V', '19890630 201301 1 011', 'pejabat-giatja.jpg', 'S1 Teknik', 'Keterampilan kerja membuka peluang usaha mandiri.', 0, 11),
('Siti Nurhaliza', 'S.Pd.', 'Kasubsi Sarana Kerja', 'V', '19920814 201601 2 012', 'pejabat-binadik.jpg', 'S1 Pendidikan', 'Sarana kerja yang layak menunjang produktivitas WBP.', 0, 12);

-- ---------------------------------------------------------------------
-- 4. Halaman statis
-- ---------------------------------------------------------------------
INSERT INTO `pages` (`slug`, `judul`, `ringkasan`, `konten`, `meta_title`, `meta_description`) VALUES
('profil-sambutan', 'Sambutan Kepala Lembaga Pemasyarakatan',
 'Meneguhkan Pemasyarakatan Humanis, Bersih, dan Berorientasi Pelayanan Publik',
 '<p>Assalamu''alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera, Om Swastiastu, Namo Buddhaya, Salam Kebajikan.</p>
<p>Puji dan syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa. Selamat datang di laman resmi Lembaga Pemasyarakatan Kelas IIA Subang, Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia. Portal ini kami hadirkan sebagai jendela transparansi, pertanggungjawaban publik, dan saluran interaksi cepat dengan seluruh masyarakat luas, khususnya para keluarga Warga Binaan Pemasyarakatan (WBP).</p>
<p>Sesuai dengan arahan pimpinan kementerian dan semangat Undang-Undang Nomor 22 Tahun 2022 tentang Pemasyarakatan, Lapas Kelas IIA Subang teguh memegang prinsip <strong>3 Kunci Pemasyarakatan Maju</strong> serta konsisten menerapkan prinsip <strong>Back to Basics</strong>.</p>
<p>Kami tidak memberi ruang sekecil apa pun terhadap pelanggaran <strong>Halinar</strong> (Handphone, Pungutan Liar, dan Narkotika). Setiap derap pembinaan kami dedikasikan agar warga binaan memperoleh keterampilan mandiri yang bermartabat serta kesiapan mental rohani saat kembali seutuhnya ke tengah masyarakat.</p>',
 'Sambutan Kalapas — Lapas Kelas IIA Subang',
 'Sambutan Kepala Lembaga Pemasyarakatan Kelas IIA Subang tentang pemasyarakatan humanis dan bebas pungli.'),
('visi-misi', 'Visi & Misi Satuan Kerja',
 'Landasan filosofis dan operasional Lapas Kelas IIA Subang',
 '<p><strong>Visi:</strong> Terwujudnya Penegakan Hukum dan Pembinaan Pemasyarakatan yang Berkeadilan, Humanis, dan Berintegritas Guna Membentuk Warga Binaan yang Mandiri dan Taat Hukum.</p><h3>Misi</h3><ol><li>Melaksanakan program rehabilitasi rohani, konseling psikologis, dan pelatihan vokasional bersertifikasi secara berkesinambungan.</li><li>Menjaga stabilitas ketertiban melalui deteksi dini, pengawasan cerdas, dan penegakan disiplin humanis tanpa kekerasan fisik.</li><li>Menyelenggarakan loket pendaftaran kunjungan terintegrasi daring, penitipan makanan amanah, dan pengurusan integrasi tanpa biaya.</li><li>Membangun kolaborasi solid bersama Polres Subang, Kodim 0605, Kejari Subang, Pengadilan Negeri, BNNK, dan Pemerintah Daerah.</li><li>Meningkatkan kapasitas kompetensi, kedisiplinan kode etik, dan budaya pelayanan prima seluruh aparatur.</li></ol>',
 'Visi & Misi — Lapas Kelas IIA Subang',
 'Visi dan lima misi Lapas Kelas IIA Subang dalam penyelenggaraan pembinaan pemasyarakatan.'),
('tupoksi', 'Tugas Pokok & Rincian Fungsi',
 'Berlandaskan UU No. 22 Tahun 2022 tentang Pemasyarakatan',
 '<p><strong>Tugas Pokok:</strong> Melaksanakan pemasyarakatan dan perawatan tahanan serta pembinaan warga binaan pemasyarakatan berdasarkan ketentuan peraturan perundang-undangan demi mempersiapkan mereka menjadi manusia seutuhnya yang mandiri, taat hukum, dan produktif.</p><h3>Rincian Fungsi</h3><ol><li><strong>Pelayanan Tahanan &amp; Narapidana:</strong> registrasi, administrasi penahanan, pemberian hak makanan sesuai standar gizi, perawatan kesehatan, serta layanan kunjungan keluarga.</li><li><strong>Pembinaan Narapidana &amp; Bimbingan Klien:</strong> pembinaan kepribadian dan kemandirian kerja melalui bengkel kerja produktif.</li><li><strong>Pengelolaan Keamanan dan Ketertiban:</strong> pengawasan P2U, patroli blok, inspeksi kamar hunian secara humanis, dan penjagaan menara pos 24 jam.</li><li><strong>Fasilitasi Hak Integrasi Sosial:</strong> pengusulan PB, CB, CMB, serta remisi secara daring transparan melalui SDP tanpa pungutan biaya.</li><li><strong>Pengelolaan Tata Usaha &amp; Rumah Tangga:</strong> penyusunan anggaran DIPA, pelaporan SAKTI, pengelolaan BMN, dan kehumasan.</li></ol>',
 'Tupoksi — Lapas Kelas IIA Subang',
 'Tugas pokok dan lima rincian fungsi Lapas Kelas IIA Subang.'),
('sejarah', 'Sejarah Lembaga Pemasyarakatan Subang',
 'Perjalanan institusi dari rumah penjara distrik hingga Lapas Kelas IIA',
 '<p>Institusi ini bermula sebagai rumah tahanan distrik Subang (Karesidenan Purwakarta) pada era pascakemerdekaan. Pergeseran paradigma nasional pada 1964 mengubah sistem kepenjaraan retributif menjadi sistem kepemasyarakatan restoratif.</p><p>Seiring pertumbuhan beban kerja, pada 1985 lembaga berpindah ke Jl. Veteran No. 1 Pasirkareumbi. Pada 2018 status ditingkatkan menjadi Lapas Kelas IIA, lalu dilanjutkan dengan pencapaian Zona Integritas WBK dan digitalisasi layanan berbasis SPBE.</p>',
 'Sejarah — Lapas Kelas IIA Subang',
 'Sejarah perjalanan Lembaga Pemasyarakatan Kelas IIA Subang dari rumah penjara distrik hingga WBK.');


-- ---------------------------------------------------------------------
-- 5. Timeline sejarah
-- ---------------------------------------------------------------------
INSERT INTO `history_timeline` (`periode`, `judul`, `deskripsi`, `urutan`) VALUES
('Tahun 1948 - 1964', 'Era Rumah Penjara & Peralihan Pasca Kemerdekaan',
 'Awal mula institusi difungsikan sebagai rumah tahanan distrik Subang (Karesidenan Purwakarta). Pada era Sahardjo tahun 1964 terjadi pergeseran paradigma nasional dari sistem kepenjaraan retributif menjadi sistem kepemasyarakatan restoratif.', 1),
('Tahun 1985', 'Relokasi ke Jl. Veteran No. 1 Pasirkareumbi',
 'Perpindahan ke lokasi baru di Jl. Veteran No. 1 Pasirkareumbi guna memperluas kapasitas hunian dan mendekatkan akses layanan publik kepada masyarakat Kabupaten Subang.', 2),
('Tahun 2018', 'Peningkatan Kelas Menjadi Lapas Kelas IIA Subang',
 'Berdasarkan evaluasi beban kerja, kapasitas hunian, dan kompleksitas peradilan pidana di Kabupaten Subang, status organisasi ditingkatkan dari Lapas Kelas IIB menjadi Lapas Kelas IIA. Peningkatan ini memperluas mandat pengawasan keamanan dan memperbesar alokasi pelatihan kemandirian.', 3),
('Era Digitalisasi', 'Zona Integritas WBK & Digitalisasi Terpadu SPBE',
 'Lapas Kelas IIA Subang meraih predikat Wilayah Bebas dari Korupsi (WBK) dari KemenPAN-RB. Layanan kunjungan dialihkan berbasis sistem digital, pembangunan sarana ramah disabilitas, dan pembukaan sentra manufaktur konveksi serta peternakan modern warga binaan yang terintegrasi pasar lokal Jawa Barat.', 4);

-- ---------------------------------------------------------------------
-- 6. Kategori berita
-- ---------------------------------------------------------------------
INSERT INTO `news_categories` (`nama`, `slug`, `deskripsi`, `ikon`, `warna`, `urutan`) VALUES
('Siaran Pers', 'siaran-pers', 'Rilis resmi dan pernyataan kedinasan', 'campaign', 'primary', 1),
('Pembinaan WBP', 'pembinaan-wbp', 'Kegiatan pembinaan kepribadian & kemandirian', 'handshake', 'secondary', 2),
('Sidak & Pengamanan', 'sidak-pengamanan', 'Deteksi dini dan penegakan ketertiban', 'security', 'danger', 3),
('Layanan Kunjungan', 'layanan-kunjungan', 'Informasi layanan publik dan kunjungan', 'family_restroom', 'success', 4),
('Prestasi Lembaga', 'prestasi-lembaga', 'Penghargaan dan capaian kinerja', 'workspace_premium', 'gold', 5);

-- ---------------------------------------------------------------------
-- 7. Kanal pengaduan eksternal
-- ---------------------------------------------------------------------
INSERT INTO `complaint_channels` (`nama`, `deskripsi`, `url`, `ikon`, `urutan`) VALUES
('SP4N-LAPOR! RI', 'Kanal aspirasi dan pengaduan resmi pemerintah Republik Indonesia.', 'https://www.lapor.go.id', 'open_in_new', 1),
('WBS Kemenimipas', 'Whistleblowing System Kementerian Imigrasi dan Pemasyarakatan.', 'https://kemenimipas.go.id', 'shield', 2),
('Satgas Saber Pungli Jabar', 'Satuan Tugas Sapu Bersih Pungutan Liar Provinsi Jawa Barat.', 'https://saberpungli.jabarprov.go.id', 'gavel', 3);

-- ---------------------------------------------------------------------
-- 7b. Tautan footer (dapat diedit dari CMS)
-- ---------------------------------------------------------------------
INSERT INTO `footer_links` (`grup`, `label`, `url`, `is_external`, `is_active`, `urutan`) VALUES
('layanan', 'Pendaftaran Kunjungan Tatap Muka', 'kunjungan', 1, 1, 1),
('layanan', 'Penitipan Barang & Makanan', 'kunjungan', 1, 1, 2),
('layanan', 'Pengurusan Integrasi PB / CB / CMB', 'program-integrasi.php', 0, 1, 3),
('layanan', 'Whistleblowing System (WBS)', 'pengaduan.php', 0, 1, 4),
('layanan', 'SP4N LAPOR! Lapas Subang', 'pengaduan.php', 0, 1, 5),
('layanan', 'Lacak Pengaduan', 'lacak-pengaduan.php', 0, 1, 6),
('tautan', 'Kementerian Imigrasi & Pemasyarakatan', 'https://kemenimipas.go.id', 1, 1, 1),
('tautan', 'Direktorat Jenderal Pemasyarakatan', 'http://ditjenpas.go.id', 1, 1, 2),
('tautan', 'Sistem Database Pemasyarakatan (SDP)', 'http://sdp.ditjenpas.go.id', 1, 1, 3),
('tautan', 'Layanan Aspirasi Pengaduan SP4N LAPOR!', 'https://lapor.go.id', 1, 1, 4);


-- ---------------------------------------------------------------------
-- 8. Program integrasi
-- ---------------------------------------------------------------------
INSERT INTO `integration_programs` (`kode`, `nama`, `deskripsi`, `persyaratan`, `ikon`, `urutan`) VALUES
('PB', 'Pembebasan Bersyarat (PB)',
 'Pembebasan narapidana setelah menjalani minimal 2/3 masa pidana dengan syarat dan pengawasan Balai Pemasyarakatan.',
 'Berita acara sidang TPP|Salinan putusan pengadilan|Surat jaminan keluarga bermeterai|Hasil Litmas Bapas|Bukti telah menjalani 2/3 masa pidana',
 'assignment_turned_in', 1),
('CB', 'Cuti Bersyarat (CB)',
 'Pemberian cuti kepada narapidana yang telah memenuhi syarat administratif dan substantif untuk kembali sementara waktu ke masyarakat.',
 'Salinan putusan pengadilan|Surat jaminan keluarga|Hasil Litmas Bapas|Berita acara sidang TPP|Kelengkapan administrasi registrasi',
 'event_available', 2),
('CMB', 'Cuti Menjelang Bebas (CMB)',
 'Cuti yang diberikan kepada narapidana yang telah menjalani minimal 2/3 masa pidana dan akan segera bebas.',
 'Salinan putusan pengadilan|Hasil Litmas Bapas|Berita acara sidang TPP|Surat keterangan kesehatan',
 'hourglass_bottom', 3),
('ASIMILASI', 'Asimilasi (Rumah & Kerja Luar)',
 'Proses pembinaan narapidana dengan membaurkan mereka ke tengah masyarakat melalui pendidikan, pekerjaan, atau kegiatan sosial.',
 'Hasil Litmas Bapas|Rekomendasi sidang TPP|Surat jaminan penjamin|Surat keterangan sehat|Kontrak kerja atau surat keterangan usaha',
 'travel_explore', 4);

-- ---------------------------------------------------------------------
-- 9. Tahapan prosedur integrasi
-- ---------------------------------------------------------------------
INSERT INTO `integration_steps` (`urutan`, `judul`, `deskripsi`, `ikon`, `durasi`) VALUES
(1, 'Pemberkasan Dokumen', 'Verifikasi KTP, KK, surat jaminan keluarga bermeterai, dan salinan putusan pengadilan.', 'description', '1-3 hari kerja'),
(2, 'Penilaian SPPN & Litmas', 'Penilaian perilaku oleh Wali Pemasyarakatan serta penyusunan Litmas oleh Bapas.', 'fact_check', '5-10 hari kerja'),
(3, 'Sidang TPP Lapas', 'Sidang Tim Pengamat Pemasyarakatan untuk memutuskan kelayakan usulan.', 'groups', '1 hari kerja'),
(4, 'Unggah SDP & Verifikasi Kanwil', 'Pemeriksaan kelayakan berkas secara daring melalui SDP oleh Kantor Wilayah Jawa Barat.', 'verified_user', '7-14 hari kerja'),
(5, 'Penerbitan SK Ditjenpas', 'Penerbitan Surat Keputusan Direktur Jenderal Pemasyarakatan dan penyerahan kepada WBP.', 'gavel', '5-10 hari kerja');

-- ---------------------------------------------------------------------
-- 10. Template surat & dokumen unduhan publik
-- ---------------------------------------------------------------------
INSERT INTO `letter_templates` (`grup`, `nama`, `deskripsi`, `kategori`, `file`, `ukuran`, `unduhan`, `is_active`, `urutan`) VALUES
('surat', 'Surat Jaminan Keluarga', 'Surat pernyataan jaminan dari keluarga bermeterai untuk pengusulan integrasi.', 'umum', NULL, '48 KB', 0, 1, 1),
('surat', 'Surat Keterangan Usaha', 'Keterangan usaha dari kelurahan/desa untuk program asimilasi kerja luar.', 'asimilasi', NULL, '42 KB', 0, 1, 2),
('surat', 'Formulir Permohonan Litmas', 'Formulir permohonan penelitian kemasyarakatan ke Bapas.', 'umum', NULL, '56 KB', 0, 1, 3),
('surat', 'Surat Permohonan Cuti Bersyarat', 'Format permohonan CB yang diajukan WBP melalui Wali Pemasyarakatan.', 'cb', NULL, '38 KB', 0, 1, 4),
('surat', 'Surat Pernyataan Tidak Mengulangi Tindak Pidana', 'Pernyataan WBP untuk kelengkapan berkas PB/CB.', 'pb', NULL, '35 KB', 0, 1, 5),
('surat', 'Surat Keterangan Sehat', 'Format surat keterangan sehat dari fasilitas kesehatan.', 'umum', NULL, '30 KB', 0, 1, 6),
('dokumen', 'Panduan Alur Integrasi 2025', 'Panduan lengkap alur dan persyaratan program integrasi.', 'panduan', NULL, '320 KB', 0, 1, 7),
('dokumen', 'LAKIP Lapas Kelas IIA Subang', 'Laporan Akuntabilitas Kinerja Instansi Pemerintah.', 'regulasi', NULL, '1.2 MB', 0, 1, 8),
('dokumen', 'Standar Pelayanan Publik', 'Dokumen standar pelayanan berdasarkan SPBE.', 'regulasi', NULL, '480 KB', 0, 1, 9);

-- ---------------------------------------------------------------------
-- 11. Layanan publik (beranda)
-- Catatan: layanan kunjungan dikelola di subdomain kunjungan.lpsubang.com
-- ---------------------------------------------------------------------
INSERT INTO `services` (`nama`, `kategori`, `deskripsi`, `ikon`, `link`, `label_jadwal`, `biaya`, `urutan`) VALUES
('Penitipan Barang & Makanan', 'Pintu Utama (P2U)', 'Penitipan barang dan makanan bagi warga binaan melalui pemeriksaan ketat P2U sesuai standar keamanan dan higienitas.', 'inventory_2', 'p2u', 'Setiap hari layanan', 'Gratis / Rp 0', 1),
('Integrasi PB, CB, CMB & Asimilasi', 'Layanan Integrasi', 'Pengusulan hak integrasi sosial WBP secara transparan melalui SDP tanpa biaya dan tanpa perantara.', 'sync_alt', 'program-integrasi.php', 'Sesuai jadwal sidang TPP', 'Gratis / Rp 0', 2),
('Pengaduan Masyarakat & WBS', 'Pengawasan', 'Kanal pengaduan masyarakat, whistleblowing system, dan pelaporan indikasi pungli yang dijamin kerahasiaannya.', 'campaign', 'pengaduan.php', '24 jam daring', 'Gratis / Rp 0', 3),
('Konsultasi Bantuan Hukum & Litmas', 'Layanan Hukum', 'Pendampingan hukum dan penelitian kemasyarakatan bagi warga binaan bekerja sama dengan Bapas dan organisasi bantuan hukum.', 'gavel', 'pengaduan.php', 'Sesuai janji temu', 'Gratis / Rp 0', 4),
('Katalog Karya & Produk WBP', 'Kemandirian', 'Etalase hasil karya warga binaan dari program Sarana Asimilasi dan Edukasi (SAE) yang siap dipasarkan.', 'storefront', 'galeri.php', 'Senin - Jumat', 'Sesuai katalog', 5);

-- ---------------------------------------------------------------------
-- 12. Album galeri
-- ---------------------------------------------------------------------
INSERT INTO `gallery_albums` (`nama`, `slug`, `deskripsi`, `urutan`) VALUES
('Kegiatan Pembinaan', 'kegiatan-pembinaan', 'Dokumentasi pembinaan kepribadian dan kemandirian', 1),
('Layanan Publik', 'layanan-publik', 'Fasilitas dan layanan bagi masyarakat', 2),
('Pengamanan & Ketertiban', 'pengamanan-ketertiban', 'Kegiatan deteksi dini dan penegakan ketertiban', 3),
('Video Kedinasan', 'video-kedinasan', 'Video profil dan edukasi resmi', 4);


-- ---------------------------------------------------------------------
-- 13. Galeri foto & video
-- ---------------------------------------------------------------------
INSERT INTO `gallery` (`album_id`, `judul`, `deskripsi`, `tipe`, `file`, `tanggal_kegiatan`, `is_featured`, `urutan`) VALUES
(2, 'Ruang Tunggu Terpadu & Kiosk Antrean', 'Fasilitas ruang tunggu kunjungan dengan kiosk antrean digital.', 'foto', 'galeri-ruang-tunggu.jpg', '2025-09-12', 1, 1),
(1, 'Pembinaan Rohani Islam Masjid At-Taubah', 'Kegiatan pembinaan kerohanian warga binaan.', 'foto', 'galeri-rohani.jpg', '2025-09-18', 1, 2),
(3, 'Pemeriksaan Sinar-X P2U', 'Deteksi dini barang terlarang di pintu utama.', 'foto', 'galeri-xray.jpg', '2025-09-22', 0, 3),
(1, 'Upacara Hari Bakti Pemasyarakatan', 'Upacara peringatan Hari Bakti Pemasyarakatan.', 'foto', 'galeri-upacara.jpg', '2025-09-27', 0, 4),
(1, 'Seni Tradisional Jaipong & Musik', 'Pentas seni tradisional warga binaan.', 'foto', 'galeri-jaipong.jpg', '2025-10-02', 0, 5),
(1, 'Olahraga Bersama Petugas & WBP', 'Kegiatan olahraga bersama untuk kebugaran.', 'foto', 'galeri-olahraga.jpg', '2025-10-05', 0, 6),
(1, 'Pelatihan Barista & Kopi Binaan', 'Pelatihan keterampilan barista bagi WBP.', 'foto', 'galeri-barista.jpg', '2025-10-09', 1, 7),
(1, 'Penyerahan SK Pembebasan Bersyarat', 'Penyerahan SK PB kepada warga binaan.', 'foto', 'galeri-skbebas.jpg', '2025-10-14', 0, 8),
(3, 'Supervisi Inspektorat Jenderal', 'Kunjungan supervisi Inspektorat Jenderal Kemenimipas.', 'foto', 'galeri-supervisi.jpg', '2025-10-20', 0, 9),
(2, 'Ruang PTSP & Loket Pengaduan', 'Loket pelayanan terpadu satu pintu.', 'foto', 'galeri-ruang-tunggu.jpg', '2025-10-22', 0, 10);

INSERT INTO `gallery` (`album_id`, `judul`, `deskripsi`, `tipe`, `video_url`, `tanggal_kegiatan`, `is_featured`, `urutan`) VALUES
(4, 'Video Profil Lapas Kelas IIA Subang', 'Profil resmi lembaga dan fasilitas pembinaan.', 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2025-08-17', 1, 11),
(4, 'Tutorial Pendaftaran Kunjungan Online', 'Panduan langkah demi langkah pendaftaran kunjungan melalui SDP.', 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2025-09-01', 1, 12),
(1, 'Dokumentasi Kegiatan di Instagram', 'Sorotan kegiatan terbaru dari akun Instagram resmi Lapas Subang.', 'instagram', 'https://www.instagram.com/p/CzXyAbCdEfG/', '2025-10-25', 0, 13);

-- ---------------------------------------------------------------------
-- 14. Produk SAE / karya WBP
-- ---------------------------------------------------------------------
INSERT INTO `products` (`nama`, `kategori`, `deskripsi`, `harga`, `satuan`, `gambar`, `kontak_wa`, `urutan`) VALUES
('Anyaman Bambu Tradisional', 'Kerajinan', 'Kerajinan anyaman bambu khas Sunda hasil pembinaan kemandirian WBP.', 75000, 'pcs', 'produk-anyaman.jpg', '628112345789', 1),
('Ukiran Kayu Khas Sunda', 'Kerajinan', 'Ukiran kayu jati dengan motif tradisional Sunda.', 250000, 'pcs', 'produk-ukiran.jpg', '628112345789', 2),
('Bibit Tanaman & Hortikultura', 'Agribisnis', 'Bibit sayuran dan tanaman hias dari Sarana Asimilasi dan Edukasi.', 15000, 'polybag', 'produk-bibit.jpg', '628112345789', 3),
('Konveksi Seragam Kerja', 'Konveksi', 'Jahitan seragam kerja dan pakaian pesanan dari bengkel konveksi WBP.', 120000, 'pcs', 'produk-konveksi.jpg', '628112345789', 4),
('Roti & Pastry Higienis', 'Kuliner', 'Produk roti dan pastry higienis dari pelatihan tata boga WBP.', 25000, 'box', 'produk-roti.jpg', '628112345789', 5);

-- ---------------------------------------------------------------------
-- 15. WBP & usulan integrasi (data contoh tracker)
-- ---------------------------------------------------------------------
INSERT INTO `wbp` (`no_register`, `nama`, `nama_samaran`, `blok`, `kamar`, `perkara`, `lama_pidana`, `ekspirasi`, `predikat_sppn`) VALUES
('BI.142/2023', 'Contoh WBP Satu', 'C*** W*** S***', 'Bima', '04', 'Pasal 363 KUHP (Pidum)', '2 Tahun 6 Bulan', '2025-04-18', 'Baik'),
('BI.087/2024', 'Contoh WBP Dua', 'C*** W*** D***', 'Arjuna', '02', 'Pasal 127 UU Narkotika', '4 Tahun', '2026-02-11', 'Sangat Baik'),
('BI.210/2022', 'Contoh WBP Tiga', 'C*** W*** T***', 'Bima', '07', 'Pasal 372 KUHP (Pidum)', '3 Tahun', '2025-06-30', 'Baik');

INSERT INTO `integration_applications` (`wbp_id`, `program_id`, `nomor_usulan`, `status`, `progres`, `tanggal_berkas`, `tanggal_litmas`, `tanggal_kanwil`, `catatan`) VALUES
(1, 1, 'USL-PB-2025-0142', 'kanwil', 85, '2024-12-12', '2025-01-05', '2025-01-28', 'Menunggu penerbitan SK Ditjenpas.'),
(2, 3, 'USL-CMB-2025-0087', 'litmas', 40, '2025-02-01', '2025-02-14', NULL, 'Dalam proses penilaian SPPN.'),
(3, 2, 'USL-CB-2025-0210', 'sk', 100, '2024-11-20', '2024-12-02', '2024-12-20', 'SK telah diterbitkan.');

-- ---------------------------------------------------------------------
-- 16. FAQ
-- ---------------------------------------------------------------------
INSERT INTO `faqs` (`kategori`, `pertanyaan`, `jawaban`, `urutan`) VALUES
('kunjungan', 'Apakah pendaftaran kunjungan dikenakan biaya?', 'Tidak. Seluruh layanan kunjungan dan pengurusan integrasi di Lapas Kelas IIA Subang bebas biaya (Rp 0). Laporkan jika ada pihak yang meminta pembayaran.', 1),
('kunjungan', 'Berapa jumlah maksimal pengunjung per kunjungan?', 'Maksimal 3 orang per sesi kunjungan dengan membawa KTP asli dan Kartu Keluarga.', 2),
('integrasi', 'Berapa lama proses pengusulan Pembebasan Bersyarat?', 'Rata-rata 21–30 hari kerja sejak berkas dinyatakan lengkap, bergantung pada verifikasi Kanwil dan penerbitan SK Ditjenpas.', 3),
('integrasi', 'Apakah bisa mengurus integrasi tanpa perantara?', 'Bisa. Seluruh proses dilakukan langsung oleh WBP melalui Wali Pemasyarakatan dan dapat dipantau mandiri melalui fitur lacak status di situs ini.', 4),
('pengaduan', 'Apakah identitas pelapor dirahasiakan?', 'Ya. Laporan melalui kanal WBS dan SP4N-LAPOR! dijamin kerahasiaannya sesuai ketentuan perlindungan pelapor.', 5);


-- ---------------------------------------------------------------------
-- 17. Berita
-- ---------------------------------------------------------------------
INSERT INTO `news` (`category_id`, `judul`, `slug`, `ringkasan`, `konten`, `gambar`, `penulis`, `tags`, `status`, `is_featured`, `views`, `published_at`, `created_by`) VALUES
(3, 'Razia Gabungan Kamar Hunian Tegakkan Zero Halinar di Lapas Subang', 'razia-gabungan-zero-halinar',
 'Jajaran Lapas Kelas IIA Subang bersama Polres Subang dan Kodim 0605 menggelar razia penggeledahan blok kamar hunian secara serentak.',
 '<p>Dalam rangka mewujudkan Lapas yang bersih dan tertib, jajaran Lapas Kelas IIA Subang bersama Polres Subang dan Kodim 0605 menggelar razia penggeledahan blok kamar hunian secara serentak.</p><p>Kegiatan ini merupakan implementasi 3 Kunci Pemasyarakatan Maju, khususnya deteksi dini gangguan kamtib dan pemberantasan peredaran gelap narkoba.</p>',
 'berita-razia.jpg', 'Humas Lapas Subang', 'zerohalinar,kamtib,razia', 'published', 1, 2400, '2025-10-24 09:00:00', 2),
(2, 'Pelatihan Manufaktur dan Pertanian Warga Binaan Raih Sertifikasi BNSP', 'pelatihan-manufaktur-sertifikasi-bnsp',
 'Sebanyak 40 Warga Binaan resmi menyandang sertifikat keahlian kerja BNSP setelah menyelesaikan uji kompetensi perkayuan mebel dan budidaya melon hidroponik.',
 '<p>Sebanyak 40 Warga Binaan Pemasyarakatan resmi menyandang sertifikat keahlian kerja BNSP setelah menyelesaikan uji kompetensi perkayuan mebel dan budidaya melon hidroponik.</p><p>Program ini merupakan bagian dari pembinaan kemandirian yang berorientasi pada kesiapan kerja setelah bebas.</p>',
 'berita-pelatihan.jpg', 'Bimker Subang', 'bnsp,pelatihan,kemandirian', 'published', 0, 1850, '2025-10-21 08:30:00', 2),
(4, 'Pemeriksaan Kesehatan Berkala dan Skrining TBC Warga Binaan', 'pemeriksaan-kesehatan-skrining-tbc',
 'Klinik Pratama Lapas Subang berkolaborasi dengan Dinas Kesehatan Kabupaten Subang menggelar pemeriksaan kesehatan berkala.',
 '<p>Guna menjamin hak kesehatan para narapidana dan tahanan, Klinik Pratama Lapas Subang berkolaborasi dengan tenaga medis Dinas Kesehatan Kabupaten Subang menggelar pemeriksaan kesehatan berkala dan skrining TBC.</p>',
 'berita-kesehatan.jpg', 'Klinik Pratama Lapas', 'kesehatan,tbc,layanan', 'published', 0, 980, '2025-10-18 10:15:00', 2),
(3, 'Sidak Gabungan Blok Hunian dan Skrining Tes Urine Berkala', 'sidak-gabungan-skrining-urine',
 'Guna mewujudkan Zero Halinar, jajaran Kamtib menggelar sidak gabungan blok hunian serta skrining tes urine berkala.',
 '<p>Guna mewujudkan Zero Halinar (HP, Pungli, Narkoba), jajaran Kamtib menggelar sidak gabungan blok hunian serta skrining tes urine berkala bagi warga binaan.</p>',
 'galeri-xray.jpg', 'Kamtib Lapas Subang', 'sidak,zerohalinar,tes-urine', 'published', 0, 1420, '2025-10-16 07:45:00', 2),
(1, 'Kalapas Subang Terima Kunjungan Kerja Kepala Kejaksaan Negeri Subang', 'kunjungan-kerja-kejari-subang',
 'Pertemuan formal mempererat koordinasi penanganan tahanan titipan, eksekusi berkas putusan, dan transparansi administrasi peradilan pidana terpadu.',
 '<p>Pertemuan formal antara Kalapas Subang dan Kepala Kejaksaan Negeri Subang mempererat koordinasi penanganan tahanan titipan, eksekusi berkas putusan, serta transparansi administrasi peradilan pidana terpadu.</p>',
 'galeri-supervisi.jpg', 'Humas Lapas Subang', 'kejari,sinergi,aparatur', 'published', 0, 760, '2025-10-12 13:20:00', 2),
(2, 'Hari Pengayoman: Baksos dan Donor Darah untuk Warga Sekitar', 'hari-pengayoman-baksos-donor-darah',
 'Sebagai wujud kepedulian kemanusiaan, ratusan kantong darah disalurkan ke PMI Subang disertai pembagian paket sembako bagi masyarakat pra-sejahtera.',
 '<p>Sebagai wujud kepedulian kemanusiaan, ratusan kantong darah disalurkan ke PMI Subang disertai pembagian paket sembako bagi masyarakat pra-sejahtera dalam rangkaian peringatan Hari Pengayoman.</p>',
 'galeri-upacara.jpg', 'Humas Lapas Subang', 'baksos,donor-darah,pengayoman', 'published', 0, 1120, '2025-10-08 09:30:00', 2),
(4, 'Fasilitas Jalur Disabilitas dan Ruang Laktasi Lolos Verifikasi Kemenimipas', 'fasilitas-ramah-ham-lolos-verifikasi',
 'Peningkatan sarana ramah kelompok rentan menuai nilai sempurna dalam evaluasi pemenuhan standar layanan publik berbasis HAM.',
 '<p>Peningkatan sarana ramah kelompok rentan berupa jalur disabilitas, guiding block, dan ruang laktasi menuai nilai sempurna dalam evaluasi pemenuhan standar layanan publik berbasis HAM Direktorat Jenderal.</p>',
 'galeri-ruang-tunggu.jpg', 'Humas Lapas Subang', 'ham,disabilitas,layanan', 'published', 0, 640, '2025-10-04 11:00:00', 2),
(1, 'Sosialisasi Hak Integrasi PB/CB Terbuka Tanpa Pungutan Biaya', 'sosialisasi-hak-integrasi-tanpa-pungli',
 'Keluarga warga binaan diimbau tidak mempercayai calo; seluruh kepengurusan Pembebasan Bersyarat terintegrasi SDP dan gratis 100%.',
 '<p>Keluarga warga binaan diimbau tidak mempercayai calo. Seluruh kepengurusan Pembebasan Bersyarat dan Cuti Bersyarat terintegrasi SDP dan gratis 100%.</p>',
 'galeri-skbebas.jpg', 'Humas Lapas Subang', 'integrasi,pb,cb,zeropungli', 'published', 0, 890, '2025-09-30 08:00:00', 2),
(2, 'Panen Raya Sayuran Hidroponik di Sarana Asimilasi dan Edukasi', 'panen-raya-hidroponik-sae',
 'Puluhan kilogram pakcoy dan selada segar dipanen dari instalasi hidroponik ramah lingkungan, siap didistribusikan ke pasar lokal Subang.',
 '<p>Puluhan kilogram pakcoy dan selada segar dipanen dari instalasi hidroponik ramah lingkungan di Sarana Asimilasi dan Edukasi (SAE) Lapas Kelas IIA Subang, siap didistribusikan ke pasar lokal.</p>',
 'produk-bibit.jpg', 'Giatja Subang', 'sae,hidroponik,panen', 'published', 0, 1310, '2025-09-26 07:30:00', 2);


-- ---------------------------------------------------------------------
-- 18. Jadwal kunjungan (14 hari ke depan, 2 sesi per hari kerja)
-- ---------------------------------------------------------------------
INSERT INTO `visit_schedules` (`tanggal`, `sesi`, `jam_mulai`, `jam_selesai`, `kuota`, `is_open`)
SELECT d.tanggal,
       s.sesi,
       IF(s.sesi = 'pagi', '08:00:00', '10:00:00'),
       IF(s.sesi = 'pagi', '10:00:00', '11:30:00'),
       40,
       1
FROM (
    SELECT DATE_ADD(CURDATE(), INTERVAL n DAY) AS tanggal
    FROM (
        SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5
        UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL SELECT 10
        UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL SELECT 13 UNION ALL SELECT 14
    ) AS seq
    WHERE DAYOFWEEK(DATE_ADD(CURDATE(), INTERVAL n DAY)) NOT IN (1, 6, 7)
) AS d
CROSS JOIN (SELECT 'pagi' AS sesi UNION ALL SELECT 'siang') AS s;
