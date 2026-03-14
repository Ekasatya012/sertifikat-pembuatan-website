<?php
$ambil = $koneksi->query("SELECT * FROM konser WHERE idkonser='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>
<?php
$datakategori = array();
$ambil = $koneksi->query("SELECT * FROM kategori");
while ($tiap = $ambil->fetch_assoc()) {
	$datakategori[] = $tiap;
}
?>
<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Ubah Konser</h6>
			</div>
			<div class="card-body">
				<form method="post" enctype="multipart/form-data">
					<div class="form-group">
						<label>Nama Konser</label>
						<input type="text" name="nama" class="form-control" value="<?php echo $pecah['namakonser']; ?>">
					</div>
					<div class="form-group">
						<label>Nama Kategori</label>
						<select class="form-control" name="idkategori">
							<option value="">Pilih Kategori</option>
							<?php foreach ($datakategori as $key => $value) : ?>

								<option value="<?php echo $value["idkategori"] ?>" <?php if ($pecah["idkategori"] == $value["idkategori"]) {
																						echo "selected";
																					} ?>><?php echo $value["namakategori"] ?></option>
							<?php endforeach ?>
						</select>
					</div>
					<div class="form-group">
						<label>Harga Tiket Rp</label>
						<input type="number" name="harga" class="form-control" value="<?php echo $pecah['hargakonser']; ?>">
					</div>
					<div class="form-group">
						<img src="../foto/<?php echo $pecah['fotokonser']; ?>" width="200">
					</div>
					<div class="form-group">
						<label> Ganti Foto</label>
						<input type="file" class="form-control" name="foto">
					</div>
					<div class="form-group">
						<label>Deskripsi</label>
						<textarea name="deskripsi" class="form-control" id="deskripsi" rows="10">
		 <?php echo $pecah['deskripsikonser']; ?>
	 </textarea>
					</div>
					<button class="btn btn-primary" name="ubah">Ubah</button>
					<script>
						CKEDITOR.replace('deskripsi');
					</script>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h5>Foto</h5>
			</div>
			<div class="card-body table-border-style">
				<form method="post" enctype="multipart/form-data">
					<div class="form-group">
						<label>Foto</label>
						<input type="file" class="form-control" name="fotokonser" required>
					</div>
					<button type="submit" class="btn float-right btn-primary mb-5" name="simpanfoto">Simpan</button>
				</form>
				<div class="table-responsive">
					<table class="table table-hover">
						<thead>
							<tr>
								<th>No.</th>
								<th>Foto</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$no = 1;
							$ambilfoto = $koneksi->query("SELECT * FROM konserfoto where idkonser='$_GET[id]' order by idkonserfoto asc");
							while ($foto = $ambilfoto->fetch_array()) :
							?>
								<tr>
									<td><?= $no ?></td>
									<td><img src="../foto/<?php echo $foto['foto'] ?>" width="100px"></td>
									<td>
										<a class="btn btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus data ini ?')" href="index.php?halaman=konserfotohapus&id=<?php echo $foto['idkonserfoto']; ?>&idkonser=<?= $_GET['id'] ?>">Hapus</a>
									</td>
								</tr>
							<?php
								$no++;
							endwhile;
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
if (isset($_POST['ubah'])) {
	$namafoto = $_FILES['foto']['name'];
	$lokasifoto = $_FILES['foto']['tmp_name'];
	if (!empty($lokasifoto)) {
		move_uploaded_file($lokasifoto, "../foto/$namafoto");
		$koneksi->query("UPDATE konser SET namakonser='$_POST[nama]',idkategori='$_POST[idkategori]',hargakonser='$_POST[harga]',fotokonser='$namafoto', deskripsikonser='$_POST[deskripsi]' WHERE idkonser='$_GET[id]'");
	} else {
		$koneksi->query("UPDATE konser SET namakonser='$_POST[nama]', idkategori='$_POST[idkategori]',hargakonser='$_POST[harga]', deskripsikonser='$_POST[deskripsi]' WHERE idkonser='$_GET[id]'");
	}
	echo "<script>alert('Data Konser Berhasil Diubah');</script>";
	echo "<script>location='index.php?halaman=konser';</script>";
}
if (isset($_POST['simpanfoto'])) {
	$namafoto = $_FILES['fotokonser']['name'];
	$lokasifoto = $_FILES['fotokonser']['tmp_name'];
	move_uploaded_file($lokasifoto, "../foto/$namafoto");
	$koneksi->query("INSERT INTO konserfoto
		(idkonser,foto)
		VALUES('$_GET[id]','$namafoto')") or die(mysqli_error($koneksi));
	echo "<script>alert('Foto Berhasil Di Simpan');</script>";
	echo "<script> location ='index.php?halaman=ubahkonser&id=$_GET[id]';</script>";
}
?>