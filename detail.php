<?php
session_start();
include 'koneksi.php';
?>
<?php
$idkonser = $_GET["id"];
$ambil = $koneksi->query("SELECT*FROM konser WHERE idkonser='$idkonser'");
$detail = $ambil->fetch_assoc();
$kategori = $detail["idkategori"];
?>
<?php include 'header.php'; ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('foto/kolam.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-center">
			<div class="col-md-9 ftco-animate mb-5 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Detail Konser <i class="fa fa-chevron-right"></i></span></p>
				<h2 class="mb-0 bread">Detail Konser</h2>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 mb-5 ftco-animate">
				<div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-ride="carousel">
					<div class="carousel-item active">
						<img src="foto/<?php echo $detail["fotokonser"]; ?>" height="700px" style="width: 100%;object-fit:cover">
					</div>
					<?php
					$no = 1;
					$ambilfoto = $koneksi->query("SELECT * FROM konserfoto where idkonser='$detail[idkonser]'");
					while ($foto = $ambilfoto->fetch_assoc()) {
						if ($no == '1') {
							// $aktif = "active";
							$aktif = "";
						} else {
							$aktif = "";
						}
					?>
						<div class="carousel-item <?= $aktif ?>">
							<img src="foto/<?php echo $foto["foto"]; ?>" height="700px" style="width: 100%;object-fit:cover">
						</div>
					<?php
						$no++;
					}
					?>
				</div>
				<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="sr-only">Previous</span>
				</a>
				<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="sr-only">Next</span>
				</a>
			</div>
			<div class="col-lg-6 product-details pl-md-5 ftco-animate">
				<h3><?php echo $detail["namakonser"] ?></h3>
				<p class="price"><span>Rp. <?php echo number_format($detail["hargakonser"]); ?></span></p>
				<br>
				<br>
				<span style="color: #000;font-size:15pt !important;"><?php echo $detail["deskripsikonser"]; ?></span>
				<form method="post">
					<div class="form-group">
						<label>Jumlah</label>
						<input type="number" placeholder="Jumlah" min="1" class="form-control" name="jumlah" max="10" required></input>
						<br>
					</div>
					<div class="form-group">
						<label>Tanggal & Jam</label>
						<input type="datetime-local" class="form-control" name="waktutiket" required></input>
						<br>
					</div>
					<div class="form-group">
						<button class="btn btn-success float-right" name="beli"><i class="fa fa-shopping-cart"></i> Beli</button>
					</div>
				</form>
				<?php
				if (isset($_POST["beli"])) {
					$jumlah = $_POST["jumlah"];
					$waktutiket = $_POST["waktutiket"];
					$_SESSION["keranjang"][$idkonser] = $jumlah . ',' . $waktutiket;
					echo "<script> alert('Tiket Konser Masuk Ke Keranjang');</script>";
					echo "<script> location ='keranjang.php';</script>";
				}
				?>
				<br>
			</div>
		</div>
	</div>
</section>
<?php
include 'footer.php';
?>