<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

$query = "SELECT peminjaman.*, anggota.nama_anggota, buku.judul 
          FROM peminjaman
          JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
          JOIN buku ON peminjaman.id_buku = buku.id_buku
          ORDER BY peminjaman.id_peminjaman DESC";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .print-area { border: none; box-shadow: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg print-area">
        <!-- Kop Laporan -->
        <div class="text-center border-b-4 border-double border-gray-800 pb-4 mb-6">
            <h1 class="text-2xl font-bold uppercase">Laporan Transaksi Perpustakaan</h1>
            <p class="text-gray-600 italic">Jalan Tech Developer No. 101, Kota Digital</p>
            <p class="text-gray-600 text-sm">Dicetak pada: <?= date('d F Y H:i') ?></p>
        </div>

        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-3 py-2 text-sm">No</th>
                    <th class="border border-gray-300 px-3 py-2 text-sm text-left">Peminjam</th>
                    <th class="border border-gray-300 px-3 py-2 text-sm text-left">Judul Buku</th>
                    <th class="border border-gray-300 px-3 py-2 text-sm">Tgl Pinjam</th>
                    <th class="border border-gray-300 px-3 py-2 text-sm">Status</th>
                    <th class="border border-gray-300 px-3 py-2 text-sm text-right">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                $total_denda = 0;
                while($row = $result->fetch_assoc()): 
                $total_denda += $row['denda'];
                ?>
                <tr>
                    <td class="border border-gray-300 px-3 py-2 text-sm text-center"><?= $no++; ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-sm"><?= $row['nama_anggota']; ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-sm"><?= $row['judul']; ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-sm text-center"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-sm text-center"><?= ucfirst($row['status']); ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-sm text-right">Rp <?= number_format($row['denda']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 font-bold">
                    <td colspan="5" class="border border-gray-300 px-3 py-2 text-right">Total Kas Denda</td>
                    <td class="border border-gray-300 px-3 py-2 text-right text-emerald-700">Rp <?= number_format($total_denda); ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Tanda Tangan -->
        <div class="mt-12 flex justify-end">
            <div class="text-center w-48">
                <p>Mengetahui,</p>
                <p class="mb-16">Petugas Perpustakaan</p>
                <p class="font-bold underline"><?= $_SESSION['nama']; ?></p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-10 flex justify-center gap-4 no-print">
            <button onclick="window.print()" class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold shadow-lg hover:bg-emerald-700">
                <i class="fa-solid fa-print mr-2"></i> Print Sekarang / Save PDF
            </button>
            <button onclick="window.close()" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-bold shadow-lg hover:bg-gray-600">
                Tutup Halaman
            </button>
        </div>
    </div>

</body>
</html>