<?php
/**
 * CMS — Pengaduan masyarakat (WBS/SP4N/PPID/Aspirasi).
 */
require_once dirname(__DIR__) . '/config/config.php';

auth_required();
require_access('pengaduan');

$page_title  = 'Pengaduan Masyarakat';
$active_menu = 'pengaduan';

$id = input_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (input('aksi') === 'hapus') {
        db_delete('complaints', 'id = ?', [$id]);
        flash('success', 'Pengaduan dihapus.');
        redirect('admin/pengaduan.php');
    }

    $status = input('status');
    if (in_array($status, ['baru', 'diproses', 'selesai', 'ditolak'], true)) {
        db_update('complaints', [
            'status'         => $status,
            'tanggapan'      => input('tanggapan') ?: null,
            'ditangani_oleh' => auth_user()['id'],
            'ditanggapi_at'  => date('Y-m-d H:i:s'),
        ], 'id = :wid', ['wid' => $id]);

        // kirim notifikasi WhatsApp ke pelapor
        $row = fetch_one('SELECT * FROM complaints WHERE id = ?', [$id]);
        if ($row) {
            wa_notify_complaint($row, 'complaint_updated');
        }

        log_activity('tanggapi', 'pengaduan', $id, 'Status: ' . $status);
        flash('success', 'Pengaduan diperbarui' . (wa_enabled() ? ' dan notifikasi WhatsApp dikirim.' : '.'));
    }
    redirect('admin/pengaduan.php');
}

$detail = $id ? fetch_one('SELECT * FROM complaints WHERE id = ?', [$id]) : null;

$filterStatus = input('status', '');
$cari   = input('q', '');
$where  = '1=1';
$params = [];

if (in_array($filterStatus, ['baru', 'diproses', 'selesai', 'ditolak'], true)) {
    $where .= ' AND status = ?';
    $params[] = $filterStatus;
}
if ($cari !== '') {
    $where .= ' AND (kode_laporan LIKE ? OR judul LIKE ? OR nama LIKE ?)';
    array_push($params, "%$cari%", "%$cari%", "%$cari%");
}

$total = fetch_count("SELECT COUNT(*) FROM complaints WHERE {$where}", $params);
$pager = paginate($total, 12, input_int('halaman', 1));
$items = fetch_all(
    "SELECT * FROM complaints WHERE {$where} ORDER BY created_at DESC
     LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
    $params
);

require_once __DIR__ . '/includes/admin-header.php';
?>
<?php admin_page_head('Pengaduan Masyarakat', 'Total ' . (int) $pager['total'] . ' laporan pada filter ini.'); ?>

<form method="get" class="mb-3 flex flex-col gap-2 sm:flex-row">
    <label class="relative flex-1">
        <span class="sr-only">Cari</span>
        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-slate-400">search</span>
        <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Kode laporan, judul, nama pelapor…" class="field-input pl-9">
    </label>
    <select name="status" class="field-input sm:w-44">
        <option value="">Semua status</option>
        <?php foreach (['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $k => $v): ?>
            <option value="<?= $k ?>" <?= $filterStatus === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary btn-md shrink-0">
        <span class="material-symbols-outlined text-[18px]">filter_alt</span> Terapkan
    </button>
</form>

<?php if ($detail): ?>
    <?php include __DIR__ . '/includes/detail-pengaduan.php'; ?>
<?php endif; ?>


<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
    <?php if ($items): ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $c): ?>
                        <?php $st = badge_status_complaint($c['status']); ?>
                        <tr>
                            <td class="whitespace-nowrap font-semibold tabular text-primary-container"><?= e($c['kode_laporan']) ?></td>
                            <td class="max-w-xs">
                                <a href="<?= e(base_url('admin/pengaduan.php?id=' . (int) $c['id'])) ?>" class="font-semibold text-on-surface hover:text-primary-container line-clamp-2">
                                    <?= e($c['judul']) ?>
                                </a>
                            </td>
                            <td><span class="badge badge-neutral"><?= e(strtoupper($c['tipe'])) ?></span></td>
                            <td><?= $c['is_rahasia'] ? '<span class="text-slate-400">Anonim</span>' : e($c['nama']) ?></td>
                            <td><span class="badge <?= e($st['class']) ?>"><?= e($st['label']) ?></span></td>
                            <td class="whitespace-nowrap"><?= e(tanggal_id($c['created_at'])) ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="<?= e(base_url('admin/pengaduan.php?id=' . (int) $c['id'])) ?>"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Tinjau">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </a>
                                    <form method="post" class="inline" data-delete="Hapus laporan ini?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-danger-container hover:text-danger" title="Hapus">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php admin_pagination($pager, base_url('admin/pengaduan.php'), array_filter(['q' => $cari, 'status' => $filterStatus])); ?>
    <?php else: ?>
        <?php admin_empty('Belum ada pengaduan pada filter ini.', 'support_agent'); ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

