<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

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

    $sql = "INSERT INTO buku (id_kategori, id_penulis, id_penerbit, judul, tahun_terbit, stok) 
            VALUES ('$id_kat', '$id_pen', '$id_pbt', '$judul', '$tahun', '$stok')";
    
    if ($db->query($sql)) {
        set_flash('success', 'Berhasil', 'Buku baru telah ditambahkan!');
        redirect('index.php');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-4xl bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6">Tambah Koleksi Buku</h1>
    
    <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Judul Buku</label>
            <input type="text" name="judul" required placeholder="Contoh: Belajar PHP Dasar"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
            <select name="id_kategori" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="">-- Pilih Kategori --</option>
                <?php while($k = $kategori_list->fetch_assoc()): ?>
                    <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Penulis</label>
            <select name="id_penulis" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="">-- Pilih Penulis --</option>
                <?php while($p = $penulis_list->fetch_assoc()): ?>
                    <option value="<?= $p['id_penulis'] ?>"><?= $p['nama_penulis'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Penerbit</label>
            <select name="id_penerbit" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="">-- Pilih Penerbit --</option>
                <?php while($pb = $penerbit_list->fetch_assoc()): ?>
                    <option value="<?= $pb['id_penerbit'] ?>"><?= $pb['nama_penerbit'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required placeholder="2024"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                <input type="number" name="stok" required placeholder="10"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
            </div>
        </div>
        
        <div class="md:col-span-2 flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">Simpan Buku</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>