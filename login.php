<?php
session_start();
include "koneksi.php";

$error ="";

if(isset($_POST['login'])){
    $username =$_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM karyawan WHERE username =?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if($user && password_verify($password, $user['password'])){
        $_SESSION['id_karyawan'] = $user ['id_karyawan'];
        $_SESSION['nama_karyawan'] = $user ['nama_karyawan'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin'){
            header("location: laporan.php");
        }else{
            header("location: transaksi_baru.php");
        }
    }else{
        $error = "Username atau Password salah";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login Karyawan</h1>
    <?php if($error!=""){
        echo "<p>$error</p>";
    }?>

    <form method="POST">
        <label>Username</label><br><br>
        <input type="text" name="username"><br><br>

        <label>Password</label><br><br>
        <input type="password" name="password"><br><br>

        <button type="submit" name="login">Masuk</button>
    </form>
</body>
</html>