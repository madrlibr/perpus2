<?php
// config/functions.php
session_start();

// Fungsi untuk redirect halaman
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fungsi Notifikasi (Flash Message)
function set_flash($type, $title, $message) {
    $_SESSION['flash'] = [
        'type'    => $type, // success, error, warning, info
        'title'   => $title,
        'message' => $message
    ];
}

function display_flash() {
    if (isset($_SESSION['flash'])) {
        $type    = $_SESSION['flash']['type'];
        $title   = $_SESSION['flash']['title'];
        $message = $_SESSION['flash']['message'];
        
        // Warna Tailwind berdasarkan tipe
        $bgColor = ($type == 'success') ? 'bg-green-500' : 'bg-red-500';

        echo "
        <div id='notif' class='fixed top-5 right-5 $bgColor text-white px-6 py-4 rounded-lg shadow-2xl z-50 transition-all duration-500 transform translate-x-0'>
            <div class='flex items-center'>
                <div class='font-bold mr-2'>$title:</div>
                <div>$message</div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const notif = document.getElementById('notif');
                notif.style.transform = 'translateX(150%)';
                setTimeout(() => { notif.remove(); }, 500);
            }, 3000);
        </script>
        ";
        unset($_SESSION['flash']);
    }
}

// Fungsi cek login sederhana
function base_url($path = '') {
    $base = "http://localhost/perpusta"; 
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}

// Tambahkan variabel helper untuk mendeteksi folder aktif (untuk styling sidebar)
$current_uri = $_SERVER['REQUEST_URI'];

// Fungsi untuk memproteksi halaman agar wajib login
function is_logged_in() {
    if (!isset($_SESSION['login'])) {
        set_flash('error', 'Akses Ditolak', 'Silahkan login terlebih dahulu!');
        header("Location: login.php");
        exit();
    }
}

// Fungsi untuk membatasi akses role tertentu (Misal: Khusus Admin)
function admin_only() {
    if ($_SESSION['role'] !== 'admin') {
        set_flash('error', 'Akses Ditolak', 'Halaman ini hanya untuk Admin!');
        header("Location: index.php");
        exit();
    }
}