<?php
/**
 * CMS — Template Surat untuk keluarga WBP.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('surat');

$page_title  = 'Template Surat';
$active_menu = 'surat';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        $row = fetch_one('SELECT * FROM letter_templates WHERE id = ?', [$id]);
        if ($row) {
            if ($row['file']) {
                delete_upload($row['file'], 'surat');
            }
            db_delete('letter_templates', 'id = ?', [$id]);
            log_activity('hapus', 'surat', $id, 'Hapus template: ' . $row['nama']);
            flash('success', 'Template surat dihapus.');
        }
        redirect('admin/surat.php');
    }

    $nama = input('nama');
    if (mb_strlen($nama) < 3) {
        flash('error', 'Nama template minimal 3 karakter.');
        redirect('admin/surat.php' . ($id ? '?id=' . $id : ''));
    }

    $data = [
        'grup'      => in_array(input('grup'), ['surat', 'dokumen'], true) ? input('grup') : 'surat',
        'nama'      => $nama,
        'deskripsi' => input('deskripsi') ?: null,
        'kategori'  => input('kategori') ?: 'umum',
        'ukuran'    => input('ukuran') ?: null,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'urutan'    => input_int('urutan'),
    ];

    if (!empty($_FILES['file']['name'])) {
        $file = upload_file($_FILES['file'], 'surat', ['pdf', 'doc', 'docx']);
        if ($file) {
            if ($id) {
                $old = fetch_one('SELECT file FROM letter_templates WHERE id = ?', [$id]);
                if ($old && $old['file']) {
                    delete_upload($old['file'], 'surat');
                }
            }
            $data['file'] = $file;
            if (!$data['ukuran']) {
                $size = filesize(UPLOAD_PATH . '/surat/' . $file);
                $data['ukuran'] = $size > 1048576
                    ? round($size / 1048576, 1) . ' MB'
                    : round($size / 1024) . ' KB';
            }
        }
    }

    if ($id) {
        db_update('letter_templates', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Template diperbarui.');
    } else {
        db_insert('letter_templates', $data);
        flash('success', 'Template ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'surat', $id ?: null, 'Template: ' . $nama);
    redirect('admin/surat.php');
}

$edit  = $id ? fetch_one('SELECT * FROM letter_templates WHERE id = ?', [$id]) : [];
$items = fetch_all('SELECT * FROM letter_templates ORDER BY urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Daftar Template (<?= count($items) ?>)</h2>
                <span class="badge badge-neutral">PDF / DOC</span>
            </div>
            <?php if ($items): ?>
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Grup</th>
                                <th>Berkas</th>
                                <th>Unduhan</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $t): ?>
                                <tr>
                                    <td class="max-w-xs">
                                        <span class="block font-semibold text-on-surface line-clamp-2"><?= e($t['nama']) ?></span>
                                        <span class="text-[11px] text-slate-500 line-clamp-1"><?= e($t['deskripsi'] ?: '-') ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?= ($t['grup'] ?? 'surat') === 'dokumen' ? 'badge-gold' : 'badge-neutral' ?>">
                                            <?= ($t['grup'] ?? 'surat') === 'dokumen' ? 'Dokumen' : 'Surat' ?>
                                        </span>
                                        <span class="block text-[11px] text-slate-500"><?= e(ucfirst($t['kategori'])) ?></span>
                                    </td>
                                    <td class="whitespace-nowrap text-slate-600">
                                        <?= $t['file'] ? e($t['ukuran'] ?: '-') : '<span class="text-slate-400">belum ada</span>' ?>
                                    </td>
                                    <td class="tabular"><?= number_format((int) $t['unduhan'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge <?= $t['is_active'] ? 'badge-success' : 'badge-neutral' ?>">
                                            <?= $t['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1">
                                            <?php if ($t['file']): ?>
                                                <a href="<?= e(base_url('unduh-surat.php?id=' . (int) $t['id'])) ?>" target="_blank"
                                                   class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Unduh">
                                                    <span class="material-symbols-outlined text-[18px]">download</span>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= e(base_url('admin/surat.php?id=' . (int) $t['id'])) ?>"
                                               class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Ubah">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                            </a>
                                            <form method="post" class="inline" data-delete="Hapus template ini?">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-danger-container hover:text-danger" title="Hapus">
                                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?php admin_empty('Belum ada template surat. Tambahkan melalui form di samping.', 'description'); ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?php include __DIR__ . '/includes/form-surat.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

