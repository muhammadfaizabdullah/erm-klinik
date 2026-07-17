<?php
    // session_start();
    // include "../koneksi.php";
    // $nama_dokter = $_SESSION['nama_peg'] == 'dr. M. Amin Misbah';
    $koneksi = mysqli_connect('localhost', 'root', '', 'klinik_project');
    
    $id_poli = isset($_GET['id_poli']) ? $_GET['id_poli'] : '';
    $filter_dokter = isset($_GET['filter_dokter']) ? $_GET['filter_dokter'] : '';

    $where = "WHERE tgl_daftar = CURDATE() AND tbl_daftarpasien.status_masuk = 'rawat'";
    
    if ($id_poli != "") {
        $where .= " AND tbl_daftarpasien.id_poli = '$id_poli'";
    }
    
    if ($filter_dokter != "") {
        $where .= " AND tbl_daftarpasien.nm_dokter = '$filter_dokter'";
    }

    $query_tampil = mysqli_query($koneksi, "SELECT tbl_daftarpasien.no_daftar, tbl_daftarpasien.no_antrian, tbl_daftarpasien.tgl_daftar,
        tbl_daftarpasien.nama_pas, tbl_daftarpasien.nomor_rm, tbl_daftarpasien.nm_dokter, tbl_daftarpasien.status_rawat,
        tbl_antrian.id AS antrian_id, tbl_antrian.status AS antrian_status
        FROM tbl_daftarpasien
        LEFT JOIN tbl_antrian ON tbl_daftarpasien.no_daftar = tbl_antrian.no_daftar
        $where AND (tbl_antrian.id IS NULL OR IFNULL(tbl_antrian.status, '0') != '2')");
    $rows = array();
    if (!empty($query_tampil)) {
        //$no = $start + 1;
        while ($value = $query_tampil->fetch_array()) { 
            $nestedData['id']          = $value['antrian_id'];
            $nestedData['no_antrian']  = $value['no_antrian'];
            $nestedData['no_daftar']   = $value['no_daftar'];
            $nestedData['tgl_daftar']  = date('d-m-Y', strtotime($value['tgl_daftar']));
            $nestedData['nama_pas']    = $value['nama_pas'];
            $nestedData['nomor_rm']    = $value['nomor_rm'];
            $nestedData['status']      = $value['antrian_status'];
            $nestedData['nm_dokter']   = $value['nm_dokter'];
            $nestedData['status_rawat']= $value['status_rawat'];
        $rows[] = $nestedData;
        }
    }
    echo json_encode($rows);
?>