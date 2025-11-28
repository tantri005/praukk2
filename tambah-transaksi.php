<?php
include 'config.php';

date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL & ~E_NOTICE);

$barang = mysqli_query($koneksi, "SELECT Kode_brg, Nama_brg, Harga_brg, Stok_brg FROM barang");

if (isset($_POST['simpan'])) {
    $kd_brg = $_POST['Kode_brg'];
    $jumlah = $_POST['Jml_brg'];
    $status = $_POST['Status'];
    $tgl_transaksi = !empty($_POST['Tgl_transaksi']) ? $_POST['Tgl_transaksi'] : date('Y-m-d H:i:s');

    $cari = mysqli_query($koneksi, "SELECT * FROM barang WHERE Kode_brg='$kd_brg' LIMIT 1");
    $brg = mysqli_fetch_assoc($cari);

    if (!$brg) {
        echo "<script>alert('Kode barang tidak ditemukan!'); window.location='tambah-transaksi.php';</script>";
        exit;
    }

    $stokawal = $brg['Stok_brg'];
    if ($jumlah > $stokawal) {
        echo "<script>alert('Stok tidak mencukupi! Stok tersedia: $stokawal'); window.location='tambah-transaksi.php';</script>";
        exit;
    }

    $stok_baru = $stokawal - $jumlah;

    $sql = mysqli_query($koneksi, "INSERT INTO transaksi (Kode_brg, Jml_brg, Status, Tgl_transaksi)
            VALUES ('$kd_brg', '$jumlah', '$status', '$tgl_transaksi')");

    $update = mysqli_query($koneksi, "UPDATE barang SET Stok_brg='$stok_baru' WHERE Kode_brg='$kd_brg'");

    // ✅ tampilkan alert JS baru redirect
    if ($sql && $update) {
        echo "<script>
                alert('Transaksi berhasil disimpan!');
                window.location='transaksi.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan transaksi!');
                window.location='tambah-transaksi.php';
              </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Transaksi</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/iccons/bootstrap-icons.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'navbar.php'; ?>

        <div class="container mt-2">
            <h3 class="mb-4">Tambah Transaksi</h3>
            <div class="card shadow-lg">
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label for="Kode_brg" class="form-label">Kode Barang</label>
                            <select name="Kode_brg" id="Kode_brg" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php while ($row = mysqli_fetch_assoc($barang)): ?>
                                    <option value="<?= $row['Kode_brg']; ?>">
                                        <?= $row['Kode_brg'] . " - " . $row['Nama_brg'] .
                                            " (Rp. " . number_format($row['Harga_brg'], 0, ',', '.') .
                                            ", Stok: " . $row['Stok_brg'] . ")"; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="Jml_brg" class="form-label">Jumlah</label>
                            <input type="number" name="Jml_brg" id="Jml_brg" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="Tgl_transaksi" class="form-label">Tanggal Transaksi</label>
                            <input type="datetime-local" name="Tgl_transaksi" id="Tgl_transaksi" class="form-control">
                            <small class="text-muted">Jika kosong, otomatis terisi tanggal & jam sekarang</small>
                        </div>

                        <div class="mb-3">
                            <label for="Status" class="form-label">Status</label>
                            <select name="Status" id="Status" class="form-select" required>
                                <option value="Sudah Bayar">Sudah Bayar</option>
                                <option value="Belum Bayar">Belum Bayar</option>
                            </select>
                        </div>

                        <button type="sumbit" name="simpan" class="btn btn-primary">Simpan</button>
                        <a href="transaksi.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>