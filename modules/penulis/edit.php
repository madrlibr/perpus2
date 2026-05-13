<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

$id = $_GET['id'];
$query = "SELECT * FROM penulis WHERE id_penulis = $id";
$data = $db->query($query)->fetch_assoc();

if (isset($_POST['submit'])) {
    $nama = $db->real_escape_string($_POST['nama_penulis']);
    $bio = $db->real_escape_string($_POST['bio']);

    $sql = "UPDATE penulis SET nama_penulis = '$nama', bio = '$bio' WHERE id_penulis = $id";
    
    if ($db->query($sql)) {
        set_flash('success', 'Berhasil', 'Data penulis berhasil diperbarui!');
        redirect('index.php');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-2xl bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6 italic">Edit penulis</h1>
    
    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-semibold mb-2">Nama penulis</label>
            <input type="text" name="nama_penulis" value="<?= $data['nama_penulis'] ?>" required
                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-semibold mb-2">Biografi penulis</label>
            <textarea name="bio" rows="4"
                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:border-emerald-500 transition-all"><?= $data['bio'] ?></textarea>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-600 shadow-lg shadow-emerald-200 transition-all">Update</button>
            <a href="<?= base_url('modules/penulis/index.php') ?>" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg font-bold hover:bg-gray-200 transition-all">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>