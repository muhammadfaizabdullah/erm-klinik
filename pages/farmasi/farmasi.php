<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    
    .dl-card-wrapper { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px; }
    @media(max-width: 991px) { .dl-card-wrapper { grid-template-columns: repeat(2, 1fr); } }
    @media(max-width: 575px) { .dl-card-wrapper { grid-template-columns: 1fr; } }
    
    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 20px; display: flex; align-items: center; gap: 16px; }
    .dl-card-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    
    /* Blue theme */
    .dl-card-icon.blue-light { background: #e4bb1aff; color: #ffffffff; }
    .dl-card-icon.blue-mid { background: #FF383C; color: #ffffffff; }
    .dl-card-icon.blue-dark { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.blue-lightt { background: #0588F0 !important; color: #ffffffff !important;}
    
    /* Alert theme */
    .dl-card-icon.warning { background: #e4bb1aff!important; color: #ffffffff !important; }
    .dl-card-icon.warningg { background: #f8a100ff !important; color: #ffffffff !important; }
    .dl-card-icon.warninggg { background: #f8a100ff !important; color: #ffffffff !important; }
    .dl-card-icon.danger { background: #FF383C; color: #ffffffff; }
    
    .dl-card-content { display: flex; flex-direction: column; justify-content: center; }
    .dl-card-value { font-size: 28px; font-weight: 700; margin: 0; line-height: 1.2; }
    
    .dl-card-value.blue-light { color: #e4bb1aff; }
    .dl-card-value.blue-lightt { color: #0588F0 !important; }
    .dl-card-value.blue-mid { color: #FF383C; }
    .dl-card-value.blue-dark { color: #0588F0; }
    .dl-card-value.warning { color: #e4bb1aff }
    .dl-card-value.warningg { color: #f8a100ff; }
    .dl-card-value.warninggg { color: #f8a100ff; }
    .dl-card-value.danger { color: #FF383C; }
    
    .dl-card-label { font-size: 12px; font-weight: 600; color: #64748b; margin: 0; margin-top: 4px; line-height: 1.3;}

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
    
    .dl-btn-tambah {
        background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #1e293b;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; text-decoration: none;
    }
    .dl-btn-tambah:hover { background: #f8fafc; color: #1e293b; text-decoration: none; }
    
    .dl-btn-master {
        background: #3b82f6; border: none; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; text-decoration: none;
    }
    .dl-btn-master:hover { background: #2563eb; color: #ffffff; text-decoration: none; }
    
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; border-top: none; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:nth-child(even) td, table.dataTable tbody tr.even td { background-color: #f8fafc !important; }
    
    .dl-btn-nracik { background: #0ea5e9; color: #ffffff; font-size: 12px; font-weight: 500; padding: 5px 12px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s; margin-right: 6px; height: 30px; vertical-align: middle; white-space: nowrap; }
    .dl-btn-nracik:hover { background: #0284c7; color: #ffffff; text-decoration: none; }
    
    .dl-btn-racik { background: #3b82f6; color: #ffffff; font-size: 12px; font-weight: 500; padding: 5px 12px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s; height: 30px; vertical-align: middle; white-space: nowrap; }
    .dl-btn-racik:hover { background: #2563eb; color: #ffffff; text-decoration: none; }

    .dl-btn-panggil { width: 30px; height: 30px; border-radius: 50%; border: none; display: inline-flex; align-items: center; justify-content: center; color: #ffffff; font-size: 12px; cursor: pointer; transition: background 0.15s; vertical-align: middle; }
    .dl-btn-panggil.success { background: #3b82f6; }
    .dl-btn-panggil.success:hover { background: #2563eb; }
    .dl-btn-panggil.secondary { background: #93c5fd; }
    .dl-btn-panggil.secondary:hover { background: #3b82f6; }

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

    .dl-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
    .dl-badge.warning { background: #fef3c7; color: #d97706; }
    .dl-badge.success { background: #dcfce3; color: #15803d; }

    /* Queue btn states */
    .dl-btn-panggil.aktif { background: #3b82f6; }
    .dl-btn-panggil.aktif:hover { background: #2563eb; }
    .dl-btn-panggil.dipanggil { background: #f59e0b !important; }
    .dl-btn-panggil.dipanggil:hover { background: #d97706 !important; }
    .dl-btn-panggil.disabled-btn { background: #e2e8f0 !important; color: #94a3b8 !important; cursor: not-allowed; pointer-events: none; }
    .dl-btn-selesai-ap { height: 28px; padding: 0 10px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 5px; color: #fff; font-size: 11px; font-weight: 600; cursor: pointer; transition: background 0.15s; vertical-align: middle; background: #16a34a; }
    .dl-btn-selesai-ap:hover { background: #15803d; }

    /* Riwayat apotek section */
    #riwayat-apotek-section { margin-top: 28px; }
    #riwayat-apotek-section .riwayat-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    #tabel-riwayat-apotek-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #fff; }
    #tabel-riwayat-apotek { width: 100%; border-collapse: collapse; font-size: 13px; color: #334155; }
    #tabel-riwayat-apotek thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #475569; padding: 11px 14px; white-space: nowrap; }
    #tabel-riwayat-apotek tbody td { border-bottom: 1px solid #f1f5f9; padding: 11px 14px; vertical-align: middle; }
    #tabel-riwayat-apotek tbody tr:last-child td { border-bottom: none; }
    #tabel-riwayat-apotek .rw-antrian { color: #16a34a; font-weight: 700; font-size: 14px; }
    #tabel-riwayat-apotek .rw-badge { padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #dcfce3; color: #15803d; display: inline-flex; align-items: center; gap: 4px; }
    #riwayat-apotek-empty { text-align: center; color: #94a3b8; padding: 18px; font-size: 13px; }
    .rw-btn-hapus-ap { width: 28px; height: 28px; border-radius: 50%; border: 1px solid #fecaca; background: #fff; display: inline-flex; align-items: center; justify-content: center; color: #ef4444; font-size: 11px; cursor: pointer; transition: background 0.15s, color 0.15s; }
    .rw-btn-hapus-ap:hover { background: #ef4444; color: #fff; border-color: #ef4444; }
    .rw-count-badge-ap { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 7px; border-radius: 11px; background: #16a34a; color: #fff; font-size: 12px; font-weight: 700; margin-left: 6px; }
</style>

<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div class="dl-page-title" style="margin-bottom: 0;">Farmasi Rawat Jalan</div>
        <div style="display: flex; gap: 10px;">
            <a href="?page=dataobat" class="dl-btn-master">
                <i class="fas fa-capsules"></i> Master Data Obat
            </a>
            <a href="?page=datasupplier" class="dl-btn-master">
                <i class="fas fa-users"></i> Master Data Supplier
            </a>
        </div>
    </div>

    <!-- Cards Row 1: General Stats (Blue Theme) -->
    <div class="dl-card-wrapper">
        <?php 
            $query_pblutang = "SELECT no_faktur FROM tbl_pembelian WHERE status_byr='Belum Lunas'";
            $sql_pblutang = mysqli_query($conn, $query_pblutang) or die ($conn->error);
            $jpblutang = mysqli_num_rows($sql_pblutang);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon blue-light"><i class="fas fa-shopping-cart"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value blue-light"><?php echo $jpblutang; ?></span>
                <span class="dl-card-label">T. Pembelian Belum Lunas</span>
            </div>
        </div>

        <?php 
            $query_30 = "SELECT * FROM tbl_dataobat INNER JOIN tbl_stokexpobat ON tbl_dataobat.kd_obat = tbl_stokexpobat.kd_obat WHERE tbl_stokexpobat.tgl_exp>date_add(CURDATE(), INTERVAL 10 DAY) AND tbl_stokexpobat.tgl_exp<=date_add(CURDATE(), INTERVAL 30 DAY) AND tbl_stokexpobat.stok > 0";
            $sql_30 = mysqli_query($conn, $query_30) or die ($conn->error);
            $jml_30 = mysqli_num_rows($sql_30);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon warningg"><i class="fas fa-calendar-day"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value warningg"><?php echo $jml_30; ?></span>
                <span class="dl-card-label">Obat Exp < 30 Hari</span>
            </div>
        </div>

        <?php
            $tgl_ini = date('Y-m-d'); 
            $query_pbljtempo = "SELECT no_faktur FROM tbl_pembelian WHERE status_byr='Belum Lunas' AND jth_tempo='$tgl_ini'";
            $sql_pbljtempo = mysqli_query($conn, $query_pbljtempo) or die ($conn->error);
            $jpbljtempo = mysqli_num_rows($sql_pbljtempo);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon blue-mid"><i class="fas fa-calendar-times"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value blue-mid"><?php echo $jpbljtempo; ?></span>
                <span class="dl-card-label">Pembelian Jth Tempo Hari Ini</span>
            </div>
        </div>

        <?php 
            $query_jsupp = "SELECT no_supp FROM tbl_supplier";
            $sql_jsupp = mysqli_query($conn, $query_jsupp) or die ($conn->error);
            $jsupp = mysqli_num_rows($sql_jsupp);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon blue-lightt"><i class="fas fa-truck"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value blue-lightt"><?php echo $jsupp; ?></span>
                <span class="dl-card-label">Jumlah Supplier</span>
            </div>
        </div>
    </div>

    <!-- Cards Row 2: Warnings & Exp (Alert Theme) -->
    <div class="dl-card-wrapper">
        <?php 
            $query_jstok = "SELECT kd_obat FROM tbl_dataobat WHERE stk_obat<=minstk_obat";
            $sql_jstok = mysqli_query($conn, $query_jstok) or die ($conn->error);
            $jstok = mysqli_num_rows($sql_jstok);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon warning"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value warning"><?php echo $jstok; ?></span>
                <span class="dl-card-label">Stok Obat Hampir Habis</span>
            </div>
        </div>

        <?php 
            $query_10 = "SELECT * FROM tbl_dataobat INNER JOIN tbl_stokexpobat ON tbl_dataobat.kd_obat = tbl_stokexpobat.kd_obat WHERE tbl_stokexpobat.tgl_exp>CURDATE() AND tbl_stokexpobat.tgl_exp<=date_add(CURDATE(), INTERVAL 10 DAY) AND tbl_stokexpobat.stok > 0";
            $sql_10 = mysqli_query($conn, $query_10) or die ($conn->error);
            $jml_10 = mysqli_num_rows($sql_10); 
        ?>
        <div class="dl-card">
            <div class="dl-card-icon warninggg"><i class="fas fa-radiation"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value warninggg"><?php echo $jml_10; ?></span>
                <span class="dl-card-label">Obat Exp < 10 Hari</span>
            </div>
        </div>

        <?php 
            $query_exp = "SELECT * FROM tbl_dataobat INNER JOIN tbl_stokexpobat ON tbl_dataobat.kd_obat = tbl_stokexpobat.kd_obat WHERE tbl_stokexpobat.tgl_exp<=CURDATE() AND tbl_stokexpobat.stok > 0";
            $sql_exp = mysqli_query($conn, $query_exp) or die ($conn->error);
            $jexp = mysqli_num_rows($sql_exp);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon danger"><i class="fas fa-ban"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value danger"><?php echo $jexp; ?></span>
                <span class="dl-card-label">Obat Telah Kadaluarsa</span>
            </div>
        </div>

        <?php 
            $query_jproduk = "SELECT kd_obat FROM tbl_dataobat";
            $sql_jproduk = mysqli_query($conn, $query_jproduk) or die ($conn->error);
            $jproduk = mysqli_num_rows($sql_jproduk);
        ?>
        <div class="dl-card">
            <div class="dl-card-icon blue-dark"><i class="fas fa-pills"></i></div>
            <div class="dl-card-content">
                <span class="dl-card-value blue-dark"><?php echo $jproduk; ?></span>
                <span class="dl-card-label">Jumlah Produk Obat</span>
            </div>
        </div>
    </div>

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
            <input type="text" id="dlSearch" class="dl-search-input" placeholder="Cari Antrian Farmasi...">
            <i class="fas fa-search dl-search-icon"></i>
        </div>
    </div>

    <!-- Table -->
    <div class="dl-table-wrap">
        <table id="daftar" class="table display" style="width:100%">
            <thead>
                <tr>
                    <th style="text-align:center;">Antrian</th>                  
                    <th>No Reg/Resep</th>
                    <th>Tgl Periksa</th>
                    <th>Nama Pasien</th>
                    <th>No RM</th>
                    <th style="text-align:center;">Obat Non Racik</th>
                    <th style="text-align:center;">Obat Racikan</th>
                    <th style="text-align:center;">Panggil</th>             
                </tr>
            </thead>
        </table>
    </div>

    <!-- Riwayat Antrian Apotek -->
    <div id="riwayat-apotek-section" style="display:none;">
        <div class="riwayat-title">
            <i class="fas fa-history" style="color:#16a34a;"></i> Riwayat Antrian Apotek Hari Ini
            <span class="rw-count-badge-ap" id="rw-count-ap">0</span>
        </div>
        <div id="tabel-riwayat-apotek-wrap">
            <table id="tabel-riwayat-apotek">
                <thead>
                    <tr>
                        <th style="text-align:center;">Antrian</th>
                        <th>Nama Pasien</th>
                        <th>No. Registrasi</th>
                        <th style="text-align:center;">Waktu Selesai</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="riwayat-apotek-empty"><td colspan="6" style="text-align:center;color:#94a3b8;padding:18px;">Belum ada riwayat antrian apotek hari ini.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

<!-- Modal Obat Non Racikan -->
<div class="modal fade" id="modal_farmasi_nracik" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 90%;">
      <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
        <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title" style="font-weight: 600; font-size: 18px; color: #0f172a;"><i class="fas fa-pills"></i> Order Obat Non Racikan</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="font-size: 24px;">&times;</span>
            </button>
        </div>
        <div class="modal-body px-4 pt-4 pb-4" id="content_farmasi_nracik" style="background-color: #f8fafc;">
        </div>
      </div>
    </div>
</div>

<!-- Modal Obat Racikan -->
<div class="modal fade" id="modal_farmasi_racik" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 90%;">
      <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
        <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title" style="font-weight: 600; font-size: 18px; color: #0f172a;"><i class="fas fa-capsules"></i> Order Obat Racikan</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="font-size: 24px;">&times;</span>
            </button>
        </div>
        <div class="modal-body px-4 pt-4 pb-4" id="content_farmasi_racik" style="background-color: #f8fafc;">
        </div>
      </div>
    </div>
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

<audio id="tingtung" src="assets/audio/tingtung.mp3"></audio>
<script src="https://code.responsivevoice.org/responsivevoice.js?key=jQZ2zcdq"></script>

<script type="text/javascript">
    $(document).ready(function () {
        var table = $("#daftar").DataTable({
            "pageLength": 10,
            "ordering": false,
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
            "ajax": {
                "url" : "ajax/load_antrianobat.php",
                "dataSrc" : ""
            },
            "columns" : [
                {"data" : "no_antrian", "width": "60px", "className": "text-center",
                    render: function (data, type) {
                        var number = $.fn.dataTable.render.number().display(data);
                        if (type === "display") {
                            return "<span style=\"color:#2563eb; font-size: 14px; font-weight:700;\">A-"+ number +"</span>";
                        } 
                        return number;
                    }
                },
                {"data": "no_daftar", "width": "110px"},
                {"data": "tgl_daftar", "width": "80px"},
                {"data": "nama_pas"},
                {"data": "nomor_rm", "width": "80px"},
                {"data" : null, "width": '100px', "className": 'text-center',
                    "render": function (data, row, type) {
                        return "<button class=\"dl-btn-nracik btnNracik\" title=\"Obat Non Racikan\"><i class=\"fas fa-pills\"></i> Non Racik</button>";
                    }               
                },
                {"data" : null, "width": '100px', "className": 'text-center',
                    "render": function (data, row, type) {
                        return "<button class=\"dl-btn-racik btnRacik\" title=\"Obat Racikan\"><i class=\"fas fa-mortar-pestle\"></i> Racikan</button>";
                    }               
                },
                {"data" : null, "width": '160px', "className": 'text-center',
                    "render": function (data, row, type) {
                        var html = "<button class=\"dl-btn-panggil btnPanggil\" title=\"Panggil\"" +
                            " data-nodaftar=\"" + data.no_daftar + "\"" +
                            " data-antrian=\"" + data.no_antrian + "\"" +
                            " data-nama=\"" + data.nama_pas + "\"" +
                            "><i class=\"bi-mic-fill\"></i></button>";
                        
                        html += " <button class=\"dl-btn-selesai-ap btnSelesaiAp\"" +
                            " data-nodaftar=\"" + data.no_daftar + "\"" +
                            " data-antrian=\"" + data.no_antrian + "\"" +
                            " data-nama=\"" + data.nama_pas + "\">" +
                            "<i class=\"fas fa-check\"></i> Selesai</button>";
                            
                        return html;
                    }
                }
            ],
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                $('#dlPageInfo').text('Page ' + (pageInfo.page + 1) + ' of ' + (pageInfo.pages || 1));
                $('#dlBtnPrev, #dlBtnFirst').prop('disabled', pageInfo.page === 0);
                $('#dlBtnNext, #dlBtnLast').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
                updatePanggilButtonsApotek();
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

        setInterval(function() {
            table.ajax.reload(null, false);
        }, 10000); 

        // ---- State tracking panggil apotek ----
        var riwayatDipanggilApotekKey = 'dipanggil_apotek_<?php echo date("Y-m-d"); ?>';
        var dipanggilSetApotek = JSON.parse(localStorage.getItem(riwayatDipanggilApotekKey) || '{}');

        // ---- Update state semua btn Panggil berdasarkan urutan baris ----
        function updatePanggilButtonsApotek() {
            var $rows = $('#daftar tbody tr');
            $rows.each(function(index) {
                var $btn = $(this).find('.btnPanggil');
                if ($btn.length === 0) return;
                var noDaftar = $btn.data('nodaftar');
                var isDipanggil = dipanggilSetApotek.hasOwnProperty(noDaftar);

                if (isDipanggil) {
                    $btn.removeClass('aktif disabled-btn').addClass('dipanggil');
                    $btn.prop('disabled', false).removeAttr('disabled');
                    // btnSelesaiAp sekarang di-render secara otomatis
                } else if (index === 0) {
                    $btn.removeClass('dipanggil disabled-btn').addClass('aktif');
                    $btn.prop('disabled', false).removeAttr('disabled');
                } else {
                    $btn.removeClass('aktif dipanggil').addClass('disabled-btn').prop('disabled', true).attr('disabled', 'disabled');
                }
            });
        }

        // ---- Handler klik Btn Panggil apotek ----
        $('#daftar tbody').on('click', '.btnPanggil:not(.disabled-btn)', function() {
            var $btn      = $(this);
            var $tr       = $btn.closest('tr');
            var $tdPanggil = $tr.find('td').last();

            var noDaftar  = $btn.data('nodaftar');
            var noAntrian = $btn.data('antrian');
            var namaPas   = $btn.data('nama');

            var bell = document.getElementById('tingtung');

            // mainkan suara bell antrian
            bell.pause();
            bell.currentTime = 0;
            bell.play();
           
            // set delay antara suara bell dengan suara nomor antrian
            var durasi_bell = bell.duration * 770;

            setTimeout(function() {
              responsiveVoice.speak("Nomor Antrian A, " + noAntrian + ", silahkan mengambil Obat", "Indonesian Male", {
                rate: 0.9,
                pitch: 1,
                volume: 1
              });
            }, durasi_bell);

            // Simpan ke dipanggilSet
            dipanggilSetApotek[noDaftar] = { noDaftar: noDaftar, noAntrian: noAntrian, namaPas: namaPas };
            localStorage.setItem(riwayatDipanggilApotekKey, JSON.stringify(dipanggilSetApotek));

            // Ubah warna btn jadi amber
            $btn.removeClass('aktif disabled-btn').addClass('dipanggil');

            updatePanggilButtonsApotek();
        });

        // ---- Handler klik Btn Selesai apotek ----
        $('#daftar tbody').on('click', '.btnSelesaiAp', function() {
            var $btn      = $(this);
            var $tr       = $btn.closest('tr');
            var noDaftar  = $btn.data('nodaftar');
            var noAntrian = $btn.data('antrian');
            var namaPas   = $btn.data('nama');
            var waktu     = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

            // Hapus dari dipanggilSet
            delete dipanggilSetApotek[noDaftar];
            localStorage.setItem(riwayatDipanggilApotekKey, JSON.stringify(dipanggilSetApotek));

            // Simpan ke localStorage riwayat apotek
            var riwayatKey = 'riwayat_apotek_<?php echo date("Y-m-d"); ?>';
            var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
            riwayatArr.unshift({ noAntrian: noAntrian, namaPas: namaPas, noDaftar: noDaftar, waktu: waktu });
            localStorage.setItem(riwayatKey, JSON.stringify(riwayatArr));

            // Tambah ke tabel riwayat
            tambahRowRiwayatApotek(noAntrian, namaPas, noDaftar, waktu);

            // Hapus baris dari tabel antrian
            $tr.fadeOut(300, function() {
                $tr.remove();
                updatePanggilButtonsApotek();
            });

            // Update DB: status_obat = Selesai
            $.ajax({
                type: 'POST',
                url:  'ajax/selesai_antrian_apotek.php',
                data: { no_daftar: noDaftar },
                complete: function() {
                    table.ajax.reload(null, false);
                }
            });
        });

        $('#daftar tbody').on('click', '.btnNracik', function(e) {
            e.preventDefault();
            var data = table.row( $(this).parents('tr') ).data();
            $("#modal_farmasi_nracik").modal('show');
            $("#content_farmasi_nracik").html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
            $.ajax({
                type: "POST",
                url: "ajax/detail_farmasi_nracik.php",
                data: { id: data['no_daftar'] },
                success: function(response) {
                    $("#content_farmasi_nracik").html(response);
                },
                error: function() {
                    $("#content_farmasi_nracik").html('<div class="alert alert-danger">Gagal memuat data.</div>');
                }
            });
        });

        $('#daftar tbody').on('click', '.btnRacik', function(e) {
            e.preventDefault();
            var data = table.row( $(this).parents('tr') ).data();
            $("#modal_farmasi_racik").modal('show');
            $("#content_farmasi_racik").html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
            $.ajax({
                type: "POST",
                url: "ajax/detail_farmasi_racik.php",
                data: { id: data['no_daftar'] },
                success: function(response) {
                    $("#content_farmasi_racik").html(response);
                },
                error: function() {
                    $("#content_farmasi_racik").html('<div class="alert alert-danger">Gagal memuat data.</div>');
                }
            });
        });

        // ---- Fungsi tambah baris riwayat apotek ----
        function tambahRowRiwayatApotek(noAntrian, namaPas, noDaftar, waktu) {
            var row =
                '<tr data-nodaftar="' + noDaftar + '">' +
                  '<td style="text-align:center;"><span class="rw-antrian">A-' + noAntrian + '</span></td>' +
                  '<td>' + namaPas + '</td>' +
                  '<td>' + noDaftar + '</td>' +
                  '<td style="text-align:center;">' + waktu + '</td>' +
                  '<td style="text-align:center;"><span class="rw-badge"><i class="fas fa-check"></i> Selesai</span></td>' +
                  '<td style="text-align:center;"><button class="rw-btn-hapus-ap" data-nodaftar="' + noDaftar + '" data-antrian="' + noAntrian + '" title="Hapus"><i class="fas fa-trash-alt"></i></button></td>' +
                '</tr>';
            $('#riwayat-apotek-empty').remove();
            $('#tabel-riwayat-apotek tbody').prepend(row);
            $('#riwayat-apotek-section').show();
            var count = parseInt($('#rw-count-ap').text()) || 0;
            $('#rw-count-ap').text(count + 1);
        }

        // ---- Handler hapus baris riwayat apotek ----
        $('#tabel-riwayat-apotek tbody').on('click', '.rw-btn-hapus-ap', function() {
            var $tr       = $(this).closest('tr');
            var noDaftar  = $(this).data('nodaftar');

            Swal.fire({
                title: '',
                html: `
                    <div style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Riwayat Antrian</h5>

                        </div>
                        <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                            Apakah Anda yakin ingin menghapus antrian untuk pendaftaran <b>${noDaftar}</b>? Data yang telah dihapus tidak dapat dikembalikan.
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
                    var riwayatKey = 'riwayat_apotek_<?php echo date("Y-m-d"); ?>';
                    var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
                    riwayatArr = riwayatArr.filter(function(item) {
                        return String(item.noDaftar) !== String(noDaftar);
                    });
                    localStorage.setItem(riwayatKey, JSON.stringify(riwayatArr));
                    $tr.fadeOut(250, function() {
                        $tr.remove();
                        var count = parseInt($('#rw-count-ap').text()) || 0;
                        if (count > 0) $('#rw-count-ap').text(count - 1);
                        if ($('#tabel-riwayat-apotek tbody tr').length === 0) {
                            $('#tabel-riwayat-apotek tbody').append(
                                '<tr id="riwayat-apotek-empty"><td colspan="6" style="text-align:center;color:#94a3b8;padding:18px;">Belum ada riwayat antrian apotek hari ini.</td></tr>'
                            );
                        }
                    });
                }
            });
        });

        // ---- Restore riwayat apotek dari localStorage ----
        (function restoreRiwayatApotek() {
            var riwayatKey = 'riwayat_apotek_<?php echo date("Y-m-d"); ?>';
            var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
            if (riwayatArr.length > 0) {
                riwayatArr.forEach(function(item) {
                    tambahRowRiwayatApotek(item.noAntrian, item.namaPas, item.noDaftar, item.waktu);
                });
            }
        })();

    });
</script>
