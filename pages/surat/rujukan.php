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
    <div class="dl-page-title">Data Surat Rujukan</div>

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
                
                <button type="button" class="btn-primary-custom" onclick="$('#modal_tambah_rujukan').modal('show');" title="Tambah Data Rujukan">
                    <i class="fas fa-plus mr-1"></i> Tambah Surat Rujukan
                </button>
            </div>
        </div>

        <!-- Main Card -->
        <div class="table-responsive table-wrapper-custom">
            <table id="tabel_rujukan" class="table display" style="width: 100%;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="font-size:13px; font-weight:600; color:#475569; width: 3%;">#</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">No Surat</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">Nama Pasien</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">RM</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">Alamat</th>
                        <th style="font-size:13px; font-weight:600; color:#475569; text-align: center;">Hasil Periksa</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">Tgl Periksa</th>
                        <th style="font-size:13px; font-weight:600; color:#475569;">Tujuan Rujuk</th>
                        <th style="font-size:13px; font-weight:600; color:#475569; text-align: center;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query_tampil = "SELECT * FROM tbl_rujuk ORDER BY no DESC";
                        $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                        while($data = mysqli_fetch_array($sql_tampil)) {
                    ?>
                    <tr style="font-size: 13px;">
                        <td><?php echo $data['no']; ?>.</td>
                        <td><?php echo htmlspecialchars($data['no_surat']); ?></td>
                        <td><strong><?php echo htmlspecialchars($data['nama_pas']); ?></strong></td>
                        <td><?php echo htmlspecialchars($data['nomor_rm']); ?></td>
                        <td><span style="color: #64748b;"><?php echo htmlspecialchars($data['alm_pas']); ?></span></td>
                        <td align="center">
                            <button type="button" class="dl-btn-link-blue" title="Lihat Hasil Pemeriksaan" name="tombol_detailttv" 
                                data-no_daftar="<?php echo htmlspecialchars($data['no_daftar']); ?>"
                                data-nama_pas="<?php echo htmlspecialchars($data['nama_pas']); ?>"
                                data-tgl_periksa="<?php echo date('d-m-Y', strtotime($data['tgl_periksa'])); ?>"
                                data-nomor_rm="<?php echo htmlspecialchars($data['nomor_rm']); ?>"
                                data-lhr_pas="<?php echo htmlspecialchars($data['tpt_lahir']); ?>, <?php echo date('d-m-Y', strtotime($data['lhr_pas'])); ?>"
                                data-subjektive="<?php echo htmlspecialchars($data['subjektive']); ?>"
                                data-objektive="<?php echo htmlspecialchars($data['objektive']); ?>"
                                data-assesment="<?php echo htmlspecialchars($data['assesment']); ?>"
                                data-plan="<?php echo htmlspecialchars($data['plan']); ?>"
                                data-obat="<?php echo htmlspecialchars($data['obat']); ?>"
                                data-tindakan="<?php echo htmlspecialchars($data['tindakan']); ?>"
                                data-laborat="<?php echo htmlspecialchars($data['laborat']); ?>"
                                data-diagnosa="<?php echo htmlspecialchars($data['diagnosa']); ?>"
                                data-toggle="modal" data-target="#detail_ttv">Hasil Pemeriksaan
                            </button>
                        </td>
                        <td><?php echo date('d-m-Y / H:i',strtotime($data['tgl_periksa'])); ?></td>
                        <td><strong style="color: #0369a1;"><?php echo htmlspecialchars($data['rs_tujuan']); ?></strong></td>
                        <td align="center">
                            <div style="display: flex; gap: 4px; justify-content: center;">
                                <a href="pages_cetak_surat/cetak_rujukan.php?no_daftar=<?php echo $data['no_daftar']; ?>" target="_blank" class="custom-action-btn btn-print" title="Cetak Surat">
                                    <i class="fas fa-print"></i>
                                </a>
                                <button class="custom-action-btn btn-edit" title="Edit Data" id="tombol_edit" name="tombol_edit" data-id="<?php echo htmlspecialchars($data['no_surat']); ?>"><i class="fas fa-edit"></i></button>
                                <button class="custom-action-btn custom-btn-delete" style="width: 32px !important; height: 32px !important; padding: 0 !important; background-color: #ef4444 !important; color: #ffffff !important; border-radius: 6px !important; border: none !important;" title="Hapus Data" id="tombol_hapus" name="tombol_hapus" data-id="<?php echo $data['no']; ?>" data-nama="<?php echo htmlspecialchars($data['nama_pas']); ?>">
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



<!-- Modal Detail Pemeriksaan -->
<div class="modal fade" id="detail_ttv" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-file-medical-alt" style="color: #ef4444;"></i> Detail Hasil Periksa Surat Rujukan</h5>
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
                                    <td style="width: 150px;"><b>No Reg</b></td>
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
                                    <td style="width: 150px;"><b>TTL</b></td>
                                    <td style="width: 10px;"><b>:</b></td>
                                    <td id="lhr_pasdetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
                                <tr>
                                    <td><b>No RM</b></td>
                                    <td><b>:</b></td>
                                    <td id="nomor_rmdetail" style="color: #0f172a; font-weight: 500;"></td>
                                </tr>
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



                <h6 style="font-weight: 600; font-size: 14px; color: #1e293b; margin-bottom: 12px;">Tanda-Tanda Vital (TTV)</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-striped" style="font-size: 13px;">
                        <thead style="background: #e2e8f0; color: #334155;">
                            <tr>
                                <th class="text-center">Tek Darah</th>
                                <th class="text-center">Nadi</th>
                                <th class="text-center">T. Badan</th>
                                <th class="text-center">Berat Badan</th>
                                <th class="text-center">Suhu</th>
                                <th class="text-center">Nadi /mnt</th>
                                <th class="text-center">RR</th>                        
                                <th class="text-center">Spo2</th>
                                <th class="text-center">GCS</th>
                                <th class="text-center">Kesadaran</th>
                            </tr>
                        </thead>
                        <tbody id="data_detailttv">
                            <!-- diisi dengan ajax jquery -->
                        </tbody>
                    </table>
                </div>

                <h6 style="font-weight: 600; font-size: 14px; color: #1e293b; margin-bottom: 12px;">Pemeriksaan Lengkap (SOAP)</h6>
                <div style="background: #ffffff; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <table border="0" cellpadding="6" style="font-size: 13px; color: #334155; width: 100%;">
                        <tr>
                            <td style="width: 140px; vertical-align: top;"><b>Subjektive</b></td>
                            <td style="width: 10px; vertical-align: top;"><b>:</b></td>
                            <td id="subjektive" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Objektive</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="objektive" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Assesment</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="assesment" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Plan</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="plan" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Diagnosa</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="diagnosa" style="color: #b91c1c; font-weight: 600;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Therapy (Obat)</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="obat" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Tindakan</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="tindakan" style="color: #0f172a;"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;"><b>Laboratorium</b></td>
                            <td style="vertical-align: top;"><b>:</b></td>
                            <td id="laborat" style="color: #0f172a;"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="custom-action-btn btn-print" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

</div>
</div>
</div>

<!-- Modal Hapus Data Rujukan -->
<div class="modal fade" id="modal_hapus_rujukan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 28px 24px; text-align: left; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 0;">Hapus Surat Rujukan</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6; line-height: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <p style="font-size: 14px; color: #64748b; margin-bottom: 24px; line-height: 1.6;">
        Data surat rujukan atas nama <strong id="hapus_nama_rujukan" style="color: #1e293b;"></strong> akan dihapus dari sistem.
      </p>
      <input type="hidden" id="id_hapus_rujukan">
      <div class="d-flex justify-content-end" style="gap: 12px;">
        <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Batal</button>
        <button type="button" class="btn" id="btn_konfirmasi_hapus_rujukan" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Hapus</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#tabel_rujukan tbody').on('click', 'button[name="tombol_detailttv"]', function() {
        $("#no_daftardetail").text($(this).data('no_daftar'));
        $("#nama_pasdetail").text($(this).data('nama_pas'));
        $("#tgl_periksadetail").text($(this).data('tgl_periksa'));
        $("#nomor_rmdetail").text($(this).data('nomor_rm'));
        $("#lhr_pasdetail").text($(this).data('lhr_pas'));
        
        $("#subjektive").text($(this).data('subjektive'));
        $("#objektive").text($(this).data('objektive'));
        $("#assesment").text($(this).data('assesment'));
        $("#plan").text($(this).data('plan'));
        $("#diagnosa").text($(this).data('diagnosa'));
        $("#obat").text($(this).data('obat'));
        $("#tindakan").text($(this).data('tindakan'));
        $("#laborat").text($(this).data('laborat'));
    });

    var table = $('#tabel_rujukan').DataTable({
        "pageLength": 10,
        "dom": '<"top">rt<"bottom"><"clear">', 
        "ordering": false
    });

    $('#customSearch').on('keyup', function() { table.search(this.value).draw(); });
    $('#customLength').on('change', function() { table.page.len($(this).val()).draw(); });

    function updateCustomPagination() {
        var info = table.page.info();
        $('#customPageInfo').text('Page ' + (info.page + 1) + ' of ' + info.pages);
        $('#customBtnFirst, #customBtnPrev').prop('disabled', info.page === 0);
        $('#customBtnNext, #customBtnLast').prop('disabled', info.page === info.pages - 1 || info.pages === 0);
    }

    table.on('draw', function () { updateCustomPagination(); });
    updateCustomPagination();

    $('#customBtnFirst').click(function() { table.page('first').draw('page'); });
    $('#customBtnPrev').click(function() { table.page('previous').draw('page'); });
    $('#customBtnNext').click(function() { table.page('next').draw('page'); });
    $('#customBtnLast').click(function() { table.page('last').draw('page'); });

    $('#tabel_rujukan tbody').on('click', 'button[name="tombol_hapus"]', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        
        $("#id_hapus_rujukan").val(id);
        $("#hapus_nama_rujukan").text(nama);
        $("#modal_hapus_rujukan").modal('show');
    });

    $(document).on("click", "#btn_konfirmasi_hapus_rujukan", function() {
        var id = $("#id_hapus_rujukan").val();
        var btn = $(this);
        btn.prop("disabled", true).text("Menghapus...");
        
        $.ajax({
            type: "POST",
            url: "ajax/hapus.php?page=rujukan",
            data: "id="+id,
            success: function(hasil) {
                $("#modal_hapus_rujukan").modal('hide');
                flashSnackbar("Data Berhasil Dihapus", "success");
                setTimeout(function() {
                    location.reload();
                }, 1000);
            },
            error: function() {
                btn.prop("disabled", false).text("Hapus");
                flashSnackbar("Gagal menghapus data", "error");
            }
        });
    });

    $('#tabel_rujukan tbody').on('click', 'button[name="tombol_edit"]', function() {
        var id = $(this).data('id');
        $.ajax({
            type: "POST",
            url: "ajax/get_rujukan.php",
            data: { id: id },
            dataType: "json",
            success: function(response) {
                if(response.status === 'success') {
                    var data = response.data;
                    $("#edit_no_surat").val(data.no_surat);
                    $("#edit_tgl_periksa").val(data.tgl_periksa);
                    $("#edit_sip").val(data.sip);
                    $("#display_edit_no_surat").text(data.no_surat);
                    
                    $("#edit_nama_pas").val(data.nama_pas);
                    $("#edit_nomor_rm").val(data.nomor_rm);
                    $("#edit_jk_pas").val(data.jk_pas);
                    $("#edit_alm_pas").val(data.alm_pas);
                    $("#edit_tpt_lahir").val(data.tpt_lahir);
                    $("#edit_lhr_pas").val(data.lhr_pas);
                    $("#edit_pekerjaan").val(data.pekerjaan);
                    $("#edit_nm_dokter").val(data.nm_dokter);
                    $("#edit_dr_tujuan").val(data.dr_tujuan);
                    $("#edit_rs_tujuan").val(data.rs_tujuan);
                    
                    $("#edit_berat_badan").val(data.berat_badan);
                    $("#edit_tinggi_badan").val(data.tinggi_badan);
                    $("#edit_temp").val(data.temp);
                    $("#edit_tekanan_darah").val(data.tekanan_darah);
                    $("#edit_nadi").val(data.nadi);
                    $("#edit_nafas").val(data.nafas);
                    $("#edit_saturasi").val(data.saturasi);
                    $("#edit_gcs").val(data.gcs);
                    $("#edit_kesadaran").val(data.kesadaran);
                    
                    $("#edit_subjektive").val(data.subjektive);
                    $("#edit_objektive").val(data.objektive);
                    $("#edit_assesment").val(data.assesment);
                    $("#edit_plan").val(data.plan);
                    $("#edit_diagnosa").val(data.diagnosa);
                    
                    $("#edit_tindakan").val(data.tindakan);
                    $("#edit_obat").val(data.obat);
                    $("#edit_laborat").val(data.laborat);
                    
                    $("#modal_edit_rujukan").modal('show');
                }
            }
        });
    });
});
</script>

<?php include "modal_rujukan.php"; ?>
