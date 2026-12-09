# Catatan: Transaksi pada TokoKita

Sumber kode: `app/models/PesananModel.php`, fungsi `buat()` (checkout) dan `ubahStatus()` (perubahan status dan pembatalan).
Disusun oleh Anggota A (Koordinator & Backend Inti) sebagai bahan belajar dan latihan presentasi.

## Ringkasan satu menit
- **Transaksi** adalah beberapa perintah SQL yang dianggap satu kesatuan: semuanya berhasil (`COMMIT`) atau semuanya dibatalkan (`ROLLBACK`).
- Satu checkout mengubah **tiga tabel** (`pesanan`, `detail_pesanan`, `produk`). Tanpa transaksi, kegagalan di tengah proses meninggalkan data setengah jadi.
- `FOR UPDATE` mengunci baris yang dibaca sampai transaksi selesai, sehingga dua pembeli tidak dapat mengambil stok terakhir yang sama.
- `harga_satuan` diambil dari harga saat checkout, sehingga pesanan lama tidak berubah ketika harga produk berubah.
- Pembatalan pesanan mengubah status **dan** mengembalikan stok dalam satu transaksi.

## 1. Mengapa checkout harus satu transaksi
Satu checkout menjalankan tiga jenis perubahan: menambah baris pesanan, menambah baris detail untuk setiap produk, dan mengurangi stok setiap produk. Bila hanya sebagian yang berhasil, data menjadi tidak konsisten:

- Pesanan dan detail tersimpan, tetapi stok gagal berkurang: barang dapat terjual melebihi persediaan.
- Stok berkurang, tetapi pesanan tidak tercatat: barang hilang tanpa catatan penjualan.

Dengan transaksi, kegagalan di langkah mana pun membuat **semua** perubahan dibatalkan. Data hanya berada di salah satu dari dua keadaan: pesanan lengkap, atau tidak ada perubahan sama sekali.

Hubungan dengan sifat ACID:

| Sifat | Penerapan pada checkout |
|---|---|
| Atomicity | Pesanan, detail, dan pengurangan stok berhasil seluruhnya atau di-`ROLLBACK` seluruhnya |
| Consistency | Stok tidak menjadi negatif (`AND stok >= ?`); setiap detail merujuk pesanan dan produk yang ada (foreign key) |
| Isolation | `SELECT ... FOR UPDATE` mengunci baris sehingga checkout yang bersamaan tidak saling mengganggu |
| Durability | Setelah `COMMIT`, pesanan tetap tersimpan walaupun server dimulai ulang |

## 2. Alur checkout (`PesananModel::buat`)
Sebelum transaksi dimulai, fungsi memeriksa keranjang. Bila kosong, langsung dilempar `GalatBisnis('Keranjang masih kosong.')`.

| No | Perintah pada kode | Tujuan | Bila gagal |
|---|---|---|---|
| 1 | `$pdo->beginTransaction()` | Memulai satu kesatuan kerja | – |
| 2 | `SELECT MAX(id_pesanan) AS m FROM pesanan FOR UPDATE` | Mengambil nomor pesanan berikutnya (`MAX + 1`), karena kolom bukan AUTO_INCREMENT; bila tabel kosong dimulai dari 1001 | Galat basis data, rollback |
| 3 | `INSERT INTO pesanan (...) VALUES (?, ?, ?, 'diproses')` | Membuat pesanan baru dengan status `diproses` dan tanggal acuan | Galat basis data, rollback |
| 4 | Untuk **setiap item** di keranjang: `SELECT ... FROM produk LEFT JOIN produk_nonaktif ... WHERE id_produk = ? FOR UPDATE` | Mengunci baris produk, lalu membaca nama, harga, stok, dan status nonaktif | – |
| 5 | Pemeriksaan: produk harus ada dan tidak nonaktif | Menolak produk yang sudah tidak tersedia | `GalatBisnis` "Ada produk di keranjang yang sudah tidak tersedia." |
| 6 | Pemeriksaan: `stok >= jumlah` | Menolak bila stok tidak cukup | `GalatBisnis` "Stok ... tidak mencukupi (tersisa ...)" |
| 7 | `INSERT INTO detail_pesanan (...)` dengan `harga_satuan` = harga produk saat ini | Menyimpan rincian dan harga historis | Galat basis data, rollback |
| 8 | `UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?` | Mengurangi stok; jumlah baris terpengaruh harus tepat 1 | `GalatBisnis` "Stok ... tidak mencukupi." |
| 9 | `$pdo->commit()` lalu `return $id` | Menyimpan seluruh perubahan dan mengembalikan nomor pesanan | – |
| 10 | Blok `catch (Throwable)`: `if ($pdo->inTransaction()) $pdo->rollBack()` lalu `throw $ex` | Membatalkan semua perubahan pada galat apa pun, lalu meneruskan galatnya ke controller | – |

