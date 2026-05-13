<?php
// Logika sederhana untuk mendeteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
$current_module = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Sidebar -->
<aside class="w-64 bg-[#98FFD9] text-emerald-900 flex-shrink-0 shadow-xl border-r border-emerald-100 min-h-screen sticky top-0">
    <div class="p-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 italic">
            <i class="fa-solid fa-book-open"></i> PERPUS
        </h1>
    </div>

    <nav class="mt-4 px-4 space-y-2">
        <!-- Dashboard -->
        <a href="<?= base_url('index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_page == 'index.php' && $current_module == 'perpusta') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-house w-5"></i> Dashboard
        </a>

        <div class="text-[10px] font-bold text-emerald-800 uppercase px-3 mt-6 mb-2">Master Data</div>
        
        <!-- Data Buku -->
        <a href="<?= base_url('modules/buku/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'buku') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-book w-5"></i> Data Buku
        </a>

        <!-- Penulis -->
        <a href="<?= base_url('modules/penulis/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'penulis') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-pen-nib w-5"></i> Penulis
        </a>

        <!-- Penerbit -->
        <a href="<?= base_url('modules/penerbit/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'penerbit') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-building w-5"></i> Penerbit
        </a>

        <!-- Anggota -->
        <a href="<?= base_url('modules/anggota/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'anggota') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-users w-5"></i> Anggota
        </a>

        <a href="<?= base_url('modules/kategori/index.php') ?>" 
            class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'kategori') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
                <i class="fa-solid fa-line w-5"></i> Kategori
        </a>

        <div class="text-[10px] font-bold text-emerald-800 uppercase px-3 mt-6 mb-2">Transaksi</div>
        
        <a href="<?= base_url('modules/peminjaman/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'peminjaman') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-retweet w-5"></i> Peminjaman
        </a>

        <a href="<?= base_url('modules/pengembalian/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'pengembalian') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-retweet w-5"></i> Pengembalian
        </a>

        <a href="<?= base_url('modules/laporan/index.php') ?>" 
           class="flex items-center gap-3 p-3 rounded-lg transition-all font-bold <?= ($current_module == 'laporan') ? 'bg-emerald-400 text-white shadow-md' : 'hover:bg-emerald-100 text-emerald-800' ?>">
            <i class="fa-solid fa-pencil w-5"></i> Laporan
        </a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
        <?php endif; ?>

        <div class="pt-10">
            <a href="<?= base_url('logout.php') ?>" class="flex items-center gap-3 p-3 rounded-lg bg-emerald-800 text-white hover:bg-emerald-900 transition-all font-bold shadow-md">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar
            </a>
        </div>
    </nav>
</aside>

<!-- Bagian Kanan (Konten Utama) -->
<div class="flex-1 flex flex-col min-w-0 overflow-hidden">
    <!-- Topbar -->
    <header class="h-16 bg-white border-b flex items-center justify-between px-8 shadow-sm">
        <div class="text-gray-500">
            Selamat datang, <span class="text-emerald-700 font-bold"><?= $_SESSION['nama'] ?></span>
        </div>
    </header>
    
    <!-- Area Konten -->
    <main class="p-8">