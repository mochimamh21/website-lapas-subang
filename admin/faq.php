<?php
/**
 * CMS — FAQ.
 * Dokumen & template unduhan dikelola di menu Template Surat.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('faq');

$page_title  = 'FAQ';
$active_menu = 'faq';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        db_delete('faqs', 'id = ?', [$id]);
        log_activity('hapus', 'faq', $id, 'Hapus FAQ');
        flash('success', 'FAQ dihapus.');
        redirect('admin/faq.php');
    }

    $pertanyaan = input('pertanyaan');
    $jawaban    = (string) ($_POST['jawaban'] ?? '');

    if (mb_strlen($pertanyaan) < 5) {
        flash('error', 'Pertanyaan minimal 5 karakter.');
        redirect('admin/faq.php');
    }

    $data = [
        'kategori'   => input('kategori') ?: 'umum',
        'pertanyaan' => $pertanyaan,
        'jawaban'    => $jawaban,
        'urutan'     => input_int('urutan'),
        'is_active'  => isset($_POST['is_active']) ? 1 : 0,
    ];

    if ($id) {
        db_update('faqs', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'FAQ diperbarui.');
    } else {
        db_insert('faqs', $data);
        flash('success', 'FAQ ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'faq', $id ?: null, 'FAQ: ' . $pertanyaan);
    redirect('admin/faq.php');
}

$editFaq = input('edit_faq') ? fetch_one('SELECT * FROM faqs WHERE id = ?', [input_int('edit_faq')]) : [];
$faqs    = fetch_all('SELECT * FROM faqs ORDER BY kategori ASC, urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Daftar FAQ (<?= count($faqs) ?>)</h2>
                <a href="<?= e(base_url('admin/surat.php')) ?>" class="text-label-md font-bold text-primary-container hover:underline">
                    Kelola dokumen &rarr;
                </a>
            </div>
            <?php if ($faqs): ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($faqs as $f): ?>
                        <li class="px-4 py-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="badge badge-neutral"><?= e($f['kategori']) ?></span>
                                    <?php if (!$f['is_active']): ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                    <?php endif; ?>
                                    <p class="mt-1 text-body-md font-semibold text-on-surface"><?= e($f['pertanyaan']) ?></p>
                                    <p class="text-body-sm text-slate-500 line-clamp-2"><?= e($f['jawaban']) ?></p>
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
                                    <a href="<?= e(base_url('admin/faq.php?edit_faq=' . (int) $f['id'])) ?>"
                                       class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-primary-container">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </a>
                                    <form method="post" class="inline" data-delete="Hapus FAQ ini?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-danger-container hover:text-danger">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <?php admin_empty('Belum ada FAQ.', 'help'); ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?php include __DIR__ . '/includes/form-faq.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

