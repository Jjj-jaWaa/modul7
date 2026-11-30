<?php
// ==============================================
// File  : koneksi.php
// Fungsi: Menghubungkan PHP ke database MySQL
// ==============================================

// Konfigurasi kredensial server database
$host   = "localhost";      // Alamat host server database (lokal di Laragon/XAMPP)
$user   = "root";           // Username default MySQL
$pass   = "";               // Password default MySQL (kosong pada instalasi lokal)
$db     = "db_mahasiswa";   // Nama database yang digunakan

// Membuat koneksi ke server MySQL menggunakan fungsi mysqli_connect
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi ke database berhasil atau gagal
if (!$koneksi) {
    // Menghentikan eksekusi script dan menampilkan pesan penyebab gagal koneksi
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>