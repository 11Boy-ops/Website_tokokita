<?php $qs = http_build_query(array_filter($f + ['hal' => $pg['hal']], fn($v) => $v !== '' && $v !== 1)); ?>
<div class="cols">
  <aside class="panel filter">
    <h3>Filter <?= tag('3a') ?></h3>
    <form method="get" action="<?= e(base_url()) ?>/index.php">
      <input type="hidden" name="r" value="katalog">
      <?php if ($f['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($f['q']) ?>"><?php endif; ?>
      <label>Kategori</label>
      <label class="rad"><input type="radio" name="kategori" value="" <?= $f['kategori'] === '' ? 'checked' : '' ?>> Semua</label>
      <?php foreach ($kategori as $k): ?>
        <label class="rad"><input type="radio" name="kategori" value="<?= e($k) ?>" <?= $f['kategori'] === $k ? 'checked' : '' ?>> <?= e($k) ?></label>
      <?php endforeach; ?>
      <label for="min">Harga (Rp)</label>
      <div class="row2">
        <input id="min" type="number" min="0" step="1000" name="min" placeholder="Min" value="<?= e($f['min']) ?>">
        <input type="number" min="0" step="1000" name="max" placeholder="Maks" value="<?= e($f['max']) ?>" aria-label="Harga maksimal">
      </div>
      <label for="urut">Urutkan</label>
      <select id="urut" name="urut">
        <?php foreach (['termurah' => 'Termurah', 'termahal' => 'Termahal', 'nama' => 'Nama A–Z'] as $v => $n): ?>
          <option value="<?= $v ?>" <?= $f['urut'] === $v ? 'selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Terapkan</button>
      <a class="btn sec" href="<?= e(url('katalog')) ?>">Reset</a>
    </form>
  </aside>

  <section class="grow">
    <p class="muted"><?= (int) $pg['total'] ?> produk ditemukan</p>
    <?php if (!$produk): ?><div class="panel">Tidak ada produk yang cocok dengan filter.</div><?php endif; ?>
    <div class="grid">
      <?php foreach ($produk as $p): ?>
        <article class="card">
          <div class="ph" aria-hidden="true"><?= e(mb_substr($p['nama_produk'], 0, 1)) ?></div>
          <h4><?= e($p['nama_produk']) ?></h4>
          <div class="harga"><?= e(rupiah($p['harga'])) ?></div>
          <div class="muted">Stok: <?= (int) $p['stok'] ?> · <?= e($p['kategori']) ?></div>
          <form method="post" action="<?= e(url('keranjang/tambah')) ?>" class="addform">
            <?= csrf_field() ?>
            <input type="hidden" name="id_produk" value="<?= e($p['id_produk']) ?>">
            <input type="hidden" name="kembali" value="<?= e($qs) ?>">
            <input type="number" name="jumlah" value="1" min="1" max="<?= (int) $p['stok'] ?>" aria-label="Jumlah">
            <button class="btn" type="submit" <?= $p['stok'] < 1 ? 'disabled' : '' ?>><?= $p['stok'] < 1 ? 'Stok habis' : '+ Keranjang' ?></button>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
    <?= tampil_paginasi($pg) ?>
  </section>

  <aside class="panel cartbox">
    <h3>Keranjang Belanja</h3>
    <?php if (!$cart['baris']): ?><p class="muted">Keranjang masih kosong.</p><?php endif; ?>
    <?php foreach ($cart['baris'] as $b): ?>
      <div class="cartrow"><span><?= e($b['nama_produk']) ?><br><small><?= (int) $b['qty'] ?> × <?= e(rupiah($b['harga'])) ?></small></span><b><?= e(rupiah($b['subtotal'])) ?></b></div>
    <?php endforeach; ?>
    <div class="cartrow total"><span>Total</span><b><?= e(rupiah($cart['total'])) ?></b></div>
    <a class="btn block" href="<?= e(url('checkout')) ?>">Checkout</a>
    <a class="btn sec block" href="<?= e(url('keranjang')) ?>">Lihat Keranjang</a>
  </aside>
</div>
