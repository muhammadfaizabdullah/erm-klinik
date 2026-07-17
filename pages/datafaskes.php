<?php
// Generate ID faskes baru
$carikode = mysqli_query($conn, "SELECT MAX(id_faskes) as kodeTerbesar FROM tbl_faskes");
$datakode = mysqli_fetch_array($carikode);
$id_faskes_baru = $datakode['kodeTerbesar'] + 1;
?>
<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dfr-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }

    .dfr-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 16px; }
    .dfr-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dfr-length-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; min-width: 72px; cursor: pointer; outline: none;
    }
    .dfr-search-wrap { position: relative; width: 280px; }
    .dfr-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; outline: none;
    }
    .dfr-search-input::placeholder { color: #94a3b8; }
    .dfr-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dfr-btn-tambah {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        transition: all 0.2s; text-decoration: none;
    }
    .dfr-btn-tambah:hover { background: #0069d9; color: #ffffff; text-decoration: none; border-color: #0062cc; }

    .dfr-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:hover td { background-color: #f0f9ff !important; transition: background 0.15s; }

    .dfr-action-btn {
        width: 32px; height: 32px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 2px; cursor: pointer; transition: all 0.15s; vertical-align: middle;
        text-decoration: none;
    }
    .dfr-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }
    .dfr-action-btn.edit:hover { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
    .dfr-action-btn.hapus:hover { background: #fff1f2; color: #e11d48; border-color: #fecdd3; }

    .dfr-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dfr-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dfr-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0;
    }
    .dfr-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dfr-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }

    /* Modal styles */
    .dfr-modal .modal-content { border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden; }
    .dfr-modal .modal-header { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); padding: 20px 24px; border-bottom: none; }
    .dfr-modal .modal-title { color: #ffffff; font-weight: 700; font-size: 16px; }
    .dfr-modal .modal-header .close { color: #ffffff; opacity: 0.8; font-size: 22px; }
    .dfr-modal .modal-header .close:hover { opacity: 1; }
    .dfr-modal .modal-body { padding: 28px 24px; }
    .dfr-modal .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; background: #f8fafc; }
    .dfr-modal-label { font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 5px; display: block; }
    .dfr-modal .form-control {
        border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;
        padding: 9px 13px; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .dfr-modal .form-control:focus { border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14,165,233,0.12); outline: none; }
    .dfr-btn-save { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); border: none; border-radius: 8px; padding: 9px 28px; font-size: 14px; font-weight: 600; color: #fff; cursor: pointer; transition: all 0.2s; }
    .dfr-btn-save:hover { opacity: 0.9; transform: translateY(-1px); }
    .dfr-btn-cancel { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px 20px; font-size: 14px; font-weight: 500; color: #64748b; cursor: pointer; transition: all 0.15s; }
    .dfr-btn-cancel:hover { background: #e2e8f0; color: #334155; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dfr-page-title">Data Faskes Rujukan</div>

    <!-- Controls -->
    <div class="dfr-controls-row">
        <div class="d-flex align-items-center">
            <span class="dfr-length-label">Jumlah per Halaman</span>
            <select id="dfrLength" class="dfr-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dfr-search-wrap">
            <input type="text" id="dfrSearch" class="dfr-search-input" placeholder="Cari Nama Faskes Rujukan...">
            <i class="fas fa-search dfr-search-icon"></i>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
        <button class="dfr-btn-tambah" id="btn_tambah_faskes">
            + Tambah Data
        </button>
    </div>

    <!-- Table -->
    <div class="dfr-table-wrap table-responsive">
        <table id="tabel_faskes" class="table display">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Faskes Rujukan</th>
                    <th>Alamat Faskes Rujukan</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_faskes ORDER BY id_faskes";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color:<?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color:<?php echo $bg; ?>;">
                        <?php echo htmlspecialchars($data['nama_faskes']); ?>
                    </td>
                    <td style="background-color:<?php echo $bg; ?>;">
                        <?php echo htmlspecialchars($data['alamat_faskes']); ?>
                    </td>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right; white-space:nowrap;">
                        <button class="dfr-action-btn edit" title="Edit" name="tombol_edit"
                            data-id="<?php echo $data['id_faskes']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nama_faskes']); ?>"
                            data-alamat="<?php echo htmlspecialchars($data['alamat_faskes']); ?>">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="dfr-action-btn hapus" title="Hapus" name="tombol_hapus"
                            data-id="<?php echo $data['id_faskes']; ?>"
                            data-nama="<?php echo htmlspecialchars($data['nama_faskes']); ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dfr-pagination-row">
        <span class="dfr-page-info" id="dfrPageInfo">Page 1 of 1</span>
        <button class="dfr-pg-btn" id="dfrBtnFirst">&#171;</button>
        <button class="dfr-pg-btn" id="dfrBtnPrev">&#8249;</button>
        <button class="dfr-pg-btn" id="dfrBtnNext">&#8250;</button>
        <button class="dfr-pg-btn" id="dfrBtnLast">&#187;</button>
    </div>
</div>

<!-- ===== Modal Tambah / Edit Faskes ===== -->
<div class="modal fade" id="modal_faskes" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:520px;" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_faskes_title" style="font-weight: 700; color: #0f172a;">Tambah Data Faskes Rujukan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <form id="form_faskes" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" id="action_faskes" value="add">
          <input type="hidden" id="id_faskes_hidden" value="<?php echo $id_faskes_baru; ?>">

          <div class="form-group mb-4">
            <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Faskes Rujukan <span style="color:#e11d48;">*</span></label>
            <input type="text" class="form-control" id="nama_faskes_input"
              placeholder="Contoh: RSUD Dr. Moewardi, Puskesmas Jebres..."  required>
          </div>

          <div class="form-group mb-2">
            <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Alamat Faskes Rujukan <span style="color:#e11d48;">*</span></label>
            <input type="text" class="form-control" id="alamat_faskes_input" placeholder="Alamat lengkap fasilitas kesehatan rujukan..." required>
          </div>
        </div>
        <div class="modal-footer" style="border-top: none; padding-top: 0;">
          <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 6px; font-size: 14px; font-weight: 500; margin-right: 8px;">Batal</button>
          <button type="submit" class="btn btn-primary" id="btn_simpan_faskes" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">
            <span id="btn_faskes_label">Simpan Data</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ===== Modal Hapus Faskes ===== -->
<div class="modal fade" id="modal_hapus_faskes" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Faskes</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <p style="font-size:14px; color:#475569; margin:0; line-height:1.6;"> Anda yakin ingin menghapus faskes rujukan: <strong id="hapus_nama_faskes" style="color:#0f172a; font-size:15px;"></strong>? <span style="color:#94a3b8; font-size:12px; margin-top:4px; display:block;">Tindakan ini tidak dapat dibatalkan.</span> </p>
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus_faskes" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<script>
$(document).ready(function() {

    // DataTable
    var table = $("#tabel_faskes").DataTable({
        "pageLength": 10,
        "ordering": false,
        "info": false,
        "lengthChange": false,
        "searching": true,
        "dom": 't',
        "drawCallback": function(settings) {
            var api = this.api();
            var pageInfo = api.page.info();
            $('#dfrPageInfo').text('Page ' + (pageInfo.page + 1) + ' of ' + (pageInfo.pages || 1));
            $('#dfrBtnPrev, #dfrBtnFirst').prop('disabled', pageInfo.page === 0);
            $('#dfrBtnNext, #dfrBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
        },
        "initComplete": function() { $('#dfrLength').val(this.api().page.len()); }
    });
    $('#dfrSearch').on('keyup', function() { table.search(this.value).draw(); });
    $('#dfrLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
    $('#dfrBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
    $('#dfrBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
    $('#dfrBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
    $('#dfrBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });

    // ---- Tambah Modal ----
    $("#btn_tambah_faskes").click(function() {
        $("#form_faskes")[0].reset();
        $("#action_faskes").val("add");
        $("#id_faskes_hidden").val("<?php echo $id_faskes_baru; ?>");
        $("#modal_faskes_title").html('Tambah Data Faskes Rujukan');
        $("#btn_faskes_label").text("Tambah");
        $("#modal_faskes").modal("show");
    });

    // ---- Edit Modal ----
    $("button[name='tombol_edit']").click(function() {
        var btn = $(this);
        $("#form_faskes")[0].reset();
        $("#action_faskes").val("edit");
        $("#id_faskes_hidden").val(btn.data('id'));
        $("#nama_faskes_input").val(btn.data('nama'));
        $("#alamat_faskes_input").val(btn.data('alamat'));
        $("#modal_faskes_title").html('Edit Data Faskes Rujukan');
        $("#btn_faskes_label").text("Simpan Perubahan");
        $("#modal_faskes").modal("show");
    });

    // ---- Save (Tambah / Edit) ----
    $("#form_faskes").submit(function(e) {
        e.preventDefault();
        var action      = $("#action_faskes").val();
        var id_faskes   = $("#id_faskes_hidden").val();
        var nama_faskes = $("#nama_faskes_input").val().trim();
        var alamat_faskes = $("#alamat_faskes_input").val().trim();

        var url = (action === "edit") ? "ajax/edit_faskes.php" : "ajax/simpan_faskes.php";
        var postData = "id_faskes=" + id_faskes + "&nama_faskes=" + encodeURIComponent(nama_faskes) + "&alamat_faskes=" + encodeURIComponent(alamat_faskes);

        $.ajax({
            type: "POST", url: url, data: postData,
            success: function(hasil) {
                if (hasil.trim() === "berhasil") {
                    $("#modal_faskes").modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: (action === "edit") ? 'Data faskes berhasil diubah' : 'Data faskes berhasil disimpan',
                        type: 'success',
                        confirmButtonColor: '#0ea5e9',
                        confirmButtonText: 'OK'
                    }).then(function(ok) {
                        if (ok.value) window.location = '?page=datafaskes';
                    });
                } else {
                    Swal.fire('Gagal', 'Data gagal disimpan', 'error');
                }
            }
        });
    });

    // ---- Hapus Modal ----
    var deleteFaskesId = "";
    $("button[name='tombol_hapus']").click(function() {
        deleteFaskesId = $(this).data('id');
        $("#hapus_nama_faskes").text($(this).data('nama'));
        $("#modal_hapus_faskes").modal('show');
    });

    $("#btn_konfirmasi_hapus_faskes").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=faskes",
            data: "id=" + deleteFaskesId,
            success: function(hasil) {
                $("#modal_hapus_faskes").modal('hide');
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data faskes rujukan berhasil dihapus',
                    type: 'success',
                    confirmButtonColor: '#0ea5e9',
                    confirmButtonText: 'OK'
                }).then(function(ok) {
                    if (ok.value) window.location = '?page=datafaskes';
                });
            }
        });
    });

});
</script>