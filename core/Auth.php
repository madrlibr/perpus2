<?php
require_once '../config/database.php';
require_once '../config/functions.php';

if (isset($_POST['login'])) {
    $username = $db->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username
    $sql  = "SELECT * FROM users WHERE username = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password yang di-hash
        if (password_verify($password, $user['password'])) {
            // Set Session
            $_SESSION['login']    = true;
            $_SESSION['user_id']  = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama']     = $user['nama_lengkap'];
            $_SESSION['role']     = $user['role'];

            set_flash('success', 'Berhasil', 'Selamat datang kembali, ' . $user['nama_lengkap']);
            redirect('../index.php');
        } else {
            set_flash('error', 'Gagal', 'Password yang Anda masukkan salah!');
            redirect('../login.php');
        }
    } else {
        set_flash('error', 'Gagal', 'Username tidak ditemukan!');
        redirect('../login.php');
    }
} else {
    // Jika mencoba akses langsung ke file ini tanpa tombol login
    redirect('../login.php');
}