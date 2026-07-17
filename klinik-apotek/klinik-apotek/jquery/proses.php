<?php
mysql_connect("localhost","root","");
mysql_select_db("klinik_apotekdb");

//$q = strtolower($_GET["q"]);
//if (!$q) return;

$sql = mysql_query("select * from obat where (kd_obat LIKE '%$q%' OR nm_obat LIKE '%$q%')");
$arrData = array();

$query = $koneksi->prepare($sql);
$query->execute(array($_REQUEST["nm_obat"].'%'));
 while($data = $query->fetch()) {
      $arrData[] = array("value" => $data["kd_obat"], 
                         "label" => $data["kd_obat"]." (".$data["nm_obat"].")");
    }


/*while($r = mysql_fetch_array($sql)) {
		$kdobat = $r['kd_obat'];
		$nama = $r['nm_obat'];
		echo "$kdobat - $nama \n";
}*/

?>
