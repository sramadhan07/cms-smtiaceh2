<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <?php if (can('posts.edit')): ?>
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Tambah Kategori</h6>
            <form action="<?= base_url('admin/categories/store') ?>" method="post">
                <?= csrf_field() ?>
                <input type="text" name="name" class="form-control mb-3" placeholder="Nama kategori" maxlength="100" required>
                <button class="btn btn-primary w-100">Tambah</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-lg-8">
        <div class="card">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Nama</th><th>Slug</th><th>Berita</th><th></th></tr></thead>
                <tbody>
                <?php if (! $rows): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr><?php endif; ?>
                <?php foreach ($rows as $c): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td><td class="text-muted"><?= esc($c['slug']) ?></td><td><?= (int) $c['total'] ?></td>
                        <td class="text-end">
                            <?php if (can('posts.edit')): ?>
                            <form action="<?= base_url("admin/categories/{$c['id']}/delete") ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
