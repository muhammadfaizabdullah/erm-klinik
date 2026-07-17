<?php
// Hapus data antrian berdasarkan ID
header('Content-Type: application/json');

require_once "koneksi.php";

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);

    $result = mysqli_query(
        $mysqli,
        "DELETE FROM tbl_antrian WHERE id='$id'"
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
