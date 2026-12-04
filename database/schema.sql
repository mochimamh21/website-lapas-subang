-- =====================================================================
-- Lapas Kelas IIA Subang - Skema Database
-- Target: MySQL 5.7+ / MariaDB 10.3+ (Hostinger shared hosting)
-- Charset: utf8mb4
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. Pengaturan situs (key-value)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` TEXT NULL,
  `setting_group` VARCHAR(40) NOT NULL DEFAULT 'umum',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_setting_key` (`setting_key`),
  KEY `idx_setting_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Pengguna CMS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(120) NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','operator','humas') NOT NULL DEFAULT 'operator',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Log aktivitas CMS (audit trail)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL,
  `aksi` VARCHAR(80) NOT NULL,
  `modul` VARCHAR(60) NOT NULL,
  `ref_id` INT UNSIGNED NULL,
  `keterangan` VARCHAR(255) NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_modul` (`modul`, `created_at`),
  KEY `idx_log_user` (`user_id`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. Pejabat struktural
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pejabat`;
CREATE TABLE `pejabat` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `gelar` VARCHAR(80) NULL,
  `jabatan` VARCHAR(120) NOT NULL,
  `eselon` ENUM('II','III','IV','V') NOT NULL DEFAULT 'IV',
  `nip` VARCHAR(40) NULL,
  `foto` VARCHAR(255) NULL,
  `pendidikan` VARCHAR(120) NULL,
  `kutipan` VARCHAR(255) NULL,
  `is_kalapas` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pejabat_urutan` (`urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. Halaman statis (visi-misi, sejarah, tupoksi, sambutan)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pages`;
CREATE TABLE `pages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(80) NOT NULL,
  `judul` VARCHAR(160) NOT NULL,
  `ringkasan` VARCHAR(255) NULL,
  `konten` LONGTEXT NULL,
  `meta_title` VARCHAR(160) NULL,
  `meta_description` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_page_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------------------
-- 6. Kategori berita & berita
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `news_categories`;
CREATE TABLE `news_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `deskripsi` VARCHAR(255) NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'newspaper',
  `warna` VARCHAR(30) NOT NULL DEFAULT 'primary',
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kategori_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `ringkasan` VARCHAR(500) NULL,
  `konten` LONGTEXT NULL,
  `gambar` VARCHAR(255) NULL,
  `penulis` VARCHAR(100) NOT NULL DEFAULT 'Humas Lapas Subang',
  `tags` VARCHAR(255) NULL,
  `status` ENUM('draft','review','published') NOT NULL DEFAULT 'draft',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `meta_title` VARCHAR(160) NULL,
  `meta_description` VARCHAR(255) NULL,
  `published_at` DATETIME NULL,
  `created_by` INT UNSIGNED NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_news_slug` (`slug`),
  KEY `idx_news_status` (`status`, `published_at`),
  KEY `idx_news_category` (`category_id`),
  CONSTRAINT `fk_news_category` FOREIGN KEY (`category_id`) REFERENCES `news_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_news_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. Galeri media (foto & video) + album
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery_albums`;
CREATE TABLE `gallery_albums` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `deskripsi` VARCHAR(255) NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_album_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `album_id` INT UNSIGNED NULL,
  `judul` VARCHAR(160) NOT NULL,
  `deskripsi` VARCHAR(500) NULL,
  `tipe` ENUM('foto','video','instagram') NOT NULL DEFAULT 'foto',
  `file` VARCHAR(255) NULL,
  `video_url` VARCHAR(255) NULL,
  `thumb` VARCHAR(255) NULL,
  `tanggal_kegiatan` DATE NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_tipe` (`tipe`, `is_active`),
  CONSTRAINT `fk_gallery_album` FOREIGN KEY (`album_id`) REFERENCES `gallery_albums` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. Katalog produk SAE / karya WBP
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(140) NOT NULL,
  `kategori` VARCHAR(80) NULL,
  `deskripsi` TEXT NULL,
  `harga` DECIMAL(12,2) NULL,
  `satuan` VARCHAR(30) NOT NULL DEFAULT 'pcs',
  `gambar` VARCHAR(255) NULL,
  `kontak_wa` VARCHAR(30) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. Layanan publik (kartu layanan beranda)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(140) NOT NULL,
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'Layanan Utama',
  `deskripsi` VARCHAR(400) NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'verified',
  `link` VARCHAR(160) NULL,
  `label_jadwal` VARCHAR(80) NULL,
  `biaya` VARCHAR(40) NOT NULL DEFAULT 'Gratis / Rp 0',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. Program integrasi (PB / CB / CMB / Asimilasi)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `integration_programs`;
CREATE TABLE `integration_programs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` ENUM('PB','CB','CMB','ASIMILASI') NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `deskripsi` TEXT NULL,
  `persyaratan` TEXT NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'assignment_turned_in',
  `urutan` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_program_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tahapan prosedur integrasi
DROP TABLE IF EXISTS `integration_steps`;
CREATE TABLE `integration_steps` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `urutan` INT NOT NULL DEFAULT 0,
  `judul` VARCHAR(140) NOT NULL,
  `deskripsi` VARCHAR(400) NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'looks_one',
  `durasi` VARCHAR(60) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Template & dokumen unduhan publik (surat, panduan, regulasi)
DROP TABLE IF EXISTS `letter_templates`;
CREATE TABLE `letter_templates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `grup` VARCHAR(20) NOT NULL DEFAULT 'surat',
  `nama` VARCHAR(160) NOT NULL,
  `deskripsi` VARCHAR(300) NULL,
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'umum',
  `file` VARCHAR(255) NULL,
  `ukuran` VARCHAR(30) NULL,
  `unduhan` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_template_grup` (`grup`, `kategori`, `urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. WBP & usulan integrasi (untuk tracker publik)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `wbp`;
CREATE TABLE `wbp` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_register` VARCHAR(40) NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `nama_samaran` VARCHAR(60) NULL,
  `blok` VARCHAR(60) NULL,
  `kamar` VARCHAR(20) NULL,
  `perkara` VARCHAR(180) NULL,
  `lama_pidana` VARCHAR(60) NULL,
  `ekspirasi` DATE NULL,
  `predikat_sppn` VARCHAR(60) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wbp_register` (`no_register`),
  KEY `idx_wbp_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `integration_applications`;
CREATE TABLE `integration_applications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wbp_id` INT UNSIGNED NOT NULL,
  `program_id` INT UNSIGNED NOT NULL,
  `nomor_usulan` VARCHAR(40) NULL,
  `status` ENUM('berkas','litmas','kanwil','sk','ditolak') NOT NULL DEFAULT 'berkas',
  `progres` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `tanggal_berkas` DATE NULL,
  `tanggal_litmas` DATE NULL,
  `tanggal_kanwil` DATE NULL,
  `tanggal_sk` DATE NULL,
  `catatan` VARCHAR(255) NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_app_wbp` (`wbp_id`),
  CONSTRAINT `fk_app_wbp` FOREIGN KEY (`wbp_id`) REFERENCES `wbp` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_program` FOREIGN KEY (`program_id`) REFERENCES `integration_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. Kuota & jadwal kunjungan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `visit_schedules`;
CREATE TABLE `visit_schedules` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tanggal` DATE NOT NULL,
  `sesi` ENUM('pagi','siang') NOT NULL DEFAULT 'pagi',
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `kuota` INT UNSIGNED NOT NULL DEFAULT 40,
  `is_open` TINYINT(1) NOT NULL DEFAULT 1,
  `keterangan` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_jadwal` (`tanggal`, `sesi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. Pendaftaran kunjungan + tiket QR
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `visits`;
CREATE TABLE `visits` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(30) NOT NULL,
  `schedule_id` INT UNSIGNED NOT NULL,
  `nama_pengunjung` VARCHAR(120) NOT NULL,
  `nik` VARCHAR(16) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `email` VARCHAR(120) NULL,
  `alamat` VARCHAR(255) NULL,
  `hubungan` VARCHAR(50) NOT NULL,
  `nama_wbp` VARCHAR(120) NOT NULL,
  `no_register_wbp` VARCHAR(40) NULL,
  `jumlah_pengunjung` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `file_ktp` VARCHAR(255) NULL,
  `file_kk` VARCHAR(255) NULL,
  `file_sehat` VARCHAR(255) NULL,
  `catatan` VARCHAR(255) NULL,
  `status` ENUM('pending','approved','rejected','checked_in','done') NOT NULL DEFAULT 'pending',
  `alasan_penolakan` VARCHAR(255) NULL,
  `token` CHAR(32) NOT NULL,
  `verified_by` INT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tiket` (`kode_tiket`),
  UNIQUE KEY `uq_token` (`token`),
  KEY `idx_visit_status` (`status`),
  KEY `idx_visit_schedule` (`schedule_id`),
  CONSTRAINT `fk_visit_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `visit_schedules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_visit_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- ---------------------------------------------------------------------
-- 14. Pengaduan masyarakat (WBS / SP4N / PPID / Aspirasi)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `complaints`;
CREATE TABLE `complaints` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_laporan` VARCHAR(30) NOT NULL,
  `tipe` ENUM('wbs','sp4n','ppid','aspirasi') NOT NULL DEFAULT 'aspirasi',
  `nama` VARCHAR(120) NOT NULL,
  `nik` VARCHAR(16) NULL,
  `email` VARCHAR(120) NULL,
  `no_hp` VARCHAR(20) NULL,
  `alamat` VARCHAR(255) NULL,
  `terlapor` VARCHAR(160) NULL,
  `judul` VARCHAR(180) NOT NULL,
  `isi` TEXT NOT NULL,
  `lampiran` VARCHAR(255) NULL,
  `is_rahasia` TINYINT(1) NOT NULL DEFAULT 1,
  `status` ENUM('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
  `tanggapan` TEXT NULL,
  `ditangani_oleh` INT UNSIGNED NULL,
  `ditanggapi_at` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kode_laporan` (`kode_laporan`),
  KEY `idx_complaint_status` (`status`, `created_at`),
  CONSTRAINT `fk_complaint_user` FOREIGN KEY (`ditangani_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 15. FAQ
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'umum',
  `pertanyaan` VARCHAR(255) NOT NULL,
  `jawaban` TEXT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 16. Sejarah (timeline)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `history_timeline`;
CREATE TABLE `history_timeline` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `periode` VARCHAR(60) NOT NULL,
  `judul` VARCHAR(160) NOT NULL,
  `deskripsi` TEXT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 17. Kanal pengaduan eksternal
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `complaint_channels`;
CREATE TABLE `complaint_channels` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `deskripsi` VARCHAR(255) NULL,
  `url` VARCHAR(255) NOT NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'open_in_new',
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 18. Tautan footer (dapat diedit dari CMS)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `footer_links`;
CREATE TABLE `footer_links` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `grup` VARCHAR(30) NOT NULL DEFAULT 'layanan',
  `label` VARCHAR(120) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `is_external` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_footer_grup` (`grup`, `urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 19. Hak akses per pengguna (permission checkbox)
-- ---------------------------------------------------------------------
ALTER TABLE `users`
  ADD COLUMN `permissions` TEXT NULL AFTER `role`,
  ADD COLUMN `foto` VARCHAR(255) NULL AFTER `email`;

-- ---------------------------------------------------------------------
-- 20. Reset password (token sekali pakai)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_token_hash` (`token_hash`),
  KEY `idx_reset_user` (`user_id`),
  CONSTRAINT `fk_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 20. Integrasi WhatsApp (Fonnte) & kanal pengaduan
-- ---------------------------------------------------------------------
ALTER TABLE `complaints`
  ADD COLUMN `token` CHAR(32) NULL AFTER `kode_laporan`,
  ADD COLUMN `wa_sent_at` DATETIME NULL AFTER `ditanggapi_at`,
  ADD COLUMN `wa_error` VARCHAR(255) NULL AFTER `wa_sent_at`;

CREATE UNIQUE INDEX `uq_complaint_token` ON `complaints` (`token`);

SET FOREIGN_KEY_CHECKS = 1;
