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
				<h6 class="m-0 font-weight-bold text-primary">Tambah Konser</h6>
			</div>
			<div class="card-body">
				<form method="post" enctype="multipart/form-data">
					<div class="form-group">
						<label>Nama Konser</label>
						<input type="text" class="form-control" name="nama">
					</div>
					<div class="form-group">
						<label>Nama Kategori</label>
						<select class="form-control" name="idkategori">
							<option value="">Pilih Kategori</option>
							<?php foreach ($datakategori as $key => $value) : ?>

								<option value="<?php echo $value["idkategori"] ?>"><?php echo $value["namakategori"] ?></option>

							<?php endforeach ?>
						</select>
					</div>
					<div class="form-group">
						<label>Harga Tiket (Rp)</label>
						<input type="number" class="form-control" name="harga">
					</div>
					<div class="form-group">
						<label>Deskripsi Konser</label>
						<textarea class="form-control" name="deskripsi" id="deskripsi" rows="10"></textarea>
						<script>
							CKEDITOR.replace('deskripsi');
						</script>
					</div>
					<div class="form-group">
						<label>Foto Konser</label>
						<div class="letak-input" style="margin-bottom: 10px;">
							<input type="file" class="form-control" name="foto">
						</div>
					</div>

					<button class="btn btn-primary" name="save"><i class="glyphicon glyphicon-saved"></i>Simpan</a></button>

				</form>
			</div>
		</div>
	</div>
</div>

<?php
if (isset($_POST['save'])) {
	$namafoto = $_FILES['foto']['name'];
	$lokasifoto = $_FILES['foto']['tmp_name'];
	move_uploaded_file($lokasifoto, "../foto/" . $namafoto);
	$koneksi->query("INSERT INTO konser
		(namakonser,idkategori, hargakonser,fotokonser,deskripsikonser)
		VALUES('$_POST[nama]','$_POST[idkategori]','$_POST[harga]','$namafoto','$_POST[deskripsi]')");
	$idkonser_barusan = $koneksi->insert_id;
	echo "<script>alert('Tiket Konser Berhasil Di Simpan');</script>";
	echo "<script> location ='index.php?halaman=konser';</script>";
}
?>