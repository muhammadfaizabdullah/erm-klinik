<?php
session_start();
include "../koneksi.php";

$no_ktp = @mysqli_real_escape_string($conn, $_POST['no_ktp']);

$query = mysqli_query($conn, "SELECT id_pas, nomor_rm, nik, no_hp FROM tbl_pasien WHERE nik='$no_ktp' LIMIT 1");
if ($data = mysqli_fetch_assoc($query)) {
    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>
