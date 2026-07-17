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
    .dl-btn-info {
        background: #3b82f6; border: 1px solid #2563eb; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;
    }
    .dl-btn-info:hover { background: #2563eb; color: #ffffff; }

    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 24px; margin-bottom: 24px; }
    .dl-card-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 24px; }
    .dl-card-title { font-size: 16px; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px;}

    .dl-form-group { margin-bottom: 20px; display: flex; flex-direction: column; }
    .dl-form-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
    .dl-form-control {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 8px 12px; font-size: 13px; color: #1e293b; background: #ffffff; outline: none; transition: border-color 0.15s;
    }
    .dl-form-control:focus { border-color: #0ea5e9; box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.1); }
    .dl-form-control:disabled, .dl-form-control[readonly] { background: #f8fafc; color: #475569; }

    .dl-input-group { display: flex; align-items: stretch; width: 100%; }
    .dl-input-group .dl-form-control { border-radius: 6px 0 0 6px; }
    .dl-input-btn {
        background: #3b82f6; border: 1px solid #2563eb; border-radius: 0 6px 6px 0; border-left: none;
        padding: 8px 14px; color: #ffffff; cursor: pointer; transition: background 0.15s; display: flex; align-items: center;
    }
    .dl-input-btn:hover { background: #2563eb; }

    .dl-radio-group { display: flex; flex-direction: column; gap: 10px; }
    .dl-radio-label { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; font-weight: 500; cursor: pointer; }
    .dl-radio-input { margin: 0; cursor: pointer; }

    .dl-row-align { display: flex; align-items: center; gap: 8px; }

    /* Modal DataTables */
    .dataTables_wrapper .dataTables_filter input { border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; outline: none; }
    .dataTables_wrapper .dataTables_length select { border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px; outline: none; }
    .table-hover tbody tr:hover { background-color: #f1f5f9; }
</style>

<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Peramalan Penjualan</div>
        <div style="display: flex; gap: 10px;">
            <a href="?page=riwayat_peramalan" class="dl-btn-secondary">
                <i class="fas fa-history"></i> Riwayat Peramalan
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="dl-card">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-chart-line" style="color: #0ea5e9;"></i> Parameter Peramalan</h3>
                    <p style="font-size: 13px; color: #64748b; margin: 8px 0 0 0;">Lengkapi form di bawah ini untuk memulai prediksi data penjualan.</p>
                </div>

                <form action="" method="POST" target="" id="form_peramalan">
                    <div class="dl-form-group">
                        <label class="dl-form-label">Obat yang Diramal</label>
                        <div class="dl-input-group">
                            <textarea name="nm_obat" id="nm_obat" class="dl-form-control" rows="2" placeholder="Pilih obat dari database..." style="resize: none;" readonly></textarea>
                            <button type="button" class="dl-input-btn" data-toggle="modal" data-target="#modal_dataobat" id="lihat_data_obat"><i class="fas fa-search"></i></button>
                        </div>
                    </div>

                    <?php 
                        $bulan_ini = date("m");
                        $tahun_ini = date("Y");
                        if($bulan_ini=="12") {
                            $bulan_depan = 1;
                            $tahun_depan = $tahun_ini+1;
                        } else {
                            $bulan_depan = $bulan_ini+1;
                            $tahun_depan = $tahun_ini;
                        }
                    ?>
                    
                    <div class="dl-form-group">
                        <label class="dl-form-label">Periode Peramalan</label>
                        <div class="dl-radio-group">
                            <label class="dl-radio-label">
                                <input name="ip_periode" id="ip_periode1" type="radio" class="dl-radio-input" value="bulan_ini" checked>
                                Bulan ini (<?php echo bulan_indo($bulan_ini)." ".$tahun_ini; ?>)
                            </label>
                            <label class="dl-radio-label">
                                <input name="ip_periode" id="ip_periode2" type="radio" class="dl-radio-input" value="bulan_depan">
                                Bulan depan (<?php echo bulan_indo($bulan_depan)." ".$tahun_depan; ?>)
                            </label>
                            <label class="dl-radio-label" style="display: flex; align-items: center;">
                                <input name="ip_periode" id="ip_periode3" type="radio" class="dl-radio-input" value="per_hari">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <input type="number" name="jml_hari" id="jml_hari" class="dl-form-control" style="width: 80px; padding: 4px 8px;" placeholder="0"> Hari kedepan
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label">Pilih Bulan (Dasar Histori)</label>
                                <select name="peri_bulan" id="peri_bulan" class="dl-form-control">
                                    <option value="01">Januari</option>
                                    <option value="02">Februari</option>
                                    <option value="03">Maret</option>
                                    <option value="04">April</option>
                                    <option value="05">Mei</option>
                                    <option value="06">Juni</option>
                                    <option value="07">Juli</option>
                                    <option value="08">Agustus</option>
                                    <option value="09">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dl-form-group">
                                <label class="dl-form-label">Pilih Tahun</label>
                                <select name="tahun_peri" id="tahun_peri" class="dl-form-control">
                                <?php 
                                    $tahun_mulai = 2021; // base year as per original code
                                    $tahun_akhir = $tahun_mulai + 10;
                                    for($i=$tahun_mulai; $i<=$tahun_akhir; $i++) {
                                        $selected = ($i == date('Y')) ? "selected" : "";
                                ?>
                                    <option value="<?php echo $i; ?>" <?php echo $selected; ?>><?php echo $i; ?></option>
                                <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden fields for method (kept for original script logic) -->
                    <div style="display: none;">
                        <select name="met_peramalan" id="met_peramalan">
                            <option value="Semua" selected>Semua</option>
                        </select>
                    </div>

                    <div style="margin-top: 32px; border-top: 1px solid #f1f5f9; padding-top: 24px; text-align: right;">
                        <button type="button" class="dl-btn-info" id="hitung_ramal" name="hitung_ramal">
                            <i class="fas fa-calculator"></i> Mulai Hitung Peramalan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Data Obat -->
<div class="modal fade" id="modal_dataobat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 15px 20px;">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-pills" style="color: #0ea5e9;"></i> Pilih Data Obat</h5>
                <button type="button" class="close" data-dismiss="modal" id="tb_close" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="table-responsive">
                    <table id="tabel_dataobat" class="table table-hover display" style="width: 100%;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Kode</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Nama Obat</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Stok</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Satuan</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Kategori</th>
                                <th style="font-size:13px; font-weight:600; color:#475569; text-align:center;">Pilih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query_tampil = "SELECT * FROM tbl_dataobat ORDER BY nm_obat ASC";
                                $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                                $no=0;
                                while($data = mysqli_fetch_array($sql_tampil)) {
                            ?>
                            <tr style="font-size:13px; cursor:pointer;" onclick="document.getElementById('obat<?php echo $no; ?>').click();">
                                <td><?php echo htmlspecialchars($data['kd_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['nm_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['stk_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['sat_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['ktg_obat']); ?></td>
                                <td style="text-align:center;">
                                    <input class="form-check-input position-static pilih-obat dl-radio-input" type="checkbox" name="obat[]" id="obat<?php echo $no++; ?>" value="<?php echo htmlspecialchars($data['kd_obat']); ?>" data-nama="<?php echo htmlspecialchars($data['nm_obat']); ?>" onclick="event.stopPropagation();">
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 15px 20px;">
                <button type="button" class="dl-btn-primary" id="selesai_pilih" data-dismiss="modal"><i class="fas fa-check"></i> Selesai Memilih</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var obat = [];
    var nama = [];
    var jml = 0;

    $('#tabel_dataobat').DataTable({
        "pageLength": 10,
        "language": { "search": "Cari Obat: " }
    });

    $("#jml_hari").click(function() {
        $("#ip_periode3").prop("checked", true);
    });

    $("#jml_hari").on('input', function() {
        $("#ip_periode3").prop("checked", true);
    });

    $("#selesai_pilih").click(function() {
        $(':checkbox.pilih-obat:checked').each(function(i){
            obat[i] = $(this).val();
            nama[i] = $(this).data('nama');
        });
        jml = obat.length;
        $("#nm_obat").val(nama.join(", "));

        obat = [];
        nama = [];
    });

    $("#tb_close").click(function() {
        $("#selesai_pilih").click();
    });

    $("#hitung_ramal").click(function() {
        var nama_obat = $("#nm_obat").val();
        var periode = document.querySelector('input[name="ip_periode"]:checked').value;
        var jml_hari = $("#jml_hari").val();

        if(!nama_obat) {
            Swal.fire('Data Belum Lengkap', 'Pilih obat yang ingin diramal', 'warning');
            return;
        } 
        
        if(periode == "bulan_depan") {
            var form_data = $("#form_peramalan").serialize();
            $.ajax({
                url: "ajax/cek_datapenjualan.php",
                method: "GET",
                data: form_data,
                success:function(data) {
                    var objKode = JSON.parse(data);
                    if(objKode != "") {
                        Swal.fire(
                          'Belum ada transaksi penjualan',
                          'Maaf, untuk obat ('+objKode+') belum terdapat transaksi penjualan yang dilakukan selama periode yang dipilih',
                          'warning'
                        );
                    } else {
                        Swal.fire({
                          title: 'Peringatan',
                          text: 'Untuk melakukan peramalan bulan depan dibutuhkan data penjualan bulan ini, apakah Anda yakin data penjualan bulan ini telah lengkap?',
                          type: 'warning',
                          showCancelButton: true,
                          confirmButtonColor: '#3085d6',
                          cancelButtonColor: '#d33',
                          confirmButtonText: 'Ya, Lanjut',
                          cancelButtonText: 'Tidak'
                        }).then((yakin) => {
                          if (yakin.value) {
                            var form = document.getElementById("form_peramalan");
                            form.action = '?page=hasil_peramalan';
                            form.submit();
                          }
                        });
                    }                
                }
            });
        } else if(periode == "per_hari" && (!jml_hari || jml_hari <= 0)) {
            $("#jml_hari").focus();
            Swal.fire('Data Belum Lengkap', 'Masukkan jumlah hari kedepan terlebih dahulu', 'warning');
        } else {
            var form_data = $("#form_peramalan").serialize();
            $.ajax({
                url: "ajax/cek_datapenjualan.php",
                method: "GET",
                data: form_data,
                success:function(data) {
                    var objKode = JSON.parse(data);
                    if(objKode != "") {
                        Swal.fire(
                          'Belum ada transaksi penjualan',
                          'Maaf, untuk obat ('+objKode+') belum terdapat transaksi penjualan yang dilakukan selama periode yang dipilih',
                          'warning'
                        );
                    } else {
                        var form = document.getElementById("form_peramalan");
                        form.action = '?page=hasil_peramalan';
                        form.submit();                  
                    }                
                }
            });
        }
    });
});
</script>
