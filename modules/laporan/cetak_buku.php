<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

// Perbaikan Query: Menggabungkan tabel buku dengan penulis dan penerbit
$query = "SELECT buku.*, penulis.nama_penulis, penerbit.nama_penerbit 
          FROM buku
          JOIN penulis ON buku.id_penulis = penulis.id_penulis
          JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
          ORDER BY buku.judul ASC";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } body { background: white; } }
    </style>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg border border-gray-200">
        <!-- Kop Laporan -->
        <div class="text-center border-b-4 border-double border-gray-800 pb-4 mb-6">
            <h1 class="text-2xl font-bold uppercase text-gray-800">Laporan Inventaris Buku</h1>
            <p class="text-gray-600 italic text-sm">Sistem Informasi Perpustakaan Digital</p>
            <p class="text-gray-500 text-xs mt-1">Tanggal Cetak: <?= date('d/m/Y H:i') ?></p>
        </div>

        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="border border-gray-400 px-3 py-2 text-sm w-12 text-center">No</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm text-left">Judul Buku</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm text-left">Penulis</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm text-left">Penerbit</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm w-20 text-center">Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                <tr class="text-gray-800">
                    <td class="border border-gray-400 px-3 py-2 text-sm text-center"><?= $no++; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm font-semibold"><?= $row['judul']; ?></td>
                    <!-- Menampilkan Nama, bukan ID -->
                    <td class="border border-gray-400 px-3 py-2 text-sm"><?= $row['nama_penulis']; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm"><?= $row['nama_penerbit']; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm text-center <?= $row['stok'] <= 2 ? 'text-red-600 font-bold' : '' ?>">
                        <?= $row['stok']; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Tanda Tangan -->
        <div class="mt-12 flex justify-end">
            <div class="text-center w-56">
                <p class="text-sm">Dicetak Oleh,</p>
                <p class="text-sm mb-16 text-gray-500">Administrator Perpustakaan</p>
                <p class="font-bold underline text-gray-800"><?= $_SESSION['nama']; ?></p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-10 flex justify-center gap-4 no-print">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition-all shadow-md">
                Print / Simpan PDF
            </button>
            <button onclick="window.close()" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-600 shadow-md">Tutup</button>
        </div>
    </div>
</body>
</html>