Langkah 4 sampai 8 berulang untuk setiap produk di keranjang. `COMMIT` hanya dijalankan **sekali**, setelah semua item selesai.

## 3. Bila checkout gagal (rollback)
Contoh pada skenario 14: keranjang berisi **Buku Catatan A5 ×3** (stok cukup) dan **Kaos Polos ×2** (stok diatur 0 sebelum checkout).

1. Buku Catatan A5 diproses lebih dulu: lolos pemeriksaan, detailnya dimasukkan, dan stoknya dikurangi 3. Semua ini masih di dalam transaksi yang **belum** di-`COMMIT`.
2. Kaos Polos diperiksa: stok 0 lebih kecil dari 1, sehingga `GalatBisnis` dilempar.
3. Blok `catch` memanggil `rollBack()`. Baris pesanan baru, detail Buku Catatan A5, dan pengurangan stoknya ikut **dibatalkan**.
4. Hasilnya: jumlah baris `pesanan` tetap, stok Buku Catatan A5 tetap seperti semula, dan pengguna melihat pesan "stok tidak mencukupi". Keranjang tidak dikosongkan sehingga pengguna dapat memperbaikinya.

Perubahan pada item pertama tidak pernah menjadi permanen karena belum di-`COMMIT`. Inilah yang membuktikan sifat atomic.

![Sebelum checkout](screenshots/A-uji14-1-sebelum.png)
![Pesan galat stok tidak mencukupi](screenshots/A-uji14-2-galat.png)
![Sesudah checkout gagal, angka sama dengan sebelumnya](screenshots/A-uji14-3-sesudah.png)

## 4. Mengapa memakai `FOR UPDATE`
Misalkan stok terakhir sebuah produk tinggal 1 unit dan dua pembeli, X dan Y, checkout bersamaan.

- **Tanpa kunci:** keduanya membaca stok = 1, keduanya lolos pemeriksaan, lalu keduanya mengurangi stok. Hasilnya dua pesanan untuk satu barang (oversell).
- **Dengan `FOR UPDATE`:** transaksi X mengunci baris produk itu. Transaksi Y yang membaca baris yang sama harus **menunggu** sampai X selesai (`COMMIT` atau `ROLLBACK`). Setelah X selesai, stok sudah 0, sehingga Y membaca 0 dan ditolak.

Ada dua lapis perlindungan:
1. `SELECT ... FOR UPDATE` pada langkah 4 mengunci baris sebelum stok diperiksa.
2. `UPDATE ... AND stok >= ?` pada langkah 8 hanya mengurangi stok bila masih cukup. Bila jumlah baris terpengaruh bukan 1, `GalatBisnis` dilempar dan transaksi dibatalkan. Ini pengaman terakhir bila lapis pertama terlewat.

`SELECT MAX(id_pesanan) ... FOR UPDATE` pada langkah 2 bertujuan agar nomor pesanan tidak ganda: transaksi kedua menunggu sampai transaksi pertama selesai. Namun penguncian ini dapat menyebabkan deadlock yang membatalkan salah satu transaksi (lihat bagian 8), sehingga pengguna harus mengulang checkout.

## 5. Mengapa `harga_satuan` diambil saat checkout
Harga dibaca dari tabel `produk` di dalam transaksi (langkah 4) lalu disimpan ke `detail_pesanan.harga_satuan` (langkah 7). Sesudahnya, perubahan `produk.harga` tidak memengaruhi pesanan yang sudah ada. Contohnya pesanan #1007 tetap memakai Rp7.300.000 untuk Laptop, padahal harga katalog sekarang Rp7.500.000. Karena itu seluruh laporan nilai dan pendapatan memakai `harga_satuan`, bukan `produk.harga`.

## 6. Perubahan status dan pembatalan (`PesananModel::ubahStatus`)
Transisi yang diizinkan dibatasi konstanta `ALUR`:

| Dari | Boleh menjadi |
|---|---|
| diproses | dikirim, batal |
| dikirim | selesai |
| selesai | (final, tidak ada) |
| batal | (final, tidak ada) |

