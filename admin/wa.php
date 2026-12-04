<?php
/**
 * CMS — Integrasi WhatsApp (Fonnte) & Email SMTP.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required_role('admin');
require_access('integrasi-wa');

$page_title  = 'Integrasi WA & Email';
$active_menu = 'wa';

$testWa   = null;
$testMail = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $mode = input('mode', 'wa');

    // ---------- simpan konfigurasi WA ----------
    if ($mode === 'wa') {
        $keys = ['fonnte_token', 'fonnte_admin_wa', 'wa_kontak', 'wa_kontak_label'];
        foreach ($keys as $k) {
            $val = (string) ($_POST[$k] ?? '');
            if ($k === 'fonnte_admin_wa' || $k === 'wa_kontak') {
                $val = wa_normalize($val);
            }
            if (fetch_count('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$k])) {
                db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$val, $k]);
            } else {
                db_insert('settings', ['setting_key' => $k, 'setting_value' => $val, 'setting_group' => 'integrasi']);
            }
        }
        $enabled = isset($_POST['fonnte_enabled']) ? '1' : '0';
        db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$enabled, 'fonnte_enabled']);

        log_activity('ubah', 'wa', null, 'Perbarui konfigurasi WhatsApp');
        flash('success', 'Konfigurasi WhatsApp disimpan.');
        redirect('admin/wa.php');
    }

    // ---------- uji kirim WA ----------
    if ($mode === 'test_wa') {
        $target = input('test_target');
        [$ok, $msg] = wa_send($target, "Uji coba integrasi WhatsApp dari " . setting('site_name', 'Lapas Subang') . ".\n\nJika Anda menerima pesan ini, konfigurasi Fonnte berhasil.");
        $testWa = ['ok' => $ok, 'msg' => $msg];
    }

    // ---------- simpan konfigurasi email ----------
    if ($mode === 'email') {
        $keys = ['smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_secure', 'smtp_from', 'smtp_from_name'];
        foreach ($keys as $k) {
            $val = (string) ($_POST[$k] ?? '');
            if ($k === 'smtp_pass' && $val === '') {
                continue; // biarkan password lama jika kosong
            }
            if (fetch_count('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$k])) {
                db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$val, $k]);
            } else {
                db_insert('settings', ['setting_key' => $k, 'setting_value' => $val, 'setting_group' => 'email']);
            }
        }
        $enabled = isset($_POST['mail_enabled']) ? '1' : '0';
        db_query('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [$enabled, 'mail_enabled']);

        log_activity('ubah', 'email', null, 'Perbarui konfigurasi email');
        flash('success', 'Konfigurasi email disimpan.');
        redirect('admin/wa.php');
    }

    // ---------- uji kirim email ----------
    if ($mode === 'test_email') {
        $testMail = mail_test(input('test_email'));
    }
}

require_once __DIR__ . '/includes/admin-header.php';
?>
<?php if ($testWa): ?>
    <div class="mb-4 rounded-xl border-l-4 px-4 py-3 <?= $testWa['ok'] ? 'border-success bg-success-container text-on-success-container' : 'border-danger bg-danger-container text-on-danger-container' ?>">
        <p class="flex items-center gap-2 text-body-md font-semibold">
            <span class="material-symbols-outlined"><?= $testWa['ok'] ? 'check_circle' : 'error' ?></span>
            <?= $testWa['ok'] ? 'Pesan uji berhasil dikirim.' : 'Gagal mengirim pesan uji.' ?>
        </p>
        <p class="mt-1 text-body-sm"><?= e($testWa['msg']) ?></p>
    </div>
<?php endif; ?>

<?php if ($testMail): ?>
    <div class="mb-4 rounded-xl border-l-4 px-4 py-3 <?= $testMail[0] ? 'border-success bg-success-container text-on-success-container' : 'border-danger bg-danger-container text-on-danger-container' ?>">
        <p class="flex items-center gap-2 text-body-md font-semibold">
            <span class="material-symbols-outlined"><?= $testMail[0] ? 'check_circle' : 'error' ?></span>
            <?= $testMail[0] ? 'Email uji berhasil dikirim.' : 'Gagal mengirim email uji.' ?>
        </p>
        <p class="mt-1 text-body-sm"><?= e($testMail[1]) ?></p>
    </div>
<?php endif; ?>

<div class="grid gap-4 xl:grid-cols-2">

    <!-- WhatsApp Fonnte -->
    <form method="post" class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="wa">

        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-title-md font-title-md font-bold text-primary-container">WhatsApp (Fonnte)</h2>
                <p class="text-body-sm text-slate-500">Notifikasi otomatis untuk pengaduan masyarakat.</p>
            </div>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-success-container text-on-success-container">
                <span class="material-symbols-outlined text-[20px]">chat</span>
            </span>
        </div>

        <label class="flex items-center gap-2 rounded-lg bg-surface-container-low px-3 py-2 text-body-sm text-slate-700">
            <input type="checkbox" name="fonnte_enabled" value="1" <?= setting('fonnte_enabled', '0') ? 'checked' : '' ?>>
            Aktifkan integrasi WhatsApp
        </label>

        <div>
            <label for="fonnte_token" class="field-label">API Key / Token Fonnte</label>
            <input type="text" id="fonnte_token" name="fonnte_token" class="field-input font-mono text-[13px]"
                   value="<?= e(setting('fonnte_token', '')) ?>" placeholder="xxxxxxxxxxxxxxxxxxxx">
            <p class="field-hint">
                Dapatkan di <a href="https://fonnte.com" target="_blank" rel="noopener" class="font-semibold text-primary-container hover:underline">fonnte.com</a>
                &rarr; Device &rarr; Token.
            </p>
        </div>

        <div>
            <label for="fonnte_admin_wa" class="field-label">Nomor Admin (penerima notifikasi)</label>
            <input type="text" id="fonnte_admin_wa" name="fonnte_admin_wa" class="field-input tabular"
                   value="<?= e(setting('fonnte_admin_wa', '')) ?>" placeholder="628xxxxxxxxxx">
            <p class="field-hint">Format 62xxx. Setiap pengaduan baru diteruskan ke nomor ini.</p>
        </div>

        <hr class="border-slate-200">

        <div>
            <label for="wa_kontak" class="field-label">Nomor WhatsApp Layanan (wa.me)</label>
            <input type="text" id="wa_kontak" name="wa_kontak" class="field-input tabular"
                   value="<?= e(setting('wa_kontak', '')) ?>" placeholder="628xxxxxxxxxx">
            <p class="field-hint">Ditampilkan sebagai tombol chat di halaman kontak.</p>
        </div>
        <div>
            <label for="wa_kontak_label" class="field-label">Label Tombol</label>
            <input type="text" id="wa_kontak_label" name="wa_kontak_label" class="field-input" maxlength="60"
                   value="<?= e(setting('wa_kontak_label', 'Hubungi via WhatsApp')) ?>">
        </div>

        <button type="submit" class="btn btn-primary btn-md">
            <span class="material-symbols-outlined text-[18px]">save</span> Simpan Konfigurasi
        </button>
    </form>


    <!-- Uji WA + Email -->
    <div class="flex flex-col gap-4">
        <form method="post" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="test_wa">
            <h3 class="mb-2 text-title-md font-title-md font-bold text-primary-container">Uji Kirim WhatsApp</h3>
            <p class="mb-2 text-body-sm text-slate-500">Pastikan konfigurasi tersimpan sebelum menguji.</p>
            <div class="flex gap-2">
                <input type="text" name="test_target" class="field-input tabular" placeholder="628xxxxxxxxxx"
                       value="<?= e(setting('fonnte_admin_wa', '')) ?>" required>
                <button type="submit" class="btn btn-secondary btn-md shrink-0">
                    <span class="material-symbols-outlined text-[18px]">send</span> Uji
                </button>
            </div>
        </form>

        <form method="post" class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="email">

            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-title-md font-title-md font-bold text-primary-container">Email SMTP</h2>
                    <p class="text-body-sm text-slate-500">Untuk reset password & notifikasi.</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary-container text-secondary-container">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                </span>
            </div>

            <label class="flex items-center gap-2 rounded-lg bg-surface-container-low px-3 py-2 text-body-sm text-slate-700">
                <input type="checkbox" name="mail_enabled" value="1" <?= setting('mail_enabled', '0') ? 'checked' : '' ?>>
                Aktifkan pengiriman email
            </label>

            <div class="grid grid-cols-3 gap-2">
                <div class="col-span-2">
                    <label for="smtp_host" class="field-label">Host SMTP</label>
                    <input type="text" id="smtp_host" name="smtp_host" class="field-input"
                           value="<?= e(setting('smtp_host', 'smtp.hostinger.com')) ?>">
                </div>
                <div>
                    <label for="smtp_port" class="field-label">Port</label>
                    <input type="number" id="smtp_port" name="smtp_port" class="field-input tabular"
                           value="<?= e(setting('smtp_port', '465')) ?>">
                </div>
            </div>

            <div>
                <label for="smtp_secure" class="field-label">Enkripsi</label>
                <select id="smtp_secure" name="smtp_secure" class="field-input">
                    <?php foreach (['ssl' => 'SSL (port 465)', 'tls' => 'TLS (port 587)', 'none' => 'Tanpa enkripsi'] as $k => $v): ?>
                        <option value="<?= $k ?>" <?= setting('smtp_secure', 'ssl') === $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="smtp_user" class="field-label">Username / Email</label>
                <input type="text" id="smtp_user" name="smtp_user" class="field-input"
                       value="<?= e(setting('smtp_user', '')) ?>" placeholder="lapas@lpsubang.com">
            </div>
            <div>
                <label for="smtp_pass" class="field-label">Password Email</label>
                <input type="password" id="smtp_pass" name="smtp_pass" class="field-input"
                       placeholder="<?= setting('smtp_pass') ? 'Kosongkan jika tidak diubah' : 'Password email' ?>">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="smtp_from" class="field-label">Email Pengirim</label>
                    <input type="email" id="smtp_from" name="smtp_from" class="field-input"
                           value="<?= e(setting('smtp_from', '')) ?>">
                </div>
                <div>
                    <label for="smtp_from_name" class="field-label">Nama Pengirim</label>
                    <input type="text" id="smtp_from_name" name="smtp_from_name" class="field-input" maxlength="80"
                           value="<?= e(setting('smtp_from_name', 'Lapas Kelas IIA Subang')) ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-md">
                <span class="material-symbols-outlined text-[18px]">save</span> Simpan Konfigurasi Email
            </button>
        </form>

        <form method="post" class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="test_email">
            <h3 class="mb-2 text-title-md font-title-md font-bold text-primary-container">Uji Kirim Email</h3>
            <div class="flex gap-2">
                <input type="email" name="test_email" class="field-input" placeholder="email@contoh.com"
                       value="<?= e(setting('smtp_user', '')) ?>" required>
                <button type="submit" class="btn btn-secondary btn-md shrink-0">
                    <span class="material-symbols-outlined text-[18px]">send</span> Uji
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

