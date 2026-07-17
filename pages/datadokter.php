<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dd-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }

    .dd-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 16px; }
    .dd-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dd-length-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; min-width: 72px; cursor: pointer; outline: none;
    }
    .dd-search-wrap { position: relative; width: 280px; }
    .dd-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; outline: none;
    }
    .dd-search-input::placeholder { color: #94a3b8; }
    .dd-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dd-btn-tambah {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; 
        text-decoration: none;
    }
    .dd-btn-tambah:hover { background: #0069d9; color: #ffffff; text-decoration: none; border-color: #0062cc; }

    .dd-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:hover td { background-color: #f0f9ff !important; transition: background 0.15s; }

    .dd-action-btn {
        width: 32px; height: 32px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 2px; cursor: pointer; transition: all 0.15s; vertical-align: middle;
    }
    .dd-action-btn:hover { background: #f1f5f9; color: #0f172a; }
    .dd-action-btn.edit:hover { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
    .dd-action-btn.hapus:hover { background: #fff1f2; color: #e11d48; border-color: #fecdd3; }

    .dd-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dd-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dd-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0;
    }
    .dd-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dd-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }

    /* Modal form styles */
    .dd-modal-label { font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 5px; display: block; }
    .dd-modal .form-control {
        border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;
        padding: 8px 12px; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .dd-modal .form-control:focus { border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14,165,233,0.1); outline: none; }
    .dd-modal .modal-content { border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
    .dd-modal .modal-header { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); border-radius: 16px 16px 0 0; padding: 20px 24px; border-bottom: none; }
    .dd-modal .modal-title { color: #ffffff; font-weight: 700; font-size: 16px; }
    .dd-modal .modal-header .close { color: #ffffff; opacity: 0.8; font-size: 22px; }
    .dd-modal .modal-header .close:hover { opacity: 1; }
    .dd-modal .modal-body { padding: 24px; }
    .dd-modal .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; background: #f8fafc; border-radius: 0 0 16px 16px; }
    .dd-modal .form-section-title { font-size: 12px; font-weight: 700; color: #0ea5e9; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 2px solid #e0f2fe; }
    .dd-radio-group { display: flex; gap: 16px; align-items: center; padding: 8px 0; }
    .dd-radio-label { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #334155; cursor: pointer; font-weight: 500; }
    .dd-radio-label input { accent-color: #0ea5e9; width: 15px; height: 15px; }
    .dd-btn-save { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); border: none; border-radius: 8px; padding: 9px 28px; font-size: 14px; font-weight: 600; color: #fff; cursor: pointer; transition: all 0.2s; }
    .dd-btn-save:hover { opacity: 0.9; transform: translateY(-1px); }
    .dd-btn-cancel { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px 20px; font-size: 14px; font-weight: 500; color: #64748b; cursor: pointer; transition: all 0.15s; }
    .dd-btn-cancel:hover { background: #e2e8f0; color: #334155; }

    /* Delete confirm modal */
    .dd-hapus-modal .modal-content { border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
    .dd-hapus-modal .modal-header { border-bottom: none; padding: 24px 24px 8px; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dd-page-title">Data Dokter</div>

    <!-- Controls -->
    <div class="dd-controls-row">
        <div class="d-flex align-items-center">
            <span class="dd-length-label">Jumlah per Halaman</span>
            <select id="ddLength" class="dd-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dd-search-wrap">
            <input type="text" id="ddSearch" class="dd-search-input" placeholder="Cari Kode/Nama Dokter...">
            <i class="fas fa-search dd-search-icon"></i>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
        <button class="dd-btn-tambah" data-toggle="modal" data-target="#modal_dokter" id="btn_tambah_dokter">
            <i class="fas fa-plus"></i> Tambah Data Dokter
        </button>
    </div>

    <!-- Table -->
    <div class="dd-table-wrap table-responsive">
        <table id="tabel_dokter" class="table display">
            <thead>
                <tr>
                    <th>Kode Dokter</th>
                    <th>Nama Dokter</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>No. Handphone</th>
                    <th>SIP / NIP</th>
                    <th>Spesialisasi</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $query_tampil = "SELECT * FROM dokter";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die($conn->error);
                    $no = 1;
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                        $no++;
                ?>
                <tr style="background-color:<?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['kd_dokter']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['nm_dokter']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['jns_kelamin']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo htmlspecialchars($data['alamat']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['no_telepon']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['sip']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['spesialisasi']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right; white-space:nowrap;">
                        <button class="dd-action-btn edit" title="Edit" name="tombol_edit"
                            data-id="<?php echo $data['kd_dokter']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nm_dokter']); ?>"
                            data-jk="<?php echo htmlspecialchars($data['jns_kelamin']); ?>"
                            data-hp="<?php echo htmlspecialchars($data['no_telepon']); ?>"
                            data-tpt="<?php echo htmlspecialchars($data['tempat_lahir']); ?>"
                            data-tgl="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>"
                            data-alm="<?php echo htmlspecialchars($data['alamat']); ?>"
                            data-sip="<?php echo htmlspecialchars($data['sip']); ?>"
                            data-spes="<?php echo htmlspecialchars($data['spesialisasi']); ?>">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="dd-action-btn hapus" title="Hapus" name="tombol_hapus"
                            data-id="<?php echo $data['kd_dokter']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nm_dokter']); ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dd-pagination-row">
        <span class="dd-page-info" id="ddPageInfo">Page 1 of 1</span>
        <button class="dd-pg-btn" id="ddBtnFirst">&#171;</button>
        <button class="dd-pg-btn" id="ddBtnPrev">&#8249;</button>
        <button class="dd-pg-btn" id="ddBtnNext">&#8250;</button>
        <button class="dd-pg-btn" id="ddBtnLast">&#187;</button>
    </div>
</div>

<?php
// Generate kode dokter baru
$carikode = mysqli_query($conn, "SELECT MAX(kd_dokter) as kodeTerbesar FROM dokter");
$datakode = mysqli_fetch_array($carikode);
$urutan = (int) substr($datakode['kodeTerbesar'], 3, 3);
$kd_dokter_baru = "DOK" . sprintf("%03s", $urutan + 1);
?>

<!-- Modal Tambah / Edit Data Dokter -->
<div class="modal fade" id="modal_dokter" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_dokter_title" style="font-weight: 700; color: #0f172a;">Tambah Data Dokter</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form_dokter" autocomplete="off">
          <input type="hidden" id="action_dokter" value="add">
          <input type="hidden" id="kd_dokter_hidden" value="">
          <input type="hidden" id="tgl_input" value="<?php echo date('Y-m-d'); ?>">

          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Kode Dokter</label>
              <input type="text" class="form-control" id="kd_dokter_display" value="<?php echo $kd_dokter_baru; ?>" placeholder="Kode dokter" readonly style="background:#f8fafc; font-weight:600; color:#0ea5e9; border-radius: 6px; font-size: 13px; padding: 10px 14px;">
            </div>
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Dokter <span style="color:#e11d48;">*</span></label>
              <input type="text" class="form-control" id="nm_dokter" placeholder="Masukkan nama dokter"  required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">No. Handphone <span style="color:#e11d48;">*</span></label>
              <input type="text" class="form-control" id="no_hp" placeholder="Masukkan No. Handphone" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
            </div>
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Jenis Kelamin</label>
              <div class="d-flex mt-1">
                <div class="custom-control custom-radio custom-control-inline mr-4">
                  <input type="radio" id="jk_dok1" name="jk_dok" class="custom-control-input" value="Laki-laki" checked>
                  <label class="custom-control-label" for="jk_dok1" style="font-size: 13px; color: #334155; padding-top: 2px;">Laki-Laki</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="jk_dok2" name="jk_dok" class="custom-control-input" value="Perempuan">
                  <label class="custom-control-label" for="jk_dok2" style="font-size: 13px; color: #334155; padding-top: 2px;">Perempuan</label>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Tempat Tanggal Lahir</label>
              <div class="row" style="margin-left: -5px; margin-right: -5px;">
                <div class="col-md-6" style="padding: 0 5px;">
                  <input type="text" class="form-control" id="tempat_lahir" placeholder="Tempat Lahir" >
                </div>
                <div class="col-md-6" style="padding: 0 5px;">
                  <input type="date" class="form-control" id="tlahir_dokter" placeholder="Pilih Tanggal" >
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Alamat Pasien</label>
              <input type="text" class="form-control" id="alamat" placeholder="Masukkan alamat pasien" >
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Spesialis <span style="color:#e11d48;">*</span></label>
              <input type="text" class="form-control" id="spesialisasi" placeholder="Masukkan spesialisasi"  required>
            </div>
            <div class="col-md-6 form-group mb-3">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">SIP / NIP <span style="color:#e11d48;">*</span></label>
              <input type="text" class="form-control" id="sip" placeholder="Masukkan SIP / NIP dokter"  required>
            </div>
          </div>
          
          <div class="text-right mt-3">
              <button type="submit" class="btn btn-primary" id="btn_simpan_dokter" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;"><span id="btn_save_label">Tambah</span></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_dokter" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Dokter</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <p style="font-size:14px; color:#475569; margin:0;"> Anda yakin ingin menghapus dokter <strong id="hapus_nama_dokter" style="color:#0f172a;"></strong>? <span style="color:#94a3b8; font-size:13px;">Tindakan ini tidak dapat dibatalkan.</span> </p>
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus_dokter" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<script>
$(document).ready(function() {
    // DataTable init
    var table = $("#tabel_dokter").DataTable({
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
            $('#ddPageInfo').text('Page ' + cur + ' of ' + tot);
            $('#ddBtnPrev, #ddBtnFirst').prop('disabled', pageInfo.page === 0);
            $('#ddBtnNext, #ddBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
        },
        "initComplete": function(settings, json) {
            $('#ddLength').val(this.api().page.len());
        }
    });
    $('#ddSearch').on('keyup', function() { table.search(this.value).draw(); });
    $('#ddLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
    $('#ddBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
    $('#ddBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
    $('#ddBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
    $('#ddBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });

    // Open Tambah modal
    $("#btn_tambah_dokter").click(function() {
        $("#form_dokter")[0].reset();
        $("#action_dokter").val("add");
        $("#modal_dokter_title").html('Tambah Data Dokter');
        $("#btn_save_label").text("Tambah");
        $("#kd_dokter_display").val("<?php echo $kd_dokter_baru; ?>").css("color", "");
        $("#kd_dokter_hidden").val("<?php echo $kd_dokter_baru; ?>");
        $("#jk_dok1").prop("checked", true);
    });

    // Open Edit modal
    $("button[name='tombol_edit']").click(function() {
        var btn = $(this);
        $("#form_dokter")[0].reset();
        $("#action_dokter").val("edit");
        $("#modal_dokter_title").html('Edit Data Dokter');
        $("#btn_save_label").text("Simpan Perubahan");

        var id = btn.data('id');
        $("#kd_dokter_display").val(id).css("color", "");
        $("#kd_dokter_hidden").val(id);
        $("#nm_dokter").val(btn.data('nama'));
        $("#no_hp").val(btn.data('hp'));
        $("#tempat_lahir").val(btn.data('tpt'));
        $("#tlahir_dokter").val(btn.data('tgl'));
        $("#alamat").val(btn.data('alm'));
        $("#sip").val(btn.data('sip'));
        $("#spesialisasi").val(btn.data('spes'));

        if (btn.data('jk') === "Perempuan") {
            $("#jk_dok2").prop("checked", true);
        } else {
            $("#jk_dok1").prop("checked", true);
        }
        $("#modal_dokter").modal("show");
    });

    // Save (Tambah / Edit)
    $("#form_dokter").submit(function(e) {
        e.preventDefault();
        var action   = $("#action_dokter").val();
        var kode     = $("#kd_dokter_hidden").val();
        var nm_dokter  = $("#nm_dokter").val().trim();
        var no_hp      = $("#no_hp").val().trim();
        var tempat_lahir = $("#tempat_lahir").val().trim();
        var tgl_lahir  = $("#tlahir_dokter").val();
        var alamat     = $("#alamat").val().trim();
        var spesialisasi = $("#spesialisasi").val().trim();
        var sip        = $("#sip").val().trim();
        var tgl_input  = $("#tgl_input").val();
        var jk = $("input[name='jk_dok']:checked").val();

        var url = (action === "edit") ? "ajax/edit_dokter.php" : "ajax/simpan_dokter.php";
        var postData;
        if (action === "edit") {
            postData = { kd_dokter: kode, nm_dokter: nm_dokter, jk: jk, no_hp: no_hp, tempat_lahir: tempat_lahir, tanggal_lahir: tgl_lahir, alamat: alamat, spesialisasi: spesialisasi, sip: sip };
        } else {
            postData = "nm_dokter="+nm_dokter+"&kode="+kode+"&jk="+jk+"&tempat_lahir="+tempat_lahir+"&tgl_lahir="+tgl_lahir+"&alamat="+alamat+"&no_hp="+no_hp+"&spesialisasi="+spesialisasi+"&sip="+sip+"&tgl_input="+tgl_input;
        }

        $.ajax({
            type: "POST", url: url, data: postData,
            success: function(hasil) {
                if (hasil.trim() === "berhasil") {
                    $("#modal_dokter").modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: (action === "edit") ? 'Data dokter berhasil diubah' : 'Data dokter berhasil disimpan',
                        type: 'success',
                        confirmButtonColor: '#0ea5e9',
                        confirmButtonText: 'OK'
                    }).then(function(ok) {
                        if (ok.value) window.location = '?page=datadokter';
                    });
                } else {
                    Swal.fire('Gagal', 'Data gagal disimpan', 'error');
                }
            }
        });
    });

    // Open Hapus modal
    var deleteKdDokter = "";
    $("button[name='tombol_hapus']").click(function() {
        deleteKdDokter = $(this).data('id');
        $("#hapus_nama_dokter").text($(this).data('nama'));
        $("#modal_hapus_dokter").modal('show');
    });

    // Confirm Hapus
    $("#btn_konfirmasi_hapus_dokter").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=dokter",
            data: "id=" + deleteKdDokter,
            success: function(hasil) {
                $("#modal_hapus_dokter").modal('hide');
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data dokter berhasil dihapus',
                    type: 'success',
                    confirmButtonColor: '#0ea5e9',
                    confirmButtonText: 'OK'
                }).then(function(ok) {
                    if (ok.value) window.location = '?page=datadokter';
                });
            }
        });
    });
});
</script>
