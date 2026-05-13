<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cek apakah buku sedang dipinjam
    $cek_pinjam = $db->query("SELECT * FROM peminjaman WHERE id_buku = $id AND status = 'pinjam'");
    
    if ($cek_pinjam->num_rows > 0) {
        set_flash('error', 'Gagal', 'Buku tidak bisa dihapus karena masih ada yang meminjam.');
    } else {
        if ($db->query("DELETE FROM buku WHERE id_buku = $id")) {
            set_flash('success', 'Berhasil', 'Buku telah dihapus dari koleksi.');
        } else {
            set_flash('error', 'Gagal', 'Terjadi kesalahan sistem.');
        }
    }
}
redirect('index.php');