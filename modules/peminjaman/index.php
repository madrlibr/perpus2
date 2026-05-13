<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Query JOIN untuk mengambil data lengkap dari berbagai tabel
$query = "SELECT peminjaman.*, anggota.nama_anggota, buku.judul 
          FROM peminjaman
          JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
          JOIN buku ON peminjaman.id_buku = buku.id_buku
          ORDER BY peminjaman.id_peminjaman DESC";
$result = $db->query($query);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Transaksi Peminjaman</h1>
    <a href="tambah.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl shadow-lg shadow-emerald-200 transition-all">
        <i class="fa-solid fa-hand-holding-hand mr-2"></i> Pinjam Buku Baru
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-emerald-50 text-emerald-800">
            <tr>
                <th class="px-6 py-4 font-bold uppercase text-xs">Peminjam</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Judul Buku</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Tgl Pinjam</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Tgl Kembali</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Status</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-800"><?= $row['nama_anggota']; ?></td>
                    <td class="px-6 py-4 text-sm text-gray-600"><?= $row['judul']; ?></td>
                    <td class="px-6 py-4 text-center text-sm"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                    <td class="px-6 py-4 text-center text-sm"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $row['status'] == 'pinjam' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' ?>">
                            <?= ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if($row['status'] == 'pinjam'): ?>
                            <a href="../pengembalian/kembali.php?id=<?= $row['id_peminjaman']; ?>" class="bg-emerald-100 text-emerald-600 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-200 transition-all">
                                <i class="fa-solid fa-rotate-left mr-1"></i> Kembalikan
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400 text-xs italic">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat peminjaman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
include '../../layouts/footer.php';
display_flash();
?>