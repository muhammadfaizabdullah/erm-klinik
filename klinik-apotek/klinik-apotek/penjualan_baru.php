<?php
include_once "library/inc.seslogin.php";

# HAPUS DAFTAR OBAT DI TMP
if(isset($_GET['Aksi'])){
	if(trim($_GET['Aksi'])=="Delete"){
		# Hapus Tmp jika datanya sudah dipindah
		$mySql = "DELETE FROM tmp_penjualan WHERE id='".$_GET['id']."' AND kd_petugas='".$_SESSION['SES_LOGIN']."'";
		mysql_query($mySql, $koneksidb) or die ("Gagal kosongkan tmp".mysql_error());
	}
	if(trim($_GET['Aksi'])=="Sucsses"){
		echo "<b>DATA BERHASIL DISIMPAN</b> <br><br>";
	}
}

# TOMBOL TAMBAH (INPUT OBAT) DIKLIK
if(isset($_POST['btnTambah'])){
		
	# Baca variabel
	$txtKodeObat	= $_POST['txtKodeObat'];
	$txtKodeObat	= str_replace("'","&acute;", $txtKodeObat);
	$txtJumlah	= $_POST['txtJumlah'];

	# Skrip validasi Stok Obat
	# Jika stok < (kurang) dari Jumlah yang dibeli, maka buat Pesan Error
	$cekSql	= "SELECT kd_obat, stok FROM obat WHERE kd_obat='$txtKodeObat'";
	$cekQry = mysql_query($cekSql, $koneksidb) or die ("Gagal Query".mysql_error());
	$cekRow = mysql_fetch_array($cekQry);
	
	//$pesanError = array();
	if (trim($_POST['txtKodeObat'])=="") {
		$pesanError = "Data Kode Produk belum diisi, ketik Kode dari Keyboard atau dari Barcode Reader!";
		echo "<script> window.alert ('$pesanError') </script>";
	}
	else if (trim($_POST['txtJumlah'])=="" or ! is_numeric(trim($_POST['txtJumlah']))) {
		$pesanError = "Data Jumlah Produk (Qty) belum diisi, silahkan isi dengan angka!";	
		echo "<script> window.alert ('$pesanError') </script>";		
	}
	
	else if ($cekRow['stok']=="") {
		$pesanError = " Kode Produk Tidak Ada!";
		echo "<script> window.alert ('$pesanError') </script>";	
	}
	
	else if ($cekRow['stok'] < $txtJumlah) {
		$pesanError = "Stok Produk untuk Kode $txtKodeObat adalah $cekRow[stok], tidak dapat dijual!";
		echo "<script> window.alert ('$pesanError') </script>";	
	}
	
	# JIKA ADA PESAN ERROR DARI VALIDASI
	/*if (count($pesanError)>=1 ){
		//echo "<img src='images/attention.png'> <br><hr>";
			$noPesan=0;
			foreach ($pesanError as $indeks=>$pesan_tampil) { 
			$noPesan++;
				echo "<script> alert ('$noPesan. $pesan_tampil<br>') </script>";	
			}  
	}*/
	else {
		# SIMPAN KE DATABASE (tmp_penjualan)	
		// Periksa, apakah Kode obat atau Kode Barcode yang diinput ada di dalam tabel obat
		$mySql ="SELECT * FROM obat WHERE kd_obat='$txtKodeObat'";
		$myQry = mysql_query($mySql, $koneksidb) or die ("Gagal Query".mysql_error());
		$myRow = mysql_fetch_array($myQry);
		if (mysql_num_rows($myQry) >= 1) {
			// Membaca kode obat/ obat
			$kodeObat	= $myRow['kd_obat'];
	
			// Jika Kode ditemukan, masukkan data ke Keranjang (TMP)
			$tmpSql 	= "INSERT INTO tmp_penjualan (kd_obat, jumlah,  kd_petugas) 
						VALUES ('$kodeObat', '$txtJumlah',  '".$_SESSION['SES_LOGIN']."')";
			mysql_query($tmpSql, $koneksidb) or die ("Gagal Query tmp : ".mysql_error());
		}
	}

}
// ============================================================================

