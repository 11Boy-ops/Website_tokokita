# Lampiran A – Lembar Pengujian TokoKita (Kasus 3)

Diuji pada **data awal** dan **tanggal acuan 13 November 2026** (impor `01` lalu `02` sebelum menguji). Alamat: `http://localhost/tokokita/public/index.php?r=...`
Kolom **Sesuai?** dan **Bukti** diisi saat pengujian (nomor gambar pada laporan).

| No | Soal | Halaman / Fitur | Hasil yang seharusnya tampil | Sesuai? | Bukti |
|---|---|---|---|---|---|
| 1 | 3a | Etalase `katalog` – kategori Elektronik, harga 1.000.000–5.000.000 | 2 produk: Monitor 24 inci (Rp2.100.000), Headphone Bluetooth (Rp1.250.000) | ☑ Ya ☐ Tidak | Gbr. |
| 2 | 3b | Admin `admin/pesanan` | 8 pesanan; total: 1001 Rp7.650.000 · 1002 Rp980.000 · 1003 Rp3.350.000 · 1004 Rp7.500.000 · 1005 Rp1.070.000 · 1006 Rp1.450.000 · 1007 Rp7.600.000 · 1008 Rp2.440.000 | ☑ Ya ☐ Tidak | Gbr. |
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
| 13 | 5.5 | Checkout (login `rina@mail.com`): Mouse ×2 + Tas Ransel ×1 | Pesanan #1009 `diproses`; stok Mouse −2, Tas −1; harga_satuan = harga kini | ☐ Ya ☐ Tidak | Gbr. |
| 14 | 5.5 | Checkout dengan stok yang habis saat diproses | Pesan "stok tidak mencukupi"; **tidak ada** pesanan baru, stok tidak berubah (ROLLBACK) | ☐ Ya ☐ Tidak | Gbr. |
| 15 | 5.5 | Ubah status #1009: diproses → selesai | Ditolak (tidak sesuai diagram) | ☐ Ya ☐ Tidak | Gbr. |
| 16 | 5.5 | Ubah status #1009: diproses → batal | Berhasil; stok produk kembali; status final | ☐ Ya ☐ Tidak | Gbr. |
| 17 | 5.5 | Ubah status pesanan `dikirim` → batal | Ditolak (batal hanya dari `diproses`) | ☐ Ya ☐ Tidak | Gbr. |
| 18 | 5.7 | Hapus produk Laptop 14 inci (pernah dipesan) | Pesan ramah; produk tidak terhapus; tersedia "Nonaktifkan" | ☑ Ya ☐ Tidak | Pengujian manual |
| 19 | 5.7 | Nonaktifkan produk | Produk hilang dari etalase, tetap ada di admin | ☑ Ya ☐ Tidak | Pengujian manual |
| 20 | 2.6 | Hapus pelanggan yang punya pesanan | Pesan ramah, data tetap | ☑ Ya ☐ Tidak | Pengujian manual |
| 21 | 2.6 | Tambah produk dengan harga -5 / nama kosong | Validasi server menolak dengan pesan jelas | ☑ Ya ☐ Tidak | [Screenshot](screenshots/21_validasi_produk.png) |
| 22 | 2.4 | Cari produk dengan `' OR 1=1 --` | 0 produk (input diperlakukan sebagai teks) | ☑ Ya ☐ Tidak | [Screenshot](screenshots/22_sql_injection.png) |
| 23 | 5.7 | Buka `admin` tanpa login / sebagai pelanggan | Dialihkan ke halaman masuk / ditolak | ☑ Ya ☐ Tidak | [Screenshot](screenshots/23_akses_admin.png) |
| 24 | 2.6 | Daftar pelanggan > 10 baris | Paginasi muncul (10 baris/halaman) | ☑ Ya ☐ Tidak | [Halaman 1](screenshots/24_paginasi_halaman1.png), [Halaman 2](screenshots/24_paginasi_halaman2.png) |

> Pengujian otomatis (opsional, `tests/uji_otomatis.py`) memverifikasi baris 1–12 dan 13–24 secara terprogram.

---

## Pengujian Fitur Tambahan Minggu 2 - Ekspor CSV

### Identitas Pengujian

- Penguji: Airin
- Divisi: Admin & Laporan
- Tanggal pengujian: 5 Desember 2026
- Fitur: Ekspor laporan dashboard ke CSV
- Commit: feat(dasbor): ekspor laporan ke CSV

