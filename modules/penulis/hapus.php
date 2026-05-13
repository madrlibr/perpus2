<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Gunakan try-catch atau cek foreign key jika perlu
    if ($db->query("DELETE FROM penulis WHERE id_penulis = $id")) {
        set_flash('success', 'Terhapus', 'Data penulis telah dihapus.');
    } else {
        set_flash('error', 'Gagal', 'Data tidak bisa dihapus karena terkait dengan data buku!');
    }
}

redirect('index.php');