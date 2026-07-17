<?php 
	$tgl_ini = date('Y-m-d');
	// Pasien hari ini
	$query_pasien = "SELECT Count(no_antrian) AS total FROM tbl_daftarpasien WHERE tgl_daftar = '$tgl_ini'";
	$sql_pasien = mysqli_query($conn, $query_pasien) or die ($conn->error);
	$dpasien = mysqli_fetch_array($sql_pasien);
	$tpasien = $dpasien['total'];

	// Pendapatan klinik hari ini
	$query_totransaksi = "SELECT SUM(total_penjualan) AS total_penjualan FROM tbl_transaksi WHERE tgl_transaksi = '$tgl_ini'";
	$sql_totransaksi = mysqli_query($conn, $query_totransaksi) or die ($conn->error);
	$dtransaksi = mysqli_fetch_array($sql_totransaksi);
	$total_transaksi = $dtransaksi['total_penjualan'] ? $dtransaksi['total_penjualan'] : 0;

	// Pendapatan apotek hari ini (Penjualan)
	$query_tpenjualan = "SELECT SUM(total_penjualan) AS total FROM tbl_penjualan WHERE tgl_penjualan = '$tgl_ini'";
	$sql_tpenjualan = mysqli_query($conn, $query_tpenjualan) or die ($conn->error);
	$dpenjualan = mysqli_fetch_array($sql_tpenjualan);
	$tpenjualan = $dpenjualan['total'] ? $dpenjualan['total'] : 0;
	
	// Total transaksi hari ini (count)
	$query_count_trans = "SELECT COUNT(*) AS total FROM tbl_transaksi WHERE tgl_transaksi = '$tgl_ini'";
	$sql_count_trans = mysqli_query($conn, $query_count_trans) or die ($conn->error);
	$dcount_trans = mysqli_fetch_array($sql_count_trans);
	$tcount_trans = $dcount_trans['total'];
?>

