<?php 
	session_start();
	include "../koneksi.php";

	$kode = mysqli_real_escape_string($conn, $_POST['kode']);
	$nama = mysqli_real_escape_string($conn, $_POST['nama']);
	$nama = strtoupper($nama);
	$exp_obat = mysqli_real_escape_string($conn, $_POST['exp']);
	$ktg = mysqli_real_escape_string($conn, $_POST['ktg']);
	$bentuk = mysqli_real_escape_string($conn, $_POST['bentuk']);
	$satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
	$harga = mysqli_real_escape_string($conn, $_POST['harga']);
	$harga_jual = $harga * 1.20;
	$stok = mysqli_real_escape_string($conn, $_POST['stok']);
	$min_stok = mysqli_real_escape_string($conn, $_POST['min_stok']);
	$no_batch = mysqli_real_escape_string($conn, $_POST['no_batch']);
	$nm_supplier = mysqli_real_escape_string($conn, $_POST['nm_supplier']);

	// Update main table
	$query = "UPDATE tbl_dataobat SET nm_obat='$nama', exp_obat='$exp_obat', ktg_obat='$ktg', sat_obat='$satuan', hrg_obat='$harga_jual', hrgbeli_obat='$harga', stk_obat='$stok', bnt_obat='$bentuk', minstk_obat='$min_stok', no_batch='$no_batch', supplier='$nm_supplier' WHERE kd_obat = '$kode'";
	$sql = mysqli_query($conn, $query);

	// Update stock table if exists, else insert
	// For simplicity with the simplified modal, we will just update all stock rows for this obat, or insert if none exists.
    $check_stok = mysqli_query($conn, "SELECT * FROM tbl_stokexpobat WHERE kd_obat = '$kode'");
    if(mysqli_num_rows($check_stok) > 0) {
        $query_stok = "UPDATE tbl_stokexpobat SET tgl_exp = '$exp_obat', stok = '$stok' WHERE kd_obat = '$kode'";
    } else {
        $query_stok = "INSERT INTO tbl_stokexpobat (kd_obat, tgl_exp, stok) VALUES ('$kode', '$exp_obat', '$stok')";
    }
	$sql_stok = mysqli_query($conn, $query_stok);

	if($sql) {
		echo "tersimpan";
	} else {
		echo "gagal";
	}
?>
