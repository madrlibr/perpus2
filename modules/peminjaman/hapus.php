<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Cek apakah ada buku yang pakai kategori ini
    $cek = $db->query("SELECT * FROM buku WHERE id_kategori = $id");
    if ($cek->num_rows > 0) {
        set_flash('error', 'Gagal', 'Kategori ini tidak bisa dihapus karena masih digunakan oleh beberapa buku.');
    } else {
        $db->query("DELETE FROM kategori WHERE id_kategori = $id");
        set_flash('success', 'Berhasil', 'Kategori telah dihapus.');
    }
}
redirect('index.php');