# ========================================================================================================
# JIKA TOMBOL SIMPAN TRANSAKSI DIKLIK
if(isset($_POST['btnSimpan'])){
	//$pesanError = array();
	
	# Baca variabel from
	$txtTanggal 	= $_POST['txtTanggal'];
	$txtPelanggan	= $_POST['txtPelanggan'];
	$txtUangBayar	= $_POST['txtUangBayar'];
	$txtUangKembali = $_POST['txtUangBayar'] - $_POST['txtTotBayar'] ;	
	
	# Periksa apakah sudah ada obat yang dimasukkan
	$tmpSql ="SELECT COUNT(*) As qty FROM tmp_penjualan WHERE kd_petugas='".$_SESSION['SES_LOGIN']."'";
	$tmpQry = mysql_query($tmpSql, $koneksidb) or die ("Gagal Query Tmp".mysql_error());
	$tmpData = mysql_fetch_array($tmpQry);
	if ($tmpData['qty'] < 1) {
		$pesanError= "DAFTAR PRODUK MASIH KOSONG, belum ada produk yang dimasukan, minimal 1 obat.";
		echo "<script> window.alert ('$pesanError') </script>";
	}
	else if (trim($_POST['txtUangBayar'])==""  or ! is_numeric(trim($_POST['txtUangBayar']))) {
		$pesanError= "Data Uang Bayar belum diisi, isi dengan uang (Rp) !";	
		echo "<script> window.alert ('$pesanError') </script>";		
	}
	else if (trim($_POST['txtUangBayar']) < trim($_POST['txtTotBayar'])) {
		$pesanError= "Uang Bayar Kurang, Total belanja adalah Rp. ".format_angka($_POST['txtTotBayar'])."!";	
		echo "<script> window.alert ('$pesanError') </script>";	
	}
	else {
		# SIMPAN DATA KE DATABASE
		# Jika jumlah error pesanError tidak ada, maka penyimpanan dilakukan. Data dari tmp dipindah ke tabel penjualan dan penjualan_item
		$noTransaksi = buatKode("penjualan", "JL");
		$mySql	= "INSERT INTO penjualan SET 
						no_penjualan='$noTransaksi', 
						tgl_penjualan='".InggrisTgl($_POST['txtTanggal'])."', 
						pelanggan='$txtPelanggan', 
						uang_bayar='$txtUangBayar',
						kd_petugas='".$_SESSION['SES_LOGIN']."'";
		mysql_query($mySql, $koneksidb) or die ("Gagal query".mysql_error());
		
		# SIMPAN DATA TMP KE PENJUALAN_ITEM
		# Ambil semua data obat yang dipilih, berdasarkan kasir yg login
		$tmpSql ="SELECT obat.*, tmp.jumlah FROM obat, tmp_penjualan As tmp
					WHERE obat.kd_obat = tmp.kd_obat AND tmp.kd_petugas='".$_SESSION['SES_LOGIN']."'";
		$tmpQry = mysql_query($tmpSql, $koneksidb) or die ("Gagal Query Tmp".mysql_error());
		while ($tmpData = mysql_fetch_array($tmpQry)) {
			// Baca data dari tabel obat dan jumlah yang dibeli dari TMP
			$dataKode 	= $tmpData['kd_obat'];
			$dataHargaM	= $tmpData['harga_modal'];
			$dataHargaJ	= $tmpData['harga_jual'];
			$dataJumlah	= $tmpData['jumlah'];
			
			// MEMINDAH DATA, Masukkan semua data di atas dari tabel TMP ke tabel ITEM
			$itemSql = "INSERT INTO penjualan_item SET 
									no_penjualan='$noTransaksi', 
									kd_obat='$dataKode', 
									harga_modal='$dataHargaM', 
									harga_jual='$dataHargaJ', 
									jumlah='$dataJumlah'";
			mysql_query($itemSql, $koneksidb) or die ("Gagal Query ".mysql_error());
			
			// Skrip Update stok
			$stokSql = "UPDATE obat SET stok = stok - $dataJumlah WHERE kd_obat='$dataKode'";
			mysql_query($stokSql, $koneksidb) or die ("Gagal Query Edit Stok".mysql_error());
		}
		
		# Kosongkan Tmp jika datanya sudah dipindah
		$hapusSql = "DELETE FROM tmp_penjualan WHERE kd_petugas='".$_SESSION['SES_LOGIN']."'";
		mysql_query($hapusSql, $koneksidb) or die ("Gagal kosongkan tmp".mysql_error());
		
		// Jalankan skrip Kembali
		$pesanError= "Uang Kembalian = Rp. ".format_angka($txtUangKembali).".";
		echo "<script> window.alert ('$pesanError') </script>";
		// Jalankan skrip Nota
		echo "<script>";
			echo "window.open('penjualan_nota.php?noNota=$noTransaksi', width=250, height=330, left=500, top=100)";
		echo "</script>";
		// Refresh form
		echo "<meta http-equiv='refresh' content='0; url=index.php?page=Penjualan-Baru'>";
	}	
}

