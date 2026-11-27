# Panduan Kelompok – Mini Proyek TokoKita (Kasus 3)

Kelompok 8 · 3 anggota · durasi 2 minggu · basis: aturan **bab 2** dokumen penugasan.

## 0. Pegangan utama (baca dulu)
1. **Kode awal sudah tersedia sebagai kerangka kerja.** Nilai tidak hanya dari aplikasi jalan, tetapi dari **kemampuan menjelaskan query di balik tiap fitur** (rubrik Presentasi 10%) dan **riwayat commit per anggota** (bab 2.1). Karena itu setiap anggota harus *memiliki* satu modul: membacanya sampai paham, mengujinya, memperbaiki/menyempurnakannya, dan **meng-commit pekerjaannya sendiri**.
2. **Jangan satu orang meng-commit semuanya.** Minimal 1 commit/anggota/minggu; targetkan ≥ 3 commit bermakna per anggota per minggu.
3. Hasil halaman bertanda soal harus **identik dengan dokumen latihan pada data awal** → sebelum screenshot/video, impor ulang `01_schema_dan_data.sql` lalu `02_tambahan.sql`.

## 1. Pembagian peran (usulan — boleh ditukar sesuai kemampuan)
| Peran | Anggota | Modul yang dimiliki | Soal | Yang harus bisa dijelaskan saat demo |
|---|---|---|---|---|
| **A. Koordinator & Backend Inti** | _[nama]_ | `database/`, `config/`, `core/Database.php`, `PesananModel`, `PesananController`, keamanan (CSRF, prepared statement, hash), repositori Git | 3b, 3j | Transaksi checkout (`START TRANSACTION…COMMIT/ROLLBACK`), alur status & pengembalian stok, `UPDATE…JOIN`, mengapa memakai `harga_satuan` |
| **B. Admin & Laporan** | _[nama]_ | `LaporanModel`, `PelangganModel`, `ProdukModel` (sisi admin), `AdminController`, `PelangganController`, `ProdukController`, view `admin/*`, grafik | 3c, 3d, 3e, 3f, 3g, 3h, 3i | `GROUP BY/HAVING`, `LEFT JOIN + IS NULL`, `MONTH()/YEAR()`, filter status per laporan (Tabel 5), CRUD & pesan galat FK |
| **C. Etalase, UI & Dokumentasi** | _[nama]_ | `EtalaseController`, `AuthController`, `UserModel`, view `etalase/*` & `auth/*`, `public/css|js`, `docs/`, laporan, video | 3a | `BETWEEN`, keranjang berbasis sesi, login/daftar (bcrypt), responsivitas, lembar pengujian & laporan |

## 2. Jadwal 14 hari
| Hari | Semua anggota | Fokus peran |
|---|---|---|
| 1–2 | Pasang XAMPP, impor SQL `01`+`02`, jalankan aplikasi, coba semua halaman bersama. A: buat repo (GitHub/GitLab), `.gitignore`, undang B & C. | Setiap orang membaca README & modul miliknya |
| 3–5 | Tiap orang bekerja di **branch sendiri** (mis. `feat/admin-dashboard`), commit kecil & sering. | A: pelajari/rapikan transaksi & status · B: dasbor & CRUD · C: etalase, keranjang, login |
| 6–7 | **Review silang**: tiap orang membaca & menjalankan pekerjaan orang lain, buka Pull Request, beri komentar. Merge ke `main`. | Perbaiki temuan; commit minggu 1 lengkap |
| 8–10 | Integrasi di `main`, uji silang seluruh fitur, perbaikan galat & tampilan. Tambahkan fitur *nilai tambah* masing-masing (lihat §5). | A: uji transaksi/keamanan · B: uji laporan · C: uji UI & ponsel |
| 11–12 | Reset data awal → screenshot **setiap halaman**, isi `LEMBAR_PENGUJIAN.md`, susun laporan PDF. | C memimpin laporan; A & B menulis bagian implementasi query & transaksi |
| 13 | Rekam **video demo 5–10 menit**; latihan menjelaskan query (tiap orang menjelaskan modulnya). | Semua |
| 14 | Cek **Daftar Periksa Pengumpulan** (§6), pastikan tiap anggota punya commit minggu 1 & 2, kumpulkan. | A |

