<?php
include 'config.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$sql = "SELECT t.Kode_transaksi,
                t.Kode_brg,
                b.Nama_brg,
                b.Harga_brg,
                t.Jml_brg,
                t.Tgl_transaksi,
                t.Status,
                (b.Harga_brg * t.Jml_brg) AS Subtotal
        FROM transaksi t
        INNER JOIN barang b ON t.Kode_brg = b.Kode_brg";

if ($keyword != '') {
    $sql .= " WHERE b.Nama_brg LIKE '%$keyword%'";
}

$sql .= " ORDER BY t.Tgl_transaksi DESC";
$transaksi = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Transaksi</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container mt-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Data Transaksi</h3>

                <!-- Form search  -->
                <form method="GET" class="d-flex">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari transaksi..."
                        value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-primary ms-2">Cari</button>
                    <a href="transaksi.php" class="btn btn-secondary ms-2">Reset</a>
                </form>
            </div>

            <div class="card shadow">
                <div class="body-card p-4">

                    <!-- Tambah Transaksi button (Pojok kanan atas table) -->
                    <div class="d-flex justify-content-end mb-2">
                        <a href="tambah-transaksi.php" class="btn-tambah">
                            <i class="bi bi-plus-circle"></i>
                            <span>Tambah Transaksi</span>
                        </a>
                    </div>

                    <!-- Table -->
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Tanggal Transaksi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($transaksi) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($transaksi)): ?>
                                    <tr>
                                        <td><?= $row['Kode_transaksi']; ?></td>
                                        <td><?= $row['Kode_brg']; ?></td>
                                        <td><?= $row['Nama_brg']; ?></td>
                                        <td><?= 'Rp. ' . number_format($row['Harga_brg'], 0, ',', '.'); ?></td>
                                        <td><?= $row['Jml_brg']; ?></td>
                                        <td><?= 'Rp. ' . number_format($row['Subtotal'], 0, ',', '.'); ?></td>
                                        <td><?= $row['Tgl_transaksi']; ?></td>
                                        <td>
                                            <?php if ($row['Status'] == "Sudah Bayar" || $row['Status'] == "Lunas"): ?>
                                                <span class="badge bg-success"><?= $row['Status']; ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><?= $row['Status']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">Data tidak ditemukan</td>
                                </tr>
                            <?php endif ?>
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