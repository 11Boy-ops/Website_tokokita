<h2>Pesanan Saya</h2>
<div class="panel scroll">
<table>
  <thead><tr><th>No. Pesanan</th><th>Tanggal</th><th>Status</th><th class="num">Jenis Produk</th><th class="num">Total</th></tr></thead>
  <tbody>
  <?php foreach ($pesanan as $r): ?>
    <tr><td>#<?= (int) $r['id_pesanan'] ?></td><td><?= e(tgl($r['tgl_pesan'])) ?></td><td><?= badge($r['status']) ?></td><td class="num"><?= (int) $r['jumlah_jenis'] ?></td><td class="num"><?= e(rupiah($r['total_nilai'])) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$pesanan): ?><tr><td colspan="5" class="muted">Belum ada pesanan.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