### Tujuan Pengujian

Memastikan fitur ekspor CSV dapat menghasilkan laporan
penjualan berdasarkan tahun yang dipilih, menampilkan
data yang konsisten dengan dashboard, serta menghasilkan
file yang dapat dibuka menggunakan Microsoft Excel.

### Hasil Pengujian

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Klik tombol Ekspor CSV | File CSV berhasil diunduh | File berhasil diunduh | PASS |
| 2 | Ekspor laporan tahun 2026 | Nama file sesuai tahun terpilih | laporan_tokokita_2026.csv | PASS |
| 3 | Validasi jumlah pesanan 2026 | 8 pesanan | 8 pesanan | PASS |
| 4 | Validasi pendapatan 2026 | Rp24.540.000 | Rp24.540.000 | PASS |
| 5 | Validasi jumlah pelanggan | 6 pelanggan | 6 pelanggan | PASS |
| 6 | Validasi produk tak laku | 1 produk | 1 produk, Tas Ransel | PASS |
| 7 | Validasi lima produk terlaris | Data sesuai dashboard | Lima produk tampil sesuai dashboard | PASS |
| 8 | Validasi pelanggan prioritas 2026 | Rina Marlina, Rp18.600.000 | Data sesuai | PASS |
| 9 | Validasi pendapatan per kategori | Data sesuai dashboard | Elektronik, Fashion, dan Alat Tulis sesuai | PASS |
| 10 | Validasi pendapatan bulanan 2026 | Data Januari-November tampil | Data bulanan tampil | PASS |
| 11 | Validasi pelanggan belum pernah memesan | Dimas Ardian | Dimas Ardian tampil | PASS |
| 12 | Ekspor laporan tahun 2025 | Nama file sesuai tahun terpilih | laporan_tokokita_2025.csv | PASS |
| 13 | Validasi jumlah pesanan 2025 | 0 pesanan | 0 pesanan | PASS |
| 14 | Validasi pendapatan 2025 | Rp0 | Rp0 | PASS |
| 15 | Validasi pendapatan bulanan 2025 | Januari-Desember bernilai 0 | Seluruh bulan bernilai 0 | PASS |
| 16 | Validasi pelanggan prioritas 2025 | Tidak ada pelanggan prioritas | Data pelanggan prioritas kosong | PASS |
| 17 | Validasi laporan seluruh periode | Data tidak berubah saat tahun diganti | Data tetap konsisten | PASS |
| 18 | Validasi format CSV | Data terbaca dalam kolom terpisah | Data terbaca dengan baik di Excel | PASS |
| 19 | Validasi judul laporan | Tidak terdapat karakter asing | Judul laporan tampil dengan benar | PASS |

### Bukti Pengujian Tahun 2026

#### Ringkasan Dashboard dan Produk Terlaris

![Ekspor CSV 2026 Bagian 1](screenshots/minggu2_ekspor_csv_2026_1.png)

#### Produk Belum Dipesan dan Pendapatan

![Ekspor CSV 2026 Bagian 2](screenshots/minggu2_ekspor_csv_2026_2.png)

#### Pendapatan Bulanan dan Pelanggan Belum Memesan

![Ekspor CSV 2026 Bagian 3](screenshots/minggu2_ekspor_csv_2026_3.png)

### Bukti Pengujian Tahun 2025

#### Ringkasan Dashboard dan Produk Terlaris

![Ekspor CSV 2025 Bagian 1](screenshots/minggu2_ekspor_csv_2025_1.png)

#### Produk Belum Dipesan dan Pendapatan

![Ekspor CSV 2025 Bagian 2](screenshots/minggu2_ekspor_csv_2025_2.png)

#### Pendapatan Bulanan dan Pelanggan Belum Memesan

![Ekspor CSV 2025 Bagian 3](screenshots/minggu2_ekspor_csv_2025_3.png)

### Perbaikan yang Dilakukan

- Menambahkan fungsi ekspor CSV pada AdminController.
- Menambahkan rute ekspor CSV pada public/index.php.
- Menambahkan tombol Ekspor CSV pada dashboard admin.
- Menyesuaikan nama file berdasarkan tahun terpilih.
- Memperbaiki pemisah kolom pada file CSV.
- Memperbaiki masalah karakter asing pada judul laporan.
- Menambahkan mekanisme pencegahan CSV formula injection.
- Membatasi akses ekspor CSV hanya untuk admin.

