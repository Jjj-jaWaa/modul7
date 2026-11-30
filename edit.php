<?php
// ==============================================
// File  : edit.php
// Fungsi: Form edit + proses UPDATE data
// ==============================================

// Menghubungkan halaman dengan database
include 'koneksi.php';

// ========== AMBIL DATA YANG AKAN DIEDIT ==========
// Mengecek apakah parameter 'id' dikirim melalui URL (contoh: edit.php?id=1)
if (isset($_GET['id'])) {
    // Menyimpan nilai id dari URL
    $id  = $_GET['id'];
    // Query SELECT untuk mengambil 1 baris data yang sesuai dengan id tersebut
    $sql = "SELECT * FROM mahasiswa WHERE id = '$id'";
    $q   = mysqli_query($koneksi, $sql);
    // Mengambil hasil query ke dalam array asosiatif/numerik
    $r   = mysqli_fetch_array($q);

    // Jika data dengan id tersebut tidak ditemukan di database
    if (!$r) {
        header("Location: index.php?error=Data tidak ditemukan!");
        exit;
    }
} else {
    // Jika halaman diakses langsung tanpa parameter id, kembalikan ke index.php
    header("Location: index.php");
    exit;
}

// ========== PROSES UPDATE DATA ==========
// Mengecek apakah tombol submit dengan name="update" telah ditekan
if (isset($_POST['update'])) {
    // Mengambil nilai terbaru yang diinputkan pengguna pada form
    $nim      = $_POST['nim'];
    $nama     = $_POST['nama'];
    $jurusan  = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];

    // Query UPDATE untuk memperbarui data berdasarkan id yang sedang diedit
    $sql = "UPDATE mahasiswa SET
                nim      = '$nim',
                nama     = '$nama',
                jurusan  = '$jurusan',
                angkatan = '$angkatan'
            WHERE id = '$id'";
    // Menjalankan query pembaruan data
    $q   = mysqli_query($koneksi, $sql);

    // Mengecek apakah proses update berhasil
    if ($q) {
        // Kembali ke halaman utama dengan notifikasi sukses
        header("Location: index.php?sukses=Data berhasil diupdate!");
        exit;
    } else {
        // Menyimpan pesan error jika update gagal
        $error = "Gagal mengupdate data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Praktikum Basis Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Edit Data Mahasiswa</h1>

    <!-- Menampilkan pesan error jika proses update gagal -->
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Form edit — kolom input otomatis terisi dengan data lama dari variabel $r -->
    <div class="card">
        <div class="card-header">Edit Mahasiswa (ID: <?php echo $r['id']; ?>)</div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <!-- Atribut value menampilkan nilai NIM lama -->
                    <input type="text" name="nim" id="nim"
                           value="<?php echo $r['nim']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama"
                           value="<?php echo $r['nama']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan"
                           value="<?php echo $r['jurusan']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" name="angkatan" id="angkatan"
                           value="<?php echo $r['angkatan']; ?>" required>
                </div>

                <!-- Tombol untuk menyimpan perubahan -->
                <button type="submit" name="update" class="btn btn-primary">
                    Update Data
                </button>
                <!-- Tombol batal untuk kembali tanpa menyimpan perubahan -->
                <a href="index.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>

</div>

</body>
</html>