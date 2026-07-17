<?php
session_start();
include_once "library/inc.connection.php";
include_once "library/inc.library.php";
include_once "library/inc.pilihan.php";
include_once "library/inc.tanggal.php";

// Baca Jam pada Komputer
date_default_timezone_set("Asia/Jakarta");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title> :: Sistem Informasi Klinik Gigi PT. Mitra Mandiri Dental ::</title>

<link href="styles/style.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" type="text/css" href="plugins/tigra_calendar/tcal.css"/>
<script type="text/javascript" src="plugins/tigra_calendar/tcal.js"></script> 
<script type="text/javascript">
    //set timezone
    <?php date_default_timezone_set('Asia/Jakarta'); ?>
    //buat object date berdasarkan waktu di server
    var serverTime = new Date(<?php print date('Y, m, d, H, i, s, 0'); ?>);
    //buat object date berdasarkan waktu di client
    var clientTime = new Date();
    //hitung selisih
    var Diff = serverTime.getTime() - clientTime.getTime();    
    //fungsi displayTime yang dipanggil di bodyOnLoad dieksekusi tiap 1000ms = 1detik
    function displayServerTime(){
        //buat object date berdasarkan waktu di client
        var clientTime = new Date();
        //buat object date dengan menghitung selisih waktu client dan server
        var time = new Date(clientTime.getTime() + Diff);
        //ambil nilai jam
        var sh = time.getHours().toString();
        //ambil nilai menit
        var sm = time.getMinutes().toString();
        //ambil nilai detik
        var ss = time.getSeconds().toString();
        //tampilkan jam:menit:detik dengan menambahkan angka 0 jika angkanya cuma satu digit (0-9)
        document.getElementById("clock").innerHTML = (sh.length==1?"0"+sh:sh) + ":" + (sm.length==1?"0"+sm:sm) + ":" + (ss.length==1?"0"+ss:ss);
    }
</script>
<script src="jquery/jquery-latest.min.js" type="text/javascript"></script>
<script src="jquery/script.js"></script>
</head>
<div id="wrap">
<body onload="setInterval('displayServerTime()', 1000);">
<table width="100%" class="table-main">
  <tr>
    <td height="60" colspan="2" align="center"><a href="?page"><div id="header"></div>
    </a></td>
  </tr>
  <tr valign="top">
    <td width="1%"  style="border-right:5px solid #DDDDDD;"><div style=" "><?php include "menu.php"; ?></div></td>
    <td width="60%" height="490"><div style="margin:5px; padding:20px;"><?php include "buka_file.php";?></div></td>
  </tr>
  <tr>
	<td colspan="2" style="background-color:#F7ADAF; color:#fff;">
		<marquee>
			<?php
				echo "Copyright &copy; 2019 - Tanggal , ".$date=date("d F Y")." -- Jam server , <span id='clock'>".date('H:i:s')."</span>";
			?>
		</marquee>
	</div>
	</td>
  </tr>
</table>
</body>
</div>
</html>
