<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

$query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
$result = $db->query($query);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-emerald-800">Manajemen Anggota</h1>
    <a href="tambah.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl shadow-lg shadow-emerald-200 transition-all">
        <i class="fa-solid fa-user-plus mr-2"></i> Tambah Anggota
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-emerald-50 text-emerald-800">
            <tr>
                <th class="px-6 py-4 font-bold uppercase text-xs">NISN</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Nama Lengkap</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">L/P</th>
                <th class="px-6 py-4 font-bold uppercase text-xs">Telepon</th>
                <th class="px-6 py-4 font-bold uppercase text-xs text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-6 py-4 font-mono text-sm text-emerald-700"><?= $row['nim_nis']; ?></td>
                    <td class="px-6 py-4 font-semibold text-gray-800"><?= $row['nama_anggota']; ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-md text-xs font-bold <?= $row['jenis_kelamin'] == 'L' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' ?>">
                            <?= $row['jenis_kelamin']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600 text-sm"><?= $row['no_telp']; ?></td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="edit.php?id=<?= $row['id_anggota']; ?>" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition-all">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id_anggota']; ?>" onclick="return confirm('Hapus anggota ini?')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data anggota.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
include '../../layouts/footer.php';
display_flash();
?>