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
    
    /* Modal Override */
    .modal-content { border-radius: 12px; border: none; }
    .modal-header { border-bottom: 1px solid #f1f5f9; padding: 15px 20px; }
    .modal-body { padding: 20px; }
    .modal-footer { border-top: 1px solid #f1f5f9; padding: 15px 20px; }
</style>

<div style="padding: 24px;">
    <div class="dl-page-title">Data Hasil Swab Antigen</div>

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

        <!-- Main Table Wrapper -->
        <div class="table-responsive table-wrapper-custom">
            <table id="tabel_swab" class="table display" style="width:100%; margin: 0;">
                <thead>
                    <tr>
                        <th style="width: 3%;">#</th>
                        <th>No Surat</th>
                        <th>Nama Pasien</th>
                        <th>RM</th>
                        <th>Alamat</th>
                        <th class="text-center">Hasil SWAB</th>
                        <th>Tgl Periksa</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query_tampil = "SELECT * FROM tbl_swab_antigen ORDER BY no DESC";
                        $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                        while($data = mysqli_fetch_array($sql_tampil)) {
                    ?>
                    <tr>
                        <td><?php echo $data['no']; ?>.</td>
                        <td><?php echo htmlspecialchars($data['no_surat']); ?></td>
                        <td><strong><?php echo htmlspecialchars($data['nama_pas']); ?></strong></td>
                        <td><?php echo htmlspecialchars($data['nomor_rm']); ?></td>
                        <td><span style="color: #64748b;"><?php echo htmlspecialchars($data['alm_pas']); ?></span></td>
                        <td align="center">
                            <button type="button" class="dl-btn-link-blue" title="Lihat Hasil Swab" name="tombol_detailswab" 
                                data-no_daftar="<?php echo htmlspecialchars($data['no_daftar']); ?>"
                                data-nama_pas="<?php echo htmlspecialchars($data['nama_pas']); ?>"
                                data-tgl_periksa="<?php echo date('d-m-Y', strtotime($data['tgl_periksa'])); ?>"
                                data-nomor_rm="<?php echo htmlspecialchars($data['nomor_rm']); ?>"
                                data-nm_dokter="<?php echo htmlspecialchars($data['nm_dokter']); ?>"
                                data-lhr_pas="<?php echo htmlspecialchars($data['tpt_lahir']); ?>, <?php echo date('d-m-Y', strtotime($data['lhr_pas'])); ?>"					 				
                                data-toggle="modal" data-target="#detail_swab">Lihat Hasil
                            </button>
                        </td>
                        <td><?php echo date('d-m-Y',strtotime($data['tgl_periksa'])); ?></td>
                        <td align="center">
                            <div style="display: flex; gap: 4px; justify-content: center;">
                                <a href="pages_cetak_surat/cetak_swab.php?no_daftar=<?php echo $data['no_daftar']; ?>" target="_blank" class="dl-btn-dark" title="Cetak Hasil Swab">
                                    <i class="fas fa-print"></i>
                                </a>
                                <button class="dl-btn-danger" title="Hapus Data" id="tombol_hapus" name="tombol_hapus" data-id="<?php echo $data['no']; ?>" data-nama="<?php echo htmlspecialchars($data['nama_pas']); ?>">
                                    <i class="fas fa-trash"></i>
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

<!-- Modal Detail Hasil Swab -->
<div class="modal fade" id="detail_swab" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-vial" style="color: #0ea5e9;"></i> Detail Hasil Laborat / Swab</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
                    <div class="row">
                        <div class="col-md-6">
                            <table border="0" cellpadding="4" style="font-size: 13px; color: #334155;">
                                <tr>
                                    <td style="width: 130px;"><b>No Reg</b></td>
                                    <td style="width: 10px;"><b>:</b></td>
                                    <td id="no_daftardetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                                <tr>
                                    <td><b>Tanggal Periksa</b></td>
                                    <td><b>:</b></td>
                                    <td id="tgl_periksadetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                                <tr>
                                    <td><b>Nama Pasien</b></td>
                                    <td><b>:</b></td>
                                    <td id="nama_pasdetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table border="0" cellpadding="4" style="font-size: 13px; color: #334155;">
                                <tr>
                                    <td style="width: 130px;"><b>TTL</b></td>
                                    <td style="width: 10px;"><b>:</b></td>
                                    <td id="lhr_pasdetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                                <tr>
                                    <td><b>No RM</b></td>
                                    <td><b>:</b></td>
                                    <td id="nomor_rmdetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                                <tr>
                                    <td><b>Dokter</b></td>
                                    <td><b>:</b></td>
                                    <td id="nm_dokterdetail" style="color: #0f172a; font-weight: 500; font-style: italic;"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" style="font-size: 13px;">
                        <thead style="background: #e2e8f0; color: #334155;">
                            <tr>
                                <th>Jenis Pemeriksaan</th>
                                <th>Hasil Pemeriksaan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="data_detailswab">
                            <!-- diisi dengan ajax jquery -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="dl-btn-dark" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTables with hidden defaults
    var table = $('#tabel_swab').DataTable({
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[1, "desc"]],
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

    $("button[name='tombol_detailswab']").click(function() {
        var no_daftar = $(this).data("no_daftar");
        var tgl_periksa = $(this).data("tgl_periksa");
        var nomor_rm = $(this).data("nomor_rm");
        var nama_pas = $(this).data("nama_pas");
        var lhr_pas = $(this).data("lhr_pas");
        var nm_dokter = $(this).data("nm_dokter");
        
        $("#no_daftardetail").html(no_daftar);
        $("#tgl_periksadetail").html(tgl_periksa);
        $("#nomor_rmdetail").html(nomor_rm);
        $("#nama_pasdetail").html(nama_pas);
        $("#lhr_pasdetail").html(lhr_pas);
        $("#nm_dokterdetail").html(nm_dokter);
        
        $("#data_detailswab").html("");
        $.ajax({
            type: "GET",
            url: "ajax/detail.php?page=swab",
            data: "no_daftar="+no_daftar,
            success : function(data) {
                var objData = JSON.parse(data);
                $.each(objData, function(key,val){
                    var baris_baru = '';
                    baris_baru += '<tr>';
                    baris_baru += '<td class="text-left">'+val.nm_lab+'</td>';
                    baris_baru += '<td class="text-left"><strong>'+val.hasil_lab+'</strong></td>';
                    baris_baru += '<td class="text-left">'+(val.keterangan || "-")+'</td>';
                    baris_baru += '</tr>';

                    $("#data_detailswab").append(baris_baru);
                });
            }
        });
    });

    $("button[name='tombol_hapus']").click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        
        Swal.fire({
          title: 'Apakah anda yakin?',
          text: 'akan menghapus Surat Keterangan Hasil Swab atas nama '+nama+'?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#ef4444',
          cancelButtonColor: '#94a3b8',
          confirmButtonText: 'Ya, Hapus!'
        }).then((hapus) => {
          if (hapus.value) {
            $.ajax({
              type: "POST",
              url: "ajax/hapus.php?page=swab",
              data: "id="+id,
              success: function(hasil) {
                flashSnackbar("Data Berhasil Dihapus", "success");
                setTimeout(function() {
                    location.reload();
                }, 1500);
              }
            });
          }
        });
    });
});
</script>
