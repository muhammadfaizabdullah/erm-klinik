<?php 
require_once "../koneksi.php";

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    
    $query = "SELECT * FROM tbl_suratsehat WHERE no_surat = '$id'";
    $sql = mysqli_query($conn, $query);
    
    if($sql) {
        $data = mysqli_fetch_assoc($sql);
        echo json_encode(array("status" => "success", "data" => $data));
    } else {
        echo json_encode(array("status" => "error", "message" => "Database query failed"));
    }
} else {
    echo json_encode(array("status" => "error", "message" => "No ID provided"));
}
?>
