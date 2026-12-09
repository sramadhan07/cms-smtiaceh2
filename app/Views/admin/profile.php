<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 fade-in">
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="sec mb-3"><i class="bi bi-person-gear me-2"></i>Data Profil</h5>
            <form action="<?= base_url('admin/profile') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'])) ?>" required></div>
                <div class="mb-3"><label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= esc(old('username', $user['username'])) ?>" required></div>
                <div class="mb-4"><label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'])) ?>" required></div>
                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Profil</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="sec mb-3"><i class="bi bi-key me-2"></i>Ganti Password</h5>
            <form action="<?= base_url('admin/password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Password saat ini</label>
                    <input type="password" name="current_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password baru (min. 8 karakter)</label>
                    <input type="password" name="new_password" class="form-control" minlength="8" required></div>
                <div class="mb-4"><label class="form-label">Ulangi password baru</label>
                    <input type="password" name="confirm_password" class="form-control" minlength="8" required></div>
                <button class="btn btn-primary"><i class="bi bi-shield-check"></i> Perbarui Password</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
