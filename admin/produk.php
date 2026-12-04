<?php
/**
 * CMS — Produk SAE / Karya WBP.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('produk');

$page_title  = 'Produk SAE & Karya WBP';
$active_menu = 'produk';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        $row = fetch_one('SELECT * FROM products WHERE id = ?', [$id]);
        if ($row) {
            if ($row['gambar']) {
                delete_upload($row['gambar']);
            }
            db_delete('products', 'id = ?', [$id]);
            flash('success', 'Produk dihapus.');
        }
        redirect('admin/produk.php');
    }

    $nama = input('nama');
    if (mb_strlen($nama) < 3) {
        flash('error', 'Nama produk minimal 3 karakter.');
        redirect('admin/produk.php' . ($id ? '?id=' . $id : ''));
    }

    $data = [
        'nama'      => $nama,
        'kategori'  => input('kategori') ?: null,
        'deskripsi' => input('deskripsi') ?: null,
        'harga'     => input('harga') !== '' ? (float) input('harga') : null,
        'satuan'    => input('satuan') ?: 'pcs',
        'kontak_wa' => only_digits(input('kontak_wa')) ?: null,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'urutan'    => input_int('urutan'),
    ];

    if (!empty($_FILES['gambar']['name'])) {
        $img = upload_file($_FILES['gambar'], 'media');
        if ($img) {
            if ($id) {
                $old = fetch_one('SELECT gambar FROM products WHERE id = ?', [$id]);
                if ($old && $old['gambar']) {
                    delete_upload($old['gambar']);
                }
            }
            $data['gambar'] = $img;
        }
    }

    if ($id) {
        db_update('products', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Produk diperbarui.');
    } else {
        db_insert('products', $data);
        flash('success', 'Produk ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'produk', $id ?: null, 'Produk: ' . $nama);
    redirect('admin/produk.php');
}

$edit  = $id ? fetch_one('SELECT * FROM products WHERE id = ?', [$id]) : [];
$items = fetch_all('SELECT * FROM products ORDER BY urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <?php if ($items): ?>
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $p): ?>
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <img src="<?= e($p['gambar'] ? upload_url($p['gambar']) : asset('img/galeri-kerajinan.jpg')) ?>"
                                                 alt="" class="h-10 w-10 rounded-lg object-cover">
                                            <span class="font-semibold text-on-surface"><?= e($p['nama']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= e($p['kategori'] ?: '-') ?></td>
                                    <td class="whitespace-nowrap tabular"><?= $p['harga'] ? e(rupiah($p['harga'])) : '-' ?></td>
                                    <td>
                                        <span class="badge <?= $p['is_active'] ? 'badge-success' : 'badge-neutral' ?>">
                                            <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td><?= admin_actions(
                                            base_url('admin/produk.php?id=' . (int) $p['id']),
                                            base_url('admin/produk.php?id=' . (int) $p['id']),
                                            'Hapus produk "' . $p['nama'] . '"?'
                                        ) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?php admin_empty('Belum ada produk.', 'storefront'); ?>
            <?php endif; ?>
        </div>
    </div>


    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
            <?= $id ? 'Ubah Produk' : 'Tambah Produk' ?>
        </h2>
        <form method="post" enctype="multipart/form-data" class="flex flex-col gap-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">

            <div>
                <label for="nama" class="field-label">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" id="nama" name="nama" class="field-input" required maxlength="140"
                       value="<?= e(field_value($edit, 'nama')) ?>">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="kategori" class="field-label">Kategori</label>
                    <input type="text" id="kategori" name="kategori" class="field-input" maxlength="80"
                           value="<?= e(field_value($edit, 'kategori')) ?>">
                </div>
                <div>
                    <label for="satuan" class="field-label">Satuan</label>
                    <input type="text" id="satuan" name="satuan" class="field-input" maxlength="30"
                           value="<?= e(field_value($edit, 'satuan', 'pcs')) ?>">
                </div>
            </div>
            <div>
                <label for="deskripsi" class="field-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="field-textarea"><?= e(field_value($edit, 'deskripsi')) ?></textarea>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="harga" class="field-label">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" class="field-input tabular" min="0" step="500"
                           value="<?= e(field_value($edit, 'harga')) ?>">
                </div>
                <div>
                    <label for="urutan" class="field-label">Urutan</label>
                    <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                           value="<?= (int) field_value($edit, 'urutan', 0) ?>">
                </div>
            </div>
            <div>
                <label for="kontak_wa" class="field-label">Kontak WhatsApp</label>
                <input type="text" id="kontak_wa" name="kontak_wa" class="field-input tabular" maxlength="30"
                       value="<?= e(field_value($edit, 'kontak_wa')) ?>" placeholder="628112345789">
            </div>
            <div>
                <label for="gambar" class="field-label">Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
            </div>
            <label class="flex items-center gap-2 text-body-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" <?= field_value($edit, 'is_active', 1) ? 'checked' : '' ?>>
                Tampilkan di website
            </label>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-md flex-1">
                    <span class="material-symbols-outlined text-[18px]">save</span> Simpan
                </button>
                <?php if ($id): ?>
                    <a href="<?= e(base_url('admin/produk.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

