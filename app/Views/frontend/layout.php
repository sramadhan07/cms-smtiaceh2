<?php
helper('site');
$now = date('Y-m-d H:i:s');
try {
    $navPages = db_connect()->table('pages')->select('title, slug')->where('status', 'publish')->where('parent_id', null)
        ->where('published_at <=', $now)->orderBy('sort_order')->orderBy('title')->limit(5)->get()->getResultArray();
} catch (\Throwable $e) {
    $navPages = [];
}
$full = ($title ?? 'SMK SMTI Banda Aceh') . (($home ?? false) ? ' | Mencetak Generasi Unggul Teknologi Industri' : ' | SMK SMTI Banda Aceh');
$desc = $desc ?? 'SMK SMTI Banda Aceh membekali siswa dengan kompetensi teknologi industri, karakter profesional, dan pengalaman praktik nyata.';
$currentUri = trim(uri_string(), '/');
$ic = [
    'home'  => '<path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    'news'  => '<path d="M4 4h13a2 2 0 0 1 2 2v13H6a2 2 0 0 1-2-2z"/><path d="M8 8h7M8 12h7M8 16h4"/>',
    'info'  => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.01"/>',
    'spmb'  => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>',
    'menu'  => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.8"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.8"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.8"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.8"/>',
    'doc'   => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h4M9 13h6M9 17h6"/>',
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
];
$svg = static fn (string $n, string $cls = 'i') => '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ic[$n] . '</svg>';
$isHome = $currentUri === '';
$isNews = str_starts_with($currentUri, 'berita');
$isPpid = $currentUri === 'ppid';
$isSpmb = $currentUri === 'spmb';
$isGallery = str_starts_with($currentUri, 'galeri');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#003366">
<meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-status-bar-style" content="default">
<title><?= esc($full) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<meta property="og:title" content="<?= esc($full) ?>"><meta property="og:description" content="<?= esc($desc) ?>"><meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/site.css?v=19') ?>">
</head>
<body>
<?php if ($preloader ?? false): ?><div id="pre"><div><b>SMTI</b><span></span></div></div><?php endif; ?>

<nav id="mainNav">
  <!-- KIRI: Logo -->
  <a href="<?= base_url() ?>" class="logo">
    <em>SMTI</em>
    <div class="logo-sub">
      <strong>SMK SMTI</strong>
      <span>BANDA ACEH</span>
    </div>
  </a>

  <!-- TENGAH: Kapsul menu (desktop) dengan sliding pill -->
  <div class="nav-center">
    <ul id="navMenu">
      <li class="nav-pill-indicator" id="navIndicator" aria-hidden="true"></li>
      <li><a href="<?= base_url() ?>" class="<?= $isHome ? 'active' : '' ?>">Beranda</a></li>
      <?php foreach ($navPages as $p): ?>
        <li><a href="<?= base_url($p['slug']) ?>" class="<?= ($currentUri === trim($p['slug'], '/')) ? 'active' : '' ?>"><?= esc($p['title']) ?></a></li>
      <?php endforeach; ?>
      <li><a href="<?= base_url('berita') ?>" class="<?= $isNews ? 'active' : '' ?>">Berita</a></li>
      <li><a href="<?= base_url('ppid') ?>" class="<?= $isPpid ? 'active' : '' ?>">PPID</a></li>
    </ul>
  </div>

  <!-- KANAN: Tombol SPMB animasi -->
  <div class="nav-right">
    <a href="<?= base_url('spmb') ?>" class="btn-nav-spmb" aria-label="Informasi SPMB">
      <span class="dot"></span>
      <span class="lbl">SPMB</span>
      <?= $svg('arrow', 'ar') ?>
    </a>
  </div>
</nav>

<main><?= $this->renderSection('content') ?></main>

<footer>
  <span>&copy; <?= date('Y') ?> SMK SMTI Banda Aceh &middot; Kementerian Perindustrian RI.</span>
  <span><a href="<?= base_url('berita') ?>">Berita</a> &middot; <a href="<?= base_url('galeri') ?>">Galeri</a> &middot; <a href="<?= base_url('ppid') ?>">PPID</a> &middot; <a href="<?= base_url('spmb') ?>">SPMB</a><?php foreach ($navPages as $p): ?> &middot; <a href="<?= base_url($p['slug']) ?>"><?= esc($p['title']) ?></a><?php endforeach; ?></span>
  <span>Banda Aceh, Aceh &middot; Indonesia</span>
</footer>

<!-- ===== MOBILE: tab bar ala aplikasi ===== -->
<div class="tabbar" role="navigation" aria-label="Navigasi utama">
  <a href="<?= base_url() ?>" class="tb<?= $isHome ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('home') ?></span><small>Beranda</small></a>
  <a href="<?= base_url('berita') ?>" class="tb<?= $isNews ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('news') ?></span><small>Berita</small></a>
  <a href="<?= base_url('spmb') ?>" class="tb tb-fab<?= $isSpmb ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('spmb') ?></span><small>SPMB</small></a>
  <a href="<?= base_url('ppid') ?>" class="tb<?= $isPpid ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('info') ?></span><small>PPID</small></a>
  <button type="button" class="tb" id="sheetOpen" aria-haspopup="dialog" aria-controls="sheet"><span class="tb-ic"><?= $svg('menu') ?></span><small>Menu</small></button>
</div>

<div class="sheet" id="sheet" role="dialog" aria-modal="true" aria-label="Menu lengkap" aria-hidden="true">
  <div class="sheet-bg" data-close></div>
  <div class="sheet-panel" id="sheetPanel">
    <div class="sheet-grab" id="sheetGrab"><i></i></div>
    <div class="sheet-head">
      <div class="logo"><em>SMTI</em><div class="logo-sub"><strong>SMK SMTI</strong><span>BANDA ACEH</span></div></div>
      <button type="button" class="sheet-x" data-close aria-label="Tutup">&times;</button>
    </div>
    <div class="sheet-list">
      <a href="<?= base_url() ?>" class="<?= $isHome ? 'active' : '' ?>"><span class="si"><?= $svg('home') ?></span>Beranda<?= $svg('arrow', 'go') ?></a>
      <?php foreach ($navPages as $p): ?>
        <a href="<?= base_url($p['slug']) ?>" class="<?= ($currentUri === trim($p['slug'], '/')) ? 'active' : '' ?>"><span class="si"><?= $svg('doc') ?></span><?= esc($p['title']) ?><?= $svg('arrow', 'go') ?></a>
      <?php endforeach; ?>
      <a href="<?= base_url('berita') ?>" class="<?= $isNews ? 'active' : '' ?>"><span class="si"><?= $svg('news') ?></span>Berita<?= $svg('arrow', 'go') ?></a>
      <a href="<?= base_url('galeri') ?>" class="<?= $isGallery ? 'active' : '' ?>"><span class="si"><?= $svg('doc') ?></span>Galeri Kegiatan<?= $svg('arrow', 'go') ?></a>
      <a href="<?= base_url('ppid') ?>" class="<?= $isPpid ? 'active' : '' ?>"><span class="si"><?= $svg('info') ?></span>Layanan PPID<?= $svg('arrow', 'go') ?></a>
    </div>
    <a href="<?= base_url('spmb') ?>" class="btn-nav-spmb sheet-cta"><span class="dot"></span><span class="lbl">Daftar SPMB Sekarang</span><?= $svg('arrow', 'ar') ?></a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= base_url('assets/js/site.js?v=10') ?>"></script>
</body></html>