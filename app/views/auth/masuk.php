<div class="panel authbox">
  <h2>Masuk</h2>
  <form method="post" action="<?= e(url('masuk')) ?>" class="stack">
    <?= csrf_field() ?>
    <label for="email">Email</label><input id="email" type="email" name="email" required autofocus>
    <label for="pw">Password</label><input id="pw" type="password" name="password" required>
    <button class="btn" type="submit">Masuk</button>
  </form>
  <p class="muted">Belum punya akun? <a href="<?= e(url('daftar')) ?>">Daftar sebagai pelanggan</a>.</p>
  <?php if (MODE_DEMO): ?><p class="muted small">Demo — admin: admin@tokokita.test / admin123 · pelanggan: rina@mail.com / pelanggan123</p><?php endif; ?>
</div>
