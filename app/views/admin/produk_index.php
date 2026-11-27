<div class="head"><h2>Produk <?= tag('3e') ?></h2><a class="btn" href="<?= e(url('admin/produk/form')) ?>">+ Produk Baru</a></div>
<form class="bar" method="get" action="<?= e(base_url()) ?>/index.php"><input type="hidden" name="r" value="admin/produk">
  <input type="search" name="q" placeholder="Cari nama / kategori..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Cari">
  <label class="rad"><input type="checkbox" name="tak_laku" value="1" <?= $takLaku ? 'checked' : '' ?>> Hanya yang belum pernah dipesan</label>
  <button class="btn" type="submit">Terapkan</button></form>
<div class="panel scroll"><table>
  <thead><tr><th>ID</th><th>Produk</th><th>Kategori</th><th class="num">Harga</th><th class="num">Stok</th><th class="num">Dipesan</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($p['baris'] as $r): ?>
    <tr class="<?= $r['nonaktif'] ? 'off' : '' ?>"><td><?= e($r['id_produk']) ?></td><td><?= e($r['nama_produk']) ?></td><td><?= e($r['kategori']) ?></td>
      <td class="num"><?= e(rupiah($r['harga'])) ?></td><td class="num"><?= (int) $r['stok'] ?></td><td class="num"><?= (int) $r['jumlah_dipesan'] ?>×</td>
      <td><?= (int) $r['jumlah_dipesan'] === 0 ? '<span class="badge b-batal">belum pernah dipesan</span> ' : '' ?><?= $r['nonaktif'] ? '<span class="badge b-diproses">nonaktif</span>' : '' ?></td>
      <td class="acts"><a class="btn sm sec" href="<?= e(url('admin/produk/form/' . $r['id_produk'])) ?>">Ubah</a>
        <form method="post" action="<?= e(url('admin/produk/toggle')) ?>"><?= csrf_field() ?><input type="hidden" name="id_produk" value="<?= e($r['id_produk']) ?>">
          <button class="btn sm sec" type="submit"><?= $r['nonaktif'] ? 'Aktifkan' : 'Nonaktifkan' ?></button></form>
        <form method="post" action="<?= e(url('admin/produk/hapus')) ?>" data-confirm="Hapus produk <?= e($r['nama_produk']) ?>?"><?= csrf_field() ?>
          <input type="hidden" name="id_produk" value="<?= e($r['id_produk']) ?>"><button class="btn sm danger" type="submit">Hapus</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$p['baris']): ?><tr><td colspan="8" class="muted">Tidak ada produk.</td></tr><?php endif; ?>
  </tbody></table><?= tampil_paginasi($p) ?></div>
