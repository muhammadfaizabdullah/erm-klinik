
<?php
// Generate RM for Tambah
$carikode_rm = mysqli_query($conn, "SELECT MAX(nomor_rm) as kodeTerbesar FROM tbl_pasien");
$datakode_rm = mysqli_fetch_array($carikode_rm);
if ($datakode_rm && $datakode_rm['kodeTerbesar'] != null) {
    $nomor_rm_baru = sprintf("%06s", ((int) substr($datakode_rm['kodeTerbesar'], 0, 6)) + 1);
} else {
    $nomor_rm_baru = "000001";
}

// Generate for Daftarkan
$tgl_daftar = gmdate("Y-m-d", time() + 60 * 60 * 7);
$tgl_periksa = gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7);
$tgl = substr($tgl_daftar, 0, 4) . substr($tgl_daftar, 5, 2) . substr($tgl_daftar, 8, 2);
$carikode_daf = mysqli_query($conn, "SELECT MAX(no_daftar) FROM tbl_daftarpasien WHERE tgl_daftar = '$tgl_daftar'");
$datakode_daf = mysqli_fetch_array($carikode_daf);
if($datakode_daf && $datakode_daf[0] != null) {
    $no_daftar_baru = "REG/".$tgl."/".str_pad(((int) substr($datakode_daf[0], 13)) + 1, 3, "0", STR_PAD_LEFT);
} else {
    $no_daftar_baru = "REG/".$tgl."/001";
}
require_once "nomor-antrian/koneksi.php";
$query_antri = mysqli_query($mysqli, "SELECT max(no_antrian) as nomor_terakhir FROM tbl_antrian WHERE tanggal='$tgl_daftar'");
$data_antri = mysqli_fetch_assoc($query_antri);
$no_antrian_baru = $data_antri['nomor_terakhir'] + 1;
?>
<style>
    /* Hide DataTables built-ins */
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dp-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }

    .dp-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .dp-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dp-length-select {
        appearance: none; -webkit-appearance: none;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; width: 72px; cursor: pointer; box-shadow: none; outline: none;
    }
    .dp-search-wrap { position: relative; width: 280px; }
    .dp-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none;
    }
    .dp-search-input::placeholder { color: #94a3b8; }
    .dp-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dp-tambah-row { display: flex; justify-content: flex-end; margin-bottom: 12px; gap: 10px; }
    .dp-btn-outline {
        background: #ffffff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #007bff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dp-btn-outline:hover { background: #f0f7ff; color: #007bff; text-decoration: none; }
    
    .dp-btn-tambah {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; text-decoration: none;
    }
    .dp-btn-tambah:hover { background: #0069d9; color: #ffffff; text-decoration: none; border-color: #0062cc; }

    .dp-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 20px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 20px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:nth-child(even) td { background-color: #f8fafc; }

    .dp-action-btn {
        width: 28px; height: 28px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s;
        vertical-align: middle; text-decoration: none;
    }
    .dp-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }

    .dp-btn-daftarkan {
        background: #007bff; border: 1px solid #007bff; border-radius: 50px;
        height: 28px; padding: 0 16px; font-size: 12px; font-weight: 600; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;
        text-decoration: none; margin-right: 4px;
    }
    .dp-btn-daftarkan:hover { background: #0069d9; border-color: #0062cc; color: #ffffff; }

    .dp-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dp-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dp-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0; margin-left: 0;
    }
    .dp-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dp-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dp-page-title">Data Pasien</div>

    <?php if(isset($_GET['berhasil'])){
        echo "<div class='alert alert-success' role='alert' id='alert' style='font-size:14px; border-radius:6px; margin-bottom:16px;'>
        ".$_GET['berhasil']. " Data Pasien Berhasil Di Import. </div>" ;
    } ?>

    <!-- Controls -->
    <div class="dp-controls-row">
        <div class="d-flex align-items-center">
            <span class="dp-length-label">Jumlah per Halaman</span>
            <select id="dpLength" class="dp-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dp-search-wrap">
            <input type="text" id="dpSearch" class="dp-search-input" placeholder="Cari No. RM, Nama Pasien">
            <i class="fas fa-search dp-search-icon"></i>
        </div>
    </div>

    <!-- Tambah Button -->
    <div class="dp-tambah-row">
        <button class="dp-btn-outline" data-toggle="modal" data-target="#import_pasien">
            <i class="fas fa-upload"></i> Upload Data Pasien
        </button>
        <button class="dp-btn-tambah" data-toggle="modal" data-target="#modal_tambah_pasien">
            <i class="fas fa-plus"></i> Tambah Data Pasien
        </button>    </div>

    <!-- Table -->
    <div class="dp-table-wrap table-responsive">
        <table id="tabel_datapasien" class="table display">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>No. KTP</th>
                    <th>Agama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat Tanggal Lahir</th>
                    <th>Pekerjaaan</th>
                    <th>No. Handphone</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dp-pagination-row">
        <span class="dp-page-info" id="dpPageInfo">Page 1 of 1</span>
        <button class="dp-pg-btn" id="dpBtnFirst">&#171;</button>
        <button class="dp-pg-btn" id="dpBtnPrev">&#8249;</button>

        <button class="dp-pg-btn" id="dpBtnNext">&#8250;</button>
        <button class="dp-pg-btn" id="dpBtnLast">&#187;</button>
    </div>
</div>

<!-- Modal Import data pasien -->
<div class="modal fade" id="import_pasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      
      <div class="d-flex justify-content-between align-items-center mb-1">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">Upload Data Pasien</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <p style="font-size: 13px; color: #6b7280; margin-bottom: 20px;">Unduh template untuk menambahkan data pasien sekaligus</p>
      
      <form action="" method="post" id="upload" enctype="multipart/form-data">
          <!-- Hidden file input -->
          <input type="file" id="file_import_pasien" name="file" accept=".xls" style="display: none;" required>
          
          <!-- Dashed Area -->
          <div id="drop_area_pasien" style="border: 1px dashed #e5e7eb; border-radius: 12px; padding: 30px 15px; text-align: center; background: #f9fafb; margin-bottom: 20px; position: relative; min-height: 160px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
              
              <!-- State 1: Choose File -->
              <div id="state_choose_pasien">
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 4px;">Pilih file atau drag & drop</h6>
                  <p style="font-size: 12px; color: #6b7280; margin-bottom: 20px;">Gunakan file dengan format .xls</p>
                  
                  <div class="d-flex justify-content-center" style="gap: 8px;">
                      <button type="button" class="btn" style="background: white; border: 1px solid #0ea5e9; color: #0ea5e9; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;" onclick="window.location.href='pages/import_data_pasien/download_form_import_pasien.php?file=form_import_pasien.xls';">
                          <i class="fas fa-download mr-1"></i> Unduh Template
                      </button>
                      <button type="button" class="btn" id="btn_trigger_file_pasien" style="background: #0ea5e9; color: white; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px; border: none;">
                          Upload File
                      </button>
                  </div>
              </div>
              
              <!-- State 2: Success -->
              <div id="state_success_pasien" style="display: none;">
                  <div style="width: 80px; height: 80px; background-color: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; position: relative;">
                      <i class="fas fa-cloud" style="color: white; font-size: 48px;"></i>
                      <i class="fas fa-check-circle" style="color: #0ea5e9; font-size: 20px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 3px solid #e0f2fe; border-radius: 50%; background: white;"></i>
                  </div>
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 12px;">Berhasil Upload Data</h6>
                  <button type="button" id="btn_reset_file_pasien" class="btn" style="background: white; border: 1px solid #d1d5db; color: #374151; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;">
                      Pilih File Lainnya &nbsp;<i class="fas fa-times text-muted" style="font-size: 11px;"></i>
                  </button>
              </div>

          </div>
          
          <!-- Footer -->
          <div class="d-flex justify-content-between align-items-center">
              <span style="font-size: 12px; color: #6b7280;"><i class="fas fa-info-circle mr-1"></i> Pastikan template terisi</span>
              <button type="submit" name="upload" id="btn_submit_import_pasien" class="btn" style="background: #71717a; color: white; font-weight: 500; font-size: 12px; padding: 6px 20px; border-radius: 6px; border: none; cursor: not-allowed;" disabled>
                  Tambah
              </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        var table = $("#tabel_datapasien").DataTable({
            "ajax": {
                "url" : "ajax/load_datapasien.php",
                "error": function (xhr, error, thrown) {
                    console.error("DataTables Ajax Error:", error, thrown);
                    console.error("Response:", xhr.responseText);
                    alert("Gagal mengambil data pasien: " + error);
                }
            },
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
                $('#dpPageInfo').text('Page ' + cur + ' of ' + tot);
                $('#dpBtnPrev, #dpBtnFirst').prop('disabled', pageInfo.page === 0);
                $('#dpBtnNext, #dpBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
            },
            "initComplete": function(settings, json) {
                $('#dpLength').val(this.api().page.len());
            },
            "columns" : [
                {
                    "data" : "no",
                    render: function ( data, type, row ) {
                        return row.no;
                    }
                },
                {"data" : "nomor_rm"},
                {"data": "nama_pas"},
                {"data": "nik"},
                {"data": "agama"},
                {"data" : "jk_pas"},
                {
                    "data" : "tpt_lahir",
                    render: function ( data, type, row ) {
                        return row.tpt_lahir + ', ' + row.lhr_pas + '';
                    }
                },
                {"data" : "pekerjaan"},
                {"data" : "no_hp"},
                {
                    "data" : null,
                    "render": function ( data, type, row ) {
                        var btn = "<button class=\"dp-btn-daftarkan btnRawat\" title=\"Proses rawat\">Daftarkan</button> "
                        btn += "<button class=\"dp-action-btn btnEdit\" title=\"Edit\"><i class=\"fas fa-pencil-alt\"></i></button>"
                        btn += "<button class=\"dp-action-btn btnHapus\" title=\"Hapus\"><i class=\"fas fa-trash\"></i></button>"
                        return btn;
                    },
                    "className": "text-right"
                }
            ]
        });

        $('#dpSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dpLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#dpBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dpBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dpBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dpBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });

        $('#tabel_datapasien tbody').on( 'click', '.btnHapus', function (){
            var data = table.row( $(this).parents('tr') ).data();
            deleteIdPas = data['id_pas'];
            deleteRm = data['nomor_rm'];
            $("#hapus_nama_pasien").text(data['nama_pas']);
            $("#modal_hapus_pasien").modal('show');
        });

        $('#tabel_datapasien tbody').on('click', '.btnEdit', function() {
            var data = table.row( $(this).parents('tr') ).data();
            $("#form_pasien")[0].reset();
            $("#modal_title_pasien").text("Ubah Data Pasien");
            $("#btn_simpan_pasien").text("Ubah & Simpan");
            $("#action_type_pas").val("edit");
            
            $("#ip_idpas").val(data['id_pas']);
            $("#ip_nomor_rm").val(data['nomor_rm']);
            $("#ip_nama_pas").val(data['nama_pas']);
            $("#ip_nik").val(data['nik']);
            $("#ip_tpt_lahir").val(data['tpt_lahir']);
            $("#ip_tgl_lahir").val(data['lhr_pas_raw']);
            $("#ip_pekerjaan").val(data['pekerjaan']);
            $("#ip_hp_pas").val(data['no_hp']);
            $("#ip_agama").val(data['agama']);
            $("#ip_alm_pas").val(data['alm_pas']);
            $("#ip_alergi").val(data['alergi']);
            
            if(data['jk_pas'] == "Perempuan") {
                $("#jk_pas2").prop("checked", true);
            } else {
                $("#jk_pas1").prop("checked", true);
            }
            
            $("#modal_tambah_pasien").modal('show');
        });
        
        $("button[data-target='#modal_tambah_pasien']").click(function(){
            $("#form_pasien")[0].reset();
            $("#modal_title_pasien").text("Tambah Data Pasien");
            $("#btn_simpan_pasien").text("Tambah");
            $("#action_type_pas").val("add");
            $("#ip_nomor_rm").val('<?php echo $nomor_rm_baru; ?>');
        });

        $('#tabel_datapasien tbody').on('click', '.btnRawat', function() {
            var data = table.row( $(this).parents('tr') ).data();
            $("#form_daftarkan")[0].reset();
            
            $("#daf_id_pas").val(data['id_pas']);
            $("#daf_nama_pas").val(data['nama_pas']);
            $("#daf_nomor_rm").val(data['nomor_rm']);
            $("#daf_tpt_lahir").val(data['tpt_lahir']);
            $("#daf_tgl_lahir").val(data['lhr_pas_raw']);
            $("#daf_jk_pas").val(data['jk_pas']);
            $("#daf_nik").val(data['nik']);
            $("#daf_no_hp").val(data['no_hp']);
            $("#daf_agama").val(data['agama']);
            $("#daf_pekerjaan").val(data['pekerjaan']);
            $("#daf_alm_pas").val(data['alm_pas']);
            $("#daf_alergi").val(data['alergi']);
            
            $("#modal_daftarkan_pasien").modal('show');
        });

        // Form Pasien (Tambah/Edit)
        $("#form_pasien").submit(function(e) {
            e.preventDefault();
            var action = $("#action_type_pas").val();
            var id = $("#ip_idpas").val();
            var nama_pas = $("#ip_nama_pas").val();
            var nik = $("#ip_nik").val();
            var nomor_rm = $("#ip_nomor_rm").val();
            var tpt_lahir = $("#ip_tpt_lahir").val();
            var tgl_lahir = $("#ip_tgl_lahir").val();
            var pekerjaan = $("#ip_pekerjaan").val();
            var no_hp = $("#ip_hp_pas").val();
            var agama = $("#ip_agama").val();
            var alm_pas = $("#ip_alm_pas").val();
            var alergi = $("#ip_alergi").val();
            var jk = $("input[name='ip_jk_pas']:checked").val();
            
            if (action === "add") {
                var dataString = "nama_pas="+nama_pas+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&pekerjaan="+pekerjaan+"&alm_pas="+alm_pas+"&nomor_rm="+nomor_rm+"&nik="+nik+"&no_hp="+no_hp+"&alergi="+alergi+"&agama="+agama;
                $.ajax({
                    type: "POST",
                    url: "ajax/simpan_pasien.php",
                    data: dataString,
                    success: function(hasil) {
                        if (hasil.trim() === "berhasil") {
                            $("#modal_tambah_pasien").modal('hide');
                            flashSnackbar("Berhasil tambah data pasien", "success", "?page=datapasien");
                        } else {
                            showSnackbar("Data Gagal Disimpan", "error");
                        }
                    }
                });
            } else {
                var dataString = "nama_pas="+nama_pas+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&pekerjaan="+pekerjaan+"&alm_pas="+alm_pas+"&nik="+nik+"&no_hp="+no_hp+"&alergi="+alergi+"&agama="+agama+"&id="+id;
                $.ajax({
                    type: "POST",
                    url: "ajax/edit_pasien.php",
                    data: dataString,
                    success: function(hasil) {
                        if (hasil.trim() === "berhasil") {
                            $("#modal_tambah_pasien").modal('hide');
                            flashSnackbar("Berhasil ubah data pasien", "success", "?page=datapasien");
                        } else {
                            showSnackbar("Data Gagal Diubah", "error");
                        }
                    }
                });
            }
        });

        // Hapus
        var deleteIdPas = "";
        var deleteRm = "";
        $("#btn_konfirmasi_hapus_pasien").click(function() {
            $.ajax({
                type: "POST",
                url: "ajax/hapus.php?page=pasien",
                data: {id: deleteIdPas, rm: deleteRm},
                success: function(hasil) {
                    $("#modal_hapus_pasien").modal('hide');
                    flashSnackbar("Berhasil hapus data pasien", "success", "?page=datapasien");
                }
            });
        });

        // Daftarkan
        $("#form_daftarkan").submit(function(e) {
            e.preventDefault();
            var dataString = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "ajax/daftar_pasien.php",
                data: dataString,
                success: function(hasil) {
                    if (hasil.trim() === "berhasil") {
                        showSnackbar("Pasien Berhasil Didaftarkan", "success");
                        $("#modal_daftarkan_pasien").modal('hide');
                        setTimeout(function() {
                            window.open("pages_cetak_surat/cetak_antrian.php?no_daftar=" + $("#daf_no_daftar").val());
                            window.location='?page=pendaftaran';
                        }, 500);
                    } else {
                        showSnackbar("Data Gagal Disimpan", "error");
                    }
                }
            });
        });

        // Dynamic dropdown Poli -> Dokter
        $("#daf_id_poli").change(function(){
            var id_poli = $(this).val();
            if(id_poli != "") {
                $.ajax({
                    type: "GET",
                    url: "ajax/get_dokter_by_poli.php",
                    data: {id_poli: id_poli},
                    success: function(html) {
                        $("#daf_nm_dokter").html(html);
                        $("#daf_nm_dokter").css({"border": "2px solid #3b82f6", "background-color": "#eff6ff", "color": "#1e3a8a", "font-weight": "600"});
                    }
                });
            } else {
                $("#daf_nm_dokter").html("<option value=''>-- Pilih Poli Terlebih Dahulu --</option>");
                $("#daf_nm_dokter").css({"border": "1px solid #cbd5e1", "background-color": "#fff", "color": "#495057", "font-weight": "400"});
            }
        });

        $("#upload").on("submit", function(event){  
            event.preventDefault();
            var file = $("#file").val();

            if(file=="") {
                document.getElementById("file").focus();
                Swal.fire('Data Belum Lengkap', 'Maaf, tolong pilih file', 'warning')          
            } else {
                Swal.fire({
                    title: 'Import data pasien !!',
                    text: 'Apakah anda telah mengisi data dengan benar ?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya'
                }).then((ok) => {
                    if (ok.value) {
                        $.ajax({
                            url:"pages/import_data_pasien/proses.php",  
                            method:"POST",  
                            data:new FormData(this),  
                            contentType:false,  
                            processData:false,
                            beforeSend:function(){
                                $('#import_pasien').hide();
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
                                    window.location='?page=datapasien&berhasil='+berhasil;
                                })
                            },  
                        })
                    }
                })
            }
        })
    });

    setTimeout(function () {
        $('#alert').fadeOut();
    }, 4000);
    
    function showSnackbar(message, type = 'success') {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.backgroundColor = type === 'success' ? '#16a34a' : '#ef4444';
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }
</script>

