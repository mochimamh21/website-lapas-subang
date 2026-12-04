<?php
/**
 * CMS — Sejarah, timeline & halaman statis profil.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('profil');

$page_title  = 'Sejarah & Tupoksi';
$active_menu = 'profil';

$idTimeline = input_int('hapus_timeline');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $aksi = input('aksi_post');

    if ($aksi === 'hapus_timeline') {
        db_delete('history_timeline', 'id = ?', [input_int('id')]);
        flash('success', 'Timeline dihapus.');
        redirect('admin/profil.php');
    }

    if ($aksi === 'timeline') {
        $data = [
            'periode'   => input('periode') ?: '-',
            'judul'     => input('judul') ?: '-',
            'deskripsi' => input('deskripsi') ?: null,
            'urutan'    => input_int('urutan'),
        ];
        $tid = input_int('id');
        if ($tid) {
            db_update('history_timeline', $data, 'id = :wid', ['wid' => $tid]);
            flash('success', 'Timeline diperbarui.');
        } else {
            db_insert('history_timeline', $data);
            flash('success', 'Timeline ditambahkan.');
        }
        redirect('admin/profil.php');
    }

    if ($aksi === 'page') {
        $slug    = input('slug');
        $judul   = input('judul');
        $konten  = (string) ($_POST['konten'] ?? '');
        $ringkas = input('ringkasan');

        if (!in_array($slug, ['profil-sambutan', 'visi-misi', 'tupoksi', 'sejarah'], true)) {
            flash('error', 'Halaman tidak valid.');
            redirect('admin/profil.php');
        }

        $exists = fetch_one('SELECT id FROM pages WHERE slug = ?', [$slug]);
        if ($exists) {
            db_update('pages', [
                'judul'     => $judul,
                'ringkasan' => $ringkas ?: null,
                'konten'    => $konten,
            ], 'id = :wid', ['wid' => $exists['id']]);
        } else {
            db_insert('pages', [
                'slug'      => $slug,
                'judul'     => $judul,
                'ringkasan' => $ringkas ?: null,
                'konten'    => $konten,
            ]);
        }
        log_activity('ubah', 'profil', null, 'Halaman: ' . $slug);
        flash('success', 'Halaman diperbarui.');
        redirect('admin/profil.php');
    }
}

$slugEdit = input('page', 'visi-misi');
if (!in_array($slugEdit, ['profil-sambutan', 'visi-misi', 'tupoksi', 'sejarah'], true)) {
    $slugEdit = 'visi-misi';
}
$pageRow = fetch_one('SELECT * FROM pages WHERE slug = ?', [$slugEdit]) ?: [];

$idTimelineEdit = input_int('timeline');
$timelineEdit = $idTimelineEdit ? fetch_one('SELECT * FROM history_timeline WHERE id = ?', [$idTimelineEdit]) : [];

$timeline = fetch_all('SELECT * FROM history_timeline ORDER BY urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Halaman Statis</h2>
                <div class="flex flex-wrap gap-1">
                    <?php foreach (['visi-misi' => 'Visi & Misi', 'tupoksi' => 'Tupoksi', 'sejarah' => 'Sejarah', 'profil-sambutan' => 'Sambutan'] as $k => $v): ?>
                        <a href="<?= e(base_url('admin/profil.php?page=' . $k)) ?>"
                           class="badge <?= $slugEdit === $k ? 'bg-primary-container text-on-primary' : 'bg-surface-container text-slate-600 hover:bg-surface-container-high' ?>">
                            <?= e($v) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <form method="post" class="flex flex-col gap-3 p-4">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi_post" value="page">
                <input type="hidden" name="slug" value="<?= e($slugEdit) ?>">

                <div>
                    <label for="judul" class="field-label">Judul Halaman</label>
                    <input type="text" id="judul" name="judul" class="field-input" maxlength="160"
                           value="<?= e($pageRow['judul'] ?? '') ?>">
                </div>
                <div>
                    <label for="ringkasan" class="field-label">Ringkasan</label>
                    <input type="text" id="ringkasan" name="ringkasan" class="field-input" maxlength="255"
                           value="<?= e($pageRow['ringkasan'] ?? '') ?>">
                </div>
                <div>
                    <label for="konten" class="field-label">Konten (HTML)</label>
                    <textarea id="konten" name="konten" rows="14" class="field-textarea font-mono text-[13px]"><?= e($pageRow['konten'] ?? '') ?></textarea>
                    <p class="field-hint">Gunakan tag &lt;p&gt;, &lt;h3&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;.</p>
                </div>
                <button type="submit" class="btn btn-primary btn-md self-start">
                    <span class="material-symbols-outlined text-[18px]">save</span> Simpan Halaman
                </button>
            </form>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <?php include __DIR__ . '/includes/timeline-admin.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

