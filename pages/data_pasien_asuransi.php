<?php
// Generate registration variables for Daftarkan modal
$tgl_daftar_dpa = gmdate("Y-m-d", time() + 60*60*7);
$tgl_periksa_dpa = gmdate("Y-m-d H:i:s", time() + 60*60*7);
$tgl_str = substr($tgl_daftar_dpa,0,4).substr($tgl_daftar_dpa,5,2).substr($tgl_daftar_dpa,8,2);
$carikode_daf2 = mysqli_query($conn, "SELECT MAX(no_daftar) FROM tbl_daftarpasien WHERE tgl_daftar='$tgl_daftar_dpa'");
$datakode_daf2 = mysqli_fetch_array($carikode_daf2);
if($datakode_daf2 && $datakode_daf2[0] != null) {
    $no_daftar_baru_dpa = "REG/".$tgl_str."/".str_pad(((int) substr($datakode_daf2[0], 13)) + 1, 3, "0", STR_PAD_LEFT);
} else {
    $no_daftar_baru_dpa = "REG/".$tgl_str."/001";
}
require_once "nomor-antrian/koneksi.php";
$query_antri2 = mysqli_query($mysqli, "SELECT max(no_antrian) as nomor_terakhir FROM tbl_antrian WHERE tanggal='$tgl_daftar_dpa'");
$data_antri2 = mysqli_fetch_assoc($query_antri2);
$no_antrian_baru_dpa = $data_antri2['nomor_terakhir'] + 1;

