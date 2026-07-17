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
    .dl-btn-success {
        background: #10b981; border: 1px solid #059669; border-radius: 6px;
        padding: 7px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-success:hover { background: #059669; color: #ffffff; text-decoration: none; }
    .dl-btn-danger-outline {
        background: #ffffff; border: 1px solid #fca5a5; border-radius: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 500; color: #dc2626;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;
    }
    .dl-btn-danger-outline:hover { background: #fee2e2; }

    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 24px; }
    .dl-card-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 20px; }
    .dl-card-title { font-size: 16px; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px;}

    .dl-alert { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px 16px; border-radius: 0 8px 8px 0; color: #1e40af; font-size: 13px; font-weight: 500; margin-bottom: 24px; }

    /* Forms */
    .dl-form-group { margin-bottom: 16px; }
    .dl-form-label { display: block; font-size: 13px; font-weight: 500; color: #334155; margin-bottom: 6px; }
    .dl-form-control {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 8px 12px; font-size: 13px; color: #1e293b; background: #ffffff; outline: none; transition: border-color 0.15s;
    }
    .dl-form-control:focus { border-color: #0ea5e9; box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.1); }
    .dl-form-control:disabled, .dl-form-control[readonly] { background: #f8fafc; color: #94a3b8; }
    
    .dl-input-group { display: flex; align-items: stretch; }
    .dl-input-group .dl-form-control { border-radius: 0 6px 6px 0; border-left: none; }
    .dl-input-group.right .dl-form-control { border-radius: 6px 0 0 6px; border-left: 1px solid #cbd5e1; border-right: none; }
    .dl-input-group-addon {
        background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px 0 0 6px;
        padding: 8px 12px; font-size: 13px; color: #64748b; display: flex; align-items: center;
    }
    .dl-input-group.right .dl-input-group-addon { border-radius: 0 6px 6px 0; border-left: none; border-right: 1px solid #cbd5e1; }
    .dl-input-btn {
        background: #3b82f6; border: 1px solid #2563eb; border-radius: 0 6px 6px 0;
        padding: 8px 14px; color: #ffffff; cursor: pointer; transition: background 0.15s; display: flex; align-items: center;
    }
    .dl-input-btn:hover { background: #2563eb; }

    /* Table */
    .dl-table-wrap { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .dl-table { width: 100%; border-collapse: collapse; }
    .dl-table thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 15px; font-size: 13px; font-weight: 600; color: #475569; text-align: left; }
    .dl-table tbody td { padding: 12px 15px; font-size: 13px; color: #334155; border-bottom: 1px solid #f1f5f9; }
    .dl-table tbody tr:last-child td { border-bottom: none; }
    .dl-table tbody tr:nth-child(even) td { background-color: #f8fafc; }
    
    /* Datatable overrides for modal */
    .dataTables_wrapper .dataTables_filter input { border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; outline: none; }
    .dataTables_wrapper .dataTables_length select { border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px; outline: none; }
</style>

<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Form Entry Data Pembelian Obat / Alkes</div>
        <div style="display: flex; gap: 10px;">
            <a href="?page=tambah_datasupplier" class="dl-btn-secondary" style="background: #fee2e2; border-color: #fca5a5; color: #b91c1c;">
                <i class="fas fa-plus-circle"></i> Tambah Supplier
            </a>
            <a href="?page=datapembelian" class="dl-btn-secondary">
                <i class="fas fa-file"></i> Data Pembelian
            </a>
            <a href="?page=laporpembelian_apotek" class="dl-btn-secondary" style="background: #fffbeb; border-color: #fde68a; color: #d97706;">
                <i class="fas fa-file-invoice"></i> Laporan Pembelian
            </a>
        </div>
    </div>

    <div class="dl-alert">
        <i class="fas fa-info-circle" style="margin-right: 6px;"></i> <b>Pemberitahuan:</b> Obat yang dibeli dari Supplier otomatis disimpan pada STOK FARMASI
    </div>

    <div class="dl-card">
        <form method="post" id="form-pembelian" autocomplete="off">
            <div class="dl-card-header">
                <h3 class="dl-card-title"><i class="fas fa-shopping-cart" style="color: #0ea5e9;"></i> Detail Faktur & Supplier</h3>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="dl-form-group">
                        <label class="dl-form-label">Nomor Faktur <span style="color: #94a3b8; font-weight: normal;">(pada kertas faktur)</span></label>
                        <div class="dl-input-group right">
                            <input type="text" class="dl-form-control" id="no_faktur" name="no_faktur">
                            <span class="dl-input-group-addon"><i class="fas fa-file-signature"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dl-form-group">
                        <label class="dl-form-label">Nama Supplier</label>
                        <div class="dl-input-group">
                            <input type="text" class="dl-form-control" id="nm_supplier" name="nm_supplier" placeholder="Pilih supplier...">
                            <input type="hidden" id="no_supplier" name="no_supplier">
                            <button type="button" class="dl-input-btn" data-toggle="modal" data-target="#modal_datasupplier" id="lihat_data_supplier"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dl-form-group">
                        <label class="dl-form-label">Tanggal Pembelian Obat</label>
                        <div class="dl-input-group right date">
                            <input type="text" class="dl-form-control datepicker" id="tgl_pembelian" name="tgl_pembelian">
                            <span class="dl-input-group-addon"><i class="far fa-calendar-alt"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="border-top: 1px solid #f1f5f9; margin: 10px 0 24px 0;">

            <div class="row">
                <!-- Left Pane: Input Form -->
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="dl-form-group">
                        <label class="dl-form-label">Kode Obat</label>
                        <div class="dl-input-group">
                            <input type="text" class="dl-form-control" id="kode_obat" placeholder="Kode tidak boleh sama" autofocus onInput="checkKode();">
                        </div>
                        <div id="check-kode" style="margin-top: 4px;"></div>
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Nama Obat</label>
                        <div class="dl-input-group">
                            <input name="nm_obat" id="nm_obat" placeholder="Baru / cari db" type="text" class="dl-form-control">
                            <button type="button" class="dl-input-btn" data-toggle="modal" data-target="#modal_dataobat" id="lihat_data_obat"><i class="fas fa-search"></i></button>
                        </div>
                        <input type="hidden" name="ktg_obat" id="ktg_obat" value="GENERIK">
                        <input type="hidden" name="bnt_obat" id="bnt_obat">
                        <input type="hidden" name="minstk_obat" id="minstk_obat" value="20">
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Nomor Batch</label>
                        <input type="text" class="dl-form-control" id="no_batch" name="no_batch" placeholder="Masukkan No Batch">
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Tgl Kadaluarsa</label>
                        <input name="tgl_exp" id="tgl_exp" type="text" class="dl-form-control datepicker_jthtempo">
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Jumlah</label>
                        <div class="dl-input-group right">
                            <input type="number" id="jml_obat" name="jml_obat" class="dl-form-control">
                            <span class="dl-input-group-addon span_satuan" id="span_satuan">satuan</span>
                        </div>
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Harga per <span id="span_satuan_harga" class="span_satuan">satuan</span></label>
                        <div class="dl-input-group">
                            <span class="dl-input-group-addon">Rp</span>
                            <input type="number" id="hrg_obat" name="hrg_obat" class="dl-form-control">
                        </div>
                    </div>
                    <div class="dl-form-group">
                        <label class="dl-form-label">Total Harga</label>
                        <div class="dl-input-group">
                            <span class="dl-input-group-addon">Rp</span>
                            <input name="toth_obat" id="toth_obat" type="number" class="dl-form-control" disabled>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3" style="gap: 8px;">
                        <button type="button" class="dl-btn-secondary" id="reset_obat"><i class="fas fa-undo"></i> Reset</button>
                        <button type="button" class="dl-btn-primary" id="tambah_obat"><i class="fas fa-plus-circle"></i> Tambah</button>
                    </div>
                </div>

                <!-- Right Pane: Cart Table -->
                <div class="col-lg-9 col-md-8">
                    <div class="dl-table-wrap mb-4">
                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>No. Batch</th>
                                    <th>Kategori</th>
                                    <th>Tgl Expired</th>
                                    <th style="text-align: right;">Harga</th>
                                    <th style="text-align: center;">Jumlah</th>
                                    <th>Satuan</th>
                                    <th style="text-align: right;">Total</th>
                                    <th style="text-align: center;"><i class="fas fa-cog"></i></th>
                                </tr>
                            </thead>
                            <tbody id="keranjang_obat">
                            </tbody>
                            <tfoot>
                                <tr id="baris_kosong">
                                    <td colspan="9" style="text-align: center; padding: 30px 10px; color: #94a3b8; font-style: italic;">Belum ada data obat</td>
                                </tr>
                                <tr class="baris_total" style="display: none; background: #fffbeb;">
                                    <td colspan="7" style="text-align: right; font-weight: 700; color: #0f172a; padding-right: 20px;">Total Tagihan :</td>
                                    <td style="text-align: right; font-weight: 700; color: #b91c1c; font-size: 15px;">Rp <span id="total_pembelian">0</span><input type="hidden" name="hidden_totalpembelian" id="hidden_totalpembelian"></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="dl-btn-danger-outline" id="hapus_semua_obat" title="hapus semua obat"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Payment Bottom Area -->
                    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <label class="dl-form-label">Total Tagihan</label>
                                <div style="font-size: 24px; font-weight: 700; color: #b91c1c;">
                                    Rp <span id="total_pembayaran">0,00</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="dl-form-group" style="margin-bottom: 0;">
                                    <label class="dl-form-label">Cara Bayar</label>
                                    <select class="dl-form-control" name="cr_bayar" id="cr_byr">
                                        <option value="Langsung">Langsung</option>
                                        <option value="Utang">Utang</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="dl-form-group" style="margin-bottom: 0;">
                                    <label class="dl-form-label">Tgl Jatuh Tempo</label>
                                    <input type="text" class="dl-form-control datepicker_jthtempo" id="jth_tempo" name="jth_tempo" disabled placeholder="Tgl tempo">
                                </div>
                            </div>
                            <div class="col-md-3 text-right">
                                <button type="submit" name="simpan_pembelian" id="simpan_pembelian" class="dl-btn-primary" style="width: 100%; justify-content: center; height: 38px; margin-top: 24px;"><i class="fas fa-save"></i> Simpan Transaksi</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Data Obat -->
<div class="modal fade" id="modal_dataobat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 15px 20px;">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-pills" style="color: #0ea5e9;"></i> Data Obat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                                <th style="font-size:13px; font-weight:600; color:#475569;">No. Batch</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Harga</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Stok</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Satuan</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Kategori</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Bentuk</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query_tampil = "SELECT * FROM tbl_dataobat ORDER BY nm_obat ASC";
                                $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                                while($data = mysqli_fetch_array($sql_tampil)) {
                             ?>
                            <tr style="font-size:13px;">
                                <td><?php echo htmlspecialchars($data['kd_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['nm_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['no_batch']); ?></td>
                                <td>Rp. <?php echo number_format($data['hrgbeli_obat'],2,',','.'); ?></td>
                                <td><?php echo htmlspecialchars($data['stk_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['sat_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['ktg_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['bnt_obat']); ?></td>
                                <td>
                                    <button class="dl-btn-primary" style="padding: 4px 10px; font-size: 11px;" title="pilih" name="tombol_pilihobat" data-dismiss="modal"                                    
                                        data-nama="<?php echo htmlspecialchars($data['nm_obat']); ?>"
                                        data-no_batch="<?php echo htmlspecialchars($data['no_batch']); ?>"
                                        data-ktg="<?php echo htmlspecialchars($data['ktg_obat']); ?>"
                                        data-bnt="<?php echo htmlspecialchars($data['bnt_obat']); ?>"
                                        data-harga="<?php echo $data['hrgbeli_obat']; ?>"
                                        data-satuan="<?php echo htmlspecialchars($data['sat_obat']); ?>">Pilih
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Supplier -->
<div class="modal fade" id="modal_datasupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 15px 20px;">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-truck" style="color: #0ea5e9;"></i> Data Supplier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="table-responsive">
                    <table id="tabel_supplier" class="table table-hover display" style="width: 100%;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Nama Supplier</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Alamat Supplier</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query_tampil_supp = "SELECT * FROM tbl_supplier ORDER BY nama_supp ASC";
                                $sql_tampil_supp = mysqli_query($conn, $query_tampil_supp) or die ($conn->error);
                                while($data_supp = mysqli_fetch_array($sql_tampil_supp)) {
                             ?>
                            <tr style="font-size:13px;">
                                <td><?php echo htmlspecialchars($data_supp['nama_supp']); ?></td>
                                <td><?php echo htmlspecialchars($data_supp['alm_supp']); ?></td>
                                <td>
                                    <button class="dl-btn-primary" style="padding: 4px 10px; font-size: 11px;" title="pilih" name="tombol_pilihsupp" data-dismiss="modal"
                                        data-no_supp="<?php echo htmlspecialchars($data_supp['no_supp']); ?>"
                                        data-nama_supp="<?php echo htmlspecialchars($data_supp['nama_supp']); ?>"
                                    >Pilih</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function checkKode() {        
        jQuery.ajax({
        url: "ajax/cek_kodeobat_penjualanobat.php",
        data:'kode_obat='+$("#kode_obat").val(),
        type: "POST",
        success:function(data){
            $("#check-kode").html(data);
        },
        error:function (){}
        });
    }
</script>
<script>
$(document).ready(function() {
    var count = 0;
    var total_pembayaran = 0;

    $('#tabel_dataobat, #tabel_supplier').DataTable({
        "pageLength": 10,
        "language": { "search": "Cari: " }
    });

    $('.datepicker').datepicker({
        format: "yyyy-mm-dd",
        orientation: "bottom left",
        todayBtn: "linked",
        autoclose: true,
        language: "id",
        todayHighlight: true
    });

    $('.datepicker_jthtempo').datepicker({
        format: "yyyy-mm-dd",
        orientation: "auto",
        autoclose: true,
        language: "id",
        startDate: "tomorrow+1"
    });

    $("#nm_supplier").click(function() { $("#lihat_data_supplier").click(); });

    $(document).on("click", "button[name='tombol_pilihsupp']", function() {
        var no_supp = $(this).data("no_supp");
        var nama_supp = $(this).data("nama_supp");
        $("#nm_supplier").val(nama_supp);
        $("#no_supplier").val(no_supp);
    });
 
    $(document).on("click", "button[name='tombol_pilihobat']", function() {
        var nama = $(this).data("nama");
        var no_batch = $(this).data("no_batch");
        var hrg = $(this).data("harga");
        var satuan = $(this).data("satuan");
        var ktg = $(this).data("ktg");
        var bnt = $(this).data("bnt");
        
        $("#nm_obat").val(nama);
        $("#no_batch").val(no_batch);
        $("#jml_obat").val(1);
        $("#hrg_obat").val(hrg);
        $("#toth_obat").val(hrg);
        $("#bnt_obat").val(bnt);
        $("#ktg_obat").val(ktg);
        $(".span_satuan").text(satuan);

        setTimeout(function() { document.getElementById("jml_obat").focus(); }, 300);
    });

    function reset() {
        $("#kode_obat").val("");
        $("#nm_obat").val("");
        $("#no_batch").val("");
        $("#tgl_exp").val("");
        $("#hrg_obat").val("");
        $("#jml_obat").val("");
        $("#ktg_obat").val("");
        $(".span_satuan").text("satuan");
        $("#toth_obat").val("");
    }

    $("#tgl_exp").change(function() { document.getElementById("jml_obat").focus(); });

    function calcTotals() {
        var jml = Number($("#jml_obat").val());
        var harga = Number($("#hrg_obat").val());
        if (jml >= 0 && harga >= 0) {
            $("#toth_obat").val(jml * harga);
        } else {
            $("#toth_obat").val("");
        }
    }

    $("#jml_obat, #hrg_obat").on('keyup change', function() { calcTotals(); });

    $("#reset_obat").click(function() {
        reset();
        document.getElementById("nm_obat").focus();
    });

    $("#tambah_obat").click(function() {
        var kode = $("#kode_obat").val();
        var nama = $("#nm_obat").val();
        var no_batch = $("#no_batch").val();
        var exp = $("#tgl_exp").val();
        var jml = $("#jml_obat").val();
        var hrg = $("#hrg_obat").val();
        var ktg = $("#ktg_obat").val();
        var sat = $("#span_satuan_harga").text();
        var subt = Number($("#toth_obat").val());

        if(!kode) {
            Swal.fire('Data Belum Lengkap', 'Isi kode obat', 'warning');
            return;
        }
        if(!exp) {
            Swal.fire('Data Belum Lengkap', 'Isi tanggal kadaluarsa obat', 'warning');
            return;
        }
        if(!jml || jml <= 0) {
            Swal.fire('Data Belum Lengkap', 'Isi jumlah obat dengan benar', 'warning');
            return;
        }
        if(!hrg || hrg <= 0) {
            Swal.fire('Data Belum Lengkap', 'Isi harga obat dengan benar', 'warning');
            return;
        }
        if(!subt || subt <= 0 || subt < hrg) {
            Swal.fire('Data Belum Lengkap', 'Total harga tidak valid', 'warning');
            return;
        }

        count++;
        var output = '<tr id="row_'+count+'">';
        output += '<td style="display: none;"><input type="hidden" name="hidden_kdobat[]" class="td_kd_obat" value="'+kode+'"></td>';
        output += '<td>'+nama+' <input type="hidden" name="hidden_nmobat[]" value="'+nama+'"></td>';
        output += '<td>'+no_batch+' <input type="hidden" name="hidden_no_batch[]" value="'+no_batch+'"></td>';
        output += '<td>'+ktg+' <input type="hidden" name="hidden_ktgobat[]" value="'+ktg+'"></td>';
        output += '<td>'+exp+' <input type="hidden" name="hidden_expobat[]" value="'+exp+'"></td>';
        output += '<td style="text-align:right;">Rp '+hrg+' <input type="hidden" name="hidden_hrgobat[]" value="'+hrg+'"></td>';
        output += '<td style="text-align:center;">'+jml+' <input type="hidden" name="hidden_jmlobat[]" value="'+jml+'"></td>';
        output += '<td>'+sat+' <input type="hidden" name="hidden_satobat[]" value="'+sat+'"></td>';
        output += '<td style="text-align:right;">Rp '+subt+' <input type="hidden" name="hidden_subtotal[]" id="td_subtotal'+count+'" value="'+subt+'"></td>';
        output += '<td style="text-align:center;"><button type="button" class="hapus_obat dl-btn-danger-outline" id="'+count+'"><i class="fas fa-times"></i></button></td>';
        output += '</tr>';
        
        $("#keranjang_obat").append(output);
        $("#baris_kosong").hide();
        
        total_pembayaran += subt;
        updateUI();
        reset();
    });

    $(document).on("click", ".hapus_obat", function() {
        var row =  $(this).attr("id");
        var subt = Number($("#td_subtotal"+row).val());
        total_pembayaran -= subt;
        $("#row_"+row).remove();
        updateUI();
    });

    $("#hapus_semua_obat").click(function() {
        Swal.fire({
          title: 'Hapus Semua?',
          text: 'Anda yakin menghapus semua obat dari keranjang?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, hapus!'
        }).then((hapus) => {
          if (hapus.value) {
            $("#keranjang_obat > tr").remove();
            total_pembayaran = 0;
            updateUI();
          }
        });
    });

    function updateUI() {
        $("#total_pembelian").text(total_pembayaran.toLocaleString('id-ID'));
        $("#hidden_totalpembelian").val(total_pembayaran);
        $("#total_pembayaran").text(total_pembayaran.toLocaleString('id-ID'));
        
        if(total_pembayaran == 0) {
            $("#total_pembayaran").text("0,00");
            $("#baris_kosong").show();
            $(".baris_total").hide();
        } else {
            $(".baris_total").css("display", "");
        }
    }

    $("#cr_byr").change(function() {
        var cr_byr = $(this).val();
        if(cr_byr == "Utang") {
            $("#jth_tempo").removeAttr("disabled");
            $("#jth_tempo").focus();
        } else {
            $("#jth_tempo").attr("disabled", true);
            $("#jth_tempo").val("");
        }
    });

    $("#simpan_pembelian").click(function (event) {
        event.preventDefault();
        var no_faktur = $("#no_faktur").val();
        var no_supp = $("#no_supplier").val();
        var tgl_pbl = $("#tgl_pembelian").val();
        var cr_byr = $("#cr_byr").val();
        var jth_tempo = $("#jth_tempo").val();

        if(!no_faktur) {
            Swal.fire('Data Belum Lengkap', 'Isi nomor faktur', 'warning');
            return;
        }
        if(!no_supp) {
            Swal.fire('Data Belum Lengkap', 'Pilih Supplier', 'warning');
            return;
        }
        if(!tgl_pbl) {
            Swal.fire('Data Belum Lengkap', 'Isi tanggal pembelian', 'warning');
            return;
        }
        if(total_pembayaran == 0) {
            Swal.fire('Data Belum Lengkap', 'Tambahkan obat ke keranjang terlebih dahulu', 'warning');
            return;
        }
        if(cr_byr == "Utang" && !jth_tempo) {
            Swal.fire('Data Belum Lengkap', 'Isi tanggal jatuh tempo', 'warning');
            return;
        }

        Swal.fire({
          title: 'Simpan Transaksi?',
          text: 'Pastikan data pembelian sudah benar',
          type: 'question',
          showCancelButton: true,
          confirmButtonColor: '#10b981',
          cancelButtonColor: '#94a3b8',
          confirmButtonText: 'Ya, Simpan',
          cancelButtonText: 'Batal'
        }).then((simpan) => {
          if (simpan.value) {
            if($(".td_kd_obat").length > 0) {
                $.ajax({
                    url: "ajax/simpan_pembelian.php",
                    method: "POST",
                    data: $("#form-pembelian").serialize(),
                    success:function(data) {
                        flashSnackbar("Transaksi berhasil disimpan", "success", "?page=pembelian");
                        if(cr_byr == "Langsung") {
                            window.open("laporan/nota_pembelianoke.php?no_faktur="+no_faktur, "_blank");
                        }
                    }
                });
            }
          }
        });
    });
});
</script>
