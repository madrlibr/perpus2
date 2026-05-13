<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Query SQL dengan JOIN untuk mengambil nama dari tabel relasi
$query = "SELECT buku.*, kategori.nama_kategori, penulis.nama_penulis, penerbit.nama_penerbit 
          FROM buku
          JOIN kategori ON buku.id_kategori = kategori.id_kategori
          JOIN penulis ON buku.id_penulis = penulis.id_penulis
          JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
          ORDER BY buku.id_buku DESC";
$result = $db->query($query);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Koleksi Buku</h1>
    <a href="tambah.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl shadow-lg shadow-emerald-200 transition-all">
        <i class="fa-solid fa-plus mr-2"></i> Tambah Buku
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-emerald-50 text-emerald-800">
            <tr>
                <th class="px-6 py-4 font-bold uppercase text-xs">Judul</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Kategori</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Penulis</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Stok</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800"><?= $row['judul']; ?></div>
                        <div class="text-xs text-gray-500 uppercase"><?= $row['nama_penerbit']; ?> (<?= $row['tahun_terbit']; ?>)</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600"><?= $row['nama_kategori']; ?></td>
                    <td class="px-6 py-4 text-sm text-gray-600"><?= $row['nama_penulis']; ?></td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-bold <?= $row['stok'] > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $row['stok']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="edit.php?id=<?= $row['id_buku']; ?>" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id_buku']; ?>" onclick="return confirm('Hapus buku ini?')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada koleksi buku.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../../layouts/footer.php'; ?>