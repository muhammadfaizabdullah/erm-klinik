<style>
    /* Hide DataTables built-ins */
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dt-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }

    .dt-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .dt-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dt-length-select {
        appearance: none; -webkit-appearance: none;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; width: 72px; cursor: pointer; box-shadow: none; outline: none;
    }
    .dt-search-wrap { position: relative; width: 280px; }
    .dt-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none;
    }
    .dt-search-input::placeholder { color: #94a3b8; }
    .dt-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dt-tambah-row { display: flex; justify-content: flex-end; margin-bottom: 12px; }
    .dt-btn-tambah {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;
        text-decoration: none;
    }
    .dt-btn-tambah:hover { background: #0069d9; border-color: #0062cc; color: #ffffff; text-decoration: none; }

    .dt-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 20px; white-space: nowrap; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 20px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }

    .dt-action-btn {
        width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s;
        vertical-align: middle; text-decoration: none;
    }
    .dt-action-btn:hover { background: #f1f5f9; color: #0f172a; }

    .dt-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dt-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dt-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0; margin-left: 6px;
    }
    .dt-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dt-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dt-page-title">Data Tindakan</div>

    <!-- Controls -->
    <div class="dt-controls-row">
        <div class="d-flex align-items-center">
            <span class="dt-length-label">Jumlah per Halaman</span>
            <select id="dtLength" class="dt-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dt-search-wrap">
            <input type="text" id="dtSearch" class="dt-search-input" placeholder="Cari Kode tindakan, Nama tindakan">
            <i class="fas fa-search dt-search-icon"></i>
        </div>
    </div>

    <!-- Tambah Button -->
    <div class="dt-tambah-row">
        <button type="button" class="dt-btn-tambah" onclick="tambahTindakan()">+ Tambah Data</button>
    </div>

    <!-- Table -->
    <div class="dt-table-wrap">
        <table id="tabel_tindakan" class="table display">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:100px;">Kode</th>
                    <th>Nama Tindakan</th>
                    <th style="width:160px;">Harga Tindakan</th>
                    <th style="width:100px; text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $query_tampil = "SELECT * FROM data_tindakan ORDER BY kd_tindakan ASC";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die($conn->error);
                    while ($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color: <?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo $no++; ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['kd_tindakan']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="tindakan-nama"><?php echo htmlspecialchars($data['nama_tindakan']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;" class="tindakan-harga" data-harga="<?php echo $data['harga_tindakan']; ?>">Rp<?php echo number_format($data['harga_tindakan'], 0, ',', '.'); ?></td>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right;">
                        <button class="dt-action-btn" title="Edit" onclick="editTindakan(this, '<?php echo $data['kd_tindakan']; ?>')">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="dt-action-btn" title="Hapus" onclick="hapusTindakan(this, '<?php echo $data['kd_tindakan']; ?>', '<?php echo addslashes($data['nama_tindakan']); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="dt-pagination-row">
        <span class="dt-page-info" id="dtPageInfo">Page 1 of 1</span>
        <button class="dt-pg-btn" id="dtBtnFirst">&#171;</button>
        <button class="dt-pg-btn" id="dtBtnPrev">&#8249;</button>

        <button class="dt-pg-btn" id="dtBtnNext">&#8250;</button>
        <button class="dt-pg-btn" id="dtBtnLast">&#187;</button>
    </div>
</div>

<?php
    $carikode = mysqli_query($conn, "SELECT MAX(kd_tindakan) as kodeTerbesar FROM data_tindakan ") ;
    $datakode = mysqli_fetch_array($carikode);
    $kd_tindakan_baru = $datakode['kodeTerbesar'];
    $urutan = (int) substr($kd_tindakan_baru, 3, 3);
    $urutan = $urutan + 1;
    $kd_tindakan_baru = "TDK" . sprintf("%03s", $urutan);
?>

<!-- Modal Tambah/Edit Data Tindakan -->
<div class="modal fade" id="modal_tindakan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 10px;">
      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <h5 class="modal-title" id="modal_title_tindakan" style="font-weight: 700; color: #0f172a;">Tambah Data Tindakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-weight: 300;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form_tindakan">
          <input type="hidden" id="action_type" value="add">
          <input type="hidden" id="new_kode" value="<?php echo $kd_tindakan_baru; ?>">
          
          <div class="form-group" style="margin-bottom: 15px;">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Kode Tindakan</label>
              <input type="text" class="form-control" id="kd_tindakan" placeholder="Masukkan kode tindakan" style="border-radius: 6px; font-size: 13px;" required readonly>
          </div>
          
          <div class="form-group" style="margin-bottom: 15px;">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Nama Tindakan</label>
              <input type="text" class="form-control" id="nama_tindakan" placeholder="Masukkan nama tindakan" style="border-radius: 6px; font-size: 13px;" required>
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
              <label style="font-size: 13px; font-weight: 600; color: #1e293b;">Harga Tindakan</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text" style="font-size: 13px; border-radius: 6px 0 0 6px;">Rp</span>
                </div>
                <input type="number" class="form-control" id="harga_tindakan" placeholder="Masukkan harga" style="border-radius: 0 6px 6px 0 !important; font-size: 13px;" required>
              </div>
          </div>
          
          <div class="text-right mt-4">
              <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 6px; font-size: 14px; padding: 8px 16px;">Batal</button>
              <button type="submit" class="btn btn-primary" id="btn_simpan_tindakan" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 8px 24px; font-size: 14px; font-weight: 500;">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_tindakan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Tindakan</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          <span id="hapus_nama_tindakan" style="font-weight: 700; color: #0f172a;"></span> akan dihapus beserta seluruh data terkait.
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
    
    var table;
    $(document).ready(function() {
        table = $('#tabel_tindakan').DataTable({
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
                $('#dtPageInfo').text('Page ' + cur + ' of ' + tot);
                $('#dtBtnPrev, #dtBtnFirst').prop('disabled', pageInfo.page === 0);
                $('#dtBtnNext, #dtBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
            },
            "initComplete": function(settings, json) {
                // Sinkronkan nilai dropdown kustom dengan state DataTables yang tersimpan
                $('#dtLength').val(this.api().page.len());
            }
        });

        $('#dtSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dtLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#dtBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dtBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dtBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dtBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });
    });

    function tambahTindakan() {
        $("#modal_title_tindakan").text("Tambah Data Tindakan");
        $("#btn_simpan_tindakan").text("Tambah");
        $("#action_type").val("add");
        
        $("#kd_tindakan").val($("#new_kode").val());
        $("#nama_tindakan").val("");
        $("#harga_tindakan").val("");
        $("#modal_tindakan").modal('show');
    }

    var currentRow = null;
    function editTindakan(btn, kode) {
        currentRow = $(btn).closest('tr');
        var nama = currentRow.find('.tindakan-nama').text();
        var harga = currentRow.find('.tindakan-harga').data('harga');

        $("#modal_title_tindakan").text("Ubah Data Tindakan");
        $("#btn_simpan_tindakan").text("Simpan Perubahan");
        $("#action_type").val("edit");
        
        $("#kd_tindakan").val(kode);
        $("#nama_tindakan").val(nama);
        $("#harga_tindakan").val(harga);

        $("#modal_tindakan").modal('show');
    }

    $("#form_tindakan").on("submit", function(e) {
        e.preventDefault();
        var action = $("#action_type").val();
        var kode = $("#kd_tindakan").val();
        var nama_tindakan = $("#nama_tindakan").val();
        var harga_tindakan = $("#harga_tindakan").val();

        var ajaxUrl = (action === "add") ? "ajax/simpan_mastertindakan.php" : "ajax/edit_mastertindakan.php";

        $.ajax({
            type: "POST",
            url: ajaxUrl,
            data: "kode="+kode+"&kd_tindakan="+kode+"&nama_tindakan="+nama_tindakan+"&harga_tindakan="+harga_tindakan,
            success: function(hasil) {
                if(hasil.trim() == "berhasil") {
                    $("#modal_tindakan").modal('hide');
                    flashSnackbar("Data berhasil " + ((action === "add") ? "ditambahkan" : "diubah"));
                    
                    var formattedHarga = "Rp" + parseInt(harga_tindakan).toLocaleString('id-ID').replace(/,/g, '.');
                    
                    if (action === "edit") {
                        $(currentRow).find('.tindakan-nama').text(nama_tindakan);
                        $(currentRow).find('.tindakan-harga').data('harga', harga_tindakan).text(formattedHarga);
                        table.row(currentRow).invalidate().draw(false);
                    } else if (action === "add") {
                        var noCount = table.data().length + 1;
                        var bg = (noCount % 2 === 0) ? '#ffffff' : '#f8fafc'; // DataTables styles are alternating anyway, but we can just use #ffffff
                        
                        var btnEdit = '<button class="dt-action-btn" title="Edit" onclick="editTindakan(this, \\\'' + kode + '\\\')"><i class="fas fa-pencil-alt"></i></button>';
                        var btnHapus = '<button class="dt-action-btn" title="Hapus" onclick="hapusTindakan(this, \\\'' + kode + '\\\', \\\'' + nama_tindakan + '\\\')"><i class="fas fa-trash"></i></button>';
                        
                        var newRowNode = table.row.add([
                            noCount,
                            kode,
                            nama_tindakan,
                            formattedHarga,
                            btnEdit + ' ' + btnHapus
                        ]).draw(false).node();
                        
                        $(newRowNode).find('td:eq(2)').addClass('tindakan-nama');
                        $(newRowNode).find('td:eq(3)').addClass('tindakan-harga').data('harga', harga_tindakan);
                        $(newRowNode).find('td:eq(4)').css('text-align', 'right');
                        
                        var currentNumber = parseInt(kode.substring(3));
                        var nextNumber = currentNumber + 1;
                        var nextKode = "TDK" + nextNumber.toString().padStart(3, '0');
                        $("#new_kode").val(nextKode);
                    }
                } else {
                    flashSnackbar("Terjadi kesalahan pada server");
                }
            }
        });
    });

    var deleteId = "";
    var deleteRow = null;
    function hapusTindakan(btn, kode, nama) {
        deleteId = kode;
        deleteRow = $(btn).closest('tr');
        $("#hapus_nama_tindakan").text(nama);
        $("#modal_hapus_tindakan").modal('show');
    }

    $("#btn_konfirmasi_hapus").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=data_tindakan",
            data: "id=" + deleteId,
            success: function(hasil) {
                $("#modal_hapus_tindakan").modal('hide');
                flashSnackbar("Data tindakan berhasil dihapus");
                if (deleteRow) {
                    table.row(deleteRow).remove().draw(false);
                }
            }
        });
    });
</script>

