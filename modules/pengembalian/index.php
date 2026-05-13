<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Ambil data yang statusnya sudah 'kembali'
$query = "SELECT peminjaman.*, anggota.nama_anggota, buku.judul 
          FROM peminjaman
          JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
          JOIN buku ON peminjaman.id_buku = buku.id_buku
          WHERE peminjaman.status = 'kembali'
          ORDER BY peminjaman.id_peminjaman DESC";
$result = $db->query($query);
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Riwayat Pengembalian</h1>
    <p class="text-gray-500 text-sm">Daftar buku yang telah dikembalikan beserta catatan denda.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-emerald-50 text-emerald-800">
            <tr>
                <th class="px-6 py-4 font-bold uppercase text-xs">Peminjam</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Judul Buku</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Batas Kembali</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Denda</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-800"><?= $row['nama_anggota']; ?></td>
                    <td class="px-6 py-4 text-sm text-gray-600"><?= $row['judul']; ?></td>
                    <td class="px-6 py-4 text-center text-sm text-red-500 font-medium">
                        <?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if($row['denda'] > 0): ?>
                            <span class="text-red-600 font-bold">Rp <?= number_format($row['denda']); ?></span>
                        <?php else: ?>
                            <span class="text-emerald-600">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold">Selesai</span>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat pengembalian.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
include '../../layouts/footer.php';
display_flash();
?>