<?php
/** Query dasbor admin. Definisi status per laporan mengikuti Tabel 5 pada dokumen penugasan. */
final class LaporanModel
{
    public static function ringkasan(int $tahun): array
    {
        $pesanan = Database::one(
            'SELECT COUNT(*) AS n FROM pesanan WHERE YEAR(tgl_pesan) = ?',
            [$tahun]
        );

        $omzet = Database::one(
            "SELECT COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total
             FROM pesanan ps
             INNER JOIN detail_pesanan d
                 ON ps.id_pesanan = d.id_pesanan
             WHERE YEAR(ps.tgl_pesan) = ?
                 AND ps.status <> 'batal'",
            [$tahun]
        );

        $pelanggan = Database::one(
            'SELECT COUNT(*) AS n FROM pelanggan'
        );

        return [
            'pesanan' => (int) $pesanan['n'],
            'pendapatan' => (float) $omzet['total'],
            'pelanggan' => (int) $pelanggan['n']
        ];
    }

    /**
     * Soal 3h: status batal tidak dihitung.
     * Fitur tambahan Minggu 2:
     * Filter periode pendapatan berdasarkan tahun
     * dan rentang bulan yang dipilih.
     */
    public static function pendapatanBulanan(
        int $tahun,
        int $bulanAwal = 1,
        int $bulanAkhir = 12
    ): array {
        // Validasi rentang bulan.
        $bulanAwal = max(1, min(12, $bulanAwal));
        $bulanAkhir = max(
            $bulanAwal,
            min(12, $bulanAkhir)
        );

        return Database::all(
            "-- Soal 3h: pendapatan per bulan,
             -- pesanan batal tidak dihitung
             SELECT
                 MONTH(ps.tgl_pesan) AS bulan,
                 SUM(d.jumlah * d.harga_satuan) AS pendapatan
             FROM pesanan ps
             INNER JOIN detail_pesanan d
                 ON ps.id_pesanan = d.id_pesanan
             WHERE YEAR(ps.tgl_pesan) = ?
                 AND MONTH(ps.tgl_pesan) BETWEEN ? AND ?
                 AND ps.status <> 'batal'
             GROUP BY MONTH(ps.tgl_pesan)
             ORDER BY bulan",
            [$tahun, $bulanAwal, $bulanAkhir]
        );
    }

    /** Soal 3c: produk terlaris berdasarkan total unit terjual. */
    public static function terlaris(int $n = 5): array
    {
        $n = max(1, $n);

        return Database::all(
            "-- Soal 3c: produk terlaris (SUM jumlah, ORDER BY, LIMIT)
             SELECT
                 p.nama_produk,
                 SUM(d.jumlah) AS total_terjual
             FROM produk p
             INNER JOIN detail_pesanan d
                 ON p.id_produk = d.id_produk
             GROUP BY p.id_produk, p.nama_produk
             ORDER BY total_terjual DESC, p.nama_produk ASC
             LIMIT $n"
        );
    }

    /** Soal 3g: hanya pesanan berstatus 'selesai'. */
    public static function pendapatanKategori(): array
    {
        return Database::all(
            "-- Soal 3g: pendapatan per kategori,
             -- hanya pesanan berstatus selesai
             SELECT
                 p.kategori,
                 SUM(d.jumlah * d.harga_satuan) AS pendapatan
             FROM pesanan ps
             INNER JOIN detail_pesanan d
                 ON ps.id_pesanan = d.id_pesanan
             INNER JOIN produk p
                 ON d.id_produk = p.id_produk
             WHERE ps.status = 'selesai'
             GROUP BY p.kategori
             ORDER BY pendapatan DESC"
        );
    }
}
