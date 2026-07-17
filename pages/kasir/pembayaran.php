<?php 
    $no_daftar = @$_GET['id'];
 ?>
<style>
    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    
    .dl-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .dl-btn-secondary {
        background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #334155;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-secondary:hover { background: #e2e8f0; color: #0f172a; text-decoration: none; }
    .dl-btn-primary {
        background: #3b82f6; border: 1px solid #2563eb; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-primary:hover { background: #2563eb; color: #ffffff; text-decoration: none; }
    .dl-btn-danger-outline {
        background: #ffffff; border: 1px solid #fca5a5; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #dc2626;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-danger-outline:hover { background: #fee2e2; color: #b91c1c; text-decoration: none; }

    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 24px; margin-bottom: 24px; }
    .dl-card-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 20px; }
    .dl-card-title { font-size: 16px; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px;}

    /* Table styles */
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 16px; }
    .dl-table { width: 100%; border-collapse: collapse; }
    .dl-table thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 10px 15px; font-size: 13px; font-weight: 600; color: #475569; text-align: left; }
    .dl-table tbody td { padding: 10px 15px; font-size: 13px; color: #334155; border-bottom: 1px solid #f1f5f9; }
    .dl-table tbody tr:last-child td { border-bottom: none; }
    .dl-table tfoot td { background: #fffbeb; padding: 10px 15px; font-size: 13px; font-weight: 700; color: #0f172a; border-top: 1px solid #fde68a; }

    /* Form styles */
    .dl-form-group { margin-bottom: 16px; }
    .dl-form-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .dl-form-control {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 8px 12px; font-size: 13px; color: #1e293b; background: #ffffff; outline: none; transition: border-color 0.15s;
    }
    .dl-form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1); }
    .dl-form-control:disabled, .dl-form-control[readonly] { background: #f8fafc; color: #94a3b8; }
    
    .dl-input-group { display: flex; align-items: stretch; }
    .dl-input-group .dl-form-control { border-radius: 0 6px 6px 0; border-left: none; }
    .dl-input-group-addon {
        background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px 0 0 6px;
        padding: 8px 12px; font-size: 13px; color: #64748b; display: flex; align-items: center; font-weight: 600;
    }
    
    /* Patient Info Grid */
    .dl-patient-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
    .dl-info-item { display: flex; flex-direction: column; gap: 4px; }
    .dl-info-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; }
    .dl-info-value { font-size: 14px; color: #0f172a; font-weight: 500; }
    
    .dl-badge-warning { background: #fef9c3; color: #854d0e; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
    .dl-badge-success { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }

</style>

<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Pembayaran Tagihan Pasien</div>
        <div style="display: flex; gap: 10px;">
            <a href="?page=kasir" class="dl-btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Data Kasir
            </a>
        </div>
    </div>

    <!-- Data Pasien Card -->
    <div class="dl-card">
        <div class="dl-card-header">
            <h3 class="dl-card-title"><i class="fas fa-user-circle" style="color: #3b82f6;"></i> Informasi Pasien</h3>
        </div>
        
        <?php 
            $query_tampil = "SELECT * FROM tbl_daftarpasien WHERE no_daftar='$no_daftar'";
            $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
            $data = mysqli_fetch_array($sql_tampil);
            //Fungsi Menghitung Umur Pasien
            $tanggal_lahir = new DateTime($data['lhr_pas']);
            $sekarang = new DateTime("today");
            if ($tanggal_lahir > $sekarang) { 
                $thn = "0"; $bln = "0"; $tgl = "0";
            }
            $thn = $sekarang->diff($tanggal_lahir)->y;
            $bln = $sekarang->diff($tanggal_lahir)->m;
            
            $alergi = $data['alergi'] ? $data['alergi'] : "Tidak Ada Alergi";
        ?>
        <div class="dl-patient-info">
            <div class="dl-info-item">
                <span class="dl-info-label">No. Registrasi / RM</span>
                <span class="dl-info-value"><?php echo $data['no_daftar']; ?> <span style="color:#64748b;">(RM: <?php echo $data['nomor_rm']; ?>)</span></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Nama Pasien (Gender)</span>
                <span class="dl-info-value"><?php echo $data['nama_pas']; ?> <span style="color:#64748b;">(<?php echo $data['jk_pas']; ?>)</span></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">TTL / Umur</span>
                <span class="dl-info-value"><?php echo $data['tpt_lahir']; ?>, <?php echo date('d-m-Y',strtotime($data['lhr_pas'])); ?> <span style="color:#64748b;">(<?php echo $thn." thn ".$bln." bln";?>)</span></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Agama</span>
                <span class="dl-info-value"><?php echo $data['agama']; ?></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Alamat</span>
                <span class="dl-info-value"><?php echo $data['alm_pas']; ?></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Cara Bayar / Asuransi</span>
                <span class="dl-info-value"><?php echo $data['asuransi_pas']; ?></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Dokter Pemeriksa</span>
                <span class="dl-info-value"><?php echo $data['nm_dokter']; ?></span>
            </div>
            <div class="dl-info-item">
                <span class="dl-info-label">Alergi</span>
                <span class="dl-info-value">
                    <?php if($data['alergi']) { ?>
                        <span class="dl-badge-warning"><?php echo $alergi; ?></span>
                    <?php } else { ?>
                        <span class="dl-badge-success"><?php echo $alergi; ?></span>
                    <?php } ?>
                </span>
            </div>
        </div>
    </div>

    <!-- 2 Columns Grid for Tables -->
    <div class="row">
        <!-- Col 1: Obat -->
        <div class="col-lg-6 mb-4">
            <div class="dl-card" style="height: 100%; margin-bottom: 0;">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-pills" style="color: #3b82f6;"></i> Tagihan Obat Oral</h3>
                </div>
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Jml</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalBayar = 0; 
                                $nomor = 1;
                                $query_pjlobat = "SELECT tbl_pengobatandetail.*, tbl_dataobat.nm_obat, tbl_dataobat.hrg_obat FROM tbl_pengobatandetail
                                  LEFT JOIN tbl_pengobatan ON tbl_pengobatandetail.no_pengobatan=tbl_pengobatan.no_pengobatan
                                  LEFT JOIN tbl_dataobat ON tbl_pengobatandetail.kd_obat=tbl_dataobat.kd_obat
                                WHERE no_daftar ='$no_daftar' ";
                                $sql_pjlobat = mysqli_query($conn, $query_pjlobat) or die ($conn->error);
                                while($data_pjlobat = mysqli_fetch_array($sql_pjlobat)) {
                                    $subtotal   = $data_pjlobat['subtotal'];
                                    $totalBayar += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td><?php echo $data_pjlobat['nm_obat']; ?> <br><span style="font-size:11px; color:#64748b;"><?php echo $data_pjlobat['akai']; ?></span></td>
                                <td><?php echo $data_pjlobat['jml_jual']; ?></td>
                                <td style="text-align: right;">Rp <?php echo number_format($subtotal,2,',','.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right;">Total Obat Oral:</td>
                                <td style="text-align: right; color: #b91c1c;">Rp <?php echo number_format($totalBayar,2,',','.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Col 2: Racikan -->
        <div class="col-lg-6 mb-4">
            <div class="dl-card" style="height: 100%; margin-bottom: 0;">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-mortar-pestle" style="color: #3b82f6;"></i> Tagihan Obat Racikan</h3>
                </div>
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Jml</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totel_bayar = 0;
                                $nomor = 1;
                                $query_pjlobat = "SELECT tbl_racikandetail.*, tbl_dataobat.nm_obat, tbl_dataobat.hrg_obat FROM tbl_racikandetail
                                  LEFT JOIN tbl_racikan ON tbl_racikandetail.no_pengobatan=tbl_racikan.no_pengobatan
                                  LEFT JOIN tbl_dataobat ON tbl_racikandetail.kd_obat=tbl_dataobat.kd_obat
                                WHERE no_daftar ='$no_daftar' ";
                                $sql_pjlobat = mysqli_query($conn, $query_pjlobat) or die ($conn->error);
                                while($data_pjlobat = mysqli_fetch_array($sql_pjlobat)) {
                                    $subtotal   = $data_pjlobat['subtotal'];
                                    $totel_bayar += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo $data_pjlobat['no']; ?></td> 
                                <td><?php echo $data_pjlobat['nm_obat']; ?></td>
                                <td><?php echo $data_pjlobat['jml_jual']; ?></td>
                                <td style="text-align: right;">Rp <?php echo number_format($subtotal,2,',','.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right;">Total Obat Racik:</td>
                                <td style="text-align: right; color: #b91c1c;">Rp <?php echo number_format($totel_bayar,2,',','.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Col 3: Laborat -->
        <div class="col-lg-6 mb-4">
            <div class="dl-card" style="height: 100%; margin-bottom: 0;">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-microscope" style="color: #3b82f6;"></i> Tagihan Pemeriksaan Laborat</h3>
                </div>
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tindakan / Lab</th>
                                <th>Hasil</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $tota_bayar = 0;
                                $nomor = 1;
                                $query_lab = "SELECT tbl_labdetail.*, tbl_lab.nm_dokter, laborat.nm_lab FROM tbl_labdetail
                                      LEFT JOIN tbl_lab ON tbl_labdetail.no_lab=tbl_lab.no_lab
                                      LEFT JOIN laborat ON tbl_labdetail.kode_lab=laborat.kode_lab
                                      WHERE no_daftar ='$no_daftar' ";
                                $sql_lab = mysqli_query($conn, $query_lab) or die ($conn->error);
                                while($data_lab = mysqli_fetch_array($sql_lab)) {
                                    $totil = $data_lab['hrg_lab'];
                                    $tota_bayar += $totil;
                            ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td><?php echo $data_lab['nm_lab']; ?> <br><span style="font-size:11px; color:#64748b;">Dr: <?php echo $data_lab['nm_dokter']; ?></span></td>
                                <td><?php echo $data_lab['hasil_lab']; ?> Mg/dL</td>
                                <td style="text-align: right;">Rp <?php echo number_format($totil,2,',','.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right;">Total Pemeriksaan Laborat:</td>
                                <td style="text-align: right; color: #b91c1c;">Rp <?php echo number_format($tota_bayar,2,',','.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Col 4: Tindakan -->
        <div class="col-lg-6 mb-4">
            <div class="dl-card" style="height: 100%; margin-bottom: 0;">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-stethoscope" style="color: #3b82f6;"></i> Tagihan Tindakan Dokter</h3>
                </div>
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tindakan Dokter</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $tot_bayar = 0;
                                $nomor = 1;
                                $query_pjltindakan = "SELECT tbl_tindakandetail.*, tbl_tindakan.nm_dokter, data_tindakan.nama_tindakan FROM tbl_tindakandetail
                                  LEFT JOIN tbl_tindakan ON tbl_tindakandetail.no_tindakan=tbl_tindakan.no_tindakan
                                  LEFT JOIN data_tindakan ON tbl_tindakandetail.kd_tindakan=data_tindakan.kd_tindakan
                                WHERE no_daftar ='$no_daftar' ";
                                $sql_pjltindakan = mysqli_query($conn, $query_pjltindakan) or die ($conn->error);
                                while($data_pjltindakan = mysqli_fetch_array($sql_pjltindakan)) {          
                                    $total = $data_pjltindakan['hrg_tindakan'];
                                    $tot_bayar += $total;
                            ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td><?php echo $data_pjltindakan['nama_tindakan']; ?> <br><span style="font-size:11px; color:#64748b;">Dr: <?php echo $data_pjltindakan['nm_dokter']; ?></span></td>
                                <td style="text-align: right;">Rp <?php echo number_format($total,2,',','.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align: right;">Total Harga Tindakan:</td>
                                <td style="text-align: right; color: #b91c1c;">Rp <?php echo number_format($tot_bayar,2,',','.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div> <!-- End Row -->

    <!-- Checkout / Payment Bottom Card -->
    <?php
        $grand_total = $tot_bayar + $totel_bayar + $totalBayar + $tota_bayar;
    ?>
    <div class="dl-card" style="background: #f8fafc; border: 1px solid #cbd5e1;">
        <form method="post" id="simpan_transaksi">     
            <input type="hidden" id="no_transaksi" value="<?php echo $no_daftar; ?>">
            <input type="hidden" name="no_daftar" id="no_daftar" value="<?php echo $data['no_daftar']; ?>">
            <input name="tgl_transaksi" id="tgl_transaksi" type="hidden" value="<?php echo date('Y-m-d'); ?>">
            
            <div class="row">
                <div class="col-md-5">
                    <div style="padding: 10px 0;">
                        <span style="font-size: 14px; font-weight: 600; color: #64748b; text-transform: uppercase;">Total Tagihan Keseluruhan</span>
                        <div style="font-size: 32px; font-weight: 800; color: #b91c1c; margin-top: 4px;">
                            Rp <?php echo number_format($grand_total,2,',','.'); ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-7">
                    <input id="total_penjualan" onkeyup="sum();" type="hidden" value="<?php echo $grand_total; ?>">
                    
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label">Uang Administrasi (Rp)</label>
                                <div class="dl-input-group">
                                    <span class="dl-input-group-addon">Rp</span>
                                    <input id="administrasi" onkeyup="sum();" type="number" class="dl-form-control" placeholder="0">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label">Diskon (Rp)</label>
                                <div class="dl-input-group">
                                    <span class="dl-input-group-addon">Rp</span>
                                    <input id="diskon" onkeyup="sum();" type="number" class="dl-form-control" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="dl-form-group">
                        <label class="dl-form-label" style="color: #b91c1c; font-weight: 700;">Total Pembayaran Fix (Rp)</label>
                        <div class="dl-input-group">
                            <span class="dl-input-group-addon" style="background: #fef2f2; border-color: #fca5a5; color: #b91c1c;">Rp</span>
                            <input type="text" id="total_bayar" class="dl-form-control" placeholder="0" style="font-weight: 700; color: #b91c1c; border-color: #fca5a5; background: #fef2f2;" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label">Uang Bayar (Rp)</label>
                                <div class="dl-input-group">
                                    <span class="dl-input-group-addon">Rp</span>
                                    <input id="jml_uang" onkeyup="sum();" type="number" class="dl-form-control" placeholder="0">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label" style="color: #1d4ed8; font-weight: 700;">Kembalian (Rp)</label>
                                <div class="dl-input-group">
                                    <span class="dl-input-group-addon" style="background: #eff6ff; border-color: #93c5fd; color: #1d4ed8;">Rp</span>
                                    <input type="text" id="jml_kembali" class="dl-form-control" placeholder="0" style="font-weight: 700; color: #1d4ed8; border-color: #93c5fd; background: #eff6ff;" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="status_bayar" id="status_bayar" value="Sudah Bayar">
                    
                    <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
                        <button type="button" class="dl-btn-danger-outline" id="btn_reset"><i class="fas fa-redo"></i> Reset Form</button>
                        <button type="submit" class="dl-btn-primary" style="padding-left: 32px; padding-right: 32px;"><i class="fas fa-save"></i> Simpan Pembayaran</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function sum() {
    var txtFirstNumberValue = document.getElementById('total_penjualan').value || 0;
    var txtSecondNumberValue = document.getElementById('administrasi').value || 0;
    var txtThreeNumberValue = document.getElementById('jml_uang').value || 0;
    var txtFourthNumberValue = document.getElementById('diskon').value || 0;
    
    var tambah = parseInt(txtFirstNumberValue) + parseInt(txtSecondNumberValue) - parseInt(txtFourthNumberValue);
    var result = parseInt(txtThreeNumberValue) - tambah;

    document.getElementById('total_bayar').value = tambah;
    if (!isNaN(result)) {
        document.getElementById('jml_kembali').value = result;
    }
}

function reset_form() {
    $("#administrasi").val("");
    $("#total_bayar").val("");
    $("#jml_uang").val("");
    $("#jml_kembali").val("");
    $("#diskon").val("0");
    sum(); // recalculate total after reset
}

$("#btn_reset").click(function() {
    reset_form();
    document.getElementById("administrasi").focus();
});

$("#simpan_transaksi").on("submit", function(event){
    event.preventDefault();
    var no_daftar = $("#no_daftar").val();
    var kode = $("#no_transaksi").val();
    var total_penjualan = $("#total_bayar").val();
    var jml_uang = $("#jml_uang").val();    
    var jml_kembali = $("#jml_kembali").val();
    var administrasi = $("#administrasi").val();
    var diskon = $("#diskon").val();
    var tgl_transaksi = $("#tgl_transaksi").val();
    var status_bayar = $("#status_bayar").val();

    if(kode=="") {
        document.getElementById("no_transaksi").focus();
        Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi data transaksi', 'warning');
    } else if (administrasi=="") {
        document.getElementById("administrasi").focus();
        Swal.fire('Data Belum Lengkap', 'Maaf, tolong isi administrasi', 'warning');
    } else if (total_penjualan=="") {
        document.getElementById("total_bayar").focus();
        Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi data transaksi', 'warning');
    } else if (jml_uang=="") {
        document.getElementById("jml_uang").focus();
        Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi jumlah uang pembayaran', 'warning');
    } else {
        $.ajax({
            type: "POST",
            url: "ajax/simpan_transaksi.php",
            data: "total_penjualan="+total_penjualan+"&kode="+kode+"&no_daftar="+no_daftar+"&jml_uang="+jml_uang+"&jml_kembali="+jml_kembali+"&diskon="+diskon+"&administrasi="+administrasi+"&status_bayar="+status_bayar+"&tgl_transaksi="+tgl_transaksi,
            success: function(hasil) {
                flashSnackbar("Data Pembayaran Berhasil Disimpan", "success", "?page=kasir");
            }
        });
    }
});

// Calculate initial total
$(document).ready(function() {
    sum();
});
</script>
