<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<?php
$slides = $sliders ?? [
  [
    'badge' => 'Penerimaan Peserta Didik Baru',
    't1' => 'Mencetak Generasi',
    't2' => 'Unggul Industri',
    'desc' => 'SMK SMTI Banda Aceh membekali siswa dengan kompetensi teknologi industri, karakter profesional, dan pengalaman praktik nyata untuk siap bersaing di dunia kerja global.',
    'b1_t' => 'Jelajahi Program', 'b1_u' => '#program',
    'b2_t' => 'Baca Berita', 'b2_u' => base_url('berita'),
    'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1920&q=80'
  ],
  [
    'badge' => 'Kurikulum Link & Match Industri',
    't1' => 'Laboratorium Modern',
    't2' => 'Standar Industri 4.0',
    'desc' => 'Fasilitas praktik terintegrasi dengan teknologi otomasi dan rekayasa proses kimia terkini guna memastikan lulusan siap kerja dan tersertifikasi BNSP.',
    'b1_t' => 'Lihat Keunggulan', 'b1_u' => '#keunggulan',
    'b2_t' => 'Kabar Sekolah', 'b2_u' => base_url('berita'),
    'img' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1920&q=80'
  ]
];

$programs = $programs ?? [
  [
    'code' => 'TKI-01',
    'title' => 'Teknik Kimia Industri',
    'desc' => 'Pengendalian proses produksi pabrik, operasi unit kimia, utilitas, dan pengolahan limbah industri.',
    'img' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1000&q=80',
    'url' => base_url('program/teknik-kimia-industri'),
    'tone' => 'blue'
  ],
  [
    'code' => 'TOI-02',
    'title' => 'Teknik Otomasi Industri',
    'desc' => 'Perancangan sistem kontrol PLC, robotika industri, pneumatik-hidrolik, instrumentasi, dan sensor pintar.',
    'img' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1000&q=80',
    'url' => base_url('program/teknik-otomasi-industri'),
    'tone' => 'green'
  ],
  [
    'code' => 'TMI-03',
    'title' => 'Teknik Mekanik Industri',
    'desc' => 'Perawatan mesin manufaktur, fabrikasi logam presisi, pengelasan, dan manajemen keandalan aset industri.',
    'img' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?auto=format&fit=crop&w=1000&q=80',
    'url' => base_url('program/teknik-mekanik-industri'),
    'tone' => 'navy'
  ]
];

$allNews = $latest ?? [];
$featuredNews = array_slice($allNews, 0, 2);
$gridNews = array_slice($allNews, 2);
$perPage = 6;
$totalPages = max(1, (int) ceil(count($gridNews) / $perPage));
?>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<header class="hero-wrap" id="tentang">
  <div class="swiper heroSwiper">
    <div class="swiper-wrapper">
      <?php foreach ($slides as $s): ?>
      <div class="swiper-slide hero-slide">
        <div class="hero-bg" style="background-image:url('<?= esc($s['img']) ?>')"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <div class="mask"><div class="anim-up d1"><span class="tag-hero"><?= esc($s['badge']) ?></span></div></div>
          <h1>
            <span class="mask"><span class="anim-up d2" style="display:block"><?= esc($s['t1']) ?></span></span>
            <span class="mask"><span class="anim-up d3 mint-grad" style="display:block"><?= esc($s['t2']) ?></span></span>
          </h1>
          <div class="mask"><p class="anim-up d4"><?= esc($s['desc']) ?></p></div>
          <div class="mask">
            <div class="cta anim-up d4">
              <a href="<?= esc($s['b1_u']) ?>" class="btn fill"><?= esc($s['b1_t']) ?> &rarr;</a>
              <a href="<?= esc($s['b2_u']) ?>" class="btn white-glass"><?= esc($s['b2_t']) ?></a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-pagination hero-bullets"></div>
    <div class="slider-nav">
      <button type="button" class="s-btn prev-slide" aria-label="Slide sebelumnya">&#8592;</button>
      <button type="button" class="s-btn next-slide" aria-label="Slide berikutnya">&#8594;</button>
    </div>
  </div>
</header>

<div class="marq"><div>
  <?php for ($i = 0; $i < 4; $i++): foreach (['Inovasi', 'Kompetensi', 'Karakter', 'Industri 4.0', 'Prestasi', 'Profesional'] as $k): ?><span><?= $k ?></span><b>&#10022;</b><?php endforeach; endfor; ?>
