# Hasil Uji Silang oleh Anggota A (Koordinator & Backend Inti)

Anggota A menguji modul milik anggota lain: **Admin & Laporan** (dasbor, produk, pelanggan) dan **Etalase & Login**.
Pengujian dilakukan dari sudut pandang pengguna, tanpa mengubah kode milik anggota lain.

## Identitas pengujian
| Keterangan | Isi |
|---|---|
| Penguji | Anggota A – Wahyu Adi Pratama |
| Tanggal | 10/12/2026 |
| Versi yang diuji | Cabang `main`, commit `685bdb3` |
| Lingkungan | XAMPP 10.4.32-MariaDB, PHP 8.4.27, MariaDB v3.3.0, peramban Chrome |
| Kondisi data | Data awal: `01_schema_dan_data.sql` lalu `02_tambahan.sql` diimpor ulang sebelum pengujian. Tanggal acuan 13/11/2026 |

## Aturan status
| Status | Arti |
|---|---|
| **PASS** | Hasil yang tampil sama dengan kolom "Yang seharusnya" |
| **GAGAL** | Hasil berbeda. Wajib dijelaskan di kolom Catatan dan dilaporkan lewat Issue (lihat bagian Temuan) |
| **BELUM DIUJI** | Baris belum dijalankan. Tidak boleh tersisa saat berkas ini di-commit |

Akun uji: admin `admin@tokokita.test` / `admin123`; pelanggan `rina@mail.com` / `pelanggan123`.

## 1. Dasbor admin (`r=admin`) – modul Anggota B
| No | Halaman | Skenario | Yang seharusnya | Hasil | Catatan |
|---|---|---|---|---|---|
| D1 | `admin` | Login admin, lihat kartu ringkasan | Jumlah Pesanan 8 · Pendapatan Rp24,54 jt · Pelanggan 6 · Produk tak laku 1 | PASS | |
| D2 | `admin` | 5 Produk Terlaris (3c) | Buku Catatan A5 15 · Kaos Polos 9 · Mouse Nirkabel 4 · Laptop 14 inci 3 · Sepatu Lari 3 | PASS | |
| D3 | `admin` | Pelanggan prioritas (3d) | Rina Marlina Rp18.600.000 | PASS | |
| D4 | `admin` | Pendapatan per kategori, status selesai (3g) | Elektronik Rp18.750.000 · Fashion Rp1.775.000 · Alat Tulis Rp125.000 | PASS | |
| D5 | `admin` | Grafik pendapatan bulanan, tanpa pesanan batal (3h) | Jan 7,65 · Feb 0,98 · Mar 3,35 · Apr 0 · Mei 0 · Jun 1,07 · Jul 0 · Agu 0 · Sep 1,45 · Okt 7,60 · Nov 2,44 (juta Rp); Tabel 5 tampil di bawah grafik | PASS | |
| D6 | `admin` | Pelanggan belum pernah memesan (3i) | Dimas Ardian – dimas@mail.com | PASS | |
| D7 | `admin` | Filter periode: pilih bulan awal setelah bulan akhir (mis. Oktober–Maret) | Rentang dikoreksi, tidak error. Mengacu hasil uji B (lembar 6B): Oktober–Oktober, Rp7.600.000 | PASS | |
| D8 | `admin/ekspor-csv` | Klik Ekspor CSV untuk 2026 | Terunduh `laporan_tokokita_2026.csv`; jumlah pesanan 8, pendapatan Rp24.540.000; berkas terbuka di Excel | PASS | |
| D9 | `admin/ekspor-csv` | Ekspor CSV untuk tahun 2025 | Terunduh `laporan_tokokita_2025.csv`; jumlah pesanan 0, pendapatan Rp0 | PASS | |

## 2. Produk admin (`r=admin/produk`) – modul Anggota B
| No | Halaman | Skenario | Yang seharusnya | Hasil | Catatan |
|---|---|---|---|---|---|
| P1 | `admin/produk` | Buka daftar produk | Tas Ransel bertanda belum pernah dipesan (3e) | PASS | |
| P2 | `admin/produk/form` | Tambah produk dengan nama kosong | Ditolak, pesan galat jelas, produk tidak tersimpan | PASS | |
| P3 | `admin/produk/form` | Tambah produk dengan harga -5 | Ditolak, pesan galat jelas | PASS | |
| P4 | `admin/produk/form` | Tambah produk dengan harga atau stok sangat besar (mis. 99999999999) | Ditolak dengan pesan, **bukan** halaman galat HTTP 500 | PASS | |
| P5 | `admin/produk` | Hapus Laptop 14 inci (pernah dipesan) | Pesan ramah, produk tidak terhapus, tersedia opsi Nonaktifkan | PASS | |
| P6 | `admin/produk` | Nonaktifkan satu produk (mis. Headphone Bluetooth) | Hilang dari etalase (`katalog`), tetap tampil di daftar admin | PASS | |
| P7 | `admin/produk` | Aktifkan kembali produk dari P6 | Muncul kembali di etalase | PASS | |
| P8 | `admin/produk/form/{id}` | Ubah harga Laptop 14 inci, lalu buka pesanan #1007 | Harga Laptop di #1007 tetap Rp7.300.000 (harga historis) | PASS | |

