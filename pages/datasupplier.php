<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    .dl-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 16px; }
    .dl-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dl-length-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; min-width: 72px; cursor: pointer; outline: none;
    }
    .dl-search-wrap { position: relative; width: 280px; }
    .dl-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none;
    }
    .dl-search-input::placeholder { color: #94a3b8; }
    .dl-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }
    .dl-btn-tambah {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; text-decoration: none;
    }
    .dl-btn-tambah:hover { background: #0069d9; color: #ffffff; text-decoration: none; border-color: #0062cc; }
    
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    
    .dl-action-btn {
        width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s; vertical-align: middle;
    }
    .dl-action-btn:hover { background: #f1f5f9; color: #0f172a; }

    .dl-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dl-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dl-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0; margin-left: 0;
    }
    .dl-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dl-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dl-page-title">Data Supplier</div>

    <!-- Controls -->
    <div class="dl-controls-row">
        <div class="d-flex align-items-center">
            <span class="dl-length-label">Jumlah per Halaman</span>
            <select id="dlLength" class="dl-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dl-search-wrap">
            <input type="text" id="dlSearch" class="dl-search-input" placeholder="Cari Nama Supplier, Nama Supplier">
            <i class="fas fa-search dl-search-icon"></i>
        </div>
    </div>

    <!-- Tambah Data -->
    <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
        <button class="dl-btn-tambah" onclick="tambahSupplier()">
            + Tambah Data Supplier
        </button>
    </div>

    <!-- Table -->
    <div class="dl-table-wrap">
        <table id="tabel_supplier" class="table display" style="width:100%;">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>Nama Petugas</th>
                    <th>No. Handphone Petugas</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_supplier";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color:<?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="s-nama"><?php echo htmlspecialchars($data['nama_supp']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="s-alamat"><?php echo htmlspecialchars($data['alm_supp']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="s-petugas"><?php echo htmlspecialchars($data['nama_pet']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="s-nohp"><?php echo htmlspecialchars($data['nohp_pet']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right; white-space:nowrap;">
                        <button class="dl-action-btn" title="Edit" onclick="editSupplier(this, '<?php echo $data['no_supp']; ?>')">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="dl-action-btn" title="Hapus" name="tombol_hapus" data-id="<?php echo $data['no_supp']; ?>" data-nama="<?php echo htmlspecialchars($data['nama_supp']); ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dl-pagination-row">
        <span class="dl-page-info" id="dlPageInfo">Page 1 of 1</span>
        <button class="dl-pg-btn" id="dlBtnFirst">&#171;</button>
        <button class="dl-pg-btn" id="dlBtnPrev">&#8249;</button>

        <button class="dl-pg-btn" id="dlBtnNext">&#8250;</button>
        <button class="dl-pg-btn" id="dlBtnLast">&#187;</button>
    </div>
</div>

<!-- Modal Tambah/Edit Data Supplier -->
<div class="modal fade" id="modal_supplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 550px;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 20px 24px 16px 24px;">
                <h6 class="modal-title" id="modal_title_supplier" style="font-size: 15px; font-weight: 600; color: #0f172a; margin: 0;">Tambah Data Supplier</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 18px; color: #94a3b8; opacity: 1; margin: 0; padding: 0; background: none; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px 24px;">
                <form id="form_supplier" action="javascript:void(0);" autocomplete="off">
                    <input type="hidden" id="action_type_supplier" value="add">
                    <input type="hidden" id="no_supp" value="">

                    <div class="row">
                        <div class="col-md-12 form-group" style="margin-bottom: 14px;">
                            <label style="font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; display: block;">Nama Supplier</label>
                            <input type="text" id="nama_supp" class="form-control" placeholder="Masukkan nama supplier"
                                   style="border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px; padding: 9px 12px; box-shadow: none;" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group" style="margin-bottom: 14px;">
                            <label style="font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; display: block;">Nama Petugas</label>
                            <input type="text" id="nama_pet" class="form-control" placeholder="Nama Petugas / Sales"
                                   style="border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px; padding: 9px 12px; box-shadow: none;" required>
                        </div>
                        <div class="col-md-6 form-group" style="margin-bottom: 14px;">
                            <label style="font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; display: block;">No. HP Petugas</label>
                            <input type="number" id="no_petugas" class="form-control" placeholder="Nomor Handphone"
                                   style="border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px; padding: 9px 12px; box-shadow: none;" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group" style="margin-bottom: 14px;">
                            <label style="font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; display: block;">Alamat Supplier</label>
                            <input type="text" id="alm_supp" class="form-control" placeholder="Masukkan alamat lengkap supplier" style="border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px; box-shadow: none; padding: 9px 12px;" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px; justify-content: flex-end;">
                    <button type="button" class="btn" style="background: #f1f5f9; color: #374151; font-size: 13px; font-weight: 500; padding: 8px 16px; border-radius: 6px; border: none; margin-right: 8px;" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" id="btn_save_supplier" style="background: #3b82f6; color: #ffffff; font-size: 13px; font-weight: 500; padding: 8px 20px; border-radius: 6px; border: none; cursor: pointer;">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_supplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Supplier</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          Supplier <span id="hapus_nama_supplier" style="font-weight: 700; color: #0f172a;"></span> akan dihapus beserta semua data transaksi pembelian yang berkaitan.
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<!-- Custom Snackbar -->
<div id="snackbar" style="visibility: hidden; min-width: 250px; background-color: #16a34a; color: #fff; text-align: left; border-radius: 8px; padding: 12px 20px; position: fixed; z-index: 9999; right: 30px; bottom: 30px; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
  Berhasil simpan data
</div>

<style>
@keyframes fadein { from {bottom: 0; opacity: 0;} to {bottom: 30px; opacity: 1;} }
@keyframes fadeout { from {bottom: 30px; opacity: 1;} to {bottom: 0; opacity: 0;} }
</style>

<script>
    function flashSnackbar(message) {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }

    $(document).ready(function() {
        var table = $('#tabel_supplier').DataTable({
            "pageLength": 10, "ordering": false, "info": false, "lengthChange": false, "searching": true, "dom": 't',
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                $('#dlPageInfo').text('Page ' + (pageInfo.page + 1) + ' of ' + (pageInfo.pages || 1));
                $('#dlBtnPrev, #dlBtnFirst').prop('disabled', pageInfo.page === 0);
                $('#dlBtnNext, #dlBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
            },
            "initComplete": function(settings, json) {
                $('#dlLength').val(this.api().page.len());
            }
        });
        $('#dlSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dlLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#dlBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dlBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dlBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dlBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });
    });

    // ----------------------------
    // TAMBAH / EDIT SUPPLIER
    // ----------------------------
    function resetFormSupplier() {
        $("#action_type_supplier").val("add");
        $("#no_supp").val("");
        $("#nama_supp").val("");
        $("#nama_pet").val("");
        $("#no_petugas").val("");
        $("#alm_supp").val("");
    }

    function tambahSupplier() {
        resetFormSupplier();
        $("#modal_title_supplier").text("Tambah Data Supplier");
        $("#btn_save_supplier").text("Simpan Data");
        $("#modal_supplier").modal('show');
    }

    function editSupplier(btn, id) {
        resetFormSupplier();
        var row = $(btn).closest('tr');
        var nama = row.find('.s-nama').text().trim();
        var alamat = row.find('.s-alamat').text().trim();
        var petugas = row.find('.s-petugas').text().trim();
        var nohp = row.find('.s-nohp').text().trim();

        $("#modal_title_supplier").text("Ubah Data Supplier");
        $("#btn_save_supplier").text("Simpan Perubahan");
        $("#action_type_supplier").val("edit");
        
        $("#no_supp").val(id);
        $("#nama_supp").val(nama);
        $("#nama_pet").val(petugas);
        $("#no_petugas").val(nohp);
        $("#alm_supp").val(alamat);
        
        $("#modal_supplier").modal('show');
    }

    $("#form_supplier").on("submit", function(e) {
        e.preventDefault();
        var action = $("#action_type_supplier").val();
        
        var no_supp = $("#no_supp").val();
        var nama_supp = $("#nama_supp").val();
        var nama_pet = $("#nama_pet").val();
        var no_petugas = $("#no_petugas").val();
        var alm_supp = $("#alm_supp").val();

        var ajaxUrl = (action === "add") ? "ajax/simpan_supplier.php" : "ajax/edit_supplier.php";
        
        var dataPayload = {
            nama_supp: nama_supp,
            nama_pet: nama_pet,
            no_petugas: no_petugas,
            alm_supp: alm_supp
        };
        if(action === "edit") {
            dataPayload.no_supp = no_supp;
        }

        $.ajax({
            type: "POST", url: ajaxUrl,
            data: dataPayload,
            success: function(hasil) {
                if (hasil.trim() == "berhasil") {
                    $("#modal_supplier").modal('hide');
                    showSnackbar("Data berhasil " + ((action === "add") ? "ditambahkan" : "diubah"));
                } else {
                    showSnackbar("Data Gagal Disimpan", "error");
                }
            }
        });
    });

    // ----------------------------
    // HAPUS SUPPLIER
    // ----------------------------
    var deleteId = "";
    $(document).on("click", "button[name='tombol_hapus']", function() {
        deleteId = $(this).data('id');
        $("#hapus_nama_supplier").text($(this).data('nama'));
        $("#modal_hapus_supplier").modal('show');
    });

    $("#btn_konfirmasi_hapus").click(function() {
        $.ajax({
            type: "POST", url: "ajax/hapus.php?page=supplier", data: "id=" + deleteId,
            success: function(hasil) {
                $("#modal_hapus_supplier").modal('hide');
                flashSnackbar("Data supplier berhasil dihapus");
            }
        });
    });
</script>

