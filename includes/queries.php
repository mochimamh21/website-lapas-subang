<?php
/**
 * Query data publik yang dipakai lebih dari satu halaman.
 */

/**
 * Ambil berita terbit dengan paginasi & filter kategori.
 */
function get_news_paginated(int $page = 1, int $perPage = 9, ?string $kategoriSlug = null, string $search = ''): array
{
    $where = "n.status = 'published'";
    $params = [];

    if ($kategoriSlug) {
        $where .= ' AND c.slug = ?';
        $params[] = $kategoriSlug;
    }

    if ($search !== '') {
        $where .= ' AND (n.judul LIKE ? OR n.ringkasan LIKE ?)';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    $total = (int) fetch_value(
        "SELECT COUNT(*) FROM news n LEFT JOIN news_categories c ON c.id = n.category_id WHERE {$where}",
        $params,
        0
    );

    $pager = paginate($total, $perPage, $page);

    $rows = fetch_all(
        "SELECT n.*, c.nama AS kategori_nama, c.slug AS kategori_slug
         FROM news n
         LEFT JOIN news_categories c ON c.id = n.category_id
         WHERE {$where}
         ORDER BY n.is_featured DESC, n.published_at DESC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
        $params
    );

    return ['items' => $rows, 'pager' => $pager];
}

/**
 * Ambil satu berita berdasarkan slug (hanya yang terbit).
 */
function get_news_by_slug(string $slug): ?array
{
    return fetch_one(
        "SELECT n.*, c.nama AS kategori_nama, c.slug AS kategori_slug
         FROM news n
         LEFT JOIN news_categories c ON c.id = n.category_id
         WHERE n.slug = ? AND n.status = 'published'
         LIMIT 1",
        [$slug]
    );
}

/**
 * Berita terkait berdasarkan kategori yang sama.
 */
function get_related_news(int $categoryId, int $excludeId, int $limit = 3): array
{
    return fetch_all(
        "SELECT n.*, c.nama AS kategori_nama
         FROM news n
         LEFT JOIN news_categories c ON c.id = n.category_id
         WHERE n.status = 'published' AND n.category_id = ? AND n.id <> ?
         ORDER BY n.published_at DESC
         LIMIT {$limit}",
        [$categoryId, $excludeId]
    );
}

/**
 * Semua kategori berita beserta jumlah terbitnya.
 */
function get_news_categories(): array
{
    return fetch_all(
        "SELECT c.*, (SELECT COUNT(*) FROM news n WHERE n.category_id = c.id AND n.status = 'published') AS jumlah
         FROM news_categories c
         ORDER BY c.urutan ASC"
    );
}

/**
 * Semua pejabat aktif, Kalapas lebih dulu.
 */
function get_pejabat_list(bool $onlyActive = true): array
{
    $sql = 'SELECT * FROM pejabat';
    if ($onlyActive) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY is_kalapas DESC, urutan ASC';
    return fetch_all($sql);
}

/**
 * Ambil halaman statis berdasarkan slug.
 */
function get_page(string $slug): ?array
{
    return fetch_one('SELECT * FROM pages WHERE slug = ? AND is_active = 1 LIMIT 1', [$slug]);
}

/**
 * Jadwal kunjungan yang masih dibuka, dikelompokkan per tanggal.
 */
function get_open_schedules(int $limitDays = 14): array
{
    return fetch_all(
        "SELECT s.*, (SELECT COUNT(*) FROM visits v
                      WHERE v.schedule_id = s.id AND v.status IN ('approved','pending','checked_in')) AS terpakai
         FROM visit_schedules s
         WHERE s.tanggal >= ? AND s.is_open = 1
         ORDER BY s.tanggal ASC, s.sesi ASC
         LIMIT ?",
        [date('Y-m-d'), $limitDays * 2]
    );
}

/**
 * Sisa kuota satu jadwal.
 */
function sisa_kuota(array $schedule): int
{
    $terpakai = (int) ($schedule['terpakai'] ?? 0);
    return max(0, (int) $schedule['kuota'] - $terpakai);
}

/**
 * FAQ aktif (opsional difilter kategori).
 */
function get_faqs(?string $kategori = null): array
{
    if ($kategori) {
        return fetch_all('SELECT * FROM faqs WHERE is_active = 1 AND kategori = ? ORDER BY urutan ASC', [$kategori]);
    }
    return fetch_all('SELECT * FROM faqs WHERE is_active = 1 ORDER BY urutan ASC');
}

/**
 * Template surat / dokumen unduhan publik.
 * $grup: 'surat' (template formulir) atau 'dokumen' (panduan/regulasi)
 */
function get_letter_templates(?string $grup = null, ?string $kategori = null): array
{
    try {
        $sql = 'SELECT * FROM letter_templates WHERE is_active = 1';
        $params = [];

        if ($grup) {
            $sql .= ' AND grup = ?';
            $params[] = $grup;
        }
        if ($kategori) {
            $sql .= ' AND kategori = ?';
            $params[] = $kategori;
        }
        $sql .= ' ORDER BY urutan ASC';

        return fetch_all($sql, $params);
    } catch (Throwable $e) {
        return [];
    }
}

/**
 * Tautan footer aktif per grup.
 */
function get_footer_links(string $grup): array
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        try {
            foreach (fetch_all('SELECT * FROM footer_links WHERE is_active = 1 ORDER BY urutan ASC') as $row) {
                $cache[$row['grup']][] = $row;
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }

    return $cache[$grup] ?? [];
}

/**
 * URL tautan footer: 'kunjungan' -> subdomain, selain itu base_url.
 */
function footer_link_url(string $url): string
{
    if ($url === 'kunjungan') {
        return kunjungan_url();
    }
    if (preg_match('#^https?://#i', $url)) {
        return $url;
    }
    return base_url($url);
}

/**
 * Statistik ringkas untuk dashboard publik/CMS.
 */
function get_stats(): array
{
    return [
        'berita'    => fetch_count("SELECT COUNT(*) FROM news WHERE status = 'published'"),
        'foto'      => fetch_count("SELECT COUNT(*) FROM gallery WHERE tipe = 'foto' AND is_active = 1"),
        'video'     => fetch_count("SELECT COUNT(*) FROM gallery WHERE tipe = 'video' AND is_active = 1"),
        'kunjungan' => fetch_count("SELECT COUNT(*) FROM visits"),
        'pending'   => fetch_count("SELECT COUNT(*) FROM visits WHERE status = 'pending'"),
        'pengaduan' => fetch_count("SELECT COUNT(*) FROM complaints WHERE status = 'baru'"),
        'pejabat'   => fetch_count('SELECT COUNT(*) FROM pejabat WHERE is_active = 1'),
        'produk'    => fetch_count('SELECT COUNT(*) FROM products WHERE is_active = 1'),
    ];
}
