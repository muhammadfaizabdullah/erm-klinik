<style>
    /* Custom Search Box Classes from Data Pendaftaran */
    .dl-search-wrap { position: relative; width: 280px; float: right; }
    .dl-search-input {
        width: 100% !important; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 36px 7px 12px !important; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none; margin: 0 !important;
        box-sizing: border-box !important;
    }
    .dl-search-input::placeholder { color: #94a3b8; }
    .dl-search-icon { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }

    .dl-action-btn-blue {
        background: #007bff; border: 1px solid #007bff; border-radius: 50px;
        height: 28px; padding: 0 16px; font-size: 12px; font-weight: 600; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;
        text-decoration: none; outline: none;
    }
    .dl-action-btn-blue:hover {
        background: #0069d9; border-color: #0062cc; color: #ffffff;
    }

    /* Fix hover effect for danger dropdown items */
    .dropdown-item.text-danger:hover, .dropdown-item.text-danger:focus {
        background-color: #fee2e2 !important;
        color: #ef4444 !important;
    }

    /* Custom Snackbar CSS */
    #snackbar-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 320px;
    }
    .custom-snackbar {
        display: flex;
        align-items: center;
        padding: 14px 18px;
        border-radius: 8px;
        color: white;
        font-size: 14px;
        font-weight: 500;
        width: 100%;
        animation: fadeIn 0.3s ease-out forwards;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .custom-snackbar.error { background-color: #ef4444; }
    .custom-snackbar.success { background-color: #10b981; }
    .custom-snackbar .icon { margin-right: 12px; font-size: 18px; }
    .custom-snackbar .message { margin-right: 30px; flex: 1; line-height: 1.4; }
    .custom-snackbar .close-wrapper {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.2);
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .custom-snackbar .close-wrapper:hover { background-color: rgba(255, 255, 255, 0.3); }
    @keyframes fadeIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes fadeOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }

    /* SweetAlert Modern Override */
    .swal2-popup { border-radius: 12px !important; }
    .swal2-styled { border-radius: 8px !important; font-weight: 500 !important; }
    
    /* Hide dropdown caret */
    #tabel_datadaftar_baru .dropdown-toggle::after { display: none !important; }

    /* Custom DataTables Pagination matching the screenshot */
    .dataTables_wrapper .dataTables_info {
        font-weight: 600;
        color: #0f172a !important;
        padding-top: 0 !important;
        margin-right: 15px;
        font-size: 13px;
    }
    /* Custom Table Styling exactly like Data Obat */
    .table-wrapper-custom {
        /* Wrapper is now just for layout if needed, no overflow: hidden */
    }
    table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
        width: 100% !important;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background-color: #ffffff;
    }
    table.dataTable thead th:first-child { border-top-left-radius: 7px; }
    table.dataTable thead th:last-child { border-top-right-radius: 7px; }
    table.dataTable tbody tr:last-child td:first-child { border-bottom-left-radius: 7px; }
    table.dataTable tbody tr:last-child td:last-child { border-bottom-right-radius: 7px; }
    table.dataTable thead th, table.dataTable thead td {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        color: #475569;
        font-weight: 600;
        padding: 12px 10px;
        border-top: none;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
    }
    table.dataTable tbody tr:nth-child(even) td,
    table.dataTable tbody tr.even td {
        background-color: #f8fafc !important;
    }
    table.dataTable tbody tr:last-child td {
        border-bottom: none;
    }
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 0 !important;
    }
    .dataTables_wrapper .dataTables_paginate .page-item .page-link {
        border-radius: 6px !important;
        border: 1px solid #f1f5f9;
        color: #64748b;
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: 6px;
        background-color: #ffffff;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        padding: 0;
    }
    .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
    }
    .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
        color: #cbd5e1;
    }
</style>

<div id="snackbar-container"></div>

