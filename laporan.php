<?php
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location:login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("location: transaksi_baru.php");
    exit;
}

include "koneksi.php";

$hasil = mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah_struk, COALESCE(SUM(total_harga),0) AS omzet
    FROM transaksi WHERE status_transaksi ='dibayar' AND DATE(tanggal_transaksi) = CURDATE()");
$hari = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <p><a href="menu.php">Daftar Menu</a> | <a href="riwayat.php">Riwayat</a></p>

    <div class="ringkasan">
        <div class="kotak">
            <p>Omzet hari ini</p>
            <h2><?php echo number_format($hari['omzet'], 0, ',', '.');?></h2>
        </div>
        <div class="kotak">
            <p>Selesai hari ini</p>
            <h2>Rp</h2>
        </div>
    </div>
</body>
</html>