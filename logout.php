<?php
// Memulai session agar bisa menghapusnya
session_start();

// Menghapus semua variabel session
$_SESSION = [];

// Menghancurkan session secara total
session_destroy();

// Menghapus cookie session jika ada (opsional tapi lebih aman)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect ke halaman login
header("Location: login.php");
exit;