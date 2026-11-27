<?php $u = pengguna(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TokoKita – Toko Daring</title>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(url('katalog')) ?>">TokoKita</a>
  <form class="search" method="get" action="<?= e(base_url()) ?>/index.php">
    <input type="hidden" name="r" value="katalog">
    <input type="search" name="q" placeholder="Cari produk..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Cari produk">
  </form>
  <nav class="nav">
    <a href="<?= e(url('keranjang')) ?>">Keranjang (<?= Keranjang::jumlahItem() ?>)</a>
    <?php if ($u && $u['role'] === 'pelanggan'): ?>
      <a href="<?= e(url('pesanan-saya')) ?>">Pesanan Saya</a>
    <?php endif; ?>
    <?php if ($u): ?>
      <span class="who"><?= e($u['nama']) ?></span>
      <?php if ($u['role'] === 'admin'): ?><a href="<?= e(url('admin')) ?>">Panel Admin</a><?php endif; ?>
      <form method="post" action="<?= e(url('keluar')) ?>" class="inline"><?= csrf_field() ?><button class="link" type="submit">Keluar</button></form>
    <?php else: ?>
      <a href="<?= e(url('masuk')) ?>">Masuk</a> <a href="<?= e(url('daftar')) ?>">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
<main class="wrap">
  <?php foreach (flash_ambil() as $f): ?><div class="alert a-<?= e($f['t']) ?>" role="alert"><?= e($f['m']) ?></div><?php endforeach; ?>
  <?= $konten ?>
</main>
<footer class="foot">TokoKita – Mini Proyek Basis Data Lanjut · Mode <?= MODE_DEMO ? 'demo (tanggal acuan ' . e(tgl(TANGGAL_ACUAN)) . ')' : 'produksi' ?></footer>
<dialog id="dlg"><form method="dialog"><p id="dlg-teks"></p><div class="actions"><button value="batal" class="btn sec">Batal</button><button value="ya" class="btn danger">Ya, lanjutkan</button></div></form></dialog>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