<div class="row mb-4">
    <!-- Card 1 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #0588F0; color: #ffffffff; margin-right: 15px;">
                <i class="fas fa-user-friends" style="font-size: 20px;"></i>
            </div>
            <div>
                <div class="dash-title">Pasien Hari Ini</div>
                <div class="dash-value"><?php echo number_format($tpasien); ?> Pasien</div>
            </div>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #e4bb1aff; color: #ffffffff; margin-right: 15px;">
                <div style="position: relative; display: inline-block;">
                    <i class="fas fa-stethoscope" style="font-size: 20px;"></i>
                    <i class="fas fa-clock" style="position: absolute; bottom: -2px; right: -6px; font-size: 11px; background: #c2c2c5ff; border-radius: 50%; padding: 1px;"></i>
                </div>
            </div>
            <div>
                <div class="dash-title">Menunggu Dokter</div>
                <div class="dash-value">8 Antrian</div>
            </div>
        </div>
    </div>
    <!-- Card 3 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #e4bb1aff; color: #ffffffff; margin-right: 15px;">
                <div style="position: relative; display: inline-block;">
                    <i class="fas fa-capsules" style="font-size: 20px;"></i>
                    <i class="fas fa-clock" style="position: absolute; bottom: -2px; right: -6px; font-size: 11px; background: #c2c2c5ff; border-radius: 50%; padding: 1px;"></i>
                </div>
            </div>
            <div>
                <div class="dash-title">Menunggu Apotek</div>
                <div class="dash-value">5 Antrian</div>
            </div>
        </div>
    </div>
    <!-- Card 4 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #2B9A66; color: #ffffffff; margin-right: 15px;">
                <div style="position: relative; display: inline-block;">
                    <i class="fas fa-file-alt" style="font-size: 20px;"></i>
                </div>
            </div>
            <div>
                <div class="dash-title">Pendapatan Klinik Hari Ini</div>
                <div class="dash-value">Rp<?php echo number_format($total_transaksi, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>
    <!-- Card 5 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #2B9A66; color: #ffffffff; margin-right: 15px;">
                <div style="position: relative; display: inline-block;">
                    <i class="fas fa-clipboard-list" style="font-size: 20px;"></i>
                </div>
            </div>
            <div>
                <div class="dash-title">Pendapatan Apotek Hari Ini</div>
                <div class="dash-value">Rp<?php echo number_format($tpenjualan, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>
    <!-- Card 6 -->
    <div class="col-md-4 mb-3">
        <div class="dash-card d-flex align-items-center">
            <div class="dash-icon-container" style="background-color: #2B9A66; color: #ffffffff;; margin-right: 15px;">
                <div style="position: relative; display: inline-block;">
                    <i class="fas fa-credit-card" style="font-size: 20px;"></i>
                </div>
            </div>
            <div>
                <div class="dash-title">Total Transaksi Hari Ini</div>
                <div class="dash-value"><?php echo number_format($tcount_trans); ?> Transaksi</div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="row">
    <div class="col-12">
        <div class="dash-card mb-4" style="height: auto;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="dash-bottom-card-title mb-1">Kunjungan Pasien</h5>
                    <p class="dash-title mb-0">Grafik tren jumlah kunjungan pasien 7 hari terakhir</p>
                </div>
                <div>
                    <div class="dropdown">
                        <button class="btn d-flex justify-content-between align-items-center" type="button" id="chartFilterDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 6px; border: 1px solid #e2e8f0; width: 140px; font-size: 12px; color: #475569; background: white; padding: 6px 12px; box-shadow: none;">
                            <span>7 Hari Terakhir</span>
                            <i class="fas fa-chevron-down text-muted" style="font-size: 10px;"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-1" aria-labelledby="chartFilterDropdown" style="border-radius: 8px; font-size: 12px; min-width: 140px; padding: 8px 0;">
                            <a class="dropdown-item py-2 bg-light rounded" href="#" style="margin: 0 8px; width: calc(100% - 16px); font-weight: 500; color: #334155;">7 Hari Terakhir</a>
                            <a class="dropdown-item py-2" href="#" style="margin: 0 8px; width: calc(100% - 16px); color: #475569;">1 Bulan Terakhir</a>
                            <a class="dropdown-item py-2" href="#" style="margin: 0 8px; width: calc(100% - 16px); color: #475569;">6 Bulan Terakhir</a>
                            <a class="dropdown-item py-2" href="#" style="margin: 0 8px; width: calc(100% - 16px); color: #475569;">1 Tahun Terakhir</a>
                        </div>
                    </div>
                    <style>
                        #chartFilterDropdown::after { display: none; /* Hide default bootstrap caret */ }
                    </style>
                </div>
            </div>
            <div class="canvas" style="height: 300px;">
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Status Antrian -->
    <div class="col-md-6 mb-4 d-flex flex-column">
        <div class="dash-card flex-fill">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="dash-bottom-card-title mb-0">Status Antrian hari ini</h5>
                <a href="?page=antrian" class="btn btn-primary btn-sm" style="border-radius: 6px; font-size: 12px; font-weight: 500; background-color: #0ea5e9; border: none;">Lihat Antrian</a>
            </div>
            
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div class="text-secondary" style="font-size: 14px;"><i class="far fa-clock text-primary mr-2"></i> Menunggu Dokter</div>
                <div class="font-weight-bold">8</div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div class="text-secondary" style="font-size: 14px;"><i class="fas fa-stethoscope text-info mr-2"></i> Dalam Pemeriksaan</div>
                <div class="font-weight-bold">2</div>
            </div>
            <div class="d-flex justify-content-between align-items-center pb-1">
                <div class="text-secondary" style="font-size: 14px;"><i class="fas fa-check text-success mr-2"></i> Selesai Pemeriksaan</div>
                <div class="font-weight-bold">3</div>
            </div>
        </div>
    </div>

    <!-- Pasien Terdaftar Terbaru -->
    <div class="col-md-6 mb-4 d-flex flex-column">
        <div class="dash-card flex-fill">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="dash-bottom-card-title mb-0">Pasien Terdaftar Terbaru</h5>
                <a href="?page=datapendaftaran" class="btn btn-primary btn-sm" style="border-radius: 6px; font-size: 12px; font-weight: 500; background-color: #0ea5e9; border: none;">Lihat Semua</a>
            </div>
            
            <?php
            $query_terbaru = "SELECT tbl_pasien.nama_pas, tbl_daftarpasien.tgl_daftar 
                              FROM tbl_daftarpasien 
                              INNER JOIN tbl_pasien ON tbl_daftarpasien.nomor_rm = tbl_pasien.nomor_rm 
                              ORDER BY tbl_daftarpasien.no_daftar DESC LIMIT 2";
            $sql_terbaru = mysqli_query($conn, $query_terbaru);
            while($data_terbaru = mysqli_fetch_array($sql_terbaru)) {
            ?>
            <div class="border rounded p-3 mb-3" style="border-color: #e2e8f0 !important;">
                <div class="font-weight-bold text-dark" style="font-size: 14px;"><?php echo $data_terbaru['nama_pas']; ?></div>
                <div class="text-muted mt-1" style="font-size: 12px;"><?php echo date('d-m-Y', strtotime($data_terbaru['tgl_daftar'])); ?></div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php 
	// Chart Data (Mocking past 7 days for the new chart design)
    $labels = [];
    $data_kunjungan = [];
    for($i=6; $i>=0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $labels[] = date('j M', strtotime($date));
        
        $q = "SELECT Count(no_antrian) AS total FROM tbl_daftarpasien WHERE tgl_daftar = '$date'";
        $res = mysqli_query($conn, $q);
        $row = mysqli_fetch_assoc($res);
        $data_kunjungan[] = $row['total'];
    }
?>
<script>
    if(document.getElementById('myChart')) {
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Kunjungan Pasien',
                    data: <?php echo json_encode($data_kunjungan); ?>,
                    backgroundColor: '#0ea5e9',
                    borderRadius: 4,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 25,
                            max: 100,
                            fontColor: '#94a3b8',
                            fontSize: 11
                        },
                        gridLines: {
                            color: '#f1f5f9',
                            drawBorder: false,
                            zeroLineColor: '#f1f5f9'
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: '#94a3b8',
                            fontSize: 11
                        },
                        gridLines: {
                            display: false,
                            drawBorder: false
                        }
                    }]
                },
                legend: {
                    display: false
                },
                cornerRadius: 20
            },
            plugins: [{
                afterDatasetsDraw: function(chart) {
                    var ctx = chart.ctx;
                    chart.data.datasets.forEach(function(dataset, i) {
                        var meta = chart.getDatasetMeta(i);
                        if (!meta.hidden) {
                            meta.data.forEach(function(element, index) {
                                var dataString = dataset.data[index].toString();
                                if(dataString === '0') return; // Do not draw 0
                                ctx.fillStyle = 'white';
                                ctx.font = '11px Inter, sans-serif';
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'middle';
                                var position = element.tooltipPosition();
                                ctx.fillText(dataString, position.x, position.y + 12);
                            });
                        }
                    });
                }
            }]
        });
    }
</script>
