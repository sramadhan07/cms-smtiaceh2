<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Role</th>
                    <th>Deskripsi</th>
                    <th>Permission</th>
                    <th>Pengguna</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($roles)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada role.</td></tr>
            <?php endif; ?>
            <?php foreach ($roles as $r): ?>
                <tr>
                    <td>
                        <strong><?= esc($r['name']) ?></strong><br>
                        <small class="text-muted"><?= esc($r['slug']) ?></small>
                    </td>
                    <td><?= esc($r['description']) ?></td>
                    <td><?= (int) $r['total_permission'] ?></td>
                    <td><?= (int) $r['total_user'] ?></td>
                    <td class="text-end">
                        <?php if ($r['slug'] === 'super-admin'): ?>
                            <span class="text-muted small">Akses penuh</span>
                        <?php elseif (can('users.manage')): ?>
                            <a href="<?= base_url('admin/roles/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Atur Hak Akses</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>