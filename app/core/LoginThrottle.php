<?php
/** Membatasi percobaan login yang gagal per email (dihitung di basis data, bukan di sesi). */
final class LoginThrottle
{
    public const MAKS  = 5;    // percobaan gagal yang diizinkan
    public const MENIT = 15;   // jendela waktu penghitungan

    public static function terkunci(string $email): bool
    {
        $r = Database::one(
            'SELECT COUNT(*) AS n FROM percobaan_login
             WHERE email = ? AND waktu > (NOW() - INTERVAL ' . (int) self::MENIT . ' MINUTE)',
            [$email]
        );
        return (int) $r['n'] >= self::MAKS;
    }

    public static function catat(string $email): void
    {
        Database::run(
            'INSERT INTO percobaan_login (email, ip) VALUES (?, ?)',
            [$email, substr((string) ($_SERVER['REMOTE_ADDR'] ?? '-'), 0, 45)]
        );
    }

    public static function bersihkan(string $email): void
    {
        Database::run('DELETE FROM percobaan_login WHERE email = ?', [$email]);
    }
}