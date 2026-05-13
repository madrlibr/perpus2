<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

$id = $_GET['id'];
$query_buku = "SELECT * FROM buku WHERE id_buku = $id";
$data = $db->query($query_buku)->fetch_assoc();

if (!$data) redirect('index.php');

// Ambil data untuk pilihan dropdown
$kategori_list = $db->query("SELECT * FROM kategori");
$penulis_list  = $db->query("SELECT * FROM penulis");
$penerbit_list = $db->query("SELECT * FROM penerbit");

if (isset($_POST['submit'])) {
    $judul      = $db->real_escape_string($_POST['judul']);
    $id_kat     = $_POST['id_kategori'];
    $id_pen     = $_POST['id_penulis'];
    $id_pbt     = $_POST['id_penerbit'];
    $tahun      = $_POST['tahun_terbit'];
    $stok       = $_POST['stok'];

    $sql = "UPDATE buku SET 
            id_kategori = '$id_kat', 
            id_penulis = '$id_pen', 
            id_penerbit = '$id_pbt', 
            judul = '$judul', 
            tahun_terbit = '$tahun', 
            stok = '$stok' 
            WHERE id_buku = $id";
    
    if ($db->query($sql)) {
        set_flash('success', 'Berhasil', 'Data buku berhasil diperbarui!');
        redirect('index.php');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-4xl bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex items-center gap-3 mb-6 text-amber-600">
        <i class="fa-solid fa-book-medical text-2xl"></i>
        <h1 class="text-xl font-bold text-emerald-800">Edit Data Buku</h1>
    </div>
    
    <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Judul Buku</label>
            <input type="text" name="judul" value="<?= $data['judul'] ?>" required
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
            <select name="id_kategori" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <?php while($k = $kategori_list->fetch_assoc()): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                        <?= $k['nama_kategori'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Penulis</label>
            <select name="id_penulis" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <?php while($p = $penulis_list->fetch_assoc()): ?>
                    <option value="<?= $p['id_penulis'] ?>" <?= $p['id_penulis'] == $data['id_penulis'] ? 'selected' : '' ?>>
                        <?= $p['nama_penulis'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Penerbit</label>
            <select name="id_penerbit" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <?php while($pb = $penerbit_list->fetch_assoc()): ?>
                    <option value="<?= $pb['id_penerbit'] ?>" <?= $pb['id_penerbit'] == $data['id_penerbit'] ? 'selected' : '' ?>>
                        <?= $pb['nama_penerbit'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="<?= $data['tahun_terbit'] ?>" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                <input type="number" name="stok" value="<?= $data['stok'] ?>" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
            </div>
        </div>
        
        <div class="md:col-span-2 flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">Update Buku</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>