<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($db->query("DELETE FROM anggota WHERE id_anggota = $id")) {
        set_flash('success', 'Berhasil', 'Data anggota telah dihapus.');
    } else {
        set_flash('error', 'Gagal', 'Anggota tidak bisa dihapus (Masih memiliki transaksi peminjaman).');
    }
}
redirect('index.php');