# TAMPILKAN DATA KE FORM
$noTransaksi 	= buatKode("penjualan", "JL");
$dataTanggal 	= isset($_POST['txtTanggal']) ? $_POST['txtTanggal'] : date('d-m-Y');
$dataPelanggan	= isset($_POST['txtPelanggan']) ? $_POST['txtPelanggan'] : 'Pasien';
$dataUangBayar	= isset($_POST['txtUangBayar']) ? $_POST['txtUangBayar'] : '';
?>
<?php
// Qury menampilkan data dalam Grid TMP_Penjualan 
$tmpSql ="SELECT obat.*, tmp.id, tmp.jumlah FROM obat, tmp_penjualan As tmp
		WHERE obat.kd_obat=tmp.kd_obat AND tmp.kd_petugas='".$_SESSION['SES_LOGIN']."'
		ORDER BY obat.kd_obat ";
$tmpQry = mysql_query($tmpSql, $koneksidb) or die ("Gagal Query Tmp".mysql_error());
$totalBayar=0;
while($tmpData = mysql_fetch_array($tmpQry)) {
	$subSotal 	= $tmpData['jumlah'] * $tmpData['harga_jual'];
	$totalBayar	= $totalBayar + $subSotal;
}
?>
<html>
<head>
<script type="text/javascript" src="jquery/jquery.min.js"></script>
        <script type="text/javascript" src="jquery/jquery-ui.min.js"></script>
        <link rel="stylesheet" type="text/css"
        href="jquery/jquery-ui.css" />
 
 <script language="javascript" type="text/javascript">
  function getkey(e)
	{
		if (window.event)
		return window.event.keyCode;
		else if (e)
		return e.which;
		else
	return null;
	}
	function setFocusToTextBox(e){
	var key, keychar;
	key = getkey(e);
	if (key == 113) {
		var textbox = document.getElementById("txtUangBayar");
		textbox.focus();
		textbox.scrollIntoView();
	}
	}
   $(document).ready(function(){
            $("#txtKodeObat").autocomplete({
            source:'getautocomplete.php',
			minLength:1
		});
    });

	function printPage()
	{
		if (typeof(window.print) != 'undefined') {
		window.print();
		}
	}
</script>
</head>
<body>
<a href="?page=Penjualan-Tampil" target="_self" class="link"><img src="images/logo/link.png" width="15" height="15"> Tampil Penjualan</a> 
<br>
<h1><b>PENJUALAN PRODUK</b></h1>
<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="form1" target="_self">
<div style="float:right; padding:0 220 0 0;">
	<table>
		<td>
		<input type="text" name="total" readonly="readonly" value="<?php echo "Rp. ".format_angka($totalBayar); ?>" style="height: 50px; text-align:right;resize: none; font-size:30;" size="20">
		</td>
	</table>
</div>
<div>
  <table cellpadding="3" cellspacing="1" >
    <tr>
      <td><strong>No. Penjualan </strong></td>
      <td><strong>:</strong></td>
      <td><input name="txtNomor" value="<?php echo $noTransaksi; ?>" size="23" readonly="readonly"/></td>
    </tr>
    <tr>
      <td><strong>Tgl. Penjualan </strong></td>
      <td><strong>:</strong></td>
      <td><input name="txtTanggal" type="text" value="<?php echo $dataTanggal; ?>" size="23" readonly="readonly" /></td>
    </tr>
    <tr>
      <td><strong>Pelanggan</strong></td>
      <td><strong>:</strong></td>
      <td><input name="txtPelanggan" value="<?php echo $dataPelanggan; ?>" size="23" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
	</table>
</div>

