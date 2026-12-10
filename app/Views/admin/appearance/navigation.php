<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1">Menu Navigasi</h5>
        <p class="text-muted small mb-0">Kelola tautan tambahan yang tampil pada navigasi website.</p>
    </div>
    <?php if (can('navigation.create')): ?><a href="<?= base_url('admin/navigation/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Tautan</a><?php endif; ?>
</div>
<div class="alert alert-info small">Beranda, Berita, Profil SDM, dan PPID adalah tautan utama tetap. Tautan aktif di bawah ini ditampilkan di header, menu mobile, dan footer.</div>

<?php if (! $items): ?>
    <div class="card p-4 text-center text-muted">Belum ada tautan tambahan. Halaman terbit tetap ditampilkan otomatis di navigasi.</div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Label</th><th>URL</th><th>Target</th><th>Status</th><th>Urutan</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($item['label']) ?></td>
                        <td class="text-muted text-break"><?= esc($item['url']) ?></td>
                        <td><?= (int) $item['target_blank'] === 1 ? 'Tab baru' : 'Tab yang sama' ?></td>
                        <td><span class="badge text-bg-<?= $item['status'] === 'publish' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($item['status'])) ?></span></td>
                        <td><?= (int) $item['sort_order'] ?></td>
                        <td class="text-end text-nowrap">
                            <?php if (can('navigation.edit')): ?><a href="<?= base_url('admin/navigation/' . (int) $item['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary" aria-label="Ubah"><i class="bi bi-pencil"></i></a><?php endif; ?>
                            <?php if (can('navigation.delete')): ?>
                                <form action="<?= base_url('admin/navigation/' . (int) $item['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus tautan <?= esc($item['label'], 'js') ?>?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
