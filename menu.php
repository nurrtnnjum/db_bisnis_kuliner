<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin') {
    header("Location: transaksi_baru.php");
    exit;
}

include"koneksi.php";

if(isset($_POST['hapus'])){
    $id =$_POST['id'];

    $stmt = mysqli_prepare($koneksi, 
    "DELETE FROM menu WHERE id_menu = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("location: menu.php");
    exit;

}

$query = mysqli_query($koneksi, "SELECT * FROM menu
JOIN kategori ON menu.id_kategori = kategori.id_kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include "navbar.php"; ?>
    <h1>Daftar Menu</h1>
    <a href="tambah_menu.php">+ Tambah Menu</a>
    <p>Hallo, <?php echo $_SESSION['nama_karyawan'];?> | <a href="logout.php">Keluar</a></p>
        <table>
        <tr>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Aksi</th>
            
        </tr>
        <?php while ($row = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $row['nama_menu'];?></td>
            <td><?php echo $row['harga'];?></td>
            <td><?php echo $row['nama_kategori'];?></td>
            <td>
                <a href="edit_menu.php?id=<?php echo $row['id_menu'];?>">Edit</a>

                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id_menu']; ?>">
                    <button type="submit" name="hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>