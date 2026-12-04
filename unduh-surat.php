<?php
/**
 * Unduh template surat + menambah penghitung unduhan.
 */
require_once __DIR__ . '/config/config.php';

$id = input_int('id');

$surat = $id ? fetch_one('SELECT * FROM letter_templates WHERE id = ? AND is_active = 1', [$id]) : null;

if (!$surat || !$surat['file']) {
    http_response_code(404);
    flash('error', 'Template surat tidak ditemukan atau berkas belum tersedia.');
    redirect('program-integrasi.php');
}

$path = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR . 'surat' . DIRECTORY_SEPARATOR . basename($surat['file']);

if (!is_file($path)) {
    flash('error', 'Berkas template tidak ditemukan di server.');
    redirect('program-integrasi.php');
}

db_query('UPDATE letter_templates SET unduhan = unduhan + 1 WHERE id = ?', [$id]);

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$mime = match ($ext) {
    'pdf'  => 'application/pdf',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    default => 'application/octet-stream',
};

$filename = slugify($surat['nama']) . '.' . $ext;

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

readfile($path);
exit;