<style>
@keyframes fadein {
  from {bottom: 0; opacity: 0;}
  to {bottom: 30px; opacity: 1;}
}
@keyframes fadeout {
  from {bottom: 30px; opacity: 1;}
  to {bottom: 0; opacity: 0;}
}
</style>

?>

<!-- Modal Tambah/Edit Data Pasien -->
<div class="modal fade" id="modal_tambah_pasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_title_pasien" style="font-weight: 700; color: #0f172a;">Tambah Data Pasien</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form_pasien" novalidate autocomplete="off">
          <input type="hidden" id="action_type_pas" value="add">
          <input type="hidden" id="ip_idpas" value="">
          
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
                  <input type="text" class="form-control" id="ip_nama_pas" placeholder="Masukkan nama pasien" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;" required>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
                  <input type="text" class="form-control" id="ip_nik" placeholder="Masukkan 16 digit NIK" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nomor RM</label>
                  <input type="text" class="form-control" id="ip_nomor_rm" readonly style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto; background-color: #f8fafc; cursor: not-allowed;" required>
              </div>
          </div>

          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
                  <input type="text" class="form-control" id="ip_tpt_lahir" placeholder="Tempat Lahir" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
                  <input type="date" class="form-control" id="ip_tgl_lahir" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
                  <input type="text" class="form-control" id="ip_hp_pas" placeholder="Masukkan no.handphone" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
                  <div class="d-flex align-items-center mt-1">
                      <div class="custom-control custom-radio mr-4">
                          <input type="radio" id="jk_pas1" name="ip_jk_pas" class="custom-control-input" value="Laki-laki" checked>
                          <label class="custom-control-label" for="jk_pas1" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
                      </div>
                      <div class="custom-control custom-radio">
                          <input type="radio" id="jk_pas2" name="ip_jk_pas" class="custom-control-input" value="Perempuan">
                          <label class="custom-control-label" for="jk_pas2" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
                      </div>
                  </div>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
                  <select class="form-control custom-select" id="ip_agama" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">Pilih agama pasien</option>
                      <option value="Islam">Islam</option>
                      <option value="Kristen">Kristen</option>
                      <option value="Katolik">Katolik</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Budha">Budha</option>
                      <option value="Konghuchu">Konghuchu</option>
                  </select>
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
                  <select class="form-control custom-select" id="ip_pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">Pilih pekerjaan pasien</option>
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
                      <option value="Lainnya">Lainnya</option>
                  </select>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
                  <input type="text" class="form-control" id="ip_alm_pas" placeholder="Masukkan alamat pasien" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-3">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat (Opsional)</label>
                  <input type="text" class="form-control" id="ip_alergi" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="text-right mt-1">
              <button type="submit" class="btn btn-primary" id="btn_simpan_pasien" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Simpan Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Daftarkan Pasien -->