<div class="page-content bg-white p-4" style="border-radius: 12px; min-height: 100%;">

    
    <!-- Search Section -->
    <h6 style="font-weight: 600; color: #1e293b; font-size: 16px; margin-bottom: 12px;">Cari Data Pendaftaran Pasien</h6>
    <div class="mb-5">
        <div class="position-relative" style="max-width: 400px;">
            <input type="text" class="form-control" placeholder="Cari Data Pasien lama" style="padding-right: 40px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 14px; background-color: #ffffff !important; cursor: pointer !important;" data-toggle="modal" data-target="#modalCariPasien" readonly>
            <i class="fas fa-search position-absolute text-muted" style="right: 15px; top: 50%; transform: translateY(-50%);"></i>
        </div>
    </div>

    <!-- Title -->
    <div class="mb-3">
        <h4 style="font-weight: 600; color: #1e293b; font-size: 16px; margin: 0;">Daftar Pasien Terdaftar</h4>
    </div>

    <!-- Custom Controls (to match Data Pendaftaran) -->
    <div class="dl-controls-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div class="d-flex align-items-center">
            <span class="dl-length-label" style="font-size: 14px; font-weight: 500; color: #1e293b; margin-right: 10px; white-space: nowrap;">Jumlah per Halaman</span>
            <select id="dlLengthBaru" class="dl-length-select" style="appearance: none; -webkit-appearance: none; background-color: #ffffff; background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'12\' height=\'12\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpolyline points=\'6 9 12 15 18 9\'%3E%3C/polyline%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 8px center; border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 28px 5px 10px; font-size: 13px; color: #1e293b; width: 72px; cursor: pointer; outline: none;">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="dl-search-wrap" style="position: relative; width: 280px;">
            <input type="text" id="dlSearchBaru" class="dl-search-input" placeholder="Cari Data Pasien Terdaftar" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 36px 7px 12px; font-size: 13px; color: #1e293b; background: #ffffff; box-shadow: none; outline: none; box-sizing: border-box;">
            <i class="fas fa-search dl-search-icon" style="position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none;"></i>
        </div>
    </div>
    
    <div class="dl-tambah-row" style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
        <button class="dl-btn-tambah" data-toggle="modal" data-target="#modalTambahPasien" style="background-color: #007bff; color: #ffffff; border: none; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; text-decoration: none;">
            <i class="fas fa-plus mr-1"></i> Tambah Data Pasien Baru
        </button>
    </div>

    <table id="tabel_datadaftar_baru" class="table display" style="font-size: 13px; width: 100%; margin: 0;">
        <thead>
            <tr>
                <th>Antrian</th>
                <th>No. Reg</th>
                <th>Nama Pasien</th>
                <th>No. RM</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Poli & Dokter</th>
                <th>Waktu Daftar</th>								
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
            <tbody>
                <?php 
                $query_tampil = "SELECT tbl_daftarpasien.*, tbl_daftarpasien.no_daftar, tbl_antrian.id, tbl_poli.nama_poli FROM tbl_daftarpasien
                LEFT JOIN tbl_antrian ON tbl_daftarpasien.no_daftar=tbl_antrian.no_daftar
                LEFT JOIN tbl_poli ON tbl_daftarpasien.id_poli=tbl_poli.id_poli
                 WHERE tgl_daftar = CURDATE() AND status_masuk='daftar' ORDER BY no_antrian DESC";					
                $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                while($data = mysqli_fetch_array($sql_tampil)) {
                    ?>
                <tr>
                    <td><span style="font-weight: 700; color: #007bff;">A-<?php echo $data['no_antrian']; ?></span></td>
                    <td><?php echo $data['no_daftar']; ?></td>
                    <td><?php echo $data['nama_pas']; ?></td>
                    <td><?php echo $data['nomor_rm']; ?></td>
                    <td><?php echo $data['jk_pas']; ?></td>
                    <td><?php echo $data['alm_pas']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($data['lhr_pas'])); ?></td>
                    <td>
                        <?php 
                        if(!empty($data['nama_poli'])) {
                            echo $data['nama_poli'] . "<br>";
                        }
                        echo $data['nm_dokter']; 
                        ?>
                    </td>
                    <td>
                        <?php echo date('d-m-Y', strtotime($data['tgl_periksa'])); ?><br>
                        <span class="text-muted"><?php echo date('H:i:s', strtotime($data['tgl_periksa'])); ?></span>
                    </td>	
                    <td class="text-center" style="white-space: nowrap;">
                        <div class="d-flex justify-content-center align-items-center">
                            <button class="dl-action-btn-blue mr-2 tombol_rawat_daftar" 
                                data-no_daftar="<?php echo $data['no_daftar']; ?>" 
                                data-nama_pas="<?php echo $data['nama_pas']; ?>">
                                Lanjut ke Dokter
                            </button>
                            
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 50%; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: white; border: 2px solid #cbd5e1; box-shadow: none;">
                                    <i class="fas fa-ellipsis-h" style="color: #007bff; font-size: 14px;"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius: 8px; border: 1px solid #e2e8f0; font-size: 13px; padding: 8px 0; margin-top: 4px;">
                                    <a class="dropdown-item py-2" href="pages_cetak_surat/cetak_antrian.php?no_daftar=<?php echo $data['no_daftar']; ?>" target="_blank">
                                        <i class="fas fa-print mr-2 text-muted"></i> Cetak No. Antrian
                                    </a>
                                    <a class="dropdown-item py-2" href="pages_cetak_surat/cetak_lembarperiksa.php?no_daftar=<?php echo $data['no_daftar']; ?>" target="_blank">
                                        <i class="fas fa-print mr-2 text-muted"></i> Cetak Rawat Jalan
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item py-2 text-danger tombol_hapus_daftar" 
                                            data-id="<?php echo $data['no_daftar']; ?>" 
                                            data-nama="<?php echo $data['nama_pas']; ?>" 
                                            data-nomor="<?php echo $data['id']; ?>">
                                        <i class="fas fa-trash-alt mr-2"></i> Hapus Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
