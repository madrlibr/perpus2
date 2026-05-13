<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

// Ambil data Anggota dan Buku yang stoknya > 0
$anggota_list = $db->query("SELECT * FROM anggota ORDER BY nama_anggota ASC");
$buku_list    = $db->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC");

if (isset($_POST['submit'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku    = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $status     = 'pinjam';

    // 1. Masukkan ke tabel peminjaman
    $sql = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
            VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', '$status')";
    
    if ($db->query($sql)) {
        // 2. LOGIKA: Kurangi stok buku
        $db->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");
        
        set_flash('success', 'Berhasil', 'Peminjaman berhasil dicatat, stok buku berkurang.');
        redirect('index.php');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-2xl bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6">Form Pinjam Buku</h1>
    
    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Anggota (Peminjam)</label>
            <select name="id_anggota" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="">-- Pilih Anggota --</option>
                <?php while($a = $anggota_list->fetch_assoc()): ?>
                    <option value="<?= $a['id_anggota'] ?>"><?= $a['nim_nis'] ?> - <?= $a['nama_anggota'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Buku yang Dipinjam</label>
            <select name="id_buku" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="">-- Pilih Buku --</option>
                <?php while($b = $buku_list->fetch_assoc()): ?>
                    <option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Batas Kembali</label>
                <input type="date" name="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <p class="text-[10px] text-emerald-600 mt-1">*Default pinjam adalah 7 hari</p>
            </div>
        </div>
        
        <div class="flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">Proses Pinjam</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>