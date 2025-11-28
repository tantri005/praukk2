<?php
include 'config.php';

if (isset($_POST['simpan'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['Kode_brg']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['Nama_brg']);
    $merk = mysqli_real_escape_string($koneksi, $_POST['Merk_brg']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['Harga_brg']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['Stok_brg']);

    // 🔍 Cek dulu apakah kode barang sudah ada
    $cek = mysqli_query($koneksi, "SELECT Kode_brg FROM barang WHERE Kode_brg='$kode'");

    if (mysqli_num_rows($cek) > 0) {
        // Kode barang sudah ada
        echo "<script>
                alert('Kode barang sudah ada! Gunakan kode lain.');
                window.location='tambah-barang.php';
              </script>";
    } else {
        // Baru boleh disimpan
        $sql = "INSERT INTO barang (Kode_brg, Nama_brg, Merk_brg, Harga_brg, Stok_brg)
                VALUES ('$kode', '$nama', '$merk', '$harga', '$stok')";

        if (mysqli_query($koneksi, $sql)) {
            echo "<script>alert('Data berhasil ditambahkan'); window.location='barang.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Barang</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container mt-2">
            <h3 class="mb-3">Tambah Barang</h3>
            <div class="card shadow">
                <div class="card-body">

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="Kode_brg" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="Nama_brg" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Merk</label>
                            <input type="text" name="Merk_brg" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="Harga_brg" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="Stok_brg" class="form-control" required>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                            <a href="barang.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>