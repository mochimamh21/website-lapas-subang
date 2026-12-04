<?php
/**
 * CMS — Branding (logo & favicon).
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required_role('admin');
require_access('branding');

$page_title  = 'Branding & Logo';
$active_menu = 'branding';

$uploadDir = UPLOAD_PATH . '/branding';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $aksi = input('aksi');

    if ($aksi === 'hapus') {
        $key = input('key');
        if (in_array($key, ['site_logo', 'site_favicon'], true)) {
            $old = setting($key);
            if ($old) {
                delete_upload($old, 'branding');
            }
            db_query('UPDATE settings SET setting_value = NULL WHERE setting_key = ?', [$key]);
            log_activity('hapus', 'branding', null, 'Hapus ' . $key);
            flash('success', 'Berkas berhasil dihapus.');
        }
        redirect('admin/branding.php');
    }

    foreach (['site_logo', 'site_favicon'] as $key) {
        if (empty($_FILES[$key]['name'])) {
            continue;
        }

        // logo wajib PNG, favicon boleh PNG/ICO
        $allowed = $key === 'site_logo' ? ['png'] : ['png', 'ico'];
        $file = upload_file($_FILES[$key], 'branding', $allowed, false);

        if (!$file) {
            continue;
        }

        // validasi tambahan: pastikan benar-benar PNG
        if ($key === 'site_logo') {
            $path = UPLOAD_PATH . '/branding/' . $file;
            $info = @getimagesize($path);
            if (!$info || $info[2] !== IMAGETYPE_PNG) {
                @unlink($path);
                flash('error', 'Logo harus berupa berkas PNG yang valid.');
                redirect('admin/branding.php');
            }
        }

        $old = setting($key);
        if ($old) {
            delete_upload($old, 'branding');
        }
        if (fetch_count('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key])) {
            db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$file, $key]);
        } else {
            db_insert('settings', [
                'setting_key'   => $key,
                'setting_value' => $file,
                'setting_group' => 'identitas',
            ]);
        }
    }

    log_activity('ubah', 'branding', null, 'Perbarui logo/favicon');
    flash('success', 'Branding berhasil diperbarui.');
    redirect('admin/branding.php');
}

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 lg:grid-cols-2">

    <!-- Logo -->
    <form method="post" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?= csrf_field() ?>
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Logo Situs</h2>
                <p class="text-body-sm text-slate-500">Tampil di header, footer, dan sidebar CMS.</p>
            </div>
            <span class="material-symbols-outlined text-[22px] text-slate-400">image</span>
        </div>

        <div class="flex min-h-[140px] items-center justify-center rounded-lg border border-slate-200 bg-surface-container-low p-4">
            <img src="<?= e(logo_url()) ?>" alt="Logo saat ini" class="max-h-24 w-auto object-contain">
        </div>

        <div class="mt-3 flex flex-col gap-3">
            <div>
                <label for="site_logo" class="field-label">Unggah Logo Baru (PNG)</label>
                <input type="file" id="site_logo" name="site_logo" accept="image/png,.png"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
                <p class="field-hint">Hanya berkas <strong>PNG</strong> (transparan disarankan). Maks. 2 MB.</p>
            </div>
            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">upload</span>
                Simpan Logo
            </button>
        </div>
    </form>

    <!-- Favicon -->
    <form method="post" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?= csrf_field() ?>
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Favicon</h2>
                <p class="text-body-sm text-slate-500">Ikon kecil pada tab browser.</p>
            </div>
            <span class="material-symbols-outlined text-[22px] text-slate-400">bookmark</span>
        </div>

        <div class="flex min-h-[140px] items-center justify-center gap-4 rounded-lg border border-slate-200 bg-surface-container-low p-4">
            <img src="<?= e(favicon_url()) ?>" alt="Favicon 32px" class="h-8 w-8 object-contain">
            <img src="<?= e(favicon_url()) ?>" alt="Favicon 64px" class="h-16 w-16 object-contain">
        </div>

        <div class="mt-3 flex flex-col gap-3">
            <div>
                <label for="site_favicon" class="field-label">Unggah Favicon Baru</label>
                <input type="file" id="site_favicon" name="site_favicon" accept="image/png,image/x-icon,.png,.ico"
                       class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
                <p class="field-hint">Format PNG/ICO, ukuran ideal 64x64 atau 128x128 px.</p>
            </div>
            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">upload</span>
                Simpan Favicon
            </button>
        </div>
    </form>
</div>

<!-- Reset -->
<div class="mt-4 rounded-xl border border-slate-200 bg-white p-4 shadow-card">
    <h2 class="text-title-md font-title-md font-bold text-primary-container">Kembalikan ke Default</h2>
    <p class="mb-3 text-body-sm text-slate-500">Hapus berkas kustom dan gunakan logo bawaan sistem.</p>
    <div class="flex flex-wrap gap-2">
        <?php $hasCustom = false; ?>
        <?php foreach (['site_logo' => 'Hapus Logo', 'site_favicon' => 'Hapus Favicon'] as $key => $label): ?>
            <?php if (setting($key)): ?>
                <?php $hasCustom = true; ?>
                <form method="post" data-delete="Hapus <?= e($label) ?>?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="key" value="<?= e($key) ?>">
                    <button type="submit" class="btn btn-secondary btn-md">
                        <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                        <?= e($label) ?>
                    </button>
                </form>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!$hasCustom): ?>
            <p class="text-body-sm text-slate-500">Keduanya masih menggunakan berkas default.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