</div></div>

<section class="sec" style="padding-bottom:2rem">
  <div class="stats rv">
    <div><strong class="brand-grad" data-n="30" data-s="+">0</strong><small>Tahun Berpengalaman</small></div>
    <div><strong class="brand-grad" data-n="1000" data-s="+">0</strong><small>Peserta Didik</small></div>
    <div><strong class="brand-grad" data-n="90" data-s="%">0</strong><small>Lulusan Terserap</small></div>
    <div><strong class="brand-grad" data-n="50" data-s="+">0</strong><small>Mitra Industri</small></div>
  </div>
</section>

<section class="sec" id="program">
  <span class="tag rv">Program Keahlian</span>
  <h2 class="rv">Keahlian masa depan, dirancang bersama <span class="brand-grad">industri</span>.</h2>
  <div class="prog-grid">
    <?php foreach ($programs as $idx => $p): ?>
    <article class="prog-card tone-<?= esc($p['tone'] ?? 'blue') ?> rv" style="--d:<?= number_format($idx * 0.12, 2) ?>s">
      <div>
        <div class="prog-inset">
          <?php if (! empty($p['img'])): ?>
            <img src="<?= esc($p['img']) ?>" alt="<?= esc($p['title']) ?>" loading="lazy">
          <?php else: ?>
            <div class="prog-inset-empty"><span><?= esc($p['title']) ?></span></div>
          <?php endif; ?>
          <span class="prog-code"><?= esc($p['code']) ?></span>
        </div>
        <h3><?= esc($p['title']) ?></h3>
        <p><?= esc($p['desc']) ?></p>
      </div>
      <a href="<?= esc($p['url'] ?? base_url('berita')) ?>" class="prog-cta">Eksplorasi Kompetensi</a>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<?php if (! empty($allNews)): ?>
<section class="sec-soft" id="berita">
  <div class="sec-inner">
    <div class="news-head">
      <div>
        <span class="tag green rv">Berita &amp; Artikel</span>
        <h2 class="rv" style="margin-bottom:0">Kabar <span class="brand-grad">terbaru</span> dari sekolah.</h2>
      </div>
      <a href="<?= base_url('berita') ?>" class="btn fill rv">Lihat Semua Berita &rarr;</a>
    </div>

    <!-- 2 Berita Utama Terbaru -->
    <div class="news-featured-grid">
      <?php foreach ($featuredNews as $i => $a): ?>
      <a class="news-hero-card rv" style="--d:<?= number_format($i * 0.12, 2) ?>s" href="<?= base_url('berita/' . $a['slug']) ?>">
        <div class="news-hero-media">
          <?php if (! empty($a['thumbnail'])): ?>
            <img src="<?= base_url('uploads/' . esc($a['thumbnail'])) ?>" alt="<?= esc($a['title']) ?>" loading="lazy">
          <?php else: ?>
            <div class="news-hero-fallback">SMTI ACEH</div>
          <?php endif; ?>
          <span class="news-badge-top">Berita Utama #0<?= $i + 1 ?></span>
        </div>
        <div class="news-hero-body">
          <span class="n"><?= esc(strtoupper($a['category'] ?? 'Berita')) ?> &middot; <?= esc(tgl_id($a['published_at'])) ?></span>
          <h3><?= esc($a['title']) ?></h3>
          <p><?= esc(ringkas($a)) ?></p>
          <span class="news-readmore">Baca Selengkapnya &rarr;</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- 6 Card Berita dengan Navigasi Halaman -->
    <?php if (! empty($gridNews)): ?>
    <div class="news-sub-header rv">
      <span class="news-sub-title">Berita Lainnya</span>
      <span class="news-sub-count" id="newsPageInfo">Halaman 1 dari <?= $totalPages ?></span>
    </div>

    <div class="news-six-grid" id="newsSixGrid" data-per-page="<?= $perPage ?>">
      <?php foreach ($gridNews as $idx => $a):
        $pageNum = (int) floor($idx / $perPage) + 1;
      ?>
      <a class="news-mini-card <?= $pageNum > 1 ? 'is-hidden-page' : '' ?>"
         data-page="<?= $pageNum ?>"
         href="<?= base_url('berita/' . $a['slug']) ?>">
        <div class="news-mini-thumb">
          <?php if (! empty($a['thumbnail'])): ?>
            <img src="<?= base_url('uploads/' . esc($a['thumbnail'])) ?>" alt="<?= esc($a['title']) ?>" loading="lazy">
          <?php else: ?>
            <span>SMTI</span>
          <?php endif; ?>
        </div>
        <div class="news-mini-body">
          <span class="n"><?= esc(strtoupper($a['category'] ?? 'Berita')) ?> &middot; <?= esc(tgl_id($a['published_at'])) ?></span>
          <h3><?= esc($a['title']) ?></h3>
          <p><?= esc(ringkas($a)) ?></p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <nav class="news-pager" id="newsPager" aria-label="Navigasi halaman berita" data-total-pages="<?= $totalPages ?>">
      <button type="button" class="pager-btn" id="prevNewsPage" disabled>&larr; Sebelumnya</button>
      <div class="pager-pages" id="newsPagerNumbers">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <button type="button" class="pager-num <?= $p === 1 ? 'active' : '' ?>" data-page="<?= $p ?>"><?= $p ?></button>
        <?php endfor; ?>
      </div>
      <button type="button" class="pager-btn" id="nextNewsPage">Berikutnya &rarr;</button>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>



