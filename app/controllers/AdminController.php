
<?php
/** Dasbor penjualan admin. */
final class AdminController
{
    /**
     * Fitur tambahan Minggu 2:
     * Validasi tahun dan rentang bulan.
     */
    private static function periode(): array
    {
        $tahun = filter_var(
            $_GET['tahun'] ?? TAHUN_ACUAN,
            FILTER_VALIDATE_INT
        );

        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            $tahun = TAHUN_ACUAN;
        }

        // Tahun acuan dibatasi sampai bulan acuan.
        $batasBulan = $tahun === TAHUN_ACUAN
            ? (int) substr(TANGGAL_ACUAN, 5, 2)
            : 12;

        $bulanAwal = filter_var(
            $_GET['bulan_awal'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $bulanAkhir = filter_var(
            $_GET['bulan_akhir'] ?? $batasBulan,
            FILTER_VALIDATE_INT
        );

        if ($bulanAwal === false) {
            $bulanAwal = 1;
        }

        if ($bulanAkhir === false) {
            $bulanAkhir = $batasBulan;
        }

        $bulanAwal = max(
            1,
            min($batasBulan, $bulanAwal)
        );

        $bulanAkhir = max(
            $bulanAwal,
            min($batasBulan, $bulanAkhir)
        );

        return [
            $tahun,
            $bulanAwal,
            $bulanAkhir,
            $batasBulan
        ];
    }

    /**
     * Mengambil pendapatan bulanan sesuai periode.
     * Bulan tanpa transaksi tetap bernilai 0.
     */
    private static function dataBulanan(
        int $tahun,
        int $bulanAwal,
        int $bulanAkhir
    ): array {
        $bulanan = array_fill(
            $bulanAwal,
            $bulanAkhir - $bulanAwal + 1,
            0.0
        );

        foreach (
            LaporanModel::pendapatanBulanan(
                $tahun,
                $bulanAwal,
                $bulanAkhir
            ) as $r
        ) {
            $bulan = (int) $r['bulan'];

            if ($bulan >= $bulanAwal && $bulan <= $bulanAkhir) {
                $bulanan[$bulan] = (float) $r['pendapatan'];
            }
        }

        return $bulanan;
    }

    /**
     * Menampilkan dashboard penjualan admin.
     */
    public static function dashboard(): void
    {
        butuh_login('admin');

        [
            $tahun,
            $bulanAwal,
            $bulanAkhir,
            $batasBulan
        ] = self::periode();

        $bulanan = self::dataBulanan(
            $tahun,
            $bulanAwal,
            $bulanAkhir
        );

        render('admin/dashboard', [
            'tahun'        => $tahun,
            'bulanAwal'    => $bulanAwal,
            'bulanAkhir'   => $bulanAkhir,
            'batasBulan'   => $batasBulan,
            'totalPeriode' => array_sum($bulanan),
            'ring'         => LaporanModel::ringkasan($tahun),
            'takLaku'      => ProdukModel::tidakPernahDipesan(),
            'bulanan'      => $bulanan,
            'terlaris'     => LaporanModel::terlaris(5),
            'kategori'     => LaporanModel::pendapatanKategori(),
            'prioritas'    => PelangganModel::prioritas(
                $tahun,
                AMBANG_PRIORITAS
            ),
            'belumPesan'   => PelangganModel::belumPernahMemesan(),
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

        [
            $tahun,
            $bulanAwal,
            $bulanAkhir,
            $batasBulan
        ] = self::periode();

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

        // Pendapatan bulanan mengikuti filter periode.
        $bulanan = self::dataBulanan(
            $tahun,
            $bulanAwal,
            $bulanAkhir
        );

        $totalPeriode = array_sum($bulanan);

        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        // Bersihkan output sebelum mengirim file CSV.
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
            throw new RuntimeException(
                'Gagal membuat file CSV.'
            );
        }

        // UTF-8 BOM agar karakter terbaca di Excel.
        fwrite($output, "\xEF\xBB\xBF");

        // Pemisah kolom untuk Microsoft Excel.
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

        $tulis([
            'Periode pendapatan bulanan',
            $namaBulan[$bulanAwal]
                . ' - '
                . $namaBulan[$bulanAkhir]
        ]);

        $tulis([
            'Tanggal ekspor',
            date('d-m-Y H:i:s')
        ]);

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
        $tulis([
            '3c - LIMA PRODUK TERLARIS (SELURUH PERIODE)'
        ]);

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
        $tulis([
            '3d - PELANGGAN PRIORITAS TAHUN ' . $tahun
        ]);

        $tulis(['Nama Pelanggan', 'Total Belanja (Rp)']);

        foreach ($prioritas as $r) {
            $tulis([
                $r['nama'],
                $r['total_belanja']
            ]);
        }

        $tulis([]);

        // Soal 3e: produk belum pernah dipesan.
        $tulis([
            '3e - PRODUK BELUM PERNAH DIPESAN'
        ]);

        $tulis(['Nama Produk']);

        foreach ($takLaku as $r) {
            $tulis([$r['nama_produk']]);
        }

        $tulis([]);

        // Soal 3g: pendapatan per kategori.
        $tulis([
            '3g - PENDAPATAN PER KATEGORI (SELURUH PERIODE)'
        ]);

        $tulis(['Status pesanan: selesai']);
        $tulis(['Kategori', 'Pendapatan (Rp)']);

        foreach ($kategori as $r) {
            $tulis([
                $r['kategori'],
                $r['pendapatan']
            ]);
        }

        $tulis([]);

        // Soal 3h: pendapatan bulanan sesuai filter.
        $tulis([
            '3h - PENDAPATAN BULANAN TAHUN ' . $tahun
        ]);

        $tulis([
            'Periode',
            $namaBulan[$bulanAwal]
                . ' - '
                . $namaBulan[$bulanAkhir]
        ]);

        $tulis(['Bulan', 'Pendapatan (Rp)']);

        foreach ($bulanan as $bulan => $pendapatan) {
            $tulis([
                $namaBulan[$bulan],
                $pendapatan
            ]);
        }

        $tulis([
            'Total Pendapatan Periode (Rp)',
            $totalPeriode
        ]);

        $tulis([]);

        // Soal 3i: pelanggan belum pernah memesan.
        $tulis([
            '3i - PELANGGAN BELUM PERNAH MEMESAN'
        ]);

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
