<?php
/**
 * Reset password dengan token.
 */
require_once dirname(__DIR__) . '/config/config.php';

session_start_safe();

if (auth_check()) {
    redirect('admin/index.php');
}

$token = input('token', '');
$reset = password_reset_find($token);

$error   = null;
$success = null;

if (!$reset) {
    $error = 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $reset) {
    verify_csrf();

    $pass  = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['password_confirm'] ?? '');

    if (strlen($pass) < 8) {
        $error = 'Kata sandi minimal 8 karakter.';
    } elseif ($pass !== $pass2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        db_update('users', [
            'password_hash' => password_hash($pass, PASSWORD_BCRYPT),
        ], 'id = :wid', ['wid' => (int) $reset['user_id']]);

        password_reset_consume((int) $reset['id']);
        log_activity('reset_done', 'auth', (int) $reset['user_id'], 'Password direset');

        $success = 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.';
        $reset   = null;
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi — <?= e(setting('site_name', 'Lapas Subang')) ?></title>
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
                <h1 class="text-title-lg font-title-lg font-bold text-primary-container">Reset Kata Sandi</h1>
                <p class="text-body-sm text-slate-500">Buat kata sandi baru untuk akun Anda.</p>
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
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <p><?= e($success) ?></p>
                </div>
                <a href="<?= e(base_url('admin/login.php')) ?>" class="btn btn-primary btn-lg w-full">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    Masuk Sekarang
                </a>
            <?php elseif ($reset): ?>
                <form method="post" class="space-y-4" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token) ?>">

                    <div>
                        <label for="password" class="field-label">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password" class="field-input"
                               minlength="8" required autofocus autocomplete="new-password"
                               placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label for="password_confirm" class="field-label">Ulangi Kata Sandi</label>
                        <input type="password" id="password_confirm" name="password_confirm" class="field-input"
                               minlength="8" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-full">
                        <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                        Simpan Kata Sandi Baru
                    </button>
                </form>
            <?php endif; ?>

            <p class="mt-5 text-center text-body-sm text-slate-500">
                <a href="<?= e(base_url('admin/lupa-password.php')) ?>" class="font-semibold text-primary-container hover:underline">
                    Minta tautan baru
                </a>
                &nbsp;&middot;&nbsp;
                <a href="<?= e(base_url('admin/login.php')) ?>" class="font-semibold text-primary-container hover:underline">
                    Masuk
                </a>
            </p>
        </div>
    </div>
</body>

</html>

?>
