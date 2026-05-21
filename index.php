<?php
require_once 'config/database.php';
require_once 'config/functions.php';
is_logged_in();

include 'layouts/header.php';
include 'layouts/sidebar.php';

// --- AMBIL DATA ASLI DARI DATABASE ---

// 1. Total Buku
$total_buku = $db->query("SELECT COUNT(*) as total FROM buku")->fetch_assoc()['total'];

// 2. Total Anggota
$total_anggota = $db->query("SELECT COUNT(*) as total FROM anggota")->fetch_assoc()['total'];

// 3. Buku yang sedang dipinjam (Status: pinjam)
$total_dipinjam = $db->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'pinjam'")->fetch_assoc()['total'];

// 4. Total Denda yang terkumpul (Status: kembali)
$total_denda = $db->query("SELECT SUM(denda) as total FROM peminjaman WHERE status = 'kembali'")->fetch_assoc()['total'];
$total_denda = $total_denda ?? 0; // Jika null, set jadi 0

// 5. Ambil 5 Transaksi Terakhir untuk ditampilkan di tabel dashboard
$recent_trx = $db->query("SELECT peminjaman.*, anggota.nama_anggota, buku.judul 
                         FROM peminjaman 
                         JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
                         JOIN buku ON peminjaman.id_buku = buku.id_buku 
                         ORDER BY id_peminjaman DESC LIMIT 5");
?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Overview Ringkasan</h1>
    <p class="text-sm text-slate-500 mt-1">Pantau performa aktivitas, sirkulasi buku, dan total denda terkini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center gap-5 hover:shadow-md transition-all">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-book"></i>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Buku</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_buku); ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center gap-5 hover:shadow-md transition-all">
        <div class="w-12 h-12 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Anggota Aktif</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_anggota); ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center gap-5 hover:shadow-md transition-all">
        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-arrow-right-arrow-left"></i>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Sedang Dipinjam</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_dipinjam); ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center gap-5 hover:shadow-md transition-all">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Kas Denda</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-0.5">Rp <?= number_format($total_denda); ?></h3>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-800">Transaksi Terbaru</h2>
            <p class="text-xs text-slate-400 mt-0.5">5 Riwayat log aktivitas peminjaman terakhir sistem.</p>
        </div>
        <span class="flex h-2 w-2 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
        </span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Peminjam</th>
                    <th class="px-6 py-4">Judul Buku</th>
                    <th class="px-6 py-4 text-center w-36">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if($recent_trx->num_rows > 0): ?>
                    <?php while($row = $recent_trx->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-700"><?= $row['nama_anggota']; ?></td>
                        <td class="px-6 py-4 text-slate-500 font-medium"><?= $row['judul']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php if ($row['status'] == 'pinjam'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/10">
                            <i class="fa-solid fa-folder-open block text-2xl text-slate-300 mb-2"></i>
                            Belum ada rekam aktivitas peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="p-4 bg-slate-50/50 border-t border-slate-100 text-center">
        <a href="modules/peminjaman/index.php" class="text-indigo-600 text-xs font-bold hover:text-indigo-700 hover:underline inline-flex items-center gap-1">
            <span>Buka Semua Transaksi</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>