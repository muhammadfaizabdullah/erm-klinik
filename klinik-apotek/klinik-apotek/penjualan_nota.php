<?php
include_once "library/inc.connection.php";
include_once "library/inc.library.php";

# Baca noNota dari URL
if(isset($_GET['noNota'])){
	$noNota = $_GET['noNota'];
	
	// Perintah untuk mendapatkan data dari tabel penjualan
	$mySql = "SELECT penjualan.*, petugas.nm_petugas FROM penjualan
				LEFT JOIN petugas ON penjualan.kd_petugas=petugas.kd_petugas 
				WHERE no_penjualan='$noNota'";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
	$kolomData = mysql_fetch_array($myQry);
}
else {
	echo "Nomor Nota (noNota) tidak ditemukan";
	exit;
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Cetak Nota Penjualan Produk - Mitra Mandiri Dental</title>
<link href="styles/styles_cetak.css" rel="stylesheet" type="text/css">
<script type="text/javascript">
	window.print();
	window.onfocus=function(){ window.close();}
</script>
</head>
<body onLoad="window.print()" >
<table width="200" border="0" cellspacing="0" cellpadding="2" >
  <tr>
    <td height="87" colspan="6" align="center">
		<strong>PT. Mitra Mandiri Dental</strong><br />
        Ruko Versailles BSD City Blok FA No. 3, Tangerang <br />
		Telp. 021-22358196</td>
  </tr>
  <tr>
    <td colspan="4" style="border-bottom:1px solid black;">Nota :<?php echo $kolomData['no_penjualan']; ?></td>
    <td width="86" colspan="2" align="right" style="border-bottom:1px solid black;"> <?php echo IndonesiaTgl($kolomData['tgl_penjualan']); ?></td>
  </tr>
<?php
# Baca variabel
$totalBayar = 0; 
$jumlahObat = 0;  
$uangKembali=0;

# Menampilkan List Item obat yang dibeli untuk Nomor Transaksi Terpilih
$notaSql = "SELECT penjualan_item.*, obat.nm_obat FROM penjualan_item
			LEFT JOIN obat ON penjualan_item.kd_obat=obat.kd_obat 
			WHERE penjualan_item.no_penjualan='$noNota'
			ORDER BY obat.kd_obat ASC";
$notaQry = mysql_query($notaSql, $koneksidb)  or die ("Query list salah : ".mysql_error());
$nomor  = 0;  
while ($notaData = mysql_fetch_array($notaQry)) {
$nomor++;
	$subSotal 	= $notaData['jumlah'] * $notaData['harga_jual'];
	$totalBayar	= $totalBayar + $subSotal;
	$jumlahObat = $jumlahObat + $notaData['jumlah'];
	$uangKembali= $kolomData['uang_bayar'] - $totalBayar;
?>
  <tr>
    <td width="18"><?php echo $nomor; ?></td>
    <td colspan="5"><?php echo $notaData['nm_obat']; ?></td>
  </tr>
   <tr>
   <td>&nbsp;</td>
    <td width="35"><?php echo $notaData['jumlah']; ?> X</td>
    <td colspan="2"><?php echo format_angka($notaData['harga_jual']); ?></td>
	<td colspan="2"align="right"><?php echo "Rp.".format_angka($subSotal); ?>
</td>
  </tr>
  <?php } ?>
 
  <tr>
    <td style="border-top:1px solid black;" colspan="4">Total Belanja  : </td>
    <td style="border-top:1px solid black;" colspan="2" align="right"><?php echo "Rp.".format_angka($totalBayar); ?></td>
  </tr>
  <tr>
    <td colspan="4">Uang Bayar  &nbsp;&nbsp;&nbsp;: </td>
    <td colspan="2" align="right"><?php echo "Rp.".format_angka($kolomData['uang_bayar']); ?></td>
  </tr>
  <tr>
    <td style="border-bottom:1px solid black;" colspan="4">Uang Kembali  &nbsp;: </td>
    <td style="border-bottom:1px solid black;" colspan="2" align="right"><?php echo "Rp.".format_angka($uangKembali); ?></td>
  </tr>
  <tr>
    <td colspan="6">Petugas :<?php echo $kolomData['nm_petugas']; ?></td>
  </tr>
</table>
</body>
</html>
