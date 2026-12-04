<?php
/**
 * Helper Instagram: validasi URL post & render embed.
 */

/**
 * Validasi URL post Instagram.
 * Menerima format /p/, /reel/, /tv/ dengan atau tanpa query string.
 */
function ig_is_valid(string $url): bool
{
    return (bool) preg_match(
        '#^https?://(www\.)?instagram\.com/(p|reel|tv)/[A-Za-z0-9_-]+#i',
        trim($url)
    );
}

/**
 * Ambil shortcode dari URL Instagram.
 */
function ig_shortcode(string $url): ?string
{
    if (!preg_match('#instagram\.com/(?:p|reel|tv)/([A-Za-z0-9_-]+)#i', $url, $m)) {
        return null;
    }
    return $m[1];
}

/**
 * URL kanonik untuk embed (buang query & tracking).
 */
function ig_canonical(string $url): string
{
    $code = ig_shortcode($url);
    return $code ? 'https://www.instagram.com/p/' . $code . '/' : $url;
}

/**
 * URL thumbnail Instagram (pakai layanan gratis tanpa API).
 * Mengembalikan null bila shortcode tidak valid.
 */
function ig_thumbnail(string $url): ?string
{
    $code = ig_shortcode($url);
    return $code ? 'https://www.instagram.com/p/' . $code . '/media/?size=l' : null;
}

/**
 * Render embed Instagram (blockquote + script resmi).
 */
function ig_embed_html(string $url, int $width = 0): string
{
    $canonical = ig_canonical($url);

    return '<blockquote class="instagram-media" data-instgrm-permalink="' . e($canonical) . '"'
        . ' data-instgrm-version="14"'
        . ' style="background:#FFF;border:0;border-radius:3px;box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15);'
        . 'margin:0;max-width:' . ($width ?: 540) . 'px;min-width:326px;padding:0;width:calc(100% - 2px)">'
        . '<a href="' . e($canonical) . '" target="_blank" rel="noopener" style="display:block;padding:16px;text-align:center;text-decoration:none;color:#0f254a;font-weight:600">'
        . 'Lihat postingan ini di Instagram'
        . '</a></blockquote>';
}
