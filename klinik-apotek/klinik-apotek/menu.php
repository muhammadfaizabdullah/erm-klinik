<?php
if(isset($_SESSION['SES_ADMIN'])){
# JIKA YANG LOGIN LEVEL ADMIN, menu di bawah yang dijalankan
?>

<div id='cssmenu'>
<ul>
   <li><a href='?page'><span><div style="float:left;"><img src="images/logo/1.png" width="30" height="30"></div><div> &nbsp; Home</div></span></a></li>
   <li class='has-sub'><a href='#'><span><div style="float:left;"><img src="images/logo/2.png" width="30" height="30"></div><div> &nbsp; Data-data</div></span></a>
      <ul>
         <li><a href='?page=Tindakan-Data'><span>Data Tindakan</span></a></li>
         <li><a href='?page=Petugas-Data'><span>Data Petugas</span></a></li>
         <li><a href='?page=Dokter-Data'><span>Data Dokter</span></a></li>
		 <li><a href='?page=Obat-Data'><span>Data Produk</span></a></li>
         <li  class='last'><a href='?page=Pasien-Data'><span>Data Pasien</span></a></li>
      </ul>
   </li>
  <li class='has-sub'><a href='?page=Rawat-Baru'><span><div style="float:left;"><img src="images/logo/4.png" width="30" height="30"></div><div> &nbsp; Transaksi Jasa Klinik</div></span></a></li>
  <li class='has-sub'><a href='?page=Laporan'><span><div style="float:left;"><img src="images/logo/6.png" width="30" height="30"></div><div> &nbsp; Laporan</div></span></a></li>
   <li class='last'><a href='?page=Logout'><span><div style="float:left;"><img src="images/logo/7.png" width="30" height="30"></div><div> &nbsp; Logout</div></span></a></li>
</ul>
</div>
<?php
}
elseif(isset($_SESSION['SES_KLINIK'])){
# JIKA YANG LOGIN LEVEL PETUGAS JAGA KLINIK, menu di bawah yang dijalankan
?>
<ul>
	<li><a href='?page' title='Halaman Utama'>Home</a></li>
	<li><a href='pendaftaran/' title='Pendaftaran Pasien' target='_blank'>Pendaftaran Pasien</a> </li>
	<li><a href='rawat-pasien/' title='Rawat Pasien' target='_blank'>Rawat Pasien</a> </li>
	<li><a href='?page=Logout' title='Logout (Exit)'>Logout</a></li>
</ul>
<?php


}
elseif(isset($_SESSION['SES_APOTEK'])){
# JIKA YANG LOGIN LEVEL KASIR APOTEK, menu di bawah yang dijalankan
?>
<div id='cssmenu'>
<ul>
   <li><a href='?page'><span><div style="float:left;"><img src="images/logo/1.png" width="30" height="30"></div><div> &nbsp; Home</div></span></a></li>
   
   <li class='has-sub' ><a href='?page=Penjualan-Baru'><span><div style="float:left;"><img src="images/logo/5.png" width="30" height="30"></div><div> &nbsp; Penjualan Produk</div></span></a></li>
  <li class='has-sub'><a href='?page=Laporan2'><span><div style="float:left;"><img src="images/logo/6.png" width="30" height="30"></div><div> &nbsp; Laporan</div></span></a></li>
  <li class='last'><a href='?page=Logout'><span><div style="float:left;"><img src="images/logo/7.png" width="30" height="30"></div><div> &nbsp; Logout</div></span></a></li>
</ul>
</div>
<?php
}
else {
# JIKA BELUM LOGIN (BELUM ADA SESION LEVEL YG DIBACA)
?>
<!--<ul>
	<li><a href='?page=Login' title='Login System'>Login</a></li>	
</ul>-->
<!--<div align="center" valign="mid"><a href="?page=Login" title="Login System"><img src="images/loginlogo.png" width="110" height="50" class="gampar"></a></div>-->

<br><br><br><br><br><br><Br><br>
<img src="images/tulip.png" style="width:180; height:180; opacity:0.2;">



<?php
}
?>