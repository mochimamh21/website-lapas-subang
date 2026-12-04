-- =====================================================================
-- UPGRADE v6 — Setting "Fasilitas & Lokasi" (kartu fasilitas di beranda)
-- Jalankan HANYA jika database sudah pernah di-import sebelumnya.
-- =====================================================================

SET NAMES utf8mb4;

-- Setting kartu "Lokasi Unit Layanan" di beranda (foto, badge, caption,
-- subjudul, dan 2 item fasilitas). Tidak ada perubahan struktur tabel.
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('facility_image', NULL, 'fasilitas'),
('facility_badge', 'Fasilitas Publik', 'fasilitas'),
('facility_caption', 'Ruang Tunggu Terpadu & Kiosk Antrean Kunjungan', 'fasilitas'),
('facility_subtitle', '(Kantor Wilayah Jawa Barat)', 'fasilitas'),
('facility_1_icon', 'child_care', 'fasilitas'),
('facility_1_title', 'Ruang Laktasi & Bermain', 'fasilitas'),
('facility_1_desc', 'Tersedia untuk ibu & anak', 'fasilitas'),
('facility_2_icon', 'accessible', 'fasilitas'),
('facility_2_title', 'Jalur Khusus Disabilitas', 'fasilitas'),
('facility_2_desc', 'Ramah lansia & kursi roda', 'fasilitas')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
