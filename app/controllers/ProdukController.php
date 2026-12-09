<?php
/** Admin: CRUD produk, penanda "belum pernah dipesan" (3e), nonaktifkan produk. */
final class ProdukController
{
    // Batas mengikuti tipe kolom: produk.harga DECIMAL(12,2), produk.stok INT.
    private const HARGA_MAKS = 9999999999.99;
    private const STOK_MAKS  = 2147483647;

    public static function index(): void
    {
        butuh_login('admin');
        $rows = ProdukModel::daftarAdmin(trim((string) ($_GET['q'] ?? '')), ($_GET['tak_laku'] ?? '') === '1');
        render('admin/produk_index', ['p' => paginasi($rows), 'takLaku' => ($_GET['tak_laku'] ?? '') === '1'], 'admin');
    }

    public static function form(?string $id = null): void
    {
        butuh_login('admin');
        $row = $id !== null ? ProdukModel::find($id) : ['id_produk' => '', 'nama_produk' => '', 'kategori' => '', 'harga' => '', 'stok' => '0'];
        if ($row === null) { flash('galat', 'Produk tidak ditemukan.'); redirect('admin/produk'); }
        render('admin/produk_form', ['row' => $row, 'baru' => $id === null, 'kategori' => ProdukModel::kategori()], 'admin');
    }

    public static function simpan(): void
    {
        butuh_login('admin');
        $id = ($_POST['id_produk'] ?? '') !== '' ? (string) $_POST['id_produk'] : null;
        $d = ['nama_produk' => trim((string) ($_POST['nama_produk'] ?? '')), 'kategori' => trim((string) ($_POST['kategori'] ?? '')),
              'harga' => $_POST['harga'] ?? '', 'stok' => $_POST['stok'] ?? ''];
        $err = [];
        if ($d['nama_produk'] === '' || mb_strlen($d['nama_produk']) > 50) { $err[] = 'Nama produk wajib diisi (maks. 50 karakter).'; }
        if ($d['kategori'] === '' || mb_strlen($d['kategori']) > 30)       { $err[] = 'Kategori wajib diisi (maks. 30 karakter).'; }
        if (!is_numeric($d['harga']) || !is_finite((float) $d['harga']) || (float) $d['harga'] <= 0) { $err[] = 'Harga harus berupa angka lebih dari 0.'; }
        elseif ((float) $d['harga'] > self::HARGA_MAKS)                    { $err[] = 'Harga terlalu besar (maksimal ' . rupiah(self::HARGA_MAKS) . ').'; }
        if (filter_var($d['stok'], FILTER_VALIDATE_INT) === false || (int) $d['stok'] < 0) { $err[] = 'Stok harus bilangan bulat ≥ 0.'; }
        elseif ((int) $d['stok'] > self::STOK_MAKS)                        { $err[] = 'Stok terlalu besar (maksimal ' . number_format(self::STOK_MAKS, 0, ',', '.') . ').'; }
        if ($err) {
            foreach ($err as $m) { flash('galat', $m); }
            redirect($id === null ? 'admin/produk/form' : 'admin/produk/form/' . $id);
        }
        ProdukModel::simpan($id, ['nama_produk' => $d['nama_produk'], 'kategori' => $d['kategori'], 'harga' => number_format((float) $d['harga'], 2, '.', ''), 'stok' => (int) $d['stok']]);
        flash('sukses', 'Data produk disimpan.');
        redirect('admin/produk');
    }

    public static function hapus(): void
    {
        butuh_login('admin');
        $g = ProdukModel::hapus((string) ($_POST['id_produk'] ?? ''));
        $g === null ? flash('sukses', 'Produk dihapus.') : flash('galat', $g);
        redirect('admin/produk');
    }

    public static function toggle(): void
    {
        butuh_login('admin');
        $nonaktif = ProdukModel::toggleNonaktif((string) ($_POST['id_produk'] ?? ''));
        flash('sukses', $nonaktif ? 'Produk dinonaktifkan dan disembunyikan dari etalase.' : 'Produk diaktifkan kembali.');
        redirect('admin/produk');
    }
}
