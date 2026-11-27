<div class="head"><h2>Pelanggan</h2><a class="btn" href="<?= e(url('admin/pelanggan/form')) ?>">+ Pelanggan Baru</a></div>
<div class="tabs">
  <?php foreach (['semua' => 'Semua pelanggan', 'kota' => 'Sebaran kota', 'prioritas' => 'Prioritas', 'belum' => 'Belum pernah memesan'] as $k => $n): ?>
    <a class="<?= $tab === $k ? 'aktif' : '' ?>" href="<?= e(url('admin/pelanggan', ['tab' => $k === 'semua' ? null : $k])) ?>"><?= e($n) ?></a>
  <?php endforeach; ?>
</div>

<?php if ($tab === 'semua'): ?>
<form class="bar" method="get" action="<?= e(base_url()) ?>/index.php"><input type="hidden" name="r" value="admin/pelanggan">
  <input type="search" name="q" placeholder="Cari nama / kota / email..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Cari"><button class="btn" type="submit">Cari</button></form>
<div class="panel scroll"><table>
  <thead><tr><th>ID</th><th>Nama</th><th>Kota</th><th>Email</th><th class="num">Pesanan</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($p['baris'] as $r): ?>
    <tr><td><?= e($r['id_pelanggan']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['kota'] ?? '–') ?></td><td><?= e($r['email']) ?></td><td class="num"><?= (int) $r['jumlah_pesanan'] ?></td>
      <td class="acts"><a class="btn sm sec" href="<?= e(url('admin/pelanggan/form/' . $r['id_pelanggan'])) ?>">Ubah</a>
        <form method="post" action="<?= e(url('admin/pelanggan/hapus')) ?>" data-confirm="Hapus pelanggan <?= e($r['nama']) ?>?"><?= csrf_field() ?>
          <input type="hidden" name="id_pelanggan" value="<?= e($r['id_pelanggan']) ?>"><button class="btn sm danger" type="submit">Hapus</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$p['baris']): ?><tr><td colspan="6" class="muted">Tidak ada data.</td></tr><?php endif; ?>
  </tbody></table><?= tampil_paginasi($p) ?></div>

<?php elseif ($tab === 'kota'): ?>
<div class="panel"><h3>Jumlah Pelanggan per Kota <?= tag('3f') ?></h3><table><thead><tr><th>Kota</th><th class="num">Jumlah Pelanggan</th></tr></thead><tbody>
  <?php foreach ($perKota as $r): ?><tr><td><?= e($r['kota'] ?? '(tidak diisi)') ?></td><td class="num"><?= (int) $r['jumlah_pelanggan'] ?></td></tr><?php endforeach; ?></tbody></table></div>

<?php elseif ($tab === 'prioritas'): ?>
<div class="panel"><h3>Pelanggan Prioritas: belanja <?= (int) $tahun ?> &gt; <?= e(rupiah(AMBANG_PRIORITAS)) ?> <?= tag('3d') ?></h3><table><thead><tr><th>Nama</th><th class="num">Total Belanja</th></tr></thead><tbody>
  <?php foreach ($prioritas as $r): ?><tr><td><?= e($r['nama']) ?></td><td class="num"><?= e(rupiah($r['total_belanja'])) ?></td></tr><?php endforeach; ?>
  <?php if (!$prioritas): ?><tr><td colspan="2" class="muted">Tidak ada.</td></tr><?php endif; ?></tbody></table></div>

<?php else: ?>
<div class="panel"><h3>Belum Pernah Memesan (target promo) <?= tag('3i') ?></h3><table><thead><tr><th>Nama</th><th>Email</th><th></th></tr></thead><tbody>
  <?php foreach ($belum as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td>
    <td><a class="btn sm" href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Promo TokoKita untuk Anda') ?>">Kirim promo</a></td></tr><?php endforeach; ?>
  <?php if (!$belum): ?><tr><td colspan="3" class="muted">Semua pelanggan sudah pernah memesan.</td></tr><?php endif; ?></tbody></table></div>
<?php endif; ?>
