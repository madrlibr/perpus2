<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Ambil data penulis
$query = "SELECT * FROM penerbit ORDER BY id_penerbit DESC";
$result = $db->query($query);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Manajemen Penerbit</h1>
    <a href="tambah.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg shadow-md transition-all">
        <i class="fa-solid fa-plus mr-2"></i> Tambah Penerbit
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-emerald-50 text-emerald-800">
            <tr>
                <th class="px-6 py-4 font-bold uppercase text-sm">No</th>
                <th class="px-6 py-4 font-bold uppercase text-sm">Nama Penerbit</th>
                <th class="px-6 py-4 font-bold uppercase text-sm">Alamat</th>
                <th class="px-6 py-4 font-bold uppercase text-sm text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-600"><?= $no++; ?></td>
                    <td class="px-6 py-4 font-medium text-gray-800"><?= $row['nama_penerbit']; ?></td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?= $row['alamat_penerbit'] ?: '-'; ?></td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="edit.php?id=<?= $row['id_penerbit']; ?>" class="bg-blue-100 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-200 transition-all">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id_penerbit']; ?>" onclick="return confirm('Yakin ingin menghapus penerbit ini?')" class="bg-red-100 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-200 transition-all">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data penerbit.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
include '../../layouts/footer.php';
display_flash();
?>