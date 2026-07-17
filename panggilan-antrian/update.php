<?php
// Update status antrian menjadi dipanggil (status = 1)
header('Content-Type: application/json');

require_once "koneksi.php";

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id           = mysqli_real_escape_string($mysqli, $_POST['id']);
    $status       = "1";
    $updated_date = gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7);

    $result = mysqli_query(
        $mysqli,
        "UPDATE tbl_antrian SET status='$status', updated_date='$updated_date' WHERE id='$id'"
    );

    if ($result) {
        echo json_encode(['status' => 'ok', 'affected' => mysqli_affected_rows($mysqli)]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => mysqli_error($mysqli)]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
}