<table>
    <tr>
      <td ><strong>INPUT  PRODUK </strong></td>
      <td >&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><strong>Kode Produk </strong></td>
      <td><strong>:</strong></td>
      <td>
			<input name="txtKodeObat" id="txtKodeObat" size="40" maxlength="20" autofocus onkeydown="setFocusToTextBox(event)" bgcolor="#ffdbfb"/>
			<b>&nbsp;(F2 - Bayar) </b>
		</td>
    </tr>
    <tr>
      <td><b>Jumlah </b></td>
      <td><b>:</b></td>
      <td><b>
        <input class="angkaC" name="txtJumlah" size="10" maxlength="4" value="1" 
				 onblur="if (value == '') {value = '1'}" 
				 onfocus="if (value == '1') {value =''}"/>
        <input name="btnTambah" type="submit" style="cursor:pointer;" value=" Tambah "/>
      </b></td>
    </tr>
  </table>
  <br>
  <table class="table-list" width="800" border="0" cellspacing="1" cellpadding="2">
    <tr>
      <th colspan="7">DAFTAR PRODUK </th>
    </tr>
    <tr>
      <td width="29" bgcolor="#ffabf5"><strong>No</strong></td>
      <td width="85" bgcolor="#ffabf5"><strong>Kode</strong></td>
      <td width="432" bgcolor="#ffabf5"><strong>Nama Produk </strong></td>
      <td width="85" align="right" bgcolor="#ffabf5"><strong>Harga (Rp) </strong></td>
      <td width="48" align="right" bgcolor="#ffabf5"><strong>Jumlah</strong></td>
      <td width="100" align="right" bgcolor="#ffabf5"><strong>Sub Total(Rp) </strong></td>
      <td width="22" align="center" bgcolor="#ffabf5">&nbsp;</td>
    </tr>

<?php
// Qury menampilkan data dalam Grid TMP_Penjualan 
$tmpSql ="SELECT obat.*, tmp.id, tmp.jumlah FROM obat, tmp_penjualan As tmp
		WHERE obat.kd_obat=tmp.kd_obat AND tmp.kd_petugas='".$_SESSION['SES_LOGIN']."'";
$tmpQry = mysql_query($tmpSql, $koneksidb) or die ("Gagal Query Tmp".mysql_error());
$nomor=0; $totalBayar=0; $hargaDiskon = 0;   $jumlahobat	= 0;
while($tmpData = mysql_fetch_array($tmpQry)) {
	$nomor++;
	$subSotal 	= $tmpData['jumlah'] * $tmpData['harga_jual'];
	$totalBayar	= $totalBayar + $subSotal;
	$jumlahobat	= $jumlahobat + $tmpData['jumlah'];
?>
	
    <tr>
      <td><?php echo $nomor; ?></td>
      <td><?php echo $tmpData['kd_obat']; ?></b></td>
      <td><?php echo $tmpData['nm_obat']; ?></td>
      <td align="right"><?php echo format_angka($tmpData['harga_jual']); ?></td>
      <td align="right"><?php echo $tmpData['jumlah']; ?></td>
      <td align="right"><?php echo format_angka($subSotal); ?></td>
      <td><a href="?page=Penjualan-Baru&Aksi=Delete&id=<?php echo $tmpData['id']; ?>" target="_self"><img src="images/logo/delete.png" width="20" height="20"></a></td>
    </tr>
<?php } ?>
    <tr>
      <td colspan="4" align="right" bgcolor="#ffdbfb"><strong>GRAND TOTAL   (Rp.) : </strong></td>
      <td align="right" bgcolor="#ffdbfb"><strong><?php echo $jumlahobat; ?></strong></td>
      <td align="right" bgcolor="#ffdbfb"><strong><?php echo format_angka($totalBayar); ?></strong></td>
      <td bgcolor="#ffdbfb">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="4" align="right" bgcolor="#ffdbfb"><strong>UANG BAYAR (Rp.) : </strong></td>
      <td bgcolor="#ffdbfb"><input name="txtTotBayar" type="hidden" value="<?php echo $totalBayar; ?>" /></td>
      <td bgcolor="#ffdbfb"><input type="text" id="txtUangBayar" name="txtUangBayar" value="<?php echo $dataUangBayar; ?>" size="16" maxlength="16"/></td>
      <td bgcolor="#ffdbfb">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td colspan="6" align="right"><input name="btnSimpan" type="submit" style="cursor:pointer;" value=" SIMPAN TRANSAKSI" /></td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>