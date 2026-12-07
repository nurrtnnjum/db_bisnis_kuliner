<?php
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location: login.php");
    exit;
}
include "koneksi.php";

if(isset($_POST['tambah'])){
    $id_menu = $_POST['id_menu'];
    $jumlah =$_POST['jumlah'];
    
    $_SESSION['keranjang']=[];
    
    if(isset($_SESSION['keranjang'][$id_menu])){
    $_SESSION['keranjang'][$id_menu] += $jumlah;
    }else{
        $_SESSION['keranjang'][$id_menu] = $jumlah;
    }

    header("location: transaksi_baru.php");
    exit;
}

if(isset($_POST['simpan'])){
    $id_menu = $_POST['id_menu'];
    $jumlah =$_POST['jumlah'];
    $metode = $_POST['metode_pembayaran'];
    $id_karyawan = $_SESSION['id_karyawan'];

    $stmt = mysqli_prepare($koneksi, "SELECT harga FROM menu WHERE id_menu =?");
    mysqli_stmt_bind_param($stmt, "i", $id_menu);
    mysqli_stmt_execute($stmt);
    $harga = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['harga'];

    $subtotal = $harga * $jumlah;

    $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_karyawan, metode_pembayaran, total_harga) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "isd" , $id_karyawan, $metode, $subtotal);
    mysqli_stmt_execute($stmt);

    $id_transaksi = mysqli_insert_id($koneksi);

    $stmt = mysqli_prepare($koneksi, 
        "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, harga_satuan, subtotal) 
        VALUES (?,?,?,?,?)");    
    mysqli_stmt_bind_param($stmt, "iiidd" , $id_transaksi, $id_menu, $jumlah, $harga, $subtotal);
    mysqli_stmt_execute($stmt);

    header("location: menu.php");
    exit;
}

if (isset($_POST['kosongkan'])) {
    unset($_SESSION['keranjang']);
    header("Location: transaksi_baru.php");
    exit;
}

$menu=mysqli_query($koneksi,"SELECT * FROM menu WHERE status_menu = 'tersedia'");
$items = [];
$total = 0;

if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $id_item => $qty) {
        $stmt = mysqli_prepare($koneksi, "SELECT nama_menu, harga FROM menu WHERE id_menu = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_item);
        mysqli_stmt_execute($stmt);
        $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        $sub = $baris['harga'] * $qty;
        $total += $sub;

        $items[] = [
            'nama'  => $baris['nama_menu'],
            'harga' => $baris['harga'],
            'qty'   => $qty,
            'sub'   => $sub
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Transaksi Baru</h1>
    <?php if (!empty($items)) { ?>
<table>
    <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach ($items as $it) { ?>
    <tr>
        <td><?php echo $it['nama']; ?></td>
        <td><?php echo $it['harga']; ?></td>
        <td><?php echo $it['qty']; ?></td>
        <td><?php echo $it['sub']; ?></td>
    </tr>
    <?php } ?>
    <tr><td colspan="3"><b>Total</b></td><td><b><?php echo $total; ?></b></td></tr>
</table>
<?php } else { ?>
<p>Keranjang masih kosong</p>
<?php } ?>
    <form method="POST">
        <label>Menu</label><br><br>
        <select name="id_menu">
            <?php while ($m = mysqli_fetch_assoc($menu)){ ?>
                <option value="<?php echo $m['id_menu']; ?>">
                    <?php echo $m['nama_menu']; ?> - Rp <?php echo $m['harga'];?>
                    </option>
            <?php } ?>
        </select><br><br>

        <label>Jumlah</label><br><br>
        <input type="number" name="jumlah" min="1" value="1"><br><br>

        <label>Metode Pembayaran</label><br><br>
        <select name="metode_pembayaran">
            <option value="Tunai">Tunai</option>
            <option value="Transfer">Transfer</option>
            <option value="QRIS">QRIS</option>
        </select><br><br>

        <button type="submit" name="simpan">Simpan Transaksi</button>
        <button type="submit" name="tambah">Tambah ke Keranjang</button>
        <form method="POST"><button type="submit" name="kosongkan">Kosongkan Keranjang</button></form>
    </form>
</body>
</html>