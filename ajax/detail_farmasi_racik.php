<?php 
require_once "../koneksi.php";
$no_daftar = mysqli_real_escape_string($conn, @$_POST['id']);

$query_tampil = "SELECT * FROM tbl_daftarpasien WHERE no_daftar='$no_daftar'";
$sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
$data = mysqli_fetch_array($sql_tampil);
if(!$data) {
    echo "<div class='alert alert-danger'>Data pasien tidak ditemukan.</div>";
    exit;
}

//Fungsi Menghitung Umur Pasien
$tanggal_lahir = new DateTime($data['lhr_pas']);
$sekarang = new DateTime("today");
if ($tanggal_lahir > $sekarang) { 
    $thn = "0";
    $bln = "0";
    $tgl = "0";
} else {
    $thn = $sekarang->diff($tanggal_lahir)->y;
    $bln = $sekarang->diff($tanggal_lahir)->m;
    $tgl = $sekarang->diff($tanggal_lahir)->d;
}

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
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
        <h6 style="font-weight: 600; color: #1e293b; margin: 0;"><i class="fas fa-capsules" style="color: #0ea5e9;"></i> Order Obat Racikan</h6>
        <?php
            $query_tampil_pengobatan = "SELECT * FROM tbl_racikan WHERE no_daftar='$no_daftar'";
            $sql_tampil_pengobatan = mysqli_query($conn, $query_tampil_pengobatan) or die ($conn->error);
            $data_pengobatan = mysqli_fetch_array($sql_tampil_pengobatan); 
            if (isset($data_pengobatan['no_pengobatan']) AND ($tgl_berobat = date("d-M-Y", strtotime($data_pengobatan['tgl_pengobatan'])))) {
                echo "<div style='font-size: 13px; color: #475569;'>No Pengobatan: <strong>".$data_pengobatan['no_pengobatan']."</strong> | Tanggal: <strong>".$tgl_berobat."</strong></div>";
            } else {
                echo "<div style='font-size: 13px; font-weight: bold; color: #ef4444; animation: blinker 1s linear infinite;'>Pemberitahuan: Resep Obat Belum Diinput oleh Dokter</div>";
            }
        ?>
    </div>

    <style>
        @keyframes blinker { 50% { opacity: 0; } }
    </style>

    <div class="table-responsive mb-4">
        <table class="table table-bordered table-striped" style="font-size: 13px; width: 100%;">
            <thead style="background-color: #f8fafc; color: #475569;">
                <tr>
                    <th width="5%">No.</th>
                    <th>Kode Racikan</th>
                    <th>Nama Obat</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $totalBayar = 0;
                    $nama_racikan = "Belum ada data";
                    $keterangan = "Belum ada data";
                    $jumlah_puyer = 0;
                    $pakai = "Belum ada data";
                    $query_pjlobat = "SELECT tbl_racikandetail.*, tbl_racikan.nama_racikan, tbl_racikan.akai, tbl_racikan.keterangan, tbl_racikan.jml_puyer, tbl_dataobat.nm_obat FROM tbl_racikandetail LEFT JOIN tbl_racikan ON tbl_racikandetail.no_pengobatan=tbl_racikan.no_pengobatan LEFT JOIN tbl_dataobat ON tbl_racikandetail.kd_obat=tbl_dataobat.kd_obat WHERE tbl_racikan.no_daftar ='$no_daftar'";
                    $sql_pjlobat = mysqli_query($conn, $query_pjlobat) or die ($conn->error);
                    
                    if(mysqli_num_rows($sql_pjlobat) > 0) {
                        while($data_pjlobat = mysqli_fetch_array($sql_pjlobat)) {
                            $subtotal   = $data_pjlobat['subtotal'];
                            $totalBayar += $subtotal;
                            $nama_racikan = $data_pjlobat['nama_racikan'];
                            $keterangan = $data_pjlobat['keterangan'];
                            $jumlah_puyer = $data_pjlobat['jml_puyer'];
                            $pakai = $data_pjlobat['akai'];
                ?>
                <tr>
                    <td><?php echo $data_pjlobat['no']; ?></td>
                    <td><?php echo $data_pjlobat['no_pengobatan']; ?></td> 
                    <td><?php echo htmlspecialchars($data_pjlobat['nm_obat']); ?></td>
                    <td><?php echo $data_pjlobat['jml_jual']; ?></td>
                    <td class="text-right">Rp. <?php echo number_format($data_pjlobat['subtotal'],0,',','.'); ?></td>
                    <td class="text-center">
                        <button class="btn btn-outline-danger btn-sm tombol_hapus_racik" title="hapus"
                            data-id="<?php echo $data_pjlobat['no']; ?>"
                            data-nama="<?php echo htmlspecialchars($data_pjlobat['nm_obat']); ?>"
                            data-stok="<?php echo $data_pjlobat['jml_jual']; ?>"
                            data-subtot="<?php echo $data_pjlobat['subtotal']; ?>"
                            data-exp="<?php echo $data_pjlobat['expired']; ?>"
                            style="padding: 2px 8px; font-size: 12px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
                <tr style="background-color: #f8fafc; font-weight: 600;">
                    <td colspan="4" class="text-right">Total Obat Racik:</td>
                    <td colspan="2" class="text-primary">Rp. <?php echo number_format($totalBayar,0,',','.'); ?></td>
                </tr>
                <?php } else { echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data resep racikan</td></tr>"; } ?>
            </tbody>
        </table>
    </div>
    
    <div style="font-size: 13px; color: #475569; padding-bottom: 20px;">
        <table style="width: 100%;">
            <tr><td width="15%" style="padding: 4px 0;"><strong>Nama Racikan</strong></td><td width="2%">:</td><td><?php echo htmlspecialchars($nama_racikan); ?></td></tr>
            <tr><td style="padding: 4px 0;"><strong>Jumlah Puyer</strong></td><td>:</td><td><?php echo htmlspecialchars($jumlah_puyer); ?> Bungkus</td></tr>
            <tr><td style="padding: 4px 0;"><strong>Aturan Minum</strong></td><td>:</td><td><?php echo htmlspecialchars($pakai); ?></td></tr>
            <tr><td style="padding: 4px 0;"><strong>Keterangan</strong></td><td>:</td><td style="font-weight: 600; color: #ef4444;"><?php echo htmlspecialchars($keterangan); ?></td></tr>
        </table>
    </div>

    <!-- Actions -->
    <div class="row align-items-center" style="background: #f8fafc; margin: 0; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <input type="hidden" id="no_daftar_racik" value="<?php echo htmlspecialchars($no_daftar); ?>">
        
        <div class="col-md-5 d-flex align-items-center gap-2">
            <span style="font-size: 13px; font-weight: 500; color: #475569;">Status Pelayanan:</span>
            <select name="status_obat" id="status_obat_racik" class="form-control form-control-sm" style="width: auto; display: inline-block;">
                <option value="Belum dilayani">Belum dilayani</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
        <div class="col-md-7 text-right">
            <a href="?page=dataobat" target="_blank" class="btn btn-outline-info btn-sm" style="font-weight: 500; padding: 6px 16px; border-radius: 6px; margin-right: 8px;">
                <i class="fas fa-capsules mr-1"></i> Data Obat Apotek
            </a>
            <button class="btn btn-primary btn-sm" id="btn_save_racik" style="font-weight: 500; padding: 6px 16px; border-radius: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"><i class="fas fa-save mr-1"></i> Update Status</button>
            <a href="pages_cetak_surat/cetak_resepracikan.php?no_daftar=<?php echo urlencode($no_daftar); ?>" target="_blank" class="btn btn-sm" style="background-color: #22c55e; border-color: #22c55e; color: #ffffff; font-weight: 500; padding: 6px 16px; border-radius: 6px; margin-left: 8px;">
                <i class="fas fa-print mr-1"></i> Cetak Resep
            </a>
        </div>
    </div>
</div>

<script>
    $("#btn_save_racik").click(function() {
        var no_daftar = $("#no_daftar_racik").val();
        var status_obat = $("#status_obat_racik").val();
        $.ajax({
            type: "POST",
            url: "ajax/update_layananobatracik.php",
            data: "no_daftar="+no_daftar+"&status_obat="+status_obat,
            success: function(hasil) {
                if(hasil=="berhasil") {
                    showSnackbar("Status Obat Racikan Berhasil Diperbarui");
                    $("#modal_farmasi_racik").modal('hide');
                    $('#daftar').DataTable().ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal', 'Data Gagal Disimpan', 'error');
                }
            }
        });
    });

    $(".tombol_hapus_racik").click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var exp = $(this).data('exp');
        var stok = $(this).data('stok');
        var subtot = $(this).data('subtot');
        var no_daftar = $("#no_daftar_racik").val();
        
        if(typeof id_session !== 'undefined' && id == id_session) {
            Swal.fire('Error !', 'Anda tidak bisa menghapus data anda sendiri', 'error');
        } else {
            Swal.fire({
              title: 'Apakah Anda Yakin?',
              text: 'akan menghapus '+nama+' dan jumlah '+stok+'?',
              type: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3b82f6',
              cancelButtonColor: '#ef4444',
              confirmButtonText: 'Ya, Hapus!'
            }).then((hapus) => {
              if (hapus.value) {
                $.ajax({
                  type: "POST",
                  url: "ajax/hapus.php?page=pengobatanan",
                  data: "id="+id+"&exp="+exp+"&stok="+stok+"&subtot="+subtot,
                  success: function(hasil) {
                    showSnackbar("Data Obat Berhasil Dihapus");
                    // Refresh content modal
                    $.ajax({
                        type: "POST",
                        url: "ajax/detail_farmasi_racik.php",
                        data: { id: no_daftar },
                        success: function(response) {
                            $("#content_farmasi_racik").html(response);
                        }
                    });
                  }
                });
              }
            });
        }
    });
</script>
