<?php
/**
 * CMS — Pengaturan Footer (teks + tautan).
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('footer');

$page_title  = 'Pengaturan Footer';
$active_menu = 'footer';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $mode = input('mode', 'teks');

    // ---------- simpan teks footer ----------
    if ($mode === 'teks') {
        $texts = [
            'footer_about'         => (string) ($_POST['footer_about'] ?? ''),
            'footer_badge'         => input('footer_badge'),
            'footer_title_layanan' => input('footer_title_layanan'),
            'footer_title_tautan'  => input('footer_title_tautan'),
            'footer_copyright'     => input('footer_copyright'),
            'footer_note'          => input('footer_note'),
        ];

        foreach ($texts as $key => $value) {
            if (fetch_count('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key])) {
                db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$value, $key]);
            } else {
                db_insert('settings', [
                    'setting_key'   => $key,
                    'setting_value' => $value,
                    'setting_group' => 'footer',
                ]);
            }
        }

        log_activity('ubah', 'footer', null, 'Perbarui teks footer');
        flash('success', 'Teks footer berhasil disimpan.');
        redirect('admin/footer.php');
    }

    // ---------- hapus tautan ----------
    if ($mode === 'hapus') {
        db_delete('footer_links', 'id = ?', [$id]);
        log_activity('hapus', 'footer', $id, 'Hapus tautan footer');
        flash('success', 'Tautan footer dihapus.');
        redirect('admin/footer.php');
    }

    // ---------- simpan tautan ----------
    $label = input('label');
    $url   = input('url');
    $grup  = input('grup', 'layanan');

    if (mb_strlen($label) < 2 || mb_strlen($url) < 2) {
        flash('error', 'Label dan URL wajib diisi.');
        redirect('admin/footer.php' . ($id ? '?id=' . $id : ''));
    }
    if (!in_array($grup, ['layanan', 'tautan'], true)) {
        $grup = 'layanan';
    }

    $data = [
        'grup'        => $grup,
        'label'       => $label,
        'url'         => $url,
        'is_external' => isset($_POST['is_external']) ? 1 : 0,
        'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        'urutan'      => input_int('urutan'),
    ];

    if ($id) {
        db_update('footer_links', $data, 'id = :wid', ['wid' => $id]);
        flash('success', 'Tautan footer diperbarui.');
    } else {
        db_insert('footer_links', $data);
        flash('success', 'Tautan footer ditambahkan.');
    }
    log_activity($id ? 'ubah' : 'tambah', 'footer', $id ?: null, 'Tautan footer: ' . $label);
    redirect('admin/footer.php');
}

$edit  = $id ? fetch_one('SELECT * FROM footer_links WHERE id = ?', [$id]) : [];
$links = fetch_all('SELECT * FROM footer_links ORDER BY grup ASC, urutan ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">

    <!-- Teks footer -->
    <div class="xl:col-span-2">
        <form method="post" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="teks">

            <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Teks Footer</h2>

            <div class="flex flex-col gap-3">
                <div>
                    <label for="footer_about" class="field-label">Tentang Singkat</label>
                    <textarea id="footer_about" name="footer_about" rows="3" class="field-textarea" maxlength="400"><?= e(setting('footer_about', '')) ?></textarea>
                    <p class="field-hint">Muncul di bawah logo pada kolom pertama.</p>
                </div>
                <div>
                    <label for="footer_badge" class="field-label">Badge di Bawah Tentang</label>
                    <input type="text" id="footer_badge" name="footer_badge" class="field-input" maxlength="120"
                           value="<?= e(setting('footer_badge', '')) ?>">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="footer_title_layanan" class="field-label">Judul Kolom Layanan</label>
                        <input type="text" id="footer_title_layanan" name="footer_title_layanan" class="field-input" maxlength="60"
                               value="<?= e(setting('footer_title_layanan', 'Layanan Prioritas')) ?>">
                    </div>
                    <div>
                        <label for="footer_title_tautan" class="field-label">Judul Kolom Tautan</label>
                        <input type="text" id="footer_title_tautan" name="footer_title_tautan" class="field-input" maxlength="60"
                               value="<?= e(setting('footer_title_tautan', 'Tautan Resmi')) ?>">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="footer_copyright" class="field-label">Teks Hak Cipta</label>
                        <input type="text" id="footer_copyright" name="footer_copyright" class="field-input" maxlength="120"
                               value="<?= e(setting('footer_copyright', 'Hak Cipta Dilindungi.')) ?>">
                    </div>
                    <div>
                        <label for="footer_note" class="field-label">Teks Catatan Kanan</label>
                        <input type="text" id="footer_note" name="footer_note" class="field-input" maxlength="120"
                               value="<?= e(setting('footer_note', 'Keamanan Informasi SPBE')) ?>">
                    </div>
                </div>
                <p class="rounded-lg bg-surface-container-low px-3 py-2 text-body-sm text-slate-500">
                    <span class="material-symbols-outlined align-middle text-[16px]">info</span>
                    Alamat, telepon, dan email diambil otomatis dari menu <strong>Identitas &amp; Kontak</strong>.
                </p>
                <button type="submit" class="btn btn-primary btn-md self-start">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Simpan Teks Footer
                </button>
            </div>
        </form>
    </div>

    <!-- Form tautan -->
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?php include __DIR__ . '/includes/form-footer-link.php'; ?>
    </div>
</div>


<!-- Daftar tautan -->
<?php
$grupLabel = ['layanan' => 'Layanan Prioritas', 'tautan' => 'Tautan Resmi'];
?>
<div class="mt-4 grid gap-4 lg:grid-cols-2">
    <?php foreach ($grupLabel as $grup => $judul): ?>
        <?php $rows = array_values(array_filter($links, static fn($l) => $l['grup'] === $grup)); ?>
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container"><?= e($judul) ?></h2>
                <span class="badge badge-neutral"><?= count($rows) ?></span>
            </div>
            <ul class="divide-y divide-slate-100">
                <?php foreach ($rows as $l): ?>
                    <li class="flex items-center gap-2 px-4 py-2.5">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-body-md font-semibold text-on-surface"><?= e($l['label']) ?></p>
                            <p class="truncate text-[11px] text-slate-500">
                                <?= e($l['url']) ?><?= $l['is_external'] ? ' (tab baru)' : '' ?>
                            </p>
                        </div>
                        <?php if (!$l['is_active']): ?>
                            <span class="badge badge-danger">Off</span>
                        <?php endif; ?>
                        <a href="<?= e(base_url('admin/footer.php?id=' . (int) $l['id'])) ?>"
                           class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-primary-container">
                            <span class="material-symbols-outlined text-[16px]">edit</span>
                        </a>
                        <form method="post" class="inline shrink-0" data-delete="Hapus tautan ini?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="mode" value="hapus">
                            <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                            <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-danger-container hover:text-danger">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <li class="px-4 py-3 text-body-sm text-slate-500">Belum ada tautan.</li>
                <?php endif; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

