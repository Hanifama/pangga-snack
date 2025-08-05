<?php
$host = 'localhost';         // Server database
$user = 'root';              // Username MySQL kamu (default XAMPP/Laragon: root)
$password = '';              // Kosong kalau default XAMPP/Laragon
$database = 'panggasnack';   // Nama database kamu

// Buat koneksi
$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}

// echo "Koneksi berhasil!"; // Optional untuk testing
?>
