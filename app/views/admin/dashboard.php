
<?php
$labelBulan = [
    '', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
];

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

// Fitur tambahan Minggu 2:
// Grafik pendapatan per kategori (Soal 3g).
// Data berasal dari LaporanModel::pendapatanKategori().
// Hanya pesanan berstatus selesai, seluruh periode.

$nilaiKategori = array_map(
    static fn($r) => (float) $r['pendapatan'],
    $kategori
);

$totalKategori = array_sum($nilaiKategori);

$maksKategori = max(
    array_merge([0], $nilaiKategori)
);
?>

<div class="head">
  <h2>Dashboard Penjualan <?= (int) $tahun ?></h2>

  <form method="get"
        action="<?= e(base_url()) ?>/index.php"
        class="inline">

    <input type="hidden" name="r" value="admin">

    <label for="th" class="muted">Tahun</label>

    <select id="th" name="tahun"
            onchange="this.form.submit()">

      <?php foreach ([TAHUN_ACUAN - 1, TAHUN_ACUAN] as $t): ?>
        <option value="<?= $t ?>"
          <?= $t === $tahun ? 'selected' : '' ?>>
          <?= $t ?>
        </option>
      <?php endforeach; ?>

    </select>
  </form>

  <!-- Fitur tambahan Minggu 2: Ekspor CSV sesuai periode -->
  <a class="btn"
     href="<?= e(base_url()) ?>/index.php?r=admin%2Fekspor-csv&amp;tahun=<?= (int) $tahun ?>&amp;bulan_awal=<?= (int) $bulanAwal ?>&amp;bulan_akhir=<?= (int) $bulanAkhir ?>">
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

    <small>
      <?= e(implode(', ', array_column($takLaku, 'nama_produk'))) ?>
    </small>
  </div>

</div>

