<?php 
	session_start();
	include "../koneksi.php";
	$no_surat = @mysqli_real_escape_string($conn, $_POST['no_surat']);
	$nomor_rm = @mysqli_real_escape_string($conn, $_POST['nomor_rm']);
	$nama_pas = @mysqli_real_escape_string($conn, $_POST['nama_pas']);
	$alm_pas = @mysqli_real_escape_string($conn, $_POST['alm_pas']);
	$pekerjaan = @mysqli_real_escape_string($conn, $_POST['pekerjaan']);
	$tgl_periksa = @mysqli_real_escape_string($conn, $_POST['tgl_periksa']);
	$tpt_lahir = @mysqli_real_escape_string($conn, $_POST['tpt_lahir']);
	$lhr_pas = @mysqli_real_escape_string($conn, $_POST['lhr_pas']);
	$jk_pas = @mysqli_real_escape_string($conn, $_POST['jk_pas']);
	$nm_dokter = @mysqli_real_escape_string($conn, $_POST['nm_dokter']);
	$assesment = @mysqli_real_escape_string($conn, $_POST['assesment']);
	$objektive = @mysqli_real_escape_string($conn, $_POST['objektive']);
	$diagnosa = @mysqli_real_escape_string($conn, $_POST['diagnosa']);
	$tekanan_darah = @mysqli_real_escape_string($conn, $_POST['tekanan_darah']);
	$tinggi_badan = @mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
	$berat_badan = @mysqli_real_escape_string($conn, $_POST['berat_badan']);
	$nadi = @mysqli_real_escape_string($conn, $_POST['nadi']);
	$temp = @mysqli_real_escape_string($conn, $_POST['temp']);
	if($temp == '') $temp = 0;
	$sip = @mysqli_real_escape_string($conn, $_POST['sip']);

	$query = "UPDATE tbl_suratsakit SET nomor_rm='$nomor_rm', nama_pas='$nama_pas', alm_pas='$alm_pas', pekerjaan='$pekerjaan', tgl_periksa='$tgl_periksa', tpt_lahir='$tpt_lahir', lhr_pas='$lhr_pas', jk_pas='$jk_pas', nm_dokter='$nm_dokter', assesment='$assesment', objektive='$objektive', diagnosa='$diagnosa', tekanan_darah='$tekanan_darah', tinggi_badan='$tinggi_badan', berat_badan='$berat_badan', nadi='$nadi', temp='$temp', sip='$sip' WHERE no_surat='$no_surat' ";
	$sql = mysqli_query($conn, $query) or die ($conn->error);

	if($sql) {
		echo "berhasil";
	} else {
		echo "gagal";
	}
?>