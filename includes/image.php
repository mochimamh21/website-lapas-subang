<?php
/**
 * Kompresi & konversi gambar saat upload.
 * Memerlukan ekstensi GD.
 */

/**
 * Batas dimensi & kualitas kompresi.
 */
const IMG_MAX_WIDTH  = 1600;
const IMG_MAX_HEIGHT = 1600;
const IMG_QUALITY    = 82;
const IMG_THUMB_SIZE = 480;

/**
 * Apakah GD tersedia.
 */
function img_gd_available(): bool
{
    return extension_loaded('gd') && function_exists('imagecreatetruecolor');
}

/**
 * Muat gambar dari file menjadi resource GD.
 */
function img_load(string $path)
{
    $info = @getimagesize($path);
    if (!$info) {
        return null;
    }

    return match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
        IMAGETYPE_PNG  => @imagecreatefrompng($path),
        IMAGETYPE_WEBP => @imagecreatefromwebp($path),
        IMAGETYPE_GIF  => @imagecreatefromgif($path),
        default        => null,
    };
}

/**
 * Simpan resource GD ke file, memilih format terbaik.
 */
function img_save($image, string $path, string $ext, bool $transparent = false): bool
{
    return match ($ext) {
        'png' => @imagepng($image, $path, 8),
        'webp' => @imagewebp($image, $path, IMG_QUALITY),
        'gif' => @imagegif($image, $path),
        default => @imagejpeg($image, $path, IMG_QUALITY),
    };
}

/**
 * Kompres & resize gambar di tempat. Mengembalikan ukuran akhir (byte) atau null.
 *
 * - Resize agar sisi terpanjang <= 1600px
 * - Konversi ke WebP bila didukung (kecuali PNG transparan)
 * - Pertahankan transparansi PNG
 *
 * @return array{ok: bool, path: string, ext: string, bytes: int}|null
 */
function img_compress(string $path): ?array
{
    if (!img_gd_available() || !is_file($path)) {
        return null;
    }

    $info = @getimagesize($path);
    if (!$info) {
        return null;
    }

    [$width, $height] = $info;
    $type = $info[2];

    // SVG & format tak dikenal: biarkan apa adanya
    if ($type === IMAGETYPE_ICO || $type === 0) {
        return null;
    }

    $image = img_load($path);
    if (!$image) {
        return null;
    }

    $hasAlpha = in_array($type, [IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true);

    // --- Resize bila melebihi batas ---
    $scale = min(1, IMG_MAX_WIDTH / max(1, $width), IMG_MAX_HEIGHT / max(1, $height));
    if ($scale < 1) {
        $newW = max(1, (int) round($width * $scale));
        $newH = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($newW, $newH);

        if ($hasAlpha) {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
        }

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);
        imagedestroy($image);
        $image = $resized;
    }

    // --- Tentukan format keluaran ---
    $ext = match ($type) {
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
        default        => 'jpg',
    };

    // JPEG -> WebP bila didukung (hemat ~30%)
    if ($ext === 'jpg' && function_exists('imagewebp')) {
        $ext = 'webp';
    }

    $newPath = preg_replace('/\.(jpe?g|png|gif|webp)$/i', '.' . $ext, $path);

    if (!img_save($image, $newPath, $ext, $hasAlpha)) {
        imagedestroy($image);
        return null;
    }
    imagedestroy($image);

    // hapus file asli jika ekstensi berubah
    if ($newPath !== $path && is_file($path)) {
        @unlink($path);
    }

    return [
        'ok'    => true,
        'path'  => $newPath,
        'ext'   => $ext,
        'bytes' => (int) filesize($newPath),
    ];
}

/**
 * Buat thumbnail persegi (crop tengah) untuk grid galeri.
 *
 * @return string|null Nama file thumbnail
 */
function img_thumbnail(string $sourcePath, string $targetDir, int $size = IMG_THUMB_SIZE): ?string
{
    if (!img_gd_available() || !is_file($sourcePath)) {
        return null;
    }

    $image = img_load($sourcePath);
    if (!$image) {
        return null;
    }

    $w = imagesx($image);
    $h = imagesy($image);

    // crop tengah jadi persegi
    $side = min($w, $h);
    $srcX = (int) (($w - $side) / 2);
    $srcY = (int) (($h - $side) / 2);

    $thumb = imagecreatetruecolor($size, $size);
    imagealphablending($thumb, false);
    imagesavealpha($thumb, true);
    $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
    imagefilledrectangle($thumb, 0, 0, $size, $size, $transparent);

    imagecopyresampled($thumb, $image, 0, 0, $srcX, $srcY, $size, $size, $side, $side);
    imagedestroy($image);

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        return null;
    }

    $name = 'thumb-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.jpg';
    $ok = @imagejpeg($thumb, rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $name, 80);
    imagedestroy($thumb);

    return $ok ? $name : null;
}

/**
 * Format ukuran byte ke teks ramah baca.
 */
function human_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    if ($bytes >= 1024) {
        return round($bytes / 1024) . ' KB';
    }
    return $bytes . ' B';
}
