<?php
/**
 * Helper QR Code menggunakan library PHP QR Code (LGPL).
 * Dipakai untuk tiket kunjungan digital.
 */

require_once __DIR__ . '/vendor/phpqrcode/qrlib.php';

/**
 * Simpan QR code ke folder uploads/qr dan kembalikan nama file.
 */
function qr_generate(string $payload, string $filename): ?string
{
    $dir = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR . 'qr';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return null;
    }

    $target = $dir . DIRECTORY_SEPARATOR . $filename;

    try {
        QRcode::png($payload, $target, QR_ECLEVEL_M, 6, 2);
    } catch (Throwable $e) {
        error_log('[QR] ' . $e->getMessage());
        return null;
    }

    return is_file($target) ? $filename : null;
}

/**
 * URL verifikasi tiket (isi QR).
 */
function qr_ticket_payload(array $visit): string
{
    return base_url('verifikasi-tiket.php?token=' . urlencode($visit['token']));
}