<div class="panel">

  <h3>
    Pendapatan per Bulan (juta Rp) <?= tag('3h') ?>
  </h3>

  <!-- Fitur tambahan Minggu 2: Filter periode pendapatan -->

  <form method="get"
        action="<?= e(base_url()) ?>/index.php"
        class="inline"
        style="display:flex; flex-wrap:wrap; align-items:center; gap:10px; margin-bottom:16px;">

    <input type="hidden" name="r" value="admin">

    <input type="hidden"
           name="tahun"
           value="<?= (int) $tahun ?>">

    <label for="bulan_awal">Dari Bulan</label>

    <select id="bulan_awal" name="bulan_awal">

      <?php for ($m = 1; $m <= $batasBulan; $m++): ?>

        <option value="<?= $m ?>"
          <?= $m === $bulanAwal ? 'selected' : '' ?>>

          <?= e($namaBulan[$m]) ?>

        </option>

      <?php endfor; ?>

    </select>

    <label for="bulan_akhir">Sampai Bulan</label>

    <select id="bulan_akhir" name="bulan_akhir">

      <?php for ($m = 1; $m <= $batasBulan; $m++): ?>

        <option value="<?= $m ?>"
          <?= $m === $bulanAkhir ? 'selected' : '' ?>>

          <?= e($namaBulan[$m]) ?>

        </option>

      <?php endfor; ?>

    </select>

    <button type="submit" class="btn">
      Terapkan
    </button>

    <a class="btn"
       href="<?= e(base_url()) ?>/index.php?r=admin&amp;tahun=<?= (int) $tahun ?>">
      Reset
    </a>

  </form>

  <!-- Informasi periode yang sedang ditampilkan -->

  <div style="margin-bottom:16px;">

    <p class="muted">
      Periode:
      <strong>
        <?= e($namaBulan[$bulanAwal]) ?>
        -
        <?= e($namaBulan[$bulanAkhir]) ?>
        <?= (int) $tahun ?>
      </strong>
    </p>

    <p>
      Total Pendapatan Periode:
      <strong style="color:#14b8a6;">
        <?= e(rupiah($totalPeriode)) ?>
      </strong>
    </p>

  </div>

  <!-- Grafik pendapatan bulanan -->

  <canvas id="grafik"
          height="90"
          aria-label="Grafik pendapatan per bulan">
  </canvas>

  <div id="grafik-alt" class="bars" hidden></div>

  <script type="application/json" id="data-grafik"><?= json_encode([
      'labels' => array_map(
          fn($m) => $labelBulan[$m],
          array_keys($bulanan)
      ),

      'values' => array_map(
          fn($v) => round($v / 1000000, 2),
          array_values($bulanan)
      ),

  ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

  <!-- Validasi pilihan rentang bulan -->

  <script>
    (() => {
      const awal = document.getElementById('bulan_awal');
      const akhir = document.getElementById('bulan_akhir');

      function sesuaikanBulan() {
        const nilaiAwal = Number(awal.value);

        for (const opsi of akhir.options) {
          opsi.disabled = Number(opsi.value) < nilaiAwal;
        }

        if (Number(akhir.value) < nilaiAwal) {
          akhir.value = awal.value;
        }
      }

      awal.addEventListener('change', sesuaikanBulan);

      sesuaikanBulan();
    })();
  </script>

  <table class="defs">

    <caption>
      Definisi status yang dihitung (Tabel 5)
    </caption>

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

    <h3>
      5 Produk Terlaris <?= tag('3c') ?>
    </h3>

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

            <td>
              <?= e($r['nama_produk']) ?>
            </td>

            <td class="num">
              <?= (int) $r['total_terjual'] ?>
            </td>
          </tr>

        <?php endforeach; ?>

      </tbody>

    </table>

  </div>

  <div class="panel">

    <h3>
      Pendapatan per Kategori (selesai) <?= tag('3g') ?>
    </h3>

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

            <td>
              <?= e($r['kategori']) ?>
            </td>

            <td class="num">
              <?= e(rupiah($r['pendapatan'])) ?>
            </td>

          </tr>

        <?php endforeach; ?>

        <?php if (!$kategori): ?>

          <tr>
            <td colspan="2" class="muted">
              Belum ada pendapatan kategori.
            </td>
          </tr>

        <?php endif; ?>

      </tbody>

    </table>

    <!-- Fitur tambahan Minggu 2:
         Grafik pendapatan per kategori -->

    <div id="grafik-kategori"
         role="group"
         aria-labelledby="judul-grafik-kategori"
         style="margin-top:24px; padding-top:18px; border-top:1px solid rgba(148,163,184,.2);">

      <h4 id="judul-grafik-kategori"
          style="margin:0 0 8px;">
        Grafik Pendapatan per Kategori
      </h4>

      <p class="muted"
         style="font-size:13px; margin-bottom:20px;">
        Seluruh periode | Status pesanan: selesai
      </p>

      <?php if (!$kategori || $totalKategori <= 0): ?>

        <p class="muted">
          Belum ada data pendapatan untuk ditampilkan.
        </p>

      <?php else: ?>

        <?php foreach ($kategori as $r): ?>

          <?php
          $pendapatan = (float) $r['pendapatan'];

          // Panjang batang dibandingkan kategori terbesar.
          $lebarBatang = $maksKategori > 0
              ? ($pendapatan / $maksKategori) * 100
              : 0;

          $lebarBatang = max(
              0,
              min(100, $lebarBatang)
          );

          // Persentase terhadap total seluruh kategori.
          $persentase = $totalKategori > 0
              ? ($pendapatan / $totalKategori) * 100
              : 0;
          ?>

          <div style="margin-bottom:20px;">

            <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">

              <strong>
                <?= e($r['kategori']) ?>
              </strong>

              <strong>
                <?= e(rupiah($pendapatan)) ?>
              </strong>

            </div>

            <div style="width:100%; height:26px; background:rgba(148,163,184,.12); border-radius:6px; overflow:hidden;">

              <div
                aria-hidden="true"
                style="width:<?= number_format($lebarBatang, 4, '.', '') ?>%; height:100%; background:#14b8a6; border-radius:6px;">

              </div>

            </div>

            <small class="muted"
                   style="display:block; margin-top:6px;">

              <?= number_format(
                  $persentase,
                  2,
                  ',',
                  '.'
              ) ?>% dari total pendapatan kategori

            </small>

          </div>

        <?php endforeach; ?>

      <?php endif; ?>

      <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; padding-top:16px; border-top:1px solid rgba(148,163,184,.2);">

        <strong>
          Total Pendapatan Kategori
        </strong>

        <strong style="color:#14b8a6;">
          <?= e(rupiah($totalKategori)) ?>
        </strong>

      </div>

    </div>

  </div>

</div>

<div class="two">

  <div class="panel">

    <h3>
      Pelanggan Prioritas
      (&gt; <?= e(rupiah(AMBANG_PRIORITAS)) ?>)
      <?= tag('3d') ?>
    </h3>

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

            <td>
              <?= e($r['nama']) ?>
            </td>

            <td class="num">
              <?= e(rupiah($r['total_belanja'])) ?>
            </td>

          </tr>

        <?php endforeach; ?>

        <?php if (!$prioritas): ?>

          <tr>
            <td colspan="2" class="muted">
              Tidak ada.
            </td>
          </tr>

        <?php endif; ?>

      </tbody>

    </table>

  </div>

  <div class="panel">

    <h3>
      Belum Pernah Memesan <?= tag('3i') ?>
    </h3>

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

            <td>
              <?= e($r['nama']) ?>
            </td>

            <td>
              <?= e($r['email']) ?>
            </td>

            <td>

              <a class="btn sm"
                 href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Promo TokoKita untuk Anda') ?>">

                Kirim promo

              </a>

            </td>

          </tr>

        <?php endforeach; ?>

        <?php if (!$belumPesan): ?>

          <tr>
            <td colspan="3" class="muted">
              Semua pelanggan sudah pernah memesan.
            </td>
          </tr>

        <?php endif; ?>

      </tbody>

    </table>

  </div>

</div>
