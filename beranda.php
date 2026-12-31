<?php
session_start();
include "koneksi.php";

$menu = mysqli_query($koneksi, "SELECT * FROM menu WHERE status_menu = 'tersedia'");
$jumlah_item = array_sum($_SESSION['keranjang_publik']??[]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Makan Nusantara</title>
    <link rel="stylesheet" href="beranda.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3/dist/tabler-icons.min.css">
</head>
<body>
    <div class="atas">
    <header class="navbar">
        <span class="logo">Rumah Makan Nusantara</span>
        <nav>
            <a href="#">Beranda</a>
            <a href="#menu">Menu</a>
            <a href="login.php">Masuk Kasir</a>
            <a href="pesan.php">Pesanan Saya</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-teks">
            <p class="label">Cita rasa Nusantara</p>
            <h1>Hangatnya masakan rumah, di tiap piring</h1>
            <p class="deskripsi">Hidangan Khas dari berbagai penjuru Nusantara, dimasak segar setiap hari.</p>
            <a href="#menu" class="tombol">Lihat Menu</a>
        </div>
        <img class="hero-foto" src="gambar/hero.jpeg" alt="Hidangan Nusantara">
    </section>
    </div>
    <section class="keunggulan">
        <div class="unggul">
            <i class="ti ti-leaf"></i>
            <h3>Bahan Segar</h3>
            <p>Menggunakan bahan pilihan yang segar untuk menjaga kualitas setiap hidangan.</p>
        </div>
        <div class="unggul">
            <i class="ti ti-flame"></i>
            <h3>Resep Warisan</h3>
            <p>Menghadirkan cita rasa makanan Nusantara dengan resep khas penuh kehangatan.</p>
        </div>
        <div class="unggul">
            <i class="ti ti-coin"></i>
            <h3>Harga Ramah</h3>
            <p>Nikamati hidangan lezat dg harga yang bersahabat.</p>
        </div>
    </section>
    <section class="bagian-menu" id="menu">
        <h2>Menu Kami</h2>
        <div class="grid-menu">
            <?php while($m =mysqli_fetch_assoc($menu)){?>
                <div class="kartu">
                    <?php if (!empty($m['gambar'])) { ?>
                        <img src="gambar/<?php echo $m['gambar']; ?>" alt="<?php echo $m['nama_menu']; ?>">
                    <?php } else { ?>
                        <div class="tanpa-foto"></div>
                    <?php } ?>
                    <div class="kartu-isi">
                        <h3 title="<?php echo htmlspecialchars($m['nama_menu']); ?>"><?php echo htmlspecialchars($m['nama_menu']); ?></h3>
                        <p class="harga">Rp <?php echo number_format($m['harga'],0,'.','.'); ?></p>
                        <a href="pesan.php?tambah=<?php echo $m['id_menu']; ?>&kembali=beranda" class="tombol-pesanan">Pesan</a>
                    </div>
                </div>
                <?php } ?>
        </div>
    </section>
    <section class="info">
        <div>
            <i class="ti ti-clock"></i>
            <h3>Jam Buka</h3>
            <p>Setiap hari, 07.00 - 21.00 WIB</p>
        </div>
        <div>
            <i class="ti ti-map-pin"></i>
            <h3>Lokasi</h3>
            <p>jl. makmur sejahtera, RT 03</p>
        </div>
        <div>
            <i class="ti ti-phone"></i>
            <h3>kontak</h3>
            <p>+62 878 1617 7303</p>
        </div>
    </section>
    <footer class="footer">
        &copy; 2026 Rumah Makan Nusantara
    </footer>
    <?php if($jumlah_item > 0){?>
        <a href="pesan.php" class="bar-keranjang">Pesananmu : <?php echo $jumlah_item;?> item &rarr; Lihat dan Checkout</a>
    <?php } ?>
</body>
</html>