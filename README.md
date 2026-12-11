# TokoKita – Etalase Belanja Daring & Panel Admin

Mini Proyek **Basis Data Lanjut** (Ganjil 2026/2027) – **Kasus 3: TokoKita – Toko Daring** (`db_tokodaring`).
Aplikasi web PHP native + MySQL/MariaDB dengan arsitektur tiga lapis (Klien → Aplikasi Web → Basis Data).
Seluruh query laporan ditulis sebagai **SQL eksplisit tanpa subquery**, diberi komentar kode soal (`-- Soal 3a` dst.) di folder `app/models/`.

## Prasyarat
- XAMPP (PHP ≥ 8.0 dengan `pdo_mysql`, Apache, MySQL/MariaDB) atau PHP + MySQL setara.

## Instalasi dari nol (XAMPP)
1. Salin folder `tokokita` ke `C:\xampp\htdocs\tokokita`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin → tab **Import** → impor berurutan:
   1. `database/01_schema_dan_data.sql` (skrip dari dokumen latihan, struktur tabel inti tidak diubah)
   2. `database/02_tambahan.sql` (tabel `users` & `produk_nonaktif` + akun demo)

   *(atau lewat terminal: `mysql -u root < database/01_schema_dan_data.sql` lalu `mysql -u root < database/02_tambahan.sql`)*
4. Konfigurasi bawaan XAMPP (`root`, tanpa password) sudah berfungsi. Jika berbeda, salin `config/config.local.example.php` menjadi `config/config.local.php` lalu isi (**file ini tidak boleh di-commit**).
5. Buka **http://localhost/tokokita/** (otomatis menuju `public/`).

## Akun demo
| Peran | Email | Password |
|---|---|---|
| Admin (pemilik toko) | `admin@tokokita.test` | `admin123` |
| Pelanggan | `rina@mail.com` (juga yoga/lina/bayu/tika/dimas@mail.com) | `pelanggan123` |

Pelanggan baru dapat mendaftar di halaman **Daftar**. Ganti password demo sebelum dipakai sungguhan.

## Mode demo & tanggal acuan
`config/config.php` menyediakan konstanta `TANGGAL_ACUAN`. Mode **demo** (bawaan) = `2026-11-13`; mode `produksi` memakai `CURDATE()`
(atur `'mode' => 'produksi'` di `config.local.php`). Pesanan baru bertanggal `TANGGAL_ACUAN`.

> **Penting untuk demo/screenshot:** hasil halaman bertanda soal identik dengan dokumen latihan **hanya pada data awal**.
> Setelah mencoba checkout/ubah status, impor ulang `01` lalu `02` untuk mengembalikan data awal.

## Peta halaman ↔ soal ↔ kode
| Soal | Halaman (`index.php?r=...`) | Fungsi model |
|---|---|---|
| 3a | `katalog` (filter kategori & harga) | `ProdukModel::katalog` |
| 3b | `admin/pesanan`, `admin/pesanan/{id}` | `PesananModel::daftar`, `::ringkas` |
| 3c | `admin` (5 produk terlaris) | `LaporanModel::terlaris` |
| 3d | `admin`, `admin/pelanggan&tab=prioritas` | `PelangganModel::prioritas` |
| 3e | `admin`, `admin/produk` (penanda & filter) | `ProdukModel::tidakPernahDipesan`, `::daftarAdmin` |
| 3f | `admin/pelanggan&tab=kota` | `PelangganModel::perKota` |
| 3g | `admin` (pendapatan per kategori, status selesai) | `LaporanModel::pendapatanKategori` |
| 3h | `admin` (grafik bulanan, tanpa batal) | `LaporanModel::pendapatanBulanan` |
| 3i | `admin`, `admin/pelanggan&tab=belum` | `PelangganModel::belumPernahMemesan` |
| 3j | `admin/pesanan&min_jenis=3`, detail pesanan | `PesananModel::daftar`, `::ringkas` |

Halaman lain: `keranjang`, `checkout`, `pesanan-saya`, `masuk`, `daftar`, `admin/pelanggan`, `admin/produk` (CRUD).

