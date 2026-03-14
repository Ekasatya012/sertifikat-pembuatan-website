<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION["pengguna"])) {
	echo "<script> alert('Anda belum login');</script>";
	echo "<script> location ='login.php';</script>";
}
?>

<?php include 'header.php'; ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('foto/bg.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-center">
			<div class="col-md-9 ftco-animate mb-5 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span> <span><a href="product.html">Check Out <i class="fa fa-chevron-right"></i></a></span></p>
				<h2 class="mb-0 bread">Check Out</h2>
			</div>
		</div>
	</div>
</section>
<section id="home-section" class="hero">
	<div class="container mt-4">
		<div class="row">
			<div class="col-md-12 ftco-animate">
				<div class="cart-list">
					<table class="table">
						<thead class="bg-primary text-white">
							<tr class="text-center">
								<th>No</th>
								<th>Konser</th>
								<th>Waktu Tiket</th>
								<th>Harga</th>
								<th>Jumlah Beli</th>
								<th>SubHarga</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$nomor = 1;
							$totalbelanja = 0;
							foreach ($_SESSION["keranjang"] as $idkonser => $row) : ?>
								<?php
								$explode = explode(',', $row);
								$jumlah = $explode[0];
								$waktutiket = $explode[1];
								$ambil = $koneksi->query("SELECT * FROM konser 
								WHERE idkonser='$idkonser'");
								$pecah = $ambil->fetch_assoc();
								$totalharga = $pecah["hargakonser"] * $jumlah;
								?>
								<tr>
									<td><?php echo $nomor; ?></td>
									<td><?php echo $pecah['namakonser']; ?></td>
									<td><?= tanggal(date("Y-m-d", strtotime($waktutiket))) . ' ' . date("H:i", strtotime($waktutiket)); ?></td>
									<td>Rp <?php echo number_format($pecah['hargakonser']); ?></td>
									<td><?php echo $jumlah; ?></td>
									<td>Rp <?php echo number_format($totalharga); ?></td>
								</tr>
								<?php $nomor++; ?>
								<?php $totalbelanja += $totalharga; ?>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="ftco-section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-10 ftco-animate">
				<form method="post">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Nama Pelanggan</label>
								<input type="text" readonly value="<?php echo $_SESSION["pengguna"]['nama'] ?>" class="form-control" name="namapelanggan">
							</div>
							<div class="form-group">
								<label>No. Handphone Pelanggan</label>
								<input type="text" readonly value="<?php echo $_SESSION["pengguna"]['telepon'] ?>" class="form-control">
							</div>
							<button class="btn btn-primary pull-right btn-lg" name="checkout">Selesaikan Pembayaran</button>
						</div>
					</div>
				</form>
			</div> <!-- .col-md-8 -->
		</div>
	</div>
</section>
<?php
if (isset($_POST["checkout"])) {
	$notransaksi = '#INV-' . date("Ymdhis");
	$id = $_SESSION["pengguna"]["id"];
	$tanggalbeli = date("Y-m-d");
	$waktu = date("Y-m-d H:i:s");
	$totalbeli = $totalbelanja;
	$koneksi->query(
		"INSERT INTO pembelian(notransaksi,
				id, tanggalbeli, totalbeli, statusbeli, waktu)
				VALUES('$notransaksi','$id', '$tanggalbeli', '$totalbeli', 'Belum Bayar', '$waktu')"
	) or die(mysqli_error($koneksi));
	$idpembelian_barusan = $koneksi->insert_id;
	foreach ($_SESSION['keranjang'] as $idkonser => $row) {
		$explode = explode(',', $row);
		$jumlah = $explode[0];
		$waktutiket = $explode[1];
		$ambil = $koneksi->query("SELECT*FROM konser WHERE idkonser='$idkonser'");
		$perkonser = $ambil->fetch_assoc();
		$nama = $perkonser['namakonser'];
		$harga = $perkonser['hargakonser'];
		$subharga = $perkonser['hargakonser'] * $jumlah;
		$koneksi->query("INSERT INTO pembeliankonser (idpembelian, idkonser, nama, harga, subharga, jumlah, waktutiket)
					VALUES ('$idpembelian_barusan','$idkonser', '$nama','$harga','$harga','$jumlah','$waktutiket')") or die(mysqli_error($koneksi));
	}
	unset($_SESSION["keranjang"]);
	echo "<script> alert('Pembelian Sukses');</script>";
	echo "<script> location ='riwayat.php';</script>";
}
?>
<?php
include 'footer.php';
?>

<script>
	function check() {
		var num2 = document.getElementById("totalbelanja").value;
		result = parseInt(num1) + parseInt(num2);
		document.getElementById("grandtotal").value = result;

	}
</script>