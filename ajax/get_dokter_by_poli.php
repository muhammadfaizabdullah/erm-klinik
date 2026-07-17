<?php
require_once "../koneksi.php";

$id_poli = isset($_GET['id_poli']) ? mysqli_real_escape_string($conn, $_GET['id_poli']) : '';

if ($id_poli != "") {
    $qdok = mysqli_query($conn, "SELECT * FROM dokter WHERE id_poli = '$id_poli'");
    echo "<option value=''>-- Pilih Dokter --</option>";
    while ($ddok = mysqli_fetch_array($qdok)) {
        echo "<option value='".$ddok['nm_dokter']."'>".$ddok['nm_dokter']."</option>";
    }
} else {
    echo "<option value=''>-- Pilih Poli Terlebih Dahulu --</option>";
}
?>
