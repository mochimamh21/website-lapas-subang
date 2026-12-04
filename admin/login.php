<?php
/**
 * Halaman masuk CMS.
 */
require_once dirname(__DIR__) . '/config/config.php';

session_start_safe();

// sudah login -> langsung ke dashboard
if (auth_check()) {
    redirect('admin/index.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = input('username');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan kata sandi wajib diisi.';
    } else {
        [$ok, $message] = auth_attempt($username, $password);
        if ($ok) {
            redirect('admin/index.php');
        }
        $error = $message;
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk CMS — <?= e(setting('site_name', 'Lapas Subang')) ?></title>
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
                <img src="<?= e(logo_url()) ?>" alt="Logo Kemenimipas" class="mb-3 h-14 w-auto">
                <h1 class="text-title-lg font-title-lg font-bold text-primary-container">Masuk CMS</h1>
                <p class="text-body-sm text-slate-500"><?= e(setting('site_name', 'Lapas Kelas IIA Subang')) ?></p>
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

            <form method="post" class="space-y-4" novalidate>
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="field-label">Username</label>
                    <input type="text" id="username" name="username" class="field-input"
                           value="<?= e(input('username')) ?>" placeholder="admin" required autofocus autocomplete="username">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="field-label">Kata Sandi</label>
                        <button type="button" id="togglePassword" class="mb-1.5 text-label-md font-label-md text-primary-container hover:underline">
                            Tampilkan
                        </button>
                    </div>
                    <input type="password" id="password" name="password" class="field-input"
                           required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    Masuk ke CMS
                </button>
            </form>

            <p class="mt-4 text-center text-body-sm">
                <a href="<?= e(base_url('admin/lupa-password.php')) ?>" class="font-semibold text-primary-container hover:underline">
                    Lupa kata sandi?
                </a>
            </p>

            <p class="mt-3 text-center text-body-sm text-slate-500">
                <a href="<?= e(base_url('index.php')) ?>" class="font-semibold text-primary-container hover:underline">
                    &larr; Kembali ke website
                </a>
            </p>
        </div>

        <p class="mt-4 text-center text-[11px] text-surface-variant">
            Akses terbatas untuk petugas Lapas Kelas IIA Subang.<br>
            Aktivitas login dicatat pada log audit.
        </p>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
            });
        })();
    </script>
</body>

</html>
