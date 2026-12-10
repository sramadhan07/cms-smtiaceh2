<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<?php
$featured = $featured ?? null;
$mostRead = $mostRead ?? [];
$rows = $rows ?? [];
$cats = $cats ?? [];
$cat = $cat ?? '';
$q = $q ?? '';
$page = $page ?? 1;
$pages = $pages ?? 1;
$total = $total ?? count($rows);
$hasViewCount = $hasViewCount ?? false;

$pageUrl = static function (int $targetPage) use ($cat, $q): string {
    $params = array_filter([
        'kategori' => $cat !== '' ? $cat : null,
        'q' => $q !== '' ? $q : null,
        'page' => $targetPage > 1 ? $targetPage : null,
    ], static fn ($value): bool => $value !== null && $value !== '');

    return base_url('berita') . ($params !== [] ? '?' . http_build_query($params) : '') . '#artikel';
};
$categoryUrl = static function (string $slug) use ($q): string {
    $params = array_filter([
        'kategori' => $slug !== '' ? $slug : null,
        'q' => $q !== '' ? $q : null,
    ], static fn ($value): bool => $value !== null && $value !== '');

    return base_url('berita') . ($params !== [] ? '?' . http_build_query($params) : '') . '#kategori';
};
?>

<section class="news-hub">
  <header class="news-hub-header">
    <div>
      <span class="news-hub-eyebrow">KABAR TERKINI · SMK SMTI BANDA ACEH</span>
      <h1>Berita yang <span>menggerakkan.</span></h1>
      <p>Berita, prestasi, dan informasi penting dari sekolah kita.</p>
    </div>
    <form class="news-hub-search" method="get" action="<?= base_url('berita') ?>" role="search">
      <?php if ($cat !== ''): ?><input type="hidden" name="kategori" value="<?= esc($cat) ?>"><?php endif; ?>
      <label class="sr-only" for="newsSearch">Cari berita</label>
      <input id="newsSearch" type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari berita...">
      <button type="submit" aria-label="Cari berita">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
      </button>
    </form>
  </header>

  <div class="news-dashboard">
    <div class="news-dashboard-feature">
      <?php if ($featured): ?>
      <a class="news-lead-card" href="<?= base_url('berita/' . $featured['slug']) ?>">
        <?php if (! empty($featured['thumbnail'])): ?>
          <img class="news-lead-image" src="<?= base_url('uploads/' . esc($featured['thumbnail'])) ?>" alt="<?= esc($featured['title']) ?>">
        <?php else: ?>
          <div class="news-lead-image news-lead-fallback" aria-hidden="true"><span>SMTI<br>ACEH</span></div>
        <?php endif; ?>
        <div class="news-lead-overlay">
          <span class="news-lead-label">BERITA UTAMA</span>
          <span class="news-lead-meta"><?= esc(strtoupper($featured['category'] ?? 'Berita')) ?> <i>·</i> <?= esc(tgl_id($featured['published_at'])) ?></span>
          <h2><?= esc($featured['title']) ?></h2>
          <p><?= esc(ringkas($featured, 145)) ?></p>
          <span class="news-lead-link">Baca selengkapnya <b aria-hidden="true">→</b></span>
        </div>
      </a>
      <?php else: ?>
      <div class="news-lead-card news-lead-empty">
        <span class="news-lead-label">BERITA UTAMA</span>
        <h2>Belum ada berita terbaru</h2>
        <p>Berita yang diterbitkan akan tampil di sini.</p>
      </div>
      <?php endif; ?>
    </div>

    <aside class="news-dashboard-aside" aria-label="Artikel populer dan informasi">
      <section class="news-most-read">
        <div class="news-panel-heading">
          <div>
            <h2>Most Read</h2>
            <p><?= $hasViewCount ? 'Paling banyak dibaca' : 'Daftar terbaru sementara' ?></p>
          </div>
          <span class="news-live-dot" aria-hidden="true"></span>
        </div>
        <?php if ($mostRead): ?>
        <ol class="news-most-read-list">
          <?php foreach ($mostRead as $index => $article): ?>
          <li>
            <a href="<?= base_url('berita/' . $article['slug']) ?>">
              <span class="news-most-rank"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="news-most-copy">
                <strong><?= esc($article['title']) ?></strong>
                <small><?= esc($article['category'] ?? 'Berita') ?> <i>·</i> <?= esc(tgl_id($article['published_at'])) ?></small>
              </span>
              <span class="news-most-arrow" aria-hidden="true">↗</span>
            </a>
          </li>
          <?php endforeach; ?>
        </ol>
        <?php else: ?>
          <p class="news-sidebar-empty">Artikel populer akan tampil setelah berita diterbitkan.</p>
        <?php endif; ?>
      </section>

      <div class="news-info-widgets">
        <section class="news-info-widget weather-widget" aria-label="Widget cuaca Banda Aceh">
          <span class="news-widget-label">CUACA LOKAL</span>
          <strong>Banda Aceh</strong>
          <span class="news-widget-status">Data belum terhubung</span>
          <span class="news-widget-icon" aria-hidden="true">☁</span>
        </section>
        <section class="news-info-widget market-widget" aria-label="Widget indeks pasar">
          <span class="news-widget-label">PASAR</span>
          <strong>Indeks IHSG</strong>
          <span class="news-widget-status">Data belum terhubung</span>
          <span class="news-widget-icon" aria-hidden="true">↗</span>
        </section>
      </div>
    </aside>
  </div>

  <section class="news-feed" id="artikel">
    <div class="news-feed-heading">
      <div>
        <span class="news-hub-eyebrow">PILIHAN EDITOR</span>
        <h2>Jelajahi berita</h2>
      </div>
      <?php if ($total > 0): ?>
        <span class="news-feed-count"><?= number_format($total, 0, ',', '.') ?> artikel</span>
      <?php endif; ?>
    </div>

    <nav class="news-category-tabs" id="kategori" aria-label="Filter kategori berita">
      <a href="<?= esc($categoryUrl('')) ?>" class="<?= $cat === '' ? 'active' : '' ?>" <?= $cat === '' ? 'aria-current="page"' : '' ?>>Semua</a>
      <?php foreach ($cats as $category): ?>
        <a href="<?= esc($categoryUrl($category['slug'])) ?>" class="<?= $cat === $category['slug'] ? 'active' : '' ?>" <?= $cat === $category['slug'] ? 'aria-current="page"' : '' ?>>
          <?= esc($category['name']) ?>
          <span><?= (int) $category['total'] ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <?php if ($q !== ''): ?>
      <p class="news-search-summary">Hasil pencarian untuk <strong><?= esc($q) ?></strong></p>
    <?php endif; ?>

    <?php if ($rows): ?>
    <div class="news-feed-grid">
      <?php foreach ($rows as $article): ?>
      <a class="news-feed-card" href="<?= base_url('berita/' . $article['slug']) ?>">
        <div class="news-feed-thumb">
          <?php if (! empty($article['thumbnail'])): ?>
            <img src="<?= base_url('uploads/' . esc($article['thumbnail'])) ?>" alt="<?= esc($article['title']) ?>" loading="lazy">
          <?php else: ?>
            <span aria-hidden="true">SMTI ACEH</span>
          <?php endif; ?>
          <?php if (strtolower((string) ($article['category_slug'] ?? '')) === 'pengumuman' || strtolower((string) ($article['category'] ?? '')) === 'pengumuman'): ?>
            <span class="news-feed-announcement">Pengumuman</span>
          <?php endif; ?>
        </div>
        <div class="news-feed-card-body">
          <span class="news-feed-meta"><?= esc(strtoupper($article['category'] ?? 'Berita')) ?> <i>·</i> <?= esc(tgl_id($article['published_at'])) ?></span>
          <h3><?= esc($article['title']) ?></h3>
          <p><?= esc(ringkas($article, 125)) ?></p>
          <span class="news-feed-read">Baca artikel <b aria-hidden="true">→</b></span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="news-feed-empty">Belum ada berita yang cocok dengan pilihan ini.</p>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
    <nav class="news-pager" aria-label="Navigasi halaman berita">
      <?php if ($page > 1): ?>
        <a class="pager-btn" rel="prev" href="<?= esc($pageUrl($page - 1)) ?>">&larr; Sebelumnya</a>
      <?php else: ?>
        <span class="pager-btn is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
      <?php endif; ?>
      <div class="pager-pages" aria-label="Pilih halaman">
        <?php for ($number = 1; $number <= $pages; $number++): ?>
          <?php if ($number === $page): ?>
            <span class="pager-num active" aria-current="page"><?= $number ?></span>
          <?php else: ?>
            <a class="pager-num" href="<?= esc($pageUrl($number)) ?>"><?= $number ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </div>
      <?php if ($page < $pages): ?>
        <a class="pager-btn" rel="next" href="<?= esc($pageUrl($page + 1)) ?>">Berikutnya &rarr;</a>
      <?php else: ?>
        <span class="pager-btn is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
      <?php endif; ?>
    </nav>
    <?php endif; ?>
  </section>
</section>
<?= $this->endSection() ?>
