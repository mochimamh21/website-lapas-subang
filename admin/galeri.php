<?php
/**
 * CMS — Galeri Foto & Video.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('galeri');

$page_title  = 'Galeri Foto & Video';
$active_menu = 'galeri';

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
        $ids  = array_values(array_filter(array_map('intval', (array) ($_POST['ids'] ?? []))));
        $bulk = (string) $bulkAksi;

        if (!$ids) {
            flash('warning', 'Pilih minimal satu media.');
            redirect('admin/galeri.php');
        }

        if (!in_array($bulk, ['aktif', 'nonaktif', 'feature', 'unfeature', 'hapus'], true)) {
            flash('warning', 'Pilih aksi yang ingin diterapkan.');
            redirect('admin/galeri.php');
        }

        $jumlah = 0;

        foreach ($ids as $bulkId) {
            $row = fetch_one('SELECT * FROM gallery WHERE id = ?', [$bulkId]);
            if (!$row) {
                continue;
            }

            switch ($bulk) {
                case 'aktif':
                    db_update('gallery', ['is_active' => 1], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'nonaktif':
                    db_update('gallery', ['is_active' => 0], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'feature':
                    db_update('gallery', ['is_featured' => 1], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'unfeature':
                    db_update('gallery', ['is_featured' => 0], 'id = :wid', ['wid' => $bulkId]);
                    break;

                case 'hapus':
                    if ($row['file']) {
                        delete_upload($row['file']);
                    }
                    if (!empty($row['thumb'])) {
                        delete_upload($row['thumb']);
                    }
                    db_delete('gallery', 'id = ?', [$bulkId]);
                    break;

                default:
                    continue 2;
            }

            $jumlah++;
        }

        log_activity('bulk', 'galeri', null, 'Bulk ' . $bulk . ' pada ' . $jumlah . ' media');

        $label = [
            'aktif'     => 'diaktifkan',
            'nonaktif'  => 'dinonaktifkan',
            'feature'   => 'dijadikan unggulan',
            'unfeature' => 'dilepas dari unggulan',
            'hapus'     => 'dihapus',
        ][$bulk] ?? 'diproses';

        flash('success', $jumlah . ' media berhasil ' . $label . '.');
        redirect('admin/galeri.php');
    }

    if (input('aksi') === 'hapus') {
        $row = $id ? fetch_one('SELECT * FROM gallery WHERE id = ?', [$id]) : null;
        if ($row) {
            if ($row['file']) {
                delete_upload($row['file']);
            }
            if (!empty($row['thumb'])) {
                delete_upload($row['thumb']);
            }
            db_delete('gallery', 'id = ?', [$id]);
            log_activity('hapus', 'galeri', $id, 'Hapus media: ' . $row['judul']);
            flash('success', 'Media dihapus.');
        } else {
            flash('warning', 'Media tidak ditemukan. Muat ulang halaman lalu coba lagi.');
        }
        redirect('admin/galeri.php');
    }

    $judul = input('judul');
    $tipe  = input('tipe', 'foto');
    if (mb_strlen($judul) < 3) {
        flash('error', 'Judul minimal 3 karakter.');
        redirect('admin/galeri.php');
    }

    $data = [
        'album_id'         => input_int('album_id') ?: null,
        'judul'            => $judul,
        'deskripsi'        => input('deskripsi') ?: null,
        'tipe'             => in_array($tipe, ['foto', 'video', 'instagram'], true) ? $tipe : 'foto',
        'video_url'        => input('video_url') ?: null,
        'tanggal_kegiatan' => input('tanggal_kegiatan') ?: null,
        'is_featured'      => isset($_POST['is_featured']) ? 1 : 0,
        'is_active'        => isset($_POST['is_active']) ? 1 : 0,
        'urutan'           => input_int('urutan'),
    ];

    // validasi URL Instagram
    if ($data['tipe'] === 'instagram') {
        if (!ig_is_valid((string) $data['video_url'])) {
            flash('error', 'URL Instagram tidak valid. Contoh: https://www.instagram.com/p/ABC123/');
            redirect('admin/galeri.php' . ($id ? '?aksi=ubah&id=' . $id : '?aksi=baru'));
        }
        $data['video_url'] = ig_canonical((string) $data['video_url']);
    }

    // validasi & konversi otomatis URL YouTube (watch/youtu.be/shorts -> embed)
    if ($data['tipe'] === 'video') {
        if (!yt_is_valid((string) $data['video_url'])) {
            flash('error', 'URL YouTube tidak valid. Contoh: https://www.youtube.com/watch?v=ABC123XYZ');
            redirect('admin/galeri.php' . ($id ? '?aksi=ubah&id=' . $id : '?aksi=baru'));
        }
        $data['video_url'] = yt_canonical((string) $data['video_url']);
    }

    if (!empty($_FILES['file']['name'])) {
        $file = upload_file($_FILES['file'], 'media');
        if ($file) {
            if ($id) {
                $old = fetch_one('SELECT file, thumb FROM gallery WHERE id = ?', [$id]);
                if ($old && $old['file']) {
                    delete_upload($old['file']);
                }
                if ($old && !empty($old['thumb'])) {
                    delete_upload($old['thumb']);
                }
            }
            $data['file'] = $file;

            // buat thumbnail untuk grid
            $thumb = img_thumbnail(
                rtrim(UPLOAD_PATH, '/\\') . '/media/' . $file,
                rtrim(UPLOAD_PATH, '/\\') . '/media'
            );
            if ($thumb) {
                $data['thumb'] = $thumb;
            }
        }
    }

    if ($id) {
        db_update('gallery', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Media diperbarui.');
    } else {
        db_insert('gallery', $data);
        flash('success', 'Media ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'galeri', $id ?: null, 'Media: ' . $judul);
    redirect('admin/galeri.php');
}

$edit   = $id ? fetch_one('SELECT * FROM gallery WHERE id = ?', [$id]) : [];
$albums = fetch_all('SELECT * FROM gallery_albums ORDER BY urutan ASC');
$tipeFilter = input('tipe', '');
$where  = '1=1';
$params = [];
if (in_array($tipeFilter, ['foto', 'video', 'instagram'], true)) {
    $where .= ' AND g.tipe = ?';
    $params[] = $tipeFilter;
}
$items = fetch_all(
    "SELECT g.*, a.nama AS album_nama
     FROM gallery g LEFT JOIN gallery_albums a ON a.id = g.album_id
     WHERE {$where}
     ORDER BY g.tipe ASC, g.urutan ASC",
    $params
);

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="mb-3 flex gap-2">
            <?php foreach (['' => 'Semua', 'foto' => 'Foto', 'video' => 'Video', 'instagram' => 'Instagram'] as $k => $v): ?>
                <a href="<?= e(base_url('admin/galeri.php' . ($k ? '?tipe=' . $k : ''))) ?>"
                   class="badge <?= $tipeFilter === $k ? 'bg-primary-container text-on-primary' : 'bg-surface-container text-slate-600 hover:bg-surface-container-high' ?>">
                    <?= $v ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <?php if ($items): ?>
                <form method="post" id="formBulkGaleri">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="bulk">

                    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 bg-surface-container-low px-4 py-2.5">
                        <label class="flex items-center gap-2 text-label-md font-label-md text-slate-600">
                            <input type="checkbox" id="checkAllGaleri" class="rounded border-slate-300">
                            Pilih semua
                        </label>
                        <span class="text-label-md font-label-md text-slate-500">
                            <span id="bulkCountGaleri" class="tabular font-bold text-primary-container">0</span> dipilih
                        </span>
                        <div class="ml-auto flex flex-wrap items-center gap-1.5">
                            <select name="bulk_action" id="bulkActionGaleri" class="field-input !h-9 w-auto !py-0 text-label-md">
                                <option value="">— Pilih aksi —</option>
                                <option value="aktif">Aktifkan</option>
                                <option value="nonaktif">Nonaktifkan</option>
                                <option value="feature">Jadikan Unggulan</option>
                                <option value="unfeature">Lepas Unggulan</option>
                                <option value="hapus">Hapus</option>
                            </select>
                            <button type="submit" id="bulkApplyGaleri" disabled
                                    class="btn btn-primary btn-md !h-9 !px-3 !text-label-md disabled:opacity-40">
                                <span class="material-symbols-outlined text-[16px]">done_all</span>
                                Terapkan
                            </button>
                        </div>
                    </div>

                <div class="grid grid-cols-2 gap-3 p-3 sm:grid-cols-3">
                    <?php foreach ($items as $g): ?>
                        <figure class="overflow-hidden rounded-lg border border-slate-200">
                            <div class="relative aspect-[4/3] bg-surface-container">
                                <?php if ($g['tipe'] === 'video'): ?>
                                    <div class="flex h-full items-center justify-center bg-primary-container text-on-primary">
                                        <span class="material-symbols-outlined text-[32px]">smart_display</span>
                                    </div>
                                <?php elseif ($g['tipe'] === 'instagram'): ?>
                                    <div class="relative h-full w-full">
                                        <img src="<?= e(ig_thumbnail((string) $g['video_url']) ?: asset('img/galeri-kegiatan.jpg')) ?>"
                                             alt="<?= e($g['judul']) ?>" class="h-full w-full object-cover"
                                             onerror="this.style.display='none'">
                                        <span class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#833ab4]/70 via-[#fd1d1d]/60 to-[#fcb045]/70">
                                            <span class="material-symbols-outlined text-[30px] text-white">photo_camera</span>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <img src="<?= e($g['thumb'] ? upload_url($g['thumb']) : ($g['file'] ? upload_url($g['file']) : asset('img/galeri-kegiatan.jpg'))) ?>"
                                         alt="<?= e($g['judul']) ?>" class="h-full w-full object-cover">
                                <?php endif; ?>
                                <label class="absolute right-1.5 top-1.5 flex h-6 w-6 cursor-pointer items-center justify-center rounded bg-white/90 shadow-sm">
                                    <input type="checkbox" name="ids[]" value="<?= (int) $g['id'] ?>"
                                           class="checkRowGaleri rounded border-slate-300"
                                           aria-label="Pilih <?= e($g['judul']) ?>">
                                </label>

                                <?php if (!$g['is_active']): ?>
                                    <span class="absolute left-1.5 top-1.5 badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                                <?php if ($g['is_featured']): ?>
                                    <span class="absolute bottom-1.5 left-1.5 badge badge-gold">Unggulan</span>
                                <?php endif; ?>
                            </div>
                            <figcaption class="p-2">
                                <p class="text-body-sm font-semibold leading-snug text-on-surface line-clamp-2"><?= e($g['judul']) ?></p>
                                <p class="text-[11px] text-slate-500"><?= e($g['album_nama'] ?? '-') ?></p>
                                <div class="mt-1 flex items-center justify-between">
                                    <span class="text-[11px] text-slate-400"><?= e(tanggal_id($g['tanggal_kegiatan'])) ?></span>
                                    <?= admin_row_actions(
                                        base_url('admin/galeri.php?aksi=ubah&id=' . (int) $g['id']),
                                        base_url('admin/galeri.php?id=' . (int) $g['id']),
                                        'Hapus media "' . $g['judul'] . '"?'
                                    ) ?>
                                </div>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
                </form>
            <?php else: ?>
                <?php admin_empty('Belum ada media pada filter ini.', 'photo_library'); ?>
            <?php endif; ?>
        </div>
    </div>


    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
            <?= $id ? 'Ubah Media' : 'Tambah Media' ?>
        </h2>
        <form method="post" enctype="multipart/form-data" class="flex flex-col gap-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">

            <div>
                <label for="judul" class="field-label">Judul <span class="text-danger">*</span></label>
                <input type="text" id="judul" name="judul" class="field-input" required maxlength="160"
                       value="<?= e(field_value($edit, 'judul')) ?>">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="tipe" class="field-label">Tipe</label>
                    <select id="tipe" name="tipe" class="field-input">
                        <option value="foto" <?= field_value($edit, 'tipe', 'foto') === 'foto' ? 'selected' : '' ?>>Foto (unggah)</option>
                        <option value="video" <?= field_value($edit, 'tipe') === 'video' ? 'selected' : '' ?>>Video (YouTube)</option>
                        <option value="instagram" <?= field_value($edit, 'tipe') === 'instagram' ? 'selected' : '' ?>>Instagram (URL)</option>
                    </select>
                </div>
                <div>
                    <label for="album_id" class="field-label">Album</label>
                    <select id="album_id" name="album_id" class="field-input">
                        <option value="">—</option>
                        <?php foreach ($albums as $a): ?>
                            <option value="<?= (int) $a['id'] ?>" <?= (string) field_value($edit, 'album_id') === (string) $a['id'] ? 'selected' : '' ?>>
                                <?= e($a['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label for="deskripsi" class="field-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="2" class="field-textarea" maxlength="500"><?= e(field_value($edit, 'deskripsi')) ?></textarea>
            </div>

            <div data-for="foto">
                <label for="file" class="field-label">Berkas Foto</label>
                <input type="file" id="file" name="file" accept="image/*"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
                <p class="field-hint">Otomatis dikompres (maks. 1600px, WebP). Kosongkan jika tidak ingin mengganti.</p>
            </div>

            <div data-for="video">
                <label for="video_url" class="field-label">URL Video YouTube</label>
                <input type="url" id="video_url" name="video_url" class="field-input" maxlength="255"
                       value="<?= e(field_value($edit, 'tipe') === 'video' ? field_value($edit, 'video_url') : '') ?>"
                       placeholder="https://www.youtube.com/watch?v=...">
                <p class="field-hint">Boleh paste link apa saja dari YouTube (watch, youtu.be, shorts) — otomatis diubah ke format embed.</p>
            </div>

            <div data-for="instagram">
                <label for="ig_url" class="field-label">URL Post Instagram</label>
                <input type="url" id="ig_url" name="video_url" class="field-input" maxlength="255"
                       value="<?= e(field_value($edit, 'tipe') === 'instagram' ? field_value($edit, 'video_url') : '') ?>"
                       placeholder="https://www.instagram.com/p/ABC123/">
                <p class="field-hint">Tempel tautan postingan. Tidak memakai penyimpanan server.</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="tanggal_kegiatan" class="field-label">Tanggal</label>
                    <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan" class="field-input"
                           value="<?= e(field_value($edit, 'tanggal_kegiatan')) ?>">
                </div>
                <div>
                    <label for="urutan" class="field-label">Urutan</label>
                    <input type="number" id="urutan" name="urutan" class="field-input" min="0"
                           value="<?= (int) field_value($edit, 'urutan', 0) ?>">
                </div>
            </div>
            <label class="flex items-center gap-2 text-body-sm text-slate-600">
                <input type="checkbox" name="is_featured" value="1" <?= field_value($edit, 'is_featured') ? 'checked' : '' ?>>
                Tampilkan sebagai unggulan
            </label>
            <label class="flex items-center gap-2 text-body-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" <?= field_value($edit, 'is_active', 1) ? 'checked' : '' ?>>
                Aktif di website
            </label>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-md flex-1">
                    <span class="material-symbols-outlined text-[18px]">save</span> Simpan
                </button>
                <?php if ($id): ?>
                    <a href="<?= e(base_url('admin/galeri.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var tipe = document.getElementById('tipe');
    if (!tipe) return;

    function sync() {
        var val = tipe.value;
        document.querySelectorAll('[data-for]').forEach(function (el) {
            var active = el.getAttribute('data-for') === val;
            el.style.display = active ? '' : 'none';
            // nonaktifkan input di bagian tersembunyi agar tidak ikut terkirim
            el.querySelectorAll('input, select, textarea').forEach(function (f) {
                f.disabled = !active;
            });
        });
    }

    tipe.addEventListener('change', sync);
    sync();
})();
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