</div>

<!-- Include Modals -->
<?php 
include 'pages/pendaftaran/modal_cari_pasien.php'; 
include 'pages/pendaftaran/modal_tambah_pasien.php';
include 'pages/pendaftaran/modal_daftar_antrian.php';
include 'pages/pendaftaran/modal_pasien_asuransi.php';
?>

<!-- Scripts for DataTables and Actions -->
<script>


    $(document).ready(function() {
        var table = $('#tabel_datadaftar_baru').DataTable({
            "pagingType": "full",
            "language": {
                "lengthMenu": "Jumlah per Halaman _MENU_",
                "zeroRecords": "Tidak ada data pendaftaran.",
                "info": "Page _PAGE_ of _PAGES_",
                "infoEmpty": "No records available",
                "infoFiltered": "(filtered from _MAX_ total records)",
                "search": "",
                "searchPlaceholder": "Cari Data Pasien Terdaftar",
                "paginate": {
                    "first": "&#8249;",
                    "previous": "&#171;",
                    "next": "&#8250;",
                    "last": "&#187;"
                }
            },
            "dom": "<'row'<'col-sm-12'<'table-wrapper-custom'tr>>>" +
                   "<'row mt-3'<'col-sm-12 d-flex justify-content-end align-items-center'ip>>",
            "initComplete": function() {
            }
        });

        // Wire up custom controls
        $('#dlSearchBaru').on('keyup', function() {
            table.search(this.value).draw();
        });
        
        $('#dlLengthBaru').on('change', function() {
            table.page.len(this.value).draw();
        });

        // Styling for DataTables length select
        $('.dataTables_length select').addClass('form-control form-control-sm').css({'border-radius': '6px', 'margin': '0 8px'});

        // Action: Hapus Data Pendaftaran
        $(document).on("click", ".tombol_hapus_daftar", function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var nomor = $(this).data('nomor');
            
            if(typeof id_session !== 'undefined' && id == id_session) {
                Swal.fire({
                    title: 'Error !',
                    text: 'Anda tidak bisa menghapus data anda sendiri',
                    type: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: '',
                    html: `
                        <div style="text-align: left;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Data</h5>

                            </div>
                            <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                                Hapus data ${nama}? Semua transaksi terkait akan terhapus.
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
                }).then((hapus) => {
                    if (hapus.value) {
                        $.ajax({
                          type: "POST",
                          url: "ajax/hapus.php?page=antrian",
                          data: "id="+nomor,
                        });
                        $.ajax({
                            type: "POST",
                            url: "ajax/hapus.php?page=datapendaftaran",
                            data: "id="+id,
                            success: function(hasil) {
                                flashSnackbar('Data Berhasil Dihapus', 'success', '?page=pendaftaran');
                            }
                        });
                    }
                });
            }
        });

        // Action: Proses Perawatan (Daftarkan/Lanjutkan)
        $(document).on("click", ".tombol_rawat_daftar", function(e) {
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
                        data: "no_daftar="+no_daftar,
                        success: function(hasil) {
                            flashSnackbar('Pasien telah dirawat', 'success', '?page=pendaftaran');
                        }
                    });
                }
            });
        });
    });
</script>
