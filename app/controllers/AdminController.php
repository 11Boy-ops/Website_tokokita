<?php
/** Dasbor penjualan admin. */
final class AdminController
{
    public static function dashboard(): void
    {
        butuh_login('admin');

        $tahun = (int) ($_GET['tahun'] ?? TAHUN_ACUAN);

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = TAHUN_ACUAN;
        }

        // Isi bulan tanpa transaksi dengan 0
        // sampai bulan acuan untuk tahun berjalan.
        $akhir = $tahun === TAHUN_ACUAN
            ? (int) substr(TANGGAL_ACUAN, 5, 2)
            : 12;

        $bulan = array_fill(1, $akhir, 0.0);

        foreach (LaporanModel::pendapatanBulanan($tahun) as $r) {
            $bulan[(int) $r['bulan']] = (float) $r['pendapatan'];
        }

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

    /**
     * Fitur tambahan Minggu 2.
     * Ekspor laporan dashboard ke file CSV.
     * Hanya dapat diakses oleh admin.
     */
    public static function eksporCsv(): void
    {
        butuh_login('admin');

        $tahun = (int) ($_GET['tahun'] ?? TAHUN_ACUAN);

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = TAHUN_ACUAN;
        }

        // Ambil data laporan dari model.
        $ring = LaporanModel::ringkasan($tahun);
        $terlaris = LaporanModel::terlaris(5);
        $kategori = LaporanModel::pendapatanKategori();

        $prioritas = PelangganModel::prioritas(
            $tahun,
            AMBANG_PRIORITAS
        );

        $takLaku = ProdukModel::tidakPernahDipesan();
        $belumPesan = PelangganModel::belumPernahMemesan();

        // Menyiapkan data pendapatan bulanan.
        $akhir = $tahun === TAHUN_ACUAN
            ? (int) substr(TANGGAL_ACUAN, 5, 2)
            : 12;

        $bulanan = array_fill(1, $akhir, 0.0);

        foreach (LaporanModel::pendapatanBulanan($tahun) as $r) {
            $bulanan[(int) $r['bulan']] =
                (float) $r['pendapatan'];
        }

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
            12 => 'Desember',
        ];

        // Bersihkan output sebelum mengirim file CSV.
        // Mencegah spasi atau baris kosong sebelum UTF-8 BOM.
        while (ob_get_level() > 0) {
            if (!ob_end_clean()) {
                break;
            }
        }

        // Header unduhan CSV.
        header('Content-Type: text/csv; charset=UTF-8');

        header(
            'Content-Disposition: attachment; filename="laporan_tokokita_'
            . $tahun . '.csv"'
        );

        header('Cache-Control: no-store');

        $output = fopen('php://output', 'w');

        if ($output === false) {
            throw new RuntimeException('Gagal membuat file CSV.');
        }

        // UTF-8 BOM harus berada di awal file.
        fwrite($output, "\xEF\xBB\xBF");

        // Memberi tahu Excel bahwa pemisah kolom adalah titik koma.
        fwrite($output, "sep=;\r\n");

        // Mencegah CSV formula injection.
        $tulis = static function (array $baris) use ($output): void {
            $aman = array_map(static function ($nilai) {
                if (
                    is_string($nilai) &&
                    preg_match('/^[\s]*[=+\-@]|^[\t\r\n]/u', $nilai)
                ) {
                    return "'" . $nilai;
                }

                return $nilai;
            }, $baris);

            fputcsv($output, $aman, ';', '"', '');
        };

        // Judul laporan.
        $tulis(['LAPORAN PENJUALAN TOKOKITA']);
        $tulis(['Tahun acuan', $tahun]);
        $tulis(['Tanggal ekspor', date('d-m-Y H:i:s')]);
        $tulis([]);

        // Ringkasan dashboard.
        $tulis(['RINGKASAN DASHBOARD']);
        $tulis(['Keterangan', 'Jumlah']);

        $tulis([
            'Jumlah pesanan tahun terpilih',
            $ring['pesanan']
        ]);

        $tulis([
            'Pendapatan tanpa batal tahun terpilih (Rp)',
            $ring['pendapatan']
        ]);

        $tulis([
            'Jumlah seluruh pelanggan',
            $ring['pelanggan']
        ]);

        $tulis([
            'Jumlah produk tak laku seluruh periode',
            count($takLaku)
        ]);

        $tulis([]);

        // Soal 3c: lima produk terlaris.
        $tulis(['3c - LIMA PRODUK TERLARIS (SELURUH PERIODE)']);
        $tulis(['No', 'Nama Produk', 'Unit Terjual']);

        foreach ($terlaris as $i => $r) {
            $tulis([
                $i + 1,
                $r['nama_produk'],
                $r['total_terjual']
            ]);
        }

        $tulis([]);

        // Soal 3d: pelanggan prioritas.
        $tulis(['3d - PELANGGAN PRIORITAS TAHUN ' . $tahun]);
        $tulis(['Nama Pelanggan', 'Total Belanja (Rp)']);

        foreach ($prioritas as $r) {
            $tulis([
                $r['nama'],
                $r['total_belanja']
            ]);
        }

        $tulis([]);

        // Soal 3e: produk belum pernah dipesan.
        $tulis(['3e - PRODUK BELUM PERNAH DIPESAN']);
        $tulis(['Nama Produk']);

        foreach ($takLaku as $r) {
            $tulis([
                $r['nama_produk']
            ]);
        }

        $tulis([]);

        // Soal 3g: pendapatan per kategori.
        $tulis(['3g - PENDAPATAN PER KATEGORI (SELURUH PERIODE)']);
        $tulis(['Status pesanan: selesai']);
        $tulis(['Kategori', 'Pendapatan (Rp)']);

        foreach ($kategori as $r) {
            $tulis([
                $r['kategori'],
                $r['pendapatan']
            ]);
        }

        $tulis([]);

        // Soal 3h: pendapatan bulanan.
        $tulis(['3h - PENDAPATAN BULANAN TAHUN ' . $tahun]);
        $tulis(['Bulan', 'Pendapatan (Rp)']);

        foreach ($bulanan as $bulan => $pendapatan) {
            $tulis([
                $namaBulan[$bulan],
                $pendapatan
            ]);
        }

        $tulis([]);

        // Soal 3i: pelanggan belum pernah memesan.
        $tulis(['3i - PELANGGAN BELUM PERNAH MEMESAN']);
        $tulis(['Nama Pelanggan', 'Email']);

        foreach ($belumPesan as $r) {
            $tulis([
                $r['nama'],
                $r['email']
            ]);
        }

        fclose($output);
        exit;
    }
}