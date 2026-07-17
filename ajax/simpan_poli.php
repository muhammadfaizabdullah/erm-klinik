<?php
require_once "../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_poli']) ? mysqli_real_escape_string($conn, $_POST['id_poli']) : '';
    $nama = isset($_POST['nama_poli']) ? mysqli_real_escape_string($conn, $_POST['nama_poli']) : '';

    if ($nama != "") {
        if ($id != "") {
            // Update
            $sql = "UPDATE tbl_poli SET nama_poli = '$nama' WHERE id_poli = '$id'";
        } else {
            // Insert
            $sql = "INSERT INTO tbl_poli (nama_poli) VALUES ('$nama')";
        }

        if (mysqli_query($conn, $sql)) {
            echo "sukses";
        } else {
            echo "gagal";
        }
    } else {
        echo "gagal";
    }
}
?>
