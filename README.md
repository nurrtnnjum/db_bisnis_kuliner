
# 🍽️ DAPUR NUSANTARA

### Sistem Informasi Pemesanan dan Pengelolaan Rumah Makan Berbasis Web

Websites **Dapur Nusantara** merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pemesanan makanan dan pengelolaan operasional rumah makan secara lebih praktis, terstruktur, dan efisien. 
Selain itu, websites ini di buat untuk memenuhi syarat UAS pada matakuliah Web Pemprograman, jadi mohon maaf apabila websites ini masih belum sempurna.🙏 

---

## Daftar Isi

1. [Tentang Proyek](#-tentang-proyek)
2. [Tujuan Pengembangan](#-tujuan-pengembangan)
3. [Fitur Aplikasi](#-fitur-aplikasi)
4. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
5. [Struktur Folder](#-struktur-folder)
6. [Persyaratan Sistem](#-persyaratan-sistem)
7. [Instalasi dan Konfigurasi](#-instalasi-dan-konfigurasi)
8. [Panduan Penggunaan](#-panduan-penggunaan)
9. [Database](#-database)
10. [Tampilan Aplikasi](#-tampilan-aplikasi)
11. [Pemecahan Masalah](#-pemecahan-masalah)
12. [Pengembangan Selanjutnya](#-pengembangan-selanjutnya)
13. [Pengembang](#-pengembang)

---

## 📖 Tentang Proyek

Dapur Nusantara adalah sistem informasi rumah makan berbasis web yang dirancang untuk membantu pelanggan dalam melihat daftar makanan dan melakukan pemesanan secara online, sekaligus membantu pihak pengelola dalam mengatur data operasional rumah makan.

Aplikasi ini menyediakan halaman publik yang dapat diakses pelanggan untuk melihat menu makanan yang tersedia dan memasukkan pilihan makanan ke dalam keranjang pesanan.

Selain itu, tersedia halaman pengelolaan yang digunakan oleh admin atau petugas untuk mengelola data menu, kategori, karyawan, stok bahan baku, transaksi, dan laporan penjualan.

Dengan adanya sistem ini, proses pengelolaan rumah makan diharapkan menjadi lebih terorganisir dan mudah dilakukan.

## 🎯 Tujuan Pengembangan

Tujuan pengembangan aplikasi Dapur Nusantara adalah:

- Mempermudah pelanggan dalam melihat daftar menu makanan.
- Memudahkan pelanggan dalam memilih beberapa menu sebelum melakukan pemesanan.
- Membantu pengelola mengatur data makanan dan kategori menu.
- Mempermudah pencatatan transaksi penjualan.
- Membantu pengelola memantau stok bahan baku.
- Menyediakan informasi riwayat dan laporan transaksi.
- Menerapkan pengetahuan pemrograman web dan pengelolaan database dalam sebuah proyek nyata.

## ✨ Fitur Aplikasi

### 1. Halaman Publik

Halaman publik merupakan bagian aplikasi yang dapat diakses oleh pelanggan.

Fitur yang tersedia:

- **Beranda:** Menampilkan informasi dan daftar menu rumah makan.
- **Daftar Menu:** Menampilkan makanan yang tersedia beserta informasi harga dan gambar.
- **Tambah Pesanan:** Pelanggan dapat memasukkan menu pilihan ke keranjang.
- **Keranjang Pesanan:** Menampung beberapa pilihan menu sebelum pelanggan melanjutkan proses pemesanan.
- **Pengelolaan Keranjang:** Pelanggan dapat mengatur jumlah pesanan, menghapus item, atau mengosongkan keranjang.
- **Proses Pemesanan:** Menjadi bagian dari alur pemesanan pelanggan.

### 2. Halaman Admin

Halaman admin digunakan untuk membantu pengelolaan data rumah makan.

Fitur yang dikembangkan meliputi:

- **Dashboard:** Halaman utama pengelolaan aplikasi.
- **Manajemen Menu:** Menambahkan, mengubah, dan menghapus data menu.
- **Manajemen Kategori:** Mengelola kategori makanan.
- **Manajemen Karyawan:** Mengelola data karyawan.
- **Manajemen Stok:** Mengelola informasi stok bahan baku.
- **Transaksi Baru:** Membantu proses pencatatan transaksi.
- **Riwayat Transaksi:** Melihat data transaksi yang telah tercatat.
- **Laporan Penjualan:** Menampilkan informasi penjualan.

### 3. Pengelolaan Data

Aplikasi menggunakan database MySQL untuk menyimpan informasi yang diperlukan, seperti:

- Data menu makanan.
- Data kategori.
- Data karyawan.
- Data transaksi.
- Detail transaksi.
- Data bahan baku.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi          | Kegunaan                              |
| ------------------ | ------------------------------------- |
| HTML5              | Membuat struktur halaman web          |
| CSS3               | Mengatur tampilan dan desain aplikasi |
| PHP                | Mengelola proses dan logika aplikasi  |
| MySQL              | Menyimpan dan mengelola database      |
| JavaScript         | Mendukung interaksi pada halaman web  |
| XAMPP              | Menjalankan server lokal              |
| phpMyAdmin         | Mengelola database MySQL              |
| Visual Studio Code | Editor untuk menulis kode program     |
| Git                | Mengelola riwayat perubahan kode      |

---

## 📂 Struktur Folder

Berikut gambaran struktur file utama proyek Dapur Nusantara. Nama file dapat disesuaikan dengan file yang benar-benar terdapat di dalam folder proyek.

```text
db_bisnis_kuliner/
│
├── gambar/
│   └── ...                 # Gambar menu makanan
│
├── index.php               # Halaman awal aplikasi
├── beranda.php              # Halaman publik
├── beranda.css              # Styling halaman beranda
│
├── login.php                # Halaman login
├── logout.php               # Proses logout
├── koneksi.php              # Koneksi database
├── navbar.php               # Navigasi aplikasi
│
├── menu.php                 # Pengelolaan data menu
├── tambahmenu.php           # Menambahkan menu
├── editmrnu.php             # Mengubah data menu
├── kategori.php             # Pengelolaan kategori
│
├── karyawan.php             # Pengelolaan karyawan
├── stok.php                 # Pengelolaan stok bahan baku
│
├── pesan.php                # Keranjang dan proses pesanan
├── cekpesanan.php           # Pengecekan pesanan
├── pesansukses.php          # Halaman pesanan berhasil
│
├── transaksibaru.php        # Transaksi baru
├── riwayat.php              # Riwayat transaksi
├── laporan.php              # Laporan penjualan
├── detailstruk.php          # Detail struk transaksi
│
├── style.css                # Styling halaman pengelolaan
└── README.md                # Dokumentasi proyek
```

> Catatan: Struktur di atas merupakan gambaran berdasarkan file proyek yang sudah dibahas. Pastikan nama file dan folder disesuaikan dengan kondisi terbaru di komputer atau repository.

---

## 💻 Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat memiliki:

- Sistem operasi Windows atau sistem operasi lain yang mendukung XAMPP.
- XAMPP dengan Apache, PHP, dan MySQL/MariaDB.
- Visual Studio Code atau editor kode lainnya.
- Browser seperti Google Chrome atau Microsoft Edge.
- Database MySQL.

---

## 🚀 Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi Dapur Nusantara di komputer lokal.

### 1. Mengunduh Proyek

Clone repository menggunakan Git:

```bash
git clone URL_REPOSITORY
```

Atau unduh proyek dalam bentuk ZIP, kemudian ekstrak folder proyek.

### 2. Memindahkan Folder Proyek

Pindahkan folder proyek ke direktori:

```text
C:\xampp\htdocs\
```

Pastikan susunan folder menjadi:

```text
C:\xampp\htdocs\db_bisnis_kuliner\
```

### 3. Menjalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

- Apache
- MySQL

Pastikan kedua layanan berjalan dengan baik.

### 4. Membuat Database

1. Buka browser.
2. Akses `http://localhost/phpmyadmin`.
3. Buat database baru dengan nama:

```sql
db_bisnis_kuliner
```

4. Import file database proyek melalui menu **Import** jika file SQL sudah disediakan.

> Penting: File ekspor database (.sql) perlu disertakan dalam repository agar pengguna lain dapat membuat struktur tabel dan data awal aplikasi. Nama file SQL perlu disesuaikan dengan file yang benar-benar tersedia.

### 5. Mengatur Koneksi Database

Buka file `koneksi.php`, kemudian sesuaikan konfigurasi database:

```php
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_bisnis_kuliner";

$koneksi = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
```

Konfigurasi di atas merupakan contoh untuk instalasi XAMPP lokal dengan pengaturan MySQL bawaan. Sesuaikan jika konfigurasi komputer berbeda.

### 6. Menjalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/db_bisnis_kuliner/
```

Jika halaman aplikasi berhasil ditampilkan, berarti proyek sudah dapat dijalankan di server lokal.

---

## 📱 Panduan Penggunaan

### A. Penggunaan oleh Pelanggan

1. Buka halaman beranda Dapur Nusantara.
2. Lihat daftar makanan yang tersedia.
3. Pilih makanan yang ingin dipesan.
4. Tekan tombol tambah pesanan.
5. Pilihan menu akan masuk ke keranjang.
6. Pelanggan dapat kembali memilih menu lainnya.
7. Buka halaman keranjang untuk memeriksa pesanan.
8. Sesuaikan jumlah pesanan atau hapus menu jika diperlukan.
9. Lanjutkan ke tahap pemesanan sesuai alur aplikasi.

### B. Penggunaan oleh Admin

1. Buka halaman login.
2. Masukkan akun yang telah terdaftar.
3. Setelah berhasil login, masuk ke halaman pengelolaan.
4. Pilih menu pengelolaan sesuai kebutuhan.

Admin dapat melakukan beberapa aktivitas, seperti:

- Menambah dan mengubah menu makanan.
- Mengatur kategori makanan.
- Mengelola data karyawan.
- Memantau stok bahan baku.
- Mencatat transaksi.
- Melihat riwayat transaksi.
- Memeriksa laporan penjualan.

---

## 🗄️ Database

Aplikasi Dapur Nusantara menggunakan database MySQL dengan nama:

```text
db_bisnis_kuliner
```

Database digunakan untuk menyimpan data yang dibutuhkan oleh sistem.

Beberapa tabel utama yang digunakan:

| Nama Tabel         | Keterangan                             |
| ------------------ | -------------------------------------- |
| `menu`             | Menyimpan data menu makanan            |
| `kategori`         | Menyimpan kategori makanan             |
| `karyawan`         | Menyimpan data karyawan                |
| `transaksi`        | Menyimpan data transaksi               |
| `detail_transaksi` | Menyimpan rincian menu dalam transaksi |
| `bahan_baku`       | Menyimpan data bahan baku              |

### Status Menu

Menu makanan memiliki status ketersediaan, antara lain:

- `tersedia`: Menu dapat dipesan.
- `habis`: Menu sedang tidak tersedia.

Sistem menggunakan status tersebut untuk membantu menampilkan menu yang dapat dipesan pelanggan.

### Keranjang Pesanan

Keranjang pelanggan menggunakan PHP Session sehingga pilihan menu dapat disimpan sementara selama sesi pengguna berlangsung.

Data keranjang publik disimpan menggunakan:

```php
$_SESSION['keranjang_publik']
```

Dengan demikian, pelanggan dapat memilih lebih dari satu menu sebelum melanjutkan pemesanan.

---

## 🖼️ Tampilan Aplikasi

Dokumentasi ini dapat dilengkapi dengan tangkapan layar halaman aplikasi agar pengguna lebih mudah memahami tampilan dan alur sistem.

Contoh gambar yang dapat ditambahkan:

```text
screenshots/
├── beranda.png
├── daftar-menu.png
├── keranjang.png
├── login.png
├── dashboard.png
├── manajemen-menu.png
└── laporan.png
```

Untuk menampilkan gambar di README, gunakan format Markdown berikut:

```markdown
![Halaman Beranda](screenshots/beranda.png)
```

---

## 🔧 Pemecahan Masalah

Berikut beberapa masalah yang mungkin terjadi ketika menjalankan aplikasi.

### 1. Apache Tidak Dapat Berjalan

Kemungkinan terdapat konflik penggunaan port.

Solusi:

- Periksa port Apache pada XAMPP.
- Pastikan tidak ada aplikasi lain yang menggunakan port yang sama.
- Sesuaikan konfigurasi Apache jika diperlukan.

### 2. Koneksi Database Gagal

Kemungkinan nama database atau konfigurasi koneksi tidak sesuai.

Solusi:

- Pastikan MySQL sudah aktif.
- Periksa nama database.
- Periksa username dan password pada `koneksi.php`.
- Pastikan database sudah dibuat dan diimpor.

### 3. Halaman Tidak Ditemukan (404 Not Found)

Kemungkinan alamat URL atau nama file tidak sesuai.

Solusi:

- Pastikan folder proyek berada di `htdocs`.
- Periksa kembali alamat localhost.
- Periksa penulisan nama file, termasuk huruf dan ekstensi.

### 4. Gambar Menu Tidak Muncul

Kemungkinan lokasi gambar atau nama file tidak sesuai.

Solusi:

- Pastikan gambar berada di folder yang benar.
- Periksa nama file gambar.
- Pastikan lokasi gambar pada kode PHP sesuai dengan struktur folder.

---

## 🌱 Pengembangan Selanjutnya

Aplikasi Dapur Nusantara masih dapat dikembangkan dengan beberapa fitur tambahan, seperti:

- Penyempurnaan desain halaman beranda.
- Peningkatan pengalaman pengguna pada keranjang pesanan.
- Penambahan fitur pencarian dan filter menu.
- Penyempurnaan proses pemesanan online.
- Penambahan validasi data pada setiap proses input.
- Pengembangan laporan penjualan yang lebih informatif.
- Peningkatan keamanan sistem login.
- Pengembangan tampilan yang responsif untuk perangkat mobile.

---

## 👩‍💻 Pengembang

**Dapur Nusantara** dikembangkan sebagai proyek pembelajaran dan penerapan pemrograman web.

| Informasi          | Keterangan                      |
| ------------------ | ------------------------------- |
| Nama Proyek        | Dapur Nusantara                 |
| Jenis Aplikasi     | Sistem Informasi Rumah Makan    |
| Platform           | Website                         |
| Bahasa Pemrograman | PHP, HTML, CSS, JavaScript      |
| Database           | MySQL                           |
| Pengembangan       | Proyek Pembelajaran Informatika |

---

\<p align="center">
&#x20; \*\*Dapur Nusantara — Menyajikan Kemudahan dalam Setiap Pesanan.\*\* 🍽️
\</p>

