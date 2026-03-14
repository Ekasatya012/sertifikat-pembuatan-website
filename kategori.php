<?php
session_start();
include 'koneksi.php';
if (!empty($_POST['keyword'])) {
	$keyword = $_POST['keyword'];
} else {
	$keyword = "";
}
?>

<?php include 'header.php';
$kategori = $_GET["id"];


$semuadata = array();
$ambil = $koneksi->query("SELECT*FROM konser WHERE (namakonser LIKE '%$keyword%' OR namakonser LIKE '%$keyword%' OR hargakonser LIKE '%$keyword%') and idkategori = $kategori");
while ($pecah = $ambil->fetch_assoc()) {
	$semuadata[] = $pecah;
}
?>
<?php
$datakategori = array();
$ambil = $koneksi->query("SELECT * FROM kategori");
while ($tiap = $ambil->fetch_assoc()) {
	$datakategori[] = $tiap;
}
?>
<?php $am = $koneksi->query("SELECT * FROM kategori where idkategori='$kategori'");
$pe = $am->fetch_assoc()
?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('foto/bg.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-center">
			<div class="col-md-9 ftco-animate mb-5 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span> <span>Kategori <i class="fa fa-chevron-right"></i></span></p>
				<h2 class="mb-0 bread">Kategori</h2>
			</div>
		</div>
	</div>
</section>
<section class="ftco-section">
	<div class="container">
		<div class="row mb-3 pb-3">
			<div class="col-md-12 heading-section ftco-animate">
				<h3 class="mb-4">Kategori : <?php echo $pe["namakategori"] ?></h3>
				<?php if (empty($semuadata)) : ?>
					<div class="alert alert-danger">Konser <strong><?php echo  $pe["namakategori"] ?></strong> Kosong</div>
				<?php endif ?>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row mb-5">
			<div class="col-md-12">
				<form method="post">
					<div class="row">
						<div class="col-md-9  my-auto">
							<div class="form-group">
								<input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Masukkan kata pencarian" class="form-control">
							</div>
						</div>
						<div class="col-md-3">
							<button type="submit" name="cari" value="cari" class="btn btn-primary btn-block" style="padding:14px">Cari</button>
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="row">
			<?php foreach ($semuadata as $key => $konser) : ?>
				<div class="col-md-4 d-flex">
					<div class="product ftco-animate">
						<div class="img d-flex align-items-center justify-content-center" style="background-image: url(foto/<?php echo $konser['fotokonser'] ?>);">
							<div class="desc">
								<p class="meta-prod d-flex">
									<a href="detail.php?id=<?php echo $konser['idkonser']; ?>" class="d-flex align-items-center justify-content-center"><span class="flaticon-visibility"></span></a>
								</p>
							</div>
						</div>
						<div class="text text-center">
							<span class="category"><?= $pe["namakategori"] ?></span>
							<h2><?php echo $konser['namakonser'] ?></h2>
							<p class="mb-0"><span class="price price-sale"></span> <span class="price">Rp <?php echo number_format($konser['hargakonser']) ?></span></p>

						</div>
					</div>
				</div>
			<?php endforeach ?>
		</div>
	</div>
</section>

<?php
include 'footer.php';
?>