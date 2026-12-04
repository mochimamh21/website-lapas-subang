<?php
/**
 * CMS — Kelola Warta & Berita.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('berita');

$page_title  = 'Warta & Berita';
$active_menu = 'berita';

$aksi = input('aksi', 'daftar');
$id   = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    // Form bulk selalu mengirim `bulk_action`, sedangkan tombol hapus per baris
    // mengirim `aksi=hapus` + `id`. Bila keduanya terkirim (mis. HTML lama yang
    // masih punya <form> bersarang sehingga `aksi=hapus` bocor ke form bulk),
    // aksi bulk harus menang agar penghapusan massal tetap diterapkan.
    $bulkAksi = input('bulk_action');

    // HTML lama tanpa `bulk_action` terkirim: `aksi=hapus` bocor + `ids[]` ada
    // tetapi `id` kosong. Perlakukan sebagai hapus massal, bukan hapus satuan.
    if (input('aksi') === 'hapus' && !$id && !empty($_POST['ids']) && ($bulkAksi === null || $bulkAksi === '')) {
        $bulkAksi = 'hapus';
    }

    $isBulk = ($bulkAksi !== null && $bulkAksi !== '') || input('aksi') === 'bulk';

    // ---------- BULK ACTION ----------
    if ($isBulk) {
        $ids   = array_map('intval', (array) ($_POST['ids'] ?? []));
        $ids   = array_values(array_filter($ids));
        $bulk  = (string) $bulkAksi;

        if (!$ids) {
            flash('warning', 'Pilih minimal satu berita.');
            redirect('admin/berita.php');
        }

        if (!in_array($bulk, ['publish', 'draft', 'feature', 'unfeature', 'hapus'], true)) {
            flash('warning', 'Pilih aksi yang ingin diterapkan.');
            redirect('admin/berita.php');
        }

        $jumlah = 0;

        foreach ($ids as $bulkId) {
            $row = fetch_one('SELECT * FROM news WHERE id = ?', [$bulkId]);
            if (!$row) {
                continue;
            }

            switch ($bulk) {
                case 'publish':
                    db_update('news', [
                        'status'       => 'published',
                        'published_at' => $row['published_at'] ?: date('Y-m-d H:i:s'),
                    ], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'draft':
                    db_update('news', ['status' => 'draft'], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'feature':
                    db_update('news', ['is_featured' => 1], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'unfeature':
                    db_update('news', ['is_featured' => 0], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'hapus':
                    if ($row['gambar']) {
                        delete_upload($row['gambar']);
                    }
                    db_delete('news', 'id = ?', [$bulkId]);
                    break;

                default:
                    continue 2;
            }

            $jumlah++;
        }

        log_activity('bulk', 'berita', null, 'Bulk ' . $bulk . ' pada ' . $jumlah . ' berita');

        $label = [
            'publish'   => 'diterbitkan',
            'draft'     => 'dijadikan draf',
            'feature'   => 'dijadikan sorotan',
            'unfeature' => 'dilepas dari sorotan',
            'hapus'     => 'dihapus',
        ][$bulk] ?? 'diproses';

        flash('success', $jumlah . ' berita berhasil ' . $label . '.');
        redirect('admin/berita.php');
    }

    if (input('aksi') === 'hapus') {
        $row = $id ? fetch_one('SELECT * FROM news WHERE id = ?', [$id]) : null;
        if ($row) {
            if ($row['gambar']) {
                delete_upload($row['gambar']);
            }
            db_delete('news', 'id = ?', [$id]);
            log_activity('hapus', 'berita', $id, 'Hapus berita: ' . $row['judul']);
            flash('success', 'Berita berhasil dihapus.');
        } else {
            flash('warning', 'Berita tidak ditemukan. Muat ulang halaman lalu coba lagi.');
        }
        redirect('admin/berita.php');
    }

    $judul    = input('judul');
    $slug     = input('slug') ?: slugify($judul);
    $konten   = (string) ($_POST['konten'] ?? '');
    $status   = input('status', 'draft');
    $kategori = input_int('category_id') ?: null;
    $tanggal  = input('published_at');

    if (mb_strlen($judul) < 5) {
        flash('error', 'Judul minimal 5 karakter.');
        redirect('admin/berita.php?aksi=' . ($id ? 'ubah&id=' . $id : 'baru'));
    }
    if (!in_array($status, ['draft', 'review', 'published'], true)) {
        $status = 'draft';
    }

    $data = [
        'category_id'      => $kategori,
        'judul'            => $judul,
        'slug'             => unique_slug('news', $slug, $id ?: null),
        'ringkasan'        => input('ringkasan') ?: excerpt($konten, 200),
        'konten'           => $konten,
        'penulis'          => input('penulis') ?: (auth_user()['nama'] ?? 'Humas'),
        'tags'             => input('tags') ?: null,
        'status'           => $status,
        'is_featured'      => isset($_POST['is_featured']) ? 1 : 0,
        'meta_title'       => input('meta_title') ?: null,
        'meta_description' => input('meta_description') ?: null,
        'published_at'     => $tanggal ?: ($status === 'published' ? date('Y-m-d H:i:s') : null),
    ];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = upload_file($_FILES['gambar'], 'media');
        if ($gambar) {
            if ($id) {
                $old = fetch_one('SELECT gambar FROM news WHERE id = ?', [$id]);
                if ($old && $old['gambar']) {
                    delete_upload($old['gambar']);
                }
            }
            $data['gambar'] = $gambar;
        }
    }

    if ($id) {
        db_update('news', $data, 'id = :wid', ['wid' => $id]);
        log_activity('ubah', 'berita', $id, 'Ubah berita: ' . $judul);
        flash('success', 'Berita berhasil diperbarui.');
    } else {
        $data['created_by'] = auth_user()['id'] ?? null;
        $newId = db_insert('news', $data);
        log_activity('tambah', 'berita', $newId, 'Berita baru: ' . $judul);
        flash('success', 'Berita berhasil ditambahkan.');
    }

    redirect('admin/berita.php');
}

// ---------------------------------------------------------------------
// Data tampilan
// ---------------------------------------------------------------------
if ($aksi === 'baru' || $aksi === 'ubah') {
    $row = $id ? fetch_one('SELECT * FROM news WHERE id = ?', [$id]) : [];
    if ($id && !$row) {
        flash('error', 'Berita tidak ditemukan.');
        redirect('admin/berita.php');
    }
    $kategoris = fetch_all('SELECT * FROM news_categories ORDER BY urutan ASC');
} else {
    $cari     = input('q', '');
    $filterSt = input('status', '');
    $where    = '1=1';
    $params   = [];

    if ($cari !== '') {
        $where .= ' AND (n.judul LIKE ? OR n.penulis LIKE ?)';
        $params[] = '%' . $cari . '%';
        $params[] = '%' . $cari . '%';
    }
    if (in_array($filterSt, ['draft', 'review', 'published'], true)) {
        $where .= ' AND n.status = ?';
        $params[] = $filterSt;
    }

    $total = fetch_count("SELECT COUNT(*) FROM news n WHERE {$where}", $params);
    $pager = paginate($total, 10, input_int('halaman', 1));

    $items = fetch_all(
        "SELECT n.*, c.nama AS kategori_nama
         FROM news n LEFT JOIN news_categories c ON c.id = n.category_id
         WHERE {$where}
         ORDER BY n.created_at DESC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
        $params
    );
}

require_once __DIR__ . '/includes/admin-header.php';
?>
<?php if ($aksi === 'baru' || $aksi === 'ubah'): ?>
    <?php admin_page_head(
        $id ? 'Ubah Berita' : 'Tulis Berita Baru',
        'Lengkapi konten dan pengaturan publikasi.',
        base_url('admin/berita.php'),
        'Kembali',
        'arrow_back'
    ); ?>

    <form method="post" enctype="multipart/form-data" class="grid gap-4 xl:grid-cols-3">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <div class="flex flex-col gap-4 xl:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
                <div class="flex flex-col gap-3">
                    <div>
                        <label for="judul" class="field-label">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" id="judul" name="judul" class="field-input" required maxlength="200"
                               data-slug-source value="<?= e(field_value($row, 'judul')) ?>">
                    </div>
                    <div>
                        <label for="slug" class="field-label">Slug URL</label>
                        <input type="text" id="slug" name="slug" class="field-input" maxlength="220"
                               data-slug-target value="<?= e(field_value($row, 'slug')) ?>">
                        <p class="field-hint">Kosongkan untuk dibuat otomatis dari judul.</p>
                    </div>
                    <div>
                        <label for="ringkasan" class="field-label">Ringkasan</label>
                        <textarea id="ringkasan" name="ringkasan" rows="2" class="field-textarea" maxlength="500"><?= e(field_value($row, 'ringkasan')) ?></textarea>
                    </div>
                    <div>
                        <label for="konten" class="field-label">Konten Berita <span class="text-danger">*</span></label>
                        <textarea id="konten" name="konten" rows="14" class="field-textarea font-mono text-[13px]" required><?= e(field_value($row, 'konten')) ?></textarea>
                        <p class="field-hint">Mendukung HTML dasar: &lt;p&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;strong&gt;.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-4">
            <?php include __DIR__ . '/includes/form-berita-side.php'; ?>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-md flex-1">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Simpan
                </button>
                <a href="<?= e(base_url('admin/berita.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
            </div>
        </div>
    </form>


<?php else: ?>
    <?php admin_page_head(
        'Kelola Warta &amp; Berita',
        'Total ' . (int) $pager['total'] . ' artikel terdaftar.',
        base_url('admin/berita.php?aksi=baru'),
        'Tulis Berita',
        'add'
    ); ?>

    <form method="get" class="mb-3 flex flex-col gap-2 sm:flex-row">
        <label class="relative flex-1">
            <span class="sr-only">Cari berita</span>
            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-slate-400">search</span>
            <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari judul atau penulis…" class="field-input pl-9">
        </label>
        <select name="status" class="field-input sm:w-48">
            <option value="">Semua status</option>
            <?php foreach (['published' => 'Terbit', 'review' => 'Review', 'draft' => 'Draf'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= $filterSt === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary btn-md shrink-0">
            <span class="material-symbols-outlined text-[18px]">filter_alt</span>
            Terapkan
        </button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
        <?php if ($items): ?>
            <form method="post" id="formBulkBerita">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="bulk">

                <!-- Toolbar bulk -->
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 bg-surface-container-low px-4 py-2.5">
                    <span class="text-label-md font-label-md text-slate-500">
                        <span id="bulkCountBerita" class="tabular font-bold text-primary-container">0</span> dipilih
                    </span>
                    <div class="ml-auto flex flex-wrap items-center gap-1.5">
                        <select name="bulk_action" id="bulkActionBerita" class="field-input !h-9 w-auto !py-0 text-label-md">
                            <option value="">— Pilih aksi —</option>
                            <option value="publish">Terbitkan</option>
                            <option value="draft">Jadikan Draf</option>
                            <option value="feature">Jadikan Sorotan</option>
                            <option value="unfeature">Lepas Sorotan</option>
                            <option value="hapus">Hapus</option>
                        </select>
                        <button type="submit" id="bulkApplyBerita" disabled
                                class="btn btn-primary btn-md !h-9 !px-3 !text-label-md disabled:opacity-40">
                            <span class="material-symbols-outlined text-[16px]">done_all</span>
                            Terapkan
                        </button>
                    </div>
                </div>

            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" id="checkAllBerita" class="rounded border-slate-300" aria-label="Pilih semua">
                            </th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Penulis</th>
                            <th>Dilihat</th>
                            <th>Tanggal</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $b): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="<?= (int) $b['id'] ?>"
                                           class="checkRowBerita rounded border-slate-300" aria-label="Pilih <?= e($b['judul']) ?>">
                                </td>
                                <td class="max-w-sm">
                                    <a href="<?= e(base_url('admin/berita.php?aksi=ubah&id=' . (int) $b['id'])) ?>"
                                       class="font-semibold text-primary-container hover:underline line-clamp-2"><?= e($b['judul']) ?></a>
                                    <?php if ($b['is_featured']): ?>
                                        <span class="badge badge-gold mt-1">Sorotan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="whitespace-nowrap"><?= e($b['kategori_nama'] ?? '-') ?></td>
                                <td><?= badge_news_status($b['status']) ?></td>
                                <td class="whitespace-nowrap"><?= e($b['penulis']) ?></td>
                                <td class="tabular"><?= number_format((int) $b['views'], 0, ',', '.') ?></td>
                                <td class="whitespace-nowrap"><?= e(tanggal_id($b['published_at'] ?? $b['created_at'])) ?></td>
                                <td><?= admin_row_actions(
                                        base_url('admin/berita.php?aksi=ubah&id=' . (int) $b['id']),
                                        base_url('admin/berita.php?id=' . (int) $b['id']),
                                        'Hapus berita "' . $b['judul'] . '"?'
                                    ) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            </form>

            <?php admin_pagination($pager, base_url('admin/berita.php'), array_filter(['q' => $cari, 'status' => $filterSt])); ?>
        <?php else: ?>
            <?php admin_empty('Belum ada berita yang cocok dengan filter.', 'newspaper'); ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

}
