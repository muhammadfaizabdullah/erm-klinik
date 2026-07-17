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

    .dp-tambah-row { display: flex; justify-content: flex-end; margin-bottom: 12px; }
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

    .dp-action-btn {
        width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s;
        vertical-align: middle; text-decoration: none;
    }
    .dp-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }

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
    <div class="dp-page-title">Data Pegawai</div>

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
            <input type="text" id="dpSearch" class="dp-search-input" placeholder="Cari Kode lab, Nama lab">
            <i class="fas fa-search dp-search-icon"></i>
        </div>
    </div>

    <!-- Tambah Button -->
    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Pendaftaran') { ?>
    <div class="dp-tambah-row">
        <button class="dp-btn-tambah" data-toggle="modal" data-target="#modal_tambah_pegawai">
            + Tambah Data
        </button>
    </div>
    <?php } ?>

    <!-- Table -->
    <div class="dp-table-wrap table-responsive">
        <table id="tabel_pegawai" class="table display">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>ID</th>
                    <th>Nama Pegawai</th>
                    <th>Posisi</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>No. Handphone</th>
                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Pendaftaran') { ?>
                    <th style="width:100px; text-align:right;">Aksi</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_pegawai";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color: <?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['id_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['nama_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['pos_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['alamat_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['jk_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['lhr_peg']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['hp_peg']); ?></td>
                    <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Pendaftaran' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2') { ?>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right; white-space:nowrap;">
                        <button class="dp-action-btn btn-edit-pegawai" title="Edit" 
                            data-id="<?php echo $data['id_peg']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nama_peg']); ?>"
                            data-posisi="<?php echo htmlspecialchars($data['pos_peg']); ?>"
                            data-jk="<?php echo htmlspecialchars($data['jk_peg']); ?>"
                            data-tpt="<?php echo htmlspecialchars($data['tpt_lahir']); ?>"
                            data-lhr="<?php echo htmlspecialchars($data['lhr_peg']); ?>"
                            data-alamat="<?php echo htmlspecialchars($data['alamat_peg']); ?>"
                            data-hp="<?php echo htmlspecialchars($data['hp_peg']); ?>"
                            data-username="<?php echo htmlspecialchars($data['username']); ?>"
                            data-password="<?php echo htmlspecialchars($data['password']); ?>">
                            <i class="fas fa-pencil-alt" style="font-size: 11px;"></i>
                        </button>
                        <button class="dp-action-btn btn-hapus-pegawai" title="Hapus" data-id="<?php echo $data['id_peg']; ?>" data-nama="<?php echo addslashes($data['nama_peg']); ?>">
                            <i class="fas fa-trash" style="font-size: 11px;"></i>
                        </button>
                    </td>
                    <?php } ?>
                </tr>
                <?php } ?>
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

