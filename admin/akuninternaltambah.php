<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Tambah Akun Internal</h6>
			</div>
			<div class="card-body">
				<form method="post">
					<div class="form-group">
						<label>Nama </label>
						<input type="text" class="form-control" name="nama">
					</div>
					<div class="form-group">
						<label>Email </label>
						<input type="text" class="form-control" name="email">
					</div>
					<div class="form-group">
						<label>Password </label>
						<input type="text" class="form-control" name="password">
					</div>
					<div class="form-group">
						<label>Level</label>
						<select required class="form-control" name="level">
							<option value="Admin">Admin</option>
							<option value="Kepala Resort">Kepala Resort</option>
						</select>
					</div>
					<button class="btn btn-primary" name="tambah">Simpan</button>
				</form>
			</div>
		</div>
	</div>
</div>
<?php
if (isset($_POST['tambah'])) {
	$nama = $_POST["nama"];
	$email = $_POST["email"];
	$password = $_POST["password"];
	$level = $_POST["level"];
	$koneksi->query("INSERT INTO pengguna(nama,email,password,level)
		VALUES ('$nama','$email','$password','$level')");
	echo "<script> alert('Data Berhasil Di Tambah');</script>";
	echo "<script> location ='index.php?halaman=akuninternaldaftar';</script>";
}
?>