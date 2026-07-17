<?php
require_once "koneksi.php";

$sql = "CREATE TABLE IF NOT EXISTS tbl_poli (
    id_poli INT AUTO_INCREMENT PRIMARY KEY,
    nama_poli VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created. ";
    
    // Check if empty
    $check = mysqli_query($conn, "SELECT COUNT(*) FROM tbl_poli");
    $row = mysqli_fetch_array($check);
    if ($row[0] == 0) {
        $insert = "INSERT INTO tbl_poli (nama_poli) VALUES 
            ('Poli Umum'), 
            ('Poli Gigi'), 
            ('Poli KIA / Kebidanan'),
            ('Poli Anak'),
            ('Poli Penyakit Dalam'),
            ('Poli Mata')";
        mysqli_query($conn, $insert);
        echo "Data inserted.";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