<script>
    var table;
    $(document).ready(function() {
        table = $('#tabel_pegawai').DataTable({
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
            }
        });

        $('#dpSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dpLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#dpBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dpBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dpBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dpBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });
    });

    // Custom Snackbar function
    function showSnackbar(message, type = 'success') {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.backgroundColor = type === 'success' ? '#16a34a' : '#ef4444';
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }
    
    // Toggle Password Visibility
    $(document).ready(function() {
        $("#toggle_pass").click(function() {
        var input = $("#ip_pass_peg");
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            $(this).find("i").removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            $(this).find("i").removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    // Tambah Pegawai (Reset Modal)
    $("button[data-target='#modal_tambah_pegawai']").click(function(){
        $("#form_pegawai")[0].reset();
        $("#modal_title_pegawai").text("Tambah Data Pegawai");
        $("#btn_simpan_pegawai").text("Tambah");
        $("#action_type_peg").val("add");
        $("#auth_fields").show(); // Show username/password for add
        $("#ip_usern_peg, #ip_pass_peg").prop('required', true);
        $("#ip_pos_peg").prop('disabled', false);
    });

    // Edit Pegawai
    $(".btn-edit-pegawai").click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var pos = $(this).data('posisi');
        var jk = $(this).data('jk');
        var tpt = $(this).data('tpt');
        var lhr = $(this).data('lhr');
        var alm = $(this).data('alamat');
        var hp = $(this).data('hp');
        var username = $(this).data('username');
        var password = $(this).data('password');

        $("#modal_title_pegawai").text("Ubah Data Pegawai");
        $("#btn_simpan_pegawai").text("Ubah & Simpan");
        $("#action_type_peg").val("edit");
        $("#ip_idpeg").val(id);
        
        $("#ip_nama_peg").val(nama);
        $("#ip_pos_peg").val(pos);
        if(jk == "Perempuan") {
            $("#jk_peg2").prop("checked", true);
        } else {
            $("#jk_peg1").prop("checked", true);
        }
        $("#ip_tpt_lahir").val(tpt);
        $("#ip_tgl_lahir").val(lhr);
        $("#ip_alm_peg").val(alm);
        $("#ip_hp_peg").val(hp);
        
        // Cek ID session (global variable from PHP)
        var current_user_id = '<?php echo $_SESSION["id_peg"]; ?>';
        if(current_user_id == id) {
            $("#auth_fields").show();
            $("#ip_usern_peg").val(username).prop('required', true);
            $("#ip_pass_peg").val(password).prop('required', true);
            $("#ip_pos_peg").prop('disabled', true);
        } else {
            $("#auth_fields").hide();
            $("#ip_usern_peg").val(username).prop('required', false);
            $("#ip_pass_peg").val(password).prop('required', false);
            $("#ip_pos_peg").prop('disabled', false);
        }

        $("#modal_tambah_pegawai").modal('show');
    });

    // Handle Form Submit
    $("#form_pegawai").submit(function(e) {
        e.preventDefault();
        var action = $("#action_type_peg").val();
        var id = $("#ip_idpeg").val();
        var nama = $("#ip_nama_peg").val();
        var posisi = $("#ip_pos_peg").val();
        var tgl_lahir = $("#ip_tgl_lahir").val();
        var tpt_lahir = $("#ip_tpt_lahir").val();
        var alamat = $("#ip_alm_peg").val();
        var no_hp = $("#ip_hp_peg").val();
        var username = $("#ip_usern_peg").val();
        var password = $("#ip_pass_peg").val();
        var jk = $("input[name='ip_jk_peg']:checked").val();
        
        if (action === "add") {
            var dataString = "nama="+nama+"&posisi="+posisi+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&alamat="+alamat+"&username="+username+"&password="+password+"&jk="+jk+"&no_hp="+no_hp;
            $.ajax({
                type: "POST",
                url: "ajax/simpan_pegawai.php",
                data: dataString,
                success: function(hasil) {
                    if (hasil.trim() === "gagal-username") {
                        showSnackbar("Username Telah Digunakan", "error");
                    } else if (hasil.trim() === "berhasil") {
                        $("#modal_tambah_pegawai").modal('hide');
                        flashSnackbar("Berhasil tambah data pegawai", "success", "?page=datapegawai");
                    } else {
                        showSnackbar("Data Gagal Disimpan", "error");
                    }
                }
            });
        } else {
            var dataString = "nama="+nama+"&posisi="+posisi+"&tgl_lahir="+tgl_lahir+"&tpt_lahir="+tpt_lahir+"&alamat="+alamat+"&username="+username+"&password="+password+"&jk="+jk+"&no_hp="+no_hp+"&id="+id;
            $.ajax({
                type: "POST",
                url: "ajax/edit_pegawai.php",
                data: dataString,
                success: function(hasil) {
                    if (hasil.trim() === "gagal-username") {
                        showSnackbar("Username Telah Digunakan", "error");
                    } else if (hasil.trim() === "berhasil") {
                        $("#modal_tambah_pegawai").modal('hide');
                        flashSnackbar("Berhasil ubah data pegawai", "success", "?page=datapegawai");
                    } else {
                        showSnackbar("Data Gagal Diubah", "error");
                    }
                }
            });
        }
    });

    // Delete flow
    var deleteIdPeg = "";
    $(".btn-hapus-pegawai").click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var current_user_id = '<?php echo $_SESSION["id_peg"]; ?>';
        
        if (id == current_user_id) {
            Swal.fire('Peringatan', 'Anda tidak bisa menghapus data Anda sendiri', 'error');
            return;
        }
        
        deleteIdPeg = id;
        $("#hapus_nama_pegawai").text(nama);
        $("#modal_hapus_pegawai").modal('show');
    });

    $("#btn_konfirmasi_hapus_peg").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=pegawai",
            data: "id="+deleteIdPeg,
            success: function(hasil) {
                $("#modal_hapus_pegawai").modal('hide');
                flashSnackbar("Berhasil hapus data pegawai", "success", "?page=datapegawai");
            }
        });
    });
    });
