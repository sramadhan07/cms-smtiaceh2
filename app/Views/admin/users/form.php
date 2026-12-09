<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $user !== null; ?>
<div class="card shadow-sm border-0" style="max-width:640px">
    <div class="card-body">
        <form action="<?= $isEdit ? base_url('admin/users/' . $user['id'] . '/update') : base_url('admin/users/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'] ?? '')) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= esc(old('username', $user['username'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <?= $isEdit ? '(kosongkan jika tidak diganti)' : '(min. 8 karakter)' ?></label>
                <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <?php $status = old('status', $user['status'] ?? 'active'); ?>
                <select name="status" class="form-select">
                    <?php foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif', 'suspended' => 'Ditangguhkan'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $status === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Role</label>
                <?php $checked = (int) (old('role') ?: ($userRole[0] ?? 0)); ?>
                <?php foreach ($roles as $r): ?>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="role" id="role<?= $r['id'] ?>" value="<?= $r['id'] ?>"
                            <?= $checked === (int) $r['id'] ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="role<?= $r['id'] ?>"><?= esc($r['name']) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/users') ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>