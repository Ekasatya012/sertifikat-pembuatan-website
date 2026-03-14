<?php
session_start();
$idkonser = $_GET["id"];
unset($_SESSION["keranjang"][$idkonser]);
include 'koneksi.php';

echo "<script> alert('Konser Terhapus');</script>";
echo "<script> location ='keranjang.php';</script>";
