<?php
session_start();
include "koneksi.php";

$pesan = "";

if(isset($_GET['tambah'])){
    $id_menu = (int)$_GET['tambah'];

    $stmt = mysqli_prepare($koneksi, "SELECT id_menu FROM menu WHERE id_menu = ? AND status_menu = 'tersedia'");
    mysqli_stmt_bind_param($stmt, "i", $id_menu);
    mysqli_stmt_execute($stmt);

    if(mysqli_num_rows(mysqli_stmt_get_result($stmt))>0){
        if(!isset($_SESSION['keranjang_publik'])){;
            $_SESSION['keranjang_publik']= [];
        }
        $sekarang = $_SESSION['keranjang_publik'][$id_menu] ?? 0;
        $_SESSION['keranjang_publik'][$id_menu]= min($sekarang+ 1,20);
        }

        $tujuan=(isset($_GET['kembali'])&& $_GET['kembali']=='menu')
            ?"beranda.php#menu"
            : "pesan.php";

        header("location: $tujuan");
        exit;

}

if(isset($_POST['tambah'])){
    $id_menu = (int)$_POST['id_menu'];
    $jumlah  = (int)$_POST['jumlah'];
    if($jumlah < 1) $jumlah = 1;


    if(!isset($_SESSION['keranjang_publik'])){
    $_SESSION['keranjang_publik'] = []; 
    }

    $sekarang=$_SESSION['keranjang_publik'][$id_menu] ?? 0;
    $_SESSION['keranjang_publik'][$id_menu] = min ($sekarang + $jumlah, 20);

    if(isset($_GET['kembali'])&&$_GET['kembali']==='beranda'){
        header("location: beranda,php#menu");
    }else{
        header("location: pesan.php");
    }
    exit;
}

if(isset($_POST['hapus_item'])){
    $id_menu = (int)$_POST['id_menu'];
    unset($_SESSION['keranjang_publik'][$id_menu]);
    header("location: pesan.php");
    exit;
}

if(isset($_POST['kosongkan'])){
    unset($_SESSION['keranjang_publik']);
    header("location: pesan.php");
    exit;
    
}

if(isset($_POST['checkout'])){
    $nama_pemesan = trim($_POST['nama_pemesan'] ?? '');
    $nomor_meja   = trim($_POST['nomor_meja'] ?? '');
    $catatan      = trim($_POST['catatan'] ?? '');

    if(empty($_SESSION['keranjang_publik'])){
        $pesan = "keranjang masih kosong";
    }elseif($nama_pemesan == '' || $nomor_meja == ''){
        $pesan = "Nama pemesan dan nomor meja wajib diisi";
    }else{
        $total = 0;
        $detail = [];
        foreach($_SESSION['keranjang_publik'] as $id_item => $qty){
            $stmt = mysqli_prepare($koneksi, "SELECT harga FROM menu WHERE id_menu = ? AND status_menu = 'tersedia'");
            mysqli_stmt_bind_param($stmt, "i", $id_item);
            mysqli_stmt_execute($stmt);
            $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if(!$row) continue;

            $sub = $row['harga'] * $qty;
            $total += $sub;

            $detail[] =[
                'id_menu' => $id_item,
                'jumlah' => $qty,
                'harga' => $row['harga'],
                'sub' => $sub];
        }

        if($total == 0){
            $pesan = "menu yang dipilih sudah habis.";
        }else{
            $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi(id_karyawan, id_pelanggan, nama_pemesan, nomor_meja, catatan,
            metode_pembayaran, total_harga, tanggal_transaksi, status_transaksi)
            VALUES (NULL, NULL, ?,?,?,'Tunai', ?,NOW(), 'pending')");
            mysqli_stmt_bind_param($stmt, "sssd", $nama_pemesan, $nomor_meja, $catatan, $total);
            mysqli_stmt_execute($stmt);
            $id_transaksi = mysqli_insert_id($koneksi);

            foreach($detail as $d){
                $stmt = mysqli_prepare($koneksi,
                "INSERT INTO detail_transaksi
                (id_transaksi, id_menu, jumlah, harga_satuan, subtotal)
                VALUES (?, ?, ?, ?, ?)");

            mysqli_stmt_bind_param($stmt, "iiidd",  $id_transaksi, $d['id_menu'], $d['jumlah'], $d['harga'], $d['sub']);
            mysqli_stmt_execute($stmt);
                
            }

            unset($_SESSION['keranjang_publik']);
            header("Location: pesan_sukses.php?id=" . $id_transaksi);
            exit;
        }
    }
}

$menu = mysqli_query($koneksi, "SELECT * FROM menu WHERE status_menu = 'tersedia'");

$items =[];
$total =0;

if (!empty($_SESSION['keranjang_publik'])) {
    foreach ($_SESSION['keranjang_publik'] as $id_item => $qty) {
        $stmt = mysqli_prepare($koneksi, "SELECT nama_menu, harga FROM menu WHERE id_menu = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_item);
        mysqli_stmt_execute($stmt);
        $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if(!$baris) continue;
        $sub = $baris['harga'] * $qty;
        $total += $sub;
        $items[] = ['id_menu' => $id_item, 'nama' => $baris['nama_menu'], 'harga' => $baris['harga'], 'qty' => $qty, 'sub' => $sub];
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Online</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <h1>Pesan Online</h1>
    <p><a href="beranda.php"> Kembali ke Beranda</a></p>

    <?php if($pesan != ""){?>
        <p><b><?php echo $pesan; ?></b></p>
<?php }?>

    <form method="POST" class="form-menu">
        <label>Menu</label>
        <select name="id_menu">
            <?php while ($m = mysqli_fetch_assoc($menu)){?>
        <option value="<?php echo $m['id_menu']; ?>">
            <?php echo htmlspecialchars($m['nama_menu']); ?>
            - Rp <?php echo number_format($m['harga'], 0, ',','.'); ?>
        </option>
    <?php } ?>
         </select>
         <Label>jumlah</Label>
        <input type="number" name="jumlah" min="1" value="1">
        <button type="submit" name="tambah">
            Tambah ke Keranjang
        </button>
        </form>

        <h2>Keranjang</h2>
        <?php if(!empty($items)){?>
        <table>
            <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($items as $it){?>
            <tr>
                <td><?php echo htmlspecialchars($it['nama']); ?></td>
                <td>Rp <?php echo number_format($it['harga'],0, ',', '.'); ?></td>
                <td><?php echo($it['qty']); ?></td>
                <td><?php echo number_format($it['sub'],0, ',', '.'); ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id_menu" value="<?php echo $it['id_menu'];?>">
                        <button type="submit" name="hapus_item">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="3"><b>Total</b></td>
                <td colspan="2">
                    <b>Rp <?php echo number_format($total, 0, ',', '.'); ?></b>
                </td>
            </tr>
        </table>
            <form method="POST" class="form-menu">
                <label>Nama Pemesan</label>
                <input type="text" name="nama_pemesan" required>

                <label>Nomor Meja</label>
                <input type="text" name="nomor_meja" required>

                <label>Catatan (Opsional)</label>
                <input type="text" name="catatan">

                <button type="submit" name="checkout">Checkout</button>
            </form>
            <form method="POST">
                <button type="submit" name="kosongkan">Kosongkan Keranjang</button>
            </form>
            <?php } else{?>
                <p>Keranjang masih kosong.</p>
            <?php } ?>     
</body>
</html>