// New ID for jenis asuransi
$carikode_cb = mysqli_query($conn, "SELECT MAX(id_carabayar) as kodeTerbesar FROM cara_bayar");
$datakode_cb = mysqli_fetch_array($carikode_cb);
$id_carabayar_baru = $datakode_cb['kodeTerbesar'] + 1;
?>
<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dpa-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }

    .dpa-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .dpa-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dpa-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; cursor: pointer; outline: none;
    }
    .dpa-length-select { width: 72px; }
    .dpa-search-wrap { position: relative; width: 280px; }
    .dpa-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b; background: #ffffff; outline: none;
    }
    .dpa-search-input::placeholder { color: #94a3b8; }
    .dpa-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dpa-btn-outline {
        background: #ffffff; border: 1px solid #007bff; border-radius: 6px;
        padding: 6px 14px; font-size: 13px; font-weight: 500; color: #007bff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dpa-btn-outline:hover { background: #f0f7ff; color: #007bff; text-decoration: none; }
    
    .dpa-btn-solid {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 6px 14px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dpa-btn-solid:hover { background: #0069d9; color: #ffffff; text-decoration: none; border-color: #0062cc; }

    .dpa-tambah-row { display: flex; justify-content: flex-end; margin-bottom: 12px; gap: 10px; }
    .dpa-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 20px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 20px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }

    .dpa-action-btn {
        width: 28px; height: 28px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: all 0.15s; vertical-align: middle; text-decoration: none;
    }
    .dpa-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }

    .dpa-btn-daftarkan {
        background: #007bff; border: 1px solid #007bff; border-radius: 50px;
        height: 28px; padding: 0 16px; font-size: 12px; font-weight: 600; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;
        text-decoration: none; margin-right: 4px;
    }
    .dpa-btn-daftarkan:hover { background: #0069d9; border-color: #0062cc; color: #ffffff; }

    .dpa-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dpa-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dpa-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0; margin-left: 0;
    }
    .dpa-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dpa-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dpa-page-title">Data Pasien Asuransi</div>

    <?php if(isset($_GET['berhasil'])){
        echo "<div class='alert alert-success' role='alert' id='alert' style='font-size:14px; border-radius:6px; margin-bottom:16px;'>
        ".$_GET['berhasil']. " Data Pasien Asuransi Berhasil Di Import. </div>" ;
    } ?>

    <form role="form" id="form-asuransi" method="GET" action="pages_cetak_surat/cetak_dataasuransi.php" target="_blank">
        <div class="dpa-controls-row" style="justify-content: flex-start; gap: 12px; margin-bottom: 24px;">
            <div class="d-flex align-items-center">
                <span class="dpa-label">Jenis Asuransi</span>
                <select name="asuransi" class="dpa-select" style="width: 160px;">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM cara_bayar");
                    while ($dataku = mysqli_fetch_array($query)) {
                    ?>
                    <option value="<?=$dataku['cara_bayar'];?>"><?php echo $dataku['cara_bayar'];?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="button" class="dpa-btn-outline" style="padding: 5px 12px; font-size:12px;" data-toggle="modal" data-target="#modal_tambah_jenis_asuransi">
                <i class="fas fa-plus"></i> Tambah Jenis Asuransi
            </button>
        </div>

        <div class="dpa-controls-row">
            <div class="d-flex align-items-center">
                <span class="dpa-label">Jumlah per Halaman</span>
                <select id="dpaLength" class="dpa-select dpa-length-select">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="dpa-search-wrap">
                <input type="text" id="dpaSearch" class="dpa-search-input" placeholder="Cari No. RM, Nama Pasien">
                <i class="fas fa-search dpa-search-icon"></i>
            </div>
        </div>

        <div class="dpa-tambah-row">
            <button type="button" class="dpa-btn-outline" id="btn_cetak_data_asuransi">
                <i class="fas fa-print"></i> Cetak Data
            </button>
            <button type="button" class="dpa-btn-outline" data-toggle="modal" data-target="#importpasien_asuransi">
                <i class="fas fa-upload"></i> Upload Data Pasien
            </button>
            <button type="button" class="dpa-btn-solid" data-toggle="modal" data-target="#tambahpasien_asuransi">
                + Tambah Data Pasien
            </button>
        </div>
    </form>

    <div class="dpa-table-wrap table-responsive">
        <table id="tabel_pasien_asuransi" class="table display">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Pasien</th>
                    <th>No. KTP</th>
                    <th>Jenis Kelamin</th>
                    <th>TTL</th>
                    <th>Pekerjaan</th>
                    <th>Jenis Asuransi</th>
                    <th>Tanggal Masuk</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_pasien_asuransi";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                 ?>
                <tr style="background-color: <?php echo $bg; ?>;">
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['nm_pasien']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['no_ktp']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['jk_pas']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['tempat_lahir']); ?>, <?php echo date('d-m-Y',strtotime($data['tanggal_lahir'])); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['pekerjaan']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['asuransi_pas']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo date('d-m-Y',strtotime($data['tgl_masuk'])); ?></td>
                    <td style="background-color: <?php echo $bg; ?>; text-align:right; white-space: nowrap;">
                        <button name="tombol_daftar" class="dpa-btn-daftarkan" title="Daftarkan Pasien"
                            data-nama="<?php echo htmlspecialchars($data['nm_pasien']); ?>"
                            data-ktp="<?php echo htmlspecialchars($data['no_ktp']); ?>"
                            data-tpt="<?php echo htmlspecialchars($data['tempat_lahir']); ?>"
                            data-tgl="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>"
                            data-jk="<?php echo htmlspecialchars($data['jk_pas']); ?>"
                            data-alm="<?php echo htmlspecialchars($data['alamat_pas']); ?>"
                            data-agm="<?php echo htmlspecialchars($data['agama']); ?>"
                            data-pek="<?php echo htmlspecialchars($data['pekerjaan']); ?>"
                            data-asu="<?php echo htmlspecialchars($data['asuransi_pas']); ?>"
                        >
                            Daftarkan
                        </button>
                        <button name="tombol_edit" class="dpa-action-btn" title="Edit" 
                            data-id="<?php echo $data['id_asuransi']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nm_pasien']); ?>"
                            data-ktp="<?php echo htmlspecialchars($data['no_ktp']); ?>"
                            data-tpt="<?php echo htmlspecialchars($data['tempat_lahir']); ?>"
                            data-tgl="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>"
                            data-jk="<?php echo htmlspecialchars($data['jk_pas']); ?>"
                            data-alm="<?php echo htmlspecialchars($data['alamat_pas']); ?>"
                            data-agm="<?php echo htmlspecialchars($data['agama']); ?>"
                            data-pek="<?php echo htmlspecialchars($data['pekerjaan']); ?>"
                            data-asu="<?php echo htmlspecialchars($data['asuransi_pas']); ?>"
                        >
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button name="tombol_hapus" class="dpa-action-btn" title="Hapus" data-id="<?php echo $data['id_asuransi']; ?>" data-nama="<?php echo htmlspecialchars($data['nm_pasien']); ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dpa-pagination-row">
        <span class="dpa-page-info" id="dpaPageInfo">Page 1 of 1</span>
        <button class="dpa-pg-btn" id="dpaBtnFirst">&#171;</button>
        <button class="dpa-pg-btn" id="dpaBtnPrev">&#8249;</button>

        <button class="dpa-pg-btn" id="dpaBtnNext">&#8250;</button>
        <button class="dpa-pg-btn" id="dpaBtnLast">&#187;</button>
    </div>
</div>
<!-- Modal Import data pasien asuransi -->
<div class="modal fade" id="importpasien_asuransi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      
      <div class="d-flex justify-content-between align-items-center mb-1">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">Upload Data Pasien Asuransi</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <p style="font-size: 13px; color: #6b7280; margin-bottom: 20px;">Unduh template untuk menambahkan data pasien sekaligus</p>
      
      <form action="" method="post" id="upload" enctype="multipart/form-data">
          <!-- Hidden file input -->
          <input type="file" id="file_import_asuransi" name="file" accept=".xls" style="display: none;" required>
          
          <!-- Dashed Area -->
          <div id="drop_area_asuransi" style="border: 1px dashed #e5e7eb; border-radius: 12px; padding: 30px 15px; text-align: center; background: #f9fafb; margin-bottom: 20px; position: relative; min-height: 160px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
              
              <!-- State 1: Choose File -->
              <div id="state_choose_asuransi">
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 4px;">Pilih file atau drag & drop</h6>
                  <p style="font-size: 12px; color: #6b7280; margin-bottom: 20px;">Gunakan file dengan format .xls</p>
                  
                  <div class="d-flex justify-content-center" style="gap: 8px;">
                      <button type="button" class="btn" style="background: white; border: 1px solid #0ea5e9; color: #0ea5e9; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;" onclick="window.location.href='pages/import_data_asuransi/download.php?file=form_pasien_asuransi.xls';">
                          <i class="fas fa-download mr-1"></i> Unduh Template
                      </button>
                      <button type="button" class="btn" id="btn_trigger_file_asuransi" style="background: #0ea5e9; color: white; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px; border: none;">
                          Upload File
                      </button>
                  </div>
              </div>
              
              <!-- State 2: Success -->
              <div id="state_success_asuransi" style="display: none;">
                  <div style="width: 80px; height: 80px; background-color: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; position: relative;">
                      <i class="fas fa-cloud" style="color: white; font-size: 48px;"></i>
                      <i class="fas fa-check-circle" style="color: #0ea5e9; font-size: 20px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 3px solid #e0f2fe; border-radius: 50%; background: white;"></i>
                  </div>
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 12px;">Berhasil Upload Data</h6>
                  <button type="button" id="btn_reset_file_asuransi" class="btn" style="background: white; border: 1px solid #d1d5db; color: #374151; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;">
                      Pilih File Lainnya &nbsp;<i class="fas fa-times text-muted" style="font-size: 11px;"></i>
                  </button>
              </div>

          </div>
          
          <!-- Footer -->
          <div class="d-flex justify-content-between align-items-center">
              <span style="font-size: 12px; color: #6b7280;"><i class="fas fa-info-circle mr-1"></i> Pastikan template terisi</span>
              <button type="submit" name="upload" id="btn_submit_import_asuransi" class="btn" style="background: #71717a; color: white; font-weight: 500; font-size: 12px; padding: 6px 20px; border-radius: 6px; border: none; cursor: not-allowed;" disabled>
                  Tambah
              </button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Jenis Asuransi -->
<div class="modal fade" id="modal_tambah_jenis_asuransi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" style="font-weight: 700; color: #0f172a;"><i class="fas fa-shield-alt" style="color:#0ea5e9; margin-right:8px;"></i>Tambah Jenis Asuransi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="form_tambah_jenis_asuransi" autocomplete="off">
          <input type="hidden" name="id_carabayar" id="id_carabayar_new" value="<?php echo $id_carabayar_baru; ?>">
          <input type="hidden" name="status" value="Aktif">
          <div class="form-group mb-3">
            <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Cara Bayar</label>
            <input type="text" class="form-control" name="cara_bayar_new" id="cara_bayar_new" placeholder="Nama cara bayar (misal: BPJS, Umum)" style="border-radius: 6px; font-size: 13px;" required>
          </div>
          <div class="form-group mb-3">
            <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Asuransi</label>
            <input type="text" class="form-control" name="asuransi_new" id="asuransi_new" placeholder="Nama lembaga asuransi" style="border-radius: 6px; font-size: 13px;" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Alamat</label>
                <input type="text" class="form-control" name="alamat_new" id="alamat_new" placeholder="Alamat asuransi" style="border-radius: 6px; font-size: 13px;">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">No HP</label>
                <input type="text" class="form-control" name="no_hp_new" id="no_hp_new" placeholder="No HP asuransi" style="border-radius: 6px; font-size: 13px;">
              </div>
            </div>
          </div>
          <div class="text-right mt-2">
            <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 6px; font-size: 14px; font-weight: 500; margin-right: 6px;">Batal</button>
            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Daftarkan Pasien Asuransi -->
<div class="modal fade" id="modal_daftarkan_pas_asuransi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header" style="background: #ffffff; padding: 20px 24px; border-bottom: 1px solid #e2e8f0;">
        <h5 class="modal-title" style="font-weight: 700; color: #000000; display: flex; align-items: center;">
            Pendaftaran Pasien
        </h5>
        <div style="text-align: right; margin-right: 20px; font-size: 13px; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; padding: 5px 12px; border-radius: 6px;">
            <div style="margin-bottom: 2px;">No Daftar: <b style="color: #000000;"><?php echo $no_daftar_baru_dpa; ?></b></div>
            <div>Tanggal: <b style="color: #000000;"><?php echo date('d-m-Y'); ?></b></div>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; color: #000000; opacity: 1;">
          <span aria-hidden="true" style="font-weight: 300; font-size: 28px;">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 24px;">
        <form id="form_daftarkan_asuransi">
            <input type="hidden" name="id_pas" id="daf_asu_id_pas" value="">
            <input type="hidden" name="no_daftar" id="daf_asu_no_daftar" value="<?php echo $no_daftar_baru_dpa; ?>">
            <input type="hidden" name="tgl_daftar" value="<?php echo $tgl_daftar_dpa; ?>">
            <input type="hidden" name="tgl_periksa" value="<?php echo $tgl_periksa_dpa; ?>">
            <input type="hidden" name="nomor_antri" value="<?php echo $no_antrian_baru_dpa; ?>">
            <input type="hidden" name="status_obat" value="Belum dilayani">
            <input type="hidden" name="tpt_lahir" id="daf_asu_tpt_lahir">
            <input type="hidden" name="tgl_lahir" id="daf_asu_tgl_lahir">
            <input type="hidden" name="jk" id="daf_asu_jk_pas">
            <input type="hidden" name="nik" id="daf_asu_nik" value="">
            <input type="hidden" name="no_hp" id="daf_asu_no_hp" value="">
            <input type="hidden" name="agama" id="daf_asu_agama">
            <input type="hidden" name="pekerjaan" id="daf_asu_pekerjaan">
            <input type="hidden" name="alm_pas" id="daf_asu_alm_pas">

            <div class="row">
                <div class="col-md-6 border-right">
                    <h6 style="color: #000000; font-weight: 700; margin-bottom: 16px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Data Pasien</h6>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Nama Pasien</label>
                        <input type="text" class="form-control bg-light" name="nama_pas" id="daf_asu_nama_pas" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Nomor RM</label>
                        <input type="text" class="form-control bg-light" name="nomor_rm" id="daf_asu_nomor_rm" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Alergi Obat</label>
                        <textarea class="form-control" name="alergi" id="daf_asu_alergi" rows="2" style="border-radius: 8px; font-size: 13px; border: 1px solid #93c5fd;"></textarea>
                    </div>
                </div>
                <div class="col-md-6 pl-4">
                    <h6 style="color: #000000; font-weight: 700; margin-bottom: 16px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Data Pendaftaran</h6>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Cara Bayar</label>
                            <select name="asuransi_pas" id="daf_asu_cara_bayar" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #93c5fd;" required>
                                <option value="">-- Pilih --</option>
                                <?php
                                $qcb = mysqli_query($conn, "SELECT * FROM cara_bayar");
                                while ($dcb = mysqli_fetch_array($qcb)) {
                                    echo "<option value='".$dcb['cara_bayar']."'>".$dcb['cara_bayar']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Pilih Poli</label>
                            <select name="id_poli" id="daf_asu_id_poli" class="form-control" style="border-radius: 8px; font-size: 13px; border: 2px solid #3b82f6; background-color: #eff6ff; color: #1e3a8a; font-weight: 600;" required>
                                <option value="">-- Pilih Poli --</option>
                                <?php
                                $qpoli = mysqli_query($conn, "SELECT * FROM tbl_poli ORDER BY id_poli ASC");
                                while ($dpoli = mysqli_fetch_array($qpoli)) {
                                    echo "<option value='".$dpoli['id_poli']."'>".$dpoli['nama_poli']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Dokter Pemeriksa</label>
                            <select name="nm_dokter" id="daf_asu_nm_dokter" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" required>
                                <option value="">-- Pilih Poli Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Cara Masuk</label>
                            <select name="cara_masuk" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;">
                                <option value="Datang Sendiri">Datang Sendiri</option>
                                <option value="Faskes Lain">Kiriman Faskes Lain</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Status Rawat</label>
                            <input type="text" name="status_rawat" class="form-control bg-light" value="Belum diperiksa" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Aksi Admin</label>
                            <select name="status_masuk" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;">
                                <option value="daftar">Proses Pendaftaran</option>
                                <option value="rawat">Proses Perawatan Pasien</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Status Bayar</label>
                            <input type="text" name="status_bayar" class="form-control bg-light" value="Belum Bayar" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 mb-2 p-3" style="background-color: #f8fafc; border-radius: 10px; border: 1px dashed #94a3b8;">
                <div class="col-md-12 text-center">
                    <label style="font-size: 14px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Nomor Antrian Anda</label>
                    <div style="font-size: 42px; font-weight: 800; color: #2563eb; line-height: 1;"><?php echo $no_antrian_baru_dpa; ?></div>
                </div>
            </div>

            <div class="text-right mt-3 pt-3" style="border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px; padding: 8px 20px; font-size: 14px; font-weight: 600; margin-right: 8px; color: #64748b;">Batal</button>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border: none; border-radius: 8px; padding: 8px 32px; font-size: 14px; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5);">
                    <i class="fas fa-check-circle mr-1"></i> Daftarkan Pasien
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Data Pasien Asuransi -->
<div class="modal fade" id="tambahpasien_asuransi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_title_pas_asuransi" style="font-weight: 700; color: #0f172a;">Tambah Pasien Asuransi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <?php 
          $carikode = mysqli_query($conn, "SELECT MAX(id_asuransi) as kodeTerbesar FROM tbl_pasien_asuransi ") ;
          $datakode = mysqli_fetch_array($carikode);
          $id_asuransi= $datakode['kodeTerbesar']+1;
        ?>
        <form method="POST" id="simpan_pasien" autocomplete="off">
          <input type="hidden" name="action_type_pas_asuransi" id="action_type_pas_asuransi" value="add">
          <input type="hidden" name="id_asuransi" id="id_asuransi" value="<?php echo $id_asuransi; ?>">
          <input type="hidden" name="tgl_masuk" id="tgl_masuk" value="<?php echo date('Y-m-d'); ?>">
          
          <div class="row">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Pasien</label>
                <input type="text" class="form-control" id="nm_pasien" placeholder="Nama pasien" style="border-radius: 6px; font-size: 13px;" required>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">No. KTP</label>
                <input type="text" class="form-control" id="no_ktp" placeholder="16 Digit NIK" style="border-radius: 6px; font-size: 13px;" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Tempat & Tanggal Lahir</label>
                <div class="d-flex" style="gap: 10px;">
                    <div style="width: 45%;">
                        <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" placeholder="Tempat" style="border-radius: 6px; font-size: 13px; width: 100%;" required>
                    </div>
                    <div style="width: 55%;">
                        <input type="date" class="form-control" id="tlahir_pasien" style="border-radius: 6px; font-size: 13px; width: 100%;" required>
                    </div>
                </div>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Jenis Kelamin</label>
                <div class="d-flex mt-1">
                    <div class="custom-control custom-radio custom-control-inline mr-4">
                        <input type="radio" id="jk_pas1" name="jk_pas" class="custom-control-input" value="Laki-laki" checked>
                        <label class="custom-control-label" for="jk_pas1" style="font-size: 13px; color: #334155; padding-top: 2px;">Laki-laki</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="jk_pas2" name="jk_pas" class="custom-control-input" value="Perempuan">
                        <label class="custom-control-label" for="jk_pas2" style="font-size: 13px; color: #334155; padding-top: 2px;">Perempuan</label>
                    </div>
                </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 form-group">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Alamat Pasien</label>
              <input type="text" id="alamat_pas" class="form-control" placeholder="Alamat" style="border-radius: 6px; font-size: 13px;" required>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-4 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Agama</label>
                <select name="agama" id="agama" class="form-control" style="border-radius: 6px; font-size: 13px;" required>
                    <option value="">-- Pilih --</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Konghuchu">Konghuchu</option>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Pekerjaan</label>
                <select name="pekerjaan" id="pekerjaan" class="form-control" style="border-radius: 6px; font-size: 13px;">
                    <option value="">-- Pilih --</option>
                    <option value="Belum/Tidak Bekerja">Belum/Tidak Bekerja</option>
                    <option value="Mengurus Rumah Tangga">Mengurus Rumah Tangga</option>
                    <option value="Wiraswasta">Wiraswasta</option>
                    <option value="Karyawan BUMD">Karyawan BUMD</option>
                    <option value="Karyawan BUMN">Karyawan BUMN</option>
                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                    <option value="Petani/Pekebun">Petani/Pekebun</option>
                    <option value="Nelayan">Nelayan</option>
                    <option value="PNS">PNS</option>
                    <option value="Pensiunan">Pensiunan</option>
                    <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                    <option value="TNI">TNI</option>
                    <option value="POLRI">POLRI</option>
                    <option value="Guru">Guru</option>
                    <option value="Perawat">Perawat</option>
                    <option value="Bidan">Bidan</option>
                    <option value="Dokter">Dokter</option>
                    <option value="Nakes Lain">Nakes Lain</option>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Jenis Asuransi</label>
                <select name="asuransi_pas" id="asuransi_pas" class="form-control" style="border-radius: 6px; font-size: 13px;" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM cara_bayar");
                    while ($dataku = mysqli_fetch_array($query)) {
                    ?>
                    <option value="<?=$dataku['cara_bayar'];?>"><?php echo $dataku['cara_bayar'];?></option>
                    <?php } ?>
                </select>
            </div>
          </div>
          
          <div class="text-right mt-3">
              <button type="submit" id="btn_simpan_pas_asuransi" class="btn btn-primary" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="js/count.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		var maxChars = $("#no_ktp");
		var max_length = maxChars.attr('maxlength');
		if (max_length > 0) {
		    maxChars.bind('keyup', function(e){
		        length = new Number(maxChars.val().length);
		        counter = max_length-length;
		        $("#sessionNum_counter").text(counter);
		    });
		}
	});
	
</script>

<script>
	// Cetak Data - open print page in new tab with selected asuransi filter
	$("#btn_cetak_data_asuransi").click(function() {
		var asuransi = $("select[name='asuransi']").val();
		window.open('pages_cetak_surat/cetak_dataasuransi.php?asuransi=' + encodeURIComponent(asuransi), '_blank');
	});

	$(document).on("click", "button[name='tombol_hapus']", function() {
		var id = $(this).data('id');
		var nama = $(this).data('nama');
		
		Swal.fire({
            title: '',
            html: `
                <div style="text-align: left;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Data</h5>

                    </div>
                    <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                        Hapus data ${nama}? Semua transaksi terkait akan terhapus.
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <button type="button" class="custom-swal-cancel" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; margin-right: 8px;" onclick="Swal.close()">Batal</button>
                        <button type="button" class="custom-swal-confirm" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 8px 24px; font-size: 13px; font-weight: 500; cursor: pointer;" onclick="Swal.clickConfirm()">Hapus</button>
                    </div>
                </div>
            `,
            showConfirmButton: false,
            showCancelButton: false,
            showCloseButton: false,
            padding: '24px',
            width: '500px',
            customClass: 'custom-hapus-swal',
            preConfirm: () => {
                return true;
            }
          }).then((hapus) => {
          if (hapus.value) {
            $.ajax({
              type: "POST",
              url: "ajax/hapus.php?page=data_pasien_asuransi",
              data: "id="+id,
              success: function(hasil) {
                Swal.fire({
		          title: 'Berhasil',
		          text: 'Data Berhasil Dihapus',
		          type: 'success',
		          confirmButtonColor: '#3085d6',
		          confirmButtonText: 'OK'
		        }).then((ok) => {
		          if (ok.value) {
		            window.location='?page=data_pasien_asuransi';
		          }
		        })
              }
            })  
          }
        })
	    
	});
	$(document).on("click", "button[name='tombol_daftar']", function() {
		var btn = $(this);
		// Look up the patient in tbl_pasien by NIK, then populate Daftarkan modal
		var ktp = btn.data('ktp');
		var nama = btn.data('nama');
		var tpt = btn.data('tpt');
		var tgl = btn.data('tgl');
		var jk = btn.data('jk');
		var alm = btn.data('alm');
		var agm = btn.data('agm');
		var pek = btn.data('pek');
		var asu = btn.data('asu');

		$("#daf_asu_nama_pas").val(nama);
		$("#daf_asu_tpt_lahir").val(tpt);
		$("#daf_asu_tgl_lahir").val(tgl);
		$("#daf_asu_jk_pas").val(jk);
		$("#daf_asu_alm_pas").val(alm);
		$("#daf_asu_agama").val(agm);
		$("#daf_asu_pekerjaan").val(pek);
		// Try to pre-select cara bayar from patient's asuransi
		$("#daf_asu_cara_bayar").val(asu);

		// Try to find Nomor RM from tbl_pasien by NIK
		$.ajax({
			type: "POST",
			url: "ajax/get_pasien_by_ktp.php",
			data: {no_ktp: ktp},
			success: function(res) {
				try {
					var d = JSON.parse(res);
					$("#daf_asu_nomor_rm").val(d.nomor_rm || '');
					$("#daf_asu_id_pas").val(d.id_pas || '');
					$("#daf_asu_nik").val(d.nik || ktp);
					$("#daf_asu_no_hp").val(d.no_hp || '');
				} catch(e) {
					$("#daf_asu_nomor_rm").val('');
					$("#daf_asu_nik").val(ktp);
				}
			}
		});

		$("#modal_daftarkan_pas_asuransi").modal("show");
	});


	// Daftarkan Pasien Asuransi form submission
	$("#form_daftarkan_asuransi").submit(function(e) {
		e.preventDefault();
		var dataString = $(this).serialize();
		$.ajax({
			type: "POST",
			url: "ajax/daftar_pasien.php",
			data: dataString,
			success: function(hasil) {
				if (hasil.trim() === "berhasil") {
					$("#modal_daftarkan_pas_asuransi").modal('hide');
					Swal.fire({
						title: 'Berhasil!',
						text: 'Pasien Berhasil Didaftarkan',
						type: 'success',
						confirmButtonColor: '#3085d6',
						confirmButtonText: 'OK'
					}).then((ok) => {
						if (ok.value) {
							window.location = '?page=data_pasien_asuransi';
						}
					});
				} else {
					Swal.fire('Gagal', 'Gagal mendaftarkan pasien', 'error');
				}
			}
		});
	});

    // Dynamic dropdown Poli -> Dokter
    $("#daf_asu_id_poli").change(function(){
        var id_poli = $(this).val();
        if(id_poli != "") {
            $.ajax({
                type: "GET",
                url: "ajax/get_dokter_by_poli.php",
                data: {id_poli: id_poli},
                success: function(html) {
                    $("#daf_asu_nm_dokter").html(html);
                    $("#daf_asu_nm_dokter").css({"border": "2px solid #3b82f6", "background-color": "#eff6ff", "color": "#1e3a8a", "font-weight": "600"});
                }
            });
        } else {
            $("#daf_asu_nm_dokter").html("<option value=''>-- Pilih Poli Terlebih Dahulu --</option>");
            $("#daf_asu_nm_dokter").css({"border": "1px solid #cbd5e1", "background-color": "#fff", "color": "#495057", "font-weight": "400"});
        }
    });

	// Tambah Jenis Asuransi form submission
	$("#form_tambah_jenis_asuransi").submit(function(e) {
		e.preventDefault();
		var cara_bayar = $("#cara_bayar_new").val();
		var asuransi = $("#asuransi_new").val();
		var alamat = $("#alamat_new").val();
		var no_hp = $("#no_hp_new").val();
		var id_carabayar = $("#id_carabayar_new").val();
		$.ajax({
			type: "POST",
			url: "ajax/simpan_carabayar.php",
			data: {id_carabayar: id_carabayar, cara_bayar: cara_bayar, asuransi: asuransi, alamat: alamat, no_hp: no_hp, status: 'Aktif'},
			success: function(hasil) {
				if(hasil.trim() === "berhasil") {
					$("#modal_tambah_jenis_asuransi").modal('hide');
					Swal.fire({
						title: 'Berhasil!',
						text: 'Jenis Asuransi berhasil ditambahkan',
						type: 'success',
						confirmButtonColor: '#3085d6',
						confirmButtonText: 'OK'
					}).then((ok) => {
						if (ok.value) { window.location = '?page=data_pasien_asuransi'; }
					});
				} else {
					Swal.fire('Gagal', 'Data gagal disimpan', 'error');
				}
			}
		});
	});

	$("button[data-target='#tambahpasien_asuransi']").click(function(){
		$("#simpan_pasien")[0].reset();
		$("#action_type_pas_asuransi").val("add");
		$("#modal_title_pas_asuransi").text("Tambah Pasien Asuransi");
		$("#btn_simpan_pas_asuransi").text("Tambah");
		$("#id_asuransi").val('<?php echo $id_asuransi; ?>');
	});

	$(document).on("click", "button[name='tombol_edit']", function() {
		var btn = $(this);
		$("#simpan_pasien")[0].reset();
		$("#action_type_pas_asuransi").val("edit");
		$("#modal_title_pas_asuransi").text("Edit Pasien Asuransi");
		$("#btn_simpan_pas_asuransi").text("Simpan Perubahan");

		$("#id_asuransi").val(btn.data('id'));
		$("#nm_pasien").val(btn.data('nama'));
		$("#no_ktp").val(btn.data('ktp'));
		$("#tempat_lahir").val(btn.data('tpt'));
		$("#tlahir_pasien").val(btn.data('tgl'));
		$("#alamat_pas").val(btn.data('alm'));
		$("#agama").val(btn.data('agm'));
		$("#pekerjaan").val(btn.data('pek'));
		$("#asuransi_pas").val(btn.data('asu'));

		if(btn.data('jk') == "Perempuan") {
			$("#jk_pas2").prop("checked", true);
		} else {
			$("#jk_pas1").prop("checked", true);
		}

		$("#tambahpasien_asuransi").modal("show");
	});

		function reset_form() {
		$("#nm_pasien").val("");
		$("#no_ktp").val("");
		$("#tempat_lahir").val("");
		$("#tlahir_pasien").val("");
		$("#alamat_pas").val("");

	}

	$("#btn_reset").click(function() {
		reset_form();
		document.getElementById("nm_pasien").focus();
	});

	$("#simpan_pasien").on("submit", function(event) {
		event.preventDefault();
		var kode = $("#id_asuransi").val();
		var tgl_masuk = $("#tgl_masuk").val();
		var nm_pasien = $("#nm_pasien").val();
		var no_ktp = $("#no_ktp").val();
		var tempat_lahir = $("#tempat_lahir").val();
		var tgl_lahir = $("#tlahir_pasien").val();
		var alamat_pas = $("#alamat_pas").val();
		var agama = $("#agama").val();
		var asuransi_pas = $("#asuransi_pas").val();
		var pekerjaan = $("#pekerjaan").val();
		var jk_pas = document.querySelector('input[name="jk_pas"]:checked').value;

		
		// alert(nama+"/"+posisi+"/"+jk+"/"+tgl_lahir+"/"+alamat+"/"+username+"/"+password);
		if(nm_pasien=="") {
			document.getElementById("nm_pasien").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi nama pasien yang tergabung dalam asuransi',
			  'warning'
			)
		} else if (no_ktp=="") {
			document.getElementById("no_ktp").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi nomor KTP',
			  'warning'
			)
		} else if (tempat_lahir=="") {
			document.getElementById("tempat_lahir").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi tempat lahir',
			  'warning'
			)
		} else if (alamat_pas=="") {
			document.getElementById("alamat_pas").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi alamat lengkap',
			  'warning'
			)
		} else if (agama=="") {
			document.getElementById("agama").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi agama lengkap',
			  'warning'
			)
		} else if (asuransi_pas=="") {
			document.getElementById("asuransi_pas").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'Silahkan isi jenis asuransi yang dipilih',
			  'warning'
			)
		} else {
			var action_type = $("#action_type_pas_asuransi").val();
			var ajax_url = (action_type === "edit") ? "ajax/edit_pasien_asuransi.php" : "ajax/simpan_pasien_asuransi.php";

			$.ajax({
				type: "POST",
				url: ajax_url,
				data: "id_asuransi="+kode+"&kode="+kode+"&nm_pasien="+nm_pasien+"&no_ktp="+no_ktp+"&tempat_lahir="+tempat_lahir+"&tgl_lahir="+tgl_lahir+"&tanggal_lahir="+tgl_lahir+"&alamat_pas="+alamat_pas+"&tgl_masuk="+tgl_masuk+"&agama="+agama+"&pekerjaan="+pekerjaan+"&asuransi_pas="+asuransi_pas+"&jk_pas="+jk_pas,
				success: function(hasil) {
					if(hasil=="berhasil") {
						Swal.fire({
				          title: 'Berhasil',
				          text: 'Data Berhasil Disimpan',
				          type: 'success',
				          confirmButtonColor: '#3085d6',
				          confirmButtonText: 'OK'
				        }).then((ok) => {
				          if (ok.value) {
				           window.location='?page=data_pasien_asuransi' ;
				          }
				        })
					} else if(hasil=="gagal") {
						Swal.fire(
						  'Gagal',
						  'Data Gagal Disimpan',
						  'error'
						)
					}
				}
			});
		}
	});
