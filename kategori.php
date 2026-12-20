<?php
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("location: transaksi_baru.php");
    exit;
}

include "koneksi.php";

$pesan ="";

if(isset($_POST['tambah'])){
    $nama = trim($_POST['nama_kategori']);
    if($nama != ""){
        $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori(nama_kategori)
        VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        header("location: kategori.php");
        exit;
    }
}

if(isset($_POST['hapus'])){
    $id = $_POST['id_kategori'];
    try{
        $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id_kategori =?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("location: kategori.php");
        exit;
    } catch(mysqli_sql_exception $e){
        $pesan = "kategori masih dipakai menu, jadi belum bisa di hapus.";
    }
}

$daftar = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include "navbar.php"; ?>

    <h1>Kelola Kategori</h1>
    <?php if($pesan != ""){ ?>
        <p><b><?php echo $pesan; ?></b></p>
    <?php }?>
    <form method="POST" class="form-menu">
        <label> Nama Kategori Baru</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>
    <table>
        <tr>
            <th>NO</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
        <?php while ($k = mysqli_fetch_assoc($daftar)){ ?>
            <tr>
                <td> <?php echo $k['id_kategori']; ?></td>
                <td> <?php echo htmlspecialchars($k['nama_kategori']); ?></td>
                <td>
                    <form method="POST" style="display: inline;" 
                        onsubmit ="return confirm('yakin ingin menghapus Kategori ini?')">
                        <input type="hidden" name="id_kategori" value="<?php echo $k['id_kategori'];?>">
                        <button type="submit" name="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>