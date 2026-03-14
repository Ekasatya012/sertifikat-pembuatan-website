<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Data Pembelian Tiket</h6>
			</div>
			<div class="card-body">
				<table class="table table-bordered" id="table">
					<thead class="bg-primary text-white">
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Daftar</th>
							<th>Tanggal Pembelian</th>
							<th>Total Pembelian</th>
							<th>Status</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $nomor = 1; ?>
						<?php $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pengguna ON pembelian. id=pengguna.id where statusbeli != 'Belum Bayar' order by pembelian.tanggalbeli desc, pembelian.idpembelian desc"); ?>
						<?php while ($pecah = $ambil->fetch_assoc()) { ?>
							<tr>
								<td><?php echo $nomor; ?></td>
								<td><?php echo $pecah['nama'] ?></td>
								<td>
									<ul>
										<?php $ambilkonser = $koneksi->query("SELECT * FROM pembeliankonser join konser on pembeliankonser.idkonser = konser.idkonser where idpembelian='$pecah[idpembelian]'");
										while ($konser = $ambilkonser->fetch_assoc()) { ?>
											<li>
												<?= $konser['namakonser'] ?> x <?= $konser['jumlah'] ?> (<?= tanggal(date("Y-m-d", strtotime($konser['waktutiket']))) . ' ' . date("H:i", strtotime($konser['waktutiket'])); ?>)
											</li>
										<?php } ?>
									</ul>
								</td>
								<td><?= tanggal(date('Y-m-d', strtotime($pecah['tanggalbeli']))) ?></td>
								<td>Rp. <?php echo number_format($pecah['totalbeli']) ?></td>
								<td><?php echo $pecah['statusbeli'] ?></td>
								<td>
									<a href="index.php?halaman=pembayaran&id=<?php echo $pecah['idpembelian'] ?>" class="btn btn-info">Detail</a>
								</td>
							</tr>
							<?php $nomor++; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>