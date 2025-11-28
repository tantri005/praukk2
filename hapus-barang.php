<?php
session_start();
include 'config.php';
if (!isset($_GET['kode'])) {
    $_SESSION['message'] = 'Kode barang tidak ditemukan.';
    header('Loction: barang.php');
    exit;
}

$kode = $_GET['kode'];

$cekTransaksi = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE Kode_brg='$kode'");
if (mysqli_num_rows($cekTransaksi) > 0) {
    $_SESSION['message'] = 'Barang tidak bisa dihapus karena masih digunakan di tabel Transaksi.';
    header('Location: barang.php');
    exit;
}

$sql = "DELETE FROM barang WHERE Kode_brg='$kode'";
if (mysqli_query($koneksi, $sql)) {
    $_SESSION['message'] = 'Barang berhasil dihapus.';
} else {
    $_SESSION['message'] = 'Gagal menghapus barang: ' . mysqli_error($koneksi);
}

header('Location: barang.php');
exit;
?>