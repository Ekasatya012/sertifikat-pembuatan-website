<?php
session_start();
include 'koneksi.php';
?>

<?php include 'header.php'; ?>
<div class="hero-wrap" style="background-image: url('foto/bg.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-8 ftco-animate d-flex align-items-end">
				<div class="text w-100 text-center">
					<h1 class="mb-4">Selamat<span> Datang</span> Di <span>Loket</span> CrowdBeat</h1>
					<p><a href="konser.php" class="btn btn-primary py-2 px-4">Konser Kami</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<section class="ftco-intro">
	<div class="container">
		<div class="row no-gutters">
			<div class="col-md-6 d-flex">
				<div class="intro d-lg-flex w-100 ftco-animate">
					<div class="icon">
						<span class="flaticon-support"></span>
					</div>
					<div class="text">
						<h2>Layanan 24 Jam</h2>
						<p>Melayani Dengan Integritas Dan Pelayanan Yang Terpadu</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 d-flex">
				<div class="intro color-1 d-lg-flex w-100 ftco-animate">
					<div class="icon">
						<span class="flaticon-cashback"></span>
					</div>
					<div class="text">
						<h2>Harga Worth It</h2>
						<p>Kami menjual tiket dengan harga yang ditentukan berdasarkan tiket bersama</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section">
	<div class="container">
		<div class="row justify-content-center pb-5">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<span class="subheading">Tiket</span>
				<h2>Pilihan Tiket Konser Kami</h2>
			</div>
		</div>
		<div class="row">
			<?php $ambil = $koneksi->query("SELECT *FROM konser LEFT JOIN kategori ON konser.idkategori=kategori.idkategori order by idkonser desc limit 3"); ?>
			<?php while ($perkonser = $ambil->fetch_assoc()) { ?>
				<div class="col-md-4 d-flex">
					<div class="product ftco-animate">
						<div class="img d-flex align-items-center justify-content-center" style="background-image: url(foto/<?php echo $perkonser['fotokonser'] ?>);">
							<div class="desc">
								<p class="meta-prod d-flex">
									<a href="detail.php?id=<?php echo $perkonser['idkonser']; ?>" class="d-flex align-items-center justify-content-center"><span class="flaticon-visibility"></span></a>
								</p>
							</div>
						</div>
						<div class="text text-center">
							<span class="category"><?= $perkonser['namakategori'] ?></span>
							<h2><?php echo $perkonser["namakonser"] ?></h2>
							<p class="mb-0"><span class="price price-sale"></span> <span class="price">Rp <?php echo number_format($perkonser['hargakonser']) ?></span></p>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
		<div class="row justify-content-center">
			<div class="col-md-4">
				<a href="konser.php" class="btn btn-primary d-block">Lihat Semua Konser <span class="fa fa-long-arrow-right"></span></a>
			</div>
		</div>
	</div>
</section>
<?php
include 'footer.php';
?>