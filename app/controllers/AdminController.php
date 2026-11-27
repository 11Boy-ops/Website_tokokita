<?php
/** Dasbor penjualan admin. */
final class AdminController
{
    public static function dashboard(): void
    {
        butuh_login('admin');
        $tahun = (int) ($_GET['tahun'] ?? TAHUN_ACUAN);
        if ($tahun < 2000 || $tahun > 2100) { $tahun = TAHUN_ACUAN; }

        // Isi bulan tanpa transaksi dengan 0 (sampai bulan acuan untuk tahun berjalan).
        $akhir = $tahun === TAHUN_ACUAN ? (int) substr(TANGGAL_ACUAN, 5, 2) : 12;
        $bulan = array_fill(1, $akhir, 0.0);
        foreach (LaporanModel::pendapatanBulanan($tahun) as $r) { $bulan[(int) $r['bulan']] = (float) $r['pendapatan']; }

        render('admin/dashboard', [
            'tahun'      => $tahun,
            'ring'       => LaporanModel::ringkasan($tahun),
            'takLaku'    => ProdukModel::tidakPernahDipesan(),
            'bulanan'    => $bulan,
            'terlaris'   => LaporanModel::terlaris(5),
            'kategori'   => LaporanModel::pendapatanKategori(),
            'prioritas'  => PelangganModel::prioritas($tahun, AMBANG_PRIORITAS),
            'belumPesan' => PelangganModel::belumPernahMemesan(),
        ], 'admin');
    }
}
