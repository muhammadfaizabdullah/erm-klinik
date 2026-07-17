<?php
session_start();
include_once "library/inc.connection.php";
include_once "library/inc.library.php";
include_once "library/inc.pilihan.php";
include_once "library/inc.tanggal.php";

// Baca Jam pada Komputer
date_default_timezone_set("Asia/Jakarta");
$row = 50;
$hal = isset($_GET['hal']) ? $_GET['hal'] : 0;
$pageSql = "SELECT * FROM rawat";
$pageQry = mysql_query($pageSql, $koneksidb) or die ("error paging: ".mysql_error());
$jml	 = mysql_num_rows($pageQry);
$max	 = ceil($jml/$row);
?>
<div><br></div>
<center>
      <div id="company" class="clearfix">
        <div><B>PT. MITRA MANDIRI DENTAL</B></div>
		<div>LAPORAN JASA KLINIK </div>
        <div>Ruko Versailles BSD City Blok FA No. 3, Tangerang</div>
        <div>021-22358196</div>
      </div>
<div><br></div>
<table width="80%" border="0" align="center" cellpadding="2" cellspacing="1" class="text">
  
  <tr>
  
    <td width="50" align="center" bgcolor="#CCCCCC"><strong><center>No</strong></td>
    <td width="80" bgcolor="#CCCCCC"><strong><center>No.Nota  </strong></td>
    <td width="123" bgcolor="#CCCCCC"><strong><center>Tgl.  </strong></td>
    <td width="166" bgcolor="#CCCCCC"><strong><center>Nama Pasien  </strong></td>
    <td width="125" align="right" bgcolor="#CCCCCC"><strong><center> Total (Rp) </strong></td>
    <td width="454" bgcolor="#CCCCCC"><strong><center>Hasil Diagnosa </strong></td>
     </tr>
  <?php
	# Perintah untuk menampilkan Semua Daftar Transaksi rawat
	$mySql = "SELECT rawat.*, pasien.nm_pasien, rawat_tindakan.harga FROM rawat 
				LEFT JOIN pasien ON rawat.nomor_rm = pasien.nomor_rm
				LEFT JOIN rawat_tindakan ON rawat_tindakan.no_rawat = rawat.no_rawat
				ORDER BY rawat.no_rawat ASC LIMIT $hal, $row";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
	$nomor = $hal; 
	while ($myData = mysql_fetch_array($myQry)) {
		$nomor++;		
		
	# Membaca Nomor Rawat
	$noRawat = $myData['no_rawat']; 
	?>
  <tr>
    <td align="center" bgcolor="#E3F4FB"><?php echo $nomor; ?></td>
    <td align="center"bgcolor="#E3F4FB"><?php echo $myData['no_rawat']; ?></td>
    <td align="center"bgcolor="#E3F4FB"><?php echo IndonesiaTgl($myData['tgl_rawat']); ?></td>
    <td align="center"bgcolor="#E3F4FB"><?php echo $myData['nm_pasien']; ?></td>
    <td align="center"bgcolor="#E3F4FB"><?php echo format_angka($myData['harga']); ?></td>
    <td align="center"bgcolor="#E3F4FB"><?php echo $myData['hasil_diagnosa']; ?></td>
	
    </tr>
	<tr>
    </tr>
  <?php } ?>
  <?php 
  $mySql2 = "SELECT sum(harga) from rawat_tindakan";
	$myQry2 = mysql_query($mySql2, $koneksidb)  or die ("Query salah : ".mysql_error());
	while ($myData1 = mysql_fetch_array($myQry2)) {
	$mark=$myData1['sum(harga)'];
	?>
  <tr>
  <td><td><td>
<th rowspan="4" align="center" bgcolor="#F9AA75">GrandTotal</th>
 <th bgcolor="#F9AA75"><?php echo format_angka($mark) ?></th>
  </td> </td></td>
  </tr>
	<?php } ?>
</table>
<center>
<br><br><br>
      <div id="company" class="clearfix" align="left">
        <div>&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp		
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp

Pembuat Laporan

&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp 


Mengetahui







</div><br><br><br>


         <div>&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp		
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp
Admin Klinik

&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
&nbsp &nbsp &nbsp &nbsp &nbsp 


Manajer Operasional







</div>