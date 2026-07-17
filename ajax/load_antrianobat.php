<?php 
    $koneksi = mysqli_connect('localhost', 'root', '', 'klinik_project');
    $query_tampil = mysqli_query($koneksi, 
        "SELECT a.no_antrian, a.no_daftar, a.tgl_daftar, a.nama_pas, a.nomor_rm, a.status_obat 
         FROM tbl_daftarpasien a
         JOIN tbl_antrian b ON a.no_daftar = b.no_daftar
         WHERE a.tgl_daftar = CURDATE() 
           AND a.status_masuk = 'rawat' 
           AND (a.status_obat IS NULL OR a.status_obat != 'Selesai')
           AND b.status = '2'
         ORDER BY a.no_antrian ASC");
    $rows = array();
    if (!empty($query_tampil)) {
        while ($value = $query_tampil->fetch_array()) {           
            $nestedData['no_antrian']  = $value['no_antrian'];
            $nestedData['no_daftar']   = $value['no_daftar'];
            $nestedData['tgl_daftar']  = $value['tgl_daftar'];
            $nestedData['nama_pas']    = $value['nama_pas'];
            $nestedData['nomor_rm']    = $value['nomor_rm'];
            $nestedData['status_obat'] = $value['status_obat'];
        $rows[] = $nestedData;
        }
    }
    echo json_encode($rows);
?>
