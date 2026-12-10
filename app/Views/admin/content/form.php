<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$R      = $cfg['route'];
$edit   = $row !== null;
$val    = static fn ($k, $d = '') => old($k, $row[$k] ?? $d);
$pubVal = ! empty($row['published_at']) ? date('Y-m-d\TH:i', strtotime($row['published_at'])) : '';
?>
<form action="<?= $edit ? base_url("admin/$R/{$row['id']}/update") : base_url("admin/$R/store") ?>" method="post" enctype="multipart/form-data" id="frm">
    <?= csrf_field() ?>
    <div class="row g-3 fade-in">
        <div class="col-lg-8">
            <div class="card p-4 mb-3">
                <input type="text" name="title" id="title" class="form-control form-control-lg fw-bold mb-3" placeholder="Judul di sini" value="<?= esc($val('title')) ?>" required maxlength="200">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text">Permalink: /<?= $cfg['isPage'] ? '' : 'berita/' ?></span>
                    <input type="text" name="slug" id="slug" class="form-control" value="<?= esc($val('slug')) ?>" placeholder="otomatis dari judul">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">Konten</span>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Mode Editor">
                        <button type="button" id="btn-visual" class="btn btn-primary active">Visual</button>
                        <button type="button" id="btn-html" class="btn btn-outline-secondary">HTML</button>
                    </div>
                </div>

                <div id="ed-visual-wrap">
                    <div id="ed" style="min-height:340px"></div>
                </div>

                <div id="ed-html-wrap" class="d-none">
                    <textarea id="html-code" rows="16" class="form-control" style="font-family:monospace;font-size:.9rem;background:#0f172a;color:#e2e8f0" placeholder="<p>Tulis kode HTML di sini...</p>"></textarea>
                </div>

                <textarea name="content" id="content" hidden><?= esc($val('content')) ?></textarea>
            </div>

            <?php if (! $cfg['isPage']): ?>
                <div class="card p-4 mb-3">
                    <label class="form-label fw-semibold">Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" id="excerpt" rows="3" class="form-control" maxlength="300"><?= esc($val('excerpt')) ?></textarea>
                </div>
            <?php endif; ?>

            <div class="card p-4">
                <div class="small text-muted mb-2">Pratinjau hasil pencarian Google</div>
                <div id="gp-t" style="color:#1a0dab;font-size:1.15rem"></div>
                <div id="gp-u" style="color:#188038;font-size:.85rem"></div>
                <div id="gp-d" class="text-muted small"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 mb-3">
                <h6 class="fw-bold mb-3">Publikasi</h6>
                <?php if ($edit): $sn = ['publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Menunggu Review', 'trash' => 'Sampah']; ?>
                    <div class="mb-3 small">Status: <span class="badge text-bg-primary"><?= $sn[$row['status']] ?? $row['status'] ?></span></div>
                <?php endif; ?>
                <label class="form-label small">Jadwal / tanggal terbit</label>
                <input type="datetime-local" name="published_at" class="form-control mb-3" value="<?= esc($pubVal) ?>">
                <div class="d-flex gap-2">
                    <button type="submit" name="status" value="draft" class="btn btn-outline-secondary flex-fill">Simpan Draf</button>
                    <?php if (can($R . '.publish')): ?>
                        <button type="submit" name="status" value="publish" class="btn btn-primary flex-fill"><?= ($edit && $row['status'] === 'publish') ? 'Perbarui' : 'Terbitkan' ?></button>
                    <?php else: ?>
                        <button type="submit" name="status" value="review" class="btn btn-primary flex-fill">Kirim Review</button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! $cfg['isPage']): ?>
                <div class="card p-4 mb-3">
                    <label for="thumbnail" class="form-label fw-semibold">Gambar Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 5 MB.</div>
                    <img
                        id="thumbnail-preview"
                        class="img-fluid rounded mt-3"
                        style="max-height:220px;object-fit:cover"
                        src="<?= ! empty($row['thumbnail']) ? esc(base_url('uploads/' . $row['thumbnail'])) : '' ?>"
                        alt="Pratinjau thumbnail"
                        <?= empty($row['thumbnail']) ? 'hidden' : '' ?>>
                </div>
                <div class="card p-4">
                    <h6 class="fw-bold mb-3">Kategori</h6>
                    <select name="category_id" class="form-select">
                        <option value="">&mdash; Tanpa kategori &mdash;</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (int) $val('category_id', 0) === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <a href="<?= base_url('admin/categories') ?>" class="small mt-2">Kelola kategori</a>
                </div>
            <?php else: ?>
                <div class="card p-4">
                    <h6 class="fw-bold mb-3">Atribut Halaman</h6>
                    <label class="form-label small">Halaman induk</label>
                    <select name="parent_id" class="form-select mb-3">
                        <option value="">&mdash; Tanpa induk &mdash;</option>
                        <?php foreach ($parents as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= (int) $val('parent_id', 0) === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label small">Template</label>
                    <select name="template" class="form-select mb-3">
                        <?php foreach (['default' => 'Default', 'full' => 'Lebar Penuh', 'profil' => 'Profil'] as $k => $l): ?>
                            <option value="<?= $k ?>" <?= $val('template', 'default') === $k ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label small">Urutan tampil</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= (int) $val('sort_order', 0) ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
(function () {
    var q = new Quill('#ed', {
        theme: 'snow',
        placeholder: 'Mulai menulis...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link', 'image'],
                ['clean']
            ]
        }
    });

    var ta = document.getElementById('content'),
        t = document.getElementById('title'),
        s = document.getElementById('slug'),
        ex = document.getElementById('excerpt'),
        thumbnailInput = document.getElementById('thumbnail'),
        thumbnailPreview = document.getElementById('thumbnail-preview'),
        btnVisual = document.getElementById('btn-visual'),
        btnHtml = document.getElementById('btn-html'),
        visualWrap = document.getElementById('ed-visual-wrap'),
        htmlWrap = document.getElementById('ed-html-wrap'),
        htmlCode = document.getElementById('html-code'),
        isHtmlMode = false;

    if (thumbnailInput && thumbnailPreview) {
        thumbnailInput.addEventListener('change', function () {
            var file = thumbnailInput.files && thumbnailInput.files[0];
            if (file) {
                thumbnailPreview.src = URL.createObjectURL(file);
                thumbnailPreview.hidden = false;
            }
        });
    }

    function getQuillHtml() {
        return q.getText().trim() === '' && !q.root.querySelector('img') ? '' : q.root.innerHTML;
    }

    function setQuillHtml(html) {
        if (!html || html.trim() === '') {
            q.setText('');
        } else {
            q.clipboard.dangerouslyPasteHTML(html);
        }
    }

    if (ta.value) {
        setQuillHtml(ta.value);
        htmlCode.value = ta.value;
    }

    btnVisual.addEventListener('click', function () {
        if (!isHtmlMode) return;
        setQuillHtml(htmlCode.value);
        isHtmlMode = false;

        htmlWrap.classList.add('d-none');
        visualWrap.classList.remove('d-none');
        btnVisual.classList.add('btn-primary', 'active');
        btnVisual.classList.remove('btn-outline-secondary');
        btnHtml.classList.add('btn-outline-secondary');
        btnHtml.classList.remove('btn-primary', 'active');
        prev();
    });

    btnHtml.addEventListener('click', function () {
        if (isHtmlMode) return;
        htmlCode.value = getQuillHtml();
        isHtmlMode = true;

        visualWrap.classList.add('d-none');
        htmlWrap.classList.remove('d-none');
        btnHtml.classList.add('btn-primary', 'active');
        btnHtml.classList.remove('btn-outline-secondary');
        btnVisual.classList.add('btn-outline-secondary');
        btnVisual.classList.remove('btn-primary', 'active');
        htmlCode.focus();
    });

    document.getElementById('frm').addEventListener('submit', function () {
        ta.value = isHtmlMode ? htmlCode.value : getQuillHtml();
    });

    var manual = s.value !== '';
    s.addEventListener('input', function () { manual = true; prev(); });
    function slugify(v) { return v.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); }
    function prev() {
        if (!manual) s.value = slugify(t.value);
        document.getElementById('gp-t').textContent = t.value || 'Judul halaman';
        document.getElementById('gp-u').textContent = location.origin + '/' + <?= json_encode($cfg['isPage'] ? '' : 'berita/') ?> + (s.value || 'slug');
        if (ex) {
            document.getElementById('gp-d').textContent = ex.value || '';
        } else if (isHtmlMode) {
            var tmp = document.createElement('div');
            tmp.innerHTML = htmlCode.value;
            document.getElementById('gp-d').textContent = (tmp.textContent || '').trim().slice(0, 150);
        } else {
            document.getElementById('gp-d').textContent = q.getText().trim().slice(0, 150);
        }
    }
    t.addEventListener('input', prev);
    if (ex) ex.addEventListener('input', prev);
    htmlCode.addEventListener('input', function () { if (!ex && isHtmlMode) prev(); });
    q.on('text-change', function () { if (!ex && !isHtmlMode) prev(); });
    prev();
})();
</script>
<?= $this->endSection() ?>