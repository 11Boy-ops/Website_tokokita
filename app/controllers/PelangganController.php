<?php
/** Admin: CRUD pelanggan + laporan sebaran kota (3f), prioritas (3d), belum pernah memesan (3i). */
final class PelangganController
{
    public static function index(): void
    {
        butuh_login('admin');
        $tab = in_array($_GET['tab'] ?? '', ['kota', 'prioritas', 'belum'], true) ? $_GET['tab'] : 'semua';
        $tahun = TAHUN_ACUAN;
        render('admin/pelanggan_index', [
            'tab'       => $tab,
            'tahun'     => $tahun,
            'p'         => paginasi(PelangganModel::daftar(trim((string) ($_GET['q'] ?? '')))),
            'perKota'   => PelangganModel::perKota(),
            'prioritas' => PelangganModel::prioritas($tahun, AMBANG_PRIORITAS),
            'belum'     => PelangganModel::belumPernahMemesan(),
        ], 'admin');
    }

    public static function form(?string $id = null): void
    {
        butuh_login('admin');
        $row = $id !== null ? PelangganModel::find($id) : ['id_pelanggan' => '', 'nama' => '', 'kota' => '', 'email' => ''];
        if ($row === null) { flash('galat', 'Pelanggan tidak ditemukan.'); redirect('admin/pelanggan'); }
        render('admin/pelanggan_form', ['row' => $row, 'baru' => $id === null], 'admin');
    }

    public static function simpan(): void
    {
        butuh_login('admin');
        $id = ($_POST['id_pelanggan'] ?? '') !== '' ? (string) $_POST['id_pelanggan'] : null;
        $d = ['nama' => trim((string) ($_POST['nama'] ?? '')), 'kota' => trim((string) ($_POST['kota'] ?? '')),
              'email' => strtolower(trim((string) ($_POST['email'] ?? '')))];
        $err = [];
        if ($d['nama'] === '' || mb_strlen($d['nama']) > 50) { $err[] = 'Nama wajib diisi (maks. 50 karakter).'; }
        if (mb_strlen($d['kota']) > 30)                      { $err[] = 'Kota maksimal 30 karakter.'; }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 50) { $err[] = 'Format email tidak valid.'; }
        if (!$err && ($g = PelangganModel::simpan($id, $d)) !== null) { $err[] = $g; }
        if ($err) {
            foreach ($err as $m) { flash('galat', $m); }
            redirect($id === null ? 'admin/pelanggan/form' : 'admin/pelanggan/form/' . $id);
        }
        flash('sukses', 'Data pelanggan disimpan.');
        redirect('admin/pelanggan');
    }

    public static function hapus(): void
    {
        butuh_login('admin');
        $g = PelangganModel::hapus((string) ($_POST['id_pelanggan'] ?? ''));
        $g === null ? flash('sukses', 'Pelanggan dihapus.') : flash('galat', $g);
        redirect('admin/pelanggan');
    }
}
