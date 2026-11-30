<?php
// ==============================================
// File  : hapus.php
// Fungsi: Proses DELETE data mahasiswa
// ==============================================

// Menghubungkan file dengan database
include 'koneksi.php';

// Mengecek apakah parameter 'id' diterima melalui URL (contoh: hapus.php?id=1)
if (isset($_GET['id'])) {
    // Mengambil nilai id yang akan dihapus
    $id = $_GET['id'];

    // Query DELETE untuk menghapus baris data sesuai id yang dipilih
    $sql = "DELETE FROM mahasiswa WHERE id = '$id'";
    // Menjalankan query penghapusan ke database
    $q   = mysqli_query($koneksi, $sql);

    // Mengecek apakah penghapusan berhasil dijalankan
    if ($q) {
        // Mengalihkan kembali ke index.php dengan pesan sukses
        header("Location: index.php?sukses=Data berhasil dihapus!");
        exit;
    } else {
        // Mengalihkan kembali ke index.php dengan pesan gagal
        header("Location: index.php?error=Gagal menghapus data!");
        exit;
    }
} else {
    // Jika file diakses langsung tanpa parameter id, kembalikan ke index.php
    header("Location: index.php");
    exit;
}
?>