</script>
<script>
	$(document).ready(function() {
		if ($.fn.select2) {
			$('.select2-custom').select2({
				width: '100%',
				minimumResultsForSearch: Infinity // Sembunyikan pencarian
			});
		}
	});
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

<!-- Modal Tambah/Edit Data Pegawai -->
<div class="modal fade" id="modal_tambah_pegawai" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_title_pegawai" style="font-weight: 700; color: #0f172a;">Tambah Data Pegawai</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form_pegawai">
          <input type="hidden" id="action_type_peg" value="add">
          <input type="hidden" id="ip_idpeg" value="">
          
          <div class="row">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Pegawai</label>
                <input type="text" class="form-control" id="ip_nama_peg" placeholder="Masukkan nama pegawai"  required>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Posisi</label>
                <select class="form-control" id="ip_pos_peg" style="font-family: Arial, Helvetica, sans-serif; line-height: normal;" required>
                    <option value="">Pilih posisi pegawai</option>
                    <option value="Admin">Admin</option>
                    <option value="Manager">Manager</option>
                    <option value="Pendaftaran">Pendaftaran</option>
                    <option value="Apoteker">Apoteker</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Dokter">Dokter 1</option>
                    <option value="Dokter2">Dokter 2</option>
                </select>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Tempat & Tanggal Lahir</label>
                <div class="row" style="margin-left: -5px; margin-right: -5px;">
                    <div class="col-5" style="padding: 0 5px;">
                        <input type="text" class="form-control" id="ip_tpt_lahir" placeholder="Tempat"  required>
                    </div>
                    <div class="col-7" style="padding: 0 5px;">
                        <input type="date" class="form-control" id="ip_tgl_lahir"  required>
                    </div>
                </div>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Jenis Kelamin</label>
                <div class="d-flex mt-1">
                    <div class="custom-control custom-radio custom-control-inline mr-4">
                        <input type="radio" id="jk_peg1" name="ip_jk_peg" class="custom-control-input" value="Laki-laki" checked>
                        <label class="custom-control-label" for="jk_peg1" style="font-size: 13px; color: #334155; padding-top: 2px;">Laki-laki</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="jk_peg2" name="ip_jk_peg" class="custom-control-input" value="Perempuan">
                        <label class="custom-control-label" for="jk_peg2" style="font-size: 13px; color: #334155; padding-top: 2px;">Perempuan</label>
                    </div>
                </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">No. Handphone</label>
                <input type="number" class="form-control" id="ip_hp_peg" placeholder="Masukkan nomor handphone"  required>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Alamat</label>
                <input type="text" class="form-control" id="ip_alm_peg" placeholder="Masukkan alamat"  required>
            </div>
          </div>
          
          <div class="row" id="auth_fields">
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Username</label>
                <input type="text" class="form-control" id="ip_usern_peg" placeholder="Masukkan username"  required>
            </div>
            <div class="col-md-6 form-group">
                <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="ip_pass_peg" placeholder="Masukkan password"  required>
                    <div class="input-group-append">
                        <span class="input-group-text" id="toggle_pass" style="background: white; cursor: pointer; border-radius: 0 6px 6px 0;">
                            <i class="fas fa-eye" style="font-size: 12px; color: #64748b;"></i>
                        </span>
                    </div>
                </div>
            </div>
          </div>
          
          <div class="text-right mt-3">
              <button type="submit" class="btn btn-primary" id="btn_simpan_pegawai" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus Pegawai -->
<div class="modal fade" id="modal_hapus_pegawai" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Pegawai</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <span id="hapus_nama_pegawai" style="font-weight: 700; color: #0f172a;"></span> Pegawai akan dihapus dari daftar Data Pegawai
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus_peg" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<!-- Custom Snackbar -->
<div id="snackbar" style="visibility: hidden; min-width: 250px; background-color: #16a34a; color: #fff; text-align: left; border-radius: 8px; padding: 12px 20px; position: fixed; z-index: 9999; right: 30px; bottom: 30px; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
</div>