<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

$query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
$result = $db->query($query);
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Anggota</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola data keanggotaan perpustakaan, validasi identitas, dan hak akses sirkulasi.</p>
    </div>
    <a href="tambah.php" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.98]">
        <i class="fa-solid fa-user-plus text-xs"></i> Tambah Anggota
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Nomor Identitas (NISN)</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4 text-center w-24">Gender</th>
                    <th class="px-6 py-4">Kontak Telepon</th>
                    <th class="px-6 py-4 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-600 tracking-wider">
                            <span class="bg-slate-100 px-2 py-1 rounded border border-slate-200/60">
                                <?= $row['nim_nis']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800"><?= $row['nama_anggota']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php if ($row['jenis_kelamin'] == 'L'): ?>
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-bold bg-sky-50 text-sky-600 border border-sky-200/50" title="Laki-laki">
                                    L
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200/50" title="Perempuan">
                                    P
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-slate-500 font-medium"><?= $row['no_telp']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-1.5">
                                <a href="edit.php?id=<?= $row['id_anggota']; ?>" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all" title="Edit">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <a href="hapus.php?id=<?= $row['id_anggota']; ?>" onclick="return confirm('Hapus anggota ini?')" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all" title="Hapus">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/10">
                            <i class="fa-solid fa-users-slash block text-2xl text-slate-300 mb-2"></i>
                            Belum ada data anggota database.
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