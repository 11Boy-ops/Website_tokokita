"""Uji otomatis TokoKita (opsional) — bukti tambahan untuk Lampiran A.

Cara pakai (data akan berubah selama uji, jadi impor ulang 01 & 02 sesudahnya):
  1. Impor database/01_schema_dan_data.sql lalu database/02_tambahan.sql
  2. Buat user DB khusus uji, mis.:  CREATE USER 'tk'@'127.0.0.1' IDENTIFIED BY 'tkpass';
                                     GRANT ALL ON db_tokodaring.* TO 'tk'@'127.0.0.1';
  3. DB_USER=tk DB_PASS=tkpass php -S 127.0.0.1:8081 -t public      (dari folder proyek)
  4. python3 tests/uji_otomatis.py      (fungsi sql() memakai klien `mysql` tanpa kata sandi;
                                        sesuaikan bila root Anda memakai kata sandi)
"""
import re, sys, urllib.request, urllib.parse, http.cookiejar, subprocess, html

BASE = 'http://127.0.0.1:8081/index.php'
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None

class Client:
    def __init__(self, follow=True):
        self.cj = http.cookiejar.CookieJar()
        h = [urllib.request.HTTPCookieProcessor(self.cj)]
        if not follow: h.append(NoRedirect())
        self.op = urllib.request.build_opener(*h)
    def get(self, r, **q):
        url = BASE + '?' + urllib.parse.urlencode({'r': r, **q})
        return self._do(urllib.request.Request(url))
    def post(self, r, data, token=True, **q):
        if token and '_csrf' not in data: data['_csrf'] = self.token()
        url = BASE + '?' + urllib.parse.urlencode({'r': r, **q})
        return self._do(urllib.request.Request(url, urllib.parse.urlencode(data).encode()))
    def _do(self, req):
        try:
            resp = self.op.open(req); return resp.status, resp.read().decode(), resp.url
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode(), e.headers.get('Location', '')
    def token(self):
        _, body, _ = self.get('katalog')
        return re.search(r'name="_csrf" value="([0-9a-f]+)"', body).group(1)

ok = fail = 0
def check(nama, cond, info=''):
    global ok, fail
    if cond: ok += 1; print('  PASS', nama)
    else: fail += 1; print('  FAIL', nama, info)

def teks(body): return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', body)))
def sql(q): return subprocess.run(['mysql', '-u', 'root', '-N', 'db_tokodaring', '-e', q], capture_output=True, text=True).stdout.strip()
print('== A. Etalase publik (3a)')
c = Client()
s, b, _ = c.get('katalog'); check('katalog 200', s == 200)
s, b, _ = c.get('katalog', kategori='Elektronik', min='1000000', max='5000000')
t = teks(b)
check('3a: 2 produk ditemukan', '2 produk ditemukan' in t, t[:300])
check('3a: Monitor & Headphone ada', 'Monitor 24 inci' in t and 'Headphone Bluetooth' in t)
check('3a: Laptop/Mouse tidak ada', 'Laptop 14 inci' not in t and 'Mouse Nirkabel' not in t)
check('format harga Rp2.100.000', 'Rp2.100.000' in t)
s, b, _ = c.get('katalog', q="' OR 1=1 -- ")
check('SQL injection di q tidak membocorkan semua produk', '0 produk ditemukan' in teks(b))
s, b, _ = c.get('admin', **{})
check('admin tanpa login -> diarahkan ke masuk', 'Silakan masuk' in teks(b) and 'Masuk' in teks(b))

print('== B. Keamanan dasar')
s, b, loc = Client(follow=False).post('masuk', {'email': 'a@b.c', 'password': 'x', '_csrf': 'salah'}, token=False)
check('POST tanpa CSRF valid -> 419', s == 419, s)

