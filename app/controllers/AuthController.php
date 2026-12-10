<?php
/** Login pelanggan/admin dengan email, pendaftaran pelanggan, keluar. */
final class AuthController
{
    public static function masuk(): void
    {
        if (pengguna()) { redirect(pengguna()['role'] === 'admin' ? 'admin' : 'katalog'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $email = mb_substr($email, 0, 50);   // sesuai panjang kolom users.email
            if (LoginThrottle::terkunci($email)) {
                flash('galat', 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . LoginThrottle::MENIT . ' menit.');
                redirect('masuk');
            }
            $u = UserModel::byEmail($email);
            if ($u === null || !password_verify((string) ($_POST['password'] ?? ''), $u['password_hash'])) {
                LoginThrottle::catat($email);
                flash('galat', 'Email atau password salah.');
                redirect('masuk');
            }
            LoginThrottle::bersihkan($email);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id_user' => $u['id_user'], 'email' => $u['email'], 'role' => $u['role'],
                                 'id_pelanggan' => $u['id_pelanggan'], 'nama' => $u['nama'] ?? 'Admin'];
            flash('sukses', 'Selamat datang, ' . $_SESSION['user']['nama'] . '.');
            if ($u['role'] === 'admin') { redirect('admin'); }
            $tujuan = $_SESSION['kembali'] ?? 'katalog'; unset($_SESSION['kembali']);
            redirect($tujuan === 'checkout' ? 'checkout' : 'katalog');
        }
        render('auth/masuk', [], 'etalase');
    }

    public static function daftar(): void
    {
        if (pengguna()) { redirect('katalog'); }
        $v = ['nama' => '', 'kota' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = ['nama' => trim((string) ($_POST['nama'] ?? '')), 'kota' => trim((string) ($_POST['kota'] ?? '')),
                  'email' => strtolower(trim((string) ($_POST['email'] ?? '')))];
            $pass = (string) ($_POST['password'] ?? '');
            $err = [];
            if ($v['nama'] === '' || mb_strlen($v['nama']) > 50)      { $err[] = 'Nama wajib diisi (maks. 50 karakter).'; }
            if (mb_strlen($v['kota']) > 30)                           { $err[] = 'Kota maksimal 30 karakter.'; }
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['email']) > 50) { $err[] = 'Format email tidak valid.'; }
            if (mb_strlen($pass) < 6)                                 { $err[] = 'Password minimal 6 karakter.'; }
            if (!$err && ($g = UserModel::daftarPelanggan($v['nama'], $v['kota'], $v['email'], $pass)) !== null) { $err[] = $g; }
            if (!$err) { flash('sukses', 'Pendaftaran berhasil. Silakan masuk.'); redirect('masuk'); }
            foreach ($err as $m) { flash('galat', $m); }
        }
        render('auth/daftar', ['v' => $v], 'etalase');
    }

    public static function keluar(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('sukses', 'Anda telah keluar.');
        redirect('katalog');
    }
}
