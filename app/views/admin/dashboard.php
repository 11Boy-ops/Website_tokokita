<?php $labelBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']; ?>

<div class="head">
  <h2>Dashboard Penjualan <?= (int) $tahun ?></h2>

  <form method="get" action="<?= e(base_url()) ?>/index.php" class="inline">
    <input type="hidden" name="r" value="admin">

    <label for="th" class="muted">Tahun</label>

    <select id="th" name="tahun" onchange="this.form.submit()">
      <?php foreach ([TAHUN_ACUAN - 1, TAHUN_ACUAN] as $t): ?>
        <option value="<?= $t ?>" <?= $t === $tahun ? 'selected' : '' ?>>
          <?= $t ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <!-- Fitur tambahan Minggu 2: Ekspor laporan CSV -->
  <a class="btn" href="<?= e(base_url()) ?>/index.php?r=admin%2Fekspor-csv&amp;tahun=<?= (int) $tahun ?>">
    Ekspor CSV
  </a>
</div>

<div class="cards">
  <div class="stat">
    <span>Jumlah Pesanan</span>
    <b><?= (int) $ring['pesanan'] ?></b>
  </div>

  <div class="stat">
    <span>Pendapatan (tanpa batal)</span>
    <b><?= e(juta($ring['pendapatan'])) ?></b>
  </div>

  <div class="stat">
    <span>Pelanggan</span>
    <b><?= (int) $ring['pelanggan'] ?></b>
  </div>

  <div class="stat">
    <span>Produk tak laku <?= tag('3e') ?></span>
    <b><?= count($takLaku) ?></b>
    <small><?= e(implode(', ', array_column($takLaku, 'nama_produk'))) ?></small>
  </div>
</div>

<div class="panel">
  <h3>Pendapatan per Bulan (juta Rp) <?= tag('3h') ?></h3>

  <canvas id="grafik" height="90" aria-label="Grafik pendapatan per bulan"></canvas>

  <div id="grafik-alt" class="bars" hidden></div>

  <script type="application/json" id="data-grafik"><?= json_encode([
      'labels' => array_map(fn($m) => $labelBulan[$m], array_keys($bulanan)),
      'values' => array_map(fn($v) => round($v / 1000000, 2), array_values($bulanan)),
  ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

  <table class="defs">
    <caption>Definisi status yang dihitung (Tabel 5)</caption>

    <thead>
      <tr>
        <th>Laporan</th>
        <th>diproses</th>
        <th>dikirim</th>
        <th>selesai</th>
        <th>batal</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td>Total pesanan 3b</td>
        <td>✓</td>
        <td>✓</td>
        <td>✓</td>
        <td>✓</td>
      </tr>

      <tr>
        <td>Pendapatan kategori 3g</td>
        <td>–</td>
        <td>–</td>
        <td>✓</td>
        <td>–</td>
      </tr>

      <tr>
        <td>Pendapatan bulanan 3h</td>
        <td>✓</td>
        <td>✓</td>
        <td>✓</td>
        <td>–</td>
      </tr>
    </tbody>
  </table>
</div>

<div class="two">
  <div class="panel">
    <h3>5 Produk Terlaris <?= tag('3c') ?></h3>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Produk</th>
          <th class="num">Unit</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($terlaris as $i => $r): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($r['nama_produk']) ?></td>
            <td class="num"><?= (int) $r['total_terjual'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="panel">
    <h3>Pendapatan per Kategori (selesai) <?= tag('3g') ?></h3>

    <table>
      <thead>
        <tr>
          <th>Kategori</th>
          <th class="num">Pendapatan</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($kategori as $r): ?>
          <tr>
            <td><?= e($r['kategori']) ?></td>
            <td class="num"><?= e(rupiah($r['pendapatan'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="two">
  <div class="panel">
    <h3>Pelanggan Prioritas (&gt; <?= e(rupiah(AMBANG_PRIORITAS)) ?>) <?= tag('3d') ?></h3>

    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th class="num">Total Belanja</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($prioritas as $r): ?>
          <tr>
            <td><?= e($r['nama']) ?></td>
            <td class="num"><?= e(rupiah($r['total_belanja'])) ?></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$prioritas): ?>
          <tr>
            <td colspan="2" class="muted">Tidak ada.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="panel">
    <h3>Belum Pernah Memesan <?= tag('3i') ?></h3>

    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th></th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($belumPesan as $r): ?>
          <tr>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td>
              <a class="btn sm" href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Promo TokoKita untuk Anda') ?>">
                Kirim promo
              </a>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$belumPesan): ?>
          <tr>
            <td colspan="3" class="muted">Semua pelanggan sudah pernah memesan.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>