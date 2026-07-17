<?php
if(isset($_SESSION['SES_ADMIN'])) {
?>
<center>
<H1>SELAMAT DATANG DI SISTEM INFORMASI KLINIK <br>APOTEK SEHAT KEKAL UTAMA </H1>
<br>
<font color="#FF3399"><H3 bgcolor="#F7ADAF">“WHERE YOUR PERFECT SMILE BEGINS” </H3></font>


</center>



<?php
	exit;
}
else if(isset($_SESSION['SES_PETUGAS'])) {
	echo "<h2>Selamat datang di Apotek Sehat Kekal Utama!</h2>";
	echo "<b> Anda login sebagai Apoteker";
	exit;
}
else if(isset($_SESSION['SES_APOTEK'])) {
	echo "<h2>Selamat datang di Apotek Sehat Kekal Utama!</h2>";
	echo "<b> Anda login sebagai Apoteker";
	exit;
}
else {
?>
	<link href="styles/login.css" rel="stylesheet" type="text/css">
	

	<div id="login">
	  <br><br>
	  <h1><b>LOGIN BOX </h1><b>
	  <form action="?page=Login-Validasi" method="post" name="form1" target="_self" id="form1">
		<input type="text" name="txtUser" size="30" maxlength="20" placeholder="Username" />
		<input name="txtPassword" type="password" size="30" maxlength="20" placeholder="Password"/>
		<select name="cmbLevel">
              <option value="KOSONG">Hak Akses</option>
              <?php
		$pilihan = array("Admin", "Apotek");
		foreach ($pilihan as $nilai) {
			if ($_POST['cmbLevel']==$nilai) {
				$cek="selected";
			} else { $cek = ""; }
			echo "<option value='$nilai' $cek>$nilai</option>";
		}
		?>
        </select>
		<input type="submit" name="btnLogin" value="Log in" />
	  </form>
	</div>

  <script src='jquery/jquery.js'></script>

  <script src="jquery/index.js"></script>
  
  
<?php	
}
?>