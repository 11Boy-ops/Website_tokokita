<?php
/** Keranjang belanja disimpan di sesi pengguna: [id_produk => jumlah]. */
final class Keranjang
{
    public static function isi(): array { return $_SESSION['cart'] ?? []; }
    public static function kosongkan(): void { unset($_SESSION['cart']); }
    public static function jumlahItem(): int { return array_sum(self::isi()); }

    public static function set(string $id, int $qty): void
    {
        if ($qty <= 0) { unset($_SESSION['cart'][$id]); } else { $_SESSION['cart'][$id] = $qty; }
    }

    /** Baris keranjang + total, harga diambil dari produk.harga saat ini. */
    public static function detail(): array
    {
        $cart = self::isi();
        if (!$cart) { return ['baris' => [], 'total' => 0]; }
        $baris = []; $total = 0;
        foreach (ProdukModel::byIds(array_keys($cart)) as $p) {
            $qty = $cart[$p['id_produk']];
            $p['qty'] = $qty; $p['subtotal'] = $qty * $p['harga'];
            $total += $p['subtotal']; $baris[] = $p;
        }
        return ['baris' => $baris, 'total' => $total];
    }
}