print('== C. Login admin + dasbor')
a = Client()
s, b, _ = a.post('masuk', {'email': 'admin@tokokita.test', 'password': 'salah'})
check('password salah ditolak', 'Email atau password salah' in teks(b))
s, b, u = a.post('masuk', {'email': 'admin@tokokita.test', 'password': 'admin123'})
t = teks(b); check('login admin -> dasbor', 'Dashboard Penjualan 2026' in t, t[:200])
check('kartu: Jumlah Pesanan 8', re.search(r'Jumlah Pesanan\s*8\b', t) is not None)
check('kartu: Pendapatan Rp24,54 jt', 'Rp24,54 jt' in t)
check('kartu: Pelanggan 6', re.search(r'Pelanggan\s*6\b', t) is not None)
check('3e: Tas Ransel tak laku', 'Tas Ransel' in t)
check('3c: urutan terlaris', re.search(r'1 Buku Catatan A5 15 2 Kaos Polos 9 3 Mouse Nirkabel 4 4 Laptop 14 inci 3 5 Sepatu Lari 3', t) is not None, t[t.find('Terlaris'):][:250])
check('3g: Elektronik Rp18.750.000, Fashion Rp1.775.000, Alat Tulis Rp125.000',
      'Elektronik Rp18.750.000' in t and 'Fashion Rp1.775.000' in t and 'Alat Tulis Rp125.000' in t)
check('3d: Rina Marlina Rp18.600.000', 'Rina Marlina Rp18.600.000' in t)
check('3i: Dimas Ardian dimas@mail.com', 'Dimas Ardian dimas@mail.com' in t)
m = re.search(r'id="data-grafik">(.*?)</script>', b, re.S)
import json; g = json.loads(m.group(1))
check('3h: data grafik bulan 1-11', g['labels'][0] == 'Jan' and len(g['labels']) == 11, g)
exp = [7.65, 0.98, 3.35, 0, 0, 1.07, 0, 0, 1.45, 7.6, 2.44]
check('3h: nilai per bulan sesuai PDF', g['values'] == exp, g['values'])

print('== D. Pesanan admin (3b, 3j)')
s, b, _ = a.get('admin/pesanan'); t = teks(b)
for idp, nm, tot in [(1001,'Rina Marlina','Rp7.650.000'),(1002,'Yoga Pratama','Rp980.000'),(1003,'Rina Marlina','Rp3.350.000'),(1004,'Lina Kusuma','Rp7.500.000'),
                     (1005,'Bayu Saputra','Rp1.070.000'),(1006,'Tika Amelia','Rp1.450.000'),(1007,'Rina Marlina','Rp7.600.000'),(1008,'Yoga Pratama','Rp2.440.000')]:
    check(f'3b: #{idp} {nm} {tot}', re.search(rf'#{idp} {nm} \d\d/\d\d/2026 \w+ \d+ {re.escape(tot)}', t) is not None)
s, b, _ = a.get('admin/pesanan', min_jenis='3'); t = teks(b)
check('3j: hanya #1002 (4 jenis)', '#1002 Yoga Pratama' in t and '#1001' not in t and re.search(r'#1002 Yoga Pratama \S+ \w+ 4 ', t) is not None, t[t.find('ID'):][:300])
s, b, _ = a.get('admin/pesanan/1002'); t = teks(b)
check('detail 1002: total Rp980.000 & 4 jenis', 'Rp980.000' in t and re.search(r'Jumlah jenis produk\s*4', t) is not None)
check('detail 1002: rincian harga_satuan', 'Rp150.000' in t and 'Rp85.000' in t and 'Rp450.000' in t and 'Rp25.000' in t)
s, b, _ = a.get('admin/pesanan/1007'); t = teks(b)
check('harga historis #1007 memakai Rp7.300.000 (bukan 7.500.000)', 'Rp7.300.000' in t and 'Rp7.500.000' not in t)

print('== E. Pelanggan (3f, 3d, 3i)')
s, b, _ = a.get('admin/pelanggan', tab='kota'); t = teks(b)
check('3f: Jakarta 2 + 4 kota lain 1', 'Jakarta 2' in t and all(f'{k} 1' in t for k in ['Bandung','Malang','Yogyakarta','Semarang']))
s, b, _ = a.get('admin/pelanggan', tab='prioritas'); check('3d tab', 'Rina Marlina Rp18.600.000' in teks(b))
s, b, _ = a.get('admin/pelanggan', tab='belum'); check('3i tab', 'Dimas Ardian' in teks(b))

