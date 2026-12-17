<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include"koneksi.php";
if(isset($_POST['simpan'])){
    $id_kategori = $_POST['id_kategori'];
    $nama_menu = $_POST['nama_menu'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $status_menu = $_POST['status_menu'];

    $gambar = null;

    if(!empty($_FILES['gambar']['name'])){
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $boleh =['jpg','jpeg','png','webp'];

        if (in_array($ext,$boleh)){
            $gambar = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'],"gambar/" . $gambar);
        }
    }

    $stmt = mysqli_prepare($koneksi, 
        "INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga, status_menu, gambar) 
        VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "issdss",
        $id_kategori, $nama_menu, $deskripsi, $harga, $status_menu, $gambar);

    mysqli_stmt_execute($stmt);

    header("location: menu.php");
    exit;
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Tambah Menu</h1>
    <form method="POST" enctype="multipart/form-data" class="form-menu">
        <label>kategori</label><br>
        <select name="id_kategori">
            <?php while ($k= mysqli_fetch_assoc($kategori)){?>
                <option value="<?php echo $k['id_kategori']; ?>">
                <?php echo $k['nama_kategori']; ?>
            </option>
            <?php } ?>
        </select><br><br>

        <label>Nama Menu</label><br>
        <input type="text" name="nama_menu" required><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" ></textarea><br><br>

        <label>Harga</label>
        <input type="number" name="harga" min="1" required><br><br>

        <label>Status</label>
        <select name="status_menu">
            <option value="tersedia">Tersedia</option>
            <option value="habis">Habis</option>
        </select><br><br>

        <label>Foto Menu</label><br>
        <input type="file" name="gambar" accept="image/*"><br><br>
        <input type="hidden" name="ganbar_lama" values="<?php echo $menu['gambar'];?>">

        <?php if (!empty($menu['gambar'])) { ?>
            <label>Foto Sekarang</label><br>
            <img src="gambar/<?php echo $menu['gambar']; ?>" width="120"><br>
        <?php } ?>

        <label>Ganti Foto (boleh dikosongkan)</label><br>
        <input type="file" name="gambar" accept="image/*"><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>