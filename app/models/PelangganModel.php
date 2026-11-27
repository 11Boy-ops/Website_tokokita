<?php
/** Query tabel pelanggan + laporan pelanggan (Soal 3d, 3f, 3i). */
final class PelangganModel
{
    public static function daftar(string $q = ''): array
    {
        $like = '%' . $q . '%';
        return Database::all(
            "SELECT pl.id_pelanggan, pl.nama, pl.kota, pl.email, COUNT(ps.id_pesanan) AS jumlah_pesanan
             FROM pelanggan pl
             LEFT JOIN pesanan ps ON pl.id_pelanggan = ps.id_pelanggan
             WHERE pl.nama LIKE :a OR pl.kota LIKE :b OR pl.email LIKE :c
             GROUP BY pl.id_pelanggan, pl.nama, pl.kota, pl.email
             ORDER BY pl.id_pelanggan",
            ['a' => $like, 'b' => $like, 'c' => $like]
        );
    }

    /** Soal 3f: sebaran kota. */
    public static function perKota(): array
    {
        return Database::all(
            "-- Soal 3f: jumlah pelanggan per kota
             SELECT kota, COUNT(*) AS jumlah_pelanggan
             FROM pelanggan
             GROUP BY kota
             ORDER BY jumlah_pelanggan DESC, kota ASC"
        );
    }

    /** Soal 3d: pelanggan prioritas (total belanja tahun tertentu di atas ambang). */
    public static function prioritas(int $tahun, float $ambang): array
    {
        return Database::all(
            "-- Soal 3d: total belanja tahun berjalan di atas ambang (JOIN 3 tabel + HAVING)
             SELECT pl.nama, SUM(d.jumlah * d.harga_satuan) AS total_belanja
             FROM pelanggan pl
             INNER JOIN pesanan ps ON pl.id_pelanggan = ps.id_pelanggan
             INNER JOIN detail_pesanan d ON ps.id_pesanan = d.id_pesanan
             WHERE YEAR(ps.tgl_pesan) = :tahun
             GROUP BY pl.id_pelanggan, pl.nama
             HAVING SUM(d.jumlah * d.harga_satuan) > :ambang
             ORDER BY total_belanja DESC",
            ['tahun' => $tahun, 'ambang' => $ambang]
        );
    }

    /** Soal 3i: pelanggan yang belum pernah memesan (target promo). */
    public static function belumPernahMemesan(): array
    {
        return Database::all(
            "-- Soal 3i: pelanggan yang belum pernah memesan (LEFT JOIN + IS NULL)
             SELECT pl.nama, pl.email
             FROM pelanggan pl
             LEFT JOIN pesanan ps ON pl.id_pelanggan = ps.id_pelanggan
             WHERE ps.id_pesanan IS NULL"
        );
    }

    public static function find(string $id): ?array
    {
        return Database::one('SELECT * FROM pelanggan WHERE id_pelanggan = ?', [$id]);
    }

    public static function idBaru(): string
    {
        $r = Database::one('SELECT MAX(id_pelanggan) AS m FROM pelanggan');
        return 'C' . str_pad((string) ((int) substr((string) ($r['m'] ?? 'C00'), 1) + 1), 2, '0', STR_PAD_LEFT);
    }

    /** @return string|null pesan galat ramah (mis. email ganda) atau null bila sukses */
    public static function simpan(?string $id, array $d): ?string
    {
        try {
            if ($id === null) {
                Database::run('INSERT INTO pelanggan (id_pelanggan, nama, kota, email) VALUES (?, ?, ?, ?)',
                    [self::idBaru(), $d['nama'], $d['kota'] ?: null, $d['email']]);
            } else {
                Database::run('UPDATE pelanggan SET nama = ?, kota = ?, email = ? WHERE id_pelanggan = ?',
                    [$d['nama'], $d['kota'] ?: null, $d['email'], $id]);
            }
            return null;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') { return 'Email sudah dipakai pelanggan lain.'; }
            throw $ex;
        }
    }

    public static function hapus(string $id): ?string
    {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            Database::run('DELETE FROM users WHERE id_pelanggan = ?', [$id]);
            Database::run('DELETE FROM pelanggan WHERE id_pelanggan = ?', [$id]);
            $pdo->commit();
            return null;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            if ($ex->getCode() === '23000') {
                return 'Pelanggan ini tidak dapat dihapus karena memiliki riwayat pesanan.';
            }
            throw $ex;
        }
    }
}
