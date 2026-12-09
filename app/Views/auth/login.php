<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title ?? 'Login') ?> | SMK SMTI Banda Aceh</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body>
<canvas id="fx"></canvas><div class="aurora"><i></i><i></i><i></i></div><div id="glow"></div>
<div class="lg"><div class="lbox">
  <a href="<?= base_url() ?>" class="logo"><em>SMTI</em><span>BANDA ACEH</span></a>
  <h1 class="serif">Selamat <span class="gold">Datang</span></h1>
  <p class="sub">Masuk ke panel pengelolaan website sekolah</p>
  <?php if (session()->getFlashdata('error')): ?><div class="al e"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('success')): ?><div class="al s"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
  <form action="<?= base_url('login') ?>" method="post" onsubmit="this.querySelector('button.btn').textContent='Memverifikasi...'">
    <?= csrf_field() ?>
    <div class="fld"><input type="text" name="username" id="u" placeholder=" " value="<?= esc(old('username')) ?>" required autofocus><label for="u">Username atau Email</label></div>
    <div class="fld"><input type="password" name="password" id="p" placeholder=" " required><label for="p">Password</label>
      <button type="button" class="eye" onclick="var i=document.getElementById('p');i.type=i.type=='password'?'text':'password'">&#128065;</button></div>
    <button class="btn fill" type="submit">Masuk</button>
  </form>
  <a class="back" href="<?= base_url() ?>">&larr; Kembali ke website</a>
</div></div>
<script src="<?= base_url('assets/js/site.js') ?>"></script>
</body></html>