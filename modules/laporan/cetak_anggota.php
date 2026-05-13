<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

$query = "SELECT * FROM anggota ORDER BY nama_anggota ASC";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Anggota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } body { background: white; } }
    </style>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg border border-gray-200">
        <!-- Kop Laporan -->
        <div class="text-center border-b-4 border-double border-purple-800 pb-4 mb-6">
            <h1 class="text-2xl font-bold uppercase text-purple-900">Laporan Data Anggota</h1>
            <p class="text-gray-600 italic text-sm">Daftar Member Aktif Perpustakaan Digital</p>
            <p class="text-gray-500 text-xs mt-1">Update: <?= date('d F Y') ?></p>
        </div>

        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr class="bg-purple-50 text-purple-900">
                    <th class="border border-gray-400 px-3 py-2 text-sm w-12 text-center">No</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm text-left">Nama Lengkap</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm">No. Telp</th>
                    <th class="border border-gray-400 px-3 py-2 text-sm text-left">Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                <tr class="text-gray-800 hover:bg-gray-50">
                    <td class="border border-gray-400 px-3 py-2 text-sm text-center"><?= $no++; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm font-semibold italic"><?= $row['nama_anggota']; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm text-center"><?= $row['no_telp']; ?></td>
                    <td class="border border-gray-400 px-3 py-2 text-sm"><?= $row['alamat']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Tanda Tangan -->
        <div class="mt-12 flex justify-end text-gray-800">
            <div class="text-center w-56">
                <p class="text-sm">Mengetahui,</p>
                <p class="text-sm mb-16">Petugas Perpustakaan</p>
                <p class="font-bold border-b border-gray-800 inline-block px-4"><?= $_SESSION['nama']; ?></p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-10 flex justify-center gap-4 no-print">
            <button onclick="window.print()" class="bg-purple-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-purple-700 transition-all shadow-md">
                Cetak Laporan
            </button>
            <button onclick="window.close()" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-600 shadow-md">Tutup</button>
        </div>
    </div>
</body>
</html>