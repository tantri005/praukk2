<?php
include 'config.php';

$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container py-4 dashboard-wrapper">
            <div class="card shadow-sm border-0 p-4 rounded-4 dashboard-card">
                <div class="mb-4">
                    <h4 class="fw-semibold mb-1">
                        <i class="bi bi-bar-chart-line me-2"></i> Dashboard POS
                    </h4>
                    <p class="text-muted mb-0">Ringkasan data barang masuk dan transaksi keluar.</p>
                </div>
                <!-- Isi dashboard -->
                <div class="row g-4 justify-content-center">
                    <div class="col-md-5">
                        <div class="card card-dashboard card-barang text-center shadow-sm">
                            <div class="card-body">
                                <i class="bi bi-box-seam icon-dashboard"></i>
                                <h4 class="fw-bold"><?= $total_barang ?></h4>
                                <p style="color: white;">Data Masuk (Barang)</p>
                                <a href="barang.php" class="btn btn-light btn-sm fw-medium">Lihat Detail</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="card card-dashboard card-transaksi text-center shadow-sm">
                            <div class="card-body">
                                <i class="bi bi-cart-check icon-dashboard"></i>
                                <h4 class="fw-bold"><?= $total_transaksi ?></h4>
                                <p style="color: white;">Data Keluar (Transaksi)</p>
                                <a href="transaksi.php" class="btn btn-light btn-sm fw-medium">Lihat Detail</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>