<?php $next = PesananModel::ALUR[$h['status']]; $langkah = ['diproses', 'dikirim', 'selesai'];
$idx = array_search($h['status'], $langkah, true); ?>
<div class="head"><h2>Detail Pesanan #<?= (int) $h['id_pesanan'] ?> <?= badge($h['status']) ?></h2>
  <button class="btn sec noprint" type="button" onclick="window.print()">Cetak Invoice</button></div>

<div class="panel">
  <ol class="steps">
    <?php foreach ($langkah as $i => $s): ?><li class="<?= $idx !== false && $i <= $idx ? 'ok' : '' ?>"><?= $s ?></li><?php endforeach; ?>
    <?php if ($h['status'] === 'batal'): ?><li class="x">batal</li><?php endif; ?>
  </ol>
  <?php if ($next): ?>
    <form method="post" action="<?= e(url('admin/pesanan/' . (int) $h['id_pesanan'] . '/status')) ?>" class="bar noprint"
          data-confirm="Ubah status pesanan ini? Pembatalan akan mengembalikan stok produk.">
      <?= csrf_field() ?>
      <label for="st">Ubah status ke</label>
      <select id="st" name="status"><?php foreach ($next as $n): ?><option value="<?= $n ?>"><?= $n ?></option><?php endforeach; ?></select>
      <button class="btn" type="submit">Simpan Status</button>
    </form>
  <?php else: ?>
    <p class="muted">Status <b><?= e($h['status']) ?></b> bersifat final dan tidak dapat diubah lagi.</p>
  <?php endif; ?>
</div>

<div class="two">
  <div class="panel"><h3>Informasi Pelanggan</h3>
    <dl class="info"><dt>Nama</dt><dd><?= e($h['nama']) ?></dd><dt>Kota</dt><dd><?= e($h['kota'] ?? '–') ?></dd>
      <dt>Email</dt><dd><?= e($h['email']) ?></dd><dt>Tanggal Pesan</dt><dd><?= e(tgl($h['tgl_pesan'])) ?></dd></dl></div>
  <div class="panel"><h3>Ringkasan <?= tag('3b') ?> <?= tag('3j') ?></h3>
    <dl class="info"><dt>Total nilai pesanan</dt><dd><b><?= e(rupiah($ringkas['total_nilai'])) ?></b></dd>
      <dt>Jumlah jenis produk</dt><dd><b><?= (int) $ringkas['jumlah_jenis'] ?></b></dd></dl></div>
</div>

<div class="panel scroll"><h3>Riwayat Status</h3>
<table>
  <thead><tr><th>Waktu</th><th>Dari</th><th>Menjadi</th><th>Oleh</th></tr></thead>
  <tbody>
  <?php foreach ($riwayat as $r): ?>
    <tr><td><?= e($r['diubah_pada']) ?></td><td><?= badge($r['status_lama']) ?></td><td><?= badge($r['status_baru']) ?></td><td><?= e($r['email'] ?? '–') ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$riwayat): ?><tr><td colspan="4" class="muted">Belum ada perubahan status.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div class="panel scroll"><h3>Rincian Produk</h3>
<table>
  <thead><tr><th>Produk</th><th class="num">Jumlah</th><th class="num">Harga Satuan</th><th class="num">Subtotal</th></tr></thead>
  <tbody>
  <?php foreach ($rincian as $r): ?>
    <tr><td><?= e($r['nama_produk']) ?></td><td class="num"><?= (int) $r['jumlah'] ?></td><td class="num"><?= e(rupiah($r['harga_satuan'])) ?></td><td class="num"><?= e(rupiah($r['subtotal'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="3" class="num">Total nilai pesanan</th><th class="num"><?= e(rupiah($ringkas['total_nilai'])) ?></th></tr></tfoot>
</table>
<p class="muted small">Harga satuan diambil dari <code>detail_pesanan.harga_satuan</code> (harga saat transaksi), bukan <code>produk.harga</code>.</p>
</div>
<p class="noprint"><a href="<?= e(url('admin/pesanan')) ?>">← Kembali ke daftar pesanan</a></p>
