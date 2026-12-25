<?php
session_start();
if(!isset($_SESSION['id_karyawan'])) {
    header("location: login.php");
        exit;
}

if($_SESSION['role'] != 'admin'){
    header("location: transaksi_baru.php");
    exit;
}

include "koneksi.php";

if(isset($_POST['hapus_bahan'])){
    $id = $_POST['id_bahan'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM bahan_baku WHERE id_bahan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("location: stok.php");
    exit;
}

$pesan ="";

if(isset($_POST['tambah_bahan'])){
    $nama    = trim($_POST['nama_bahan'] ??'');
    $satuan  = trim($_POST['satuan'] ??'');
    $stok   = trim($_POST['stok']??'');
    $minimum = trim($_POST['stok_minimum']??'');

    if($nama != "" && is_numeric($stok)&& is_numeric($minimum)&& $stok >= 0 && $minimum >= 0) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO bahan_baku(nama_bahan, satuan, stok, stok_minimum) 
        VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssdd",  $nama, $satuan, $stok, $minimum);
        mysqli_stmt_execute($stmt);
        header("location: stok.php");
        exit;
    }else{
        $pesan = "Isi nama bahan, dan angka tidak boleh kosong/negatif";
    }
}

    if (isset($_POST['ubah_stok'])) {
    $id     = $_POST['id_bahan'];
    $tambah = $_POST['jumlah'];

        if (is_numeric($tambah)) {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE bahan_baku SET stok = GREATEST(stok + ?, 0) WHERE id_bahan = ?");
        mysqli_stmt_bind_param($stmt, "di", $tambah, $id);
        mysqli_stmt_execute($stmt);
    }
    header("location: stok.php");
        exit;
    }
$daftar = mysqli_query($koneksi, "SELECT * FROM bahan_baku ORDER BY nama_bahan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Stok Bahan Baku</h1>
    <?php include "navbar.php"; ?>

    <?php if($pesan != ""){ ?>
        <p><b><?php echo $pesan; ?></b></p>
    <?php } ?>

    <form method="POST" class="form-menu">
        <label>Nama Bahan</label>
        <input type="text" name="nama_bahan" required>

        <label>Satuan (kg, liter, butir)</label>
        <input type="text" name="satuan">

        <label>Stok Awal</label>
        <input type="number" step="0.01" min="0" name="stok" required>

        <label>Batas Minimun</label>
        <input type="number" step="0.01" min="0" name="stok_minimum" required>

        <button type="submit" name="tambah_bahan">Tambah Bahan</button>
    </form>
    <table>
        <tr>
            <th>Bahan</th>
            <th>Stok</th>
            <th>Minimum</th>
            <th>Status</th>
            <th>Ubah Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while ($b = mysqli_fetch_assoc($daftar)){
            $menipis = $b['stok'] <= $b['stok_minimum']; ?>

            <tr>
                <td><?php echo htmlspecialchars($b['nama_bahan']);?></td>
                <td><?php echo number_format($b['stok'],2 ,',','.') . " " . htmlspecialchars($b['satuan']); ?></td>
                <td><?php echo number_format($b['stok_minimum'], 2,',','.');?></td>
                <td>
                    <span class="<?php echo $menipis ? 'menipis' : 'aman'; ?>"></span>
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id_bahan" value="<?php echo $b['id_bahan']; ?>">
                        <button type="submit" name="hapus_bahan" onclick="return confirm('Yakin hapus bahan ini?')">Hapus</button>
                    </form>
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id_bahan" value="<?php echo $b['id_bahan']; ?>">
                        <input type="number" step="0.01" name="jumlah" placeholder="+ / -" required style="width: 80px;">
                        <button type="submit" name="ubah_stok">Simpan</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>