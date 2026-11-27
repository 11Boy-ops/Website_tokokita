# Saran Susunan Laporan PDF (bab 2.8 butir 3)

Mengikuti pola laporan Tugas Trigger kelompok Anda (sampul → daftar isi → Bab I–VI), diisi konten yang diminta penugasan:
**deskripsi sistem, daftar query per fitur (dengan kode soal), tangkapan layar setiap halaman, dan lembar pengujian (Lampiran A).**

| Bagian | Isi yang disarankan | Sumber |
|---|---|---|
| Sampul & Daftar Isi | Format sama dengan laporan sebelumnya (Kelompok 8, nama & NIM, kelas 2025B, Prodi Manajemen Informatika, Fakultas Vokasi, UNESA, 2026) | laporan lama |
| **Bab I Pendahuluan** | Latar belakang (toko daring, etalase + panel admin), rumusan masalah, tujuan (5 tujuan pembelajaran bab 1.2), lingkup & batasan, sistematika | bab 5.1 |
| **Bab II Landasan Teori** | Arsitektur tiga lapis/MVC · prepared statement & SQL injection · transaksi ACID & InnoDB (`START TRANSACTION/COMMIT/ROLLBACK`, `FOR UPDATE`) · master–detail & harga historis · hashing password & CSRF | bahan kuliah |
| **Bab III Analisis & Perancangan** | Deskripsi sistem & aktor (pelanggan, admin) · ERD (Gambar 17) & kamus data · peta halaman (Gambar 18) · tabel kebutuhan fungsional 3a–3j (Tabel 4) · diagram status (Gambar 19) & Tabel 5 · alur checkout (Gambar 20) · wireframe 3.1–3.3 · aturan bisnis 5.7 | PDF 5.2–5.7 |
| **Bab IV Implementasi** | Lingkungan (versi XAMPP/PHP/MariaDB, phpMyAdmin) · struktur proyek · skrip database `01` & `02` (alasan tabel tambahan `users`, `produk_nonaktif`) · **tabel "Fitur – Soal – Query"**: tiap fitur memuat kode soal, potongan SQL, dan penjelasan konsep (JOIN, HAVING, LEFT JOIN+IS NULL, dll.) · kode transaksi checkout & ubah status · bagian keamanan | `app/models/*` |
| **Bab V Pengujian & Pembahasan** | Lembar pengujian (Lampiran A) · tangkapan layar **setiap halaman** dengan nomor & keterangan · uji negatif (rollback, FK, status final, CSRF, SQL injection) · pembahasan hasil · keterbatasan | `docs/LEMBAR_PENGUJIAN.md` |
| **Bab VI Penutup** | Kesimpulan, saran pengembangan | — |
| Lampiran | A: lembar pengujian · B: daftar periksa pengumpulan · C: tautan repositori & video · D: **pembagian tugas & kontribusi tiap anggota** (selaras riwayat commit) | `docs/PEMBAGIAN_TUGAS.md` |

## Tips agar nilai Dokumentasi & Kebenaran Query maksimal
1. **Reset data awal sebelum mengambil screenshot** (impor `01` lalu `02`), supaya hasil sama dengan dokumen latihan; tampilkan bar alamat dan penanda soal (`3a`, `3b`, …) dalam gambar.
2. Setiap gambar diberi nomor, keterangan, dan **kode soal**; rujuk di teks ("lihat Gambar 12, Soal 3h").
3. Jelaskan **mengapa** memakai `detail_pesanan.harga_satuan` dan mengapa checkout harus satu transaksi — ini pertanyaan wajar saat presentasi.
4. Sertakan satu tabel pemetaan "Soal latihan → halaman aplikasi → fungsi model" (ada di `README.md`).
5. Tampilkan README yang diuji dari nol oleh anggota lain sebagai bukti instalasi.
6. Konsisten memakai format Indonesia (13/11/2026, Rp7.650.000) pada seluruh gambar dan tabel.
