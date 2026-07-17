<?php 
$id_poli = isset($_GET['id_poli']) ? $_GET['id_poli'] : '';
$nama_poli = 'Semua Poli';
if($id_poli != '') {
    $qpoli = mysqli_query($conn, "SELECT nama_poli FROM tbl_poli WHERE id_poli = '$id_poli'");
    if($dpoli = mysqli_fetch_assoc($qpoli)) {
        $nama_poli = $dpoli['nama_poli'];
    }
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

<style>
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { display: none !important; }

    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    
    .dl-card-wrapper { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px; }
    @media(max-width: 991px) { .dl-card-wrapper { grid-template-columns: repeat(2, 1fr); } }
    @media(max-width: 575px) { .dl-card-wrapper { grid-template-columns: 1fr; } }
    
    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 20px; display: flex; align-items: center; gap: 16px; }
    .dl-card-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .dl-card-icon.warning { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.success { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.info { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.danger { background: #0588F0; color: #ffffffff; }
    .dl-card-content { display: flex; flex-direction: column; justify-content: center; }
    .dl-card-value { font-size: 28px; font-weight: 700; margin: 0; line-height: 1.2; }
    .dl-card-value.warning { color: #2563eb; }
    .dl-card-value.success { color: #2563eb; }
    .dl-card-value.info { color: #2563eb; }
    .dl-card-value.danger { color: #2563eb; }
    .dl-card-label { font-size: 13px; font-weight: 600; color: #64748b; margin: 0; margin-top: 4px; }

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
    
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; border-top: none; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:nth-child(even) td, table.dataTable tbody tr.even td { background-color: #f8fafc !important; }
    
    .dl-action-btn {
        width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0;
        background: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 12px; margin: 0 3px; cursor: pointer; transition: background 0.15s; vertical-align: middle; text-decoration: none;
    }
    .dl-action-btn:hover { background: #f1f5f9; color: #0f172a; text-decoration: none; }

    .dl-btn-periksa { background: #3b82f6; color: #ffffff; font-size: 12px; font-weight: 500; padding: 5px 12px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s; margin-right: 6px; height: 30px; vertical-align: middle; }
    .dl-btn-periksa:hover { background: #2563eb; color: #ffffff; text-decoration: none; }

    .dl-btn-panggil { width: 30px; height: 30px; border-radius: 50%; border: none; display: inline-flex; align-items: center; justify-content: center; color: #ffffff; font-size: 12px; cursor: pointer; transition: background 0.15s; vertical-align: middle; margin-left: 3px; }
    .dl-btn-panggil.aktif { background: #3b82f6; }
    .dl-btn-panggil.aktif:hover { background: #2563eb; box-shadow: 0 0 0 3px rgba(59,130,246,0.3); }
    .dl-btn-panggil.dipanggil { background: #f59e0b; }
    .dl-btn-panggil.dipanggil:hover { background: #d97706; }
    .dl-btn-panggil.disabled-btn { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; pointer-events: none; }
    .dl-btn-selesai { height: 28px; padding: 0 10px; border-radius: 6px; border: none; display: inline-flex; align-items: center; gap: 5px; color: #ffffff; font-size: 11px; font-weight: 600; cursor: pointer; transition: background 0.15s; vertical-align: middle; background: #16a34a; }
    .dl-btn-selesai:hover { background: #15803d; }

    /* Riwayat antrian section */
    #riwayat-section { margin-top: 28px; }
    #riwayat-section .riwayat-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    #tabel-riwayat-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; }
    #tabel-riwayat { width: 100%; border-collapse: collapse; font-size: 13px; color: #334155; }
    #tabel-riwayat thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #475569; padding: 11px 14px; white-space: nowrap; }
    #tabel-riwayat tbody td { border-bottom: 1px solid #f1f5f9; padding: 11px 14px; vertical-align: middle; }
    #tabel-riwayat tbody tr:last-child td { border-bottom: none; }
    #tabel-riwayat .rw-antrian { color: #16a34a; font-weight: 700; font-size: 14px; }
    #tabel-riwayat .rw-badge { padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #dcfce3; color: #15803d; display: inline-flex; align-items: center; gap: 4px; }
    #riwayat-empty { text-align: center; color: #94a3b8; padding: 18px; font-size: 13px; }
    .rw-btn-hapus { width: 28px; height: 28px; border-radius: 50%; border: 1px solid #fecaca; background: #fff; display: inline-flex; align-items: center; justify-content: center; color: #ef4444; font-size: 11px; cursor: pointer; transition: background 0.15s, color 0.15s; }
    .rw-btn-hapus:hover { background: #ef4444; color: #fff; border-color: #ef4444; }
    .rw-count-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 7px; border-radius: 11px; background: #16a34a; color: #fff; font-size: 12px; font-weight: 700; margin-left: 6px; }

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
</style>

<div class="page-content" style="padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div class="dl-page-title" style="margin-bottom: 0;">Data Periksa Pasien <?php echo $nama_poli; ?> (<font color="#3b82f6"><?php echo $_SESSION['nama_peg']; ?></font>)</div>
        <a href="?page=pendaftaran" class="dl-btn-tambah" style="background: #3b82f6; color: #fff; border: none;">
            <i class="fas fa-plus"></i> Pendaftaran Pasien
        </a>
    </div>

    <div class="dl-card-wrapper">
        <!-- Sedang Antri/Daftar -->
        <div class="dl-card">
            <div class="dl-card-icon warning"><i class="bi-people"></i></div>
            <div class="dl-card-content">
                <span id="stat-antri" class="dl-card-value warning">0</span>
                <span class="dl-card-label">Sedang Antri/Daftar</span>
            </div>
        </div>
        <!-- Sedang Dirawat -->
        <div class="dl-card">
            <div class="dl-card-icon info"><i class="bi-person-badge"></i></div>
            <div class="dl-card-content">
                <span id="stat-dirawat" class="dl-card-value info">0</span>
                <span class="dl-card-label">Sedang Diperiksa</span>
            </div>
        </div>
        <!-- Selesai Dirawat -->
        <div class="dl-card">
            <div class="dl-card-icon success"><i class="bi-person-check"></i></div>
            <div class="dl-card-content">
                <span id="stat-selesai" class="dl-card-value success">0</span>
                <span class="dl-card-label">Selesai Diperiksa</span>
            </div>
        </div>
    </div>
    
    <marquee style="font-size: 13px; color: #64748b; margin-bottom: 16px;">
        <i>Silahkan isi data pemeriksaan pada form Assesment (Diagnosa wajib sebagai acuan laporan data), form e-Resep, form Tindakan dan Laborat ...</i>
    </marquee>

    <!-- Controls -->
    <div class="dl-controls-row">
        <div class="d-flex align-items-center" style="gap: 24px;">
            <div class="d-flex align-items-center">
                <span class="dl-length-label">Jumlah per Halaman</span>
                <select id="dlLength" class="dl-length-select">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="d-flex align-items-center">
                <span class="dl-length-label">Filter Dokter:</span>
                <select id="filter_dokter" class="dl-length-select" style="min-width: 150px;">
                    <option value="">-- Semua Dokter --</option>
                    <?php
                    if($id_poli != "") {
                        $qdok = mysqli_query($conn, "SELECT nm_dokter FROM dokter WHERE id_poli = '$id_poli'");
                        while($ddok = mysqli_fetch_assoc($qdok)) {
                            echo "<option value='".$ddok['nm_dokter']."'>".$ddok['nm_dokter']."</option>";
                        }
                    } else {
                        $qdok = mysqli_query($conn, "SELECT nm_dokter FROM dokter");
                        while($ddok = mysqli_fetch_assoc($qdok)) {
                            echo "<option value='".$ddok['nm_dokter']."'>".$ddok['nm_dokter']."</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="dl-search-wrap">
            <input type="text" id="dlSearch" class="dl-search-input" placeholder="Cari Data Perawatan Pasien">
            <i class="fas fa-search dl-search-icon"></i>
        </div>
    </div>

    <!-- Table -->
    <div class="dl-table-wrap">
        <table id="daftar" class="table display" style="width:100%">
            <thead>
                <tr>
                    <th>Id antrian</th>
                    <th style="text-align:center;">Antrian</th>
                    <th>No. Registasi</th>
                    <th>Tgl Periksa</th>
                    <th>Nama Pasien</th>
                    <th>No. RM</th>
                    <th>Dokter</th>
                    <th style="text-align:center;">Status Periksa</th>
                    <th style="text-align:center;">Assesment</th>
                    <th style="text-align:center;">Aksi</th>
                    <th style="text-align:center;">Panggil</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Riwayat Antrian Dokter -->
    <div id="riwayat-section" style="display:none;">
        <div class="riwayat-title">
            <i class="fas fa-history" style="color:#16a34a;"></i> Riwayat Antrian Hari Ini
            <span class="rw-count-badge" id="rw-count">0</span>
        </div>
        <div id="tabel-riwayat-wrap">
            <table id="tabel-riwayat">
                <thead>
                    <tr>
                        <th style="text-align:center;">Antrian</th>
                        <th>Nama Pasien</th>
                        <th>No. Registrasi</th>
                        <th>Dokter</th>
                        <th style="text-align:center;">Waktu Selesai</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="riwayat-empty"><td colspan="7" style="text-align:center;color:#94a3b8;padding:18px;">Belum ada riwayat antrian hari ini.</td></tr>
                </tbody>
            </table>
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

<!-- Modal Hapus -->
<div class="modal fade" id="modal_hapus_perawatan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 12px; border: none; padding: 24px;">
        <div class="mb-3">
          <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 18px;">Hapus Data Periksa Pasien</h5>
        </div>
        <div class="modal-body p-0" style="color: #475569; font-size: 14px; margin-bottom: 24px;">
          Akan menghapus data pendaftaran pasien <span id="hapus_nama_pasien" style="font-weight: 700; color: #0f172a;"></span>, semua data pendaftaran terkait akan ikut terhapus.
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


<!-- load file audio bell antrian -->
<audio id="tingtung" src="assets/audio/tingtung.mp3"></audio>

<script src="https://code.responsivevoice.org/responsivevoice.js?key=jQZ2zcdq"></script>

<script type="text/javascript">
    var dipanggilSet = {}; // key: data-id tombol, value: { id, noAntrian, namaPas, noDaftar, dokter }
    function showSnackbar(message) {
        var x = document.getElementById("snackbar");
        x.innerHTML = message;
        x.style.visibility = "visible";
        x.style.animation = "fadein 0.5s, fadeout 0.5s 2.5s";
        setTimeout(function(){ x.style.visibility = "hidden"; }, 3000);
    }

    $(document).ready(function() {
        // Fungsi untuk mengambil statistik berdasarkan poli dan dokter
        function updateStats() {
            var id_poli = '<?php echo $id_poli; ?>';
            var filter_dokter = $('#filter_dokter').val();
            
            $.ajax({
                url: 'ajax/get_poli_stats.php',
                type: 'POST',
                data: { id_poli: id_poli, filter_dokter: filter_dokter },
                dataType: 'json',
                success: function(res) {
                    $('#stat-antri').text(res.antri);
                    $('#stat-dirawat').text(res.dirawat);
                    $('#stat-selesai').text(res.selesai);
                }
            });
        }
        
        // Panggil saat pertama kali load
        updateStats();

        window.table = $("#daftar").DataTable({
            "language": {
                "emptyTable": "Tidak ada data pendaftaran."
            },
            "pageLength": 10,
            "ordering": false,
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
            "ajax": {
                "url" : "ajax/load_daftarpasien.php",
                "type": "GET",
                "data": function(d) {
                    d.id_poli = '<?php echo $id_poli; ?>';
                    d.filter_dokter = $('#filter_dokter').val();
                },
                "dataSrc" : ""
            },
            "columns" : [
                {"data": "id", "visible": false},
                {"data" : "no_antrian", "width": "60px", "className": "text-center",
                    render: function (data, type) {
                        var number = $.fn.dataTable.render.number().display(data);
                        if (type === "display") {
                            return "<span style=\"color:#2563eb; font-size: 14px; font-weight:700;\">A-"+ number +"</span>";
                        } 
                        return number;
                    }
                },
                {"data": "no_daftar", "width": "100px"},
                {"data": "tgl_daftar", "width": "80px"},
                {"data": "nama_pas"},
                {"data": "nomor_rm", "width": "80px"},
                {"data": "nm_dokter"},
                {   "data": null, "width": '110px', "className": 'text-center',
                    "render": function (data, row, type) {
                        if (data.status_rawat == "Belum diperiksa") {
                            return "<span class=\"dl-badge warning\"><i class=\"fas fa-clock\"></i> Belum diperiksa</span>";
                        } else if (data.status_rawat == "Sudah diperiksa") {
                            return "<span class=\"dl-badge success\"><i class=\"fas fa-check\"></i> Sudah diperiksa</span>";
                        }
                        return "";
                    }
                },
                {   "data": null, "width": '90px', "className": 'text-center',
                    "render": function (data, row, type) {
                        return "<a title=\"Periksa Pasien\" class=\"dl-btn-periksa btnPeriksa\" href=\"#\"><i class=\"fas fa-stethoscope\"></i> Periksa</a>";
                    }               
                },
                {   "data": null, "width": '50px', "className": 'text-center',
                    "render": function (data, row, type) {
                        return "<a title=\"Hapus\" class=\"dl-action-btn btnHapus\" href=\"#\"><i class=\"fas fa-trash-alt\"></i></a>";
                    }
                },
                {   "data": null, "width": '120px', "className": 'text-center', "name": "kolom_panggil",
                    "render": function (data, row, type) {
                        if (data["status"] === "") { return "-"; }
                        var status_rawat = data.status_rawat || "Belum diperiksa";
                        var html = "";
                        
                        if (status_rawat == "Sudah diperiksa") {
                            html += "<button class=\"dl-btn-panggil dipanggil btnPanggil\" data-id=\"" + data['id'] + "\" data-antrian=\"" + data['no_antrian'] + "\" data-nama=\"" + data['nama_pas'] + "\" data-nodaftar=\"" + data['no_daftar'] + "\" data-dokter=\"" + data['nm_dokter'] + "\" title=\"Panggil\"><i class=\"bi-mic-fill\"></i></button>";
                            html += ' <button class="dl-btn-selesai btnSelesai"' +
                                ' data-id="'       + data['id']        + '"' +
                                ' data-antrian="'  + data['no_antrian'] + '"' +
                                ' data-nama="'     + data['nama_pas']   + '"' +
                                ' data-nodaftar="' + data['no_daftar']  + '"' +
                                ' data-dokter="'   + data['nm_dokter']    + '">' +
                                '<i class="fas fa-check"></i> Selesai</button>';
                        } else {
                            html += "<button class=\"dl-btn-panggil aktif btnPanggil\" data-id=\"" + data['id'] + "\" data-antrian=\"" + data['no_antrian'] + "\" data-nama=\"" + data['nama_pas'] + "\" data-nodaftar=\"" + data['no_daftar'] + "\" data-dokter=\"" + data['nm_dokter'] + "\" title=\"Panggil\"><i class=\"bi-mic-fill\"></i></button>";
                            if (typeof dipanggilSet !== 'undefined' && dipanggilSet[data['id']]) {
                                html += ' <button class="dl-btn-selesai btnSelesai"' +
                                ' data-id="'       + data['id']        + '"' +
                                ' data-antrian="'  + data['no_antrian'] + '"' +
                                ' data-nama="'     + data['nama_pas']   + '"' +
                                ' data-nodaftar="' + data['no_daftar']  + '"' +
                                ' data-dokter="'   + data['nm_dokter']    + '" disabled="disabled" style="opacity:0.5;cursor:not-allowed;">' +
                                '<i class="fas fa-check"></i> Selesai</button>';
                            }
                        }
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

                // ---- Pulihkan state dipanggil dari Set setelah redraw ----
                restoreDipanggilState();
                // ---- LOGIKA ANTRIAN: hanya baris pertama aktif ----
                updatePanggilButtons();
            },
            "initComplete": function(settings, json) {
                $('#dlLength').val(this.api().page.len());
            }
        });

        $('#dlSearch').on('keyup', function() { table.search(this.value).draw(); });
        $('#dlLength').on('change', function() { table.page.len(parseInt(this.value)).draw(); });
        $('#filter_dokter').on('change', function() { 
            table.ajax.reload(); 
            updateStats(); // Update stats ketika dokter diganti
        });
        $('#dlBtnPrev').on('click', function() { if (!$(this).prop('disabled')) table.page('previous').draw('page'); });
        $('#dlBtnFirst').on('click', function() { if (!$(this).prop('disabled')) table.page('first').draw('page'); });
        $('#dlBtnNext').on('click', function() { if (!$(this).prop('disabled')) table.page('next').draw('page'); });
        $('#dlBtnLast').on('click', function() { if (!$(this).prop('disabled')) table.page('last').draw('page'); });

        setInterval(function() {
            $('#jumlah-antrian').load('panggilan-antrian/get_jumlah_antrian.php').fadeIn("slow");
            $('#antrian-sekarang').load('panggilan-antrian/get_antrian_sekarang.php').fadeIn("slow");
            $('#antrian-selanjutnya').load('panggilan-antrian/get_antrian_selanjutnya.php').fadeIn("slow");
            $('#sisa-antrian').load('panggilan-antrian/get_sisa_antrian.php').fadeIn("slow");
            table.ajax.reload(null, false);
        }, 10000); 

        var deleteDataId = "";
        var deleteDataPasId = "";

        $('#daftar tbody').on('click', '.btnHapus', function (e){
            e.preventDefault();
            var data = table.row( $(this).parents('tr') ).data();
            deleteDataId = data['id'];
            deleteDataPasId = data['no_daftar'];
            
            $("#hapus_nama_pasien").text(data['nama_pas']);
            $("#modal_hapus_perawatan").modal('show');
        });

        $("#btn_konfirmasi_hapus").click(function() {
            $.ajax({ type: "POST", url: "ajax/hapus.php?page=antrian", data: {id: deleteDataId} });
            $.ajax({
                type: "POST", url: "ajax/hapus.php?page=datapendaftaran", data: {id: deleteDataPasId},
                success: function(hasil) {
                    $("#modal_hapus_perawatan").modal('hide');
                    showSnackbar("Data perawatan pasien berhasil dihapus");
                    table.ajax.reload(null, false);
                }
            });
        });

        // ---- Set dipanggilSet sudah dipindah ke atas ----

        // ---- Pulihkan state dipanggil setelah tabel di-redraw ----
        function restoreDipanggilState() {
            $('#daftar tbody tr').each(function() {
                var $btn = $(this).find('.btnPanggil');
                if ($btn.length === 0) return;
                var id = $btn.data('id');
                if (dipanggilSet[id]) {
                    // Ubah btn Panggil ke state dipanggil
                    $btn.removeClass('aktif disabled-btn').addClass('dipanggil');
                    // btnSelesai sekarang dirender otomatis oleh DataTables
                }
            });
        }

        // ---- Fungsi untuk memperbarui state tombol Panggil ----
        function updatePanggilButtons() {
            var rows = $('#daftar tbody tr');
            rows.each(function(idx) {
                var $btn = $(this).find('.btnPanggil');
                if ($btn.length === 0) return;

                // Jika di baris ini sudah ada btn Selesai, tombol panggil tetap dalam state dipanggil — skip
                var sudahDipanggil = $(this).find('.btnSelesai').length > 0;
                if (sudahDipanggil) return;

                if (idx === 0) {
                    // Baris pertama: aktifkan tombol panggil
                    $btn.removeClass('disabled-btn dipanggil').addClass('aktif').prop('disabled', false).removeAttr('disabled');
                } else {
                    // Baris lainnya: disable tombol panggil
                    $btn.removeClass('aktif dipanggil').addClass('disabled-btn').prop('disabled', true).attr('disabled', 'disabled');
                }
            });
        }

        // ---- Handler klik Btn Panggil ----
        $('#daftar tbody').on('click', '.btnPanggil:not(.disabled-btn)', function() {
            var $btn = $(this);
            var $tr = $btn.closest('tr');
            var $tdPanggil = $tr.find('td').last();

            // Ambil data dari atribut data- yang sudah di-set saat render
            var id        = $btn.data('id');
            var noAntrian = $btn.data('antrian');
            var namaPas   = $btn.data('nama');
            var noDaftar  = $btn.data('nodaftar');
            var dokter    = $btn.data('dokter');

            var bell = document.getElementById('tingtung');

            // mainkan suara bell antrian
            bell.pause();
            bell.currentTime = 0;
            bell.play();

            // set delay antara suara bell dengan suara nomor antrian
            var durasi_bell = bell.duration * 770;

            // mainkan suara nomor antrian
            setTimeout(function() {
                var namaPoli = '<?php echo $nama_poli; ?>';
                var teksAnnounce = 'Nomor Antrian A, ' + noAntrian + ', silahkan ke ' + namaPoli + ', ' + dokter;
                responsiveVoice.speak(teksAnnounce, "Indonesian Male", {
                    rate: 0.9, pitch: 1, volume: 1
                });
            }, durasi_bell);

            // proses update data ke server
            $.ajax({ type: "POST", url: "panggilan-antrian/update.php", data: { id: id } });

            // ---- Simpan ke Set agar state bertahan setelah auto-reload ----
            dipanggilSet[id] = { id: id, noAntrian: noAntrian, namaPas: namaPas, noDaftar: noDaftar, dokter: dokter };

            // Ubah warna btn Panggil jadi amber (sudah dipanggil)
            $btn.removeClass('aktif disabled-btn').addClass('dipanggil');

            // Karena btnSelesai sekarang ditangani oleh fungsi render DataTables,
            // kita reload ajax agar render terpanggil dengan state dipanggilSet yang baru
            table.ajax.reload(function() {
                updatePanggilButtons();
            }, false);
        });

        // ---- Handler klik Btn Selesai ----
        $('#daftar tbody').on('click', '.btnSelesai', function() {
            var $btn = $(this);
            var $tr  = $btn.closest('tr');
            var id        = $btn.data('id');
            var noAntrian = $btn.data('antrian');
            var namaPas   = $btn.data('nama');
            var noDaftar  = $btn.data('nodaftar');
            var dokter    = $btn.data('dokter');
            var waktu     = new Date().toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});

            // ---- Hapus dari Set agar tidak dipulihkan lagi setelah reload ----
            delete dipanggilSet[id];

            // ---- Simpan riwayat ke localStorage agar tetap ada setelah refresh ----
            var riwayatKey = 'riwayat_antrian_<?php echo date("Y-m-d"); ?>_poli_<?php echo ($id_poli ?: "0"); ?>';
            var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
            riwayatArr.unshift({ noAntrian: noAntrian, namaPas: namaPas, noDaftar: noDaftar, dokter: dokter, waktu: waktu });
            localStorage.setItem(riwayatKey, JSON.stringify(riwayatArr));

            // ---- Tambahkan ke tabel riwayat ----
            tambahRowRiwayat(noAntrian, namaPas, noDaftar, dokter, waktu);

            // ---- Hapus baris dari DOM langsung (optimistic removal) ----
            $tr.fadeOut(300, function() {
                $tr.remove(); // hapus dari DOM, DataTable akan sync saat reload

                // ---- Update DB di background ----
                $.ajax({
                    type: 'POST',
                    url: 'ajax/selesai_antrian.php',
                    data: { id: id },
                    complete: function() {
                        // Sync DataTable dari server (baris status=2 tidak dikembalikan)
                        table.ajax.reload(function() {
                            updatePanggilButtons();
                        }, false);
                    }
                });
            });
        });



        // ---- Fungsi menambah baris ke tabel riwayat ----
        function tambahRowRiwayat(noAntrian, namaPas, noDaftar, dokter, waktu) {
            var rowRiwayat =
                '<tr data-antrian="' + noAntrian + '">' +
                  '<td style="text-align:center;"><span class="rw-antrian">A-' + noAntrian + '</span></td>' +
                  '<td>' + namaPas + '</td>' +
                  '<td>' + noDaftar + '</td>' +
                  '<td>' + dokter + '</td>' +
                  '<td style="text-align:center;">' + waktu + '</td>' +
                  '<td style="text-align:center;"><span class="rw-badge"><i class="fas fa-check"></i> Selesai</span></td>' +
                  '<td style="text-align:center;"><button class="rw-btn-hapus" title="Hapus dari riwayat" data-antrian="' + noAntrian + '"><i class="fas fa-trash-alt"></i></button></td>' +
                '</tr>';
            $('#riwayat-empty').remove();
            $('#tabel-riwayat tbody').prepend(rowRiwayat);
            $('#riwayat-section').show();
            // Update counter
            var count = parseInt($('#rw-count').text()) || 0;
            $('#rw-count').text(count + 1);
        }

        // ---- Handler delete baris riwayat ----
        $('#tabel-riwayat tbody').on('click', '.rw-btn-hapus', function() {
            var $tr        = $(this).closest('tr');
            var noAntrian  = $(this).data('antrian');

            Swal.fire({
                title: '',
                html: `
                    <div style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Riwayat Antrian</h5>

                        </div>
                        <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                            Apakah Anda yakin ingin menghapus antrian <b>A-${noAntrian}</b>? Data yang telah dihapus tidak dapat dikembalikan.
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
                    // Hapus dari localStorage
                    var riwayatKey = 'riwayat_antrian_<?php echo date("Y-m-d"); ?>_poli_<?php echo ($id_poli ?: "0"); ?>';
                    var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
                    riwayatArr = riwayatArr.filter(function(item) {
                        return String(item.noAntrian) !== String(noAntrian);
                    });
                    localStorage.setItem(riwayatKey, JSON.stringify(riwayatArr));

                    // Hapus baris dari tabel riwayat
                    $tr.fadeOut(250, function() {
                        $tr.remove();
                        // Update counter
                        var count = parseInt($('#rw-count').text()) || 0;
                        if (count > 0) $('#rw-count').text(count - 1);
                        // Jika tabel kosong, tampilkan pesan
                        if ($('#tabel-riwayat tbody tr').length === 0) {
                            $('#tabel-riwayat tbody').append(
                                '<tr id="riwayat-empty"><td colspan="7" style="text-align:center;color:#94a3b8;padding:18px;">Belum ada riwayat antrian hari ini.</td></tr>'
                            );
                        }
                    });
                }
            });
        });

        // ---- Restore riwayat dari localStorage saat halaman dimuat ----
        (function restoreRiwayatFromStorage() {
            var riwayatKey = 'riwayat_antrian_<?php echo date("Y-m-d"); ?>_poli_<?php echo ($id_poli ?: "0"); ?>';
            var riwayatArr = JSON.parse(localStorage.getItem(riwayatKey) || '[]');
            if (riwayatArr.length > 0) {
                riwayatArr.forEach(function(item) {
                    tambahRowRiwayat(item.noAntrian, item.namaPas, item.noDaftar, item.dokter, item.waktu);
                });
            }
        })();

        // Handler untuk btnPeriksa dipindahkan ke modal_periksa.php

    });
</script>

<?php include "modal_periksa.php"; ?>

