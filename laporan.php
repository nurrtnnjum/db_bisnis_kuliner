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

//omzet dan jumlah transaksi hari ini
$hasil = mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah_struk, COALESCE(SUM(total_harga),0) AS omzet
    FROM transaksi WHERE status_transaksi ='selesai' AND DATE(tanggal_transaksi) = CURDATE()");
$hari = mysqli_fetch_assoc($hasil);

//omzet hari ini
$perhari = mysqli_query($koneksi, "
    SELECT
        DATE(tanggal_transaksi) AS tanggal,
        SUM(total_harga) AS omzet
    FROM transaksi
    WHERE status_transaksi = 'selesai'
    GROUP BY DATE(tanggal_transaksi)
    ORDER BY tanggal ASC
");

$data = [];
$terbesar = 0;
while ($row = mysqli_fetch_assoc($perhari)){
    $data[] = $row;
    if ($row['omzet'] > $terbesar){
        $terbesar = $row['omzet'];
    }
}

$terlaris = mysqli_query($koneksi, "SELECT menu.nama_menu, SUM(detail_transaksi.jumlah) AS terjual
    FROM detail_transaksi 
    JOIN menu ON detail_transaksi.id_menu = menu.id_menu
    JOIN transaksi ON detail_transaksi.id_transaksi = transaksi.id_transaksi
    WHERE transaksi.status_transaksi = 'selesai'
    GROUP BY menu.id_menu, menu.nama_menu
    ORDER BY terjual DESC LIMIT 5")
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include "navbar.php"; ?>
    <h1>Laporan Penjualan</h1>

    <div class="ringkasan">
        <div class="kotak">
            <p>Omzet hari ini</p>
            <h2>Rp <?php echo number_format($hari['omzet'], 0, ',', '.');?></h2>
        </div>
        <div class="kotak">
            <p>Selesai hari ini</p>
            <h2><?php echo $hari['jumlah_struk'];?></h2>
        </div>
    </div>
    <h2 style="margin-top : 30px;">5 Menu Terlaris</h2>
    <table>
        <tr><th>MENU</th><th>TERJUAL</th></tr>
        <?php while ($row = mysqli_fetch_assoc($terlaris)) {?>
            <tr>
                <td><?php echo $row['nama_menu'];?></td>
                <td><?php echo $row['terjual'];?></td>
            </tr>
            <?php } ?>

    </table>
    <h2 style="margin-top: 30px;">Omzet per Hari</h2>
    <?php foreach ($data as $d){
        $lebar = $terbesar > 0 ?($d['omzet']/$terbesar) * 100 : 0; ?>
        <div class="baris-grafik">
            <span class="tgl"><?php echo $d['tanggal'];?></span>
        <div class="jalur">
            <div class="batang" style="width: <?php echo $lebar; ?>%"></div>
        </div>
            <span class="nilai">Rp <?php echo number_format($d['omzet'], 0, ',', '.'); ?></span>
        </div>
    <?php } ?> 
    
</body>
</html>