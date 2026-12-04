<?php
/**
 * Helper khusus CMS admin.
 */

/**
 * Pastikan pengguna punya role tertentu; jika tidak, hentikan dengan pesan.
 */
function admin_require_role(string ...$roles): void
{
    if (!auth_can(...$roles)) {
        flash('error', 'Anda tidak berwenang melakukan aksi ini.');
        redirect('admin/index.php');
    }
}

/**
 * Ambil nilai POST lama atau dari data record.
 */
function field_value(array $row, string $key, $default = '')
{
    return $_POST[$key] ?? $row[$key] ?? $default;
}

/**
/**
 * Tombol aksi baris untuk halaman TANPA form bulk (kategori, pejabat, produk, integrasi).
 * Memakai <form> sendiri — aman karena tidak ada form induk.
 */
function admin_actions(string $editUrl, string $deleteUrl, string $confirm): string
{
    return '<div class="flex items-center justify-end gap-1">'
        . '<a href="' . e($editUrl) . '" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-primary-container" title="Ubah">'
        . '<span class="material-symbols-outlined text-[18px]">edit</span></a>'
        . '<form method="post" action="' . e($deleteUrl) . '" class="inline" data-delete="' . e($confirm) . '">'
        . csrf_field()
        . '<input type="hidden" name="aksi" value="hapus">'
        . '<button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-danger-container hover:text-danger" title="Hapus">'
        . '<span class="material-symbols-outlined text-[18px]">delete</span></button>'
        . '</form>'
        . '</div>';
}

/**
 * Tombol aksi baris untuk halaman YANG MEMAKAI form bulk (berita, galeri).
 *
 * Tidak boleh memakai <form> karena akan bersarang di dalam form bulk.
 * Nested form tidak valid di HTML — browser membuang tag form dalam,
 * sehingga input `aksi=hapus` bocor ke form induk dan merusak aksi bulk.
 *
 * Solusi: tombol biasa dengan data-atribut, dikirim lewat JS.
 *
 * Catatan: atribut konfirmasi memakai `data-row-confirm` (bukan `data-confirm`)
 * agar tidak ikut ditangani handler global di app.js — bila memakai `data-confirm`,
 * dialog konfirmasi muncul dua kali (sekali dari app.js, sekali dari admin.js)
 * sehingga tombol hapus terasa "tidak berfungsi".
 */
function admin_row_actions(string $editUrl, string $deleteUrl, string $confirm): string
{
    return '<div class="flex items-center justify-end gap-1">'
        . '<a href="' . e($editUrl) . '" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-primary-container" title="Ubah">'
        . '<span class="material-symbols-outlined text-[18px]">edit</span></a>'
        . '<button type="button"'
        . ' data-row-delete="' . e($deleteUrl) . '"'
        . ' data-row-confirm="' . e($confirm) . '"'
        . ' class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-danger-container hover:text-danger" title="Hapus">'
        . '<span class="material-symbols-outlined text-[18px]">delete</span>'
        . '</button>'
        . '</div>';
}

/**
 * Header halaman admin dengan judul + tombol aksi.
 */
function admin_page_head(string $title, string $desc = '', string $actionUrl = '', string $actionLabel = '', string $actionIcon = 'add'): void
{
    ?>
    <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-title-lg font-title-lg font-bold text-primary-container"><?= e($title) ?></h2>
            <?php if ($desc): ?>
                <p class="text-body-sm text-slate-500"><?= e($desc) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($actionUrl): ?>
            <a href="<?= e($actionUrl) ?>" class="btn btn-primary btn-md shrink-0">
                <span class="material-symbols-outlined text-[18px]"><?= e($actionIcon) ?></span>
                <?= e($actionLabel) ?>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Badge status berita.
 */
function badge_news_status(?string $status): string
{
    $map = [
        'published' => ['Terbit', 'badge-success'],
        'review'    => ['Review', 'badge-warning'],
        'draft'     => ['Draf', 'badge-neutral'],
    ];
    [$label, $class] = $map[$status ?? ''] ?? [ucfirst((string) $status), 'badge-neutral'];
    return '<span class="badge ' . $class . '">' . e($label) . '</span>';
}

/**
 * Paginasi tabel admin sederhana.
 */
function admin_pagination(array $pager, string $baseUrl, array $query = []): void
{
    if ($pager['total_pages'] <= 1) {
        return;
    }

    $build = static function (int $p) use ($baseUrl, $query): string {
        return $baseUrl . '?' . http_build_query(array_merge($query, ['halaman' => $p]));
    };
    ?>
    <div class="flex flex-col items-center justify-between gap-2 border-t border-slate-200 px-4 py-3 sm:flex-row">
        <p class="text-body-sm text-slate-500">
            Menampilkan <?= (int) $pager['from'] ?>–<?= (int) $pager['to'] ?> dari <?= (int) $pager['total'] ?> data
        </p>
        <div class="flex items-center gap-1">
            <?php if ($pager['current_page'] > 1): ?>
                <a href="<?= e($build($pager['current_page'] - 1)) ?>" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </a>
            <?php endif; ?>
            <?php
            $start = max(1, $pager['current_page'] - 2);
            $end   = min($pager['total_pages'], $start + 4);
            for ($p = $start; $p <= $end; $p++): ?>
                <a href="<?= e($build($p)) ?>"
                   class="flex h-8 min-w-8 items-center justify-center rounded-lg px-2 text-label-md font-label-md <?= $p === $pager['current_page'] ? 'bg-primary-container font-bold text-on-primary' : 'border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
            <?php if ($pager['current_page'] < $pager['total_pages']): ?>
                <a href="<?= e($build($pager['current_page'] + 1)) ?>" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * Kotak kosong (empty state).
 */
function admin_empty(string $message, string $icon = 'inbox'): void
{
    ?>
    <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
        <span class="material-symbols-outlined text-[40px] text-slate-300"><?= e($icon) ?></span>
        <p class="mt-2 text-body-md text-slate-500"><?= e($message) ?></p>
    </div>
    <?php
}
