<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_POST['submit'])) {
    $nama = $db->real_escape_string($_POST['nama_penerbit']);
    $alamat  = $db->real_escape_string($_POST['alamat_penerbit']);

    $sql = "INSERT INTO penerbit (nama_penerbit, alamat_penerbit) VALUES ('$nama', '$alamat')";
    
    if ($db->query($sql)) {
        set_flash('success', 'Berhasil', 'Data penerbit berhasil ditambahkan!');
        redirect('index.php');
    } else {
        set_flash('error', 'Gagal', 'Terjadi kesalahan: ' . $db->error);
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-2xl bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6">Tambah penerbit Baru</h1>
    
    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-semibold mb-2">Nama penerbit</label>
            <input type="text" name="nama_penerbit" required
                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-semibold mb-2">Alamat</label>
            <textarea name="alamat_penerbit" rows="4"
                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:border-emerald-500 transition-all"></textarea>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-600 transition-all">Simpan</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg font-bold hover:bg-gray-200 transition-all">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>