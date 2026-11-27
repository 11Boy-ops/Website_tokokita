<?php
// Konfigurasi TokoKita. Kredensial sungguhan disimpan di config/config.local.php (di-.gitignore).
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

$cfg = [
    'db_host' => '127.0.0.1',
    'db_name' => 'db_tokodaring',
    'db_user' => 'root',      // bawaan XAMPP
    'db_pass' => '',          // bawaan XAMPP (kosong)
    'mode'    => 'demo',      // 'demo' => TANGGAL_ACUAN tetap, 'produksi' => CURDATE()
];
if (is_file(__DIR__ . '/config.local.php')) {
    $cfg = array_merge($cfg, require __DIR__ . '/config.local.php');
}
// Variabel lingkungan (opsional) menimpa konfigurasi di atas.
foreach (['db_host' => 'DB_HOST', 'db_name' => 'DB_NAME', 'db_user' => 'DB_USER', 'db_pass' => 'DB_PASS', 'mode' => 'APP_MODE'] as $k => $env) {
    if (getenv($env) !== false) { $cfg[$k] = getenv($env); }
}

define('DB_HOST', $cfg['db_host']);
define('DB_NAME', $cfg['db_name']);
define('DB_USER', $cfg['db_user']);
define('DB_PASS', $cfg['db_pass']);
define('MODE_DEMO', $cfg['mode'] === 'demo');

// Tanggal acuan (aturan 2.4 butir 5): demo = 13 Nov 2026, produksi = tanggal hari ini.
define('TANGGAL_ACUAN', MODE_DEMO ? '2026-11-13' : date('Y-m-d'));
define('TAHUN_ACUAN', (int) substr(TANGGAL_ACUAN, 0, 4));
define('AMBANG_PRIORITAS', 10000000);   // Soal 3d: belanja > Rp10 juta
define('PER_HALAMAN', 10);              // paginasi untuk tabel > 10 baris
