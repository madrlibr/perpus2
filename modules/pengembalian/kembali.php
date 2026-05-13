<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_GET['id'])) {
    $id_peminjaman = $_GET['id'];

    // 1. Ambil data peminjaman untuk tahu buku apa yang dikembalikan & tgl batasnya
    $query = "SELECT * FROM peminjaman WHERE id_peminjaman = $id_peminjaman";
    $data  = $db->query($query)->fetch_assoc();

    if ($data) {
        $id_buku      = $data['id_buku'];
        $tgl_kembali  = $data['tanggal_kembali']; // Batas waktu
        $tgl_sekarang = date('Y-m-d'); // Tanggal dikembalikan hari ini

        // 2. Logika Hitung Denda (Misal: Rp 1.000 per hari)
        $denda = 0;
        $tgl_kembali_obj = new DateTime($tgl_kembali);
        $tgl_sekarang_obj = new DateTime($tgl_sekarang);

        if ($tgl_sekarang_obj > $tgl_kembali_obj) {
            $selisih = $tgl_sekarang_obj->diff($tgl_kembali_obj);
            $hari_terlambat = $selisih->days;
            $denda = $hari_terlambat * 1000; // Hitung denda
        }

        // 3. UPDATE status peminjaman jadi 'kembali' dan isi dendanya
        $update_peminjaman = "UPDATE peminjaman SET 
                              status = 'kembali', 
                              denda = '$denda' 
                              WHERE id_peminjaman = $id_peminjaman";
        
        if ($db->query($update_peminjaman)) {
            // 4. LOGIKA: Kembalikan stok buku (Stok + 1)
            $db->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = $id_buku");

            if ($denda > 0) {
                set_flash('success', 'Berhasil', 'Buku dikembalikan. Terlambat, denda: Rp ' . number_format($denda));
            } else {
                set_flash('success', 'Berhasil', 'Buku dikembalikan tepat waktu!');
            }
        }
    }
}

// Balikkan ke halaman daftar peminjaman
header("Location: ../peminjaman/index.php");
exit;