### Kesimpulan

Berdasarkan hasil pengujian tahun 2025 dan 2026, fitur
ekspor CSV berhasil menghasilkan laporan sesuai tahun
yang dipilih.

Data ringkasan dashboard, produk terlaris, pelanggan
prioritas, produk belum pernah dipesan, pendapatan per
kategori, pendapatan bulanan, dan pelanggan belum pernah
memesan berhasil ditampilkan dalam file CSV.

File CSV dapat diunduh dan dibuka menggunakan Microsoft
Excel dengan pemisahan kolom yang benar.

Seluruh 19 skenario pengujian fungsional di atas
dinyatakan PASS berdasarkan hasil pengujian yang tersedia.

Pengujian khusus keamanan akses ekspor dan CSV formula
injection belum didokumentasikan secara terpisah.

Status fitur: Berhasil secara fungsional.


---

## Pengujian Fitur Tambahan Minggu 2 - Filter Periode Pendapatan Bulanan

### Identitas Pengujian

- Penguji: Airin (Admin & Laporan)
- Tanggal pengujian: 5 Desember 2026
- Branch: `airin/admin-laporan`
- Fitur: Filter periode pada pendapatan bulanan
- Modul: Dashboard Admin (Soal 3h)
- Metode: Black Box Testing

### Tujuan Pengujian

1. Memastikan admin dapat memilih tahun dan rentang bulan.
2. Memastikan grafik pendapatan mengikuti periode terpilih.
3. Memastikan total pendapatan periode dihitung dengan benar.
4. Memastikan bulan tanpa transaksi tetap bernilai nol.
5. Memastikan validasi periode berjalan pada frontend dan backend.
6. Memastikan tombol Reset berfungsi.
7. Memastikan ekspor CSV mengikuti periode terpilih.
8. Memastikan penambahan fitur tidak mengganggu laporan lainnya.

### File yang Dikembangkan

- `app/models/LaporanModel.php`
- `app/controllers/AdminController.php`
- `app/views/admin/dashboard.php`

### Implementasi Fitur

- Menambahkan parameter bulan awal dan bulan akhir.
- Menggunakan MONTH() BETWEEN pada query pendapatan bulanan.
- Mempertahankan penggunaan prepared statement.
- Mempertahankan ketentuan status pesanan pada Tabel 5.
- Pesanan berstatus batal tidak dihitung dalam pendapatan bulanan.
- Menampilkan bulan tanpa transaksi dengan nilai nol.
- Menambahkan dropdown Dari Bulan dan Sampai Bulan.
- Menambahkan tombol Terapkan dan Reset.
- Menampilkan total pendapatan sesuai periode.
- Mengintegrasikan filter periode dengan ekspor CSV.
- Membatasi bulan tahun acuan sampai November 2026.

### Hasil Pengujian

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Tampilan default tahun 2026 | Januari-November, Rp24.540.000 | Sesuai | PASS |
| 2 | Filter Januari-Juni 2026 | Enam bulan, Rp13.050.000 | Sesuai | PASS |
| 3 | Filter September-November 2026 | Tiga bulan, Rp11.490.000 | Sesuai | PASS |
| 4 | Filter Oktober-Oktober 2026 | Satu bulan, Rp7.600.000 | Sesuai | PASS |
| 5 | Filter April-Mei 2026 | Dua bulan, Rp0 | Sesuai | PASS |
| 6A | Validasi frontend | Bulan akhir sebelum bulan awal dinonaktifkan | Sesuai | PASS |
| 6B | Validasi backend | Rentang Oktober-Maret dikoreksi menjadi Oktober-Oktober | Tampilan Oktober-Oktober, Rp7.600.000 | PASS* |
| 7 | Tombol Reset | Kembali ke Januari-November 2026, Rp24.540.000 | Sesuai | PASS |
| 8 | Filter tahun 2025 | Januari-Desember, Rp0 | Sesuai | PASS |
| 9 | Ekspor CSV September-November | Tiga bulan, total Rp11.490.000 | Sesuai | PASS |
| 10 | Pengujian regresi laporan lainnya | Data laporan lain tidak berubah | Sesuai | PASS |

*Catatan pengujian 6B: hasil tampilan sesuai dengan koreksi
rentang bulan yang diharapkan. Screenshot yang memperlihatkan
parameter URL diperlukan untuk memperkuat bukti pengujian backend.

