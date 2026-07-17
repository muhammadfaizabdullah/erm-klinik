<?php
require_once "koneksi.php";

$sql1 = "ALTER TABLE dokter ADD COLUMN id_poli INT NULL";
if (mysqli_query($conn, $sql1)) {
    echo "Column id_poli added to dokter.\n";
} else {
    echo "Error or already exists in dokter: " . mysqli_error($conn) . "\n";
}

$sql2 = "ALTER TABLE tbl_daftarpasien ADD COLUMN id_poli INT NULL";
if (mysqli_query($conn, $sql2)) {
    echo "Column id_poli added to tbl_daftarpasien.\n";
} else {
    echo "Error or already exists in tbl_daftarpasien: " . mysqli_error($conn) . "\n";
}
?>
