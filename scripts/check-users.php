<?php
require __DIR__ . '/../config/config.php';

foreach (fetch_all('SELECT username, nama, role, password_hash, is_active FROM users ORDER BY id') as $u) {
    printf(
        "%-10s | %-28s | %-8s | aktif=%d | password 'Admin#2025' => %s\n",
        $u['username'],
        $u['nama'],
        $u['role'],
        (int) $u['is_active'],
        password_verify('Admin#2025', $u['password_hash']) ? 'COCOK' : 'TIDAK COCOK'
    );
}
