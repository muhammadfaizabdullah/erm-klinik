<?php
mysql_connect("localhost","root","");
mysql_select_db("klinik_apotekdb");
 
$term=$_GET["term"];
 
$query=mysql_query("select * from obat where nm_obat like '%".$term."%' or kd_obat like '%".$term."%'");
$json=array();
 
while($data=mysql_fetch_array($query)){
         $json[]=array(
         'value'=> $data["kd_obat"],
         'label'=>$data["kd_obat"]." - ".$data["nm_obat"]
         );
}
echo json_encode($json);
 
?>