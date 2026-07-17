<?php 
	session_start();
	include "../koneksi.php";

	$kode = @mysqli_real_escape_string($conn, $_POST['kode']);
	$nm_dokter = @mysqli_real_escape_string($conn, $_POST['nm_dokter']);
	$jk = @mysqli_real_escape_string($conn, $_POST['jk']);
	$no_hp = @mysqli_real_escape_string($conn, $_POST['no_hp']);
	$tempat_lahir = @mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
	$tgl_lahir = @mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    
    // Prevent MySQL Incorrect date value error for years > 9999
    if (!empty($tgl_lahir)) {
        $date_parts = explode('-', $tgl_lahir);
        if (count($date_parts) === 3) {
            $year = (int)$date_parts[0];
            if ($year > 9999) {
                $tgl_lahir = '9999-12-31';
            }
        }
    }

	$alamat = @mysqli_real_escape_string($conn, $_POST['alamat']);
	$spesialisasi = @mysqli_real_escape_string($conn, $_POST['spesialisasi']);
	$tgl_input = @mysqli_real_escape_string($conn, $_POST['tgl_input']);
	$sip = @mysqli_real_escape_string($conn, $_POST['sip']);
	$id_poli = @mysqli_real_escape_string($conn, $_POST['id_poli']);

	if (empty($tgl_input)) {
		$tgl_input = date('Y-m-d');
	}

	// Auto-generate kode jika kosong (karena input didisable/read-only)
	if(empty($kode)) {
		$carikode = mysqli_query($conn, "SELECT MAX(kd_dokter) as kodedokter FROM dokter WHERE kd_dokter LIKE 'DOK%'");
		$datakode = mysqli_fetch_array($carikode);
		if ($datakode && $datakode['kodedokter']) {
		  $nilaikode = substr($datakode['kodedokter'], 3);
		  $kode_int = (int) $nilaikode;
		  $kode_int = $kode_int + 1;
		} else {
		  $kode_int = 1;
		}

        // Loop to ensure the generated code does not already exist
        do {
            $kode = "DOK".str_pad($kode_int, 3, "0", STR_PAD_LEFT);
            $check = mysqli_query($conn, "SELECT kd_dokter FROM dokter WHERE kd_dokter='$kode'");
            if (mysqli_num_rows($check) == 0) {
                break;
            }
            $kode_int++;
        } while(true);
	}

	$query = "INSERT INTO dokter (kd_dokter, nm_dokter, jns_kelamin, tempat_lahir, tanggal_lahir, alamat, no_telepon, spesialisasi, sip, tgl_input, id_poli) VALUES('$kode', '$nm_dokter', '$jk', '$tempat_lahir', '$tgl_lahir', '$alamat','$no_hp', '$spesialisasi', '$sip', '$tgl_input', ".($id_poli ? "'$id_poli'" : "NULL").")";

	$sql = mysqli_query($conn, $query) or die ($conn->error);
	if($sql) {
		echo "berhasil";
	} else {
		echo "gagal";
	}
 ?>