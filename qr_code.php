
<?php
$url = "http://localhost/db_bisnis_kuliner/";

$qrCode = "https://api.qrserver.com/v1/create-qr-code/?size=350x350&data=" . urlencode($url);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - Rumah Makan Nusantara</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #eee8e5;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .poster {
            width: 380px;
            padding: 35px 25px;
            text-align: center;
            background: #fffaf3;
            border: 3px solid #681f2b;
            border-radius: 18px;
            color: #681f2b;
        }

        .nama-resto {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .garis {
            width: 70px;
            height: 4px;
            background: #d69b45;
            margin: 15px auto;
            border-radius: 10px;
        }

        h2 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .deskripsi {
            color: #665456;
            font-size: 14px;
            line-height: 1.6;
        }

        .qr-container {
            background: white;
            padding: 12px;
            border-radius: 12px;
            display: inline-block;
            margin: 20px 0;
        }

        .qr-container img {
            width: 250px;
            display: block;
        }

        .footer {
            font-size: 13px;
            color: #665456;
        }

        .tombol {
            margin-top: 25px;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            background: #681f2b;
            color: white;
            cursor: pointer;
            font-size: 15px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .poster {
                border: 2px solid #681f2b;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="poster">

        <div class="nama-resto">
            RUMAH MAKAN NUSANTARA
        </div>

        <div class="garis"></div>

        <h2>SCAN ME!</h2>

        <p class="deskripsi">
            Mau makan enak tanpa antre?
            <br>
            Scan QR Code di bawah untuk melihat menu
            dan melakukan pemesanan.
        </p>

        <div class="qr-container">
            <img src="<?php echo htmlspecialchars($qrCode); ?>"
                 alt="QR Code Rumah Makan Nusantara">
        </div>

        <p class="footer">
            Praktis, cepat, dan mudah!
            <br>
            Selamat menikmati hidangan kami ❤️
        </p>

        <button class="tombol" onclick="window.print()">
            Cetak QR Code
        </button>

    </div>

</body>
</html>
