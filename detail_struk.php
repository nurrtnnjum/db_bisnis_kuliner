<?php
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location: login.php");
    exit;
}
include "koneksi.php";

$id =(int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT menu.nama_menu, detail_transaksi.jumlah, detail_transaksi.harga_satuan, detail_transaksi.subtotal
FROM detail_transaksi 
JOIN menu ON detail_transaksi.id_menu =menu.id_menu
WHERE detail_transaksi.id_transaksi = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Struk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <h1>Detail Struk No.<?php echo $id; ?></h1>
    <table>
        <tr>
            <th>Menu</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($hasil)){$total += $row ['subtotal'];?>
        <tr>
            <td><?php echo htmlspecialchars ($row['nama_menu']);?></td>
            <td><?php echo number_format ($row['harga_satuan']);?></td>
            <td><?php echo $row['jumlah'];?></td>
            <td><?php echo number_format($row['subtotal']);?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="3"><b>Total</b></td>
            <td><b><?php echo $total; ?></b></td>
        </tr>
    </table>
</body>
</html>