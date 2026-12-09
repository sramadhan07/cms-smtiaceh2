<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<form action="<?= base_url('admin/roles/' . $role['id'] . '/update') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
        <?php foreach ($grouped as $module => $perms): if (in_array($module, ['users', 'logs', 'backup', 'settings', 'appearance'], true)) continue; ?>
            <div class="col-md-6 col-xl-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <strong><?= esc(ucwords(str_replace('_', ' ', $module))) ?></strong>
                        <div class="form-check m-0">
                            <input class="form-check-input check-all" type="checkbox" id="all-<?= esc($module) ?>" data-module="<?= esc($module) ?>">
                            <label class="form-check-label small" for="all-<?= esc($module) ?>">Semua</label>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($perms as $p): ?>
                            <?php $action = substr($p['slug'], strpos($p['slug'], '.') + 1); ?>
                            <div class="form-check">
                                <input class="form-check-input perm-<?= esc($module) ?>" type="checkbox" name="permissions[]"
                                       id="p<?= $p['id'] ?>" value="<?= $p['id'] ?>" <?= in_array((int) $p['id'], $owned, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="p<?= $p['id'] ?>"><?= esc(ucfirst($action)) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">Simpan Hak Akses</button>
        <a href="<?= base_url('admin/roles') ?>" class="btn btn-light">Batal</a>
    </div>
</form>

<script>
document.querySelectorAll('.check-all').forEach(function (box) {
    box.addEventListener('change', function () {
        document.querySelectorAll('.perm-' + box.dataset.module).forEach(function (c) { c.checked = box.checked; });
    });
});
</script>
<?= $this->endSection() ?>