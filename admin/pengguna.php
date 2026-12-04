<?php
/**
 * CMS — Manajemen pengguna.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required_role('admin');
require_access('pengguna');

$page_title  = 'Manajemen Pengguna';
$active_menu = 'pengguna';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        if ($id === (int) auth_user()['id']) {
            flash('error', 'Anda tidak dapat menghapus akun sendiri.');
            redirect('admin/pengguna.php');
        }
        db_delete('users', 'id = ?', [$id]);
        log_activity('hapus', 'pengguna', $id, 'Hapus pengguna');
        flash('success', 'Pengguna dihapus.');
        redirect('admin/pengguna.php');
    }

    $username = input('username');
    $nama     = input('nama');
    $role     = input('role');
    $password = (string) ($_POST['password'] ?? '');

    if (mb_strlen($username) < 3 || mb_strlen($nama) < 3) {
        flash('error', 'Username dan nama minimal 3 karakter.');
        redirect('admin/pengguna.php' . ($id ? '?id=' . $id : ''));
    }
    if (!in_array($role, ['admin', 'operator', 'humas'], true)) {
        $role = 'operator';
    }
    if (fetch_count('SELECT COUNT(*) FROM users WHERE username = ? AND id <> ?', [$username, $id])) {
        flash('error', 'Username sudah digunakan.');
        redirect('admin/pengguna.php' . ($id ? '?id=' . $id : ''));
    }

    $data = [
        'nama'      => $nama,
        'username'  => $username,
        'email'     => input('email') ?: null,
        'role'      => $role,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ];

    // permission checkbox
    $modules = array_keys(all_modules());
    $checked = array_values(array_intersect($modules, (array) ($_POST['permissions'] ?? [])));
    // dashboard selalu boleh
    if (!in_array('dashboard', $checked, true)) {
        $checked[] = 'dashboard';
    }
    $data['permissions'] = json_encode($checked);

    if ($password !== '') {
        if (strlen($password) < 8) {
            flash('error', 'Kata sandi minimal 8 karakter.');
            redirect('admin/pengguna.php' . ($id ? '?id=' . $id : ''));
        }
        $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
    }

    if ($id) {
        db_update('users', $data, 'id = :wid', ['wid' => $id]);
        log_activity('ubah', 'pengguna', $id, 'Ubah pengguna: ' . $username);
        flash('success', 'Pengguna diperbarui.');
    } else {
        if ($password === '') {
            flash('error', 'Kata sandi wajib diisi untuk pengguna baru.');
            redirect('admin/pengguna.php');
        }
        db_insert('users', $data);
        log_activity('tambah', 'pengguna', null, 'Pengguna baru: ' . $username);
        flash('success', 'Pengguna ditambahkan.');
    }
    redirect('admin/pengguna.php');
}

$edit  = $id ? fetch_one('SELECT * FROM users WHERE id = ?', [$id]) : [];
$items = fetch_all('SELECT * FROM users ORDER BY role ASC, nama ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-title-md font-title-md font-bold text-primary-container">Daftar Pengguna (<?= count($items) ?>)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Login Terakhir</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $u): ?>
                            <tr>
                                <td class="font-semibold text-on-surface"><?= e($u['nama']) ?></td>
                                <td class="tabular text-slate-600">@<?= e($u['username']) ?></td>
                                <td><span class="badge badge-neutral"><?= e(role_label($u['role'])) ?></span></td>
                                <td class="whitespace-nowrap text-slate-500"><?= e(waktu_id($u['last_login_at'])) ?></td>
                                <td>
                                    <span class="badge <?= $u['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="<?= e(base_url('admin/pengguna.php?id=' . (int) $u['id'])) ?>"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        <?php if ((int) $u['id'] !== (int) auth_user()['id']): ?>
                                            <form method="post" class="inline" data-delete="Hapus pengguna ini?">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-danger-container hover:text-danger">
                                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
        <?php include __DIR__ . '/includes/form-pengguna.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

