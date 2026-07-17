<style>
    /* ============================
       PAGE LAYOUT
    ============================ */
    .ap-page-content {
        padding: 0 24px 24px 24px;
        font-family: inherit;
    }
    .ap-page-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 24px;
    }

    /* ============================
       TOP CONTROLS ROW
    ============================ */
    .ap-controls-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .ap-length-label {
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        margin-right: 10px;
        white-space: nowrap;
    }
    .ap-length-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 5px 28px 5px 10px;
        font-size: 13px;
        color: #1e293b;
        width: 72px;
        cursor: pointer;
        box-shadow: none;
        outline: none;
    }
    .ap-length-select:focus {
        border-color: #94a3b8;
        box-shadow: none;
        outline: none;
    }
    .ap-search-wrap {
        position: relative;
        width: 260px;
    }
    .ap-search-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 7px 36px 7px 12px;
        font-size: 13px;
        color: #1e293b;
        background: #ffffff;
        box-shadow: none;
        outline: none;
    }
    .ap-search-input:focus {
        border-color: #94a3b8;
        outline: none;
    }
    .ap-search-input::placeholder {
        color: #94a3b8;
    }
    .ap-search-icon {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }

    /* ============================
       TAMBAH DATA BUTTON
    ============================ */
    .ap-tambah-row {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 12px;
    }
    .ap-btn-tambah {
        background: #007bff;
        border: 1px solid #007bff;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
    }
    .ap-btn-tambah:hover {
        background: #0069d9;
        border-color: #0062cc;
    }

    /* ============================
       TABLE
    ============================ */
    /* Hide DataTables built-ins */
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }
    .ap-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: collapse !important;
        width: 100% !important;
    }
    table.dataTable thead th,
    table.dataTable thead td {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        padding: 12px 20px;
        white-space: nowrap;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
        padding: 13px 20px;
    }
    table.dataTable tbody tr.ap-row-odd td { background-color: #ffffff !important; }
    table.dataTable tbody tr.ap-row-even td { background-color: #f1f5f9 !important; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }

    /* Action buttons */
    .ap-action-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 12px;
        margin: 0 3px;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
        vertical-align: middle;
    }
    .ap-action-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* ============================
       PAGINATION
    ============================ */
    .ap-pagination-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 16px;
        gap: 6px;
    }
    .ap-page-info {
        font-size: 13px;
        font-weight: 500;
        color: #334155;
        margin-right: 8px;
    }
    .ap-pg-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #64748b;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        padding: 0;
        margin-left: 6px;
    }
    .ap-pg-btn:hover:not([disabled]) {
        background: #f8fafc;
        color: #0f172a;
    }
    .ap-pg-btn[disabled] {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<div class="ap-page-content">
    <div class="ap-page-title">Data Aturan Pakai/Dosis Obat</div>

    <!-- Top Controls: Length + Search -->
    <div class="ap-controls-row">
        <div class="d-flex align-items-center">
            <span class="ap-length-label">Jumlah per Halaman</span>
            <select id="apLength" class="ap-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="ap-search-wrap">
            <input type="text" id="apSearch" class="ap-search-input" placeholder="Cari Dosis Aturan pakai">
            <i class="fas fa-search ap-search-icon"></i>
        </div>
    </div>

    <!-- Tambah Data Button -->
    <div class="ap-tambah-row">
        <button class="ap-btn-tambah" data-toggle="modal" data-target="#detail_aturanpakai">
            + Tambah Data
        </button>
    </div>

    <!-- Table -->
    <div class="ap-table-wrap">
        <table id="tabel_aturanpakai" class="table display">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Dosis Aturan pakai</th>
                    <th style="width:100px; text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_akai ORDER BY id_akai ASC";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die($conn->error);
                    while ($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color: <?php echo $bg; ?>;">
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color: <?php echo $bg; ?>;"><?php echo htmlspecialchars($data['aturan_pakai']); ?></td>
                    <td style="background-color: <?php echo $bg; ?>; text-align:right;">
                        <a class="ap-action-btn"
                           title="Edit"
                           id="tombolUbah"
                           data-toggle="modal"
                           data-target="#editAturan"
                           data-id_pakai="<?php echo $data['id_akai']; ?>"
                           data-nama="<?php echo htmlspecialchars($data['aturan_pakai']); ?>">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <button type="button"
                                class="ap-action-btn"
                                title="Hapus"
                                onclick="hapusAturan('<?php echo $data['id_akai']; ?>', '<?php echo htmlspecialchars(addslashes($data['aturan_pakai'])); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="ap-pagination-row">
        <span class="ap-page-info" id="apPageInfo" style="font-weight: 600; color: #0f172a;">Page 1 of 1</span>
        <button class="ap-pg-btn" id="apBtnPrev" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#8249;</button>
        <button class="ap-pg-btn" id="apBtnFirst" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#171;</button>
        <button class="ap-pg-btn" id="apBtnNext" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#8250;</button>
        <button class="ap-pg-btn" id="apBtnLast" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#187;</button>
    </div>
</div>

<!-- Modal Tambah Aturan Pakai -->
<div class="modal fade" id="detail_aturanpakai" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
            <!-- Header -->
            <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
                <h5 class="modal-title" style="font-weight: 700; color: #0f172a;">Tambah Data Aturan Pakai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-weight: 300;">&times;</span>
                </button>
            </div>
            <!-- Body -->
            <div class="modal-body">
                <?php
                    $carikode = mysqli_query($conn, "SELECT MAX(id_akai) as kodeTerbesar FROM tbl_akai");
                    $datakode = mysqli_fetch_array($carikode);
                    $id_akai  = $datakode['kodeTerbesar'] + 1;
                ?>
                <form method="post" id="tambah_aturan" autocomplete="off">
                    <input type="hidden" name="id_akai" id="id_akai" value="<?php echo $id_akai; ?>">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Aturan Pakai</label>
                        <input type="text" id="aturan_pakai" class="form-control" placeholder="Masukkan aturan pakai" required autofocus
                               style="border-radius: 6px; font-size: 13px;">
                    </div>
            </div>
            <!-- Footer -->
            <div class="modal-footer" style="border-top: none; padding-top: 0;">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 6px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary" style="border-radius: 6px; font-weight: 500; background-color: #0ea5e9; border: none;">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Aturan Pakai-->
<div class="modal fade" id="editAturan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
            <!-- Header -->
            <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
                <h5 class="modal-title" style="font-weight: 700; color: #0f172a;">Ubah Data Aturan Pakai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-weight: 300;">&times;</span>
                </button>
            </div>
            <!-- Body -->
            <div class="modal-body">
                <form method="POST" id="simpan_edit" autocomplete="off">
                    <input type="hidden" name="id_pakai" id="id_pakai">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Aturan Pakai</label>
                        <input type="text" id="aturanPakai" name="aturanPakai" class="form-control" placeholder="Masukkan aturan pakai" required
                               style="border-radius: 6px; font-size: 13px;">
                    </div>
            </div>
            <!-- Footer -->
            <div class="modal-footer" style="border-top: none; padding-top: 0;">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 6px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary" style="border-radius: 6px; font-weight: 500; background-color: #0ea5e9; border: none;">Ubah & Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_aturan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Aturan Pakai</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <span id="hapus_nama_aturan" style="font-weight: 700; color: #0f172a;"></span> akan dihapus dari daftar Data Aturan Pakai
        </div>
        <div class="text-right d-flex justify-content-end" style="gap: 12px;">
          <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #334155; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Batal</button>
          <button type="button" class="btn btn-danger" id="btn_konfirmasi_hapus" style="background-color: #ef4444; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Hapus</button>
        </div>
      </div>
    </div>
  </div>

<script>
	$(document).on("click", "#tombolUbah", function(){
		let id_akai = $(this).data('id_pakai');
		let aturan_pakai = $(this).data('nama');

		$(".modal-body #id_pakai").val(id_akai);
		$(".modal-body #aturanPakai").val(aturan_pakai);
	});

	$("#simpan_edit").on("submit", function(event){  
  	event.preventDefault();
		var id_akai = $("#id_pakai").val();
		var aturan_pakai = $("#aturanPakai").val();
		$.ajax({
		 	type: "POST",
		 	url: "ajax/edit_aturanpakai.php",
		 	data: "id_akai="+id_akai+"&aturan_pakai="+aturan_pakai,
		 	success: function(hasil) {
		 		if(hasil=="berhasil") {
		 			flashSnackbar("Data Berhasil Diubah", "success", "?page=aturan_pakai");}else if(hasil=="gagal") {
					Swal.fire(
					  'Gagal',
					  'Data Gagal Diubah',
					  'error'
					)
				}
      }
    })
	});
    var deleteId = "";
    function hapusAturan(id, nama) {
		deleteId = id;
		$("#hapus_nama_aturan").text(nama);
        $("#modal_hapus_aturan").modal('show');
    }

    $("#btn_konfirmasi_hapus").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=aturan_pakai",
            data: "id="+deleteId,
            success: function(hasil) {
                $("#modal_hapus_aturan").modal('hide');
                flashSnackbar("Data Berhasil Dihapus", "success", "?page=aturan_pakai");
            }
        });
    });

	$("button[name='tombol_edit']").click(function() {
		var id = $(this).data('id');
		window.location='?page=edit_aturan_pakai&id='+id;
	});

		function reset_form() {
		$("#aturan_pakai").val("");
		$("#aturanPakai").val("");
	}

	$(".form-container #btn_reset").click(function() {
		reset_form();
		document.getElementById("aturan_pakai").focus();
	});
	$(".modal-body #btnreset").click(function() {
		reset_form();
		document.getElementById("aturanPakai").focus();
	});

	$("#tambah_aturan").on("submit", function(event){  
  event.preventDefault();
		var id_akai = $("#id_akai").val();
		var aturan_pakai = $("#aturan_pakai").val();

		if(aturan_pakai=="") {
			document.getElementById("aturan_pakai").focus();
			Swal.fire(
			  'Data Belum Lengkap',
			  'Maaf, tolong isi aturan pakai',
			  'warning'
			)

		} else {
			$.ajax({
				type: "POST",
				url: "ajax/simpan_aturanpakai.php",
				data: "id_akai="+id_akai+"&aturan_pakai="+aturan_pakai,
				success: function(hasil) {
					if(hasil=="berhasil") {
						flashSnackbar("Data Berhasil Disimpan", "success", "?page=aturan_pakai");} else if(hasil=="gagal") {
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

    $(document).ready(function() {
        var table = $('#tabel_aturanpakai').DataTable({
            "destroy": true,
            "pageLength": 10,
            "ordering": false,
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
            "rowCallback": function(row, data, index) {
                // Apply alternating row colors directly
                if (index % 2 === 0) {
                    $(row).removeClass('ap-row-even').addClass('ap-row-odd');
                    $('td', row).css('background-color', '#ffffff');
                } else {
                    $(row).removeClass('ap-row-odd').addClass('ap-row-even');
                    $('td', row).css('background-color', '#f1f5f9');
                }
            },
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                var currentPage = pageInfo.page + 1;
                var totalPages  = pageInfo.pages || 1;

                // Update "Page X of Y" label
                $('#apPageInfo').text('Page ' + currentPage + ' of ' + totalPages);

                // Enable/disable prev/first buttons
                if (pageInfo.page === 0) {
                    $('#apBtnPrev, #apBtnFirst').prop('disabled', true);
                } else {
                    $('#apBtnPrev, #apBtnFirst').prop('disabled', false);
                }

                // Enable/disable next/last buttons
                if (pageInfo.page >= pageInfo.pages - 1) {
                    $('#apBtnNext, #apBtnLast').prop('disabled', true);
                } else {
                    $('#apBtnNext, #apBtnLast').prop('disabled', false);
                }
            },
            "initComplete": function(settings, json) {
                $('#apLength').val(this.api().page.len());
            }
        });

        // Search
        $('#apSearch').on('keyup', function() {
            table.search($(this).val()).draw();
        });

        // Length change
        $('#apLength').on('change', function() {
            table.page.len(parseInt($(this).val())).draw();
        });

        // Pagination buttons
        $('#apBtnPrev').on('click', function() {
            if (!$(this).prop('disabled')) table.page('previous').draw('page');
        });
        $('#apBtnFirst').on('click', function() {
            if (!$(this).prop('disabled')) table.page('first').draw('page');
        });
        $('#apBtnNext').on('click', function() {
            if (!$(this).prop('disabled')) table.page('next').draw('page');
        });
        $('#apBtnLast').on('click', function() {
            if (!$(this).prop('disabled')) table.page('last').draw('page');
        });
    });
</script>

