<?php

$ambil = $koneksi->query("SELECT*FROM konser WHERE idkonser='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
$fotokonser = $pecah['fotokonser'];
if (file_exists("../foto$fotokonser")) {
	unlink("../foto$fotokonser");
}


$koneksi->query("DELETE FROM konser WHERE idkonser='$_GET[id]'");

echo "<script>alert('Konser Berhasil Di Hapus');</script>";
echo "<script>location='index.php?halaman=produk';</script>";
