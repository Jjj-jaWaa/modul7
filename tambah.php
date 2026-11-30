<?php
// ==============================================
// File  : tambah.php
// Fungsi: Form input + proses CREATE data baru
// ==============================================

// Menghubungkan halaman dengan database
include 'koneksi.php';

// ========== PROSES SIMPAN DATA ==========
// Mengecek apakah tombol submit dengan name="simpan" telah ditekan
if (isset($_POST['simpan'])) {
    // Mengambil data yang dikirim dari form melalui metode POST
    // mysqli_real_escape_string mengamankan karakter khusus (seperti tanda petik) pada input
    $nim      = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

    // Query INSERT — menyebutkan nama kolom secara eksplisit (tanpa 'id' karena AUTO_INCREMENT)
    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) 
            VALUES ('$nim', '$nama', '$jurusan', '$angkatan')";
    // Menjalankan query penyimpanan ke database
    $q   = mysqli_query($koneksi, $sql);

    // Mengecek apakah query berhasil dijalankan
    if ($q) {
        // Mengalihkan halaman kembali ke index.php sambil membawa pesan sukses
        header("Location: index.php?sukses=Sukses Mantap Hebat!");
        exit;
    } else {
        // Menyimpan pesan error jika penyimpanan gagal
        $error = "Gagal menambahkan data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Praktikum Basis Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>+ Tambah Data Mahasiswa</h1>

    <!-- Menampilkan kotak pesan error jika proses simpan gagal -->
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Form input data mahasiswa -->
    <div class="card">
        <div class="card-header">Formulir Data Mahasiswa</div>
        <div class="card-body">
            <!-- action="" berarti form diproses oleh file ini sendiri (tambah.php) -->
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" name="nim" id="nim"
                           placeholder="Contoh: 2301001" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama"
                           placeholder="Contoh: Budiono Siregar" required>
                </div>
                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan"
                           placeholder="Contoh: Kapal Lawd" required>
                </div>
                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" name="angkatan" id="angkatan"
                           placeholder="Masukkan nilai dalam rentang 1901–2155" required>
                </div>

                <!-- Tombol untuk mengirim data form -->
                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Data
                </button>
                <!-- Tombol untuk membatalkan input dan kembali ke halaman utama -->
                <a href="index.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>

</div>

</body>
</html>