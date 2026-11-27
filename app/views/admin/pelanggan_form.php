<div class="head"><h2><?= $baru ? 'Pelanggan Baru' : 'Ubah Pelanggan ' . e($row['id_pelanggan']) ?></h2></div>
<div class="panel narrow"><form method="post" action="<?= e(url('admin/pelanggan/simpan')) ?>" class="stack">
  <?= csrf_field() ?><input type="hidden" name="id_pelanggan" value="<?= e($row['id_pelanggan']) ?>">
  <label for="nama">Nama</label><input id="nama" name="nama" maxlength="50" required value="<?= e($row['nama']) ?>">
  <label for="kota">Kota</label><input id="kota" name="kota" maxlength="30" value="<?= e($row['kota'] ?? '') ?>">
  <label for="email">Email</label><input id="email" type="email" name="email" maxlength="50" required value="<?= e($row['email']) ?>">
  <div class="actions"><a class="btn sec" href="<?= e(url('admin/pelanggan')) ?>">Batal</a><button class="btn" type="submit">Simpan</button></div>
</form></div>