## 3. Pelanggan admin (`r=admin/pelanggan`) – modul Anggota B
| No | Halaman | Skenario | Yang seharusnya | Hasil | Catatan |
|---|---|---|---|---|---|
| K1 | `admin/pelanggan&tab=prioritas` | Buka tab Prioritas | Rina Marlina Rp18.600.000 | PASS | |
| K2 | `admin/pelanggan&tab=kota` | Buka tab Sebaran kota | Jakarta 2; Bandung, Malang, Yogyakarta, Semarang masing-masing 1 | PASS | |
| K3 | `admin/pelanggan&tab=belum` | Buka tab Belum memesan | Dimas Ardian – dimas@mail.com | PASS | |
| K4 | `admin/pelanggan` | Hapus pelanggan yang punya pesanan (mis. Rina Marlina) | Pesan ramah, data tetap ada | PASS | |
| K5 | `admin/pelanggan/form` | Tambah pelanggan dengan nama kosong atau email tidak valid | Ditolak dengan pesan jelas | PASS | |

## 4. Etalase (`r=katalog`, `keranjang`, `pesanan-saya`) – modul Anggota C
| No | Halaman | Skenario | Yang seharusnya | Hasil | Catatan |
|---|---|---|---|---|---|
| E1 | `katalog` | Filter kategori Elektronik, harga 1.000.000–5.000.000 (3a) | 2 produk: Monitor 24 inci (Rp2.100.000), Headphone Bluetooth (Rp1.250.000) | PASS | |
| E2 | `katalog` | Cari `kaos` | Kaos Polos tampil | PASS | |
| E3 | `katalog` | Cari `' OR 1=1 --` | 0 produk, input diperlakukan sebagai teks, tidak ada galat | PASS | |
| E4 | `katalog` | Tambah ke keranjang dengan jumlah melebihi stok | Pesan "Stok [produk] hanya [n]." dan keranjang tidak berisi jumlah berlebih | PASS | |
| E5 | `keranjang` | Ubah jumlah lalu hapus satu item | Subtotal dan total berubah benar; pesan "Item dihapus dari keranjang." | PASS | |
| E6 | `checkout` | Buka checkout dengan keranjang kosong (setelah login) | Pesan "Keranjang masih kosong." dan kembali ke katalog | PASS | |
| E7 | `pesanan-saya` | Login sebagai Rina, buka Pesanan Saya | Hanya pesanan milik Rina yang tampil; pencarian dan paginasi berfungsi | PASS | |
| E8 | `katalog` | Buka di lebar layar ponsel (F12, mode perangkat, ±375 px) | Navbar, kartu produk, dan tabel keranjang tidak terpotong atau meluber | PASS | |

## 5. Login dan hak akses (`r=masuk`, `r=daftar`) – modul Anggota C
| No | Halaman | Skenario | Yang seharusnya | Hasil | Catatan |
|---|---|---|---|---|---|
| L1 | `masuk` | Login sebagai admin | Dialihkan ke dasbor `admin` | PASS | |
| L2 | `masuk` | Login sebagai pelanggan (`rina@mail.com`) | Dialihkan ke `katalog`; nama muncul di navbar | PASS | |
| L3 | `masuk` | Login dengan password salah | Pesan "Email atau password salah." | PASS | |
| L4 | `admin` | Buka dasbor tanpa login | Pesan "Silakan masuk terlebih dahulu." dan dialihkan ke `masuk` | PASS | |
| L5 | `admin` | Login sebagai pelanggan, lalu buka `admin` | Pesan "Anda tidak memiliki akses ke halaman tersebut." dan dikembalikan ke `katalog` | PASS | |
| L6 | `checkout` | Buka checkout saat belum login, lalu login | Diarahkan ke `masuk`; setelah login kembali ke `checkout` | PASS | |
| L7 | `daftar` | Daftar dengan password kurang dari 6 karakter | Pesan "Password minimal 6 karakter." | PASS | |
| L8 | `daftar` | Daftar dengan format email salah | Pesan "Format email tidak valid." | PASS | |
| L9 | `daftar` | Daftar dengan email yang sudah terdaftar (`rina@mail.com`) | Ditolak dengan pesan galat | PASS | |
| L10 | `daftar` | Daftar dengan data valid | Pesan "Pendaftaran berhasil. Silakan masuk." lalu bisa login | PASS | |
| L11 | `masuk` | Klik Keluar, lalu buka `admin` | Sesi berakhir; diminta masuk lagi | PASS | |

## Ringkasan
| Area | Jumlah skenario | PASS | GAGAL |
|---|---|---|---|
| Dasbor | 9 | 9 | 0 |
| Produk | 8 | 8 | 0 |
| Pelanggan | 5 | 5 | 0 |
| Etalase | 8 | 8 | 0 |
| Login | 11 | 11 | 0 |
| **Total** | **41** | **41** | **0** |

## Temuan
Isi hanya bila ada baris GAGAL. Perbaikan atas berkas milik anggota lain diserahkan kepada pemiliknya lewat Issue.

| No | Skenario | Pemilik modul | Issue GitHub | Status |
|---|---|---|---|---|
| – | Tidak ada temuan *(hapus baris ini bila ada temuan)* | – | – | – |
