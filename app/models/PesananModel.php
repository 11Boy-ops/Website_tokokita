<?php
/** Pesanan, detail pesanan, checkout, dan siklus status. */
final class PesananModel
{
    /** Diagram status (Gambar 19): pembatalan hanya dari 'diproses'. */
    public const ALUR = [
        'diproses' => ['dikirim', 'batal'],
        'dikirim'  => ['selesai'],
        'selesai'  => [],
        'batal'    => [],
    ];

    /**
     * Admin: daftar pesanan + total nilai (Soal 3b) dan jumlah jenis produk (Soal 3j).
     * Nilai memakai detail_pesanan.harga_satuan, BUKAN produk.harga.
     */
    public static function daftar(string $q = '', string $status = '', int $minJenis = 0): array
    {
        $w = []; $p = [];
        if ($q !== '')      { $w[] = '(pl.nama LIKE :q1 OR CAST(ps.id_pesanan AS CHAR) LIKE :q2)'; $p['q1'] = $p['q2'] = '%' . $q . '%'; }
        if ($status !== '') { $w[] = 'ps.status = :status'; $p['status'] = $status; }
        $sql = "-- Soal 3b: total nilai tiap pesanan (SUM jumlah * harga_satuan)
                -- Soal 3j: jumlah jenis produk (COUNT) + filter HAVING bila diminta
                SELECT ps.id_pesanan, pl.nama, ps.tgl_pesan, ps.status,
                       SUM(d.jumlah * d.harga_satuan) AS total_nilai,
                       COUNT(d.id_produk) AS jumlah_jenis
                FROM pesanan ps
                INNER JOIN pelanggan pl ON ps.id_pelanggan = pl.id_pelanggan
                INNER JOIN detail_pesanan d ON ps.id_pesanan = d.id_pesanan"
             . ($w ? "\n WHERE " . implode(' AND ', $w) : '')
             . "\n GROUP BY ps.id_pesanan, pl.nama, ps.tgl_pesan, ps.status";
        if ($minJenis > 0) { $sql .= "\n HAVING COUNT(d.id_produk) > :minjenis"; $p['minjenis'] = $minJenis; }
        $sql .= "\n ORDER BY ps.id_pesanan DESC";
        return Database::all($sql, $p);
    }

    public static function header(int $id): ?array
    {
        return Database::one(
            'SELECT ps.id_pesanan, ps.tgl_pesan, ps.status, pl.nama, pl.kota, pl.email
             FROM pesanan ps
             INNER JOIN pelanggan pl ON ps.id_pelanggan = pl.id_pelanggan
             WHERE ps.id_pesanan = ?',
            [$id]
        );
    }

    public static function rincian(int $id): array
    {
        return Database::all(
            'SELECT p.nama_produk, d.jumlah, d.harga_satuan, d.jumlah * d.harga_satuan AS subtotal
             FROM detail_pesanan d
             INNER JOIN produk p ON d.id_produk = p.id_produk
             WHERE d.id_pesanan = ?
             ORDER BY p.id_produk',
            [$id]
        );
    }

    /** Total nilai & jumlah jenis satu pesanan (Soal 3b & 3j pada halaman detail). */
    public static function ringkas(int $id): array
    {
        return Database::one(
            "-- Soal 3b & 3j: total nilai dan jumlah jenis produk dalam satu pesanan
             SELECT SUM(d.jumlah * d.harga_satuan) AS total_nilai, COUNT(d.id_produk) AS jumlah_jenis
             FROM detail_pesanan d
             WHERE d.id_pesanan = ?",
            [$id]
        ) ?? ['total_nilai' => 0, 'jumlah_jenis' => 0];
    }

    /** Riwayat pesanan milik satu pelanggan (halaman "Pesanan Saya"), dengan pencarian no. pesanan / status. */
    public static function milikPelanggan(string $idPelanggan, string $q = ''): array
    {
        $like = '%' . $q . '%';
        return Database::all(
            'SELECT ps.id_pesanan, ps.tgl_pesan, ps.status,
                    SUM(d.jumlah * d.harga_satuan) AS total_nilai, COUNT(d.id_produk) AS jumlah_jenis
             FROM pesanan ps
             INNER JOIN detail_pesanan d ON ps.id_pesanan = d.id_pesanan
             WHERE ps.id_pelanggan = :id AND (CAST(ps.id_pesanan AS CHAR) LIKE :q1 OR ps.status LIKE :q2)
             GROUP BY ps.id_pesanan, ps.tgl_pesan, ps.status
             ORDER BY ps.id_pesanan DESC',
            ['id' => $idPelanggan, 'q1' => $like, 'q2' => $like]
        );
    }

