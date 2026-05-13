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

<!-- Header Welcome -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-emerald-800 italic">Selamat Datang, <?= $_SESSION['nama']; ?>!</h1>
    <p class="text-gray-500">Berikut adalah ringkasan aktivitas perpustakaan hari ini.</p>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Card Total Buku -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-emerald-50 flex items-center gap-5">
        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fa-solid fa-book"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Buku</p>
            <h3 class="text-2xl font-bold text-gray-800"><?= number_format($total_buku); ?></h3>
        </div>
    </div>

    <!-- Card Total Anggota -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-emerald-50 flex items-center gap-5">
        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Anggota</p>
            <h3 class="text-2xl font-bold text-gray-800"><?= number_format($total_anggota); ?></h3>
        </div>
    </div>

    <!-- Card Sedang Dipinjam -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-emerald-50 flex items-center gap-5">
        <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fa-solid fa-hand-holding-hand"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Dipinjam</p>
            <h3 class="text-2xl font-bold text-gray-800"><?= number_format($total_dipinjam); ?></h3>
        </div>
    </div>

    <!-- Card Total Denda -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-emerald-50 flex items-center gap-5">
        <div class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Denda</p>
            <h3 class="text-2xl font-bold text-gray-800">Rp <?= number_format($total_denda); ?></h3>
        </div>
    </div>
</div>

<!-- Recent Activity Table -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50">
        <h2 class="text-lg font-bold text-gray-800">Transaksi Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4">Peminjam</th>
                    <th class="px-6 py-4">Judul Buku</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if($recent_trx->num_rows > 0): ?>
                    <?php while($row = $recent_trx->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800"><?= $row['nama_anggota']; ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= $row['judul']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?= $row['status'] == 'pinjam' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">Belum ada aktivitas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-4 bg-gray-50 text-center">
        <a href="modules/peminjaman/index.php" class="text-emerald-600 text-sm font-bold hover:underline">Lihat Semua Transaksi</a>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>