</script>
<script type="text/javascript">
    setTimeout(function () {
        // Closing the alert
        $('#alert').alert('close');
    }, 4000);
</script>
<script>
	$(document).ready(function(){
			$("#upload").on("submit", function(event){  
		  	event.preventDefault();
		    var file = $("#file").val();

		    if(file=="") {
		      document.getElementById("file").focus();
		      Swal.fire(
		        'Data Belum Lengkap',
		        'Maaf, tolong pilih file',
		        'warning'
		      )		    
		    } else {
			    Swal.fire({
			    	title: 'Import data pasien asuransi!!',
              text: 'Apakah anda telah mengisi data dengan benar ?',
              type: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Ya'
			    }).then((ok) => {
			    	if (ok.value) {
			    	$.ajax({
			    		url:"pages/import_data_asuransi/proses.php",  
	            method:"POST",  
	            data:new FormData(this),  
	            contentType:false,  
	            processData:false,
	            beforeSend:function(){
	               $('#importpasien_asuransi').hide();
	            },
	            success:function(berhasil){
								Swal.fire({
						    	title: 'Proses simpan data !',
					        html: 'Mohon tunggu ...',
					        allowOutsideClick: false,
					        timer: 4000,
					        onOpen: () => {
				            Swal.showLoading()
				        },
					    }).then((ok) => {
								window.location='?page=data_pasien_asuransi&berhasil='+berhasil;
							})
	           },  
			    	})
			    }
			    })
				}
			})
		});

    $(document).ready(function() {
        var table = $("#tabel_pasien_asuransi").DataTable({
            "pageLength": 10,
            "ordering": false,
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                var cur = pageInfo.page + 1;
                var tot = pageInfo.pages || 1;
                $('#dpaPageInfo').text('Page ' + cur + ' of ' + tot);
                $('#dpaBtnPrev, #dpaBtnFirst').prop('disabled', pageInfo.page === 0);
                $('#dpaBtnNext, #dpaBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
            },
            "initComplete": function(settings, json) {
                $('#dpaLength').val(this.api().page.len());
            }
        });

        $('#dpaSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dpaLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#dpaBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dpaBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dpaBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dpaBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file_import_asuransi');
        const btnTrigger = document.getElementById('btn_trigger_file_asuransi');
        const btnReset = document.getElementById('btn_reset_file_asuransi');
        const stateChoose = document.getElementById('state_choose_asuransi');
        const stateSuccess = document.getElementById('state_success_asuransi');
        const btnSubmit = document.getElementById('btn_submit_import_asuransi');
        const dropArea = document.getElementById('drop_area_asuransi');

        if(btnTrigger && fileInput) {
            btnTrigger.addEventListener('click', function() {
                fileInput.click();
            });
        }

        if(fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    stateChoose.style.display = 'none';
                    stateSuccess.style.display = 'block';
                    dropArea.style.borderStyle = 'solid';
                    dropArea.style.borderColor = '#0ea5e9';
                    dropArea.style.backgroundColor = '#ffffff';
                    
                    btnSubmit.disabled = false;
                    btnSubmit.style.backgroundColor = '#0ea5e9';
                    btnSubmit.style.cursor = 'pointer';
                }
            });
        }

        if(btnReset && fileInput) {
            btnReset.addEventListener('click', function() {
                fileInput.value = '';
                stateSuccess.style.display = 'none';
                stateChoose.style.display = 'block';
                dropArea.style.borderStyle = 'dashed';
                dropArea.style.borderColor = '#e5e7eb';
                dropArea.style.backgroundColor = '#f9fafb';
                
                btnSubmit.disabled = true;
                btnSubmit.style.backgroundColor = '#71717a';
                btnSubmit.style.cursor = 'not-allowed';
            });
        }
    });
</script>