<?php
session_start();

if(!isset($_SESSION['id_karyawan'])){
    header("location: login.php");
    exit;
}
if($_SESSION['role']!= 'admin'){
    header("location: transaksi_baru.php");
    exit;
}

include "koneksi.php";

if(isset($_POST['simpan'])){
    $id = $_POST['id_menu'];
    $id_kategori = $_POST['id_kategori'];
    $nama_menu = $_POST['nama_menu'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $status_menu = $_POST['status_menu'];

    $gambar=$_POST['gambar_lama'];

    if(!empty($_FILES['gambar']['name'])){
        $ext =strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $boleh = ['jpg','jpeg','png','webp'];

        if (in_array($ext,$boleh)){
            $gambar = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/" . $gambar);
        }
    }

    $stmt = mysqli_prepare($koneksi, 
    "UPDATE menu SET id_kategori = ?, nama_menu =?, 
    deskripsi =?, harga =?, status_menu =?, gambar =? WHERE id_menu = ?");

    mysqli_stmt_bind_param($stmt, "issdssi", $id_kategori,
    $nama_menu, $deskripsi, $harga, $status_menu, $gambar, $id);
    mysqli_stmt_execute($stmt);

    header("location: menu.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare ($koneksi, "SELECT * FROM menu WHERE id_menu = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <h1>Edit Menu</h1>
    <form method ="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_menu" value=" <?php echo $menu['id_menu']; ?>">

        <label>Kategori</label>
        <select name="id_kategori">
            <?php while ($k =mysqli_fetch_assoc($kategori)){ ?>
                <option value="<?php echo$k['id_kategori']; ?>"
                <?php if  ($k['id_kategori'] == $menu['id_kategori']) echo "selected"; ?>>
            <?php echo ($k['nama_kategori']);?>
            </option>
            <?php } ?>
        </select><br><br>

        <label>Nama Menu</label><br>
        <input type="text" name="nama_menu" value="<?php echo $menu['nama_menu']; ?>"><br><br>

        <label>Deskripsi</label><br>
        <textarea type="text" name="deskripsi"><?php echo $menu['deskripsi']; ?></textarea><br><br>

        <label>Harga</label><br>
        <input type="number" step="0.01" name="harga" value="<?php echo $menu['harga']; ?>"><br><br>

        <label>Foto Menu (kosongkan jika tidak ganti)</label><br>
        <input type="file" name="gambar" accept="image/*"><br><br>
        <input type="hidden" name="gambar_lama" value="<?php echo $menu['gambar']?>">

        <label>Status Menu</label><br>
        <select name="status_menu">
            <option value="tersedia" <?php if ($menu['status_menu'] == 'tersedia') echo "selected"; ?>>Tersedia</option>
            <option value="habis" <?php if ($menu['status_menu'] == 'habis') echo "selected"; ?>>Habis</option>
        </select><br><br>

        <button type="submit" name="simpan">Simpan Perubahan</button>
    </form>
</body>
</html>