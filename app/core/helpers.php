<?php
// ---------- Cadangan bila ekstensi mbstring tidak aktif ----------
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $s): int { return (int) preg_match_all('/./us', $s); }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $s, int $start, ?int $len = null): string
    {
        preg_match_all('/./us', $s, $m);
        return implode('', array_slice($m[0], $start, $len));
    }
}

// ---------- Keluaran & URL ----------
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function base_url(): string
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
}
function url(string $r = 'katalog', array $q = []): string
{
    $q = array_filter($q, fn($v) => $v !== null && $v !== '');
    return base_url() . '/index.php?' . http_build_query(['r' => $r] + $q);
}
function asset(string $p): string { return base_url() . '/' . ltrim($p, '/'); }
function redirect(string $r, array $q = []): void { header('Location: ' . url($r, $q)); exit; }

// ---------- Format Indonesia ----------
function rupiah($n): string { return 'Rp' . number_format((float) $n, 0, ',', '.'); }
function juta($n): string   { return 'Rp' . number_format((float) $n / 1000000, 2, ',', '.') . ' jt'; }
function tgl($d): string    { return $d ? date('d/m/Y', strtotime((string) $d)) : '–'; }
function tag(string $kode): string { return '<span class="tag" title="Soal latihan ' . e($kode) . '">' . e($kode) . '</span>'; }
function badge(string $s): string  { return '<span class="badge b-' . e($s) . '">' . e($s) . '</span>'; }

// ---------- Flash ----------
function flash(string $tipe, string $pesan): void { $_SESSION['flash'][] = ['t' => $tipe, 'm' => $pesan]; }
function flash_ambil(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

// ---------- CSRF ----------
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_periksa(): void
{
    if (!hash_equals(csrf_token(), (string) ($_POST['_csrf'] ?? ''))) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ---------- Autentikasi ----------
function pengguna(): ?array { return $_SESSION['user'] ?? null; }
function butuh_login(?string $role = null): void
{
    $u = pengguna();
    if ($u === null) {
        if ($role === 'pelanggan') { $_SESSION['kembali'] = 'checkout'; }
        flash('galat', 'Silakan masuk terlebih dahulu.');
        redirect('masuk');
    }
    if ($role !== null && $u['role'] !== $role) {
        flash('galat', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect($u['role'] === 'admin' ? 'admin' : 'katalog');
    }
}

// ---------- Validasi input ----------
function angka_atau_kosong($v): string { return is_numeric($v) && (float) $v >= 0 ? (string) $v : ''; }

// ---------- Paginasi (tabel > 10 baris) ----------
function paginasi(array $baris, int $per = PER_HALAMAN): array
{
    $total = count($baris);
    $jml   = max(1, (int) ceil($total / $per));
    $hal   = min($jml, max(1, (int) ($_GET['hal'] ?? 1)));
    return ['baris' => array_slice($baris, ($hal - 1) * $per, $per), 'total' => $total, 'hal' => $hal, 'jml' => $jml, 'per' => $per];
}
function tampil_paginasi(array $p): string
{
    $mulai = $p['total'] === 0 ? 0 : ($p['hal'] - 1) * $p['per'] + 1;
    $akhir = min($p['total'], $p['hal'] * $p['per']);
    $out = '<div class="paging"><span>Menampilkan ' . $mulai . '–' . $akhir . ' dari ' . $p['total'] . ' data</span><span>';
    if ($p['jml'] > 1) {
        $q = $_GET; $r = (string) ($q['r'] ?? 'katalog'); unset($q['r']);
        for ($i = 1; $i <= $p['jml']; $i++) {
            $q['hal'] = $i;
            $out .= '<a class="pg' . ($i === $p['hal'] ? ' aktif' : '') . '" href="' . e(url($r, $q)) . '">' . $i . '</a>';
        }
    }
    return $out . '</span></div>';
}

// ---------- Tampilan ----------
function render(string $view, array $data = [], string $layout = 'etalase'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require APP_PATH . "/views/$view.php";
    $konten = ob_get_clean();
    require APP_PATH . "/views/layout_$layout.php";
}
