<?php
include_once "library/inc.seslogin.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$row = 50;
$hal = isset($_GET['hal']) ? $_GET['hal'] : 0;
$pageSql = "SELECT * FROM rawat";
$pageQry = mysql_query($pageSql, $koneksidb) or die ("error paging: ".mysql_error());
$jml	 = mysql_num_rows($pageQry);
$max	 = ceil($jml/$row);
?>

<!--<a href="?page=Laporan-Rawat2" target="_self" class="link"><img src="images/logo/link.png" width="15" height="15"> Cetak Laporan Transaksi</a> -->
<h2>LAPORAN TRANSAKSI JASA KLINIK </h2>
<table class="table-list" width="800" border="0" cellspacing="1" cellpadding="2">
  
  <tr>
    <td width="25" align="center" bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="74" bgcolor="#CCCCCC"><strong>No.  </strong></td>
    <td width="83" bgcolor="#CCCCCC"><strong>Tgl.  </strong></td>
    <td width="83" bgcolor="#CCCCCC"><strong>Nomor PS </strong></td>
    <td width="166" bgcolor="#CCCCCC"><strong>Nama Pasien  </strong></td>
    <td width="85" align="right" bgcolor="#CCCCCC"><strong> Bayar (Rp) </strong></td>
    <td width="204" bgcolor="#CCCCCC"><strong>Hasil Diagnosa </strong></td>
    
  </tr>
  <?php
	# Perintah untuk menampilkan Semua Daftar Transaksi rawat
	$mySql = "SELECT rawat.*, pasien.nm_pasien FROM rawat 
				LEFT JOIN pasien ON rawat.nomor_rm = pasien.nomor_rm
				ORDER BY rawat.no_rawat ASC LIMIT $hal, $row";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
	$nomor = $hal; 
	while ($myData = mysql_fetch_array($myQry)) {
		$nomor++;		
		
	# Membaca Nomor Rawat
	$noRawat = $myData['no_rawat']; 
	?>
  <tr>
    <td><?php echo $nomor; ?></td>
    <td><?php echo $myData['no_rawat']; ?></td>
    <td><?php echo IndonesiaTgl($myData['tgl_rawat']); ?></td>
    <td><?php echo $myData['nomor_rm']; ?></td>
    <td><?php echo $myData['nm_pasien']; ?></td>
    <td align="right"><?php echo format_angka($myData['uang_bayar']); ?></td>
    <td><?php echo $myData['hasil_diagnosa']; ?></td>
  </tr>
  <?php } ?>
  <tr>
    <td colspan="3"><strong>Jumlah Data :</strong><?php echo $jml; ?></td>
    <td colspan="5" align="right"><strong>Halaman ke :</strong>
	<?php
	for ($h = 1; $h <= $max; $h++) {
		$list[$h] = $row * $h - $row;
		echo " <a href='?page=Laporan-Rawat&hal=$list[$h]'>$h</a> ";
	}
	?></td>
	
	

  </tr>

<p>  <tr><a href="cetaklaptran.php" target="_blank">PRINT LAPORAN</a>  </tr></p>

   
 
</table>



