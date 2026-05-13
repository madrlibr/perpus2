<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Laporan Perpustakaan</h1>
    <p class="text-gray-500">Cetak laporan data dalam format PDF/Print.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Cetak Data Buku -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-book"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Laporan Buku</h3>
        <p class="text-gray-500 text-sm mb-4">Mencetak seluruh daftar koleksi buku dan sisa stok.</p>
        <a href="cetak_buku.php" target="_blank" class="block text-center bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition-all">
            <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
        </a>
    </div>

    <!-- Cetak Data Anggota -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-users"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Laporan Anggota</h3>
        <p class="text-gray-500 text-sm mb-4">Mencetak daftar seluruh anggota perpustakaan yang terdaftar.</p>
        <a href="cetak_anggota.php" target="_blank" class="block text-center bg-purple-600 text-white py-2 rounded-lg font-bold hover:bg-purple-700 transition-all">
            <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
        </a>
    </div>

    <!-- Cetak Transaksi Peminjaman -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Laporan Transaksi</h3>
        <p class="text-gray-500 text-sm mb-4">Mencetak riwayat peminjaman, status, dan total denda.</p>
        <a href="cetak_transaksi.php" target="_blank" class="block text-center bg-emerald-600 text-white py-2 rounded-lg font-bold hover:bg-emerald-700 transition-all">
            <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
        </a>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>