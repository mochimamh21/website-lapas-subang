-- =====================================================================
-- UPGRADE v3 — WA Fonnte, reset password, lacak pengaduan, merge dokumen
-- Jalankan HANYA jika database sudah pernah di-import sebelumnya.
-- =====================================================================

SET NAMES utf8mb4;

-- 1. Gabung `documents` ke `letter_templates`
ALTER TABLE `letter_templates`
  ADD COLUMN `grup` VARCHAR(20) NOT NULL DEFAULT 'surat' AFTER `id`;

INSERT INTO `letter_templates` (`grup`, `nama`, `deskripsi`, `kategori`, `file`, `ukuran`, `unduhan`, `is_active`, `urutan`)
SELECT 'dokumen', d.`nama`, d.`deskripsi`, d.`kategori`, d.`file`, d.`ukuran`, d.`unduhan`, d.`is_active`, d.`urutan`
FROM `documents` d
WHERE NOT EXISTS (SELECT 1 FROM `letter_templates` lt WHERE lt.`nama` = d.`nama`);

DROP TABLE IF EXISTS `documents`;

-- 2. Token & status WA pada pengaduan
ALTER TABLE `complaints`
  ADD COLUMN `token` CHAR(32) NULL AFTER `kode_laporan`,
  ADD COLUMN `wa_sent_at` DATETIME NULL AFTER `ditanggapi_at`,
  ADD COLUMN `wa_error` VARCHAR(255) NULL AFTER `wa_sent_at`;

CREATE UNIQUE INDEX `uq_complaint_token` ON `complaints` (`token`);

-- 3. Reset password
CREATE TABLE IF NOT EXISTS `password_resets` (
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

-- 4. Permission modul baru (WA & Email)
UPDATE `users`
SET `permissions` = JSON_ARRAY_APPEND(`permissions`, '$', 'wa')
WHERE `role` = 'admin' AND JSON_VALID(`permissions`) AND NOT JSON_CONTAINS(`permissions`, '"wa"');

-- 5. Setting WA, email, dan keyword
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('fonnte_enabled', '0', 'integrasi'),
('fonnte_token', '', 'integrasi'),
('fonnte_admin_wa', '628112345789', 'integrasi'),
('wa_kontak', '628112345789', 'kontak'),
('wa_kontak_label', 'Hubungi via WhatsApp', 'kontak'),
('mail_enabled', '0', 'email'),
('smtp_host', 'smtp.hostinger.com', 'email'),
('smtp_port', '465', 'email'),
('smtp_user', '', 'email'),
('smtp_pass', '', 'email'),
('smtp_secure', 'ssl', 'email'),
('smtp_from', '', 'email'),
('smtp_from_name', 'Lapas Kelas IIA Subang', 'email')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