    /**
     * Checkout dalam SATU transaksi (Gambar 20):
     * INSERT pesanan -> INSERT detail (harga_satuan = harga kini) -> UPDATE stok -> COMMIT / ROLLBACK.
     * @return int id_pesanan baru
     * @throws GalatBisnis bila stok tidak cukup / produk tidak tersedia
     */
    public static function buat(string $idPelanggan, array $cart): int
    {
        if (!$cart) { throw new GalatBisnis('Keranjang masih kosong.'); }
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            // id_pesanan bukan AUTO_INCREMENT (struktur inti tidak boleh diubah) -> ambil nomor berikutnya dengan kunci baris.
            $m  = Database::one('SELECT MAX(id_pesanan) AS m FROM pesanan FOR UPDATE');
            $id = (int) ($m['m'] ?? 1000) + 1;
            Database::run("INSERT INTO pesanan (id_pesanan, id_pelanggan, tgl_pesan, status) VALUES (?, ?, ?, 'diproses')",
                [$id, $idPelanggan, TANGGAL_ACUAN]);

            foreach ($cart as $idProduk => $qty) {
                $p = Database::one(
                    'SELECT p.nama_produk, p.harga, p.stok, n.id_produk AS nonaktif
                     FROM produk p
                     LEFT JOIN produk_nonaktif n ON p.id_produk = n.id_produk
                     WHERE p.id_produk = ? FOR UPDATE',
                    [$idProduk]
                );
                if ($p === null || $p['nonaktif'] !== null) { throw new GalatBisnis('Ada produk di keranjang yang sudah tidak tersedia.'); }
                if ($p['stok'] < $qty) { throw new GalatBisnis("Stok {$p['nama_produk']} tidak mencukupi (tersisa {$p['stok']})."); }

                Database::run('INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan) VALUES (?, ?, ?, ?)',
                    [$id, $idProduk, $qty, $p['harga']]);
                if (Database::run('UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?', [$qty, $idProduk, $qty]) !== 1) {
                    throw new GalatBisnis("Stok {$p['nama_produk']} tidak mencukupi.");
                }
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            throw $ex;
        }
    }

    public static function riwayatStatus(int $id): array
    {
        return Database::all(
            'SELECT l.diubah_pada, l.status_lama, l.status_baru, u.email
            FROM log_status_pesanan l
            LEFT JOIN users u ON l.id_user = u.id_user
            WHERE l.id_pesanan = ?
            ORDER BY l.id_log DESC',
            [$id]
        );
    }

    /** Ubah status mengikuti diagram status. Pembatalan mengembalikan stok (UPDATE ... JOIN). */
    public static function ubahStatus(int $id, string $baru, ?int $idUser = null): void
    {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            $row = Database::one('SELECT status FROM pesanan WHERE id_pesanan = ? FOR UPDATE', [$id]);
            if ($row === null) { throw new GalatBisnis('Pesanan tidak ditemukan.'); }
            if (!in_array($baru, self::ALUR[$row['status']] ?? [], true)) {
                throw new GalatBisnis("Status '{$row['status']}' tidak dapat diubah menjadi '$baru'.");
            }
            if ($baru === 'batal') {
                Database::run(
                    'UPDATE produk p
                     INNER JOIN detail_pesanan d ON p.id_produk = d.id_produk
                     SET p.stok = p.stok + d.jumlah
                     WHERE d.id_pesanan = ?',
                    [$id]
                );
            }
            Database::run('UPDATE pesanan SET status = ? WHERE id_pesanan = ?', [$baru, $id]);
            Database::run(
            'INSERT INTO log_status_pesanan (id_pesanan, status_lama, status_baru, id_user) VALUES (?, ?, ?, ?)',
            [$id, $row['status'], $baru, $idUser]
            );
            $pdo->commit();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            throw $ex;
        }
    }
}
