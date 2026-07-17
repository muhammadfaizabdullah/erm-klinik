<?php 
	session_start();
	include "../koneksi.php";
	$no_surat = @mysqli_real_escape_string($conn, $_POST['no_surat']);
	$nomor_rm = @mysqli_real_escape_string($conn, $_POST['nomor_rm']);
	$nama_pas = @mysqli_real_escape_string($conn, $_POST['nama_pas']);
	$alm_pas = @mysqli_real_escape_string($conn, $_POST['alm_pas']);
	$tgl_periksa = @mysqli_real_escape_string($conn, $_POST['tgl_periksa']);
	$tpt_lahir = @mysqli_real_escape_string($conn, $_POST['tpt_lahir']);
	$lhr_pas = @mysqli_real_escape_string($conn, $_POST['lhr_pas']);
	$jk_pas = @mysqli_real_escape_string($conn, $_POST['jk_pas']);
	$nm_dokter = @mysqli_real_escape_string($conn, $_POST['nm_dokter']);
	$dr_tujuan = @mysqli_real_escape_string($conn, $_POST['dr_tujuan']);
	$rs_tujuan = @mysqli_real_escape_string($conn, $_POST['rs_tujuan']);
	$subjektive = @mysqli_real_escape_string($conn, $_POST['subjektive']);
	$objektive = @mysqli_real_escape_string($conn, $_POST['objektive']);
	$assesment = @mysqli_real_escape_string($conn, $_POST['assesment']);
	$plan = @mysqli_real_escape_string($conn, $_POST['plan']);
	$pekerjaan = @mysqli_real_escape_string($conn, $_POST['pekerjaan']);
	$tekanan_darah = @mysqli_real_escape_string($conn, $_POST['tekanan_darah']);
	$tinggi_badan = @mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
	$berat_badan = @mysqli_real_escape_string($conn, $_POST['berat_badan']);
	$nadi = @mysqli_real_escape_string($conn, $_POST['nadi']);
	$nafas = @mysqli_real_escape_string($conn, $_POST['nafas']);
	$temp = @mysqli_real_escape_string($conn, $_POST['temp']);
	$kesadaran = @mysqli_real_escape_string($conn, $_POST['kesadaran']);
	$gcs = @mysqli_real_escape_string($conn, $_POST['gcs']);
	$saturasi = @mysqli_real_escape_string($conn, $_POST['saturasi']);
	$obat = @mysqli_real_escape_string($conn, $_POST['obat']);
	$tindakan = @mysqli_real_escape_string($conn, $_POST['tindakan']);
	$laborat = @mysqli_real_escape_string($conn, $_POST['laborat']);
	$diagnosa = @mysqli_real_escape_string($conn, $_POST['diagnosa']);
	$sip = @mysqli_real_escape_string($conn, $_POST['sip']);

	$query = "UPDATE tbl_rujuk SET nomor_rm='$nomor_rm', nama_pas='$nama_pas', pekerjaan='$pekerjaan', alm_pas='$alm_pas', tpt_lahir='$tpt_lahir', lhr_pas='$lhr_pas', jk_pas='$jk_pas', nm_dokter='$nm_dokter', dr_tujuan='$dr_tujuan', rs_tujuan='$rs_tujuan', subjektive='$subjektive', objektive='$objektive', assesment='$assesment', plan='$plan', tinggi_badan='$tinggi_badan', tekanan_darah='$tekanan_darah', berat_badan='$berat_badan', temp='$temp', nadi='$nadi', nafas='$nafas', kesadaran='$kesadaran', gcs='$gcs', saturasi='$saturasi', obat='$obat', tindakan='$tindakan', laborat='$laborat', diagnosa='$diagnosa', sip='$sip' WHERE no_surat='$no_surat' ";
	$sql = mysqli_query($conn, $query) or die ($conn->error);

	if($sql) { echo "berhasil"; } else { echo "gagal"; }
?>