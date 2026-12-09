<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0" style="max-width:480px">
    <div class="card-body">
        <form action="<?= base_url('admin/password') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Password saat ini</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password baru (min. 8 karakter)</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ulangi password baru</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>