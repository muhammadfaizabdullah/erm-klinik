<?php
// Update status antrian menjadi selesai dipanggil (status = 2)
header('Content-Type: application/json');

$koneksi = mysqli_connect('localhost', 'root', '', 'klinik_project');

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id           = mysqli_real_escape_string($koneksi, $_POST['id']);
    $updated_date = date("Y-m-d H:i:s");

    $result = mysqli_query(
        $koneksi,
        "UPDATE tbl_antrian SET status='2', updated_date='$updated_date' WHERE id='$id'"
    );

    if ($result) {
        echo json_encode(['status' => 'ok', 'affected' => mysqli_affected_rows($koneksi)]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
}
?>
