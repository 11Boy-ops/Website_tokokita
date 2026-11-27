<?php
/** Akun login (tabel tambahan users). */
final class UserModel
{
    public static function byEmail(string $email): ?array
    {
        return Database::one(
            'SELECT u.id_user, u.email, u.password_hash, u.role, u.id_pelanggan, pl.nama
             FROM users u
             LEFT JOIN pelanggan pl ON u.id_pelanggan = pl.id_pelanggan
             WHERE u.email = ?',
            [$email]
        );
    }

    /** Pendaftaran pelanggan baru: pelanggan + akun dalam SATU transaksi. */
    public static function daftarPelanggan(string $nama, ?string $kota, string $email, string $password): ?string
    {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            $id = PelangganModel::idBaru();
            Database::run('INSERT INTO pelanggan (id_pelanggan, nama, kota, email) VALUES (?, ?, ?, ?)', [$id, $nama, $kota ?: null, $email]);
            Database::run("INSERT INTO users (email, password_hash, role, id_pelanggan) VALUES (?, ?, 'pelanggan', ?)",
                [$email, password_hash($password, PASSWORD_DEFAULT), $id]);
            $pdo->commit();
            return null;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            if ($ex->getCode() === '23000') { return 'Email sudah terdaftar. Silakan masuk.'; }
            throw $ex;
        }
    }
}