### Detail Pendapatan Bulanan Tahun 2026

| Bulan | Pendapatan (Rp) |
|---|---:|
| Januari | 7.650.000 |
| Februari | 980.000 |
| Maret | 3.350.000 |
| April | 0 |
| Mei | 0 |
| Juni | 1.070.000 |
| Juli | 0 |
| Agustus | 0 |
| September | 1.450.000 |
| Oktober | 7.600.000 |
| November | 2.440.000 |
| **Total** | **24.540.000** |

### Verifikasi Ekspor CSV

Periode pengujian: September-November 2026.

| Bulan | Pendapatan (Rp) |
|---|---:|
| September | 1.450.000 |
| Oktober | 7.600.000 |
| November | 2.440.000 |
| **Total Pendapatan Periode** | **11.490.000** |

File CSV berhasil diunduh dan dibuka menggunakan Microsoft Excel
dengan pemisahan kolom yang benar.

Ringkasan pendapatan tahunan pada CSV tetap sebesar Rp24.540.000.
Filter periode hanya memengaruhi bagian pendapatan bulanan (3h).

### Pengujian Regresi

Pengujian dilakukan untuk memastikan penambahan filter periode
tidak mengganggu fungsi laporan yang telah dikembangkan sebelumnya.

| Komponen | Hasil Aktual | Status |
|---|---|---|
| Jumlah pesanan tahun 2026 | 8 pesanan | PASS |
| Pendapatan tahunan tanpa batal | Rp24.540.000 | PASS |
| Jumlah pelanggan | 6 pelanggan | PASS |
| Produk tak laku (3e) | 1 produk - Tas Ransel | PASS |
| Produk terlaris (3c) | 5 produk dengan urutan dan jumlah sesuai | PASS |
| Pelanggan prioritas (3d) | Rina Marlina - Rp18.600.000 | PASS |
| Pendapatan kategori Elektronik (3g) | Rp18.750.000 | PASS |
| Pendapatan kategori Fashion (3g) | Rp1.775.000 | PASS |
| Pendapatan kategori Alat Tulis (3g) | Rp125.000 | PASS |
| Pendapatan periode (3h) | Rp11.490.000 | PASS |
| Pelanggan belum memesan (3i) | Dimas Ardian | PASS |
| Definisi status Tabel 5 | Tidak berubah | PASS |
| Ringkasan tahunan pada CSV | Rp24.540.000 | PASS |

### Bukti Pengujian

Seluruh bukti screenshot disimpan pada folder `docs/screenshots/`.

- [Validasi frontend](screenshots/minggu2_filter_periode_validasi_frontend.jpeg)
- [Validasi backend](screenshots/minggu2_filter_periode_validasi_backend.png)
- [Pengujian tombol Reset](screenshots/minggu2_filter_periode_reset_2026.png)
- [Filter tahun 2025](screenshots/minggu2_filter_periode_tahun_2025.png)
- [Ekspor CSV sesuai periode](screenshots/minggu2_filter_periode_ekspor_csv_2026.png)
- [Pengujian regresi dashboard bagian atas](screenshots/minggu2_filter_periode_regresi_1.png)
- [Pengujian regresi grafik dan definisi status](screenshots/minggu2_filter_periode_regresi_2.png)
- [Pengujian regresi laporan lainnya](screenshots/minggu2_filter_periode_regresi_3.png)
- [Verifikasi ringkasan tahunan CSV](screenshots/minggu2_filter_periode_ekspor_csv_ringkasan.png)

### Kesimpulan

Fitur filter periode pada pendapatan bulanan berhasil
diimplementasikan secara fungsional.

Admin dapat memilih tahun, bulan awal, dan bulan akhir.
Grafik serta total pendapatan menyesuaikan periode terpilih.

Bulan tanpa transaksi tetap ditampilkan dengan nilai nol.
Tombol Reset dapat mengembalikan periode ke kondisi awal.

Ekspor CSV berhasil mengikuti filter pendapatan bulanan
tanpa mengubah ringkasan tahunan.

Hasil pengujian regresi menunjukkan bahwa laporan lain
pada dashboard tetap menampilkan data yang sesuai.

Seluruh 10 kelompok skenario pengujian menunjukkan hasil
yang sesuai, dengan catatan kelengkapan bukti pada pengujian 6B.

Status fitur: Berhasil secara fungsional.
 