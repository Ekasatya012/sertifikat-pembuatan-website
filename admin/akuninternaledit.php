<?php
$ambil = $koneksi->query("SELECT * FROM pengguna WHERE id='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>
<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Ubah Akun Internal</h6>
			</div>
			<div class="card-body">
				<form method="post">
					<div class="form-group">
						<label>Nama </label>
						<input type="text" class="form-control" name="nama" value=" <?php echo $pecah['nama']; ?>">
					</div>
					<div class="form-group">
						<label>Email </label>
						<input type="text" class="form-control" name="email" value=" <?php echo $pecah['email']; ?>">
					</div>
					<div class="form-group">
						<label>Password </label>
						<input type="text" class="form-control" name="password" value=" <?php echo $pecah['password']; ?>">
					</div>
					<button class="btn btn-primary" name="ubah">Simpan</button>
				</form>
			</div>
		</div>
	</div>
</div>
<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE pengguna SET nama='$_POST[nama]',email='$_POST[email]',password='$_POST[password]' WHERE id='$_GET[id]'");
	echo "<script>alert('Data Berhasil Di Ubah');</script>";
	echo "<script> location ='index.php?halaman=akuninternaldaftar';</script>";
}
?>