<?php
/** Seluruh query yang berkaitan dengan tabel produk. */
final class ProdukModel
{
    public static function kategori(): array
    {
        return array_column(Database::all('SELECT DISTINCT kategori FROM produk ORDER BY kategori'), 'kategori');
    }

    /** Etalase: filter kategori & rentang harga. Produk nonaktif tidak ditampilkan. */
    public static function katalog(array $f): array
    {
        $w = ['n.id_produk IS NULL'];
        $p = [];
        if (($f['kategori'] ?? '') !== '') { $w[] = 'p.kategori = :kategori'; $p['kategori'] = $f['kategori']; }
        $min = $f['min'] ?? ''; $max = $f['max'] ?? '';
        if ($min !== '' && $max !== '')      { $w[] = 'p.harga BETWEEN :min AND :max'; $p['min'] = $min; $p['max'] = $max; }
        elseif ($min !== '')                 { $w[] = 'p.harga >= :min'; $p['min'] = $min; }
        elseif ($max !== '')                 { $w[] = 'p.harga <= :max'; $p['max'] = $max; }
        if (($f['q'] ?? '') !== '')          { $w[] = 'p.nama_produk LIKE :q'; $p['q'] = '%' . $f['q'] . '%'; }
        $urut = ['termurah' => 'p.harga ASC', 'termahal' => 'p.harga DESC', 'nama' => 'p.nama_produk ASC'][$f['urut'] ?? ''] ?? 'p.harga ASC';

        $sql = "-- Soal 3a: produk per kategori dengan rentang harga (BETWEEN ... AND)
                SELECT p.id_produk, p.nama_produk, p.kategori, p.harga, p.stok
                FROM produk p
                LEFT JOIN produk_nonaktif n ON p.id_produk = n.id_produk
                WHERE " . implode(' AND ', $w) . "
                ORDER BY $urut";
        return Database::all($sql, $p);
    }

    /** Daftar produk berdasarkan sekumpulan id (keranjang). */
    public static function byIds(array $ids): array
    {
        if (!$ids) { return []; }
        $in = implode(',', array_fill(0, count($ids), '?'));
        return Database::all(
            "SELECT p.id_produk, p.nama_produk, p.kategori, p.harga, p.stok, (n.id_produk IS NOT NULL) AS nonaktif
             FROM produk p
             LEFT JOIN produk_nonaktif n ON p.id_produk = n.id_produk
             WHERE p.id_produk IN ($in)
             ORDER BY p.nama_produk",
            array_values($ids)
        );
    }

    public static function find(string $id): ?array
    {
        return Database::one('SELECT * FROM produk WHERE id_produk = ?', [$id]);
    }

    /** Admin: daftar produk + penanda "belum pernah dipesan" (LEFT JOIN + COUNT). */
    public static function daftarAdmin(string $q = '', bool $hanyaTakLaku = false): array
    {
        $sql = "-- Soal 3e: penanda produk yang belum pernah dipesan (jumlah_dipesan = 0)
                SELECT p.id_produk, p.nama_produk, p.kategori, p.harga, p.stok,
                       COUNT(d.id_pesanan) AS jumlah_dipesan,
                       (n.id_produk IS NOT NULL) AS nonaktif
                FROM produk p
                LEFT JOIN detail_pesanan d ON p.id_produk = d.id_produk
                LEFT JOIN produk_nonaktif n ON p.id_produk = n.id_produk
                WHERE (p.nama_produk LIKE :q1 OR p.kategori LIKE :q2)
                GROUP BY p.id_produk, p.nama_produk, p.kategori, p.harga, p.stok, n.id_produk"
             . ($hanyaTakLaku ? "\n HAVING COUNT(d.id_pesanan) = 0" : '')
             . "\n ORDER BY p.id_produk";
        $like = '%' . $q . '%';
        return Database::all($sql, ['q1' => $like, 'q2' => $like]);
    }

    /** Dasbor: nama produk yang tidak pernah dipesan. */
    public static function tidakPernahDipesan(): array
    {
        return Database::all(
            "-- Soal 3e: produk yang tidak pernah dipesan (LEFT JOIN + IS NULL)
             SELECT p.nama_produk
             FROM produk p
             LEFT JOIN detail_pesanan d ON p.id_produk = d.id_produk
             WHERE d.id_produk IS NULL"
        );
    }

    public static function idBaru(): string
    {
        $r = Database::one('SELECT MAX(id_produk) AS m FROM produk');
        return 'P' . str_pad((string) ((int) substr((string) ($r['m'] ?? 'P00'), 1) + 1), 2, '0', STR_PAD_LEFT);
    }

    public static function simpan(?string $id, array $d): void
    {
        if ($id === null) {
            Database::run('INSERT INTO produk (id_produk, nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)',
                [self::idBaru(), $d['nama_produk'], $d['kategori'], $d['harga'], $d['stok']]);
        } else {
            Database::run('UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ? WHERE id_produk = ?',
                [$d['nama_produk'], $d['kategori'], $d['harga'], $d['stok'], $id]);
        }
    }

    /** Mengembalikan pesan galat ramah bila produk sudah punya riwayat pesanan. */
    public static function hapus(string $id): ?string
    {
        try {
            Database::run('DELETE FROM produk WHERE id_produk = ?', [$id]);
            return null;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                return 'Produk ini tidak dapat dihapus karena sudah pernah dipesan. Gunakan opsi Nonaktifkan.';
            }
            throw $ex;
        }
    }

    public static function toggleNonaktif(string $id): bool
    {
        if (Database::run('DELETE FROM produk_nonaktif WHERE id_produk = ?', [$id]) === 1) { return false; } // diaktifkan
        Database::run('INSERT INTO produk_nonaktif (id_produk) VALUES (?)', [$id]);
        return true; // dinonaktifkan
    }
}
