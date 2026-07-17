<?php 
  require_once "koneksi.php";
 ?>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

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
    .dl-card-icon.warning { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.success { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.info    { background: #0588F0; color: #ffffffff; }
    .dl-card-icon.danger  { background: #0588F0; color: #ffffffff; }
    .dl-card-content { display: flex; flex-direction: column; justify-content: center; }
    .dl-card-value { font-size: 28px; font-weight: 700; margin: 0; line-height: 1.2; }
    .dl-card-value.warning { color: #2563eb; }
    .dl-card-value.success { color: #2563eb; }
    .dl-card-value.info    { color: #2563eb; }
    .dl-card-value.danger  { color: #2563eb; }
    .dl-card-label { font-size: 13px; font-weight: 600; color: #64748b; margin: 0; margin-top: 4px; }

    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #ffffff; margin-bottom: 28px; }
    table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; padding: 12px 15px; white-space: nowrap; border-top: none; }
    table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; vertical-align: middle; padding: 13px 15px; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }
    table.dataTable tbody tr:nth-child(even) td, table.dataTable tbody tr.even td { background-color: #f8fafc !important; }

    /* Btn Panggil */
    .dl-btn-panggil {
      width: 30px; height: 30px; border-radius: 50%; border: none;
      display: inline-flex; align-items: center; justify-content: center;
      color: #ffffff; font-size: 12px; cursor: pointer; transition: all 0.15s; vertical-align: middle; margin-left: 3px;
    }
    .dl-btn-panggil.aktif  { background: #3b82f6; }
    .dl-btn-panggil.aktif:hover { background: #2563eb; box-shadow: 0 0 0 3px rgba(59,130,246,0.3); }
    .dl-btn-panggil.dipanggil { background: #f59e0b; }
    .dl-btn-panggil.dipanggil:hover { background: #d97706; }
    .dl-btn-panggil.disabled-btn { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; pointer-events: none; }

    /* Btn Selesai */
    .dl-btn-selesai {
      height: 28px; padding: 0 10px; border-radius: 6px; border: none;
      background: #16a34a; color: #fff; font-size: 11px; font-weight: 600;
      cursor: pointer; display: inline-flex; align-items: center; gap: 5px;
      transition: background 0.15s; vertical-align: middle;
    }
    .dl-btn-selesai:hover { background: #16a34a; }

    /* Riwayat section */
    .dl-section-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 8px; }
    .dl-badge-riwayat { font-size: 11px; font-weight: 600; background: #22c55e; color: #fff; border-radius: 20px; padding: 2px 10px; min-width: 24px; text-align: center; }

    /* Btn Delete - sama dengan halaman dokter & farmasi */
    .rw-btn-hapus-ant { width: 28px; height: 28px; border-radius: 50%; border: 1px solid #fecaca; background: #fff; display: inline-flex; align-items: center; justify-content: center; color: #ef4444; font-size: 11px; cursor: pointer; transition: background 0.15s, color 0.15s; padding: 0; }
    .rw-btn-hapus-ant:hover { background: #ef4444; color: #fff; border-color: #ef4444; }

    /* Modal konfirmasi delete */
    #modal-hapus-backdrop {
      display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45);
      z-index: 9999; align-items: center; justify-content: center;
    }
    #modal-hapus-backdrop.show { display: flex; }
    #modal-hapus-box {
      background: #fff; border-radius: 14px; padding: 28px 32px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.18); max-width: 380px; width: 90%;
      text-align: center;
    }
    #modal-hapus-box .mh-icon { font-size: 40px; color: #ef4444; margin-bottom: 10px; }
    #modal-hapus-box h5 { font-weight: 700; color: #0f172a; margin-bottom: 6px; }
    #modal-hapus-box p { color: #64748b; font-size: 13px; margin-bottom: 22px; }
    .mh-btn-cancel {
      padding: 8px 22px; border-radius: 20px; border: 1px solid #e2e8f0;
      background: #f8fafc; color: #475569; font-weight: 600; font-size: 13px;
      cursor: pointer; margin-right: 10px; transition: background 0.15s;
    }
    .mh-btn-cancel:hover { background: #e2e8f0; }
    .mh-btn-hapus {
      padding: 8px 22px; border-radius: 20px; border: none;
      background: #ef4444; color: #fff; font-weight: 600; font-size: 13px;
      cursor: pointer; transition: background 0.15s;
    }
    .mh-btn-hapus:hover { background: #dc2626; }
  </style>

<div style="padding: 24px;">
    <div class="dl-page-title">Panggilan Antrian</div>

    <div class="dl-card-wrapper">
        <div class="dl-card">
            <div class="dl-card-icon warning"><i class="bi-people"></i></div>
            <div class="dl-card-content">
                <span id="jml-antrian" class="dl-card-value warning">0</span>
                <span class="dl-card-label">Jumlah Antrian</span>
            </div>
        </div>
        <div class="dl-card">
            <div class="dl-card-icon success"><i class="bi-person-check"></i></div>
            <div class="dl-card-content">
                <span id="ant-sekarang" class="dl-card-value success">-</span>
                <span class="dl-card-label">Antrian Sekarang</span>
            </div>
        </div>
        <div class="dl-card">
            <div class="dl-card-icon info"><i class="bi-person-plus"></i></div>
            <div class="dl-card-content">
                <span id="ant-selanjutnya" class="dl-card-value info">-</span>
                <span class="dl-card-label">Antrian Selanjutnya</span>
            </div>
        </div>
        <div class="dl-card">
            <div class="dl-card-icon danger"><i class="bi-person"></i></div>
            <div class="dl-card-content">
                <span id="sisa-ant" class="dl-card-value danger">0</span>
                <span class="dl-card-label">Sisa Antrian</span>
            </div>
        </div>
    </div>

    <!-- Tabel Antrian Aktif -->
    <div class="dl-section-title">
        <i class="bi-list-ol" style="color:#2563eb;"></i> Antrian Aktif
    </div>
    <div class="dl-table-wrap">
        <table id="tbl-antrian" class="table display" style="width:100%;">
            <thead>
            <tr>
                <th style="text-align:center;">Nomor Antrian</th>
                <th>Status</th>
                <th>No Registrasi</th>
                <th>Nama Pasien</th>
                <th>Nomor RM</th>
                <th style="text-align:center; padding-left: 20px;">Panggil</th>
            </tr>
            </thead>
        </table>
    </div>

    <!-- Tabel Riwayat Antrian -->
    <div class="dl-section-title">
        <i class="bi-clock-history" style="color:#22c55e;"></i> Riwayat Antrian Hari Ini
        <span class="dl-badge-riwayat" id="badge-riwayat">0</span>
    </div>
    <div class="dl-table-wrap">
        <table id="tbl-riwayat" class="table display" style="width:100%;">
            <thead>
            <tr>
                <th style="text-align:center;">Nomor Antrian</th>
                <th>No Registrasi</th>
                <th>Nama Pasien</th>
                <th>Nomor RM</th>
                <th style="text-align:center;">Waktu Selesai</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Audio bell -->
<audio id="bell-antrian" src="assets/audio/tingtung.mp3" preload="auto"></audio>

<!-- jQuery -->
<script src="assets/js/jquery-3.6.0.min.js"></script>
<!-- DataTables -->
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.10.25/datatables.min.js"></script>
<!-- ResponsiveVoice -->
<script src="https://code.responsivevoice.org/responsivevoice.js?key=jQZ2zcdq"></script>

<script type="text/javascript">
$(document).ready(function() {

  // ============================================================
  // TABEL ANTRIAN AKTIF
  // ============================================================
  var tblAntrian = $('#tbl-antrian').DataTable({
    lengthChange: false,
    searching: false,
    info: false,
    dom: 't',
    paging: false,
    ajax: {
      url: "panggilan-antrian/get_antrian.php",
      dataSrc: function(json) {
        json.data.sort(function(a, b) {
          return parseInt(a.no_antrian, 10) - parseInt(b.no_antrian, 10);
        });
        return json.data;
      }
    },
    columns: [
      {
        data: "no_antrian",
        width: "100px",
        className: "text-center",
        render: function(data, type) {
          if (type === "sort" || type === "type") return parseInt(data, 10);
          return '<span style="color:#2563eb;font-size:15px;font-weight:700;">A-' + data + '</span>';
        }
      },
      { data: "status", visible: false },
      { data: "no_daftar",  width: "130px" },
      { data: "nama_pas",   width: "200px", className: "text-left" },
      { data: "nomor_rm",   width: "100px", className: "text-left" },
      {
        data: null,
        orderable: false,
        searchable: false,
        width: "170px",
        className: "text-left",
        render: function(data, type, row, meta) {
          var s   = String(data.status || "");
          var id  = data.id;
          var no  = data.no_antrian;
          var idx = meta.row;

          if (s === "") return '<span style="display:block;text-align:left;padding-left:12px;">-</span>';

          if (s === "0") {
            if (idx === 0) {
              return '<button class="dl-btn-panggil aktif" onclick="panggilAntrian(' + id + ',' + no + ')" title="Panggil">' +
                       '<i class="bi-mic-fill"></i>' +
                     '</button>';
            } else {
              return '<button class="dl-btn-panggil disabled-btn" disabled title="Tunggu giliran">' +
                       '<i class="bi-mic-fill"></i>' +
                     '</button>';
            }
          } else if (s === "1") {
            return '<button class="dl-btn-panggil dipanggil" onclick="panggilAntrian(' + id + ',' + no + ')" title="Panggil Ulang">' +
                     '<i class="bi-mic-fill"></i>' +
                   '</button> ' +
                   '<button class="dl-btn-selesai" onclick="selesaiAntrian(' + id + ')" title="Selesai">' +
                     '<i class="bi-check-lg"></i> Selesai' +
                   '</button>';
          }
          return '<span style="display:block;text-align:left;padding-left:12px;">-</span>';
        }
      }
    ],
    order: [],
    ordering: false,
    iDisplayLength: 100,
    language: { emptyTable: '<span style="color:#94a3b8;">Tidak ada antrian saat ini.</span>' }
  });

  // ============================================================
  // TABEL RIWAYAT
  // ============================================================
  var tblRiwayat = $('#tbl-riwayat').DataTable({
    lengthChange: false,
    searching: false,
    info: false,
    dom: 't',
    paging: false,
    ajax: {
      url: "panggilan-antrian/get_riwayat_antrian.php",
      dataSrc: "data"
    },
    columns: [
      {
        data: "no_antrian",
        className: "text-center",
        render: function(data) {
          return '<span style="color:#22c55e;font-size:14px;font-weight:700;">A-' + data + '</span>';
        }
      },
      { data: "no_daftar" },
      { data: "nama_pas" },
      { data: "nomor_rm" },
      {
        data: "updated_date",
        className: "text-center",
        render: function(data) {
          if (!data) return "-";
          var t = new Date(data.replace(" ", "T"));
          return String(t.getHours()).padStart(2,"0") + ":" + String(t.getMinutes()).padStart(2,"0");
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        width: "60px",
        className: "text-center",
        render: function(data) {
          return '<button class="rw-btn-hapus-ant" onclick="konfirmasiHapus(' + data.id + ', \'A-' + data.no_antrian + '\')" title="Hapus"><i class="fas fa-trash-alt"></i></button>';
        }
      }
    ],
    order: [],
    ordering: false,
    iDisplayLength: 100,
    language: { emptyTable: '<span style="color:#94a3b8;">Belum ada antrian yang selesai hari ini.</span>' },
    drawCallback: function() {
      $('#badge-riwayat').text(this.api().data().count());
    }
  });

  // ============================================================
  // FUNGSI GLOBAL: PANGGIL ANTRIAN
  // ============================================================
  window.panggilAntrian = function(id, noAntrian) {
    // Putar suara
    try {
      var bell = document.getElementById('bell-antrian');
      if (bell) {
        bell.pause(); bell.currentTime = 0;
        bell.play().then(function() {
          var delay = (!isNaN(bell.duration) && bell.duration > 0) ? bell.duration * 770 : 500;
          setTimeout(function() { speakNomor(noAntrian); }, delay);
        }).catch(function() { speakNomor(noAntrian); });
      } else {
        speakNomor(noAntrian);
      }
    } catch(e) { speakNomor(noAntrian); }

    // Update status ke 1 di DB
    $.post("panggilan-antrian/update.php", { id: id }, function() {
      tblAntrian.ajax.reload(null, false);
      refreshStats();
    });
  };

  function speakNomor(no) {
    try {
      responsiveVoice.speak("Nomor Antrian A, " + no + ", silakan menuju meja pendaftaran", "Indonesian Male", { rate: 0.9, pitch: 1, volume: 1 });
    } catch(e) {}
  }

  // ============================================================
  // FUNGSI GLOBAL: SELESAI ANTRIAN
  // ============================================================
  window.selesaiAntrian = function(id) {
    $.ajax({
      url: "panggilan-antrian/selesai_antrian.php",
      type: "POST",
      data: { id: id },
      complete: function() {
        // Reload tabel & stats apapun hasilnya
        tblAntrian.ajax.reload(null, false);
        tblRiwayat.ajax.reload(null, false);
        refreshStats();
      },
      error: function(xhr) {
        console.error("Selesai error:", xhr.status, xhr.responseText);
      }
    });
  };

  // ============================================================
  // REFRESH STATISTIK
  // ============================================================
  function refreshStats() {
    $('#jml-antrian').load('panggilan-antrian/get_jumlah_antrian.php');
    $('#ant-sekarang').load('panggilan-antrian/get_antrian_sekarang.php');
    $('#ant-selanjutnya').load('panggilan-antrian/get_antrian_selanjutnya.php');
    $('#sisa-ant').load('panggilan-antrian/get_sisa_antrian.php');
  }

  // Load awal
  refreshStats();

  // Auto refresh setiap 3 detik
  setInterval(function() {
    refreshStats();
    tblAntrian.ajax.reload(null, false);
    tblRiwayat.ajax.reload(null, false);
  }, 3000);

});

  // ============================================================
  // FUNGSI GLOBAL: KONFIRMASI & HAPUS ANTRIAN
  // ============================================================
  window.konfirmasiHapus = function(id, label) {
      Swal.fire({
          title: '',
          html: `
              <div style="text-align: left;">
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                      <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">Hapus Riwayat Antrian</h5>

                  </div>
                  <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                      Apakah Anda yakin ingin menghapus antrian <b>${label}</b>? Data yang telah dihapus tidak dapat dikembalikan.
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
                  url: "panggilan-antrian/delete_antrian.php",
                  type: "POST",
                  data: { id: id },
                  success: function(res) {
                      tblRiwayat.ajax.reload(null, false);
                      refreshStats();
                  },
                  error: function(xhr) {
                      console.error("Delete error:", xhr.status, xhr.responseText);
                      Swal.fire('Gagal', 'Gagal menghapus data. Silakan coba lagi.', 'error');
                  }
              });
          }
      });
  };

</script>
