<?php
/**
 * CMS — Kategori Berita.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('kategori');

$page_title  = 'Kategori Berita';
$active_menu = 'kategori';

$aksi = input('aksi', 'daftar');
$id   = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        db_delete('news_categories', 'id = ?', [$id]);
        log_activity('hapus', 'kategori', $id, 'Hapus kategori');
        flash('success', 'Kategori dihapus. Berita terkait menjadi tanpa kategori.');
        redirect('admin/kategori.php');
    }

    $nama = input('nama');
    if (mb_strlen($nama) < 3) {
        flash('error', 'Nama kategori minimal 3 karakter.');
        redirect('admin/kategori.php');
    }

    $data = [
        'nama'      => $nama,
        'slug'      => unique_slug('news_categories', input('slug') ?: slugify($nama), $id ?: null),
        'deskripsi' => input('deskripsi') ?: null,
        'ikon'      => input('ikon') ?: 'newspaper',
        'warna'     => input('warna') ?: 'primary',
        'urutan'    => input_int('urutan'),
    ];

    if ($id) {
        db_update('news_categories', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Kategori diperbarui.');
    } else {
        db_insert('news_categories', $data);
        flash('success', 'Kategori ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'kategori', $id ?: null, 'Kategori: ' . $nama);
    redirect('admin/kategori.php');
}

$edit  = $id ? fetch_one('SELECT * FROM news_categories WHERE id = ?', [$id]) : null;
$items = fetch_all(
    'SELECT c.*, (SELECT COUNT(*) FROM news n WHERE n.category_id = c.id) AS jumlah
     FROM news_categories c ORDER BY c.urutan ASC'
);

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Daftar Kategori</h2>
            </div>
            <?php if ($items): ?>
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Berita</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $c): ?>
                                <tr>
                                    <td class="tabular text-slate-400"><?= (int) $c['urutan'] ?></td>
                                    <td>
                                        <span class="flex items-center gap-1.5 font-semibold text-on-surface">
                                            <span class="material-symbols-outlined text-[16px] text-primary-container"><?= e($c['ikon']) ?></span>
                                            <?= e($c['nama']) ?>
                                        </span>
                                        <?php if ($c['deskripsi']): ?>
                                            <span class="text-[11px] text-slate-500"><?= e($c['deskripsi']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-slate-500"><?= e($c['slug']) ?></td>
                                    <td class="tabular"><?= (int) $c['jumlah'] ?></td>
                                    <td><?= admin_actions(
                                            base_url('admin/kategori.php?id=' . (int) $c['id']),
                                            base_url('admin/kategori.php?id=' . (int) $c['id']),
                                            'Hapus kategori "' . $c['nama'] . '"?'
                                        ) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?php admin_empty('Belum ada kategori.', 'category'); ?>
            <?php endif; ?>
        </div>
    </div>


    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
            <?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?>
        </h2>
        <form method="post" class="flex flex-col gap-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">

            <div>
                <label for="nama" class="field-label">Nama <span class="text-danger">*</span></label>
                <input type="text" id="nama" name="nama" class="field-input" required maxlength="80"
                       value="<?= e($edit['nama'] ?? '') ?>">
            </div>
            <div>
                <label for="slug" class="field-label">Slug</label>
                <input type="text" id="slug" name="slug" class="field-input" maxlength="80"
                       value="<?= e($edit['slug'] ?? '') ?>" placeholder="otomatis dari nama">
            </div>
            <div>
                <label for="deskripsi" class="field-label">Deskripsi</label>
                <input type="text" id="deskripsi" name="deskripsi" class="field-input" maxlength="255"
                       value="<?= e($edit['deskripsi'] ?? '') ?>">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="ikon" class="field-label">Ikon</label>
                    <input type="text" id="ikon" name="ikon" class="field-input" maxlength="60"
                           value="<?= e($edit['ikon'] ?? 'newspaper') ?>">
                </div>
                <div>
                    <label for="urutan" class="field-label">Urutan</label>
                    <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                           value="<?= (int) ($edit['urutan'] ?? 0) ?>">
                </div>
            </div>
            <div>
                <label for="warna" class="field-label">Warna</label>
                <select id="warna" name="warna" class="field-input">
                    <?php foreach (['primary', 'secondary', 'success', 'danger', 'gold'] as $w): ?>
                        <option value="<?= $w ?>" <?= ($edit['warna'] ?? 'primary') === $w ? 'selected' : '' ?>><?= ucfirst($w) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-md flex-1">
                    <span class="material-symbols-outlined text-[18px]"><?= $edit ? 'save' : 'add' ?></span>
                    <?= $edit ? 'Simpan' : 'Tambah' ?>
                </button>
                <?php if ($edit): ?>
                    <a href="<?= e(base_url('admin/kategori.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

