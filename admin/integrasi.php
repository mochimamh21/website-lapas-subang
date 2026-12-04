<?php
/**
 * CMS — Usulan Integrasi WBP.
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('integrasi');

$page_title  = 'Usulan Integrasi WBP';
$active_menu = 'integrasi';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        db_delete('integration_applications', 'id = ?', [$id]);
        flash('success', 'Usulan dihapus.');
        redirect('admin/integrasi.php');
    }

    if (input('aksi') === 'wbp_hapus') {
        db_delete('wbp', 'id = ?', [$id]);
        flash('success', 'Data WBP dihapus.');
        redirect('admin/integrasi.php');
    }

    if (input('aksi') === 'wbp_baru') {
        $reg = input('no_register');
        if (mb_strlen($reg) < 3) {
            flash('error', 'Nomor register wajib diisi.');
            redirect('admin/integrasi.php');
        }
        db_insert('wbp', [
            'no_register'   => $reg,
            'nama'          => input('nama') ?: '-',
            'nama_samaran'  => input('nama_samaran') ?: null,
            'blok'          => input('blok') ?: null,
            'kamar'         => input('kamar') ?: null,
            'perkara'       => input('perkara') ?: null,
            'lama_pidana'   => input('lama_pidana') ?: null,
            'ekspirasi'     => input('ekspirasi') ?: null,
            'predikat_sppn' => input('predikat_sppn') ?: 'Baik',
        ]);
        flash('success', 'Data WBP ditambahkan.');
        redirect('admin/integrasi.php');
    }

    $status = input('status');
    if (in_array($status, ['berkas', 'litmas', 'kanwil', 'sk', 'ditolak'], true)) {
        $progres = match ($status) {
            'berkas'  => 20,
            'litmas'  => 45,
            'kanwil'  => 85,
            'sk'      => 100,
            'ditolak' => 0,
        };
        db_update('integration_applications', [
            'status'  => $status,
            'progres' => $progres,
            'catatan' => input('catatan') ?: null,
        ], 'id = :wid', ['wid' => $id]);
        log_activity('ubah', 'integrasi', $id, 'Status usulan: ' . $status);
        flash('success', 'Status usulan diperbarui.');
    }
    redirect('admin/integrasi.php');
}

$detail = $id ? fetch_one(
    "SELECT a.*, w.nama AS wbp_nama, w.no_register, p.nama AS program_nama
     FROM integration_applications a
     JOIN wbp w ON w.id = a.wbp_id
     JOIN integration_programs p ON p.id = a.program_id
     WHERE a.id = ?",
    [$id]
) : null;

$items = fetch_all(
    "SELECT a.*, w.nama AS wbp_nama, w.no_register, p.kode AS program_kode
     FROM integration_applications a
     JOIN wbp w ON w.id = a.wbp_id
     JOIN integration_programs p ON p.id = a.program_id
     ORDER BY a.updated_at DESC"
);

$wbpList = fetch_all('SELECT * FROM wbp ORDER BY nama ASC');

require_once __DIR__ . '/includes/admin-header.php';
?>
<?php admin_page_head('Usulan Integrasi WBP', 'Total ' . count($items) . ' usulan terdaftar.'); ?>

<?php if ($detail): ?>
    <div class="mb-4 rounded-xl border border-slate-200 bg-white shadow-card">
        <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-200 px-4 py-3">
            <div>
                <h2 class="text-title-md font-title-md font-bold text-primary-container"><?= e($detail['wbp_nama']) ?></h2>
                <p class="text-body-sm text-slate-500 tabular"><?= e($detail['no_register']) ?> • <?= e($detail['program_nama']) ?></p>
            </div>
            <a href="<?= e(base_url('admin/integrasi.php')) ?>" class="text-label-md font-bold text-slate-500 hover:text-primary-container">Tutup</a>
        </div>
        <form method="post" class="flex flex-col gap-3 p-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $detail['id'] ?>">
            <div class="grid gap-2 sm:grid-cols-2">
                <div>
                    <label for="status" class="field-label">Status Tahapan</label>
                    <select id="status" name="status" class="field-input">
                        <?php foreach (['berkas' => 'Pemberkasan', 'litmas' => 'Litmas & TPP', 'kanwil' => 'Verifikasi Kanwil', 'sk' => 'SK Terbit', 'ditolak' => 'Ditolak'] as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $detail['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="catatan" class="field-label">Catatan</label>
                    <input type="text" id="catatan" name="catatan" class="field-input" maxlength="255"
                           value="<?= e($detail['catatan'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-md self-start">
                <span class="material-symbols-outlined text-[18px]">save</span> Simpan
            </button>
        </form>
    </div>
<?php endif; ?>

<div class="grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
            <?php if ($items): ?>
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>WBP</th>
                                <th>Program</th>
                                <th>Progres</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $a): ?>
                                <tr>
                                    <td>
                                        <a href="<?= e(base_url('admin/integrasi.php?id=' . (int) $a['id'])) ?>"
                                           class="font-semibold text-primary-container hover:underline"><?= e($a['wbp_nama']) ?></a>
                                        <span class="block text-[11px] text-slate-500 tabular"><?= e($a['no_register']) ?></span>
                                    </td>
                                    <td class="whitespace-nowrap"><?= e($a['program_kode']) ?></td>
                                    <td class="min-w-[100px]">
                                        <div class="flex items-center gap-2">
                                            <span class="tabular text-[11px] text-slate-500"><?= (int) $a['progres'] ?>%</span>
                                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-200">
                                                <div class="h-full rounded-full bg-primary-container" style="width: <?= (int) $a['progres'] ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $a['status'] === 'ditolak' ? 'badge-danger' : ($a['status'] === 'sk' ? 'badge-success' : 'badge-warning') ?>">
                                            <?= e(strtoupper($a['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= admin_actions(
                                            base_url('admin/integrasi.php?id=' . (int) $a['id']),
                                            base_url('admin/integrasi.php?id=' . (int) $a['id']),
                                            'Hapus usulan ini?'
                                        ) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?php admin_empty('Belum ada usulan integrasi.', 'sync_alt'); ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <?php include __DIR__ . '/includes/form-wbp.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