## 3. Aturan Git
- Cabang: `main` (stabil) + satu cabang fitur per orang; gabung lewat Pull Request yang ditinjau anggota lain.
- Pesan commit: `jenis(soal): ringkasan`, mis. `feat(3h): grafik pendapatan bulanan tanpa pesanan batal`, `fix(checkout): rollback bila stok kurang`, `docs: lembar pengujian 3a–3j`.
- **Jangan commit** `config/config.local.php`, kata sandi, atau data pribadi (rubrik Keamanan & kode 15%).

## 4. Pemetaan rubrik → tindakan → bukti
| Rubrik (bobot) | Yang harus dipenuhi | Bukti untuk laporan/demo | PJ |
|---|---|---|---|
| Kebenaran data & query (30%) | Halaman 3a–3j sama persis dengan hasil latihan pada data awal; **tanpa subquery**; alias kolom sesuai soal; komentar `-- Soal 3x` di setiap query | Lembar pengujian + screenshot; potongan query per fitur | B (3c–3i), A (3b, 3j), C (3a) |
| Fungsionalitas (20%) | CRUD produk & pelanggan; checkout transaksi; ubah status sesuai diagram; validasi server & penanganan galat | Skenario uji positif & negatif (stok kurang → rollback, hapus produk yang pernah dipesan, status final) | A & B |
| Antarmuka (15%) | Sesuai wireframe 3.1–3.3 (boleh dikembangkan), konsisten, navbar + sidebar, format Indonesia, penanda soal | Screenshot tiap halaman; uji di layar kecil | C |
| Keamanan & kode (15%) | Prepared statement, transaksi, struktur MVC rapi, **tanpa kredensial di repositori**, CSRF, hash password | Potongan kode + `.gitignore`; penjelasan keamanan di laporan | A |
| Dokumentasi (10%) | Laporan PDF, lembar pengujian (Lampiran A), README yang bisa dijalankan dari nol | README diuji oleh anggota lain pada komputer berbeda | C |
| Presentasi (10%) | Demo lancar; tiap anggota mampu menjelaskan query modulnya | Latihan demo (hari 13) | Semua |

## 5. Ide nilai tambah (pilih sesuai kemampuan, dikerjakan sebagai commit sendiri)
- A: log perubahan status pesanan (tabel tambahan), pembatasan percobaan login.
- B: ekspor CSV laporan, filter periode pada dasbor, grafik per kategori.
- C: halaman detail pesanan untuk pelanggan, tampilan responsif lebih baik, pencarian dengan saran produk.

## 6. Daftar Periksa Pengumpulan (Lampiran B)
- [ ] Aplikasi jalan dari nol hanya mengikuti `README.md`
- [ ] Skrip dokumen latihan dijalankan tanpa mengubah struktur tabel inti
- [ ] Semua halaman bertanda soal sama dengan dokumen latihan (data awal)
- [ ] Tidak ada subquery pada query yang mewakili soal
- [ ] Semua input pengguna memakai prepared statement
- [ ] DML ganda dibungkus transaksi; galat foreign key ditangani dengan pesan ramah
- [ ] Laporan PDF, lembar pengujian, dan video demo sudah diunggah
- [ ] Setiap anggota memiliki commit di repositori (minggu 1 **dan** 2)

## 7. Urutan demo yang disarankan (5–10 menit)
1. Etalase: filter kategori & harga (3a) → tambah ke keranjang → daftar/masuk → checkout (jelaskan transaksi).
2. Admin: dasbor (3c, 3d, 3e, 3g, 3h, 3i + Tabel 5) → daftar pesanan (3b, 3j) → detail #1002 → ubah status & batalkan pesanan (stok kembali).
3. Pelanggan (3f) & Produk (3e, nonaktifkan, hapus produk yang pernah dipesan → pesan ramah).
4. Tunjukkan satu query per anggota di kode dan jelaskan konsep SQL-nya.
