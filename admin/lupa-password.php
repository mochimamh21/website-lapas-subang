<?php
/**
 * Lupa password CMS — kirim tautan reset ke email.
 */
require_once dirname(__DIR__) . '/config/config.php';

session_start_safe();

if (auth_check()) {
    redirect('admin/index.php');
}

$error   = null;
$success = null;
$devLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $identifier = input('identifier');

    if ($identifier === '') {
        $error = 'Masukkan username atau email Anda.';
    } elseif (!captcha_verify($_POST['captcha'] ?? '')) {
        $error = 'Jawaban verifikasi salah. Silakan coba lagi.';
    } else {
        $user = fetch_one(
            'SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1',
            [$identifier, $identifier]
        );

        // pesan disamakan agar tidak membocorkan keberadaan akun
        $success = 'Jika akun terdaftar, tautan reset telah dikirim ke email Anda. Periksa kotak masuk dan folder spam.';

        if ($user && (int) $user['is_active'] === 1) {
            $token = password_reset_create((int) $user['id']);
            $link  = password_reset_url($token);

            $sent = [false, 'Email belum dikonfigurasi.'];
            if (!empty($user['email'])) {
                $sent = mail_send_template(
                    $user['email'],
                    'Reset Kata Sandi — ' . setting('site_name', 'Lapas Subang'),
                    '<p>Halo <strong>' . e($user['nama']) . '</strong>,</p>'
                    . '<p>Kami menerima permintaan reset kata sandi untuk akun Anda.</p>'
                    . '<p style="margin:24px 0">'
                    . '<a href="' . e($link) . '" style="background:#0f254a;color:#ffffff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:bold;display:inline-block">'
                    . 'Reset Kata Sandi</a></p>'
                    . '<p style="font-size:12px;color:#64748b">Atau salin tautan berikut:<br>'
                    . '<span style="word-break:break-all">' . e($link) . '</span></p>'
                    . '<p style="font-size:12px;color:#64748b">Tautan berlaku 60 menit dan hanya dapat digunakan sekali.</p>'
                    . '<p style="font-size:12px;color:#64748b">Jika Anda tidak meminta reset, abaikan email ini.</p>'
                );
            }

            log_activity('reset_request', 'auth', (int) $user['id'], 'Permintaan reset password');

            if (!$sent[0] && APP_DEBUG) {
                $devLink = $link;
            }
        }
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — <?= e(setting('site_name', 'Lapas Subang')) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="<?= e(favicon_url()) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>

<body class="flex min-h-screen items-center justify-center bg-primary-container px-4 py-10">
    <div class="hero-grid-pattern pointer-events-none fixed inset-0 opacity-10"></div>

    <div class="relative w-full max-w-md">
        <div class="rounded-2xl border border-white/10 bg-white p-8 shadow-modal">
            <div class="mb-6 flex flex-col items-center text-center">
                <img src="<?= e(logo_url()) ?>" alt="Logo" class="mb-3 h-14 w-auto object-contain">
                <h1 class="text-title-lg font-title-lg font-bold text-primary-container">Lupa Kata Sandi</h1>
                <p class="text-body-sm text-slate-500">Masukkan username atau email akun CMS Anda.</p>
            </div>

            <?php foreach ($flashes as $f): ?>
                <div class="mb-4 flex items-start gap-2 rounded-lg border-l-4 px-3 py-2 text-body-sm <?= $f['type'] === 'error' ? 'border-danger bg-danger-container text-on-danger-container' : 'border-slate-300 bg-slate-50 text-slate-700' ?>">
                    <span class="material-symbols-outlined text-[18px]">info</span>
                    <p><?= e($f['message']) ?></p>
                </div>
            <?php endforeach; ?>

            <?php if ($error): ?>
                <div class="mb-4 flex items-start gap-2 rounded-lg border-l-4 border-danger bg-danger-container px-3 py-2 text-body-sm text-on-danger-container">
                    <span class="material-symbols-outlined text-[18px]">error</span>
                    <p><?= e($error) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-4 flex items-start gap-2 rounded-lg border-l-4 border-success bg-success-container px-3 py-2 text-body-sm text-on-success-container">
                    <span class="material-symbols-outlined text-[18px]">mark_email_read</span>
                    <p><?= e($success) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($devLink): ?>
                <div class="mb-4 rounded-lg border-l-4 border-warning bg-warning-container px-3 py-2 text-body-sm text-on-warning-container">
                    <p class="font-semibold">Mode development — email tidak terkirim:</p>
                    <a href="<?= e($devLink) ?>" class="mt-1 block break-all text-[11px] underline"><?= e($devLink) ?></a>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
                <form method="post" class="space-y-4" novalidate>
                    <?= csrf_field() ?>

                    <div>
                        <label for="identifier" class="field-label">Username atau Email</label>
                        <input type="text" id="identifier" name="identifier" class="field-input"
                               value="<?= e(input('identifier')) ?>" required autofocus autocomplete="username">
                    </div>

                    <?= captcha_field() ?>

                    <button type="submit" class="btn btn-primary btn-lg w-full">
                        <span class="material-symbols-outlined text-[20px]">send</span>
                        Kirim Tautan Reset
                    </button>
                </form>
            <?php endif; ?>

            <p class="mt-5 text-center text-body-sm text-slate-500">
                <a href="<?= e(base_url('admin/login.php')) ?>" class="font-semibold text-primary-container hover:underline">
                    &larr; Kembali ke halaman masuk
                </a>
            </p>
        </div>

        <p class="mt-4 text-center text-[11px] text-surface-variant">
            Tautan reset berlaku 60 menit dan hanya dapat dipakai sekali.
        </p>
    </div>
</body>

</html>

?>
