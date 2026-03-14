<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<a href="index.php?halaman=tambahkonser" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah konser</a>
</div>
<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Data Konser</h6>
			</div>
			<div class="card-body">
				<table class="table table-bordered table-striped" id="table">
					<thead class="bg-primary text-white">
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Kategori</th>
							<th>Harga</th>
							<th>Foto</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $nomor = 1; ?>
						<?php $ambil = $koneksi->query("SELECT*FROM konser LEFT JOIN kategori ON konser.idkategori=kategori.idkategori"); ?>
						<?php while ($pecah = $ambil->fetch_assoc()) { ?>
							<tr>
								<td><?php echo $nomor; ?></td>
								<td><?php echo $pecah['namakonser'] ?></td>
								<td><?php echo $pecah['namakategori'] ?></td>
								<td><?php echo rupiah($pecah['hargakonser']) ?></td>
								<td>
									<img src="../foto/<?php echo $pecah['fotokonser'] ?>" width="100px">
								</td>
								<td>
									<a href="index.php?halaman=ubahkonser&id=<?php echo $pecah['idkonser']; ?>" class="btn btn-warning m-1">Ubah</a>
									<a href="index.php?halaman=hapuskonser&id=<?php echo $pecah['idkonser']; ?>" class="btn btn-danger m-1" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data ?')">Hapus</a>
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