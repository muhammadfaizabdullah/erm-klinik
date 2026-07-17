<?php
// Ambil riwayat antrian yang sudah selesai hari ini (status = 2)
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  require_once "koneksi.php";
  $tanggal = gmdate("Y-m-d", time() + 60 * 60 * 7);

  $query = mysqli_query($mysqli, "SELECT id, no_antrian, status, no_daftar, nama_pas, nomor_rm, updated_date
                                  FROM tbl_antrian 
                                  WHERE tanggal='$tanggal' AND status='2'
                                  ORDER BY updated_date ASC")
    or die('Error: ' . mysqli_error($mysqli));

  $rows = mysqli_num_rows($query);
  $response = ["data" => []];

  if ($rows > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
      $response["data"][] = [
        "id"           => $row["id"],
        "no_antrian"   => $row["no_antrian"],
        "no_daftar"    => $row["no_daftar"],
        "nama_pas"     => $row["nama_pas"],
        "nomor_rm"     => $row["nomor_rm"],
        "updated_date" => $row["updated_date"],
      ];
    }
  }
  echo json_encode($response);
}
