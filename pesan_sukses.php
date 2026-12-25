<?php
include "koneksi.php";
$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT nama_pemesan, nomor_meja, total_harga, status_transaksi, tanggal_transaksi
FROM transaksi WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pesanan Berhasil dibuat!</h1>
    <?php if($trx){ ?>
            <p>Nomor Struk: <b><?php echo $id;?></b></p>
            <p>Nama: <?php echo htmlspecialchars($trx['nama_pemesan']); ?></p>
            <p>Nomor Meja: <?php echo htmlspecialchars($trx['nomor_meja']); ?></p>
            <p>Status: <?php echo $trx['status_transaksi']; ?></p>
            <p>Simpan Struk ini untuk cek Pesanan.</p>
            <p><a href="cek_pesanan.php?id=<?php echo $id; ?>">Cek Status Pesanan</a> | <a href="beranda.php">Kembali ke Beranda</a></p>
        <?php }else{ ?>
            <p>Pesanan Tidak di temukan.</p>
        <?php } ?>
</body>
</html>