<section class="sec" id="layanan">
  <span class="tag rv">Layanan Sekolah</span>
  <h2 class="rv">Layanan<span class="brand-grad">SMK SMTI Banda Aceh</span>.</h2>

  <div class="svc-bento-grid">
    <?php foreach ([
      ['01', 'Pelayanan Publik', 'Legalisir dokumen, SKL & info publik.', 'https://smksmtiaceh.sch.id/standar-pelayanan/', 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=600&q=80'],
      ['02', 'Informasi PPID', 'Permohonan & tracking dokumen resmi.', 'https://ppid.smksmtiaceh.sch.id/tracking.php', 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=600&q=80'],
      ['03', 'Penerimaan Siswa', 'Alur pendaftaran & syarat SPMB.', 'https://smksmtiaceh.sch.id/standar-pelayanan/', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80'],
      ['04', 'Sertifikasi LSP-P1', 'Uji kompetensi berstandar BNSP.', 'https://smksmtiaceh.sch.id/standar-pelayanan/', 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=600&q=80'],
      ['05', 'Praktik Industri', 'Standar & fasilitasi PKL industri.', 'https://smksmtiaceh.sch.id/standar-pelayanan/', 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=600&q=80'],
      ['06', 'Perpustakaan', 'Koleksi buku & keanggotaan pustaka.', 'https://smksmtiaceh.sch.id/standar-pelayanan/', 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=600&q=80'],
      ['07', 'SPP & Administrasi', 'Tagihan SPP & layanan tata usaha.', 'https://sigma.smksmtiaceh.sch.id/', 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80'],
      ['08', 'Pelaporan & UKS', 'WBS, SP4N Lapor! & layanan UKS.', 'https://smksmtiaceh.sch.id/layanan-pelaporan/', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80']
    ] as $idx => $s): ?>
    <a href="<?= esc($s[3]) ?>"
       class="svc-bento-card rv"
       style="--d:<?= number_format(($idx % 4) * 0.06, 2) ?>s"
       target="_blank"
       rel="noopener noreferrer">
      <div class="svc-bento-bg" style="background-image:url('<?= esc($s[4]) ?>')"></div>
      <div class="svc-bento-shade"></div>
      <div class="svc-bento-glare" aria-hidden="true"></div>

      <div class="svc-bento-top">
        <span class="svc-bento-num">#<?= esc($s[0]) ?></span>
        <span class="svc-bento-arrow" aria-hidden="true">&nearr;</span>
      </div>

      <div class="svc-bento-content">
        <h3><?= esc($s[1]) ?></h3>
        <div class="svc-bento-reveal">
          <p><?= esc($s[2]) ?></p>
          <span class="svc-bento-cta">Akses Layanan &rarr;</span>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>




<section class="band rv">
  <h2>Wujudkan <span class="mint-grad">masa depan gemilang</span> bersama kami.</h2>
  <a href="<?= base_url('berita') ?>" class="btn fill">Ikuti Kabar Terbaru &rarr;</a>
</section>
<?= $this->endSection() ?>