print('== F. Alur pelanggan: login + keranjang + checkout (transaksi)')
p = Client()
s, b, u = p.get('checkout'); check('checkout tanpa login -> halaman masuk', 'Silakan masuk' in teks(b))
s, b, u = p.post('masuk', {'email': 'rina@mail.com', 'password': 'pelanggan123'})
check('login pelanggan lalu diarahkan ke checkout (keranjang kosong -> katalog)', 'Keranjang masih kosong' in teks(b) or 'Checkout' in teks(b), teks(b)[:200])
s, b, _ = p.get('admin'); check('pelanggan tidak bisa buka admin', 'tidak memiliki akses' in teks(b))
stok_mouse0 = int(sql("SELECT stok FROM produk WHERE id_produk='P02'")); stok_tas0 = int(sql("SELECT stok FROM produk WHERE id_produk='P08'"))
s, b, _ = p.post('keranjang/tambah', {'id_produk': 'P02', 'jumlah': '2'}); check('tambah Mouse x2', 'ditambahkan ke keranjang' in teks(b))
s, b, _ = p.post('keranjang/tambah', {'id_produk': 'P08', 'jumlah': '1'}); check('tambah Tas x1', 'Tas Ransel ditambahkan' in teks(b))
s, b, _ = p.post('keranjang/tambah', {'id_produk': 'P01', 'jumlah': '99'}); check('tambah melebihi stok ditolak', 'hanya 10' in teks(b))
s, b, _ = p.get('checkout'); t = teks(b); check('ringkasan checkout total Rp600.000', 'Rp600.000' in t, t[:400])
s, b, _ = p.post('checkout', {}); t = teks(b)
check("pesanan #1009 dibuat 'diproses'", "Pesanan #1009 berhasil dibuat" in t, t[:300])
check('stok berkurang (Mouse -2, Tas -1)', int(sql("SELECT stok FROM produk WHERE id_produk='P02'")) == stok_mouse0 - 2 and int(sql("SELECT stok FROM produk WHERE id_produk='P08'")) == stok_tas0 - 1)
check('detail memakai harga kini (150000 & 300000)', sql("SELECT GROUP_CONCAT(id_produk,':',harga_satuan ORDER BY id_produk) FROM detail_pesanan WHERE id_pesanan=1009") == 'P02:150000.00,P08:300000.00')
check('tanggal pesan = tanggal acuan', sql("SELECT tgl_pesan FROM pesanan WHERE id_pesanan=1009") == '2026-11-13')
check('keranjang dikosongkan setelah checkout', Client and 'Keranjang (0)' in teks(p.get('katalog')[1]))

print('== G. Rollback transaksi bila stok tidak cukup')
sql("UPDATE produk SET stok=1 WHERE id_produk='P05'")
p.post('keranjang/tambah', {'id_produk': 'P05', 'jumlah': '1'})
p.post('keranjang/tambah', {'id_produk': 'P07', 'jumlah': '3'})
sql("UPDATE produk SET stok=0 WHERE id_produk='P05'")          # stok habis sesudah masuk keranjang
n_before = sql("SELECT COUNT(*) FROM pesanan"); stok7 = sql("SELECT stok FROM produk WHERE id_produk='P07'")
s, b, _ = p.post('checkout', {}); t = teks(b)
check('checkout gagal dengan pesan stok', 'tidak mencukupi' in t, t[:300])
check('ROLLBACK: jumlah pesanan & stok P07 tidak berubah', sql("SELECT COUNT(*) FROM pesanan") == n_before and sql("SELECT stok FROM produk WHERE id_produk='P07'") == stok7)
sql("UPDATE produk SET stok=100 WHERE id_produk='P05'")

print('== H. Siklus status (Gambar 19)')
stok_mouse1 = int(sql("SELECT stok FROM produk WHERE id_produk='P02'"))
s, b, _ = a.post('admin/pesanan/1009/status', {'status': 'selesai'}); check('diproses -> selesai ditolak', 'tidak dapat diubah' in teks(b))
s, b, _ = a.post('admin/pesanan/1009/status', {'status': 'batal'}); check('diproses -> batal OK', 'diperbarui' in teks(b))
check('batal mengembalikan stok (Mouse +2)', int(sql("SELECT stok FROM produk WHERE id_produk='P02'")) == stok_mouse1 + 2)
s, b, _ = a.post('admin/pesanan/1009/status', {'status': 'dikirim'}); check('batal bersifat final', 'tidak dapat diubah' in teks(b))
s, b, _ = a.post('admin/pesanan/1006/status', {'status': 'batal'}); check('dikirim -> batal ditolak (hanya dari diproses)', 'tidak dapat diubah' in teks(b))
s, b, _ = a.post('admin/pesanan/1006/status', {'status': 'selesai'}); check('dikirim -> selesai OK', 'diperbarui' in teks(b))
s, b, _ = a.post('admin/pesanan/1006/status', {'status': 'dikirim'}); check('selesai bersifat final', 'tidak dapat diubah' in teks(b))

