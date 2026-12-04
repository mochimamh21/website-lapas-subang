<?php
/** Form pengguna. Variabel: $edit, $id */
?>
<h2 class="mb-3 text-title-md font-title-md font-bold text-primary-container">
    <?= $id ? 'Ubah Pengguna' : 'Tambah Pengguna' ?>
</h2>
<form method="post" class="flex flex-col gap-3" autocomplete="off">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <div>
        <label for="nama" class="field-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" class="field-input" required maxlength="100"
               value="<?= e(field_value($edit, 'nama')) ?>">
    </div>
    <div>
        <label for="username" class="field-label">Username <span class="text-danger">*</span></label>
        <input type="text" id="username" name="username" class="field-input" required maxlength="50"
               value="<?= e(field_value($edit, 'username')) ?>">
    </div>
    <div>
        <label for="email" class="field-label">Email</label>
        <input type="email" id="email" name="email" class="field-input" maxlength="120"
               value="<?= e(field_value($edit, 'email')) ?>">
    </div>
    <div>
        <label for="role" class="field-label">Role</label>
        <select id="role" name="role" class="field-input">
            <?php foreach (['admin' => 'Administrator', 'operator' => 'Operator', 'humas' => 'Humas'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= field_value($edit, 'role', 'operator') === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
        <p class="field-hint">Administrator otomatis punya semua akses.</p>
    </div>

    <!-- Hak akses modul -->
    <div>
        <span class="field-label">Hak Akses Modul</span>
        <?php
        $currentPerms = [];
        if (!empty($edit['permissions'])) {
            $currentPerms = json_decode($edit['permissions'], true) ?: [];
        } elseif (!empty($edit)) {
            $currentPerms = ['dashboard'];
        } else {
            $currentPerms = ['dashboard'];
        }
        $isAdminRole = (field_value($edit, 'role', 'operator') === 'admin');
        ?>
        <div class="rounded-lg border border-slate-200 bg-surface-container-low p-3">
            <label class="mb-2 flex items-center gap-2 text-body-sm font-semibold text-slate-700">
                <input type="checkbox" id="checkAll" class="rounded border-slate-300">
                Pilih semua
            </label>
            <div class="grid max-h-56 grid-cols-1 gap-1.5 overflow-y-auto sm:grid-cols-2">
                <?php foreach (all_modules() as $key => $label): ?>
                    <label class="flex items-start gap-2 rounded px-1 py-0.5 text-body-sm text-slate-600 hover:bg-white">
                        <input type="checkbox" name="permissions[]" value="<?= e($key) ?>"
                               class="perm-check mt-0.5 rounded border-slate-300"
                               <?= in_array($key, $currentPerms, true) ? 'checked' : '' ?>
                               <?= $isAdminRole ? 'disabled' : '' ?>>
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if ($isAdminRole): ?>
                <p class="mt-2 flex items-center gap-1 text-[11px] text-slate-500">
                    <span class="material-symbols-outlined text-[14px]">info</span>
                    Role Administrator selalu memiliki akses penuh.
                </p>
            <?php endif; ?>
        </div>
    </div>
    <div>
        <label for="password" class="field-label">Kata Sandi <?= $id ? '' : '*' ?></label>
        <input type="password" id="password" name="password" class="field-input" minlength="8"
               autocomplete="new-password"
               placeholder="<?= $id ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' ?>">
    </div>
    <label class="flex items-center gap-2 text-body-sm text-slate-600">
        <input type="checkbox" name="is_active" value="1" <?= field_value($edit, 'is_active', 1) ? 'checked' : '' ?>>
        Akun aktif
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-md flex-1">
            <span class="material-symbols-outlined text-[18px]">save</span> Simpan
        </button>
        <?php if ($id): ?>
            <a href="<?= e(base_url('admin/pengguna.php')) ?>" class="btn btn-ghost btn-md">Batal</a>
        <?php endif; ?>
    </div>
</form>
