-- =====================================================================
-- UPGRADE v4 — Galeri Instagram + kompresi gambar + thumbnail
-- Jalankan HANYA jika database sudah pernah di-import sebelumnya.
-- =====================================================================

SET NAMES utf8mb4;

-- 1. Tambah tipe 'instagram' pada galeri
ALTER TABLE `gallery`
  MODIFY COLUMN `tipe` ENUM('foto','video','instagram') NOT NULL DEFAULT 'foto';

-- 2. Tambah kolom thumbnail
ALTER TABLE `gallery`
  ADD COLUMN `thumb` VARCHAR(255) NULL AFTER `video_url`;

-- 3. Setting Instagram
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('instagram_url', '', 'kontak'),
('instagram_handle', '@lapassubang', 'kontak')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