print('== I. CRUD produk & pelanggan + integritas referensial')
s, b, _ = a.post('admin/produk/simpan', {'id_produk': '', 'nama_produk': 'Kabel USB', 'kategori': 'Elektronik', 'harga': '30000', 'stok': '12'})
check('tambah produk baru', 'Data produk disimpan' in teks(b) and sql("SELECT id_produk FROM produk WHERE nama_produk='Kabel USB'") == 'P09')
s, b, _ = a.post('admin/produk/simpan', {'id_produk': '', 'nama_produk': '', 'kategori': 'X', 'harga': '-5', 'stok': 'abc'})
check('validasi server menolak input salah', 'wajib diisi' in teks(b) and 'lebih dari 0' in teks(b) and 'bilangan bulat' in teks(b))
s, b, _ = a.post('admin/produk/hapus', {'id_produk': 'P01'}); check('hapus produk yang pernah dipesan -> pesan ramah', 'tidak dapat dihapus karena sudah pernah dipesan' in teks(b))
s, b, _ = a.post('admin/produk/toggle', {'id_produk': 'P09'}); check('nonaktifkan produk', 'dinonaktifkan' in teks(b))
check('produk nonaktif hilang dari etalase', 'Kabel USB' not in teks(Client().get('katalog')[1]))
s, b, _ = a.post('admin/produk/toggle', {'id_produk': 'P09'}); check('aktifkan kembali', 'diaktifkan kembali' in teks(b))
s, b, _ = a.post('admin/produk/hapus', {'id_produk': 'P09'}); check('hapus produk belum pernah dipesan OK', 'Produk dihapus' in teks(b))
s, b, _ = a.post('admin/pelanggan/hapus', {'id_pelanggan': 'C01'}); check('hapus pelanggan ber-riwayat -> pesan ramah', 'memiliki riwayat pesanan' in teks(b))
check('akun pelanggan C01 tetap ada (rollback)', sql("SELECT COUNT(*) FROM users WHERE id_pelanggan='C01'") == '1')
s, b, _ = a.post('admin/pelanggan/simpan', {'id_pelanggan': '', 'nama': 'Tes Baru', 'kota': 'Solo', 'email': 'rina@mail.com'}); check('email ganda -> pesan ramah', 'Email sudah dipakai' in teks(b))
s, b, _ = a.post('admin/pelanggan/hapus', {'id_pelanggan': 'C06'}); check('hapus pelanggan tanpa pesanan OK (users ikut terhapus)', 'Pelanggan dihapus' in teks(b) and sql("SELECT COUNT(*) FROM users WHERE email='dimas@mail.com'") == '0')

print('== J. Registrasi pelanggan')
r = Client(); s, b, _ = r.post('daftar', {'nama': 'Budi Baru', 'kota': 'Solo', 'email': 'budi@mail.com', 'password': 'rahasia1'})
check('daftar berhasil', 'Pendaftaran berhasil' in teks(b))
check('pelanggan + akun terbuat (C06, karena C06 lama sudah dihapus)', sql("SELECT CONCAT(pl.id_pelanggan,':',u.role) FROM pelanggan pl JOIN users u ON u.id_pelanggan=pl.id_pelanggan WHERE pl.email='budi@mail.com'") == 'C06:pelanggan')
check('password tersimpan sebagai hash bcrypt', sql("SELECT LEFT(password_hash,4) FROM users WHERE email='budi@mail.com'") == '$2y$')

print('== K. Paginasi (> 10 baris)')
for i in range(12): a.post('admin/pelanggan/simpan', {'id_pelanggan': '', 'nama': f'Dummy {i}', 'kota': 'X', 'email': f'dummy{i}@mail.com'})
s, b, _ = a.get('admin/pelanggan'); t = teks(b); check('halaman 1 menampilkan 10 baris + nomor halaman', 'Menampilkan 1–10 dari' in t and 'class="pg' in b)
s, b, _ = a.get('admin/pelanggan', hal='2'); check('halaman 2 berfungsi', 'Menampilkan 11–' in teks(b))

print(f'\nHASIL: {ok} lulus, {fail} gagal'); sys.exit(1 if fail else 0)
