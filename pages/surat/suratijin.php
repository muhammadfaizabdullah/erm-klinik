<style>
    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    
    .dl-btn-primary {
        background: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-primary:hover { background: #0069d9; border-color: #0069d9; color: #ffffff; text-decoration: none; }
    
    .dl-btn-success {
        background: #28a745; border: 1px solid #28a745; border-radius: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-success:hover { background: #218838; border-color: #1e7e34; color: #ffffff; text-decoration: none; }
    
    .dl-btn-danger {
        background: #ef4444; border: 1px solid #ef4444; border-radius: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-danger:hover { background: #dc2626; border-color: #dc2626; color: #ffffff; text-decoration: none; }
    
    .dl-btn-dark {
        background: #64748b; border: 1px solid #64748b; border-radius: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-dark:hover { background: #475569; border-color: #475569; color: #ffffff; text-decoration: none; }

    .dl-btn-link-blue {
        background: none; border: none; padding: 0; color: #2563eb; font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: underline; text-underline-offset: 2px;
    }
    .dl-btn-link-blue:hover { color: #1d4ed8; }

    .btn-success-custom {
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #28a745;
        background: #28a745;
        color: #ffffff;
        font-weight: 500;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        transition: all 0.2s;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-success-custom:hover { background: #218838; color: #ffffff; text-decoration: none; border-color: #1e7e34; }
    
    .btn-primary-custom {
        display: inline-flex; align-items: center; justify-content: center;
        background: #007bff;
        border: 1px solid #007bff;
        color: #ffffff;
        font-weight: 500;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        transition: all 0.2s;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-primary-custom:hover { background: #0069d9; border-color: #0062cc; color: #ffffff; text-decoration: none; }

    .table-container { background: transparent; padding: 0; }
    
    /* Customizing DataTables */
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 6px 12px;
        margin-left: 10px;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 4px 28px 4px 8px;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }
    
    .table-wrapper-custom {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
    }
    
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; }
    table.dataTable thead th, table.dataTable thead td {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        color: #475569;
        font-weight: 600;
        padding: 12px 10px;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
    }
    table.dataTable tbody tr:nth-child(even) td,
    table.dataTable tbody tr.even td { background-color: #f8fafc; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }

    .custom-paginate-btn {
        background: #ffffff; border: 1px solid #e2e8f0; color: #64748b;
        width: 32px; height: 32px; border-radius: 6px; display: inline-flex;
        align-items: center; justify-content: center; margin-left: 6px;
        cursor: pointer; transition: all 0.2s;
    }
    .custom-paginate-btn:hover:not([disabled]) { background: #f8fafc; color: #0f172a; }
    .custom-paginate-btn[disabled] { opacity: 0.4; cursor: not-allowed; }

    /* Action Buttons Custom Styling */
    .custom-action-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 6px; border: none; cursor: pointer;
        transition: all 0.2s; font-size: 14px; text-decoration: none;
    }
    
    .btn-print { background-color: #28a745; color: #ffffff; }
    .btn-print:hover { background-color: #218838; color: #ffffff; text-decoration: none; }
    
    .btn-edit { background-color: #007bff; color: #ffffff; }
    .btn-edit:hover { background-color: #0069d9; color: #ffffff; text-decoration: none; }
    
    .custom-btn-delete { background-color: #ef4444 !important; color: #ffffff !important; border-radius: 6px !important; border: none !important; }
    .custom-btn-delete:hover { background-color: #dc2626 !important; color: #ffffff !important; text-decoration: none; }
</style>

<div style="padding: 24px;">
    <div class="dl-page-title">Data Surat Izin Sakit</div>

    <div class="table-container">
        <!-- Search and Length Controls -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <span class="mr-3" style="font-size: 14px; font-weight: 500; color: #1e293b;">Tampilkan Data</span>
                <select id="customLength" class="form-control" style="width: 70px; border-color: #e2e8f0; box-shadow: none; font-family: Arial, Helvetica, sans-serif; line-height: normal;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="position-relative" style="width: 320px;">
                <input type="text" id="customSearch" class="form-control form-control-sm" placeholder="Cari Surat..." style="padding-right: 32px; border-color: #e2e8f0; box-shadow: none;">
                <i class="fas fa-search" style="position: absolute; right: 12px; top: 11px; color: #94a3b8; font-size: 13px;"></i>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end align-items-center mb-3">
            <div>
                <a href="pages_cetak_surat/cetak_skdkosong.php" target="_blank" class="btn-success-custom mr-2" title="Cetak Formulir Surat Ijin Kosong">
                    <i class="fas fa-print mr-1"></i> Cetak SKD Kosong
                </a>
                <button type="button" class="btn-primary-custom" data-toggle="modal" data-target="#modal_tambah_surat" title="Tambah Surat Izin Sakit">
                    + Tambah Surat Izin
                </button>
            </div>
        </div>

        <!-- Main Table Wrapper -->
        <div class="table-responsive table-wrapper-custom">
            <table id="tabel_suratijin" class="table display" style="width:100%; margin: 0;">
                <thead>
                    <tr>
                        <th style="width: 3%;">#</th>
                        <th>No Surat</th>
                        <th>Nama Pasien</th>
                        <th>RM</th> 
                        <th>Alamat</th>					            
                        <th>Tgl Terbit</th>
                        <th class="text-center">Lama Izin</th>
                        <th>Masa Izin</th>
                        <th>Dokter</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query_tampil = "SELECT * FROM tbl_suratijin";
                        $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                        while($data = mysqli_fetch_array($sql_tampil)) {
                    ?>
                    <tr>
                        <td><?php echo $data['no']; ?>.</td>
                        <td>
                            <button type="button" class="dl-btn-link-blue" title="Lihat detail surat" name="data_surat" data-id="<?php echo htmlspecialchars($data['no_surat']); ?>">
                                <?php echo htmlspecialchars($data['no_surat']); ?>
                            </button>
                        </td>
                        <td><strong><?php echo htmlspecialchars($data['nama_pas']); ?></strong></td>
                        <td><?php echo htmlspecialchars($data['nomor_rm']); ?></td>
                        <td><span style="color: #64748b;"><?php echo htmlspecialchars($data['alm_pas']); ?></span></td>									 			
                        <td><?php echo date('d-m-Y',strtotime($data['tgl_periksa'])); ?></td>
                        <td class="text-center"><strong><?php echo htmlspecialchars($data['istirahat']); ?></strong> hari</td>
                        <td><?php echo date('d-m-Y',strtotime($data['mulai_tanggal'])); ?> <br> <span style="color: #94a3b8; font-size: 11px;">s/d</span> <br> <?php echo date('d-m-Y',strtotime($data['akhir_tanggal'])); ?></td>
                        <td><span style="color: #475569; font-style: italic;"><?php echo htmlspecialchars($data['nm_dokter']); ?></span></td>
                        <td class="text-center">
                            <div style="display: flex; gap: 4px; justify-content: center;">
                                <a href="pages_cetak_surat/cetak_skd.php?no_daftar=<?php echo $data['no_daftar']; ?>" target="_blank" class="custom-action-btn btn-print" title="Cetak Surat">
                                    <i class="fas fa-print"></i>
                                </a>
                                <button class="custom-action-btn btn-edit" title="Edit Data" name="tombol_edit" data-id="<?php echo htmlspecialchars($data['no_surat']); ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="custom-action-btn custom-btn-delete" style="width: 32px !important; height: 32px !important; padding: 0 !important; background-color: #ef4444 !important; color: #ffffff !important; border-radius: 6px !important; border: none !important;" title="Hapus Data" name="tombol_hapus" data-id="<?php echo $data['no']; ?>" data-nama="<?php echo htmlspecialchars($data['nama_pas']); ?>">
                                    <i class="fas fa-trash" style="color: #ffffff !important; font-size: 14px !important;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Custom Pagination Info & Controls -->
        <div class="d-flex justify-content-end align-items-center mt-3">
            <span class="mr-3" style="font-size: 13px; font-weight: 600; color: #0f172a;" id="customPageInfo">Page 1 of 1</span>
            <div class="d-flex align-items-center">
                <button type="button" class="custom-paginate-btn" id="btn-prev" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#8249;</button>
                <button type="button" class="custom-paginate-btn" id="btn-first" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#171;</button>
                <button type="button" class="custom-paginate-btn" id="btn-next" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#8250;</button>
                <button type="button" class="custom-paginate-btn" id="btn-last" style="font-size: 14px; color: #6b7280; font-weight: 400;">&#187;</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_hapus_surat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 28px 24px; text-align: left; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 0;">Hapus Surat Izin</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6; line-height: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <p style="font-size: 14px; color: #64748b; margin-bottom: 24px; line-height: 1.6;">
        Data SKD atas nama <strong id="hapus_nama_surat" style="color: #1e293b;"></strong> akan dihapus dari sistem.
      </p>
      <div class="d-flex justify-content-end" style="gap: 12px;">
        <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Batal</button>
        <button type="button" class="btn" id="btn_konfirmasi_hapus" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Hapus</button>
      </div>
    </div>
  </div>
</div>

<?php include 'modal_suratijin.php'; ?>
<script>
$(document).ready(function() {
    // Initialize DataTables with hidden defaults
    var table = $('#tabel_suratijin').DataTable({
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[1, "asc"]],
        retrieve: true,
        initComplete: function(settings, json) {
            $('#customLength').val(this.api().page.len());
        }
    });

    // Connect custom search and length controls
    $('#customSearch').on('keyup', function() {
        table.search(this.value).draw();
    });
    
    $('#customLength').on('change', function() {
        table.page.len(parseInt($(this).val())).draw();
    });

    // Custom Pagination Logic
    table.on('draw', function() {
        var info = table.page.info();
        var totalPages = info.pages === 0 ? 1 : info.pages;
        $('#customPageInfo').html('Page ' + (info.page + 1) + ' of ' + totalPages);
        $('#btn-first, #btn-prev').prop('disabled', info.page === 0);
        $('#btn-next, #btn-last').prop('disabled', info.page >= info.pages - 1);
    });
    
    $('#btn-first').click(function(){ table.page('first').draw('page'); });
    $('#btn-prev').click(function(){ table.page('previous').draw('page'); });
    $('#btn-next').click(function(){ table.page('next').draw('page'); });
    $('#btn-last').click(function(){ table.page('last').draw('page'); });

    // Action button bindings
    var deleteId = "";
    $('#tabel_suratijin').on('click', 'button[name="tombol_hapus"]', function() {
        deleteId = $(this).data('id');
        var nama = $(this).data('nama');
        $("#hapus_nama_surat").text(nama);
        $("#modal_hapus_surat").modal('show');
    });

    $("#btn_konfirmasi_hapus").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=suratijin",
            data: "id="+deleteId,
            success: function(hasil) {
                $("#modal_hapus_surat").modal('hide');
                flashSnackbar("Data Surat Berhasil Dihapus", "success");
                setTimeout(function() {
                    location.reload();
                }, 1500);
            }
        });
    });

    $('#tabel_suratijin').on('click', 'button[name="data_surat"]', function() {
        var id = $(this).data('id');
        window.location = '?page=lihat_suratijin&id=' + id;
    });

    $('#tabel_suratijin').on('click', 'button[name="tombol_edit"]', function() {
        var id = $(this).data('id');
        window.openEditModal(id);
    });
});
</script>
