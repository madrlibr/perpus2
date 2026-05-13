<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
is_logged_in();

if (isset($_POST['submit'])) {
    $nisn   = $db->real_escape_string($_POST['nim_nis']);
    $nama   = $db->real_escape_string($_POST['nama_anggota']);
    $jk     = $_POST['jenis_kelamin'];
    $telp   = $db->real_escape_string($_POST['no_telp']);
    $alamat = $db->real_escape_string($_POST['alamat']);

    $sql = "INSERT INTO anggota (nim_nis, nama_anggota, jenis_kelamin, no_telp, alamat) 
            VALUES ('$nisn', '$nama', '$jk', '$telp', '$alamat')";
    
    if ($db->query($sql)) {
        set_flash('success', 'Berhasil', 'Anggota baru berhasil didaftarkan!');
        redirect('index.php');
    } else {
        set_flash('error', 'Gagal', 'NISN sudah terdaftar atau terjadi error!');
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="max-w-3xl bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-6">Tambah Anggota Baru</h1>
    
    <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">NISN</label>
            <input type="number" name="nim_nis" required placeholder="Contoh: 00123456"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
            <input type="text" name="nama_anggota" required placeholder="Nama Siswa"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon</label>
            <input type="text" name="no_telp" placeholder="08xxxx"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all">
        </div>
        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" placeholder="Alamat rumah..."
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-all"></textarea>
        </div>
        
        <div class="md:col-span-2 flex gap-3 pt-4">
            <button type="submit" name="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">Daftarkan</button>
            <a href="index.php" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>