<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$R     = $cfg['route'];
$tabs  = ['all' => 'Semua', 'publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Menunggu Review', 'trash' => 'Sampah'];
$badge = ['publish' => 'success', 'draft' => 'secondary', 'review' => 'warning', 'trash' => 'danger'];
$sname = ['publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Review', 'trash' => 'Sampah'];
$n     = static fn ($k) => $k === 'all' ? array_sum(array_diff_key($counts, ['trash' => 1])) : (int) ($counts[$k] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="sec"><?= esc($cfg['label']) ?></h5>
    <?php if (can($R . '.create')): ?><a href="<?= base_url("admin/$R/create") ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Baru</a><?php endif; ?>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex gap-3 flex-wrap">
        <?php foreach ($tabs as $k => $l): ?>
            <a href="<?= base_url("admin/$R") . ($k === 'all' ? '' : "?status=$k") ?>" class="text-decoration-none <?= $status === $k ? 'fw-bold' : 'text-muted' ?>"><?= $l ?> <span class="text-muted">(<?= $n($k) ?>)</span></a>
        <?php endforeach; ?>
    </div>
    <form method="get" class="d-flex gap-2">
        <input type="hidden" name="status" value="<?= esc($status) ?>">
        <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari judul">
        <button class="btn btn-sm btn-outline-primary">Cari</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Judul</th><th>Penulis</th><th><?= $cfg['isPage'] ? 'Induk' : 'Kategori' ?></th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            <?php if (! $rows): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>
                        <?php if ($r['status'] === 'trash'): ?><strong><?= esc($r['title']) ?></strong>
                        <?php else: ?><a class="fw-semibold text-decoration-none" href="<?= base_url("admin/$R/{$r['id']}/edit") ?>"><?= esc($r['title']) ?></a><?php endif; ?>
                        <div class="small d-flex gap-2 mt-1">
                            <?php if ($r['status'] === 'trash'): ?>
                                <?php if (can($R . '.delete')): ?>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/restore") ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0">Pulihkan</button></form>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/delete") ?>" method="post" class="m-0" onsubmit="return confirm('Hapus permanen?')"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0 text-danger">Hapus Permanen</button></form>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (can($R . '.edit')): ?><a href="<?= base_url("admin/$R/{$r['id']}/edit") ?>">Edit</a><?php endif; ?>
                                <?php if (can($R . '.delete')): ?>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/trash") ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0 text-danger">Sampah</button></form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?= esc($r['author'] ?? '-') ?></td>
                    <td><?= esc(($cfg['isPage'] ? $r['parent_title'] : $r['category']) ?? '-') ?></td>
                    <td><span class="badge text-bg-<?= $badge[$r['status']] ?? 'secondary' ?>"><?= $sname[$r['status']] ?? $r['status'] ?></span></td>
                    <td class="text-muted small"><?= esc($r['published_at'] ?? $r['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
