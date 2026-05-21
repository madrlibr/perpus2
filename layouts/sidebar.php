<?php
// Logika deteksi halaman aktif (Tetap dipertahankan)
$current_page = basename($_SERVER['PHP_SELF']);
$current_module = basename(dirname($_SERVER['PHP_SELF']));
?>

<aside class="w-64 bg-slate-950 text-slate-400 flex-shrink-0 shadow-2xl border-r border-slate-800 min-h-screen sticky top-0 flex flex-col justify-between">
    <div>
        <div class="p-6 border-b border-slate-900 flex items-center justify-between">
            <h1 class="text-xl font-bold flex items-center gap-2 tracking-tight text-white">
                <span class="p-2 bg-indigo-600 text-white rounded-xl shadow-lg shadow-indigo-500/30">
                    <i class="fa-solid fa-book-open"></i>
                </span>
                <span>PERPUS<span class="text-indigo-500 font-black">.</span></span>
            </h1>
        </div>

        <nav class="mt-6 px-4 space-y-1.5">
            <a href="<?= base_url('index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_page == 'index.php' && $current_module == 'perpusta') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-chart-pie w-5 text-base"></i> Dashboard
            </a>

            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider px-4 pt-4 pb-1">Master Data</div>
            
            <a href="<?= base_url('modules/buku/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'buku') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-book w-5"></i> Data Buku
            </a>

            <a href="<?= base_url('modules/penulis/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'penulis') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-pen-nib w-5"></i> Penulis
            </a>

            <a href="<?= base_url('modules/penerbit/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'penerbit') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-building w-5"></i> Penerbit
            </a>

            <a href="<?= base_url('modules/anggota/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'anggota') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-users w-5"></i> Anggota
            </a>

            <a href="<?= base_url('modules/kategori/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'kategori') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-tags w-5"></i> Kategori
            </a>

            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider px-4 pt-4 pb-1">Transaksi</div>
            
            <a href="<?= base_url('modules/peminjaman/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'peminjaman') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-arrow-right-arrow-left w-5"></i> Peminjaman
            </a>

            <a href="<?= base_url('modules/pengembalian/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'pengembalian') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-clock-rotate-left w-5"></i> Pengembalian
            </a>

            <a href="<?= base_url('modules/laporan/index.php') ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium <?= ($current_module == 'laporan') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/20 font-semibold' : 'hover:bg-slate-900 hover:text-slate-200' ?>">
                <i class="fa-solid fa-file-invoice-dollar w-5"></i> Laporan
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-slate-900">
        <a href="<?= base_url('logout.php') ?>" 
           onclick="return confirm('Apakah kamu yakin ingin keluar?')"
           class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm">
            <i class="fa-solid fa-right-from-bracket text-xs"></i> <span>Keluar Sistem</span>
        </a>
    </div>
</aside>

<div class="flex-1 flex flex-col min-w-0 overflow-hidden">
    <header class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-8 shadow-sm">
        <div class="text-sm text-slate-500 font-medium">
            Sesi aktif sebagai: <span class="text-slate-800 font-semibold ml-1 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200"><?= $_SESSION['nama'] ?></span>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-violet-500 flex items-center justify-center text-white text-xs font-bold shadow-md shadow-indigo-500/20">
                <?= strtoupper(substr($_SESSION['nama'], 0, 2)) ?>
            </div>
        </div>
    </header>
    
    <main class="p-8 bg-slate-50/50 min-h-[calc(100vh-4rem)]">