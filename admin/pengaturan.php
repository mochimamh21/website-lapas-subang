<?php
/**
 * CMS — Pengaturan identitas & kontak situs.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('pengaturan');

$page_title  = 'Identitas & Kontak';
$active_menu = 'pengaturan';

$groups = [
    'identitas' => 'Identitas Situs',
    'kontak'    => 'Kontak & Alamat',
    'fasilitas' => 'Fasilitas & Lokasi (Beranda)',
    'kunjungan' => 'Pengaturan Kunjungan',
    'footer'    => 'Footer',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    foreach (array_keys($groups) as $group) {
        foreach (settings_group($group) as $key => $old) {
            if (!array_key_exists($key, $_POST)) {
                continue;
            }
            db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [(string) $_POST[$key], $key]);
        }
    }

    if (!empty($_FILES['site_logo']['name'])) {
        $logo = upload_file($_FILES['site_logo'], 'media');
        if ($logo) {
            $oldLogo = setting('site_logo');
            if ($oldLogo) {
                delete_upload($oldLogo);
            }
            db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$logo, 'site_logo']);
        }
    }

    if (!empty($_FILES['facility_image']['name'])) {
        $facilityImg = upload_file($_FILES['facility_image'], 'media');
        if ($facilityImg) {
            $oldFacilityImg = setting('facility_image');
            if ($oldFacilityImg) {
                delete_upload($oldFacilityImg);
            }
            db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$facilityImg, 'facility_image']);
        }
    }

    log_activity('ubah', 'pengaturan', null, 'Perbarui pengaturan situs');
    flash('success', 'Pengaturan berhasil disimpan.');
    redirect('admin/pengaturan.php');
}

$data = [];
foreach (array_keys($groups) as $g) {
    $data[$g] = settings_group($g);
}

require_once __DIR__ . '/includes/admin-header.php';
?>
<form method="post" enctype="multipart/form-data" class="grid gap-4 xl:grid-cols-3">
    <?= csrf_field() ?>

    <div class="flex flex-col gap-4 xl:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Identitas Situs</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="site_name" class="field-label">Nama Situs</label>
                    <input type="text" id="site_name" name="site_name" class="field-input" maxlength="120"
                           value="<?= e($data['identitas']['site_name'] ?? '') ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="site_org" class="field-label">Nama Kementerian</label>
                    <input type="text" id="site_org" name="site_org" class="field-input" maxlength="160"
                           value="<?= e($data['identitas']['site_org'] ?? '') ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="site_tagline" class="field-label">Tagline / Judul Beranda</label>
                    <input type="text" id="site_tagline" name="site_tagline" class="field-input" maxlength="200"
                           value="<?= e($data['identitas']['site_tagline'] ?? '') ?>">
                </div>
                <div class="sm:col-span-2">
                    <label for="site_description" class="field-label">Deskripsi SEO</label>
                    <textarea id="site_description" name="site_description" rows="3" class="field-textarea" maxlength="300"><?= e($data['identitas']['site_description'] ?? '') ?></textarea>
                </div>
                <div>
                    <label for="site_badge" class="field-label">Badge Header</label>
                    <input type="text" id="site_badge" name="site_badge" class="field-input" maxlength="60"
                           value="<?= e($data['identitas']['site_badge'] ?? '') ?>">
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">Kontak &amp; Alamat</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="contact_address" class="field-label">Alamat Kantor</label>
                    <textarea id="contact_address" name="contact_address" rows="2" class="field-textarea" maxlength="255"><?= e($data['kontak']['contact_address'] ?? '') ?></textarea>
                </div>
                <div>
                    <label for="contact_phone" class="field-label">Telepon</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="field-input" maxlength="60"
                           value="<?= e($data['kontak']['contact_phone'] ?? '') ?>">
                </div>
                <div>
                    <label for="contact_whatsapp" class="field-label">WhatsApp</label>
                    <input type="text" id="contact_whatsapp" name="contact_whatsapp" class="field-input" maxlength="30"
                           value="<?= e($data['kontak']['contact_whatsapp'] ?? '') ?>">
                </div>
                <div>
                    <label for="contact_email" class="field-label">Email</label>
                    <input type="email" id="contact_email" name="contact_email" class="field-input" maxlength="120"
                           value="<?= e($data['kontak']['contact_email'] ?? '') ?>">
                </div>
                <div>
                    <label for="contact_maps" class="field-label">URL Google Maps</label>
                    <input type="url" id="contact_maps" name="contact_maps" class="field-input" maxlength="255"
                           value="<?= e($data['kontak']['contact_maps'] ?? '') ?>">
                </div>
                <div>
                    <label for="instagram_url" class="field-label">URL Profil Instagram</label>
                    <input type="url" id="instagram_url" name="instagram_url" class="field-input" maxlength="255"
                           value="<?= e($data['kontak']['instagram_url'] ?? '') ?>"
                           placeholder="https://www.instagram.com/lapassubang/">
                </div>
                <div>
                    <label for="instagram_handle" class="field-label">Username Instagram</label>
                    <input type="text" id="instagram_handle" name="instagram_handle" class="field-input" maxlength="60"
                           value="<?= e($data['kontak']['instagram_handle'] ?? '') ?>" placeholder="@lapassubang">
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="mb-1 text-title-md font-title-md font-bold text-primary-container">Fasilitas &amp; Lokasi (Beranda)</h2>
            <p class="mb-3 text-body-sm text-slate-500">Kartu "Lokasi Unit Layanan" yang tampil di halaman depan.</p>

            <div class="mb-3 flex items-start gap-3">
                <img src="<?= e(setting('facility_image') ? upload_url(setting('facility_image')) : asset('img/fasilitas-ruang-tunggu.jpg')) ?>"
                     alt="Foto fasilitas" class="h-20 w-28 shrink-0 rounded-lg border border-slate-200 object-cover">
                <div class="flex-1">
                    <label for="facility_image" class="field-label">Foto Fasilitas</label>
                    <input type="file" id="facility_image" name="facility_image" accept="image/*"
                           class="w-full rounded-lg border border-dashed border-slate-300 px-2 py-1.5 text-body-sm">
                    <p class="field-hint">Rasio 16:10 disarankan. Kosongkan jika tidak ingin mengganti.</p>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="facility_caption" class="field-label">Judul di Atas Foto</label>
                    <input type="text" id="facility_caption" name="facility_caption" class="field-input" maxlength="150"
                           value="<?= e($data['fasilitas']['facility_caption'] ?? '') ?>">
                </div>
                <div>
                    <label for="facility_badge" class="field-label">Badge Kecil di Atas Foto</label>
                    <input type="text" id="facility_badge" name="facility_badge" class="field-input" maxlength="60"
                           value="<?= e($data['fasilitas']['facility_badge'] ?? '') ?>">
                </div>
                <div>
                    <label for="facility_subtitle" class="field-label">Subjudul (di bawah Nama Situs)</label>
                    <input type="text" id="facility_subtitle" name="facility_subtitle" class="field-input" maxlength="120"
                           value="<?= e($data['fasilitas']['facility_subtitle'] ?? '') ?>" placeholder="(Kantor Wilayah Jawa Barat)">
                </div>
            </div>

            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <div class="rounded-lg border border-slate-200 p-3">
                    <p class="mb-2 text-label-md font-bold text-slate-600">Fasilitas #1</p>
                    <label for="facility_1_icon" class="field-label">Ikon</label>
                    <input type="text" id="facility_1_icon" name="facility_1_icon" class="field-input mb-2" maxlength="40"
                           value="<?= e($data['fasilitas']['facility_1_icon'] ?? '') ?>" placeholder="child_care">
                    <label for="facility_1_title" class="field-label">Judul</label>
                    <input type="text" id="facility_1_title" name="facility_1_title" class="field-input mb-2" maxlength="60"
                           value="<?= e($data['fasilitas']['facility_1_title'] ?? '') ?>">
                    <label for="facility_1_desc" class="field-label">Keterangan</label>
                    <input type="text" id="facility_1_desc" name="facility_1_desc" class="field-input" maxlength="80"
                           value="<?= e($data['fasilitas']['facility_1_desc'] ?? '') ?>">
                    <p class="field-hint">Nama ikon dari <a href="https://fonts.google.com/icons" target="_blank" rel="noopener" class="underline">Material Symbols</a>.</p>
                </div>
                <div class="rounded-lg border border-slate-200 p-3">
                    <p class="mb-2 text-label-md font-bold text-slate-600">Fasilitas #2</p>
                    <label for="facility_2_icon" class="field-label">Ikon</label>
                    <input type="text" id="facility_2_icon" name="facility_2_icon" class="field-input mb-2" maxlength="40"
                           value="<?= e($data['fasilitas']['facility_2_icon'] ?? '') ?>" placeholder="accessible">
                    <label for="facility_2_title" class="field-label">Judul</label>
                    <input type="text" id="facility_2_title" name="facility_2_title" class="field-input mb-2" maxlength="60"
                           value="<?= e($data['fasilitas']['facility_2_title'] ?? '') ?>">
                    <label for="facility_2_desc" class="field-label">Keterangan</label>
                    <input type="text" id="facility_2_desc" name="facility_2_desc" class="field-input" maxlength="80"
                           value="<?= e($data['fasilitas']['facility_2_desc'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <?php include __DIR__ . '/includes/form-pengaturan-side.php'; ?>
    </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

