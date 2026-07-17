<?php
include_once "library/inc.seslogin.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$row = 50;
$hal = isset($_GET['hal']) ? $_GET['hal'] : 0;
$pageSql = "SELECT * FROM penjualan";
$pageQry = mysql_query($pageSql, $koneksidb) or die ("error paging: ".mysql_error());
$jml	 = mysql_num_rows($pageQry);
$max	 = ceil($jml/$row);
?>

<h2>LAPORAN PENJUALAN PRODUK</h2>
<table class="table-list" width="800" border="0" cellspacing="1" cellpadding="2">
  <tr>
    <td width="31" align="center" bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="88" bgcolor="#CCCCCC"><strong>Tanggal</strong></td>
    <td width="126" bgcolor="#CCCCCC"><strong>No. Penjualan </strong></td>
    <td width="180" bgcolor="#CCCCCC"><strong>Pelanggan </strong></td>
    <td width="304" bgcolor="#CCCCCC"><strong>Kode Petugas </strong></td>
	<td width="104" bgcolor="#CCCCCC"><strong>Uang Bayar (RP)</strong></td>
   
  </tr>
  <?php
	# Perintah untuk menampilkan Semua Daftar Transaksi Penjualan
	$mySql = "SELECT * FROM penjualan ORDER BY no_penjualan DESC LIMIT $hal, $row";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query 1 salah : ".mysql_error());
	$nomor = $hal;
	while ($myData = mysql_fetch_array($myQry)) {
		$nomor++;
		# Membaca Kode Penjualan/ Nomor transaksi
		$noNota = $myData['no_penjualan'];
	?>
  <tr>
    <td><?php echo $nomor; ?></td>
    <td><?php echo IndonesiaTgl($myData['tgl_penjualan']); ?></td>
    <td><?php echo $myData['no_penjualan']; ?></td>
    <td><?php echo $myData['pelanggan']; ?></td>
    <td><?php echo $myData['kd_petugas']; ?></td>
    <td align="center"><?php echo format_angka($myData['uang_bayar']); ?></td>
  </tr>
  <?php } ?>
  <tr>
    <td colspan="3"><strong>Jumlah Data :<?php echo $jml; ?></strong></td>
    <td colspan="3" align="right"><strong>Halaman ke :
      <?php
	for ($h = 1; $h <= $max; $h++) {
		$list[$h] = $row * $h - $row;
		echo " <a href='?page=Laporan-Penjualan&hal=$list[$h]'>$h</a> ";
	}
	?>
    </strong></td>
	
	
  </tr>
  
  <p>  <tr><a href="cetaklapprod.php" target="_blank">PRINT LAPORAN</a>  </tr></p>
</table>
