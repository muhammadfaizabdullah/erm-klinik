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
    
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; border-top: none; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    
    .dl-action-btn {
        width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s; vertical-align: middle; text-decoration: none;
    }
    .dl-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }

    .dl-btn-riwayat { background: #3b82f6; color: #ffffff; font-size: 12px; font-weight: 500; padding: 5px 12px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s; margin-right: 6px; height: 30px; vertical-align: middle; cursor: pointer; }
    .dl-btn-riwayat:hover { background: #2563eb; color: #ffffff; text-decoration: none; }

    .dl-pagination-row { display: flex; justify-content: flex-end; align-items: center; margin-top: 16px; gap: 6px; }
    .dl-page-info { font-size: 13px; font-weight: 600; color: #0f172a; margin-right: 8px; }
    .dl-pg-btn {
        width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 6px;
        background: #ffffff; color: #94a3b8; font-size: 15px; font-weight: 300;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; padding: 0; margin-left: 6px;
    }
    .dl-pg-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .dl-pg-btn[disabled] { opacity: 0.4; cursor: not-allowed; }
</style>

<div style="padding: 0 24px 24px 24px;">
    <div class="dl-page-title">Data Rekam Medis Pasien</div>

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
            <input type="text" id="dlSearch" class="dl-search-input" placeholder="Cari Riwayat Medis...">
            <i class="fas fa-search dl-search-icon"></i>
        </div>
    </div>

    <!-- Table -->
    <div class="dl-table-wrap">
        <table id="tabel_riwayatmedis" class="table display" style="width:100%;">
            <thead>
                <tr>
                    <th style="width:40px; text-align:center;">No</th>
                    <th>No Registrasi</th>
                    <th>Nama Pasien</th>
                    <th>No RM</th>
                    <th>J-Kelamin</th>
                    <th>Alamat</th>
                    <th>TTL</th>
                    <th>No HP</th>
                    <th>Tgl Periksa</th>
                    <th style="text-align:right;">Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $query_tampil = "SELECT * FROM tbl_daftarpasien ORDER BY tgl_daftar DESC";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                        $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                ?>
                <tr style="background-color:<?php echo $bg; ?>;">
                    <td style="background-color:<?php echo $bg; ?>; text-align:center;"><?php echo $no++; ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['no_daftar']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['nama_pas']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['nomor_rm']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['jk_pas']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['alm_pas']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo date('d-m-Y',strtotime($data['lhr_pas'])); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo htmlspecialchars($data['no_hp']); ?></td>
                    <td style="background-color:<?php echo $bg; ?>;"><?php echo date('d-m-Y H:i',strtotime($data['tgl_periksa'])); ?></td>
                    <td style="background-color:<?php echo $bg; ?>; text-align:right; white-space:nowrap;">
                        <button class="dl-btn-riwayat" title="Riwayat Rekam Medis" name="tombol_rekammedis" data-id="<?php echo $data['no_daftar']; ?>">
                            <i class="fas fa-file-medical"></i> Riwayat
                        </button>
                        <button class="dl-action-btn" title="Hapus" name="tombol_hapus" data-id="<?php echo $data['no_daftar']; ?>" data-nama="<?php echo htmlspecialchars($data['nama_pas']); ?>">
                            <i class="fas fa-trash-alt"></i>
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

<!-- Modal Detail Riwayat -->
<div class="modal fade" id="modal_detail_riwayat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 90%;">
      <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
        <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title" style="font-weight: 600; font-size: 18px; color: #0f172a;"><i class="fas fa-file-medical"></i> Rekam Medis Pasien</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="font-size: 24px;">&times;</span>
            </button>
        </div>
        <div class="modal-body px-4 pt-4 pb-4" id="content_detail_riwayat" style="background-color: #f8fafc;">
            <!-- Loading state -->
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                  <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_riwayat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Riwayat</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          Anda akan menghapus data pendaftaran pasien <span id="hapus_nama_pasien" style="font-weight: 700; color: #0f172a;"></span>. Semua data transaksi yang berkaitan dengan pasien ini akan ikut terhapus.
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
    var id_session = "<?php echo isset($_SESSION['id_peg']) ? $_SESSION['id_peg'] : ''; ?>";

    function showSnackbar(message) {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }

    $(document).ready(function() {
        var table = $("#tabel_riwayatmedis").DataTable({
            "pageLength": 10,
            "ordering": false,
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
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

        var deleteId = "";

        $(document).on("click", "button[name='tombol_hapus']", function() {
            deleteId = $(this).data('id');
            var nama = $(this).data('nama');
            
            if(deleteId == id_session) {
                Swal.fire('Error !', 'Anda tidak bisa menghapus data anda sendiri', 'error');
                return;
            }

            $("#hapus_nama_pasien").text(nama);
            $("#modal_hapus_riwayat").modal('show');
        });

        $("#btn_konfirmasi_hapus").click(function() {
            $.ajax({
                type: "POST",
                url: "ajax/hapus.php?page=datapendaftaran",
                data: "id=" + deleteId,
                success: function(hasil) {
                    $("#modal_hapus_riwayat").modal('hide');
                    flashSnackbar("Data riwayat medis pasien berhasil dihapus");
                }
            });
        });

        $(document).on("click", "button[name='tombol_rekammedis']", function() {
            var id = $(this).data('id');
            // Show modal
            $("#modal_detail_riwayat").modal('show');
            // Show loading state
            $("#content_detail_riwayat").html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
            // Fetch data
            $.ajax({
                type: "POST",
                url: "ajax/detail_rekammedis.php",
                data: { id: id },
                success: function(response) {
                    $("#content_detail_riwayat").html(response);
                },
                error: function() {
                    $("#content_detail_riwayat").html('<div class="alert alert-danger">Gagal memuat data.</div>');
                }
            });
        });
    });
</script>
