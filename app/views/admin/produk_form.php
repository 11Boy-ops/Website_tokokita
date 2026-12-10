<div class="head"><h2><?= $baru ? 'Produk Baru' : 'Ubah Produk ' . e($row['id_produk']) ?></h2></div>
<div class="panel narrow"><form method="post" action="<?= e(url('admin/produk/simpan')) ?>" class="stack">
  <?= csrf_field() ?><input type="hidden" name="id_produk" value="<?= e($row['id_produk']) ?>">
  <label for="nm">Nama produk</label><input id="nm" name="nama_produk" maxlength="50" required value="<?= e($row['nama_produk']) ?>">
  <label for="kt">Kategori</label><input id="kt" name="kategori" maxlength="30" list="kat" required value="<?= e($row['kategori']) ?>">
  <datalist id="kat"><?php foreach ($kategori as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?></datalist>
  <label for="hg">Harga (Rp)</label><input id="hg" type="number" name="harga" min="1" max="9999999999" step="1" required value="<?= e($row['harga']) ?>">
  <label for="st">Stok</label><input id="st" type="number" name="stok" min="0" max="2147483647" step="1" required value="<?= e($row['stok']) ?>">
  <div class="actions"><a class="btn sec" href="<?= e(url('admin/produk')) ?>">Batal</a><button class="btn" type="submit">Simpan</button></div>
</form></div>
