<link rel="stylesheet" href="asset/datepicker/datepicker.min.css">
<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dl-page-title { font-size: 20px; font-weight: 600; color: #1e293b; margin-bottom: 24px; }
    .dl-controls-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .dl-length-label { font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap; }
    .dl-length-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center;
        border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px;
        font-size: 13px; color: #1e293b; width: 72px; cursor: pointer; outline: none;
    }
    .dl-search-wrap { position: relative; width: 280px; }
    .dl-search-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none;
    }
    .dl-search-input::placeholder { color: #94a3b8; }
    .dl-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }
    .dl-tambah-row { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 16px; }
    
    .dl-btn-tambah {
        background-color: #007bff; color: #ffffff; border: none; border-radius: 6px;
        padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background-color 0.2s;
        display: inline-flex; align-items: center; text-decoration: none;
    }
    .dl-btn-tambah:hover { background-color: #0056b3; color: #ffffff; text-decoration: none; }
    
    .dl-btn-outline {
        background-color: #ffffff; color: #007bff; border: 1px solid #007bff; border-radius: 6px;
        padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background-color 0.2s;
        display: inline-flex; align-items: center; text-decoration: none;
    }
    .dl-btn-outline:hover { background-color: #f0f9ff; color: #007bff; text-decoration: none; }

    .dl-btn-batal {
        background-color: #94a3b8; color: #ffffff; border: none; border-radius: 6px;
        padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background-color 0.2s;
        display: inline-flex; align-items: center; text-decoration: none;
    }
    .dl-btn-batal:hover { background-color: #64748b; color: #ffffff; text-decoration: none; }

    table.dl-table {
        width: 100%; border-collapse: separate; border-spacing: 0;
        border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 16px; background-color: #ffffff;
    }
    table.dl-table thead th {
        background-color: #f8fafc; color: #475569; font-size: 12px; font-weight: 600;
        padding: 12px 16px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; text-align: left;
    }
    table.dl-table tbody td {
        padding: 12px 16px; font-size: 13px; color: #334155;
        border-bottom: 1px solid #f1f5f9; vertical-align: middle;
    }
    table.dl-table tbody tr:last-child td { border-bottom: none; }
    
    .dl-pill-gender {
        display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 500; margin-top: 4px;
        background-color: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;
    }

    .dl-action-btn-blue {
        background: #007bff; border: 1px solid #007bff; border-radius: 50px;
        height: 28px; padding: 0 16px; font-size: 12px; font-weight: 600; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;
        text-decoration: none; outline: none;
    }
    .dl-action-btn-blue:hover {
        background: #0069d9; border-color: #0062cc; color: #ffffff;
    }
    
    .dl-action-btn-icon {
        background-color: #ffffff; color: #64748b; border: 1px solid #cbd5e1; border-radius: 50%;
        width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; cursor: pointer; margin-left: 4px; outline: none;
    }
    .dl-action-btn-icon:hover { background-color: #f8fafc; color: #1e293b; }

    .dl-pagination-row { display: flex; justify-content: flex-end; align-items: center; font-size: 13px; color: #1e293b; font-weight: 500; gap: 16px; margin-top: 10px; }
    .dl-pagination-btns { display: flex; gap: 4px; }
    .dl-page-btn {
        background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 4px;
        width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;
        color: #64748b; cursor: pointer; transition: all 0.2s; padding: 0; outline: none;
    }
    .dl-page-btn:hover:not(:disabled) { background-color: #f8fafc; border-color: #94a3b8; color: #1e293b; }
    .dl-page-btn:disabled { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc; }

    .dl-form-group { margin-bottom: 16px; }
    .dl-form-label { font-size: 13px; font-weight: 500; color: #475569; margin-bottom: 8px; display: block; text-align: left; }
    
    .dl-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 9px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none; transition: border-color 0.2s;
    }
    .dl-input:focus { border-color: #007bff; }
    
    .dl-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center;
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 9px 30px 9px 12px; font-size: 13px; color: #1e293b;
        outline: none; cursor: pointer; transition: border-color 0.2s;
    }
    .dl-select:focus { border-color: #007bff; }

    .dl-btn-cetak {
        background-color: #007bff; color: #ffffff; border: none; border-radius: 6px;
        padding: 10px 24px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background-color 0.2s;
        display: inline-flex; align-items: center; justify-content: center; width: 100%;
        margin-top: 10px; outline: none;
    }
    .dl-btn-cetak:hover { background-color: #0056b3; color: #ffffff; text-decoration: none; }
    .dl-btn-cetak:focus { outline: none; }
</style>

<div class="page-content bg-white p-4" style="border-radius: 12px; min-height: 100%;">
    <h4 class="dl-page-title">Data Pendaftaran Pasien</h4>

    <div class="dl-controls-row">
        <div style="display: flex; align-items: center;">
            <span class="dl-length-label">Jumlah per Halaman</span>
            <select id="dlLength" class="dl-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dl-search-wrap">
            <input type="text" id="dlSearch" class="dl-search-input" placeholder="Cari Data Pasien Terdaftar">
            <i class="fas fa-search dl-search-icon"></i>
        </div>
    </div>

    <div class="dl-tambah-row">
        <button class="dl-btn-outline" data-toggle="modal" data-target="#modalRekapAsuransi">
            <i class="fas fa-file-alt mr-1"></i> Rekap Asuransi
        </button>
    </div>

    <div class="table-responsive">
        <table id="tabel_data_pendaftaran_baru" class="dl-table">
            <thead>
                <tr>
                    <th>Tanggal & No. Reg</th>
                    <th>Nama Pasien</th>
                    <th>No. RM</th>
                    <th>Cara Bayar</th>
                    <th>Alamat</th>
                    <th>Tempat Tgl Lahir</th>
                    <th>No. Handphone</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    // Join ke tbl_pasien untuk mengambil data tempat lahir dan tanggal lahir (lhr_pasien)
                    $query_tampil = "SELECT a.*, p.tpt_lahir, p.lhr_pas as lhr_pasien 
                                     FROM tbl_daftarpasien a 
                                     LEFT JOIN tbl_pasien p ON a.nomor_rm = p.nomor_rm 
                                     ORDER BY a.tgl_daftar DESC";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                ?>
                <tr>
                    <td>
                        <div style="color: #475569; font-weight: 500;"><?php echo date('d-m-Y',strtotime($data['tgl_daftar'])); ?></div>
                        <div style="color: #64748b; font-size: 12px; margin-top: 2px;">REG/<?php echo $data['no_daftar']; ?></div>
                    </td>
                    <td>
                        <div style="color: #1e293b; font-weight: 500;"><?php echo $data['nama_pas']; ?></div>
                        <div class="dl-pill-gender"><?php echo $data['jk_pas']; ?></div>
                    </td>
                    <td style="color: #475569;"><?php echo $data['nomor_rm']; ?></td>
                    <td style="color: #475569;"><?php echo $data['asuransi_pas']; ?></td>
                    <td style="color: #475569;"><?php echo $data['alm_pas']; ?></td>
                    <td style="color: #475569;">
                        <?php 
                            $tempat = $data['tpt_lahir'] ? $data['tpt_lahir'] . ', ' : '';
                            $tgl = $data['lhr_pasien'] ? date('d-m-Y', strtotime($data['lhr_pasien'])) : '';
                            echo $tempat . $tgl;
                        ?>
                    </td>
                    <td style="color: #475569;"><?php echo $data['no_hp']; ?></td>
                    <td class="text-center" style="white-space: nowrap;">
                        <div class="d-flex justify-content-center align-items-center">
                            <button class="dl-action-btn-icon" name="tombol_edit_modern"
                                data-id="<?php echo $data['no_daftar']; ?>"
                                data-nama="<?php echo htmlspecialchars($data['nama_pas'], ENT_QUOTES); ?>"
                                data-nik="<?php echo htmlspecialchars($data['nik'] ?? '', ENT_QUOTES); ?>"
                                data-tpt_lahir="<?php echo htmlspecialchars($data['tpt_lahir'] ?? '', ENT_QUOTES); ?>"
                                data-lhr_pas="<?php echo $data['lhr_pasien'] ?? ''; ?>"
                                data-jk="<?php echo htmlspecialchars($data['jk_pas'], ENT_QUOTES); ?>"
                                data-alm_pas="<?php echo htmlspecialchars($data['alm_pas'] ?? '', ENT_QUOTES); ?>"
                                data-asuransi="<?php echo htmlspecialchars($data['asuransi_pas'] ?? '', ENT_QUOTES); ?>"
                                data-pekerjaan="<?php echo htmlspecialchars($data['pekerjaan'] ?? '', ENT_QUOTES); ?>"
                                data-no_hp="<?php echo htmlspecialchars($data['no_hp'] ?? '', ENT_QUOTES); ?>"
                                data-nomor_rm="<?php echo htmlspecialchars($data['nomor_rm'] ?? '', ENT_QUOTES); ?>"
                                data-alergi="<?php echo htmlspecialchars($data['alergi'] ?? '', ENT_QUOTES); ?>"
                                data-toggle="modal" data-target="#modalEditPasien">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <button type="button" class="dl-action-btn-icon" name="tombol_hapus_modern" onclick="hapusPendaftaranModern('<?php echo $data['no_daftar']; ?>', '<?php echo addslashes($data['nama_pas']); ?>')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="dl-pagination-row">
        <div id="dlPageInfo">Page 1 of 1</div>
        <div class="dl-pagination-btns">
            <button class="dl-page-btn" id="dlBtnFirst"><i class="fas fa-angle-double-left"></i></button>
            <button class="dl-page-btn" id="dlBtnPrev"><i class="fas fa-angle-left"></i></button>
            <button class="dl-page-btn" id="dlBtnNext"><i class="fas fa-angle-right"></i></button>
            <button class="dl-page-btn" id="dlBtnLast"><i class="fas fa-angle-double-right"></i></button>
        </div>
    </div>
</div>

<!-- Modal Hapus Data Pasien -->
<div class="modal fade" id="modalHapusPasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 28px 24px; text-align: left; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h5 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 16px;">Hapus Data Riwayat</h5>
        <p style="font-size: 14px; color: #64748b; margin-bottom: 24px; line-height: 1.6;">
            Anda akan menghapus data pendaftaran pasien <strong id="nama_pasien_hapus" style="color: #1e293b;"></strong>. Semua data transaksi yang berkaitan dengan pasien ini akan ikut terhapus.
        </p>
        <input type="hidden" id="id_pasien_hapus">
        <div class="d-flex justify-content-end" style="gap: 12px;">
            <button type="button" class="btn" data-dismiss="modal" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Batal</button>
            <button type="button" class="btn" id="btn_konfirmasi_hapus_final" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; cursor: pointer;">Hapus</button>
        </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Data Pasien -->
<div class="modal fade" id="modalTambahPasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 650px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="modal-title m-0" style="font-weight: 600; font-size: 17px; color: #111827;">Tambah Data Pasien Baru</h5>
            <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body p-0">
        <form id="form_tambah_pasien" novalidate autocomplete="off">
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
                  <div class="input-group" style="height: 34px; position: relative;">
                      <input type="text" class="form-control" id="tmb_nama_pas" placeholder="Masukkan nama pasien" style="border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;" required>
                      <div class="input-group-append">
                          <button type="button" class="btn btn-primary" style="border-radius: 0 6px 6px 0; font-size: 12px; font-weight: 500; padding: 0 16px; height: 100%; background-color: #007bff; border: none; color: white; display: flex; align-items: center; justify-content: center;" id="btn_cari_asuransi">
                              <i class="fas fa-user-check mr-1"></i> Cek Asuransi
                          </button>
                      </div>
                      <div id="dropdown_hasil_asuransi_tmb" style="display:none; position:absolute; top:100%; left:0; width:100%; z-index:9999; background:#fff; border:1px solid #e2e8f0; border-radius:0 0 6px 6px; border-top:none; max-height:250px; overflow-y:auto; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);"></div>
                  </div>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
                  <input type="text" class="form-control" id="tmb_nik" placeholder="Masukkan 16 digit NIK" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. RM</label>
                  <input type="text" class="form-control" id="tmb_nomor_rm" readonly style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto; background-color: #f8fafc;">
              </div>
          </div>

          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
                  <input type="text" class="form-control" id="tmb_tpt_lahir" placeholder="Tempat Lahir" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
                  <input type="date" class="form-control" id="tmb_tlahir_pas" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
                  <input type="text" class="form-control" id="tmb_no_hp" placeholder="Masukkan no.handphone" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
                  <div class="d-flex align-items-center mt-1">
                      <div class="custom-control custom-radio mr-4">
                          <input type="radio" id="tmb_jk_l" name="tmb_jk_pas" class="custom-control-input" value="Laki-laki" checked>
                          <label class="custom-control-label" for="tmb_jk_l" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
                      </div>
                      <div class="custom-control custom-radio">
                          <input type="radio" id="tmb_jk_p" name="tmb_jk_pas" class="custom-control-input" value="Perempuan">
                          <label class="custom-control-label" for="tmb_jk_p" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
                      </div>
                  </div>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
                  <select class="form-control custom-select" id="tmb_agama" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">Pilih agama pasien</option>
                      <option value="Islam">Islam</option>
                      <option value="Kristen">Kristen</option>
                      <option value="Katolik">Katolik</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Budha">Budha</option>
                      <option value="Konghuchu">Konghuchu</option>
                  </select>
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
                  <select class="form-control custom-select" id="tmb_pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">Pilih pekerjaan pasien</option>
                      <option value="Belum/Tidak Bekerja">Belum/Tidak Bekerja</option>
                      <option value="Mengurus Rumah Tangga">Mengurus Rumah Tangga</option>
                      <option value="Wiraswasta">Wiraswasta</option>
                      <option value="Karyawan BUMD">Karyawan BUMD</option>
                      <option value="Karyawan BUMN">Karyawan BUMN</option>
                      <option value="Karyawan Swasta">Karyawan Swasta</option>
                      <option value="Petani/Pekebun">Petani/Pekebun</option>
                      <option value="Nelayan">Nelayan</option>
                      <option value="PNS">PNS</option>
                      <option value="Pensiunan">Pensiunan</option>
                      <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                      <option value="TNI">TNI</option>
                      <option value="POLRI">POLRI</option>
                      <option value="Guru">Guru</option>
                      <option value="Perawat">Perawat</option>
                      <option value="Bidan">Bidan</option>
                      <option value="Dokter">Dokter</option>
                      <option value="Nakes Lain">Nakes Lain</option>
                      <option value="Lainnya">Lainnya</option>
                  </select>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
                  <input type="text" class="form-control" id="tmb_alm_pas" placeholder="Masukkan alamat pasien" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-3">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat</label>
                  <input type="text" class="form-control" id="tmb_alergi" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="text-right mt-1">
              <button type="submit" class="btn btn-primary" id="btn_simpan_pasienbaru" style="background-color: #007bff; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Tambah</button>
          </div>
        </form>
        </div>
    </div>
  </div>
</div>


<!-- Modal Edit Data Pasien -->
<div class="modal fade" id="modalEditPasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header" style="border-bottom: 1px solid #e2e8f0; padding: 20px 24px;">
        <h5 class="modal-title" style="font-size: 18px; font-weight: 600; color: #1e293b;">
            <i class="fas fa-edit" style="color: #007bff; margin-right: 8px;"></i> Edit Data Pasien
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
          <span aria-hidden="true" style="font-size: 24px;">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 24px;">
        <form id="form_edit_pasien" novalidate autocomplete="off">
          <input type="hidden" id="edt_no_daftar">
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
                  <div class="input-group" style="height: 34px; position: relative;">
                      <input type="text" class="form-control" id="edt_nama_pas" placeholder="Masukkan nama pasien" style="border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;" required>
                      <div class="input-group-append">
                          <button type="button" class="btn btn-primary" style="border-radius: 0 6px 6px 0; font-size: 12px; font-weight: 500; padding: 0 16px; height: 100%; background-color: #007bff; border: none; color: white; display: flex; align-items: center; justify-content: center;" id="btn_cari_asuransi_edit">
                              <i class="fas fa-user-check mr-1"></i> Cek Asuransi
                          </button>
                      </div>
                      <div id="dropdown_hasil_asuransi_edt" style="display:none; position:absolute; top:100%; left:0; width:100%; z-index:9999; background:#fff; border:1px solid #e2e8f0; border-radius:0 0 6px 6px; border-top:none; max-height:250px; overflow-y:auto; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);"></div>
                  </div>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
                  <input type="text" class="form-control" id="edt_nik" placeholder="Masukkan 16 digit NIK" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nomor RM</label>
                  <input type="text" class="form-control" id="edt_nomor_rm" readonly style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto; background-color: #f8fafc; cursor: not-allowed;" required>
              </div>
          </div>

          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
                  <input type="text" class="form-control" id="edt_tpt_lahir" placeholder="Tempat Lahir" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
                  <input type="date" class="form-control" id="edt_tlahir_pas" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
                  <input type="text" class="form-control" id="edt_no_hp" placeholder="Masukkan no.handphone" required maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
                  <div class="d-flex align-items-center mt-1">
                      <div class="custom-control custom-radio mr-4">
                          <input type="radio" id="edt_jk_l" name="edt_jk_pas" class="custom-control-input" value="Laki-laki" checked>
                          <label class="custom-control-label" for="edt_jk_l" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
                      </div>
                      <div class="custom-control custom-radio">
                          <input type="radio" id="edt_jk_p" name="edt_jk_pas" class="custom-control-input" value="Perempuan">
                          <label class="custom-control-label" for="edt_jk_p" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
                      </div>
                  </div>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Cara Bayar / Asuransi</label>
                  <select class="form-control custom-select" id="edt_asuransi_pas" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">-- Pilih --</option>
                      <?php
                      $query_cb = mysqli_query($conn, "SELECT * FROM cara_bayar");
                      while ($cb = mysqli_fetch_array($query_cb)) {
                      ?>
                      <option value="<?=$cb['cara_bayar'];?>"><?=$cb['cara_bayar'];?></option>
                      <?php } ?>
                  </select>
              </div>
              <div class="col-md-6 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
                  <select class="form-control custom-select" id="edt_pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                      <option value="">Pilih pekerjaan pasien</option>
                      <option value="Belum/Tidak Bekerja">Belum/Tidak Bekerja</option>
                      <option value="Mengurus Rumah Tangga">Mengurus Rumah Tangga</option>
                      <option value="Wiraswasta">Wiraswasta</option>
                      <option value="Karyawan BUMD">Karyawan BUMD</option>
                      <option value="Karyawan BUMN">Karyawan BUMN</option>
                      <option value="Karyawan Swasta">Karyawan Swasta</option>
                      <option value="Petani/Pekebun">Petani/Pekebun</option>
                      <option value="Nelayan">Nelayan</option>
                      <option value="PNS">PNS</option>
                      <option value="Pensiunan">Pensiunan</option>
                      <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                      <option value="TNI">TNI</option>
                      <option value="POLRI">POLRI</option>
                      <option value="Guru">Guru</option>
                      <option value="Perawat">Perawat</option>
                      <option value="Bidan">Bidan</option>
                      <option value="Dokter">Dokter</option>
                      <option value="Nakes Lain">Nakes Lain</option>
                      <option value="Lainnya">Lainnya</option>
                  </select>
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-2">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
                  <input type="text" class="form-control" id="edt_alm_pas" placeholder="Masukkan alamat pasien" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="row">
              <div class="col-md-12 form-group mb-3">
                  <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat (Opsional)</label>
                  <input type="text" class="form-control" id="edt_alergi" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
              </div>
          </div>
          
          <div class="text-right mt-1">
              <button type="submit" class="btn btn-primary" id="btn_simpan_editpasien" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Modal Rekap Asuransi -->
<div class="modal fade" id="modalRekapAsuransi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header" style="border-bottom: 1px solid #e2e8f0; padding: 20px 24px;">
        <h5 class="modal-title" style="font-size: 18px; font-weight: 600; color: #1e293b;">Rekap Asuransi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
          <span aria-hidden="true" style="font-size: 24px;">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 24px; min-height: 380px;">
        <?php
            $hari_ini = date("d-m-Y");
            $hari_sem = date("01-m-Y");
        ?>
        <form role="form" method="GET" action="laporan/cetakpasien.php" target="_blank">
            <div class="dl-form-group">
                <label class="dl-form-label">Tanggal Awal</label>
                <div class="position-relative">
                    <input type="text" value="<?php echo $hari_sem; ?>" class="dl-input datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required>
                    <i class="far fa-calendar-alt position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                </div>
            </div>
            
            <div class="dl-form-group">
                <label class="dl-form-label">Tanggal Akhir</label>
                <div class="position-relative">
                    <input type="text" value="<?php echo $hari_ini; ?>" class="dl-input datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required>
                    <i class="far fa-calendar-alt position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                </div>
            </div>
            
            <div class="dl-form-group" style="margin-bottom: 24px;">
                <label class="dl-form-label">Cara Bayar / Insurance</label>
                <select name="asuransi" class="dl-select">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM cara_bayar");
                    while ($dataku = mysqli_fetch_array($query)) {
                    ?>
                    <option value="<?=$dataku['cara_bayar'];?>"><?php echo $dataku['cara_bayar'];?></option>
                    <?php } ?>
                </select>
            </div>
            
            <button type="submit" class="dl-btn-cetak" style="margin-top: 0; width: 100%;">
                <i class="fas fa-print mr-2"></i> Cetak Laporan
            </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="asset/datepicker/bootstrap-datepicker.min.js"></script>
<script>
$(document).ready(function() {
    $(".datepicker").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true,
    });
    var table = $('#tabel_data_pendaftaran_baru').DataTable({
        "destroy": true,
        "pageLength": 10,
        "ordering": false,
        "lengthChange": false,
        "searching": true,
        "info": false,
        "dom": 't',
        "drawCallback": function(settings) {
            var api = this.api();
            var pageInfo = api.page.info();
            var cur = pageInfo.page + 1;
            var tot = pageInfo.pages || 1;
            $('#dlPageInfo').text('Page ' + cur + ' of ' + tot);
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
</script>


<script>

// TAMBAH PASIEN submit
$(document).on("submit", "#form_tambah_pasien", function(e) {
    e.preventDefault();
    var alergiVal = $("#tmb_alergi").val().trim();
    if (alergiVal === '') alergiVal = '-';
    var dataString = {
        nama_pas: $("#tmb_nama_pas").val(),
        nik: $("#tmb_nik").val(),
        tpt_lahir: $("#tmb_tpt_lahir").val(),
        lhr_pas: $("#tmb_tlahir_pas").val(),
        jk_pas: $("input[name='tmb_jk_pas']:checked").val(),
        alm_pas: $("#tmb_alm_pas").val(),
        agama: $("#tmb_agama").val(),
        pekerjaan: $("#tmb_pekerjaan").val(),
        no_hp: $("#tmb_no_hp").val(),
        alergi: alergiVal
    };
    $.ajax({
        type: "POST",
        url: "ajax/simpan_pasien.php",
        data: dataString,
        success: function(hasil) {
            $("#modalTambahPasien").modal('hide');
            Swal.fire({ title: 'Berhasil', text: 'Data Pasien Berhasil Ditambahkan', type: 'success', confirmButtonColor: '#007bff' }).then(() => { window.location.reload(true); });
        },
        error: function() { Swal.fire("Error", "Gagal terhubung ke server", "error"); }
    });
});

// ==========================
// HANDLER: EDIT PASIEN
// ==========================
$(document).on("click", "button[name='tombol_edit_modern']", function() {
    var btn = $(this);
    // Ambil data langsung dari data-* attributes tombol
    $("#edt_no_daftar").val(btn.data('id'));
    $("#edt_nama_pas").val(btn.data('nama'));
    $("#edt_nik").val(btn.data('nik'));
    $("#edt_tpt_lahir").val(btn.data('tpt_lahir'));
    $("#edt_tlahir_pas").val(btn.data('lhr_pas'));
    $("#edt_nomor_rm").val(btn.data('nomor_rm'));
    $("#edt_alm_pas").val(btn.data('alm_pas'));
    $("#edt_alergi").val(btn.data('alergi'));
    $("#edt_no_hp").val(btn.data('no_hp'));
    // Set jenis kelamin
    var jk = btn.data('jk');
    $("input[name='edt_jk_pas']").prop('checked', false);
    $("input[name='edt_jk_pas'][value='" + jk + "']").prop('checked', true);
    // Set asuransi dan pekerjaan (select)
    $("#edt_asuransi_pas").val(btn.data('asuransi'));
    $("#edt_pekerjaan").val(btn.data('pekerjaan'));
});

$(document).on("submit", "#form_edit_pasien", function(e) {
    e.preventDefault();
    var alergiVal = $("#edt_alergi").val().trim();
    if (alergiVal === '') alergiVal = '-';
    var dataString = {
        no_daftar: $("#edt_no_daftar").val(),
        nomor_rm: $("#edt_nomor_rm").val(),
        nama_pas: $("#edt_nama_pas").val(),
        nik: $("#edt_nik").val(),
        tpt_lahir: $("#edt_tpt_lahir").val(),
        tgl_lahir: $("#edt_tlahir_pas").val(),
        jk: $("input[name='edt_jk_pas']:checked").val(),
        alm_pas: $("#edt_alm_pas").val(),
        asuransi_pas: $("#edt_asuransi_pas").val(),
        pekerjaan: $("#edt_pekerjaan").val(),
        no_hp: $("#edt_no_hp").val(),
        alergi: alergiVal
    };
    
    $.ajax({
        type: "POST",
        url: "ajax/edit_pendaftaranpasien.php",
        data: dataString,
        success: function(hasil) {
            $("#modalEditPasien").modal('hide');
            Swal.fire({
                title: 'Berhasil',
                text: 'Data Pasien Berhasil Diubah',
                icon: 'success',
                confirmButtonColor: '#007bff'
            }).then(() => {
                window.location.reload(true);
            });
        },
        error: function() {
            Swal.fire('Error', 'Gagal menyimpan perubahan', 'error');
        }
    });
});

// ==========================
// HANDLER: HAPUS PASIEN
// ==========================
function hapusPendaftaranModern(id, nama) {
    if(typeof id_session !== 'undefined' && id == id_session) {
        alert('Anda tidak bisa menghapus data anda sendiri');
        return;
    }
    // Set data ke dalam modal Hapus
    $("#id_pasien_hapus").val(id);
    $("#nama_pasien_hapus").text(nama);
    // Tampilkan modal
    $("#modalHapusPasien").modal('show');
}

// Handler ketika tombol Hapus di dalam modal diklik
$(document).on("click", "#btn_konfirmasi_hapus_final", function() {
    var id = $("#id_pasien_hapus").val();
    var btn = $(this);
    btn.prop("disabled", true).text("Menghapus...");
    
    $.ajax({
        type: "POST",
        url: "ajax/hapus.php?page=datapendaftaran",
        data: { id: id },
        success: function(hasil) {
            $("#modalHapusPasien").modal('hide');
            Swal.fire('Berhasil', 'Data Berhasil Dihapus', 'success').then(function() {
                window.location.reload(true);
            });
        },
        error: function() {
            btn.prop("disabled", false).text("Hapus");
            Swal.fire('Error', 'Gagal menghapus data', 'error');
        }
    });
});

// ==========================
// HANDLER: DAFTARKAN PASIEN (RAWAT)
// ==========================
$(document).on("click", "button[name='tombol_rawat_modern']", function(e) {
    e.preventDefault();
    var no_daftar = $(this).data("no_daftar");
    
    Swal.fire({
        type: 'question',
        title: 'Lanjut proses perawatan?',
        text: 'Pasien akan dipindahkan ke proses pemeriksaan dokter.',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Lanjutkan',
        cancelButtonText: 'Tidak',
        reverseButtons: true
    }).then((ok) => {
        if (ok.value) {
            $.ajax({
                type: "POST",
                url: "ajax/detail.php?page=rawat",
                data: { no_daftar: no_daftar },
                success: function(hasil) {
                    Swal.fire('Berhasil', 'Pasien telah dirawat', 'success').then((ok) => {
                        if (ok.value) {
                            window.location = '?page=perawatan';
                        }
                    });
                },
                error: function() {
                    Swal.fire('Error', 'Gagal mendaftar', 'error');
                }
            });
        }
    });
});

// ==========================
// HANDLER: CARI PASIEN ASURANSI
// ==========================
var dataPasienAsuransiTmb = [
    <?php 
    $query_asuransi_tmb = "SELECT * FROM tbl_pasien_asuransi ORDER BY nm_pasien ASC";
    $sql_asuransi_tmb = mysqli_query($conn, $query_asuransi_tmb);
    if($sql_asuransi_tmb) {
        while($data = mysqli_fetch_assoc($sql_asuransi_tmb)) {
            echo json_encode($data) . ",\n";
        }
    }
    ?>
];

function fillFormAsuransiTmb(data) {
    $("#tmb_nama_pas").val(data.nm_pasien);
    $("#tmb_nik").val(data.no_ktp);
    $("#tmb_alm_pas").val(data.alamat_pas);
    $("#tmb_agama").val(data.agama);
    $("#tmb_pekerjaan").val(data.pekerjaan);
    $("#tmb_tpt_lahir").val(data.tempat_lahir);
    $("#tmb_tlahir_pas").val(data.tanggal_lahir);
    
    if(data.jk_pas == "Laki-laki" || data.jk_pas == "Laki-Laki") {
        $("input[name='tmb_jk_pas'][value='Laki-laki']").prop("checked", true);
    } else {
        $("input[name='tmb_jk_pas'][value='Perempuan']").prop("checked", true);
    }
    
    $("#dropdown_hasil_asuransi_tmb").hide();
}

$(document).on("click", "#btn_cari_asuransi", function() {
    var searchValue = $("#tmb_nama_pas").val().toLowerCase().trim();
    if(searchValue === "") {
        Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan ketik nama pasien terlebih dahulu!' });
        return;
    }
    
    var matches = dataPasienAsuransiTmb.filter(function(p) {
        return p.nm_pasien && p.nm_pasien.toLowerCase().includes(searchValue);
    });
    
    if (matches.length === 0) {
        $("#dropdown_hasil_asuransi_tmb").hide();
        Swal.fire({
            icon: 'warning',
            title: 'Data Tidak Ditemukan',
            text: 'Data pasien asuransi tidak ada/tidak ditemukan',
            confirmButtonColor: '#0ea5e9'
        });
    } else if (matches.length === 1) {
        fillFormAsuransiTmb(matches[0]);
    } else {
        var html = '';
        matches.forEach(function(data, index) {
            html += `
            <div class="dropdown-item-asuransi-tmb" data-index="${index}" style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; cursor: pointer; transition: background 0.2s;">
                <div style="font-weight: 600; font-size: 13px; color: #0f172a;">${data.nm_pasien}</div>
                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                    <i class="fas fa-id-card"></i> NIK: ${data.no_ktp} | <i class="fas fa-map-marker-alt"></i> ${data.alamat_pas} | <i class="fas fa-shield-alt"></i> ${data.asuransi_pas}
                </div>
            </div>`;
        });
        
        $("#dropdown_hasil_asuransi_tmb").html(html).show();
        
        $(".dropdown-item-asuransi-tmb").hover(
            function() { $(this).css("background-color", "#f8fafc"); },
            function() { $(this).css("background-color", "transparent"); }
        );
        
        $(".dropdown-item-asuransi-tmb").click(function() {
            var idx = $(this).data("index");
            fillFormAsuransiTmb(matches[idx]);
        });
    }
});

$(document).on("click", function(e) {
    if (!$(e.target).closest('#tmb_nama_pas, #btn_cari_asuransi, #dropdown_hasil_asuransi_tmb').length) {
        $("#dropdown_hasil_asuransi_tmb").hide();
    }
});

// ==========================
// HANDLER: CARI PASIEN ASURANSI (EDIT)
// ==========================
function fillFormAsuransiEdt(data) {
    $("#edt_nama_pas").val(data.nm_pasien);
    $("#edt_nik").val(data.no_ktp);
    $("#edt_alm_pas").val(data.alamat_pas);
    $("#edt_asuransi_pas").val(data.asuransi_pas).trigger('change');
    $("#edt_pekerjaan").val(data.pekerjaan).trigger('change');
    $("#edt_tpt_lahir").val(data.tempat_lahir);
    $("#edt_tlahir_pas").val(data.tanggal_lahir);
    
    if(data.jk_pas == "Laki-laki" || data.jk_pas == "Laki-Laki") {
        $("input[name='edt_jk_pas'][value='Laki-laki']").prop("checked", true);
    } else {
        $("input[name='edt_jk_pas'][value='Perempuan']").prop("checked", true);
    }
    
    $("#dropdown_hasil_asuransi_edt").hide();
}

$(document).on("click", "#btn_cari_asuransi_edit", function() {
    var searchValue = $("#edt_nama_pas").val().toLowerCase().trim();
    if(searchValue === "") {
        Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan ketik nama pasien terlebih dahulu!' });
        return;
    }
    
    var matches = dataPasienAsuransiTmb.filter(function(p) {
        return p.nm_pasien && p.nm_pasien.toLowerCase().includes(searchValue);
    });
    
    if (matches.length === 0) {
        $("#dropdown_hasil_asuransi_edt").hide();
        Swal.fire({
            icon: 'warning',
            title: 'Data Tidak Ditemukan',
            text: 'Data pasien asuransi tidak ada/tidak ditemukan',
            confirmButtonColor: '#0ea5e9'
        });
    } else if (matches.length === 1) {
        fillFormAsuransiEdt(matches[0]);
    } else {
        var html = '';
        matches.forEach(function(data, index) {
            html += `
            <div class="dropdown-item-asuransi-edt" data-index="${index}" style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; cursor: pointer; transition: background 0.2s;">
                <div style="font-weight: 600; font-size: 13px; color: #0f172a;">${data.nm_pasien}</div>
                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                    <i class="fas fa-id-card"></i> NIK: ${data.no_ktp} | <i class="fas fa-map-marker-alt"></i> ${data.alamat_pas} | <i class="fas fa-shield-alt"></i> ${data.asuransi_pas}
                </div>
            </div>`;
        });
        
        $("#dropdown_hasil_asuransi_edt").html(html).show();
        
        $(".dropdown-item-asuransi-edt").hover(
            function() { $(this).css("background-color", "#f8fafc"); },
            function() { $(this).css("background-color", "transparent"); }
        );
        
        $(".dropdown-item-asuransi-edt").click(function() {
            var idx = $(this).data("index");
            fillFormAsuransiEdt(matches[idx]);
        });
    }
});

$(document).on("click", function(e) {
    if (!$(e.target).closest('#edt_nama_pas, #btn_cari_asuransi_edit, #dropdown_hasil_asuransi_edt').length) {
        $("#dropdown_hasil_asuransi_edt").hide();
    }
});
</script>