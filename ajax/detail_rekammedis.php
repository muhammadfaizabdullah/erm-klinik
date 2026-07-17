<?php 
require_once "../koneksi.php";
$no_daftar = mysqli_real_escape_string($conn, @$_POST['id']);

$query_tampil = "SELECT * FROM tbl_daftarpasien WHERE no_daftar='$no_daftar'";
$sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
$data = mysqli_fetch_array($sql_tampil);
if(!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    exit;
}

//Fungsi Menghitung Umur Pasien
$tanggal_lahir = new DateTime($data['lhr_pas']);
$sekarang = new DateTime("today");
if ($tanggal_lahir > $sekarang) { 
    $thn = "0";
    $bln = "0";
    $tgl = "0";
}
$thn = $sekarang->diff($tanggal_lahir)->y;
$bln = $sekarang->diff($tanggal_lahir)->m;
$tgl = $sekarang->diff($tanggal_lahir)->d;

$tidak_alergi = "Tidak Ada Alergi";
?>

<div class="form-container" style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); padding: 20px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
    <h6 style="font-weight: 600; color: #1e293b; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;"><i class="fas fa-user-injured" style="color: #0ea5e9;"></i> Informasi Pasien</h6>
    <div class="row">
        <div class="col-md-6">
            <table style="width: 100%; font-size: 13px; color: #475569;">
                <tr><td width="35%" style="padding: 4px 0; font-weight: 500;">No. Registrasi</td><td width="5%">:</td><td><?php echo htmlspecialchars($data['no_daftar']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Nomor RM</td><td>:</td><td><?php echo htmlspecialchars($data['nomor_rm']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Nama Pasien</td><td>:</td><td style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($data['nama_pas']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">TTL Pasien</td><td>:</td><td><?php echo htmlspecialchars($data['tpt_lahir']); ?>, <?php echo date('d-m-Y',strtotime($data['lhr_pas'])); ?> (<?php echo $thn." thn ".$bln." bln ";?>)</td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Jenis Kelamin</td><td>:</td><td><?php echo htmlspecialchars($data['jk_pas']); ?></td></tr>
            </table>
        </div>
        <div class="col-md-6">
            <table style="width: 100%; font-size: 13px; color: #475569;">
                <tr>
                    <td width="35%" style="padding: 4px 0; font-weight: 500;">Alergi</td><td width="5%">:</td>
                    <td>
                        <?php if($data['alergi']){ ?>
                            <span class="badge" style="background-color: #fef08a; color: #854d0e; padding: 4px 8px; font-weight: 500; border-radius: 4px;"><?php echo htmlspecialchars($data['alergi']); ?></span>
                        <?php } else { ?>                       
                            <span class="badge" style="background-color: #dcfce3; color: #166534; padding: 4px 8px; font-weight: 500; border-radius: 4px;"><?php echo $tidak_alergi;?></span>
                        <?php } ?>
                    </td>
                </tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Agama</td><td>:</td><td><?php echo htmlspecialchars($data['agama']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Alamat</td><td>:</td><td><?php echo htmlspecialchars($data['alm_pas']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Cara Bayar</td><td>:</td><td><?php echo htmlspecialchars($data['asuransi_pas']); ?></td></tr>
                <tr><td style="padding: 4px 0; font-weight: 500;">Nama Dokter</td><td>:</td><td><?php echo htmlspecialchars($data['nm_dokter']); ?></td></tr>
            </table>
        </div>
    </div>
</div>

<div class="form-container" style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); padding: 20px; border: 1px solid #e2e8f0;">
    <h6 style="font-weight: 600; color: #1e293b; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;"><i class="fas fa-stethoscope" style="color: #0ea5e9;"></i> Riwayat Assesment Pasien</h6>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-striped" style="font-size: 13px; width: 100%;">
            <thead style="background-color: #f8fafc; color: #475569;">
                <tr>
                    <th>Tgl Periksa</th>
                    <th>No Diagnosa</th>
                    <th>Diagnosa</th>
                    <th>Subjektif</th>
                    <th>Objektif</th>
                    <th>Assesment</th>
                    <th>Plan</th>
                    <th>Vital Sign</th>
                    <th>Buta Warna</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $query_diagnosa = "SELECT * FROM tbl_periksa WHERE no_daftar='$no_daftar'";
                $sql_diagnosa = mysqli_query($conn, $query_diagnosa) or die ($conn->error);
                if(mysqli_num_rows($sql_diagnosa) > 0) {
                    while($data_diag = mysqli_fetch_array($sql_diagnosa)) {
                ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($data_diag['tgl_periksa'])); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['no_diagnosa']); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['diagnosa']); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['subjektive']); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['objektive']); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['assesment']); ?></td>
                    <td><?php echo htmlspecialchars($data_diag['plan']); ?></td>
                    <td style="min-width: 150px;">TB: <?php echo htmlspecialchars($data_diag['tinggi_badan']); ?> cm<br>BB: <?php echo htmlspecialchars($data_diag['berat_badan']); ?> kg<br>Suhu: <?php echo htmlspecialchars($data_diag['temp']); ?> &#176;C<br>Tensi: <?php echo htmlspecialchars($data_diag['tekanan_darah']); ?> mmHg</td>
                    <td><?php echo htmlspecialchars($data_diag['butawarna']); ?></td>
                </tr>
                <?php } } else { echo "<tr><td colspan='9' class='text-center text-muted'>Belum ada riwayat assesment</td></tr>"; } ?>
            </tbody>
        </table>
    </div>

    <div class="row">
        <!-- Riwayat Obat Oral -->
        <div class="col-md-6 mb-4">
            <h6 style="font-weight: 600; color: #1e293b; font-size: 14px;"><i class="fas fa-pills" style="color: #0ea5e9;"></i> Riwayat Obat Pasien</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" style="font-size: 13px;">
                    <thead style="background-color: #f8fafc; color: #475569;">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Obat</th>
                            <th>Aturan Pakai</th>
                            <th>Jmlh</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalBayar = 0; 
                        $keterangan_obat = "Belum ada data";
                        $nomor = 1;
                        $query_pjlobat = "SELECT tbl_pengobatandetail.*, tbl_pengobatan.keterangan, tbl_dataobat.nm_obat FROM tbl_pengobatandetail LEFT JOIN tbl_pengobatan ON tbl_pengobatandetail.no_pengobatan=tbl_pengobatan.no_pengobatan LEFT JOIN tbl_dataobat ON tbl_pengobatandetail.kd_obat=tbl_dataobat.kd_obat WHERE tbl_pengobatan.no_daftar ='$no_daftar'";
                        $sql_pjlobat = mysqli_query($conn, $query_pjlobat) or die ($conn->error);
                        if(mysqli_num_rows($sql_pjlobat) > 0) {
                            while($data_pjlobat = mysqli_fetch_array($sql_pjlobat)) {
                                $totalBayar += $data_pjlobat['subtotal'];
                                $keterangan_obat = $data_pjlobat['keterangan'];
                        ?>
                        <tr>
                            <td><?php echo $nomor++; ?>.</td>
                            <td><?php echo htmlspecialchars($data_pjlobat['nm_obat']); ?></td>
                            <td><?php echo htmlspecialchars($data_pjlobat['akai']); ?></td>
                            <td><?php echo htmlspecialchars($data_pjlobat['jml_jual']); ?></td>
                            <td class="text-right">Rp. <?php echo number_format($data_pjlobat['subtotal'],0,',','.'); ?></td>
                        </tr>
                        <?php } ?>
                        <tr style="background-color: #f8fafc; font-weight: 600;">
                            <td colspan="4" class="text-right">Total Obat Oral :</td>
                            <td class="text-right text-primary">Rp. <?php echo number_format($totalBayar,0,',','.'); ?></td>
                        </tr>
                        <?php } else { echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data obat</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
            <?php if($keterangan_obat != "Belum ada data" && $keterangan_obat != "") { ?>
            <div style="font-size: 13px; color: #475569; padding-top: 8px;"><strong>Keterangan:</strong> <span class="text-danger"><?php echo htmlspecialchars($keterangan_obat); ?></span></div>
            <?php } ?>
        </div>

        <!-- Riwayat Obat Racik -->
        <div class="col-md-6 mb-4">
            <h6 style="font-weight: 600; color: #1e293b; font-size: 14px;"><i class="fas fa-capsules" style="color: #0ea5e9;"></i> Riwayat Obat Racik Pasien</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" style="font-size: 13px;">
                    <thead style="background-color: #f8fafc; color: #475569;">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Obat</th>
                            <th>Jmlh</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totel_bayar = 0;
                        $keterangan_racik = "Belum ada data";
                        $jumlah_puyer = 0;
                        $pakai_racik = "Belum ada data";
                        $nomor = 1;
                        $query_racik = "SELECT tbl_racikandetail.*, tbl_racikan.akai, tbl_racikan.keterangan, tbl_racikan.jml_puyer, tbl_dataobat.nm_obat FROM tbl_racikandetail LEFT JOIN tbl_racikan ON tbl_racikandetail.no_pengobatan=tbl_racikan.no_pengobatan LEFT JOIN tbl_dataobat ON tbl_racikandetail.kd_obat=tbl_dataobat.kd_obat WHERE tbl_racikan.no_daftar ='$no_daftar'";
                        $sql_racik = mysqli_query($conn, $query_racik) or die ($conn->error);
                        if(mysqli_num_rows($sql_racik) > 0) {
                            while($data_racik = mysqli_fetch_array($sql_racik)) {
                                $totel_bayar += $data_racik['subtotal'];
                                $keterangan_racik = $data_racik['keterangan'];
                                $jumlah_puyer = $data_racik['jml_puyer'];
                                $pakai_racik = $data_racik['akai'];
                        ?>
                        <tr>
                            <td><?php echo $data_racik['no']; ?>.</td> 
                            <td><?php echo htmlspecialchars($data_racik['nm_obat']); ?></td>
                            <td><?php echo htmlspecialchars($data_racik['jml_jual']); ?></td>
                            <td class="text-right">Rp. <?php echo number_format($data_racik['subtotal'],0,',','.'); ?></td>
                        </tr>
                        <?php } ?>
                        <tr style="background-color: #f8fafc; font-weight: 600;">
                            <td colspan="3" class="text-right">Total Obat Racik:</td>
                            <td class="text-right text-primary">Rp. <?php echo number_format($totel_bayar,0,',','.'); ?></td>
                        </tr>
                        <?php } else { echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada data obat racikan</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
            <?php if($jumlah_puyer > 0) { ?>
            <div style="font-size: 13px; color: #475569; padding-top: 8px;">
                <strong>Jml Puyer:</strong> <?php echo $jumlah_puyer; ?> Bungkus &nbsp;|&nbsp; 
                <strong>Aturan Minum:</strong> <?php echo htmlspecialchars($pakai_racik); ?><br>
                <?php if($keterangan_racik != "Belum ada data" && $keterangan_racik != "") { ?>
                <strong>Keterangan:</strong> <span class="text-danger"><?php echo htmlspecialchars($keterangan_racik); ?></span>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="row mt-2">
        <!-- Riwayat Laborat -->
        <div class="col-md-6 mb-4">
            <h6 style="font-weight: 600; color: #1e293b; font-size: 14px;"><i class="fas fa-microscope" style="color: #0ea5e9;"></i> Riwayat Laborat Pasien</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" style="font-size: 13px;">
                    <thead style="background-color: #f8fafc; color: #475569;">
                        <tr>
                            <th width="5%">No</th>
                            <th>Dokter</th>
                            <th>Nama Laborat</th>
                            <th>Hasil</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tota_bayar = 0;
                        $nomor = 1;
                        $query_lab = "SELECT tbl_labdetail.*, tbl_lab.nm_dokter, laborat.nm_lab FROM tbl_labdetail LEFT JOIN tbl_lab ON tbl_labdetail.no_lab=tbl_lab.no_lab LEFT JOIN laborat ON tbl_labdetail.kode_lab=laborat.kode_lab WHERE tbl_lab.no_daftar ='$no_daftar'";
                        $sql_lab = mysqli_query($conn, $query_lab) or die ($conn->error);
                        if(mysqli_num_rows($sql_lab) > 0) {
                            while($data_lab = mysqli_fetch_array($sql_lab)) {
                                $tota_bayar += $data_lab['hrg_lab'];
                        ?>
                        <tr>
                            <td><?php echo $nomor++; ?>.</td>
                            <td><?php echo htmlspecialchars($data_lab['nm_dokter']); ?></td>
                            <td><?php echo htmlspecialchars($data_lab['nm_lab']); ?></td>
                            <td><?php echo htmlspecialchars($data_lab['hasil_lab']); ?> Mg/dL</td>
                            <td class="text-right">Rp. <?php echo number_format($data_lab['hrg_lab'],0,',','.'); ?></td>
                        </tr>
                        <?php } ?>
                        <tr style="background-color: #f8fafc; font-weight: 600;">
                            <td colspan="4" class="text-right">Total Laborat :</td>
                            <td class="text-right text-primary">Rp. <?php echo number_format($tota_bayar,0,',','.'); ?></td>
                        </tr>
                        <?php } else { echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data laborat</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Tindakan -->
        <div class="col-md-6 mb-4">
            <h6 style="font-weight: 600; color: #1e293b; font-size: 14px;"><i class="fas fa-stethoscope" style="color: #0ea5e9;"></i> Riwayat Tindakan Pasien</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" style="font-size: 13px;">
                    <thead style="background-color: #f8fafc; color: #475569;">
                        <tr>
                            <th width="5%">No</th>
                            <th>Dokter</th>
                            <th>Nama Tindakan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tot_bayar = 0;
                        $nomor = 1;
                        $query_pjltindakan = "SELECT tbl_tindakandetail.*, tbl_tindakan.nm_dokter, data_tindakan.nama_tindakan FROM tbl_tindakandetail LEFT JOIN tbl_tindakan ON tbl_tindakandetail.no_tindakan=tbl_tindakan.no_tindakan LEFT JOIN data_tindakan ON tbl_tindakandetail.kd_tindakan=data_tindakan.kd_tindakan WHERE tbl_tindakan.no_daftar ='$no_daftar'";
                        $sql_pjltindakan = mysqli_query($conn, $query_pjltindakan) or die ($conn->error);
                        if(mysqli_num_rows($sql_pjltindakan) > 0) {
                            while($data_tindakan = mysqli_fetch_array($sql_pjltindakan)) {
                                $tot_bayar += $data_tindakan['hrg_tindakan'];
                        ?>
                        <tr>
                            <td><?php echo $nomor++; ?>.</td>
                            <td><?php echo htmlspecialchars($data_tindakan['nm_dokter']); ?></td>
                            <td><?php echo htmlspecialchars($data_tindakan['nama_tindakan']); ?></td>
                            <td class="text-right">Rp. <?php echo number_format($data_tindakan['hrg_tindakan'],0,',','.'); ?></td>
                        </tr>
                        <?php } ?>
                        <tr style="background-color: #f8fafc; font-weight: 600;">
                            <td colspan="3" class="text-right">Total Tindakan :</td>
                            <td class="text-right text-primary">Rp. <?php echo number_format($tot_bayar,0,',','.'); ?></td>
                        </tr>
                        <?php } else { echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada data tindakan</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Total Billing -->
    <div style="background: #eff6ff; border-radius: 8px; border: 1px solid #bfdbfe; padding: 16px; margin-top: 10px; display: flex; justify-content: flex-end; align-items: center;">
        <span style="font-weight: 600; color: #1e293b; font-size: 16px; margin-right: 15px;">Total Billing Keseluruhan :</span>
        <span style="font-weight: 700; color: #e11d48; font-size: 20px;">Rp. <?php echo number_format($tot_bayar+$totel_bayar+$totalBayar+$tota_bayar,0,',','.'); ?></span>
    </div>
</div>
