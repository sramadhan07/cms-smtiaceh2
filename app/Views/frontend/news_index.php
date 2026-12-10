<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<?php
$page = max(1, (int) ($_GET['page'] ?? 1));
$link = static fn (int $p) => base_url('berita') . '?' . http_build_query(array_filter(['kategori' => $cat, 'q' => $q, 'page' => $p > 1 ? $p : null]));
?>
<header class="phero">
  <span class="tag">Berita &amp; Artikel</span>
  <h1 class="serif">Kabar <span class="gold">Terbaru</span></h1>
  <form class="search" method="get" action="<?= base_url('berita') ?>">
    <?php if ($cat): ?><input type="hidden" name="kategori" value="<?= esc($cat) ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari berita...">
  </form>
  <div class="chips">
    <a href="<?= base_url('berita') ?>" class="<?= $cat ? '' : 'on' ?>">Semua</a>
    <?php foreach ($cats as $c): ?><a href="<?= base_url('berita?kategori=' . $c['slug']) ?>" class="<?= $cat === $c['slug'] ? 'on' : '' ?>"><?= esc($c['name']) ?> (<?= (int) $c['total'] ?>)</a><?php endforeach; ?>
  </div>
</header>
<section class="sec" style="padding-top:1rem">
  <?php if (! $rows): ?><p class="empty">Belum ada berita yang cocok.</p><?php endif; ?>
  <div class="grid">
    <?php foreach ($rows as $a): ?>
    <a class="card rv" href="<?= base_url('berita/' . $a['slug']) ?>">
      <div class="news-index-thumb">
        <?php if (! empty($a['thumbnail'])): ?>
          <img src="<?= base_url('uploads/' . esc($a['thumbnail'])) ?>" alt="" loading="lazy">
        <?php else: ?>
          <span>SMTI ACEH</span>
        <?php endif; ?>
      </div>
      <span class="n"><?= esc(strtoupper($a['category'] ?? 'Berita')) ?> &middot; <?= esc(tgl_id($a['published_at'])) ?></span>
      <h3 class="serif"><?= esc($a['title']) ?></h3><p><?= esc(ringkas($a)) ?></p>
    </a>
    <?php endforeach; ?>
  </div>
  <?php if ($pages > 1): ?>
  <div class="pgr">
    <?php if ($page > 1): ?><a class="btn ghost" href="<?= $link($page - 1) ?>">&larr; Sebelumnya</a><?php endif; ?>
    <span>Halaman <?= $page ?> / <?= $pages ?></span>
    <?php if ($page < $pages): ?><a class="btn ghost" href="<?= $link($page + 1) ?>">Berikutnya &rarr;</a><?php endif; ?>
  </div>
  <?php endif; ?>
</section>
<?= $this->endSection() ?>
