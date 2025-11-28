<?php
session_start();
include 'config.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

if ($keyword != '') {
    $result = mysqli_query($koneksi, "
        SELECT * FROM barang 
        WHERE Kode_brg LIKE '%$keyword%' 
           OR Nama_brg LIKE '%$keyword%' 
           OR Merk_brg LIKE '%$keyword%'
    ");
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM barang");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Barang</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container mt-2">

        <!-- Bagian untuk menampilakn pesan jika ingin menghapus -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Data Barang</h3>

                <!-- Form search  -->
                <form method="GET" class="d-flex">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari barang..."
                        value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-primary ms-2">Cari</button>
                    <a href="barang.php" class="btn btn-secondary ms-2">Reset</a>
                </form>
            </div>

            <div class="card shadow">
                <div class="body-card p-4">

                    <!-- Tambah barang button (Pojok kanan atas table) -->
                    <div class="d-flex justify-content-end mb-2">
                        <a href="tambah-barang.php" class="btn-tambah">
                            <i class="bi bi-plus-circle"></i>
                            <span>Tambah Barang</span>
                        </a>
                    </div>

                    <!-- Table -->
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['Kode_brg']; ?></td>
                                        <td><?= $row['Nama_brg']; ?></td>
                                        <td><?= $row['Merk_brg']; ?></td>
                                        <td><?= 'Rp' . number_format((int) $row['Harga_brg'], 0, ',', '.'); ?></td>
                                        <td><?= $row['Stok_brg']; ?></td>
                                        <td class="text-center">
                                            <a href="edit-barang.php?kode=<?= $row['Kode_brg']; ?>"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <a href="hapus-barang.php?kode=<?= $row['Kode_brg']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>Data tidak ditemukan</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>