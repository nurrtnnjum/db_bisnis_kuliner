<?php
session_start();

if(!isset($_SESSION['id_karyawan'])) {
    header ("location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("location: transaksi_baru.php");
    exit;
}

include "koneksi.php";

if(isset($_POST['hapus'])){
    $id = $_POST['id_karyawan'];
    if($id == $_SESSION['id_karyawan']){
        $pesan ="Tidak bisa menghapus akun sendiri.";
    }else{
        $stmt = mysqli_prepare($koneksi, "DELETE FROM karyawan WHERE id_karyawan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("location: karyawan.php");
        exit;
    }
}

$pesan ="";

if(isset($_POST['tambah'])){
    $nama    = trim($_POST['nama_karyawan'] ??'');
    $jabatan = trim($_POST['jabatan'] ??'');
    $no_hp   = trim($_POST['no_hp']??'');
    $username= trim($_POST['username']??'');
    $password= trim($_POST['password'] ??'');
    $role    = trim($_POST['role'] ??'');

    if(!in_array($role,['admin','kasir'])){
        $role = 'kasir';
    }
    $cek = mysqli_prepare($koneksi, "SELECT id_karyawan FROM karyawan WHERE username =?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    $ada = mysqli_stmt_get_result($cek);

    if(mysqli_num_rows($ada) > 0){
        $pesan = "Username sudah dipakai, input yang lain.";
    }elseif(strlen($password)< 6 ){
        $pesan = "Password terlalu pendek.";
    }else{
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO karyawan (nama_karyawan, jabatan, no_hp, tanggal_masuk, username, password, role)
        VALUES(?,?,?,CURDATE(),?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $nama, $jabatan, $no_hp, $username, $hash, $role);
        mysqli_stmt_execute($stmt);
        header("location: karyawan.php");
        exit;
    }
}

 $daftar = mysqli_query($koneksi, "SELECT id_karyawan, nama_karyawan, jabatan, username, role FROM karyawan ORDER BY nama_karyawan");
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
    <h1>Kelola Karyawan</h1>
    <?php include "navbar.php"; ?>

    <?php if($pesan != "") { ?>
        <p><b><?php echo $pesan; ?></b></p>
<?php } ?>
    <form method="POST" class="form-menu">
        <label>Nama Karyawan</label>
        <input type="text" name="nama_karyawan" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>No. Hp</label>
        <input type="text" name="no_hp" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Posisi</label>
        <select name="role">
            <option value="kasir">Kasir</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" name="tambah">Tambah Karyawan</button>
    </form>
    <table>
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Username</th>
            <th>Posisi</th>
            <th>Aksi</th>
        </tr>
        <?php while($k = mysqli_fetch_assoc($daftar)) {?>
        <tr>
            <td><?php echo htmlspecialchars($k['nama_karyawan']); ?></td>
            <td><?php echo htmlspecialchars($k['jabatan']); ?></td>
            <td><?php echo htmlspecialchars($k['username']); ?></td>
            <td><?php echo ($k['role']); ?></td>
            <td>
                <a href="edit_karyawan.php?id=<?php echo $k['id_karyawan']; ?>">Edit</a>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id_karyawan" value="<?php echo $k['id_karyawan']; ?>">
                    <button type="submit" name="hapus" onclick="return confirm('Yakin hapus karyawan ini?')">Hapus</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    </table>
</body>
</html>