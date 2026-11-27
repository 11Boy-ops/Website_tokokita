<div class="head"><h2>Pesanan <?= tag('3b') ?> <?= tag('3j') ?></h2></div>
<form class="bar" method="get" action="<?= e(base_url()) ?>/index.php">
  <input type="hidden" name="r" value="admin/pesanan">
  <input type="search" name="q" placeholder="Cari no. pesanan / pelanggan..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Cari">
  <select name="status" aria-label="Status"><option value="">Semua status</option>
    <?php foreach (array_keys(PesananModel::ALUR) as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  <label class="rad"><input type="checkbox" name="min_jenis" value="3" <?= $minJenis === 3 ? 'checked' : '' ?>> Hanya &gt; 3 jenis produk</label>
  <button class="btn" type="submit">Terapkan</button>
</form>
<div class="panel scroll">
<table>
  <thead><tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th><th class="num">Jenis</th><th class="num">Total Nilai</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($p['baris'] as $r): ?>
    <tr><td>#<?= (int) $r['id_pesanan'] ?></td><td><?= e($r['nama']) ?></td><td><?= e(tgl($r['tgl_pesan'])) ?></td><td><?= badge($r['status']) ?></td>
      <td class="num"><?= (int) $r['jumlah_jenis'] ?></td><td class="num"><?= e(rupiah($r['total_nilai'])) ?></td>
      <td><a class="btn sm sec" href="<?= e(url('admin/pesanan/' . (int) $r['id_pesanan'])) ?>">Detail</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$p['baris']): ?><tr><td colspan="7" class="muted">Tidak ada pesanan.</td></tr><?php endif; ?>
  </tbody>
</table>
<?= tampil_paginasi($p) ?>
</div>
