<?php $u = pengguna(); $r = (string) ($_GET['r'] ?? 'admin');
$menu = ['admin' => 'Dashboard', 'admin/pesanan' => 'Pesanan', 'admin/pelanggan' => 'Pelanggan', 'admin/produk' => 'Produk']; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TokoKita Admin</title>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="admin">
<header class="topbar">
  <a class="brand" href="<?= e(url('admin')) ?>">TokoKita <small>Admin</small></a>
  <nav class="nav">
    <a href="<?= e(url('katalog')) ?>" target="_blank" rel="noopener">Lihat Etalase</a>
    <span class="who"><?= e($u['nama'] ?? '') ?> (Pemilik Toko)</span>
    <form method="post" action="<?= e(url('keluar')) ?>" class="inline"><?= csrf_field() ?><button class="link" type="submit">Keluar</button></form>
  </nav>
</header>
<div class="shell">
  <aside class="side">
    <?php foreach ($menu as $rt => $nm): $aktif = $rt === 'admin' ? $r === 'admin' : str_starts_with($r, $rt); ?>
      <a class="<?= $aktif ? 'aktif' : '' ?>" href="<?= e(url($rt)) ?>"><?= e($nm) ?></a>
    <?php endforeach; ?>
  </aside>
  <main class="content">
    <?php foreach (flash_ambil() as $f): ?><div class="alert a-<?= e($f['t']) ?>" role="alert"><?= e($f['m']) ?></div><?php endforeach; ?>
    <?= $konten ?>
  </main>
</div>
<dialog id="dlg"><form method="dialog"><p id="dlg-teks"></p><div class="actions"><button value="batal" class="btn sec">Batal</button><button value="ya" class="btn danger">Ya, lanjutkan</button></div></form></dialog>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
