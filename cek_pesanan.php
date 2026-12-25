<?php
include"koneksi.php";
$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT nama_pemesan, nomor_meja, total_harga, status_transaksi FROM transaksi WHERE id_transaksi = ? AND id_karyawan IS NULL");
mysqli_stmt_bind_param($stmt,  "i", $id);
mysqli_stmt_execute($stmt);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cek Pesanan</h1>
    <form method="GET" class="form-menu">
        <label>No. Struk</label>
        <input type="number" name="id" value="<?php echo $id; ?>">
        <button type="submit">Cek</button>
    </form>

        <?php if($trx){?>
        <table>
            <tr>
                <th>Nama</th>
                <th>No. Meja</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            <tr>
                <td><?php echo htmlspecialchars($trx['nama_pemesan']);?></td>
                <td><?php echo htmlspecialchars($trx['nomor_meja']);?></td>
                <td>Rp <?php echo number_format($trx['total_harga'], 0, ',', '.');?></td>
                <td><b><?php echo $trx['status_transaksi'];?></b></td>
            </tr>
        </table>
        <?php }elseif($id > 0) { ?>
            <p>Pesanan tidak di temukan</p>
    <?php } ?>
</body>
</html>