<?php
$host     = "localhost";
$username = "root";
$password = "Cons10DI"; // Kosongkan jika menggunakan Laragon/XAMPP default
$database = "perpusj"; // Pastikan nama DB sesuai yang kamu buat di phpMyAdmin

$db = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($db->connect_error) {
    die("Koneksi database gagal: " . $db->connect_error);
}

$db->set_charset("utf8");