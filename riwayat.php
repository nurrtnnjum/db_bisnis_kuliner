<?php 
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location: login.php");
    exit;
}

include "koneksi.php";

if (isset($_POST['status'])) {
    $id     = $_POST['id_transaksi'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET status_transaksi = ? WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);

    header("Location: riwayat.php");
    exit;
}

$query = mysqli_query($koneksi, 
    "SELECT transaksi.id_transaksi,transaksi.tanggal_transaksi,karyawan.nama_karyawan,
    transaksi.nama_pemesan, transaksi.nomor_meja,
    transaksi.metode_pembayaran, transaksi.total_harga, transaksi.status_transaksi
    FROM transaksi
    LEFT JOIN karyawan On transaksi.id_karyawan = karyawan.id_karyawan
    ORDER BY transaksi.tanggal_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include "navbar.php"; ?>
    
    <h1>Riwayat Transaksi</h1>
    <table>
        <tr>
            <th>No. Struk</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Pembayaran</th>
            <th>Status</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $row['id_transaksi'];?></td>
            <td><?php echo $row['tanggal_transaksi'];?></td>
            <td>
                <?php if($row['nama_karyawan'] != ''){
                    echo htmlspecialchars(($row['nama_karyawan']));
                }else{
                    echo htmlspecialchars(($row['nama_pemesan'] ?? '-'));
                    echo "(Meja" . htmlspecialchars($row['nomor_meja'] ?? '-').")";
                } ?>
            </td>
            <td><?php echo $row['metode_pembayaran']; ?></td>
            <td><?php echo $row['status_transaksi']; ?></td>
            <td><?php echo $row['total_harga']; ?></td>
            <td>
                <a href="detail_struk.php?id=<?php echo $row['id_transaksi']; ?>">Lihat</a>
                <?php if ($row['status_transaksi'] == 'pending') { ?>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                    <button type="submit" name="status" value="selesai">Selesai</button>
                    <button type="submit" name="status" value="dibatalkan"
                            onclick="return confirm('Yakin batalkan struk ini?')">Batal</button>
                </form>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>