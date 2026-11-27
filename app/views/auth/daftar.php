<div class="panel authbox">
  <h2>Daftar Pelanggan</h2>
  <form method="post" action="<?= e(url('daftar')) ?>" class="stack">
    <?= csrf_field() ?>
    <label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="50" required value="<?= e($v['nama']) ?>">
    <label for="kota">Kota</label><input id="kota" name="kota" maxlength="30" value="<?= e($v['kota']) ?>">
    <label for="email">Email</label><input id="email" type="email" name="email" maxlength="50" required value="<?= e($v['email']) ?>">
    <label for="pw">Password (min. 6 karakter)</label><input id="pw" type="password" name="password" minlength="6" required>
    <button class="btn" type="submit">Daftar</button>
  </form>
  <p class="muted">Sudah punya akun? <a href="<?= e(url('masuk')) ?>">Masuk</a>.</p>
</div>
