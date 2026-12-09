<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Cari nama / username / email">
        <button class="btn btn-outline-primary">Cari</button>
    </form>
    <?php if (can('users.create')): ?>
        <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
            <?php endif; ?>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= esc($u['name']) ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><?= esc($u['role_names'] ?? '-') ?></td>
                    <td>
                        <span class="badge bg-<?= $u['status'] === 'active' ? 'success' : ($u['status'] === 'inactive' ? 'secondary' : 'danger') ?>">
                            <?= esc($u['status']) ?>
                        </span>
                    </td>
                    <td><?= esc($u['last_login'] ?? '-') ?></td>
                    <td class="text-end">
                        <?php if (can('users.edit')): ?>
                            <a href="<?= base_url('admin/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <?php endif; ?>
                        <?php if (can('users.delete') && (int) $u['id'] !== (int) session('userId')): ?>
                            <form action="<?= base_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus pengguna ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>