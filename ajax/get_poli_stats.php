<?php
require_once "../koneksi.php";

header('Content-Type: application/json');

$id_poli = isset($_POST['id_poli']) ? $_POST['id_poli'] : '';
$filter_dokter = isset($_POST['filter_dokter']) ? $_POST['filter_dokter'] : '';

$tanggal = gmdate("Y-m-d", time() + 60 * 60 * 7);

$where = "WHERE tgl_daftar = '$tanggal'";

if ($id_poli != "") {
    $where .= " AND id_poli = '$id_poli'";
}

if ($filter_dokter != "") {
    $where .= " AND nm_dokter = '$filter_dokter'";
}

$query = "
    SELECT 
        SUM(CASE WHEN status_masuk = 'daftar' THEN 1 ELSE 0 END) as antri,
        SUM(CASE WHEN status_masuk = 'rawat' AND status_rawat = 'Belum diperiksa' THEN 1 ELSE 0 END) as dirawat,
        SUM(CASE WHEN status_rawat LIKE '%Rujuk%' THEN 1 ELSE 0 END) as rujukan,
        SUM(CASE WHEN status_rawat = 'Sudah diperiksa' THEN 1 ELSE 0 END) as selesai
    FROM tbl_daftarpasien
    $where
";

$result = mysqli_query($conn, $query);
if ($result) {
    $data = mysqli_fetch_assoc($result);
    echo json_encode([
        'antri' => (int) $data['antri'],
        'dirawat' => (int) $data['dirawat'],
        'rujukan' => (int) $data['rujukan'],
        'selesai' => (int) $data['selesai']
    ]);
} else {
    echo json_encode([
        'antri' => 0,
        'dirawat' => 0,
        'rujukan' => 0,
        'selesai' => 0
    ]);
}
?>
