<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Ambil data penerbit
$query = "SELECT * FROM penerbit ORDER BY id_penerbit DESC";
$result = $db->query($query);
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Penerbit</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola daftar perusahaan penerbitan, distribusi logistik buku, dan lokasi asal ringkas.</p>
    </div>
    <a href="tambah.php" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 tracking-wide transition-all active:scale-[0.98]">
        <i class="fa-solid fa-plus text-xs"></i> Tambah Penerbit
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 w-20 text-center">No</th>
                    <th class="px-6 py-4 w-72">Nama Penerbit</th>
                    <th class="px-6 py-4">Alamat Operasional</th>
                    <th class="px-6 py-4 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if ($result->num_rows > 0): ?>
                    <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-6 py-4 text-center font-medium text-slate-400 text-xs"><?= $no++; ?></td>
                        <td class="px-6 py-4 font-semibold text-slate-800"><?= $row['nama_penerbit']; ?></td>
                        <td class="px-6 py-4 text-slate-500 font-medium max-w-md truncate">
                            <?= $row['alamat_penerbit'] ? $row['alamat_penerbit'] : '<span class="text-slate-300 italic font-normal text-xs">Alamat belum diisi</span>'; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-1.5">
                                <a href="edit.php?id=<?= $row['id_penerbit']; ?>" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all" title="Edit">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <a href="hapus.php?id=<?= $row['id_penerbit']; ?>" onclick="return confirm('Yakin ingin menghapus penerbit ini?')" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all" title="Hapus">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/10">
                            <i class="fa-solid fa-building-shield block text-2xl text-slate-300 mb-2"></i>
                            Belum ada entitas penerbit terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include '../../layouts/footer.php';
display_flash();
?>