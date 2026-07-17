<?php
require_once "../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_poli']) ? mysqli_real_escape_string($conn, $_POST['id_poli']) : '';

    if ($id != "") {
        $sql = "DELETE FROM tbl_poli WHERE id_poli = '$id'";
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
