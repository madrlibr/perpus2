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

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Koleksi Buku</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola daftar pustaka, informasi penerbit, dan kontrol ketersediaan stok.</p>
    </div>
    <a href="tambah.php" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.98]">
        <i class="fa-solid fa-plus text-xs"></i> Tambah Buku
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Informasi Buku</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Penulis</th>
                    <th class="px-6 py-4 text-center w-28">Stok</th>
                    <th class="px-6 py-4 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800"><?= $row['judul']; ?></div>
                            <div class="text-xs text-slate-400 font-medium mt-0.5 uppercase tracking-wide"><?= $row['nama_penerbit']; ?> &bull; <?= $row['tahun_terbit']; ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-slate-100 text-slate-700 text-xs font-medium px-2.5 py-1 rounded-md border border-slate-200/40">
                                <?= $row['nama_kategori']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500 font-medium"><?= $row['nama_penulis']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php if ($row['stok'] > 0): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                    <?= $row['stok']; ?> Pcs
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/50">
                                    Habis
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-1.5">
                                <a href="edit.php?id=<?= $row['id_buku']; ?>" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all" title="Edit">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <a href="hapus.php?id=<?= $row['id_buku']; ?>" onclick="return confirm('Hapus buku ini?')" class="p-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all" title="Hapus">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/10">
                            <i class="fa-solid fa-inbox block text-2xl text-slate-300 mb-2"></i>
                            Belum ada koleksi buku terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>