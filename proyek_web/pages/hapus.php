<?php
require '../config/koneksi.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $b = q('SELECT sampul FROM buku WHERE id = ?', [$id])->fetch_assoc();
    try {
        q('DELETE FROM buku WHERE id = ?', [$id]);
        if (!empty($b['sampul'])) @unlink('../assets/uploads/' . $b['sampul']);
    } catch (mysqli_sql_exception $x) {
        exit('Buku punya riwayat peminjaman, jadi tidak bisa dihapus. <a href="dashboard.php">Kembali</a>');
    }
}
pindah('dashboard.php');
