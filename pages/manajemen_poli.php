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
    <div class="page-title">Manajemen Poli</div>
    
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
                <input type="text" id="customSearch" class="form-control form-control-sm" placeholder="Cari Nama Poli..." style="padding-right: 32px; border-color: #e2e8f0; box-shadow: none;">
                <i class="fas fa-search" style="position: absolute; right: 12px; top: 11px; color: #94a3b8; font-size: 13px;"></i>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center mb-3">
            <button class="btn-primary-custom" data-toggle="modal" data-target="#tambah_poli" id="btn_tambah_poli">
                + Tambah Poli
            </button>
        </div>

        <div class="table-responsive table-wrapper-custom">
            <table id="tabel_poli" class="table display" style="width:100%; margin: 0;">
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Nama Poli</th>
                        <th>Daftar Dokter</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $query_tampil = "SELECT * FROM tbl_poli ORDER BY id_poli ASC";
                    $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    $no = 1;
                    while($data = mysqli_fetch_array($sql_tampil)) {
                ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['nama_poli']; ?></td>
                            <td>
                                <?php
                                $id_poli_loop = $data['id_poli'];
                                $qdok = mysqli_query($conn, "SELECT nm_dokter FROM dokter WHERE id_poli='$id_poli_loop'");
                                $doctors = [];
                                while($dd = mysqli_fetch_array($qdok)) {
                                    $doctors[] = "<span class='badge badge-light' style='border: 1px solid #cbd5e1; color: #334155; margin-right: 4px; font-weight: 500;'>".$dd['nm_dokter']."</span>";
                                }
                                if(empty($doctors)) {
                                    echo "<span class='text-muted' style='font-size: 13px; font-style: italic;'>Belum ada dokter</span><br>";
                                } else {
                                    echo implode(" ", $doctors) . "<br>";
                                }
                                ?>
                                <button type="button" class="btn btn-sm btn-link btn-tambah-dokter" data-toggle="modal" data-target="#modal_tambah_dokter" data-idpoli="<?php echo $id_poli_loop; ?>" data-namapoli="<?php echo htmlspecialchars($data['nama_poli']); ?>" style="padding: 0; font-size: 12px; margin-top: 4px; color: #3b82f6; background: transparent; border: none; outline: none; cursor: pointer;"><i class="fas fa-plus"></i> Tambah Dokter</button>
                            </td>
                            <td class="text-center">
                                <button class="action-btn btn-edit-poli" data-id="<?php echo $data['id_poli']; ?>" data-nama="<?php echo $data['nama_poli']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn btn-hapus-poli" data-id="<?php echo $data['id_poli']; ?>" data-nama="<?php echo $data['nama_poli']; ?>" title="Hapus" style="color: #ef4444;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div id="customInfo" style="font-size: 13px; color: #64748b;"></div>
            <div id="customPagination" class="d-flex align-items-center"></div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Poli -->
<div class="modal fade" id="tambah_poli" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
      <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 16px 24px;">
        <h5 class="modal-title" id="modal_title" style="font-weight: 600; color: #0f172a; font-size: 18px;">Tambah Poli</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form_poli">
          <div class="modal-body" style="padding: 24px;">
            <input type="hidden" name="id_poli" id="id_poli" value="">
            <div class="form-group mb-0">
                <label for="nama_poli" style="font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 8px;">Nama Poli</label>
                <input type="text" class="form-control" id="nama_poli" name="nama_poli" required autocomplete="off" style="border-color: #cbd5e1; border-radius: 6px; padding: 10px 14px; font-size: 13px;">
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background: #f1f5f9; color: #475569; border: none; font-weight: 500; font-size: 13px; padding: 8px 16px;">Batal</button>
            <button type="submit" class="btn btn-primary" id="btn_simpan" style="background: #007bff; border: none; font-weight: 500; font-size: 13px; padding: 8px 16px;">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Dokter -->
<div class="modal fade" id="modal_tambah_dokter" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 650px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">Tambah Data Dokter</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form id="form_dokter_modal" novalidate>
          <input type="hidden" id="mdl_id_poli" name="id_poli">
          
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Kode Dokter</label>
                <input type="text" class="form-control" id="mdl_kd_dokter" placeholder="Terisi otomatis" disabled style="border: 1px solid #e5e7eb; box-shadow: none; background-color: #f3f4f6; color: #6b7280; cursor: not-allowed;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Poli Tujuan</label>
                <input type="text" class="form-control" id="mdl_nama_poli_display" disabled style="border: 1px solid #e5e7eb; box-shadow: none; background-color: #f3f4f6; color: #6b7280; cursor: not-allowed;">
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Nama Dokter</label>
                <input type="text" class="form-control" id="mdl_nm_dokter" placeholder="Masukkan nama dokter" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Jenis Kelamin</label>
                <select class="form-control" id="mdl_jk" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 8px 10px; box-shadow: none; height: 38px; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tempat Lahir</label>
                <input type="text" class="form-control" id="mdl_tempat_lahir" placeholder="Masukkan tempat lahir" style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Lahir</label>
                <input type="date" class="form-control" id="mdl_tgl_lahir" style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">No. HP</label>
                <input type="number" class="form-control" id="mdl_no_hp" placeholder="Masukkan nomor HP" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Spesialisasi</label>
                <input type="text" class="form-control" id="mdl_spesialisasi" placeholder="Masukkan spesialisasi" style="border: 1px solid #e5e7eb; box-shadow: none;" required>
            </div>
          </div>
          
          <div class="form-group mb-3">
              <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Alamat Lengkap</label>
              <textarea class="form-control" id="mdl_alamat" rows="2" placeholder="Masukkan alamat dokter" style="border: 1px solid #e5e7eb; box-shadow: none; font-size: 12px; resize: none;"></textarea>
          </div>
          
          <div class="form-group mb-4">
              <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">SIP / NIP (Opsional)</label>
              <input type="text" class="form-control" id="mdl_sip" placeholder="Masukkan SIP atau NIP" style="border: 1px solid #e5e7eb; box-shadow: none;">
          </div>
          
          <div class="d-flex justify-content-end mt-4 pt-3" style="border-top: 1px solid #f3f4f6; gap: 8px;">
              <button type="button" class="btn" data-dismiss="modal" style="background: white; border: 1px solid #e5e7eb; color: #374151; font-weight: 500; font-size: 13px; padding: 8px 16px; border-radius: 6px;">Batal</button>
              <button type="submit" id="btn_simpan_dokter_mdl" class="btn" style="background: #0ea5e9; color: white; font-weight: 500; font-size: 13px; padding: 8px 24px; border-radius: 6px; border: none;">Simpan Dokter</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#tabel_poli').DataTable({
            "pageLength": 10,
            "ordering": false,
            "info": true
        });

        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });
        
        $('#customLength').on('change', function() {
            table.page.len(parseInt($(this).val())).draw();
        });

        function updateCustomPagination() {
            var info = table.page.info();
            
            // Clear customInfo just in case
            $('#customInfo').html('');
            
            var paginationHtml = '';
            
            // 'Page X of Y' text right next to buttons
            paginationHtml += '<span style="font-weight: 600; font-size: 13px; color: #0f172a; margin-right: 15px; display: inline-flex; align-items: center;">Page ' + (info.page + 1) + ' of ' + (info.pages === 0 ? 1 : info.pages) + '</span>';
            
            // First button
            paginationHtml += '<button class="custom-paginate-btn first-btn" ' + (info.page === 0 ? 'disabled' : '') + '>&laquo;</button>';
            // Prev button
            paginationHtml += '<button class="custom-paginate-btn prev-btn" ' + (info.page === 0 ? 'disabled' : '') + '>&lsaquo;</button>';
            // Next button
            paginationHtml += '<button class="custom-paginate-btn next-btn" ' + ((info.page === info.pages - 1 || info.pages === 0) ? 'disabled' : '') + '>&rsaquo;</button>';
            // Last button
            paginationHtml += '<button class="custom-paginate-btn last-btn" ' + ((info.page === info.pages - 1 || info.pages === 0) ? 'disabled' : '') + '>&raquo;</button>';
            
            $('#customPagination').html(paginationHtml);
        }
        
        table.on('draw', function() {
            updateCustomPagination();
        });
        
        updateCustomPagination();
        
        $('#customPagination').on('click', '.first-btn:not([disabled])', function() {
            table.page('first').draw('page');
        });
        
        $('#customPagination').on('click', '.prev-btn:not([disabled])', function() {
            table.page('previous').draw('page');
        });
        
        $('#customPagination').on('click', '.next-btn:not([disabled])', function() {
            table.page('next').draw('page');
        });
        
        $('#customPagination').on('click', '.last-btn:not([disabled])', function() {
            table.page('last').draw('page');
        });

        $('#btn_tambah_poli').click(function() {
            $('#id_poli').val('');
            $('#nama_poli').val('');
            $('#modal_title').text('Tambah Poli');
        });

        $(document).on('click', '.btn-edit-poli', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            $('#id_poli').val(id);
            $('#nama_poli').val(nama);
            $('#modal_title').text('Edit Poli');
            $('#tambah_poli').modal('show');
        });

        $('#form_poli').submit(function(e) {
            e.preventDefault();
            var id = $('#id_poli').val();
            var nama = $('#nama_poli').val();
            
            $.ajax({
                url: 'ajax/simpan_poli.php',
                type: 'POST',
                data: {id_poli: id, nama_poli: nama},
                success: function(response) {
                    if (response == 'sukses') {
                        Swal.fire({
                            title: 'Berhasil',
                            text: 'Data poli berhasil disimpan',
                            type: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.value) {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan data', 'error');
                    }
                }
            });
        });

        $(document).on('click', '.btn-hapus-poli', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');

            Swal.fire({
                title: '',
                html: `
                    <div style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Poli</h5>

                        </div>
                        <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                            Apakah Anda yakin ingin menghapus <b>${nama}</b>? Data yang telah dihapus tidak dapat dikembalikan.
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                            <button type="button" class="custom-swal-cancel" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; margin-right: 8px;" onclick="Swal.close()">Batal</button>
                            <button type="button" class="custom-swal-confirm" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 8px 24px; font-size: 13px; font-weight: 500; cursor: pointer;" onclick="Swal.clickConfirm()">Hapus</button>
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                showCancelButton: false,
                showCloseButton: false,
                padding: '24px',
                width: '500px',
                customClass: 'custom-hapus-swal',
                preConfirm: () => {
                    return true;
                }
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: 'ajax/hapus_poli.php',
                        type: 'POST',
                        data: {id_poli: id},
                        success: function(response) {
                            if (response == 'sukses') {
                                Swal.fire({
                                    title: 'Berhasil',
                                    text: 'Poli berhasil dihapus',
                                    type: 'success',
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK'
                                }).then((result) => {
                                    if (result.value) {
                                        window.location.reload();
                                    }
                                });
                            } else {
                                Swal.fire('Gagal', 'Terjadi kesalahan saat menghapus data', 'error');
                            }
                        }
                    });
                }
            });
        });
        
        // Handle opened modal Tambah Dokter
        $(document).on('click', '.btn-tambah-dokter', function() {
            var id_poli = $(this).data('idpoli');
            var nama_poli = $(this).data('namapoli');
            
            // reset form
            $('#form_dokter_modal')[0].reset();
            
            // set poli info
            $('#mdl_id_poli').val(id_poli);
            $('#mdl_nama_poli_display').val(nama_poli);
        });
        
        // Handle submit Tambah Dokter
        $('#form_dokter_modal').submit(function(e) {
            e.preventDefault();
            
            var nm_dokter = $("#mdl_nm_dokter").val();
            var no_hp = $("#mdl_no_hp").val();
            var spesialisasi = $("#mdl_spesialisasi").val();
            var id_poli = $("#mdl_id_poli").val();
            
            if(nm_dokter == "") {
                $("#mdl_nm_dokter").focus();
                Swal.fire('Data Belum Lengkap', 'Silakan isi nama dokter', 'warning');
                return;
            } else if (no_hp == "") {
                $("#mdl_no_hp").focus();
                Swal.fire('Data Belum Lengkap', 'Silakan isi nomor HP dokter', 'warning');
                return;
            } else if (spesialisasi == "") {
                $("#mdl_spesialisasi").focus();
                Swal.fire('Data Belum Lengkap', 'Silakan isi spesialisasi', 'warning');
                return;
            }
            
            var btn = $('#btn_simpan_dokter_mdl');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            
            var kode = $("#mdl_kd_dokter").val();
            var jk = $("#mdl_jk").val();
            var tempat_lahir = $("#mdl_tempat_lahir").val();
            var tgl_lahir = $("#mdl_tgl_lahir").val();
            var alamat = $("#mdl_alamat").val();
            var sip = $("#mdl_sip").val();
            
            $.ajax({
                type: "POST",
                url: "ajax/simpan_dokter.php",
                data: "nm_dokter="+nm_dokter+"&kode="+kode+"&jk="+jk+"&sip="+sip+"&tempat_lahir="+tempat_lahir+"&tgl_lahir="+tgl_lahir+"&alamat="+alamat+"&no_hp="+no_hp+"&spesialisasi="+spesialisasi+"&id_poli="+id_poli,
                success: function(hasil) {
                    btn.prop('disabled', false).html('Simpan Dokter');
                    if(hasil == "berhasil") {
                        Swal.fire({
                            title: 'Berhasil',
                            text: 'Data dokter berhasil ditambahkan',
                            type: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.value) {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire('Gagal', 'Terjadi kesalahan: ' + hasil, 'error');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html('Simpan Dokter');
                    Swal.fire('Gagal', 'Koneksi ke server bermasalah', 'error');
                }
            });
        });
        
    });
</script>
