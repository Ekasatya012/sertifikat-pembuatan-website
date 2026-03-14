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
				<p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Riwayat Pembelian Tiket konser<i class="fa fa-chevron-right"></i></span></p>
				<h2 class="mb-0 bread">Riwayat Pembelian Tiket Konser</h2>
			</div>
		</div>
	</div>
</section>
<br><br>
<section id="home-section" class="hero">
	<div class="container mt-4">
		<div class="row">
			<div class="col-md-12 ftco-animate">
				<div class="cart-list">
					<table class="table">
						<thead class="bg-primary text-white">
							<tr class="text-center">
								<th width="10px">No</th>
								<th width="30%x">Daftar</th>
								<th>Tanggal Pesan</th>
								<th>Total</th>
								<th>Opsi</th>
								<th>Bukti Pembayaran</th>
							</tr>
						</thead>
						<tbody>
							<?php $nomor = 1;
							$id = $_SESSION["pengguna"]['id'];
							$ambil = $koneksi->query("SELECT *, pembelian.idpembelian as idpembelianreal FROM pembelian left join pembayaran on pembelian.idpembelian = pembayaran.idpembelian WHERE pembelian.id='$id' order by pembelian.tanggalbeli desc, pembelian.idpembelian desc");
							while ($pecah = $ambil->fetch_assoc()) { ?>
								<tr>
									<td><?php echo $nomor; ?></td>
									<td>
										<ul>
											<?php $ambilkonser = $koneksi->query("SELECT * FROM pembeliankonser join konser on pembeliankonser.idkonser = konser.idkonser where idpembelian='$pecah[idpembelianreal]'");
											while ($konser = $ambilkonser->fetch_assoc()) { ?>
												<li>
													<?= $konser['namakonser'] ?> x <?= $konser['jumlah'] ?> (<?= tanggal(date("Y-m-d", strtotime($konser['waktutiket']))) . ' ' . date("H:i", strtotime($konser['waktutiket'])); ?>)
												</li>
											<?php } ?>
										</ul>
									</td>
									<td><?php echo tanggal($pecah['tanggalbeli']) . '<br>Jam ' . date('H:i', strtotime($pecah['waktu'])) ?></td>
									<td>Rp. <?php echo number_format($pecah["totalbeli"]); ?></td>
									<td>
										<?php if ($pecah['statusbeli'] == "Belum Bayar") {
											$deadline = date('Y-m-d H:i', strtotime($pecah['waktu'] . ' +1 day'));
											$harideadline = date('Y-m-d', strtotime($pecah['waktu'] . ' +1 day'));
											$jamdeadline = date('H:i', strtotime($pecah['waktu'] . ' +1 day'));
											if (date('Y-m-d H:i') >= $deadline) {
												echo 'Waktu pembayaran<br>telah habis';
											} else { ?>
												<a href="pembayaran.php?id=<?php echo $pecah["idpembelianreal"] ?>" class="btn btn-success">Silahkan Upload<br>Pembayaran Sebelum<br><?= tanggal($harideadline) . ' - Pukul ' . $jamdeadline . ' W.I.B' ?></a>
											<?php }
										} elseif ($pecah['statusbeli'] == "Sudah Upload Bukti Pembayaran") { ?>
											<a class="btn btn-primary text-white">Menunggu Konfirmasi Admin</a>
										<?php } elseif ($pecah['statusbeli'] == "Pesanan Di Terima") { ?>
											<a class="btn btn-primary" href="tiket.php?id=<?= $pecah['idpembelian'] ?>" target="_blank">Nota (Tukarkan nota ini di loket untuk mendapatkan tiket masuk)</a>
										<?php } elseif ($pecah['statusbeli'] == "Pesanan Di Tolak") { ?>
											<a class="btn btn-danger text-white">Pesanan Anda Di Tolak</a>
										<?php } ?>
										<br>
										<br>
									</td>
									<td><img width="100px" src="foto/<?= $pecah['bukti'] ?>" alt=""></td>
								</tr>
								<?php $nomor++; ?>
							<?php  } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
<div style="padding-top:250px"></div>
<?php
include 'footer.php';
?>