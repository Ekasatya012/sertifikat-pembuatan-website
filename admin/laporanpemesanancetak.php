<html>
<title>LAPORAN PEMESANAN</title>
<style type="text/css">
	body {
		-webkit-print-color-adjust: exact;
		padding: 50px;
	}

	#table {
		font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
		border-collapse: collapse;
		width: 100%;
	}

	#table td,
	#table th {
		padding: 8px;
		padding-top: 5px;
		border: 1px solid black;
	}

	#table tr {
		padding-top: 5px;
		padding-bottom: 5px;
	}

	#table tr:hover {
		background-color: #ddd;
	}

	#table th {
		padding-top: 5px;
		padding-bottom: 5px;
		text-align: left;
		background-color: #1e277d;
		color: white;
	}

	@page {
		size: auto;
		margin: 0;
	}

	hr {
		display: block;
		margin-top: 0.5em;
		margin-bottom: 0.5em;
		margin-left: auto;
		margin-right: auto;
		border-style: inset;
		border-width: 1px;
	}
</style>
<?php
include('../koneksi.php');
if (isset($_GET['tanggalawal'])) {
	$tanggalawal = $_GET['tanggalawal'];
	$tanggalakhir = $_GET['tanggalakhir'];
} else {
	$hariini = date('Y-m-d');
	$tanggalawal = date('Y-m-01', strtotime($hariini));
	$tanggalakhir = date('Y-m-t', strtotime($hariini));
}
function tanggal($tgl)
{
	$tanggal = substr($tgl, 8, 2);
	$bulan = getBulan(substr($tgl, 5, 2));
	$tahun = substr($tgl, 0, 4);
	return $tanggal . ' ' . $bulan . ' ' . $tahun;
}
function getBulan($bln)
{
	switch ($bln) {
		case 1:
			return "Januari";
			break;
		case 2:
			return "Februari";
			break;
		case 3:
			return "Maret";
			break;
		case 4:
			return "April";
			break;
		case 5:
			return "Mei";
			break;
		case 6:
			return "Juni";
			break;
		case 7:
			return "Juli";
			break;
		case 8:
			return "Agustus";
			break;
		case 9:
			return "September";
			break;
		case 10:
			return "Oktober";
			break;
		case 11:
			return "November";
			break;
		case 12:
			return "Desember";
			break;
	}
}
?>

<body>
	<table style='width:700; font-size:16pt; font-family:calibri; border-collapse: collapspe;' border='0'>
		<tr>
			<td style="padding-left: 40px;">
				<!-- <img src="../foto/TNGR.png" width="85px"> -->
			</td>
			<td style="padding-left:10px">
				<font size="6"><b>LOKET CHILLGUY</b></font><br>
				<font size="3"><b>JAKARTA</b>
				</font><br>
			</td>
		</tr>
	</table>
	<br>
	<br>
	<hr style="border-top: 1px solid black;width:660">
	<br>
	<center>
		<h4>
			<b>LAPORAN DATA PEMESANAN</b>
			<br>
			<?= tanggal($tanggalawal) . ' - ' . tanggal($tanggalakhir) ?>
		</h4>
	</center>
	<br>
	<table class="tabel" id="table" width="100%">
		<thead class="bg-primary text-white">
			<tr>
				<th>No</th>
				<th>Nama</th>
				<th>Daftar</th>
				<th>Tanggal</th>
				<th>Total</th>
			</tr>
		</thead>
		<tbody>
			<?php $nomor = 1; ?>
			<?php $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pengguna ON pembelian. id=pengguna.id"); ?>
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
				</tr>
				<?php $nomor++; ?>
			<?php } ?>
		</tbody>
	</table>
</body>
<script>
	window.print();
</script>

</html>