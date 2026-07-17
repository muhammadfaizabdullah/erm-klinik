<?php
    $koneksi = mysqli_connect('localhost', 'root', '', 'klinik_project');
    $no_daftar = isset($_POST['no_daftar']) ? mysqli_real_escape_string($koneksi, $_POST['no_daftar']) : '';
    if ($no_daftar != '') {
        mysqli_query($koneksi, "UPDATE tbl_daftarpasien SET status_obat='Selesai' WHERE no_daftar='$no_daftar'");
        echo json_encode(['success' => true, 'affected' => mysqli_affected_rows($koneksi)]);
    } else {
        echo json_encode(['success' => false, 'msg' => 'no_daftar kosong']);
    }
?>
