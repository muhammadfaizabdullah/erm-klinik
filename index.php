<?php 
  require_once "koneksi.php";
  include "config/setting.php";
  session_start();
  if(!isset($_SESSION['posisi_peg'])) $_SESSION['posisi_peg'] = 'Admin';
  if(!isset($_SESSION['nama_peg'])) $_SESSION['nama_peg'] = 'Admin User';
  if(!isset($_SESSION['id_peg'])) $_SESSION['id_peg'] = 'ADM001';
  
  if(false) {
    echo "<script>window.location='login.php';</script>";
  } else {
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN” “http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" >

    <!-- Required meta tags -->
    <!-- <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"> -->
    <link rel="icon" type="image/png" href="asset/img/logo/quecare_loading.png">
    <!-- Bootstrap CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/bootstrap_4/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="asset/private_style/style_index.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="asset/css/custom-ui.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="asset/font_awesome/css/all.css">
    <link rel="stylesheet" href="asset/DataTables/datatables.min.css">
    <!-- <link rel="stylesheet" href="asset/DataTables/DataTables-1.10.18/css/jquery.dataTables.min.css"> -->
    <link rel="stylesheet" href="asset/sweetalert/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="asset/bootstrap_datepicker1.9.0/css/bootstrap-datepicker.min.css">
    <!-- <link rel="stylesheet" href="asset/css/loader.css"> -->

    <!-- <script src="asset/js/jquery.tabledit.min.js"></script> -->
    <!-- <script src="agoi/jquery.js"></script> -->     
    <!-- <link rel="stylesheet" href="asset/css/style.css"> -->
    <title>
      Quecare Health – Sistem Manajemen Layanan Kesehatan | 
      <?php 
      if(@$_GET['page']=='') {
        echo "Dashboard";
      } else if(@$_GET['page']=='dataobat' || @$_GET['page']=='tambah_dataobat' || @$_GET['page']=='edit_dataobat') {
        echo "Data Obat";
      } else if(@$_GET['page']=='datapegawai' || @$_GET['page']=='tambah_datapegawai' || @$_GET['page']=='edit_datapegawai') {
        echo "Data Pegawai";
      } else if(@$_GET['page']=='data_tindakan' || @$_GET['page']=='tambah_datatindakan' || @$_GET['page']=='edit_datatindakan') {
        echo "Data Tindakan";
      } else if(@$_GET['page']=='datapenjualan' || @$_GET['page']=='entry_datapenjualan' || @$_GET['page']=='form_laporanpenjualan' || @$_GET['page']=='laporpenjualan' || @$_GET['page']=='datapenjualan_perobat') {
        echo "Data Penjualan";
      } else if(@$_GET['page']=='datapembelian' || @$_GET['page']=='entry_datapembelian' || @$_GET['page']=='form_laporanpembelian' || @$_GET['page']=='laporpembelian') {
        echo "Data Pembelian";
      } else if(@$_GET['page']=='laporan') {
        echo "Laporan";
      } else if(@$_GET['page']=='datalaporan') {
        echo "Data Laporan";
      } else if(@$_GET['page']=='farmasi') {
        echo "Farmasi";
      }
      ?>
    </title>
  </head>
  <body class="bg-light" style="font-family: 'Inter', sans-serif; overflow: hidden;">
    <div id="container">
      <div id="main" class="d-flex" style="height: 100vh; overflow: hidden;">
        
        <!-- SIDEBAR -->
        <div class="sidebar bg-white border-right p-0 d-flex flex-column" style="width: 260px; flex-shrink: 0; height: 100vh; <?php if(isset($_GET['iframe'])) echo 'display: none !important;'; ?>">
            <div class="text-center border-bottom mb-2 d-flex justify-content-center align-items-center" style="height: 94px; padding: 0 24px; flex-shrink: 0;">
                <img src="asset/img/logo/logo_quecare_health.webp" style="max-height: 45px; max-width: 100%;" alt="Quecare Health+">
            </div>
            <div class="accordion flex-grow-1" id="menu" style="padding: 0 10px; overflow-y: auto;">
                <div id="menu-collapse" class="collapse show" aria-labelledby="" data-parent="#menu">
                  <div class="accordion" id="daftar_menu">
                    <ul class="list-group">
                      <a href="./" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='') {echo "active";} ?>" style="border-radius: 8px; margin-bottom: 4px; border: none;"><i class="fas fa-home" style="width: 25px;"></i> Dashboard</a>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Apoteker' || $_SESSION['posisi_peg'] == 'Pendaftaran' ) { ?>
                      <a href="#" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='dataobat' || @$_GET['page']=='tabelracikan' || @$_GET['page']=='datapegawai' || @$_GET['page']=='datapasien' || @$_GET['page']=='edit_datapasien' || @$_GET['page']=='data_tindakan' || @$_GET['page']=='transaksi' || @$_GET['page']=='bankdata' || @$_GET['page']=='tambah_dataobat' || @$_GET['page']=='tambah_racikan' || @$_GET['page']=='racikanobat' || @$_GET['page']=='tambah_datatindakan'|| @$_GET['page']=='edit_datatindakan'|| @$_GET['page']=='tambah_datapegawai' || @$_GET['page']=='edit_datapegawai' || @$_GET['page']=='tambah_datapasien' || @$_GET['page']=='edit_datapasien' || @$_GET['page']=='edit_dataobat' || @$_GET['page']=='edit_racikan' || @$_GET['page']=='datasupplier' || @$_GET['page']=='tambah_datasupplier' || @$_GET['page']=='edit_datasupplier' || @$_GET['page']=='datadokter' || @$_GET['page']=='tambah_datadokter' || @$_GET['page']=='edit_datadokter' || @$_GET['page']=='info_kadaluarsa' || @$_GET['page']=='datalaborat' || @$_GET['page']=='tambah_datalaborat' || @$_GET['page']=='edit_datalaborat' || @$_GET['page']=='data_pasien_asuransi' || @$_GET['page']=='tambah_pasien_asuransi' || @$_GET['page']=='edit_pasien_asuransi' || @$_GET['page']=='aturan_pakai' || @$_GET['page']== 'cara_bayar' || @$_GET['page']== 'datafaskes' || @$_GET['page']== 'diagnosa') {echo "show";} ?>"
                        data-toggle="collapse" data-target="#menu-collapse-master" aria-expanded="<?php if(@$_GET['page']=='dataobat' || @$_GET['page']=='tabelracikan' || @$_GET['page']=='datapegawai' || @$_GET['page']=='datapasien' || @$_GET['page']=='edit_datapasien' || @$_GET['page']=='data_tindakan' || @$_GET['page']=='transaksi' || @$_GET['page']=='bankdata' || @$_GET['page']=='tambah_dataobat' || @$_GET['page']=='tambah_racikan' || @$_GET['page']=='racikanobat' || @$_GET['page']=='tambah_datatindakan'|| @$_GET['page']=='edit_datatindakan'|| @$_GET['page']=='tambah_datapegawai' || @$_GET['page']=='edit_datapegawai' || @$_GET['page']=='tambah_datapasien' || @$_GET['page']=='edit_datapasien' || @$_GET['page']=='edit_dataobat' || @$_GET['page']=='edit_racikan' || @$_GET['page']=='datasupplier' || @$_GET['page']=='tambah_datasupplier' || @$_GET['page']=='edit_datasupplier' || @$_GET['page']=='datadokter' || @$_GET['page']=='tambah_datadokter' || @$_GET['page']=='edit_datadokter' || @$_GET['page']=='info_kadaluarsa' || @$_GET['page']=='datalaborat' || @$_GET['page']=='tambah_datalaborat' || @$_GET['page']=='edit_datalaborat' || @$_GET['page']=='data_pasien_asuransi' || @$_GET['page']=='tambah_pasien_asuransi' || @$_GET['page']=='edit_pasien_asuransi' || @$_GET['page']=='aturan_pakai' || @$_GET['page']== 'cara_bayar' || @$_GET['page']== 'datafaskes' || @$_GET['page']== 'diagnosa') {echo "true";} else {echo "false";} ?>" aria-controls="menu-collapse-master">
                        <i class="fas fa-folder" style="width: 25px;"></i> Data Master <i class="fas fa-angle-down float-right mt-1 mr-3"></i></a>
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Apoteker' || $_SESSION['posisi_peg'] == 'Pendaftaran' ) { ?>
                      <div id="menu-collapse-master" class="collapse <?php if(@$_GET['page']=='dataobat' || @$_GET['page']=='tabelracikan' || @$_GET['page']=='data_tindakan' || @$_GET['page']=='transaksi' || @$_GET['page']=='datapegawai' || @$_GET['page']=='datapasien' || @$_GET['page']=='tambah_datapasien' || @$_GET['page']=='edit_datapasien' || @$_GET['page']=='bankdata' || @$_GET['page']=='tambah_dataobat' || @$_GET['page']=='racikanobat' || @$_GET['page']=='edit_racikan' || @$_GET['page']=='info_kadaluarsa' || @$_GET['page']=='tambah_datapegawai' || @$_GET['page']=='edit_datapegawai' || @$_GET['page']=='edit_dataobat' || @$_GET['page']=='datasupplier' || @$_GET['page']=='tambah_datasupplier' || @$_GET['page']=='edit_datasupplier'|| @$_GET['page']=='datadokter' || @$_GET['page']=='tambah_datadokter' || @$_GET['page']=='edit_datadokter'|| @$_GET['page']=='tambah_datatindakan' || @$_GET['page']=='edit_datatindakan' || @$_GET['page']=='datalaborat' || @$_GET['page']=='tambah_datalaborat' || @$_GET['page']=='edit_datalaborat' || @$_GET['page']=='data_pasien_asuransi' || @$_GET['page']=='tambah_pasien_asuransi' || @$_GET['page']=='edit_pasien_asuransi' || @$_GET['page']=='aturan_pakai' || @$_GET['page']=='edit_aturan_pakai' || @$_GET['page']== 'cara_bayar' || @$_GET['page']== 'datafaskes' || @$_GET['page']== 'diagnosa') {echo "show";} ?>"
                        aria-labelledby="" data-parent="#daftar_menu">
                        <ul class="list-group list-group-collapse">
                          <a href="?page=dataobat" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='dataobat' || @$_GET['page']=='tambah_dataobat' || @$_GET['page']=='edit_dataobat' || @$_GET['page']=='info_kadaluarsa') {echo "active";} ?>">
                             Data Obat 
                          </a>
                          <a href="?page=aturan_pakai" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='aturan_pakai' || @$_GET['page']=='edit_aturan_pakai' ) {echo "active";} ?>">
                             Data Aturan Pakai 
                          </a>
                          <a href="?page=diagnosa" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='diagnosa' || @$_GET['page']=='tambah_diagnosa') {echo "active";} ?>">
                             Data Diagnosa ICD-10 
                          </a>
                          <a href="?page=data_tindakan" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='data_tindakan' || @$_GET['page']=='tambah_datatindakan' || @$_GET['page']=='edit_datatindakan') {echo "active";} ?>">
                             Data Tindakan 
                          </a>
                          <a href="?page=datalaborat" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datalaborat' || @$_GET['page']=='tambah_datalaborat' || @$_GET['page']=='edit_datalaborat' ) {echo "active";} ?>">
                             Data Laboratorium 
                          </a>
                          <!-- <a href="?page=tabelracikan" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='tabelracikan' || @$_GET['page']=='tambah_racikan' || @$_GET['page']=='edit_racikan' || @$_GET['page']=='racikanobat' || @$_GET['page']=='info_kadaluarsa') {echo "active";} ?>">
                             Data Obat Racikan 
                          </a> -->
                          <a href="?page=datapegawai" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datapegawai' || @$_GET['page']=='tambah_datapegawai' || @$_GET['page']=='edit_datapegawai') {echo "active";} ?>">
                             Data Pegawai 
                          </a>
                          <a href="?page=datapasien" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datapasien' || @$_GET['page']=='tambah_datapasien' || @$_GET['page']=='edit_datapasien') {echo "active";} ?>">
                             Data Pasien 
                          </a>

                          <a href="?page=data_pasien_asuransi" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='data_pasien_asuransi' || @$_GET['page']=='tambah_pasien_asuransi' || @$_GET['page']=='edit_pasien_asuransi' ) {echo "active";} ?>">
                             Data Pasien Asuransi 
                          </a>
                          

                          
                          <a href="?page=transaksi" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='transaksi' || @$_GET['page']=='tambah_transaksi' || @$_GET['page']=='edit_transaksi') {echo "active";} ?>">
                             Transaksi 
                          </a>

                          <a href="?page=datasupplier" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datasupplier' || @$_GET['page']=='tambah_datasupplier' || @$_GET['page']=='edit_datasupplier') {echo "active";} ?>">
                             Data Supplier 
                          </a>
                          <a href="?page=datadokter" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datadokter' || @$_GET['page']=='tambah_datadokter' || @$_GET['page']=='edit_datadokter') {echo "active";} ?>">
                           Data Dokter 
                          </a>

                          <a href="?page=datafaskes" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datafaskes') {echo "active";} ?>">
                           Data Faskes Rujukan 
                          </a>
                        </ul>
                      </div>
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Pendaftaran' ) { ?>
                      <div class="px-3 pt-3 pb-1 text-muted" style="font-size: 11px;">Pendaftaran</div>
                      <a href="?page=antrian" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='antrian' || @$_GET['page']=='panggilan-antrian' || @$_GET['page']=='nomor-antrian') {echo "active";} ?>">
                        <i class="fas fa-users" style="width: 25px;"></i> Antrian Pendaftaran
                      </a>
                      <a href="?page=pendaftaran" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='pendaftaran' || @$_GET['page']=='daftar_pasien') {echo "active";} ?>">
                        <i class="fas fa-user-plus" style="width: 25px;"></i> Pendaftaran Pasien
                      </a>
                      <a href="?page=datapendaftaran" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='datapendaftaran' || @$_GET['page']=='edit_pendaftaran') {echo "active";} ?>">
                        <i class="fas fa-clipboard-list" style="width: 25px;"></i> Data Pendaftaran Pasien
                      </a>
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' ) { ?>
                      <div class="px-3 pt-3 pb-1 text-muted" style="font-size: 11px;">Dokter</div>
                        <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2') { ?> 
                          <a href="#" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='perawatan' || @$_GET['page']=='manajemen_poli') {echo "show";} ?>" data-toggle="collapse" data-target="#menu-collapse-rawat" aria-expanded="<?php if(@$_GET['page']=='perawatan' || @$_GET['page']=='manajemen_poli') {echo "true";} else {echo "false";} ?>" aria-controls="menu-collapse-rawat">
                            <i class="fas fa-plus-square" style="width: 25px;"></i> Periksa Pasien <i class="fas fa-angle-down float-right mt-1 mr-3"></i>
                          </a>
                          <div id="menu-collapse-rawat" class="collapse <?php if(@$_GET['page']=='perawatan' || @$_GET['page']=='manajemen_poli') {echo "show";} ?>">
                              <ul class="list-group list-group-flush list-group-custom" style="padding-left: 25px;">
                                <?php 
                                $query_poli = mysqli_query($conn, "SELECT * FROM tbl_poli ORDER BY id_poli ASC");
                                while($row_poli = mysqli_fetch_assoc($query_poli)) {
                                    // Use raw urlencode or simple matching. For simplicity, match based on id or name.
                                    // Let's pass the id_poli instead of a string to make it robust, but for backward compatibility, maybe pass the string.
                                    // I'll pass id_poli as the parameter for precision.
                                    $poli_id = $row_poli['id_poli'];
                                    $poli_nama = $row_poli['nama_poli'];
                                ?>
                                <a href="?page=perawatan&id_poli=<?php echo $poli_id; ?>" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='perawatan' && @$_GET['id_poli']==$poli_id) {echo "active";} ?>">
                                   <?php echo $poli_nama; ?> 
                                </a>
                                <?php } ?>
                                <hr style="margin: 4px 15px; border-color: #e2e8f0;">
                                <a href="?page=manajemen_poli" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='manajemen_poli') {echo "active";} ?>" style="color: #64748b; font-size: 12px;">
                                   <i class="fas fa-cog" style="margin-right: 4px;"></i> Manajemen Poli 
                                </a>
                              </ul>
                          </div>
                        <?php } ?>
                      <a href="?page=riwayatmedis" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='riwayatmedis'|| @$_GET['page']=='rekammedis') {echo "active";} ?>">
                        <i class="fas fa-file-medical" style="width: 25px;"></i> Riwayat Medis Pasien
                      </a>
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin'|| $_SESSION['posisi_peg'] == 'Apoteker' ) { ?>
                      <div class="px-3 pt-3 pb-1 text-muted" style="font-size: 11px;">Farmasi</div>
                      <a href="?page=farmasi" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='farmasi' || @$_GET['page']=='farmasiorderobat' || @$_GET['page']=='farmasiobatracik') {echo "active";} ?>">
                        <i class="fas fa-prescription-bottle-alt" style="width: 25px;"></i> Farmasi Rawat Jalan
                      </a>
                        <a href="#" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='entry_datapenjualan' || @$_GET['page']=='entry_datapembelian' || @$_GET['page']=='datapembelian' || @$_GET['page']=='peramalan'){echo "show";} ?>" data-toggle="collapse" data-target="#menu-collapse-apotek" aria-expanded="<?php if(@$_GET['page']=='entry_datapenjualan' || @$_GET['page']=='entry_datapembelian' || @$_GET['page']=='datapembelian' || @$_GET['page']=='peramalan'){echo "true";} else {echo "false";} ?>" aria-controls="menu-collapse-apotek">
                          <i class="fas fa-capsules" style="width: 25px;"></i> Apotek <i class="fas fa-angle-down float-right mt-1 mr-3"></i>
                        </a>
                        <div id="menu-collapse-apotek" class="collapse <?php if(@$_GET['page']=='datapenjualan' || @$_GET['page']=='entry_datapenjualan' || @$_GET['page']=='form_laporanpenjualan' || @$_GET['page']=='datapenjualan_perobat' || @$_GET['page']=='datapembelian' || @$_GET['page']=='entry_datapembelian' || @$_GET['page']=='form_laporanpembelian' || @$_GET['page']=='peramalan' || @$_GET['page']=='hasil_peramalan' || @$_GET['page']=='riwayat_peramalan') {echo "show";} ?>" aria-labelledby="" data-parent="#daftar_menu">
                          <a href="?page=entry_datapenjualan" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datapenjualan' || @$_GET['page']=='entry_datapenjualan' || @$_GET['page']=='form_laporanpenjualan' || @$_GET['page']=='datapenjualan_perobat') {echo "active";} ?>">
                             Penjualan Obat
                          </a>
                          <a href="?page=entry_datapembelian" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='datapembelian' || @$_GET['page']=='entry_datapembelian' || @$_GET['page']=='form_laporanpembelian') {echo "active";} ?>">
                             Pembelian Obat
                          </a>

                          <a href="?page=peramalan" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='peramalan' || @$_GET['page']=='hasil_peramalan' || @$_GET['page']=='riwayat_peramalan') {echo "active";} ?>">
                             Peramalan Penjualan
                          </a>
                        </div>
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Kasir' ) { ?>
                      <div class="px-3 pt-3 pb-1 text-muted" style="font-size: 11px;">Kasir</div>
                      <a href="?page=kasir" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='kasir'|| @$_GET['page']=='pembayaran') {echo "active";} ?>">
                        <i class="fas fa-cash-register" style="width: 25px;"></i> Kasir Rawat Jalan
                      </a>
                      <hr style="margin: 5px 15px; border: 0; border-top: 1px solid #e5e7eb;">
                    <?php } ?>

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Pendaftaran') { ?>
                      <ul class="list-group">                    
                        <a href="#" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='suratijin' || @$_GET['page']=='tambah_ijin'  || @$_GET['page']=='suratsehat' || @$_GET['page']=='suratsakit' || @$_GET['page']=='swab_antigen' || @$_GET['page']=='form_kosong' || @$_GET['page']=='rujukan'){echo "show";} ?>" data-toggle="collapse" data-target="#menu-collapse-surat" aria-expanded="<?php if(@$_GET['page']=='suratijin' || @$_GET['page']=='tambah_ijin'  || @$_GET['page']=='suratsehat' || @$_GET['page']=='suratsakit' || @$_GET['page']=='swab_antigen' || @$_GET['page']=='form_kosong' || @$_GET['page']=='rujukan'){echo "true";} else {echo "false";} ?>" aria-controls="menu-collapse-surat">
                          <i class="fas fa-envelope" style="width: 25px;"></i> Surat & Form <i class="fas fa-angle-down float-right mt-1 mr-3"></i>
                        </a>

                        <div id="menu-collapse-surat" class="collapse <?php if(@$_GET['page']=='suratijin' || @$_GET['page']=='swab_antigen' || @$_GET['page']=='suratsehat' || @$_GET['page']=='suratsakit' || @$_GET['page']=='rujukan' || @$_GET['page']=='form_kosong') {echo "show";} ?>" aria-labelledby=""
                          data-parent="#daftar_menu">

                          <a href="?page=suratijin" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='suratijin' || @$_GET['page']=='tambah_ijin' || @$_GET['page']=='lihat_suratijin'|| @$_GET['page']=='tambah_ijin_mandiri' || @$_GET['page']=='edit_suratijin' ) {echo "active";} ?>">
                             Data Surat Izin Sakit 
                          </a>

                          <a href="?page=suratsehat" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='suratsehat' || @$_GET['page']=='tambah_suratsehat') {echo "active";} ?>">
                             Data Surat Ket. Sehat 
                          </a>

                          <a href="?page=suratsakit" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='suratsakit' || @$_GET['page']=='tambah_suratsakit') {echo "active";} ?>">
                             Data Surat Ket. Sakit 
                          </a>

                          <a href="?page=rujukan" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='rujukan') {echo "active";} ?>">
                             Data Rujukan 
                          </a>
                          <a href="?page=swab_antigen" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='swab_antigen' || @$_GET['page']=='tambah_swabantigen') {echo "active";} ?>">
                             Data Hasil Swab Antigen 
                          </a>

                          <a href="?page=form_kosong" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='form_kosong') {echo "active";} ?>">
                             Cetak Form Kosong 
                          </a>
                        </div>
                      </ul>            
                    <?php } ?>



                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' ) { ?>
                      <a href="?page=datalaporan" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='datalaporan' || @$_GET['page']=='laporpasien' || @$_GET['page']=='laporpendapatan' || @$_GET['page']=='laporpenjualan_apotek' || @$_GET['page']=='laporpembelian_apotek'){echo "active";} ?>">
                        <i class="fas fa-poll" style="width: 25px;"></i> laporan Pasien
                      </a>
                    <?php } ?>

                    <!-- <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2') { ?>
                      <ul class="list-group">                      
                        <a href="#" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='backup'){echo "show";} ?>" data-toggle="collapse" data-target="#menu-collapse-backup" aria-expanded="true" aria-controls="menu-collapse-backup">
                          <i class="fas fa-download"></i> Back Up Database <i class="fas fa-angle-down float-right mt-1 mr-3"></i>
                        </a>

                        <div id="menu-collapse-backup" class="collapse <?php if(@$_GET['page']=='backup') {echo "show";} ?>" aria-labelledby=""
                          data-parent="#daftar_menu">
                          <a href="?page=backup" class="list-group-item list-group-item-action list-group-item-collapse <?php if(@$_GET['page']=='backup') {echo "active";} ?>">
                             Back up database 
                          </a>
                        </div>
                      </ul>
                    <?php } ?> -->

                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2') { ?>
                      <a href="?page=setting" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='setting') {echo "active";} ?>">
                        <i class="fas fa-cog" style="width: 25px;"></i> Pengaturan
                      </a>
                    <?php } ?>
                    <!-- <a href="?page=laporan" class="list-group-item list-group-item-action <?php if(@$_GET['page']=='laporan') {echo "active";} ?>">
                      <i class="fas fa-file-alt"></i> Test Page
                    </a>  -->
                  </ul>
                </div>
              </div>
            </div>
          </div> <!-- End of sidebar -->

          <script src="asset/Jquery/jquery-3.3.1.min.js"></script>
          <script src="asset/sweetalert/dist/sweetalert2.min.js"></script>
          <script src="asset/bootstrap_datepicker1.9.0/js/bootstrap-datepicker.min.js"></script>
          <script src="asset/bootstrap_datepicker1.9.0/locales/bootstrap-datepicker.id.min.js"></script>
          <script src="asset/ChartJs/Chart.min.js"></script>

          <!-- MAIN CONTENT AREA -->
          <div class="content flex-grow-1" style="background-color: <?php echo isset($_GET['iframe']) ? 'transparent' : '#ffffff'; ?>; max-height: 100vh; overflow-y: auto;">
            
            <!-- BREADCRUMB -->
            <div style="display: none; padding: 24px 24px 0 24px; font-size: 13px; color: #64748b; margin-bottom: 12px; margin-left: 4px; font-weight: 500;">
                <?php 
                  $p = @$_GET['page'];
                  if($p=='dataobat' || $p=='tambah_dataobat' || $p=='edit_dataobat') { echo "Data Master / Data Obat"; }
                  else if($p=='datapegawai' || $p=='tambah_datapegawai' || $p=='edit_datapegawai') { echo "Data Master / Data Pegawai"; }
                  else if($p=='data_tindakan' || $p=='tambah_datatindakan' || $p=='edit_datatindakan') { echo "Data Master / Data Tindakan"; }
                  else if($p=='') { echo "Dashboard"; }
                  else { echo "Menu / " . ucfirst($p); }
                ?>
            </div>
                
            <!-- TOPBAR -->
            <div class="topbar d-flex justify-content-between align-items-center" style="height: 94px; padding: 0 24px; margin-bottom: 24px; position: sticky; top: 0; z-index: 1000; background: #ffffff; border-bottom: 1px solid #dee2e6; <?php if(isset($_GET['iframe'])) echo 'display: none !important;'; ?>">
                <div style="font-size: 22px; font-weight: 600; color: #0f172a;">
                  <?php 
                    $p = @$_GET['page'];
                    if($p=='') { echo "Dashboard"; }
                    else if($p=='dataobat' || $p=='tambah_dataobat' || $p=='edit_dataobat' || $p=='datapegawai' || $p=='tambah_datapegawai' || $p=='edit_datapegawai' || $p=='data_tindakan' || $p=='tambah_datatindakan' || $p=='edit_datatindakan' || $p=='aturan_pakai' || $p=='edit_aturan_pakai' || $p=='diagnosa' || $p=='tambah_diagnosa' || $p=='datalaborat' || $p=='tambah_datalaborat' || $p=='edit_datalaborat' || $p=='datapasien' || $p=='tambah_datapasien' || $p=='edit_datapasien' || $p=='data_pasien_asuransi' || $p=='tambah_pasien_asuransi' || $p=='edit_pasien_asuransi' || $p=='datasupplier' || $p=='tambah_datasupplier' || $p=='edit_datasupplier' || $p=='datadokter' || $p=='tambah_datadokter' || $p=='edit_datadokter' || $p=='datafaskes' || $p=='transaksi' || $p=='tambah_transaksi' || $p=='edit_transaksi') { echo "Data Master"; }
                    else if($p=='datapenjualan' || $p=='entry_datapenjualan' || $p=='form_laporanpenjualan' || $p=='laporpenjualan' || $p=='datapenjualan_perobat' || $p=='datapembelian' || $p=='entry_datapembelian' || $p=='form_laporanpembelian' || $p=='laporpembelian') { echo "Farmasi"; }
                    else if($p=='datapendaftaran') { echo "Pendaftaran"; }
                    else if($p=='pendaftaran') { echo "Pendaftaran"; }
                    else if($p=='antrian' || $p=='panggilan-antrian' || $p=='nomor-antrian') { echo "Pendaftaran"; }
                    else if($p=='laporan' || $p=='datalaporan') { echo "Laporan Pasien"; }
                    else if($p=='farmasi' || $p=='peramalan') { echo "Farmasi"; }
                    else if($p=='kasir' || $p=='pembayaran') { echo "Kasir"; }
                    else if($p=='suratijin' || $p=='tambah_ijin' || $p=='lihat_suratijin' || $p=='tambah_ijin_mandiri' || $p=='edit_suratijin' || $p=='suratsehat' || $p=='tambah_suratsehat' || $p=='suratsakit' || $p=='tambah_suratsakit' || $p=='rujukan' || $p=='swab_antigen' || $p=='tambah_swabantigen' || $p=='form_kosong') { echo "Surat & Form"; }
                    else if($p=='perawatan' || $p=='manajemen_poli') { echo "Dokter"; }
                    else if($p=='setting') { echo "Pengaturan"; }
                    else { echo "Dokter"; }
                  ?>
                </div>
                
                <div class="topbar-right d-flex align-items-center">
                    <div class="d-flex align-items-center" style="background-color: #facc15; padding: 6px 12px; border-radius: 4px; font-weight: 500; font-size: 13px; color: #1e293b; margin-right: 20px;">
                        <svg class="mr-2" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        No. RM Terakhir : 
                        <?php 
                          $query_tampil = "SELECT nomor_rm FROM tbl_pasien ORDER BY nomor_rm DESC LIMIT 1";
                          $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                          if(mysqli_num_rows($sql_tampil) > 0) {
                              $data = mysqli_fetch_array($sql_tampil);
                              echo $data['nomor_rm'];
                          } else {
                              echo "-";
                          }
                        ?>
                    </div>
                    
                    <div class="d-flex align-items-center text-muted" style="font-size: 13px; font-weight: 400; margin-right: 24px; color: #475569;">
                        <svg class="mr-2" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <?php echo gmdate("d-m-Y", time() + 60 * 60 * 7); ?>
                        <span style="margin: 0 12px; color: #cbd5e1;">|</span>
                        <span id="jam"></span>
                    </div>
                    
                    <div class="btn-group">
                        <div data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer; display: flex; align-items: center; font-size: 13px; font-weight: 400; color: #0f172a;">
                            <svg class="mr-2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg>
                            <?php echo $_SESSION['posisi_peg']; ?>
                            <svg class="ml-1" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: #64748b;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                        <div class="dropdown-menu dropdown-menu-right p-3" style="min-width: 200px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
                            <div class="text-center mb-3">
                                <div style="font-size: 48px; color: #1e293b; line-height: 1; margin-bottom: 8px;">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div style="font-size: 16px; font-weight: 500; color: #334155;">
                                    <?php echo $_SESSION['nama_peg']; ?>
                                </div>
                                <div style="font-size: 13px; color: #64748b; margin-top: 2px;">
                                    ID : <span id="id_session"><?php echo $_SESSION['id_peg']; ?></span>
                                </div>
                            </div>
                            <hr style="margin: 10px 0; border-top: 1px solid #e2e8f0;">
                            <div class="text-center mt-3">
                                <button class="btn w-100" id="tombol_keluar" style="background-color: #dc2626; color: white; font-weight: 500; font-size: 14px; padding: 8px 0; border-radius: 6px; border: none;">Logout</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DYNAMIC PAGE CONTENT -->
            <div class="">
            <?php 
              if(@$_GET['page']=='') {
                include 'pages/home.php';
        			// echo "Halaman Dashboard";
              } else if(@$_GET['page']=='dataobat') {
                include 'pages/dataobat.php';
              } else if(@$_GET['page']=='aturan_pakai') {
                include 'pages/aturan_pakai/aturan_pakai.php';
              } else if(@$_GET['page']=='edit_aturan_pakai') {
                include 'pages/aturan_pakai/edit_aturan_pakai.php';
              } else if(@$_GET['page']=='info_kadaluarsa') {
                include 'pages/info_kadaluarsa.php';

              } else if(@$_GET['page']=='data_tindakan') {
                include 'pages/js/datatindakan.php';

              } else if(@$_GET['page']=='edit_datatindakan') {
                include 'pages/js/form_editdatatindakan.php';

              } else if(@$_GET['page']=='tambah_datatindakan') {
                include 'pages/js/form_tmbdatatindakan.php';

              } else if(@$_GET['page']=='datalaborat') {
                include 'pages/datalaborat.php';
              } else if(@$_GET['page']=='tambah_datalaborat') {
                include 'pages/form_tmbdatalaborat.php';
              } else if(@$_GET['page']=='edit_datalaborat') {
                include 'pages/form_editdatalaborat.php';

              } else if(@$_GET['page']=='data_pasien_asuransi') {
                include 'pages/data_pasien_asuransi.php';
              } else if(@$_GET['page']=='edit_pasien_asuransi') {
                include 'pages/form_editpasien_asuransi.php';

              } else if(@$_GET['page']=='transaksi') {
                include 'pages/js/datatransaksi.php';
              } else if(@$_GET['page']=='cara_bayar') {
                include 'pages/cara_bayar.php';


              } else if(@$_GET['page']=='datapasien') {
                include 'pages/datapasien.php';
              } else if(@$_GET['page']=='tambah_datapasien') {
                include 'pages/form_tmbdatapasien.php';
              } else if(@$_GET['page']=='tambah_datapasien') {
                include 'pages/form_tmbdatapasien.php';
              } else if(@$_GET['page']=='edit_datapasien') {
                include 'pages/form_editdatapasien.php';
              } else if(@$_GET['page']=='datapendaftaran') {
                include 'pages/datapendaftaran.php';

              } else if(@$_GET['page']=='bankdata') {
                include 'pages/bankdata.php';
              } else if(@$_GET['page']=='daftar_pasien') {
                include 'pages/form_daftarpasien.php';

              } else if(@$_GET['page']=='riwayatmedis') {
                include 'pages/riwayat/riwayatmedis.php';
              } else if(@$_GET['page']=='rekammedis') {
                include 'pages/riwayat/rekammedis.php';

              } else if(@$_GET['page']=='kasir') {
                include 'pages/kasir/kasir.php';
              } else if(@$_GET['page']=='pembayaran') {
                include 'pages/kasir/pembayaran.php';

              } else if(@$_GET['page']=='pendaftaran') {
                include 'pages/pendaftaran.php';
              } else if(@$_GET['page']=='edit_pendaftaran') {
                include 'pages/form_editpendaftaran.php';
              } else if(@$_GET['page']=='form_editdaftarpasien') {
                include 'pages/form_editdaftarpasien.php';
              } else if(@$_GET['page']=='form_editdatapasien') {
                include 'pages/form_editdatapasien.php';

              } else if(@$_GET['page']=='manajemen_poli') {
                include 'pages/manajemen_poli.php';
              } else if(@$_GET['page']=='perawatan') {
                include 'pages/perawatan_pasien.php';
              } else if(@$_GET['page']=='perawatan2') {
                include 'pages/perawatan_pasien2.php';
              } else if(@$_GET['page']=='form_assesment') {
                include 'pages/form_assesment.php';
                // Panggil Antrian pada halaman Assesment
              } else if(@$_GET['page']=='panggil') {
                include 'pages/panggil.php';
              } else if(@$_GET['page']=='panggilpasien') {
                include 'pages/panggilpasien.php';
              } else if(@$_GET['page']=='diagnosa') {
              include 'pages/datadiagnosa/diagnosa.php';
              } else if(@$_GET['page']=='form_diagnosa') {
                include 'pages/form_diagnosa.php';
              } else if(@$_GET['page']=='entry_obatpasien') {
                include 'pages/entry_obatpasien.php';
              } else if(@$_GET['page']=='entry_tindakanpasien') {
                include 'pages/entry_tindakanpasien.php';
              } else if(@$_GET['page']=='entry_laboratpasien') {
                include 'pages/entry_laboratpasien.php';
              } else if(@$_GET['page']=='entry_obatracik') {
                include 'pages/entry_obatracik.php';
              } else if(@$_GET['page']=='edit_racikan') {
                include 'pages/edit_racikan.php';
              } else if(@$_GET['page']=='racikanobat') {
                include 'pages/racikan_obat.php';
              } else if(@$_GET['page']=='tabelracikan') {
                include 'pages/tabel_racikan.php';
              } else if(@$_GET['page']=='riwayatperiksa') {
                include 'pages/riwayat/riwayatperiksa.php';

              } else if(@$_GET['page']=='suratijin') {
                include 'pages/surat/suratijin.php';
              } else if(@$_GET['page']=='tambah_ijin') {
                include 'pages/surat/tambah_ijin.php';
              } else if(@$_GET['page']=='tambah_ijin_mandiri') {
                include 'pages/surat/tambah_ijin_mandiri.php';
              } else if(@$_GET['page']=='edit_suratijin') {
                include 'pages/surat/edit_suratijin.php';
              } else if(@$_GET['page']=='lihat_suratijin') {
                include 'pages/surat/lihat_suratijin.php';
              } else if(@$_GET['page']=='suratsehat') {
                include 'pages/surat/suratsehat.php';
              } else if(@$_GET['page']=='tambah_suratsehat') {
                include 'pages/surat/tambah_suratsehat.php';
              } else if(@$_GET['page']=='tambah_suratsehat_mandiri') {
                include 'pages/surat/tambah_suratsehat_mandiri.php';
              } else if(@$_GET['page']=='edit_suratsehat') {
                include 'pages/surat/edit_suratsehat.php';
              } else if(@$_GET['page']=='suratsakit') {
                include 'pages/surat/suratsakit.php';
              } else if(@$_GET['page']=='tambah_suratsakit') {
                include 'pages/surat/tambah_suratsakit.php';
              } else if(@$_GET['page']=='rujukan') {
                include 'pages/surat/rujukan.php';
              } else if(@$_GET['page']=='tambah_rujukan') {
                include 'pages/surat/tambah_rujukan.php';
              } else if(@$_GET['page']=='form_kosong') {
                include 'pages/surat/form_kosong.php';
              } else if(@$_GET['page']=='swab_antigen') {
                include 'pages/surat/swab_antigen.php';
              } else if(@$_GET['page']=='tambah_swabantigen') {
                include 'pages/surat/tambah_swabantigen.php';

              /*  } else if(@$_GET['page']=='transaksi') {
                include 'pages/kasir/transaksi.php';*/

              } else if(@$_GET['page']=='tambah_transaksi') {
                include 'pages/kasir/kasirPembayaran.php';

              } else if(@$_GET['page']=='antrian') {
                include 'panggilan-antrian/index.php';
                /*   include 'pages/panggilan-antrian/index.php';*/
              } else if(@$_GET['page']=='nomor-antrian') {
                include 'nomor-antrian/index.php';
              } else if(@$_GET['page']=='panggilan-antrian') {
                include 'panggilan-antrian/index.php';

              } else if(@$_GET['page']=='datadokter') {
                include 'pages/datadokter.php';
              } else if(@$_GET['page']=='tambah_datadokter' || @$_GET['page']=='tambahdatadokter') {
                include 'pages/form_tmbdatadokter.php';
              } else if(@$_GET['page']=='edit_datadokter') {
                include 'pages/form_editdatadokter.php';
              } else if(@$_GET['page']=='backup') {
                include 'pages/backup/backup.php';
              } else if(@$_GET['page']=='datafaskes') {
                include 'pages/datafaskes.php';

              } else if(@$_GET['page']=='datapegawai') {
                include 'pages/datapegawai.php';
              } else if(@$_GET['page']=='tambah_datapegawai') {
                include 'pages/form_tmbdatapegawai.php';
              } else if(@$_GET['page']=='tambah_datapegawai') {
                include 'pages/form_tmbdatapegawai.php';
              } else if(@$_GET['page']=='edit_datapegawai') {
                include 'pages/form_editdatapegawai.php';
              } else if(@$_GET['page']=='tambah_dataobat') {
                include 'pages/form_tmbdataobat.php';
              } else if(@$_GET['page']=='edit_dataobat') {
                include 'pages/form_editdataobat.php';
              } else if(@$_GET['page']=='datasupplier') {
                include 'pages/datasupplier.php';
              } else if(@$_GET['page']=='tambah_datasupplier') {
                include 'pages/form_tmbdatasupplier.php';
              } else if(@$_GET['page']=='edit_datasupplier') {
                include 'pages/form_editdatasupplier.php';
              } else if(@$_GET['page']=='datapenjualan') {
                include 'pages/datapenjualan.php';
              } else if(@$_GET['page']=='datapenjualan_perobat') {
                include 'pages/datapjl_perobat.php';
              } else if(@$_GET['page']=='datapembelian') {
                include 'pages/datapembelian.php';
              } else if(@$_GET['page']=='entry_datapenjualan') {
                include 'pages/form_entrypenjualan.php';
              } else if(@$_GET['page']=='entry_datapembelian') {
                include 'pages/form_entrypembelian.php';

              } else if(@$_GET['page']=='laporpenjualan_apotek') {
                include 'pages/laporpenjualan_apotek.php';

              } else if(@$_GET['page']=='ubahpassword') {
                include 'pages/user/ubahpassword.php';

              } else if(@$_GET['page']=='laporpembelian_apotek') {
                include 'pages/laporpembelian_apotek.php';

              } else if(@$_GET['page']=='laporpasien') {
                include 'pages/laporpasien.php';

              } else if(@$_GET['page']=='laporpendapatan') {
                include 'pages/laporpendapatan.php';
              } else if(@$_GET['page']=='form_laporanpenjualan') {
                include 'pages/form_laporanpenjualan.php';
              } else if(@$_GET['page']=='form_laporanpembelian') {
                include 'pages/form_laporanpembelian.php';
              } else if(@$_GET['page']=='peramalan') {
                if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Apoteker') {
                  include 'pages/peramalan.php';
                } else {
                }
              } else if(@$_GET['page']=='hasil_peramalan') {
                include 'pages/hasilperamalan.php';
              } else if(@$_GET['page']=='riwayat_peramalan') {
                include 'pages/riwayat_peramalan.php';
              } else if(@$_GET['page']=='laporan') {
                include 'pages/laporan.php';
              } else if(@$_GET['page']=='datalaporan') {
                include 'pages/datalaporan.php';
              } else if(@$_GET['page']=='farmasi') {
                include 'pages/farmasi/farmasi.php';
              } else if(@$_GET['page']=='farmasiorderobat') {
                include 'pages/farmasi/farmasiorderobat.php';
              } else if(@$_GET['page']=='farmasiobatracik') {
                include 'pages/farmasi/farmasiobatracik.php';
              } else if(@$_GET['page']=='setting') {
                include 'pages/setting.php';
              } 
            ?>
            </div> <!-- End page-wrapper -->
          <!-- Modal profil user-->
          <div class="modal fade" id="profil_user" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Profil Pegawai</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <table class="tabel-profil">
                    <?php 
                    $query = "SELECT * FROM tbl_pegawai WHERE id_peg = '$_SESSION[id_peg]'";
                    $sql = mysqli_query($conn, $query) or die ($conn->error);
                    $data = mysqli_fetch_array($sql);
                    ?>
                    <tr>
                      <th>ID</th>
                      <td> <?php echo $data['id_peg']; ?></td>
                    </tr>
                    <tr>
                      <th>Nama</th>
                      <td> <?php echo $data['nama_peg']; ?></td>
                    </tr>
                    <tr>
                      <th>Posisi</th>
                      <td> <?php echo $data['pos_peg']; 
                      if ($data['pos_peg']=="Manager" || $data['pos_peg']=="Admin") {
                        ?> 
                        <i class="fas fa-check-circle text-info"></i>
                      <?php } ?>
                    </td>
                  </tr>
                  <tr>
                    <th>Jenis Kelamin</th>
                    <td> <?php echo $data['jk_peg']; ?></td>
                  </tr>
                  <tr>
                    <th>Tanggal Lahir</th>
                    <td> <?php echo $data['lhr_peg']; ?></td>
                  </tr>
                  <tr>
                    <th style="vertical-align: top;">Alamat</th>
                    <td> <?php echo $data['alamat_peg']; ?></td>
                  </tr>
                  <tr>
                    <th>No Handphone</th>
                    <td> <?php echo $data['hp_peg']; ?></td>
                  </tr>
                  <tr>
                    <th>Username</th>
                    <td> <?php echo $data['username']; ?></td>
                  </tr>
                  <tr>
                    <th>Password</th>
                    <td> xxxxxxxx</td>
                  </tr>
                </table>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                <a href="?page=edit_datapegawai&id=<?php echo $_SESSION['id_peg'] ?>" class="">
                  <button type="button" class="btn btn-primary btn-sm">Edit</button>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- </div> -->

    <!-- Modal Update Password -->
    <div class="modal fade" id="password_user" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Ganti Password Anda</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <?php 
            $query = "SELECT * FROM tbl_pegawai WHERE id_peg = '$_SESSION[id_peg]'";
            $sql = mysqli_query($conn, $query) or die ($conn->error);
            $data = mysqli_fetch_array($sql);
            ?>
            <form class="form-horizontal" action="" method="post" data-parsley-validate="true">
              <div class="form-group">
                <label for="password1">Password Lama</label>
                <input type="password" name="password1" class="form-control" value="<?php echo $data['password']; ?>" placeholder="Password Lama" title="Password Lama" required autofocus>
              </div>
              <div class="form-group">
                <label for="password2">Password Baru</label>
                <input type="password" name="password2" class="form-control" value="" placeholder="Password Baru" title="Password Baru" required>
              </div>
              <div class="form-group">
                <label for="password3">Konfirmasi Password</label>
                <input type="password" name="password3" class="form-control" value="" placeholder="Konfirmasi Password Baru" title="Konfirmasi Password Baru" required>
              </div>
              <button type="submit" name="btnup" class="btn btn-info" style="width:100%">Update</button>
            </form>
            <br><br>
          </div>
        </div>
      </div>
      <?php
        if (isset($_POST['btnup'])):
          $password1 = htmlentities(strip_tags($_POST['password1']));
          $password2 = htmlentities(strip_tags($_POST['password2']));
          $password3 = htmlentities(strip_tags($_POST['password3']));

          $query = "SELECT * FROM tbl_pegawai WHERE id_peg='$_SESSION[id_peg]' AND password='$password1'";
          $sql = mysqli_query($conn, $query) or die ($conn->error);

          /*$cek_data = mysqli_query($conn, "SELECT * FROM tbl_pegawai WHERE username='$_SESSION[username]' AND password='$password1'");*/
          if (mysqli_num_rows($sql)==0) {
            echo "<script>alert('Gagal! Password Lama tidak cocok'); window.location='?page=';</script>";
            exit;
          }else {
            if ($password2 <> $password3) {
              echo "<script>alert('Gagal! Konfirmasi Password Baru tidak cocok'); window.location='?page=';</script>";
              exit;
            }else {
              $update = mysqli_query($conn, "UPDATE tbl_pegawai SET password='$password2' WHERE id_peg='$_SESSION[id_peg]'");
              if ($update) {
                echo "<script>alert('Password berhasil diperbarui!'); window.location='?page=';</script>";
                exit;
              }else {
                echo "<script>alert('Gagal! Silahkan coba lagi'); window.location='?page=';</script>";
                exit;
              }
            }
          }
        endif;
      ?>
    </div>
    <!-- </div>
    </div>
    </div>
    </div>
    </div> -->
    <footer>
      <i class="fas fa-copyright"></i> ERM <?php echo $nama_klinik; ?> (Versi 1.3) 2023
    </footer>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <!-- <script src="asset/ajax/popper.min.js"></script> -->
    <script src="asset/bootstrap_4/js/bootstrap.min.js"></script>
    <script src="asset/DataTables/datatables.min.js"></script>
    <script scr="asset/DataTables/DataTables-1.10.18/js/jquery.dataTables.min.js"></script>

    <script>
      // Set global DataTables defaults before any $(document).ready() handlers run
      $.extend(true, $.fn.dataTable.defaults, {
          stateSave: true,
          stateDuration: -1
      });

      var id_session = $("#id_session").text();
      $(document).ready(function() {
        
        $('#example').DataTable({
              //"responsive": true
        });
        $('#example2').DataTable({

        });
        $('#example3').DataTable({

        });

        $('#tbldata_penjualan').DataTable({
         lengthMenu : [[25, 50, -1], [25, 50, "All"]]
       });

        $('#tbl_riwayatperamalan').DataTable({
         lengthMenu : [[30, 50, -1], [30, 50, "All"]]
       });

        $('#tbl_pjlobat').DataTable({
         lengthMenu : [[30, 50, -1], [30, 50, "All"]]
       });

        if (!$.fn.dataTable.isDataTable('#tabel_dataobat')) {
            $('#tabel_dataobat').DataTable({
                  // ordering: false,
              lengthMenu : [[30, 50, 100, -1], [30, 50, 100, "All"]],
              order: [[1, "asc"]]
            });
        }

        $('#tabel_dataobatracik').DataTable({
              // ordering: false,
          lengthMenu : [[30, 50, 100, -1], [30, 50, 100, "All"]],
          order: [[1, "asc"]]
        });

        $('#tabl_datareg').DataTable({
              // ordering: false,
          lengthMenu : [[40, 50, 100, -2], [40, 50, 100, "All"]],
          order: [[1, "asc"]]
        });
        $('#tabel_datadaftar').DataTable({
              // ordering: false,
          lengthMenu : [[20, 30, 40, -2], [20, 30, 40, "All"]],
          order: [[1, "DESC"]]
        });

      });
      $("#tombol_keluar").click(function(){
            // alert("Log Out");
        Swal.fire({
          title: 'Apakah Anda Yakin?',
          text: 'anda akan keluar dari aplikasi',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Ya'
        }).then((tes) => {
          if (tes.value) {
            $.ajax({
              type: "POST",
              url: "ajax/logout.php",
              success: function(hasil) {
                window.location='login.php';
              }
            })  
          }
        })
      });
      function checkTime(i) {
        if (i < 10) {
          i = "0" + i;
        }
        return i;
      }
      function startTime() {
        var today = new Date();
        var h = today.getHours();
        var m = today.getMinutes();
        var s = today.getSeconds();
            // add a zero in front of numbers<10
        m = checkTime(m);
        s = checkTime(s);
        document.getElementById('jam').innerHTML = h + ":" + m + ":" + s;
        t = setTimeout(function() {
          startTime()
        }, 500);
      }
      startTime();

      // Global rule: Make all visible form inputs required across all pages
      $(document).ready(function(){
          $('form input').not('[type="hidden"]').not('[type="checkbox"]').not('[type="radio"]').not('[type="submit"]').not('[type="button"]').prop('required', true);
          $('form select, form textarea').prop('required', true);
      });
    </script>
    <style>
      /* Global rule to hide DataTables sorting arrows */
      table.dataTable thead .sorting:before, 
      table.dataTable thead .sorting_asc:before, 
      table.dataTable thead .sorting_desc:before, 
      table.dataTable thead .sorting_asc_disabled:before, 
      table.dataTable thead .sorting_desc_disabled:before,
      table.dataTable thead .sorting:after, 
      table.dataTable thead .sorting_asc:after, 
      table.dataTable thead .sorting_desc:after, 
      table.dataTable thead .sorting_asc_disabled:after, 
      table.dataTable thead .sorting_desc_disabled:after {
          display: none !important;
      }
    </style>

    <!-- GLOBAL SNACKBAR SYSTEM -->
    <style>
    #global-snackbar-container {
        position: fixed;
        top: 24px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .global-snackbar {
        display: flex;
        align-items: stretch;
        min-width: 320px;
        max-width: 500px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        color: #fff;
        animation: slideInTop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }
    .global-snackbar.success {
        background-color: #4CAF50; /* Green from the screenshot */
    }
    .global-snackbar.error {
        background-color: #FF4B4B; /* Red from the screenshot */
    }
    .global-snackbar .snackbar-icon {
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .global-snackbar .snackbar-message {
        padding: 14px 16px 14px 0;
        flex-grow: 1;
        font-size: 16px;
        font-weight: 500;
        display: flex;
        align-items: center;
        line-height: 1.4;
    }
    .global-snackbar .snackbar-close {
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .global-snackbar.success .snackbar-close {
        background-color: #64C268; /* Lighter green for close button area */
    }
    .global-snackbar.success .snackbar-close:hover {
        background-color: #55B359;
    }
    .global-snackbar.error .snackbar-close {
        background-color: #FF6B6B; /* Lighter red for close button area */
    }
    .global-snackbar.error .snackbar-close:hover {
        background-color: #FF5252;
    }
    @keyframes slideInTop {
        from { transform: translateY(-150%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    @keyframes slideOutTop {
        from { transform: translateY(0); opacity: 1; }
        to { transform: translateY(-150%); opacity: 0; }
    }
    </style>
    <div id="global-snackbar-container"></div>
    <script>
    function showGlobalSnackbar(message, type = 'success') {
        const container = document.getElementById('global-snackbar-container');
        if(!container) return;
        
        const snackbar = document.createElement('div');
        snackbar.className = 'global-snackbar ' + type;
        
        let iconSvg = '';
        if(type === 'success') {
            iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
        } else {
            iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';
        }
        
        snackbar.innerHTML = `
            <div class="snackbar-icon">${iconSvg}</div>
            <div class="snackbar-message">${message}</div>
            <div class="snackbar-close" onclick="closeThisSnackbar(this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </div>
        `;
        
        container.appendChild(snackbar);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if(snackbar.parentElement) {
                closeThisSnackbar(snackbar.querySelector('.snackbar-close'));
            }
        }, 5000);
    }

    function closeThisSnackbar(closeBtn) {
        const snackbar = closeBtn.parentElement;
        if(snackbar && snackbar.parentElement) {
            snackbar.style.animation = 'slideOutTop 0.4s forwards';
            setTimeout(() => {
                if(snackbar.parentElement) {
                    snackbar.remove();
                }
            }, 400);
        }
    }

    // Override local showSnackbar to point to the global one
    window.showSnackbar = showGlobalSnackbar;

    // Check if there is a pending snackbar from a previous page reload
    document.addEventListener("DOMContentLoaded", function() {
        let pendingMsg = sessionStorage.getItem('pendingSnackbarMsg');
        let pendingType = sessionStorage.getItem('pendingSnackbarType');
        if (pendingMsg && pendingType) {
            showGlobalSnackbar(pendingMsg, pendingType);
            sessionStorage.removeItem('pendingSnackbarMsg');
            sessionStorage.removeItem('pendingSnackbarType');
        }
    });

    // Helper function to show a snackbar across a page reload/redirect
    window.flashSnackbar = function(message, type = 'success', url = null) {
        sessionStorage.setItem('pendingSnackbarMsg', message);
        sessionStorage.setItem('pendingSnackbarType', type);
        
        // Hide all modals immediately
        if (typeof $ !== 'undefined' && $.fn && $.fn.modal) {
            $('.modal').modal('hide');
        }

        if (url) {
            window.location.href = url;
        } else {
            window.location.reload(true);
        }
    };
    </script>
    <!-- END GLOBAL SNACKBAR -->
    <!-- CUSTOM GLOBAL VALIDATION -->
    <script src="asset/js/custom-validation.js?v=<?php echo time(); ?>"></script>
  </body>
</html>
<?php } ?>