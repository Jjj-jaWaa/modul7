<?php
// ==============================================
// File  : index.php
// Fungsi: Halaman utama — menampilkan data (READ)
// ==============================================

// Menghubungkan halaman ini dengan database melalui koneksi.php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Mengatur tampilan agar responsif di berbagai ukuran layar -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Praktikum Basis Data</title>
    <!-- Memanggil file CSS eksternal untuk mengatur tampilan -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Data Mahasiswa</h1>

    <!-- ========== PESAN SUKSES / ERROR ========== -->
    <!-- Menampilkan notifikasi sukses jika terdapat parameter 'sukses' di URL -->
    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert alert-success">
            <!-- htmlspecialchars mencegah eksekusi kode HTML/XSS dari parameter URL -->
            <?php echo htmlspecialchars($_GET['sukses']); ?>
        </div>
    <?php endif; ?>

    <!-- Menampilkan notifikasi error jika terdapat parameter 'error' di URL -->
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- ========== TOMBOL TAMBAH DATA ========== -->
    <div style="margin-bottom: 15px;">
        <!-- Mengarahkan pengguna ke halaman formulir tambah data -->
        <a href="tambah.php" class="btn btn-success">+ Tambah Data</a>
    </div>

    <!-- ========== TABEL DATA MAHASISWA ========== -->
    <div class="card">
        <div class="card-header">Daftar Data Mahasiswa</div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query SELECT untuk mengambil seluruh data mahasiswa diurutkan dari ID terbaru
                    $sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
                    // Menjalankan query ke database
                    $q   = mysqli_query($koneksi, $sql);
                    // Variabel counter untuk penomoran baris tabel di tampilan
                    $no  = 1;

                    // Mengecek apakah terdapat data di dalam tabel mahasiswa
                    if (mysqli_num_rows($q) > 0) {
                        // Melakukan perulangan untuk mengambil setiap baris data sebagai array
                        while ($r = mysqli_fetch_array($q)) {
                    ?>
                    <tr>
                        <!-- Menampilkan nomor urut lalu menambah nilainya (+1) -->
                        <td><?php echo $no++; ?></td>
                        <!-- Menampilkan isi masing-masing kolom dari database -->
                        <td><?php echo $r['nim']; ?></td>
                        <td><?php echo $r['nama']; ?></td>
                        <td><?php echo $r['jurusan']; ?></td>
                        <td><?php echo $r['angkatan']; ?></td>
                        <td class="aksi">
                            <!-- Tombol EDIT — mengirim parameter id data melalui URL ke edit.php -->
                            <a href="edit.php?id=<?php echo $r['id']; ?>"
                               class="btn btn-warning">Edit</a>

                            <!-- Tombol HAPUS — menampilkan dialog konfirmasi sebelum menuju hapus.php -->
                            <a href="hapus.php?id=<?php echo $r['id']; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('rill kah cuy?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        // Jika jumlah baris 0 (tabel kosong), tampilkan pesan informasi
                    ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#999;">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div> <!-- end container -->

</body>
</html>