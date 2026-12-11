<?php
session_start();
if(!isset($_SESSION['id_karyawan'])){
    header("location : login.php")
    exit;
}
include "koneksi.php";

$id =$_GET[----];

$stmt = mysqli_prepare($koneksi,)