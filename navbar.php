<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="menu-admin">
    <?php if ($_SESSION['role'] == 'admin'){ ?>
        <a href="menu.php">Menu</a>
        <a href="kategori.php">Kategori</a>
        <a href="laporan.php">Laporan</a>
        <a href="stok.php">Stok</a>
        <a href="karyawan.php">Karyawan</a>
    <?php } ?>
    <a href="transaksi_baru.php">Transaksi Baru</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="logout.php">Keluar</a>
</nav>
