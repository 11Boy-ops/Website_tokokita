<h2>Checkout</h2>
<div class="panel">
  <p><b>Pemesan:</b> <?= e($pelanggan['nama']) ?> · <?= e($pelanggan['email']) ?> · <?= e($pelanggan['kota'] ?? '–') ?></p>
  <div class="scroll"><table>
    <thead><tr><th>Produk</th><th class="num">Harga</th><th class="num">Jumlah</th><th class="num">Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($cart['baris'] as $b): ?>
      <tr><td><?= e($b['nama_produk']) ?></td><td class="num"><?= e(rupiah($b['harga'])) ?></td><td class="num"><?= (int) $b['qty'] ?></td><td class="num"><?= e(rupiah($b['subtotal'])) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="num">Total</th><th class="num"><?= e(rupiah($cart['total'])) ?></th></tr></tfoot>
  </table></div>
  <p class="muted">Harga dikunci pada saat pesanan dibuat (disimpan di <code>detail_pesanan.harga_satuan</code>). Pesanan, rincian, dan pengurangan stok diproses dalam satu transaksi.</p>
  <form method="post" action="<?= e(url('checkout')) ?>" class="actions">
    <?= csrf_field() ?>
    <a class="btn sec" href="<?= e(url('keranjang')) ?>">Kembali</a>
    <button class="btn" type="submit">Buat Pesanan</button>
  </form>
</div>