<div class="modal fade" id="modal_daftarkan_pasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header" style="background: #ffffff; padding: 20px 24px; border-bottom: 1px solid #e2e8f0;">
        <h5 class="modal-title" style="font-weight: 700; color: #000000; display: flex; align-items: center;">
             Pendaftaran Pasien
        </h5>
        <div style="text-align: right; margin-right: 20px; font-size: 13px; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; padding: 5px 12px; border-radius: 6px;">
            <div style="margin-bottom: 2px;">No Daftar: <b style="color: #000000;"><?php echo $no_daftar_baru; ?></b></div>
            <div>Tanggal: <b style="color: #000000;"><?php echo date('d-m-Y'); ?></b></div>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; color: #000000; opacity: 1;">
          <span aria-hidden="true" style="font-weight: 300; font-size: 28px;">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 24px;">
        <form id="form_daftarkan">
            <input type="hidden" name="id_pas" id="daf_id_pas">
            <input type="hidden" name="no_daftar" id="daf_no_daftar" value="<?php echo $no_daftar_baru; ?>">
            <input type="hidden" name="tgl_daftar" value="<?php echo $tgl_daftar; ?>">
            <input type="hidden" name="tgl_periksa" value="<?php echo $tgl_periksa; ?>">
            <input type="hidden" name="nomor_antri" value="<?php echo $no_antrian_baru; ?>">
            <input type="hidden" name="status_obat" value="Belum dilayani">
            <input type="hidden" name="tpt_lahir" id="daf_tpt_lahir">
            <input type="hidden" name="tgl_lahir" id="daf_tgl_lahir">
            <input type="hidden" name="jk" id="daf_jk_pas">
            <input type="hidden" name="nik" id="daf_nik">
            <input type="hidden" name="no_hp" id="daf_no_hp">
            <input type="hidden" name="agama" id="daf_agama">
            <input type="hidden" name="pekerjaan" id="daf_pekerjaan">
            <input type="hidden" name="alm_pas" id="daf_alm_pas">
            
            <div class="row">
                <div class="col-md-6 border-right">
                    <h6 style="color: #000000; font-weight: 700; margin-bottom: 16px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Data Pasien</h6>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Nama Pasien</label>
                        <input type="text" class="form-control bg-light" name="nama_pas" id="daf_nama_pas" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Nomor RM</label>
                        <input type="text" class="form-control bg-light" name="nomor_rm" id="daf_nomor_rm" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size: 13px; font-weight: 600; color: #475569;">Alergi Obat</label>
                        <textarea class="form-control" name="alergi" id="daf_alergi" rows="2" style="border-radius: 8px; font-size: 13px; border: 1px solid #93c5fd; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);"></textarea>
                    </div>
                </div>
                
                <div class="col-md-6 pl-4">
                    <h6 style="color: #000000; font-weight: 700; margin-bottom: 16px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Data Pendaftaran</h6>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Cara Bayar</label>
                            <select name="asuransi_pas" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #93c5fd;" required>
                                <option value="">-- Pilih --</option>
                                <?php
                                $query = mysqli_query($conn, "SELECT * FROM cara_bayar");
                                while ($dataku = mysqli_fetch_array($query)) {
                                    echo "<option value='".$dataku['cara_bayar']."'>".$dataku['cara_bayar']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-size: 13px; font-weight: 600; color: #475569;">Pilih Poli</label>
                            <select name="id_poli" id="daf_id_poli" class="form-control" style="border-radius: 8px; font-size: 13px; border: 2px solid #3b82f6; background-color: #eff6ff; color: #1e3a8a; font-weight: 600;" required>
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
                            <select name="nm_dokter" id="daf_nm_dokter" class="form-control" style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;" required>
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
                    <div style="font-size: 42px; font-weight: 800; color: #2563eb; line-height: 1; text-shadow: 1px 1px 0px rgba(37, 99, 235, 0.2);"><?php echo number_format($no_antrian_baru, 0, '', '.'); ?></div>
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

<!-- Modal Hapus Pasien -->
<div class="modal fade" id="modal_hapus_pasien" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Pasien</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <span id="hapus_nama_pasien" style="font-weight: 700; color: #0f172a;"></span> Semua rekam medis yang terhubung dengan pasien ini akan ikut terhapus. Yakin hapus?
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus_pasien" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<!-- Custom Snackbar -->
<div id="snackbar" style="visibility: hidden; min-width: 250px; background-color: #16a34a; color: #fff; text-align: left; border-radius: 8px; padding: 12px 20px; position: fixed; z-index: 9999; right: 30px; bottom: 30px; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file_import_pasien');
        const btnTrigger = document.getElementById('btn_trigger_file_pasien');
        const btnReset = document.getElementById('btn_reset_file_pasien');
        const stateChoose = document.getElementById('state_choose_pasien');
        const stateSuccess = document.getElementById('state_success_pasien');
        const btnSubmit = document.getElementById('btn_submit_import_pasien');
        const dropArea = document.getElementById('drop_area_pasien');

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