Langkah-langkahnya:
1. `beginTransaction()`.
2. `SELECT status FROM pesanan WHERE id_pesanan = ? FOR UPDATE`: mengunci baris pesanan. Bila tidak ada, dilempar `GalatBisnis('Pesanan tidak ditemukan.')`.
3. Memeriksa `ALUR`. Bila status tujuan tidak diizinkan, dilempar `GalatBisnis("Status '...' tidak dapat diubah menjadi '...'.")`.
4. **Hanya bila tujuannya `batal`:** stok seluruh produk dalam pesanan dikembalikan dengan satu perintah:
   ```sql
   UPDATE produk p
   INNER JOIN detail_pesanan d ON p.id_produk = d.id_produk
   SET p.stok = p.stok + d.jumlah
   WHERE d.id_pesanan = ?;
   ```
5. `UPDATE pesanan SET status = ? WHERE id_pesanan = ?`.
6. `commit()`. Pada galat apa pun: `rollBack()` lalu galat diteruskan.

**Mengapa pengembalian stok dan perubahan status harus satu transaksi?**
- Bila status berubah menjadi batal tetapi stok gagal kembali, stok hilang tanpa penjelasan.
- Bila stok kembali tetapi status gagal berubah, pesanan masih tampak aktif dan dapat dibatalkan lagi, sehingga stok bertambah dua kali.

Kunci `FOR UPDATE` pada baris pesanan juga mencegah dua admin membatalkan pesanan yang sama pada saat bersamaan, yang akan mengembalikan stok dua kali.

![Pesanan #1009 berstatus batal dan final](screenshots/A-uji16-1-batal.png)
![Stok kembali ke jumlah semula setelah pembatalan](screenshots/A-uji16-2-stok-kembali.png)

## 7. Penanganan galat di sisi aplikasi
- **`GalatBisnis`** (stok tidak cukup, produk tidak tersedia, status tidak sah): pesannya aman ditampilkan. `EtalaseController::checkoutProses` menangkapnya, menampilkan alert merah, dan mengarahkan pengguna kembali ke keranjang.
- **`PDOException`** (galat basis data): detailnya dicatat ke log server, dan pengguna hanya melihat pesan umum "Pesanan gagal diproses dan dibatalkan (rollback)". Detail galat tidak ditampilkan agar tidak membocorkan struktur basis data.
- Keranjang dikosongkan **hanya setelah** checkout berhasil.

## 8. Keterbatasan
- **Serialisasi checkout akibat `MAX(id_pesanan) ... FOR UPDATE`:** Karena kolom `id_pesanan` bukan `AUTO_INCREMENT` (struktur tabel inti tidak boleh diubah), kode mengunci nilai maksimum di awal transaksi hingga `COMMIT` selesai. Akibatnya, seluruh checkout berjalan secara antre (serial) satu per satu meskipun pembeli membeli produk yang berbeda. Pada beban tinggi, transaksi yang datang bersamaan harus saling menunggu atau gagal karena batas waktu tunggu kunci (*lock wait timeout*).
- **Risiko *deadlock* pada penguncian bersamaan:**
  - Pada langkah `MAX(id_pesanan) ... FOR UPDATE` yang diikuti `INSERT`, dua transaksi bersamaan dapat saling menahan kunci celah indeks (*gap lock*) di ujung tabel `pesanan` sehingga InnoDB membatalkan salah satunya dengan galat *deadlock*.
  - Pada perulangan item keranjang, baris `produk` dikunci sesuai urutan item di keranjang. Jika dua pembeli memesan pasangan produk yang sama dengan urutan terbalik secara bersamaan, dapat terjadi *deadlock* antar-transaksi.
  - *Rekomendasi perbaikan:* Jika skema tabel boleh diubah, jadikan `id_pesanan` sebagai `AUTO_INCREMENT` (kunci auto-increment InnoDB hanya ditahan sesaat ketika `INSERT`, bukan sampai `COMMIT`) serta urutkan item keranjang berdasarkan `id_produk` sebelum menjalankan `SELECT ... FOR UPDATE`.
- **Tidak ada percobaan ulang otomatis (*auto-retry*):** Ketika transaksi dibatalkan oleh basis data akibat *deadlock* atau *lock wait timeout*, sistem langsung melakukan `ROLLBACK` dan menampilkan pesan umum sehingga pengguna harus menekan tombol checkout ulang secara manual.
- **Status akhir bersifat final:** Status `selesai` dan `batal` tidak memiliki transisi lanjutan pada aplikasi, sehingga koreksi kesalahan input status hanya dapat dilakukan langsung melalui basis data.

## 9. Bukti pengujian
Lihat skenario 13 sampai 17 pada `LEMBAR_PENGUJIAN.md`.
