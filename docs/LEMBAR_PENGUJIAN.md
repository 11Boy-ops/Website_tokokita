# Lampiran A – Lembar Pengujian TokoKita (Kasus 3)

Diuji pada **data awal** dan **tanggal acuan 13 November 2026** (impor `01` lalu `02` sebelum menguji). Alamat: `http://localhost/tokokita/public/index.php?r=...`
Kolom **Sesuai?** dan **Bukti** diisi saat pengujian (nomor gambar pada laporan).

| No | Soal | Halaman / Fitur | Hasil yang seharusnya tampil | Sesuai? | Bukti |
|---|---|---|---|---|---|
| 1 | 3a | Etalase `katalog` – kategori Elektronik, harga 1.000.000–5.000.000 | 2 produk: Monitor 24 inci (Rp2.100.000), Headphone Bluetooth (Rp1.250.000) | ☑ Ya ☐ Tidak | [Screenshot 3a](screenshots/3a_filter_kategori.png) |
| 2 | 3b | Admin `admin/pesanan` | 8 pesanan; total: 1001 Rp7.650.000 · 1002 Rp980.000 · 1003 Rp3.350.000 · 1004 Rp7.500.000 · 1005 Rp1.070.000 · 1006 Rp1.450.000 · 1007 Rp7.600.000 · 1008 Rp2.440.000 | ☑ Ya ☐ Tidak | [Screenshot 3b](screenshots/3b_admin_pesanan.png) |
| 3 | 3c | Dasbor – 5 Produk Terlaris | Buku Catatan A5 15 · Kaos Polos 9 · Mouse Nirkabel 4 · Laptop 14 inci 3 · Sepatu Lari 3 | ☑ Ya ☐ Tidak | [Screenshot 3c](screenshots/3c_3d_3g_3i_dashboard.jpeg) | 
| 4 | 3d | Dasbor / Pelanggan › Prioritas | Rina Marlina Rp18.600.000 | ☑ Ya ☐ Tidak | [Screenshot 3d](screenshots/3c_3d_3g_3i_dashboard.jpeg) |
| 5 | 3e | Dasbor (kartu "Produk tak laku") / Produk (penanda) | Tas Ransel (belum pernah dipesan); kartu bernilai 1 | ☑ Ya ☐ Tidak | [Screenshot Dasbor](screenshots/3e_5.4_ringkasan_dashboard.jpeg), [Screenshot Produk](screenshots/3e_produk_belum_dipesan.jpeg) |
| 6 | 3f | Pelanggan › Sebaran kota | Jakarta 2; Bandung, Malang, Yogyakarta, Semarang masing-masing 1 | ☑ Ya ☐ Tidak | [Screenshot 3f](screenshots/3f_sebaran_kota.jpeg) |
| 7 | 3g | Dasbor – Pendapatan per Kategori (selesai) | Elektronik Rp18.750.000 · Fashion Rp1.775.000 · Alat Tulis Rp125.000 | ☑ Ya ☐ Tidak | [Screenshot 3g](screenshots/3c_3d_3g_3i_dashboard.jpeg) |
| 8 | 3h | Dasbor – grafik pendapatan bulanan (tanpa batal) | Jan 7,65 · Feb 0,98 · Mar 3,35 · Apr 0 · Mei 0 · Jun 1,07 · Jul 0 · Agu 0 · Sep 1,45 · Okt 7,60 · Nov 2,44 (juta Rp); Tabel 5 tampil di bawah grafik | ☑ Ya ☐ Tidak | [Screenshot 3h](screenshots/3h_pendapatan_bulanan.jpeg) |
| 9 | 3i | Dasbor / Pelanggan › Belum pernah memesan | Dimas Ardian – dimas@mail.com | ☑ Ya ☐ Tidak | [Screenshot 3i](screenshots/3c_3d_3g_3i_dashboard.jpeg) |
| 10 | 3j | Admin `admin/pesanan` – centang "Hanya > 3 jenis produk"; detail #1002 | Hanya #1002 Yoga Pratama, 4 jenis; total Rp980.000 | ☑ Ya ☐ Tidak | Gbr. |
| 11 | 3b | Detail pesanan #1007 | Laptop memakai Rp7.300.000 (harga historis), bukan Rp7.500.000 | ☑ Ya ☐ Tidak | Gbr. |
| 12 | 5.4 | Dasbor – kartu ringkasan | Jumlah Pesanan 8 · Pendapatan Rp24,54 jt · Pelanggan 6 · Produk tak laku 1 | ☑ Ya ☐ Tidak | Gbr. |
| 13 | 5.5 | Checkout (login `rina@mail.com`): Mouse ×2 + Tas Ransel ×1 | Pesanan #1009 `diproses`; stok Mouse −2, Tas −1; harga_satuan = harga kini | ☑ Ya ☐ Tidak | [Sebelum](screenshots/A-uji13-1-sebelum.png), [Pesanan #1009](screenshots/A-uji13-2-pesanan-1009.png), [Sesudah](screenshots/A-uji13-3-sesudah.png) |
| 14 | 5.5 | Checkout dengan stok yang habis saat diproses | Pesan "stok tidak mencukupi"; **tidak ada** pesanan baru, stok tidak berubah (ROLLBACK) | ☑ Ya ☐ Tidak | [Sebelum](screenshots/A-uji14-1-sebelum.png), [Galat](screenshots/A-uji14-2-galat.png), [Sesudah](screenshots/A-uji14-3-sesudah.png) |
| 15 | 5.5 | Ubah status #1009: diproses → selesai | Ditolak (tidak sesuai diagram) | ☑ Ya ☐ Tidak | [Dropdown #1009](screenshots/A-uji15-dropdown-1009.png), [Ditolak](screenshots/A-uji15-ditolak.png) |
| 16 | 5.5 | Ubah status #1009: diproses → batal | Berhasil; stok produk kembali; status final | ☑ Ya ☐ Tidak | [Pembatalan](screenshots/A-uji16-1-batal.png), [Stok kembali](screenshots/A-uji16-2-stok-kembali.png) |
| 17 | 5.5 | Ubah status pesanan `dikirim` → batal | Ditolak (batal hanya dari `diproses`) | ☑ Ya ☐ Tidak | [Dropdown #1006](screenshots/A-uji17-dropdown-1006.png), [Bukti Uji Skenario 17 - Batal Pesanan](screenshots/A-uji17-batal-1006.png) |
| 10 | 3j | Admin `admin/pesanan` – centang "Hanya > 3 jenis produk"; detail #1002 | Hanya #1002 Yoga Pratama, 4 jenis; total Rp980.000 | ☑ Ya ☐ Tidak | [Screenshot 3j](screenshots/3j_pesanan_%231002.png) |
| 11 | 3b | Detail pesanan #1007 | Laptop memakai Rp7.300.000 (harga historis), bukan Rp7.500.000 | ☑ Ya ☐ Tidak | [Screenshot 3b](screenshots/3b_pesanan_%231007.png) |
| 12 | 5.4 | Dasbor – kartu ringkasan | Jumlah Pesanan 8 · Pendapatan Rp24,54 jt · Pelanggan 6 · Produk tak laku 1 | ☑ Ya ☐ Tidak | [Screenshot 5.4](screenshots/5.4_kartu_ringkasan.png) |
| 13 | 5.5 | Checkout (login `rina@mail.com`): Mouse ×2 + Tas Ransel ×1 | Pesanan #1009 `diproses`; stok Mouse −2, Tas −1; harga_satuan = harga kini | ☑ Ya ☐ Tidak | [Screenshot 5.5](screenshots/5.5_pesanan_berhasil.png), [Screenshot 5.5](screenshots/5.5_pesanan_diproses.png), [Screenshot 5.5](screenshots/5.5_stok_berkurang.png)  |
| 14 | 5.5 | Checkout dengan stok yang habis saat diproses | Pesan "stok tidak mencukupi"; **tidak ada** pesanan baru, stok tidak berubah (ROLLBACK) | ☑ Ya ☐ Tidak | [Screenshot 5.5](screenshots/5.5_stok_habis.png) |
| 15 | 5.5 | Ubah status #1009: diproses → selesai | Ditolak (tidak sesuai diagram) | ☑ Ya ☐ Tidak | [Screenshot 5.5](screenshots/5.5_ubah_status_selesai.png) |
| 16 | 5.5 | Ubah status #1009: diproses → batal | Berhasil; stok produk kembali; status final | ☑ Ya ☐ Tidak | [Screenshot 5.5](screenshots/5.5_status_batal.png), [Screenshot 5.5](screenshots/5.5_stok_kembali.png) |
| 17 | 5.5 | Ubah status pesanan `dikirim` → batal | Ditolak (batal hanya dari `diproses`) | ☑ Ya ☐ Tidak | [Screenshot 5.5](screenshots/5.5_ubah_status_batal.png) |
| 18 | 5.7 | Hapus produk Laptop 14 inci (pernah dipesan) | Pesan ramah; produk tidak terhapus; tersedia "Nonaktifkan" | ☑ Ya ☐ Tidak | Pengujian manual |
| 19 | 5.7 | Nonaktifkan produk | Produk hilang dari etalase, tetap ada di admin | ☑ Ya ☐ Tidak | Pengujian manual |
| 20 | 2.6 | Hapus pelanggan yang punya pesanan | Pesan ramah, data tetap | ☑ Ya ☐ Tidak | Pengujian manual |
| 21 | 2.6 | Tambah produk dengan harga -5 / nama kosong | Validasi server menolak dengan pesan jelas | ☑ Ya ☐ Tidak | [Screenshot](screenshots/21_validasi_produk.png) |
| 22 | 2.4 | Cari produk dengan `' OR 1=1 --` | 0 produk (input diperlakukan sebagai teks) | ☑ Ya ☐ Tidak | [Screenshot](screenshots/22_sql_injection.png) |
| 23 | 5.7 | Buka `admin` tanpa login / sebagai pelanggan | Dialihkan ke halaman masuk / ditolak | ☑ Ya ☐ Tidak | [Screenshot](screenshots/23_akses_admin.png) |
| 24 | 2.6 | Daftar pelanggan > 10 baris | Paginasi muncul (10 baris/halaman) | ☑ Ya ☐ Tidak | [Halaman 1](screenshots/24_paginasi_halaman1.png), [Halaman 2](screenshots/24_paginasi_halaman2.png) |

> Pengujian otomatis (opsional, `tests/uji_otomatis.py`) memverifikasi baris 1–12 dan 13–24 secara terprogram.
