<?php 
	include "../koneksi.php";
	$id = mysqli_real_escape_string($conn, $_POST['id']);
	
    $query = "DELETE FROM tbl_dataobat WHERE kd_obat = '$id'";
    $sql = mysqli_query($conn, $query);

    $query_stok = "DELETE FROM tbl_stokexpobat WHERE kd_obat = '$id'";
    $sql_stok = mysqli_query($conn, $query_stok);

    if($sql) {
        echo "berhasil";
    } else {
        echo "gagal";
    }
?>
