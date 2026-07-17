<style>
    .page-content {
        padding: 0;
        background-color: transparent;
    }
    .page-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 24px;
    }
    .top-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .legend-container {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 13px;
        color: #64748b;
    }
    .btn-filter {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        padding: 4px 12px;
        font-size: 13px;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 500;
    }
    .btn-filter:hover {
        background: #f8fafc;
    }
    .btn-filter.active {
        background: #3b82f6;
        border-color: #3b82f6;
        color: #ffffff;
    }
    .btn-filter.active .legend-dot {
        /* Optionally keep the dot or hide it? We will keep it but maybe it's fine as is */
    }
    .legend-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 5px;
    }
    .btn-outline-custom {
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #007bff;
        background: #ffffff;
        color: #007bff;
        font-weight: 500;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        transition: all 0.2s;
        cursor: pointer;
    }
    .btn-outline-custom:hover { background: #f0f7ff; color: #007bff; text-decoration: none; }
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
    }
    .btn-primary-custom:hover { background: #0069d9; border-color: #0062cc; color: #ffffff; text-decoration: none; }
    .table-container {
        background: transparent;
        padding: 0;
    }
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
    table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: collapse !important;
    }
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
    table.dataTable tbody tr.even td {
        background-color: #f8fafc;
    }
    table.dataTable tbody tr:last-child td {
        border-bottom: none;
    }
    .nama-obat-link {
        color: #475569;
        text-decoration: underline;
        font-weight: 600;
        cursor: pointer;
    }
    .nama-obat-link:hover {
        color: #0ea5e9;
    }
    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        margin: 0 2px;
        transition: all 0.2s;
    }
    .action-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }
    .custom-paginate-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .custom-paginate-btn:hover:not([disabled]) {
        background: #f8fafc;
        color: #0f172a;
    }
    .custom-paginate-btn[disabled] {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<div class="page-content" style="padding: 0 24px 24px 24px;">
    <div class="page-title">Data Obat</div>

    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <span class="mr-3" style="font-size: 14px; font-weight: 500; color: #1e293b;">Jumlah per Halaman</span>
                <select id="customLength" class="form-control" style="width: 70px; border-color: #e2e8f0; box-shadow: none; font-family: Arial, Helvetica, sans-serif; line-height: normal;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="position-relative" style="width: 320px;">
                <input type="text" id="customSearch" class="form-control form-control-sm" placeholder="Cari Kode obat, Nama obat" style="padding-right: 32px; border-color: #e2e8f0; box-shadow: none;">
                <i class="fas fa-search" style="position: absolute; right: 12px; top: 11px; color: #94a3b8; font-size: 13px;"></i>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="legend-container">
                <span style="font-weight: 500; color: #334155; margin-right: 8px;">Tanggal Kadaluarsa</span>
                <div class="btn-filter" data-filter=">=30">
                    <span class="legend-dot" style="background-color: #facc15;"></span> &ge; 30 Hari (0)
                </div>
                <div class="btn-filter" data-filter=">=10">
                    <span class="legend-dot" style="background-color: #f97316;"></span> &ge; 10 Hari (0)
                </div>
                <div class="btn-filter" data-filter="expired">
                    <span class="legend-dot" style="background-color: #ef4444;"></span> Telah Kadaluarsa
                </div>
            </div>
            <div>
                <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Apoteker') { ?>
                <button class="btn-outline-custom mr-2" data-toggle="modal" data-target="#importObat" style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                      <polyline points="17 8 12 3 7 8"></polyline>
                      <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <span>Upload Data Obat</span>
                </button>
                <button class="btn-primary-custom" data-toggle="modal" data-target="#modal_tambah_obat">
                    + Tambah Data
                </button>
                <?php } ?>
            </div>
        </div>

        <div class="table-responsive table-wrapper-custom">
            <table id="tabel_dataobat" class="table display" style="width:100%; margin: 0;">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>No. Batch</th>
                        <th>Exp. Date</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Apoteker') { ?>
                        <th class="text-center">Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query_tampil = "SELECT * FROM tbl_dataobat ORDER BY nm_obat ASC";
                        $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                        while($data = mysqli_fetch_array($sql_tampil)) {
                    ?>
                    <tr>
                        <td><?php echo $data['kd_obat']; ?></td>
                        <td>
                            <span class="nama-obat-link" data-toggle="modal" data-target="#detail_obat"
                                data-kode="<?php echo $data['kd_obat']; ?>"
                                data-nama="<b><?php echo $data['nm_obat']; ?></b>"
                                data-batch="<b><?php echo $data['no_batch']; ?></b>"
                                data-exp="<?php echo tgl_indo($data['exp_obat']); ?>"
                                data-exp_raw="<?php echo $data['exp_obat']; ?>"
                                data-ktg="<?php echo $data['ktg_obat']; ?>"
                                data-bentuk="<?php echo $data['bnt_obat']; ?>"
                                data-satuan="<?php echo $data['sat_obat']; ?>"
                                data-harbel="<?php echo "Rp".number_format($data['hrgbeli_obat'], 0,",", "."); ?>"
                                data-harju="<?php echo "Rp".number_format($data['hrg_obat'], 0,",", "."); ?>"
                                data-stok="<?php echo $data['stk_obat']; ?>"
                                data-supplier="<b><?php echo $data['supplier']; ?></b>"
                                data-minstok="<?php echo $data['minstk_obat']; ?>">
                                <?php echo strtoupper($data['nm_obat']); ?>
                            </span>
                        </td>
                        <td><?php echo $data['no_batch'] ? $data['no_batch'] : '-'; ?></td>
                        <td data-exp="<?php echo $data['exp_obat']; ?>"><?php echo date('d/M/y', strtotime($data['exp_obat'])); ?></td>
                        <td>
                            <div style="font-size: 11px; color: #64748b;">Rp<?php echo number_format($data['hrgbeli_obat'], 0,",", "."); ?></div>
                            <div style="color: #10b981; font-weight: 500;">Rp<?php echo number_format($data['hrg_obat'], 0,",", "."); ?></div>
                        </td>
                        <td>
                            <div><?php echo $data['stk_obat'];?> pcs</div>
                            <?php
                                if($data['stk_obat'] >= '21'){ 
                                    echo "<span class='badge' style='background-color: #dcfce7; color: #166534; font-weight: 500; font-size: 10px; padding: 4px 8px; border-radius: 4px;'>Stok Tersedia</span>";
                                } else if($data['stk_obat'] >= '1' && $data['stk_obat'] <='20'){												
                                    echo "<span class='badge' style='background-color: #fef3c7; color: #92400e; font-weight: 500; font-size: 10px; padding: 4px 8px; border-radius: 4px;'>Hampir Habis</span>";
                                } else if($data['stk_obat'] == '0'){
                                    echo "<span class='badge' style='background-color: #fee2e2; color: #b91c1c; font-weight: 500; font-size: 10px; padding: 4px 8px; border-radius: 4px;'>Stok Habis</span>";
                                }
                            ?>
                        </td>
                        <td><?php echo ucfirst(strtolower($data['sat_obat'])); ?></td>
                        <td><?php echo ucfirst(strtolower($data['ktg_obat'])); ?></td>
                        <td><?php echo $data['supplier'] ? $data['supplier'] : '-'; ?></td>
                        
                        <?php if($_SESSION['posisi_peg'] == 'Admin' || $_SESSION['posisi_peg'] == 'Manager' || $_SESSION['posisi_peg'] == 'Dokter' || $_SESSION['posisi_peg'] == 'Dokter2' || $_SESSION['posisi_peg'] == 'Apoteker') { ?>
                        <td class="text-center">
                            <button class="action-btn" title="Edit" onclick="editObat('<?php echo $data['kd_obat']; ?>')">
                                <i class="fas fa-pen" style="font-size: 11px;"></i>
                            </button>
                            <button class="action-btn" title="Hapus" onclick="hapusObat('<?php echo $data['kd_obat']; ?>', '<?php echo addslashes($data['nm_obat']); ?>')">
                                <i class="fas fa-trash" style="font-size: 11px;"></i>
                            </button>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Custom Pagination -->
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

<!-- Modal import data obat-->
<div class="modal fade" id="importObat" tabindex="-1" role="dialog" aria-labelledby="importObatLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      
      <div class="d-flex justify-content-between align-items-center mb-1">
        <h5 class="modal-title m-0" id="importObatLabel" style="font-weight: 600; color: #111827; font-size: 17px;">Upload Data Obat</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <p style="font-size: 13px; color: #6b7280; margin-bottom: 20px;">Unduh template untuk menambahkan data obat sekaligus</p>
      
      <form action="" method="post" id="form_import" enctype="multipart/form-data">
          <!-- Hidden file input -->
          <input type="file" id="file_import" name="file" accept=".xls,.xlsx" style="display: none;">
          
          <!-- Dashed Area -->
          <div id="drop_area" style="border: 1px dashed #e5e7eb; border-radius: 12px; padding: 30px 15px; text-align: center; background: #f9fafb; margin-bottom: 20px; position: relative; min-height: 160px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
              
              <!-- State 1: Choose File -->
              <div id="state_choose">
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 4px;">Pilih file atau drag & drop</h6>
                  <p style="font-size: 12px; color: #6b7280; margin-bottom: 20px;">Gunakan file dengan format .xlsx</p>
                  
                  <div class="d-flex justify-content-center" style="gap: 8px;">
                      <button type="button" class="btn" style="background: white; border: 1px solid #0ea5e9; color: #0ea5e9; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;" onclick="window.location.href='pages/import_data_obat/download_form_import_data_obat.php?file=form_import_data_obat.xls';">
                          <i class="fas fa-download mr-1"></i> Unduh Template
                      </button>
                      <button type="button" class="btn" id="btn_trigger_file" style="background: #0ea5e9; color: white; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px; border: none;">
                          Upload File
                      </button>
                  </div>
              </div>
              
              <!-- State 2: Success -->
              <div id="state_success" style="display: none;">
                  <div style="width: 80px; height: 80px; background-color: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; position: relative;">
                      <i class="fas fa-cloud" style="color: white; font-size: 48px;"></i>
                      <i class="fas fa-check-circle" style="color: #0ea5e9; font-size: 20px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 3px solid #e0f2fe; border-radius: 50%; background: white;"></i>
                  </div>
                  <h6 style="font-weight: 600; color: #111827; font-size: 13px; margin-bottom: 12px;">Berhasil Upload Data</h6>
                  <button type="button" id="btn_reset_file" class="btn" style="background: white; border: 1px solid #d1d5db; color: #374151; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;">
                      Pilih File Lainnya &nbsp;<i class="fas fa-times text-muted" style="font-size: 11px;"></i>
                  </button>
              </div>

          </div>
          
          <!-- Footer -->
          <div class="d-flex justify-content-between align-items-center">
              <span style="font-size: 12px; color: #6b7280;"><i class="fas fa-info-circle mr-1"></i> Pastikan template terisi</span>
              <button type="submit" id="btn_submit_import" class="btn" style="background: #71717a; color: white; font-weight: 500; font-size: 12px; padding: 6px 20px; border-radius: 6px; border: none; cursor: not-allowed;" disabled>
                  Tambah
              </button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Data Obat -->
<div class="modal fade" id="modal_tambah_obat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 650px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" id="modal_title_obat" style="font-weight: 600; color: #111827; font-size: 17px;">Tambah Data Obat</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form id="form_obat" novalidate>
          <input type="hidden" id="action_type" value="add">
          
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Kode Obat</label>
                <input type="text" class="form-control" id="ip_kdobat" placeholder="Masukkan kode obat" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">No. Batch</label>
                <input type="text" class="form-control" id="ip_nobatch" placeholder="Masukkan No. Batch" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Nama Obat</label>
                <input type="text" class="form-control" id="ip_nmobat" placeholder="Masukkan nama obat" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Kategori Obat</label>
                <select class="form-control" id="ip_ktgobat" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 8px 10px; box-shadow: none; height: 38px; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;" required>
                    <option value="">Pilih kategori obat</option>
                    <option value="GENERIK">Obat Generik</option>
                    <option value="PATEN">Obat Merk Paten</option>
                    <option value="OBAT BEBAS">Obat Bebas</option>
                    <option value="OBAT BEBAS TERBATAS">Obat Bebas Terbatas</option>
                    <option value="OBAT KERAS">Obat Keras</option>
                    <option value="OBAT NARKOTIKA">Obat Gol NARKOTIKA</option>
                    <option value="OBAT FITOFARMAKA">Obat Fitofarmaka</option>
                    <option value="OBAT HERBAL">Obat Herbal</option>
                    <option value="OBAT HERBAL TERSTANDART">Obat Herbal Terstandart (OHT)</option>
                    <option value="OBAT HERBAL JAMU">Obat Herbal Jamu</option>
                </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Bentuk Obat</label>
                <select class="form-control" id="ip_bntobat" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 8px 10px; box-shadow: none; height: 38px; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;" required>
                    <option value="">Pilih bentuk obat</option>
                    <option value="TABLET">Tablet</option>
                    <option value="KAPLET">Kaplet</option>
                    <option value="KAPSUL">Kapsul</option>
                    <option value="SIRUP">Sirup</option>
                    <option value="CAIR">Cair</option>
                    <option value="CAIRAN INFUS">Cairan Infus</option>
                    <option value="SALEP">Salep</option>
                    <option value="GEL">Gel</option>
                    <option value="INHALER">Inhaler</option>
                    <option value="BATANG">Batang</option>
                    <option value="ALKES">Alkes</option>
                    <option value="TETES">Tetes</option>
                    <option value="AMPUL">Ampul</option>
                    <option value="SUPOS">Supositoria</option>
                </select>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Satuan Jual</label>
                <select class="form-control" id="ip_stobat" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 8px 10px; box-shadow: none; height: 38px; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;" required>
                    <option value="">Pilih satuan penjualan obat</option>
                    <option value="TABLET">Tablet</option>
                    <option value="STRIP">Strip</option>
                    <option value="SACHET">Sachet</option>
                    <option value="PCS">Pcs</option>
                    <option value="PAK">Pak</option>
                    <option value="TUBE">Tube</option>
                    <option value="BOTOL">Botol</option>
                    <option value="BATANG">Batang</option>
                    <option value="ALKES">Alkes</option>
                    <option value="TETES">Tetes</option>
                    <option value="AMPUL">Ampul</option>
                    <option value="SUPOS">Supositoria</option>
                </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Harga per Satuan</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="background: white; border: 1px solid #e5e7eb; border-right: none; font-size: 12px; font-weight: 600; color: #111827; border-radius: 6px 0 0 6px; padding: 8px 10px;">Rp.</span>
                    </div>
                    <input type="number" class="form-control" id="ip_hrgobat" placeholder="Masukkan harga obat" style="border: 1px solid #e5e7eb; border-left: none; box-shadow: none;" required>
                </div>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Kadaluarsa</label>
                <input type="date" class="form-control" id="ip_expobat" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Stok Minimal</label>
                <input type="number" class="form-control" id="ip_minstok" placeholder="Masukkan min stok" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Stok Obat</label>
                <input type="number" class="form-control" id="ip_stokobat" placeholder="Masukkan stok" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Nama Supplier</label>
                <select class="form-control" id="ip_supplier" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 8px 10px; box-shadow: none; height: 38px; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;" required>
                    <option value="">Pilih nama supplier</option>
                    <?php 
                        $query_supp = "SELECT * FROM tbl_supplier ORDER BY nama_supp ASC";
                        $sql_supp = mysqli_query($conn, $query_supp);
                        while($s = mysqli_fetch_array($sql_supp)) {
                            echo '<option value="'.$s['nama_supp'].'">'.$s['nama_supp'].'</option>';
                        }
                    ?>
                </select>
            </div>
          </div>
          
          <div class="text-right mt-1">
              <button type="submit" class="btn btn-primary" id="btn_simpan_obat" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_obat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 28px 24px; text-align: left; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h5 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 16px;">Hapus Data Obat</h5>
        <p style="font-size: 14px; color: #64748b; margin-bottom: 24px; line-height: 1.6;">
            Data <strong id="hapus_nama_obat" style="color: #1e293b;"></strong> akan dihapus dari daftar Data Obat.
        </p>
        <div class="d-flex justify-content-end" style="gap: 12px;">
            <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Batal</button>
            <button type="button" class="btn" id="btn_konfirmasi_hapus" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Hapus</button>
        </div>
    </div>
  </div>
</div>

<!-- Custom Snackbar -->
<div id="snackbar" style="visibility: hidden; min-width: 250px; background-color: #16a34a; color: #fff; text-align: left; border-radius: 8px; padding: 12px 20px; position: fixed; z-index: 9999; right: 30px; bottom: 30px; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
  Berhasil tambah data obat
</div>

<script>
    // Custom Snackbar function
    function showSnackbar(message) {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }
    
    // Trigger Edit Modal
    function editObat(kode) {
        // Fetch data based on kode
        $.ajax({
            type: "POST",
            url: "ajax/detail.php?page=obat",
            data: {kd_obat: kode},
            success: function(response) {
                // Assuming detail.php can return JSON, or we can use existing variables if passed
                // For a robust implementation, we ideally fetch the exact row data.
                // Since I can't guarantee ajax/detail.php returns JSON perfectly for this, 
                // I will grab the data from the table row data attributes instead.
            }
        });
    }

	$("button[title='Edit']").click(function(){
        // Get data from the link's data attributes within the same row
        var link = $(this).closest('tr').find('.nama-obat-link');
		var kode = link.data('kode');
        // Extract raw data from HTML formatted attributes
		var nama = link.data('nama').replace(/<\/?b>/g, '');
		var batch = link.data('batch').replace(/<\/?b>/g, '');
        if(batch == '-') batch = '';
		var ktg = link.data('ktg');
		var bentuk = link.data('bentuk');

		var satuan = link.data('satuan');
		var harju = link.data('harju').replace(/[^0-9]/g, '');
		var stok = link.data('stok');
		var supplier = link.data('supplier').replace(/<\/?b>/g, '');
        if(supplier == '-') supplier = '';
		var minstok = link.data('minstok');
        var exp_raw = link.data('exp_raw');
        
        // Convert exp to YYYY-MM-DD
        // The exp format in tgl_indo is "DD Bulan YYYY", harder to parse.
        // We use the raw date from data-exp_raw
        
        $("#modal_title_obat").text("Ubah Data Obat");
        $("#btn_simpan_obat").text("Ubah & Simpan");
        $("#action_type").val("edit");
        
        $("#ip_kdobat").val(kode).prop('readonly', true);
        $("#ip_nmobat").val(nama);
        $("#ip_nobatch").val(batch);
        $("#ip_expobat").val(exp_raw);
        $("#ip_ktgobat").val(ktg);
        $("#ip_bntobat").val(bentuk);
        $("#ip_stobat").val(satuan);
        $("#ip_hrgobat").val(harju);
        $("#ip_stokobat").val(stok);
        $("#ip_minstok").val(minstok);
        $("#ip_supplier").val(supplier);
        
        $("#modal_tambah_obat").modal('show');
	});

    // Reset Add Modal
    $("button[data-target='#modal_tambah_obat']").click(function(){
        $("#form_obat")[0].reset();
        $("#modal_title_obat").text("Tambah Data Obat");
        $("#btn_simpan_obat").text("Tambah");
        $("#action_type").val("add");
        $("#ip_kdobat").prop('readonly', false);
    });

    // Handle Form Submit (Add/Edit)
    $("#form_obat").submit(function(e) {
        e.preventDefault();
        var action = $("#action_type").val();
        var dataString = "nama="+$("#ip_nmobat").val()+"&kode="+$("#ip_kdobat").val()+"&exp="+$("#ip_expobat").val()+"&ktg="+$("#ip_ktgobat").val()+"&bentuk="+$("#ip_bntobat").val()+"&satuan="+$("#ip_stobat").val()+"&harga="+$("#ip_hrgobat").val()+"&stok="+$("#ip_stokobat").val()+"&min_stok="+$("#ip_minstok").val()+"&no_batch="+$("#ip_nobatch").val()+"&nm_supplier="+$("#ip_supplier").val();
        
        var url = action === "add" ? "ajax/simpan_obat.php" : "ajax/edit_obat_modal.php"; 

        $.ajax({
            type: "POST",
            url: url,
            data: dataString,
            success: function(hasil) {
                if (hasil.trim() === "tersimpan") {
                    $("#modal_tambah_obat").modal('hide');
                    flashSnackbar(action === "add" ? "Berhasil tambah data obat" : "Berhasil ubah data obat");
                } else {
                    showSnackbar("Terjadi kesalahan saat menyimpan data.", "error");
                }
            },
            error: function() {
                showSnackbar("Gagal terhubung ke server.", "error");
            }
        });
    });

    // Delete flow
    var deleteId = "";
    function hapusObat(kode, nama) {
        deleteId = kode;
        $("#hapus_nama_obat").text(nama);
        $("#modal_hapus_obat").modal('show');
    }

    $("#btn_konfirmasi_hapus").click(function() {
        $.ajax({
            type: "POST",
            url: "ajax/hapus_obat.php",
            data: "id="+deleteId,
            success: function(hasil) {
                if (hasil.trim() === "berhasil") {
                    $("#modal_hapus_obat").modal('hide');
                    flashSnackbar("Berhasil hapus data obat");
                } else {
                    showSnackbar("Terjadi kesalahan saat menghapus data.", "error");
                }
            },
            error: function() {
                showSnackbar("Gagal terhubung ke server.", "error");
            }
        });
    });

    // Detail Obat
	$(".nama-obat-link").click(function(){
		var kode = $(this).data('kode');
		var nama = $(this).data('nama');
		var batch = $(this).data('batch');
		var exp = $(this).data('exp');
		var ktg = $(this).data('ktg');
		var bentuk = $(this).data('bentuk');
		var satuan = $(this).data('satuan');
		var harbel = $(this).data('harbel');
		var harju = $(this).data('harju');
		var stok = $(this).data('stok');
		var supplier = $(this).data('supplier');
		var minstok = $(this).data('minstok');

		$("#det_kode").html(kode);
		$("#det_nama").html(nama);
		$("#det_batch").html(batch);
		$("#det_kat").html(ktg);
		$("#det_bentuk").html(bentuk);
		$("#det_satuan").html(satuan);
		$("#det_harju").html(harju);
		$("#det_harbel").html(harbel);
		$("#det_mstok").html(minstok);
		$("#det_jstok").html(stok);
		$("#det_supplier").html(supplier);
		$("#det_exp").html("");
		$.ajax({
	      type: "GET",
	      url: "ajax/detail.php?page=expstok_obat",
	      data: "kd_obat="+kode,
	      success: function(data_expstok) {
	        var objData = JSON.parse(data_expstok);
	        $.each(objData, function(key, val) {
	          $("#det_exp").append(val.tgl_exp+" (Stok "+val.stok+")<br>");
	        })
	      }
	    });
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
<script type="text/javascript">
    setTimeout(function () {
        // Closing the alert
        $('#alert').alert('close');
    }, 4000);
</script>
<script>
	$(document).ready(function(){
        var fileInput = $('#file_import');
        var btnSubmit = $('#btn_submit_import');
        
        $('#btn_trigger_file').click(function(){
            fileInput.click();
        });
        
        fileInput.on('change', function(){
            if(this.files && this.files[0]) {
                $('#state_choose').hide();
                $('#state_success').show();
                btnSubmit.prop('disabled', false).css({'background': '#0ea5e9', 'cursor': 'pointer'});
            }
        });
        
        $('#btn_reset_file').click(function(){
            fileInput.val('');
            $('#state_success').hide();
            $('#state_choose').show();
            btnSubmit.prop('disabled', true).css({'background': '#6b7280', 'cursor': 'not-allowed'});
        });

        // Handle form submit
        $("#form_import").on("submit", function(event){  
            event.preventDefault();
            
            var file = fileInput.val();
            if(file=="") {
                Swal.fire('Data Belum Lengkap', 'Maaf, tolong pilih file', 'warning');
                return;
            }

            $.ajax({
                url:"pages/import_data_obat/proses.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,
                beforeSend:function(){
                    $('#importObat').modal('hide');
                },
                success:function(berhasil){
                    flashSnackbar("Berhasil tambah data obat");
                },
                error: function() {
                    showSnackbar("Gagal mengupload data", "error");
                }
            });
        });

        // Filter button interaction
        $('.btn-filter').click(function() {
            var wasActive = $(this).hasClass('active');
            $('.btn-filter').removeClass('active');
            if (!wasActive) {
                $(this).addClass('active');
            }
            table.draw();
        });

        // Custom filtering function
        $.fn.dataTable.ext.search.push(
            function( settings, data, dataIndex ) {
                if ( settings.nTable.id !== 'tabel_dataobat' ) {
                    return true;
                }
                
                var activeFilter = $('.btn-filter.active').data('filter');
                if (!activeFilter) return true;
                
                var row = settings.aoData[dataIndex].nTr;
                if (!row) return true;
                
                var expDateStr = $(row).find('td:eq(3)').data('exp');
                if (!expDateStr) return true;

                var expDate = new Date(expDateStr);
                var today = new Date();
                today.setHours(0,0,0,0);
                
                var diffTime = expDate.getTime() - today.getTime();
                var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

                if (activeFilter === 'expired') {
                    return diffDays <= 0;
                } else if (activeFilter === '>=10') {
                    return diffDays > 0 && diffDays <= 10;
                } else if (activeFilter === '>=30') {
                    return diffDays > 10 && diffDays <= 30;
                }
                return true;
            }
        );

        function updateFilterCounts() {
            var count30 = 0;
            var count10 = 0;
            var countExpired = 0;
            
            var today = new Date();
            today.setHours(0,0,0,0);
            
            if (!table || !table.rows) return;
            
            table.rows().every(function() {
                var row = this.node();
                var expDateStr = $(row).find('td:eq(3)').data('exp');
                if (expDateStr) {
                    var expDate = new Date(expDateStr);
                    var diffTime = expDate.getTime() - today.getTime();
                    var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                    
                    if (diffDays <= 0) {
                        countExpired++;
                    } else if (diffDays > 0 && diffDays <= 10) {
                        count10++;
                    } else if (diffDays > 10 && diffDays <= 30) {
                        count30++;
                    }
                }
            });
            
            $('.btn-filter[data-filter=">=30"]').html('<span class="legend-dot" style="background-color: #facc15;"></span> &le; 30 Hari (' + count30 + ')');
            $('.btn-filter[data-filter=">=10"]').html('<span class="legend-dot" style="background-color: #f97316;"></span> &le; 10 Hari (' + count10 + ')');
            $('.btn-filter[data-filter="expired"]').html('<span class="legend-dot" style="background-color: #ef4444;"></span> Telah Kadaluarsa (' + countExpired + ')');
        }

        // Connect custom search and length to DataTables
        var table = $('#tabel_dataobat').DataTable({ 
            lengthMenu: [[10, 25, 30, 50, 100, -1], [10, 25, 30, 50, 100, "All"]],
            order: [[1, "asc"]],
            retrieve: true,
            initComplete: function(settings, json) {
                $('#customLength').val(this.api().page.len());
            }
        });
        
        updateFilterCounts();
        
        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });
        
        $('#customLength').on('change', function() {
            table.page.len(parseInt($(this).val())).draw();
        });

        // Custom Pagination Binding
        table.on('draw', function() {
            var info = table.page.info();
            var totalPages = info.pages === 0 ? 1 : info.pages;
            $('#customPageInfo').text('Page ' + (info.page + 1) + ' of ' + totalPages);
            $('#btn-first, #btn-prev').prop('disabled', info.page === 0);
            $('#btn-next, #btn-last').prop('disabled', info.page >= info.pages - 1);
        });
        
        $('#btn-first').click(function(){ table.page('first').draw('page'); });
        $('#btn-prev').click(function(){ table.page('previous').draw('page'); });
        $('#btn-next').click(function(){ table.page('next').draw('page'); });
        $('#btn-last').click(function(){ table.page('last').draw('page'); });
	});
</script>
