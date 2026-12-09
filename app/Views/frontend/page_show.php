<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<article>
  <header class="phero">
    <a class="back" href="<?= base_url() ?>">Beranda</a><?php if ($parent): ?> <span class="back">&rsaquo;</span> <a class="back" href="<?= base_url($parent['slug']) ?>"><?= esc($parent['title']) ?></a><?php endif; ?>
    <h1 class="serif"><?= esc($page['title']) ?></h1>
  </header>
  <div class="prose"><?= clean_html((string) $page['content']) ?></div>
</article>
<?php if ($children): ?>
<section class="sec" style="padding-top:0">
  <h2 class="serif" style="font-size:2rem">Di bagian ini</h2>
  <div class="grid">
    <?php foreach ($children as $c): ?>
    <a class="card rv" href="<?= base_url($c['slug']) ?>"><h3 class="serif"><?= esc($c['title']) ?></h3><p>Buka halaman &rarr;</p></a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>
