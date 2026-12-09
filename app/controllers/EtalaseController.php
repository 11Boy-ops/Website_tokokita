<?php
/** Sisi pelanggan: katalog, keranjang, checkout, riwayat pesanan. */
final class EtalaseController
{
    private const FILTER = ['kategori', 'min', 'max', 'q', 'urut'];
    private const PER_HALAMAN_KATALOG = 12;   // kelipatan 3/4 kolom agar kisi rapi

    private static function filter(array $src): array
    {
        return [
            'kategori' => trim((string) ($src['kategori'] ?? '')),
            'min'      => angka_atau_kosong($src['min'] ?? ''),
            'max'      => angka_atau_kosong($src['max'] ?? ''),
            'q'        => trim((string) ($src['q'] ?? '')),
            'urut'     => (string) ($src['urut'] ?? 'termurah'),
        ];
    }

    public static function katalog(): void
    {
        $f = self::filter($_GET);
        $pg = paginasi(ProdukModel::katalog($f), self::PER_HALAMAN_KATALOG);
        render('etalase/katalog', [
            'f'        => $f,
            'pg'       => $pg,
            'produk'   => $pg['baris'],
            'kategori' => ProdukModel::kategori(),
            'cart'     => Keranjang::detail(),
        ]);
    }

    public static function tambah(): void
    {
        parse_str((string) ($_POST['kembali'] ?? ''), $kembali);
        $balik = array_intersect_key(self::filter($kembali), array_flip(self::FILTER));
        if ((int) ($kembali['hal'] ?? 1) > 1) { $balik['hal'] = (int) $kembali['hal']; }

        $id  = (string) ($_POST['id_produk'] ?? '');
        $qty = max(1, (int) ($_POST['jumlah'] ?? 1));
        $p   = ProdukModel::find($id);
        $byId = $p ? ProdukModel::byIds([$id])[0] : null;
        if ($p === null || $byId['nonaktif']) {
            flash('galat', 'Produk tidak tersedia.');
        } elseif ((Keranjang::isi()[$id] ?? 0) + $qty > $p['stok']) {
            flash('galat', "Stok {$p['nama_produk']} hanya {$p['stok']}.");
        } else {
            Keranjang::set($id, (Keranjang::isi()[$id] ?? 0) + $qty);
            flash('sukses', "{$p['nama_produk']} ditambahkan ke keranjang.");
        }
        redirect('katalog', $balik);
    }

    public static function keranjang(): void
    {
        render('etalase/keranjang', ['cart' => Keranjang::detail()]);
    }

    public static function ubah(): void
    {
        $id  = (string) ($_POST['id_produk'] ?? '');
        $qty = (int) ($_POST['jumlah'] ?? 0);
        $p   = ProdukModel::find($id);
        if ($p === null) {
            // ID tidak dikenal (mis. request dimanipulasi): jangan simpan, dan bersihkan bila sudah terlanjur ada.
            Keranjang::set($id, 0);
            flash('galat', 'Produk tidak ditemukan.');
            redirect('keranjang');
        }
        if ($qty > $p['stok']) {
            flash('galat', "Stok {$p['nama_produk']} hanya {$p['stok']}.");
            $qty = (int) $p['stok'];
        }
        Keranjang::set($id, $qty);
        redirect('keranjang');
    }

    public static function hapusItem(): void
    {
        Keranjang::set((string) ($_POST['id_produk'] ?? ''), 0);
        flash('sukses', 'Item dihapus dari keranjang.');
        redirect('keranjang');
    }

    public static function checkoutForm(): void
    {
        butuh_login('pelanggan');
        $cart = Keranjang::detail();
        if (!$cart['baris']) { flash('galat', 'Keranjang masih kosong.'); redirect('katalog'); }
        render('etalase/checkout', ['cart' => $cart, 'pelanggan' => PelangganModel::find(pengguna()['id_pelanggan'])]);
    }

    public static function checkoutProses(): void
    {
        butuh_login('pelanggan');
        try {
            $id = PesananModel::buat(pengguna()['id_pelanggan'], Keranjang::isi());
            Keranjang::kosongkan();
            flash('sukses', "Pesanan #$id berhasil dibuat dengan status 'diproses'.");
            redirect('pesanan-saya');
        } catch (GalatBisnis $ex) {
            flash('galat', $ex->getMessage());
            redirect('keranjang');
        } catch (PDOException $ex) {
            error_log((string) $ex);
            flash('galat', 'Pesanan gagal diproses dan dibatalkan (rollback). Silakan coba lagi.');
            redirect('keranjang');
        }
    }

    public static function pesananSaya(): void
    {
        butuh_login('pelanggan');
        $q = trim((string) ($_GET['q'] ?? ''));
        render('etalase/pesanan_saya', ['q' => $q, 'p' => paginasi(PesananModel::milikPelanggan(pengguna()['id_pelanggan'], $q))]);
    }
}