## Aturan bisnis yang diterapkan (bab 5.5 & 5.7)
- **Checkout = satu transaksi**: `INSERT pesanan → INSERT detail (harga_satuan = harga kini) → UPDATE stok → COMMIT`; gagal → `ROLLBACK` + pesan galat (`PesananModel::buat`).
- **Siklus status**: `diproses → dikirim → selesai` dan `diproses → batal`. Status `selesai`/`batal` final. Pembatalan **mengembalikan stok** (UPDATE … JOIN) dalam satu transaksi.
- **Harga historis**: nilai pesanan & pendapatan selalu memakai `detail_pesanan.harga_satuan`, bukan `produk.harga`.
- **Produk yang pernah dipesan tidak dapat dihapus** (pesan ramah); tersedia opsi **Nonaktifkan** (tabel `produk_nonaktif`, struktur `produk` tidak diubah).
- **Login pelanggan** dengan email + password (hash bcrypt); admin memakai halaman masuk yang sama.
- Definisi status per laporan (Tabel 5) ditampilkan di bawah grafik dasbor.
- **Riwayat status**: setiap perubahan status pesanan dicatat di tabel `log_status_pesanan` (waktu, status lama dan baru, pengubah) dan ditampilkan pada halaman detail pesanan.
- **Pembatasan login**: 5 percobaan gagal dalam 15 menit mengunci login untuk email tersebut (tabel `percobaan_login`).

## Keamanan
Prepared statement native (PDO, `EMULATE_PREPARES=false`) di semua query • `password_hash`/`password_verify` • token CSRF pada semua POST •
`htmlspecialchars` pada semua keluaran • `session_regenerate_id` saat login • kredensial DB tidak ada di repositori (`config.local.php` di-.gitignore) •
folder `app/` & `config/` dilindungi `.htaccess`.

## Struktur folder
```
tokokita/
├─ index.php                    pengalihan ke public/
├─ .gitignore                   mengabaikan config/config.local.php dll.
├─ README.md                    cara instalasi dan menjalankan
├─ database/
│  ├─ 01_schema_dan_data.sql    skrip dari dokumen latihan (struktur inti tidak diubah)
│  └─ 02_tambahan.sql           4 tabel tambahan (users, produk_nonaktif,
│                               log_status_pesanan, percobaan_login) + akun demo
├─ config/
│  ├─ config.php                koneksi DB dan TANGGAL_ACUAN
│  ├─ config.local.example.php  contoh kredensial (salin menjadi config.local.php;
│  │                            file config.local.php tidak di-commit)
│  └─ .htaccess                 memblokir akses langsung lewat web
├─ app/
│  ├─ .htaccess                 memblokir akses langsung lewat web
│  ├─ core/                     Database, helpers, Keranjang, LoginThrottle
│  ├─ models/                   seluruh query SQL (berkomentar kode soal)
│  ├─ controllers/              logika halaman
│  └─ views/                    templat halaman (etalase, auth, admin)
├─ public/                      index.php (router), css/style.css, js/app.js
├─ tests/
│  └─ uji_otomatis.py           uji otomatis (opsional)
└─ docs/
   ├─ PEMBAGIAN_TUGAS.md        panduan kelompok
   ├─ LEMBAR_PENGUJIAN.md       lembar pengujian
   ├─ SARAN_LAPORAN.md
   ├─ CATATAN_TRANSAKSI.md
   ├─ hasil_uji_silang_A.md
   └─ screenshots/              bukti pengujian
```

## Batasan yang disadari
- `pesanan.id_pesanan` bukan AUTO_INCREMENT (struktur inti tidak boleh diubah), sehingga nomor baru = `MAX + 1` dalam transaksi dengan kunci baris.
- ID `P..`/`C..` berformat 2 digit mengikuti `CHAR(3)` (maks. 99 produk/pelanggan).
- Paginasi dilakukan di sisi aplikasi (data kecil); untuk data besar gunakan `LIMIT/OFFSET` di SQL.
- Grafik memakai Chart.js dari CDN; bila offline, tampil batang cadangan.
