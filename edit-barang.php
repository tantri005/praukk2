<?php
include 'config.php';

$kode = isset($_GET['kode']) ? $_GET['kode'] : null;
if (!$kode) {
    die("Kode barang tidak ditemukan di URL");
}

$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE Kode_brg='$kode'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Data barang tidak ditemukan");
}

if (isset($_POST['edit'])) {
    $nama = $_POST['Nama_brg'];
    $merk = $_POST['Merk_brg'];
    $harga = $_POST['Harga_brg'];
    $stok = $_POST['Stok_brg'];

    mysqli_query($koneksi, "UPDATE barang SET
        Nama_brg='$nama',
        Merk_brg='$merk',
        Harga_brg='$harga',
        Stok_brg='$stok'
        WHERE Kode_brg='$kode'");

    echo "<script>
        alert('Data barang berhasil diperbarui!');
        window.location.href = 'barang.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Edit Barang</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container mt-2">
            <h3 class="mb-4">Edit Barang</h3>
            <div class="card shadow">
                <div class="card-body">

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="Kode_brg" value="<?= $data['Kode_brg'] ?>" class="form-control"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="Nama_brg" value="<?= $data['Nama_brg'] ?>" class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merk</label>
                            <input type="text" name="Merk_brg" value="<?= $data['Merk_brg'] ?>" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="Harga_brg" value="<?= $data['Harga_brg'] ?>" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="Stok_brg" value="<?= $data['Stok_brg'] ?>" class="form-control"
                                required>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" name="edit" class="btn btn-success">Update</button>
                            <a href="barang.php" class="btn btn-secondary">Kembali</a>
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