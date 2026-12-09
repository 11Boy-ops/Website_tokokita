<h2>Pesanan Saya</h2>
<form class="bar" method="get" action="<?= e(base_url()) ?>/index.php"><input type="hidden" name="r" value="pesanan-saya">
  <input type="search" name="q" placeholder="Cari no. pesanan / status..." value="<?= e($q) ?>" aria-label="Cari"><button class="btn" type="submit">Cari</button></form>
<div class="panel scroll">
<table>
  <thead><tr><th>No. Pesanan</th><th>Tanggal</th><th>Status</th><th class="num">Jenis Produk</th><th class="num">Total</th></tr></thead>
  <tbody>
  <?php foreach ($p['baris'] as $r): ?>
    <tr><td>#<?= (int) $r['id_pesanan'] ?></td><td><?= e(tgl($r['tgl_pesan'])) ?></td><td><?= badge($r['status']) ?></td><td class="num"><?= (int) $r['jumlah_jenis'] ?></td><td class="num"><?= e(rupiah($r['total_nilai'])) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$p['baris']): ?><tr><td colspan="5" class="muted"><?= $q !== '' ? 'Tidak ada pesanan yang cocok.' : 'Belum ada pesanan.' ?></td></tr><?php endif; ?>
  </tbody>
</table>
<?= tampil_paginasi($p) ?>
</div>
