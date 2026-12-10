<?php
/** Admin: daftar pesanan, detail master-detail, ubah status. */
final class PesananController
{
    public static function index(): void
    {
        butuh_login('admin');
        $status = in_array($_GET['status'] ?? '', array_keys(PesananModel::ALUR), true) ? $_GET['status'] : '';
        $minJenis = max(0, (int) ($_GET['min_jenis'] ?? 0));
        $rows = PesananModel::daftar(trim((string) ($_GET['q'] ?? '')), $status, $minJenis);
        render('admin/pesanan_index', ['p' => paginasi($rows), 'status' => $status, 'minJenis' => $minJenis], 'admin');
    }

    public static function detail(int $id): void
    {
        butuh_login('admin');
        $h = PesananModel::header($id);
        if ($h === null) { http_response_code(404); flash('galat', 'Pesanan tidak ditemukan.'); redirect('admin/pesanan'); }
        render('admin/pesanan_detail', [
            'h' => $h, 'rincian' => PesananModel::rincian($id), 'ringkas' => PesananModel::ringkas($id), 'riwayat' => PesananModel::riwayatStatus($id),
        ], 'admin');
    }

    public static function ubahStatus(int $id): void
    {
        butuh_login('admin');
        try {
            PesananModel::ubahStatus($id, (string) ($_POST['status'] ?? ''), pengguna()['id_user'] ?? null);
            flash('sukses', "Status pesanan #$id diperbarui.");
        } catch (GalatBisnis $ex) {
            flash('galat', $ex->getMessage());
        }
        redirect('admin/pesanan/' . $id);
    }
}
