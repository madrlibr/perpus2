<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

$id = $_GET['id'];
$data = $db->query("SELECT * FROM kategori WHERE id_kategori = $id")->fetch_assoc();

if (isset($_POST['submit'])) {
    $nama = $db->real_escape_string($_POST['nama_kategori']);
    if ($db->query("UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = $id")) {
        set_flash('success', 'Berhasil', 'Nama kategori telah diubah.');
        redirect('index.php');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-md bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6 italic">Edit Kategori</h1>
    
    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= $data['nama_kategori'] ?>" required
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" name="submit" class="bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">Update</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-6 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>