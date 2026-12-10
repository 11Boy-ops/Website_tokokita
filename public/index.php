<?php
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
foreach (['Database', 'helpers', 'Keranjang', 'LoginThrottle'] as $f) { require APP_PATH . "/core/$f.php"; }foreach (['Produk', 'Pelanggan', 'Pesanan', 'User', 'Laporan'] as $m) { require APP_PATH . "/models/{$m}Model.php"; }
foreach (['Etalase', 'Auth', 'Admin', 'Pesanan', 'Pelanggan', 'Produk'] as $c) { require APP_PATH . "/controllers/{$c}Controller.php"; }

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Jakarta');

// [metode, pola rute, controller, aksi]
$rute = [
    ['GET',  'katalog',                 'Etalase', 'katalog'],
    ['POST', 'keranjang/tambah',        'Etalase', 'tambah'],
    ['GET',  'keranjang',               'Etalase', 'keranjang'],
    ['POST', 'keranjang/ubah',          'Etalase', 'ubah'],
    ['POST', 'keranjang/hapus',         'Etalase', 'hapusItem'],
    ['GET',  'checkout',                'Etalase', 'checkoutForm'],
    ['POST', 'checkout',                'Etalase', 'checkoutProses'],
    ['GET',  'pesanan-saya',            'Etalase', 'pesananSaya'],
    ['GET',  'masuk',                   'Auth',    'masuk'],
    ['POST', 'masuk',                   'Auth',    'masuk'],
    ['GET',  'daftar',                  'Auth',    'daftar'],
    ['POST', 'daftar',                  'Auth',    'daftar'],
    ['POST', 'keluar',                  'Auth',    'keluar'],
    ['GET',  'admin',                   'Admin',   'dashboard'],

    // Fitur tambahan Minggu 2: Ekspor laporan CSV
    ['GET',  'admin/ekspor-csv',        'Admin',   'eksporCsv'],

    ['GET',  'admin/pesanan',           'Pesanan', 'index'],
    ['GET',  'admin/pesanan/(\d+)',     'Pesanan', 'detail'],
    ['POST', 'admin/pesanan/(\d+)/status', 'Pesanan', 'ubahStatus'],
    ['GET',  'admin/pelanggan',         'Pelanggan', 'index'],
    ['GET',  'admin/pelanggan/form',    'Pelanggan', 'form'],
    ['GET',  'admin/pelanggan/form/(C\d+)', 'Pelanggan', 'form'],
    ['POST', 'admin/pelanggan/simpan',  'Pelanggan', 'simpan'],
    ['POST', 'admin/pelanggan/hapus',   'Pelanggan', 'hapus'],
    ['GET',  'admin/produk',            'Produk',  'index'],
    ['GET',  'admin/produk/form',       'Produk',  'form'],
    ['GET',  'admin/produk/form/(P\d+)', 'Produk',  'form'],
    ['POST', 'admin/produk/simpan',     'Produk',  'simpan'],
    ['POST', 'admin/produk/hapus',      'Produk',  'hapus'],
    ['POST', 'admin/produk/toggle',     'Produk',  'toggle'],
];

$r = trim((string) ($_GET['r'] ?? 'katalog'), '/');
$metode = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';

try {
    foreach ($rute as [$m, $pola, $ctrl, $aksi]) {
        if ($m === $metode && preg_match('#^' . $pola . '$#', $r, $cocok)) {
            if ($metode === 'POST') { csrf_periksa(); }
            $arg = $cocok[1] ?? null;
            if ($ctrl === 'Pesanan' && $arg !== null) { $arg = (int) $arg; }
            $kelas = $ctrl . 'Controller';
            $arg === null ? $kelas::$aksi() : $kelas::$aksi($arg);
            exit;
        }
    }
    http_response_code(404);
    render('auth/404', [], 'etalase');
} catch (Throwable $ex) {
    error_log((string) $ex);
    http_response_code(500);
    echo 'Terjadi kesalahan pada server. Silakan coba lagi.';
}
