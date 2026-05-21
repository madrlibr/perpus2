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

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Koleksi Buku</h1>
    <p class="text-sm text-slate-500 mt-1">Tambahkan entitas buku baru ke dalam database sistem.</p>
</div>

<div class="max-w-3xl bg-white p-8 rounded-2xl shadow-sm border border-slate-200/60">
    <form action="" method="POST" class="space-y-6">
        <div>
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Judul Buku</label>
            <input type="text" name="judul" required placeholder="Contoh: Belajar PHP Dasar Modern"
                class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-400">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kategori</label>
                <select name="id_kategori" required class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
                    <option value="" class="text-slate-400">-- Pilih Kategori --</option>
                    <?php while($k = $kategori_list->fetch_assoc()): ?>
                        <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Penulis</label>
                <select name="id_penulis" required class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
                    <option value="" class="text-slate-400">-- Pilih Penulis --</option>
                    <?php while($p = $penulis_list->fetch_assoc()): ?>
                        <option value="<?= $p['id_penulis'] ?>"><?= $p['nama_penulis'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Penerbit</label>
                <select name="id_penerbit" required class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
                    <option value="" class="text-slate-400">-- Pilih Penerbit --</option>
                    <?php while($pb = $penerbit_list->fetch_assoc()): ?>
                        <option value="<?= $pb['id_penerbit'] ?>"><?= $pb['nama_penerbit'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-5 max-w-md">
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required placeholder="2026"
                    class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Stok Koleksi</label>
                <input type="number" name="stok" required placeholder="10"
                    class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-400">
            </div>
        </div>
        
        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
            <button type="submit" name="submit" class="bg-indigo-600 text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.98]">
                Simpan Buku
            </button>
            <a href="index.php" class="bg-slate-100 text-slate-600 text-sm font-semibold px-6 py-2.5 rounded-xl hover:bg-slate-200 transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>