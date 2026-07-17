<link rel="stylesheet" href="asset/datepicker/datepicker.min.css">
<style>
    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    .dl-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 24px; margin-bottom: 24px; }
    
    .report-card {
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px;
        text-align: center; transition: all 0.2s; height: 100%; display: flex; flex-direction: column;
        justify-content: center; align-items: center; gap: 16px;
    }
    .report-card:hover {
        background: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: #cbd5e1; transform: translateY(-2px);
    }
    .report-icon { font-size: 36px; color: #007bff; margin-bottom: 4px; }
    .report-title { font-size: 15px; font-weight: 600; color: #1e293b; margin: 0; line-height: 1.4; }
    .report-desc { font-size: 13px; color: #64748b; margin: 0; }
    
    .dl-btn-darkblue {
        background: #007bff; border: 1px solid #0069d9; border-radius: 6px;
        padding: 8px 20px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-darkblue:hover { background: #0069d9; color: #ffffff; text-decoration: none; }
    
    .chart-container {
        position: relative; height: 300px; width: 100%;
        background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 24px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .chart-title { font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 12px; text-align: center; }
</style>

<?php
$hari_ini = date("d-m-Y");
$hari_sem = date("01-m-Y");
$current_year = date("Y");

$cara_bayar_options = "";
$query_cb = mysqli_query($conn, "SELECT * FROM cara_bayar");
while ($dataku = mysqli_fetch_array($query_cb)) {
    $cara_bayar_options .= '<option value="'.$dataku['cara_bayar'].'">'.$dataku['cara_bayar'].'</option>';
}

// Chart Data Aggregation
$kunjungan_data = array_fill(1, 12, 0);
$pendapatan_data = array_fill(1, 12, 0);
$penjualan_data = array_fill(1, 12, 0);
$pembelian_data = array_fill(1, 12, 0);

// 1. Kunjungan Pasien
$q1 = mysqli_query($conn, "SELECT tgl_daftar FROM tbl_daftarpasien");
while($r = mysqli_fetch_assoc($q1)) {
    $d = $r['tgl_daftar'];
    $m = 0;
    if(strlen($d) >= 10) {
        if(substr($d, 0, 4) == $current_year) $m = (int)substr($d, 5, 2);
        else if(substr($d, 6, 4) == $current_year) $m = (int)substr($d, 3, 2);
    }
    if($m >= 1 && $m <= 12) $kunjungan_data[$m]++;
}

// 2. Pendapatan Klinik
$q2 = mysqli_query($conn, "SELECT tgl_transaksi, total_penjualan FROM tbl_transaksi");
while($r = mysqli_fetch_assoc($q2)) {
    $d = $r['tgl_transaksi'];
    $m = 0;
    if(strlen($d) >= 10) {
        if(substr($d, 0, 4) == $current_year) $m = (int)substr($d, 5, 2);
        else if(substr($d, 6, 4) == $current_year) $m = (int)substr($d, 3, 2);
    }
    if($m >= 1 && $m <= 12) $pendapatan_data[$m] += (int)$r['total_penjualan'];
}

// 3. Penjualan Obat
$q3 = mysqli_query($conn, "SELECT tgl_penjualan, total_penjualan FROM tbl_penjualan");
while($r = mysqli_fetch_assoc($q3)) {
    $d = $r['tgl_penjualan'];
    $m = 0;
    if(strlen($d) >= 10) {
        if(substr($d, 0, 4) == $current_year) $m = (int)substr($d, 5, 2);
        else if(substr($d, 6, 4) == $current_year) $m = (int)substr($d, 3, 2);
    }
    if($m >= 1 && $m <= 12) $penjualan_data[$m] += (int)$r['total_penjualan'];
}

// 4. Pembelian Obat
$q4 = mysqli_query($conn, "SELECT tgl_pembelian, total_pembelian FROM tbl_pembelian");
while($r = mysqli_fetch_assoc($q4)) {
    $d = $r['tgl_pembelian'];
    $m = 0;
    if(strlen($d) >= 10) {
        if(substr($d, 0, 4) == $current_year) $m = (int)substr($d, 5, 2);
        else if(substr($d, 6, 4) == $current_year) $m = (int)substr($d, 3, 2);
    }
    if($m >= 1 && $m <= 12) $pembelian_data[$m] += (int)$r['total_pembelian'];
}
?>

<div style="padding: 24px;">
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Laporan Data Klinik <?php echo $nama_klinik; ?></div>
    </div>

    <!-- Modul Laporan Cards -->
    <div class="dl-card">
        <div style="margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
            <h5 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0;">Modul Laporan & Analitik</h5>
            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Pilih jenis laporan yang ingin Anda proses dan cetak.</p>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-users report-icon" style="color: #007bff;"></i>
                    <h6 class="report-title">Kunjungan Pasien Rawat Jalan</h6>
                    <p class="report-desc">Rekapitulasi kunjungan bulanan</p>
                    <button data-toggle="modal" data-target="#modal_lapor_pasien" class="dl-btn-darkblue">
                        <i class="fas fa-file-invoice"></i> Proses Laporan
                    </button>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-wallet report-icon" style="color: #007bff;"></i>
                    <h6 class="report-title">Pendapatan Klinik Rawat Jalan</h6>
                    <p class="report-desc">Rekapitulasi finansial bulanan</p>
                    <button data-toggle="modal" data-target="#modal_lapor_pendapatan" class="dl-btn-darkblue">
                        <i class="fas fa-file-invoice"></i> Proses Laporan
                    </button>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-pills report-icon" style="color: #007bff;"></i>
                    <h6 class="report-title">Penjualan Obat Apotek</h6>
                    <p class="report-desc">Data transaksi keluar apotek</p>
                    <button data-toggle="modal" data-target="#modal_lapor_penjualan" class="dl-btn-darkblue">
                        <i class="fas fa-file-invoice"></i> Proses Laporan
                    </button>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-boxes report-icon" style="color: #007bff;"></i>
                    <h6 class="report-title">Pembelian Obat Apotek</h6>
                    <p class="report-desc">Data transaksi masuk (restok)</p>
                    <button data-toggle="modal" data-target="#modal_lapor_pembelian" class="dl-btn-darkblue">
                        <i class="fas fa-file-invoice"></i> Proses Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Grafik Kunjungan Pasien (<?php echo $current_year; ?>)</div>
                <canvas id="chartKunjungan"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Grafik Pendapatan Klinik (<?php echo $current_year; ?>)</div>
                <canvas id="chartPendapatan"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Grafik Penjualan Obat Apotek (<?php echo $current_year; ?>)</div>
                <canvas id="chartPenjualan"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Grafik Pembelian Obat Apotek (<?php echo $current_year; ?>)</div>
                <canvas id="chartPembelian"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Kunjungan Pasien -->
<div class="modal fade" id="modal_lapor_pasien" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">
            <i class="fas fa-users" style="color: #007bff; margin-right: 8px;"></i> Laporan Kunjungan Pasien
        </h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form role="form" method="GET" action="laporan/cetakpasien.php" target="_blank">
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Awal</label>
                <input type="text" value="<?php echo $hari_sem; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Akhir</label>
                <input type="text" value="<?php echo $hari_ini; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-12 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Cara Bayar / Asuransi</label>
                <select name="asuransi" class="form-control" style="border: 1px solid #e5e7eb; box-shadow: none;">
                    <?php echo $cara_bayar_options; ?>
                </select>
            </div>
          </div>
          <div class="mt-4 text-right">
            <button type="button" class="btn" data-dismiss="modal" style="background: #f3f4f6; color: #374151; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px; margin-right: 8px;">Batal</button>
            <button type="submit" class="btn" style="background: #007bff; color: white; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px;"><i class="fas fa-print"></i> Cetak Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2: Pendapatan Klinik -->
<div class="modal fade" id="modal_lapor_pendapatan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">
            <i class="fas fa-wallet" style="color: #007bff; margin-right: 8px;"></i> Laporan Pendapatan Klinik
        </h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form role="form" method="GET" action="laporan/lapor_biling.php" target="_blank">
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Awal</label>
                <input type="text" value="<?php echo $hari_sem; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tanggal Akhir</label>
                <input type="text" value="<?php echo $hari_ini; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-12 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Cara Bayar / Asuransi</label>
                <select name="asuransi" class="form-control" style="border: 1px solid #e5e7eb; box-shadow: none;">
                    <?php echo $cara_bayar_options; ?>
                </select>
            </div>
          </div>
          <div class="mt-4 text-right">
            <button type="button" class="btn" data-dismiss="modal" style="background: #f3f4f6; color: #374151; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px; margin-right: 8px;">Batal</button>
            <button type="submit" class="btn" style="background: #007bff; color: white; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px;"><i class="fas fa-print"></i> Cetak Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal 3: Penjualan Obat Apotek -->
<div class="modal fade" id="modal_lapor_penjualan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">
            <i class="fas fa-pills" style="color: #007bff; margin-right: 8px;"></i> Laporan Penjualan Obat
        </h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form role="form" method="GET" action="laporan/cetak.php" target="_blank">
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tgl Awal Penjualan</label>
                <input type="text" value="<?php echo $hari_sem; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tgl Akhir Penjualan</label>
                <input type="text" value="<?php echo $hari_ini; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
          </div>
          <div class="mt-4 text-right">
            <button type="button" class="btn" data-dismiss="modal" style="background: #f3f4f6; color: #374151; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px; margin-right: 8px;">Batal</button>
            <button type="submit" class="btn" style="background: #007bff; color: white; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px;"><i class="fas fa-print"></i> Cetak Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal 4: Pembelian Obat Apotek -->
<div class="modal fade" id="modal_lapor_pembelian" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="modal-title m-0" style="font-weight: 600; color: #111827; font-size: 17px;">
            <i class="fas fa-boxes" style="color: #007bff; margin-right: 8px;"></i> Laporan Pembelian Obat
        </h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form role="form" method="GET" action="laporan/cetakpembelian.php" target="_blank">
          <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tgl Awal Pembelian</label>
                <input type="text" value="<?php echo $hari_sem; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px;">Tgl Akhir Pembelian</label>
                <input type="text" value="<?php echo $hari_ini; ?>" class="form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required style="border: 1px solid #e5e7eb; box-shadow: none;">
            </div>
          </div>
          <div class="mt-4 text-right">
            <button type="button" class="btn" data-dismiss="modal" style="background: #f3f4f6; color: #374151; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px; margin-right: 8px;">Batal</button>
            <button type="submit" class="btn" style="background: #007bff; color: white; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 13px;"><i class="fas fa-print"></i> Cetak Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="asset/datepicker/bootstrap-datepicker.min.js"></script>
<script>
$(document).ready(function() {
    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true
    });
    
    $('form[target="_blank"]').on('submit', function() {
        $(this).closest('.modal').modal('hide');
    });

    // Chart.js Configuration
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        },
        elements: {
            line: { tension: 0.3 }
        }
    };

    // 1. Kunjungan Chart
    new Chart(document.getElementById('chartKunjungan').getContext('2d'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Total Kunjungan',
                data: <?php echo json_encode(array_values($kunjungan_data)); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: commonOptions
    });

    // 2. Pendapatan Chart
    const pendapatanOptions = JSON.parse(JSON.stringify(commonOptions));
    pendapatanOptions.plugins = {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: function(context) {
                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                }
            }
        }
    };
    new Chart(document.getElementById('chartPendapatan').getContext('2d'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Pendapatan',
                data: <?php echo json_encode(array_values($pendapatan_data)); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: pendapatanOptions
    });

    // 3. Penjualan Chart
    new Chart(document.getElementById('chartPenjualan').getContext('2d'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Penjualan',
                data: <?php echo json_encode(array_values($penjualan_data)); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: pendapatanOptions
    });

    // 4. Pembelian Chart
    new Chart(document.getElementById('chartPembelian').getContext('2d'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Pembelian',
                data: <?php echo json_encode(array_values($pembelian_data)); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: pendapatanOptions
    });
});
</script>
