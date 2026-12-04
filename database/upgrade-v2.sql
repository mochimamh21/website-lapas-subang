-- =====================================================================
-- UPGRADE — jalankan HANYA jika database sudah pernah di-import sebelumnya
-- (tidak perlu dijalankan pada instalasi baru)
-- =====================================================================

SET NAMES utf8mb4;

-- 1. Branding: logo & favicon
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`)
SELECT 'site_favicon', NULL, 'identitas'
WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `setting_key` = 'site_favicon');

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`)
SELECT 'site_keywords', 'lapas subang, lapas kelas iia subang, kemenimipas, pemasyarakatan, kunjungan wbp, integrasi pb cb', 'identitas'
WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `setting_key` = 'site_keywords');

-- 2. Template surat
CREATE TABLE IF NOT EXISTS `letter_templates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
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
  KEY `idx_template_kategori` (`kategori`, `urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Permission per pengguna
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `permissions` TEXT NULL AFTER `role`;

UPDATE `users`
SET `permissions` = '["dashboard","sambutan","pejabat","profil","berita","kategori","galeri","produk","surat","integrasi","pengaduan","pengaturan","footer","branding","faq","pengguna"]'
WHERE `role` = 'admin' AND (`permissions` IS NULL OR `permissions` = '');

UPDATE `users`
SET `permissions` = '["dashboard","berita","kategori","galeri","produk","surat"]'
WHERE `role` = 'humas' AND (`permissions` IS NULL OR `permissions` = '');

UPDATE `users`
SET `permissions` = '["dashboard","integrasi","pengaduan"]'
WHERE `role` = 'operator' AND (`permissions` IS NULL OR `permissions` = '');
