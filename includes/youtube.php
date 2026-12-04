<?php
/**
 * Helper YouTube: validasi URL & konversi ke format embed.
 * Menerima watch?v=, youtu.be/, shorts/, live/, dan embed/ yang sudah benar.
 */

/**
 * Ambil video ID dari berbagai format URL YouTube.
 */
function yt_video_id(string $url): ?string
{
    $url = trim($url);

    if (preg_match('#^https?://(www\.)?youtube\.com/watch\?.*v=([A-Za-z0-9_-]{6,})#i', $url, $m)) {
        return $m[2];
    }
    if (preg_match('#^https?://youtu\.be/([A-Za-z0-9_-]{6,})#i', $url, $m)) {
        return $m[1];
    }
    if (preg_match('#^https?://(www\.)?youtube\.com/(embed|shorts|live)/([A-Za-z0-9_-]{6,})#i', $url, $m)) {
        return $m[3];
    }

    return null;
}

/**
 * Validasi apakah URL adalah URL YouTube yang dikenali.
 */
function yt_is_valid(string $url): bool
{
    return yt_video_id($url) !== null;
}

/**
 * URL kanonik untuk embed (selalu format https://www.youtube.com/embed/{id}).
 * Kalau tidak dikenali sebagai URL YouTube, kembalikan URL asli apa adanya
 * (misal admin memang paste embed URL penyedia lain seperti Vimeo).
 */
function yt_canonical(string $url): string
{
    $id = yt_video_id($url);
    return $id ? 'https://www.youtube.com/embed/' . $id : $url;
}
