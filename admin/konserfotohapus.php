
<?php
$koneksi->query("DELETE FROM konserfoto WHERE idkonserfoto='$_GET[id]'");
echo "<script>alert('Foto Berhasil Di Hapus');</script>";
echo "<script> location ='index.php?halaman=ubahkonser&id=$_GET[idkonser]';</script>";
?>