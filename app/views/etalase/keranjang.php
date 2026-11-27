<h2>Keranjang Belanja</h2>
<?php if (!$cart['baris']): ?>
  <div class="panel">Keranjang masih kosong. <a href="<?= e(url('katalog')) ?>">Mulai belanja</a></div>
<?php else: ?>
<div class="panel">
<div class="scroll"><table>
  <thead><tr><th>Produk</th><th class="num">Harga</th><th>Jumlah</th><th class="num">Subtotal</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($cart['baris'] as $b): ?>
    <tr>
      <td><?= e($b['nama_produk']) ?><?= $b['nonaktif'] ? ' <span class="badge b-batal">tidak tersedia</span>' : '' ?></td>
      <td class="num"><?= e(rupiah($b['harga'])) ?></td>
      <td>
        <form method="post" action="<?= e(url('keranjang/ubah')) ?>" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id_produk" value="<?= e($b['id_produk']) ?>">
          <input class="qty" type="number" name="jumlah" min="0" max="<?= (int) $b['stok'] ?>" value="<?= (int) $b['qty'] ?>" aria-label="Jumlah">
          <button class="btn sm sec" type="submit">Ubah</button>
        </form>
      </td>
      <td class="num"><?= e(rupiah($b['subtotal'])) ?></td>
      <td>
        <form method="post" action="<?= e(url('keranjang/hapus')) ?>" data-confirm="Hapus <?= e($b['nama_produk']) ?> dari keranjang?">
          <?= csrf_field() ?><input type="hidden" name="id_produk" value="<?= e($b['id_produk']) ?>">
          <button class="btn sm danger" type="submit">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="3" class="num">Total</th><th class="num"><?= e(rupiah($cart['total'])) ?></th><th></th></tr></tfoot>
</table></div>
<p class="actions"><a class="btn sec" href="<?= e(url('katalog')) ?>">Lanjut Belanja</a> <a class="btn" href="<?= e(url('checkout')) ?>">Checkout</a></p>
</div>
<?php endif; ?>
