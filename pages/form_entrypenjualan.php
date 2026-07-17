<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Form Transaksi Penjualan Obat / Alkes</div>
        <div style="display: flex; gap: 10px;">
            <a href="#" onclick="openIframeModal('?page=datapenjualan&iframe=true', 'Data Penjualan'); return false;" class="dl-btn-secondary">
                <i class="fas fa-list"></i> Data Penjualan
            </a>
            <a href="#" onclick="openIframeModal('?page=laporpenjualan_apotek&iframe=true', 'Laporan Penjualan'); return false;" class="dl-btn-secondary" style="background: #fffbeb; border-color: #fde68a; color: #d97706;">
                <i class="fas fa-file-invoice"></i> Laporan Penjualan
            </a>
        </div>
    </div>

    <?php 
        $tgl_penjualan = date('Y-m-d');
        $hari= substr($tgl_penjualan, 8, 2);
        $bulan = substr($tgl_penjualan, 5, 2);
        $tahun = substr($tgl_penjualan, 0, 4);
        $tgl = $tahun.$bulan.$hari;
        $carikode = mysqli_query($conn, "SELECT MAX(no_penjualan) FROM tbl_penjualan WHERE tgl_penjualan = '$tgl_penjualan'") or die ($conn->error);
        $datakode = mysqli_fetch_array($carikode);
        if($datakode && $datakode[0]) {
            $nilaikode = substr($datakode[0], 13);
            $kode = (int) $nilaikode;
            $kode = $kode + 1;
            $no_penjualan = "PJL/".$tgl."/".str_pad($kode, 3, "0", STR_PAD_LEFT);
        } else {
            $no_penjualan = "PJL/".$tgl."/001";
        }
    ?>

    <div class="dl-card">
        <div class="dl-card-header">
            <h3 class="dl-card-title"><i class="fas fa-shopping-cart" style="color: #0ea5e9;"></i> Entry Penjualan Obat</h3>
            <div class="dl-transaction-info">
                No Penjualan: <strong><?php echo $no_penjualan; ?></strong><br>
                Tanggal: <strong><?php echo tgl_indo(date('Y-m-d')); ?></strong>
            </div>
        </div>

        <form method="post" id="form_penjualan" autocomplete="off">
            <input name="no_penjualan" id="no_penjualan" type="hidden" value="<?php echo $no_penjualan; ?>">
            <input name="tanggal_pjl" id="tanggal_pjl" type="hidden" value="<?php echo date('Y-m-d'); ?>">

            <div class="row">
                <!-- Left Pane: Input Form -->
                <div class="col-lg-4 col-md-5 mb-4">
                    
                    <!-- Medicine Entry Block -->
                    <div class="kotak-form-obat-terjual">
                        <div class="dl-form-group">
                            <label class="dl-form-label">Kode Obat</label>
                            <div class="dl-input-group">
                                <input type="text" class="dl-form-control" id="kode_obat" placeholder="Pilih obat...">
                                <button type="button" class="dl-input-btn" data-toggle="modal" data-target="#modal_dataobat" id="lihat_data_obat"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                        <div class="dl-form-group">
                            <label class="dl-form-label">Nama Obat</label>
                            <input name="nm_obat" id="nm_obat" type="text" class="dl-form-control" disabled>
                            <input type="hidden" id="stok_obat">
                            <input type="hidden" id="exp_obat">
                        </div>
                        <div class="dl-form-group">
                            <label class="dl-form-label">Harga</label>
                            <div class="dl-input-group">
                                <span class="dl-input-group-addon">Rp</span>
                                <input type="number" id="hrg_obat" name="hrg_obat" class="dl-form-control">
                            </div>
                        </div>
                        <div class="dl-form-group">
                            <label class="dl-form-label">Jumlah</label>
                            <div class="dl-input-group right">
                                <input type="number" id="jml_obat" name="jml_obat" class="dl-form-control">
                                <span class="dl-input-group-addon" id="span_satuan">satuan</span>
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
                            <button type="button" class="dl-btn-secondary" id="reset_obat">Reset</button>
                            <button type="button" class="dl-btn-primary" id="tambah_obat">Tambah</button>
                        </div>
                    </div>

                    <!-- Payment Block (Hidden initially) -->
                    <div class="kotak-form-pembayaran" style="display:none; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h6 style="font-weight: 700; color: #0f172a; margin-bottom: 16px; text-align: center;">Ringkasan Pembayaran</h6>
                        <div class="dl-form-group" style="text-align: center; margin-bottom: 24px;">
                            <label class="dl-form-label" style="font-size: 14px; margin-bottom: 4px;">Total Tagihan</label>
                            <div style="font-size: 28px; font-weight: 700; color: #b91c1c;">
                                Rp <span id="total_pembayaran">0</span>
                            </div>
                        </div>
                        <div class="dl-form-group">
                            <label class="dl-form-label">Uang Dibayar</label>
                            <div class="dl-input-group">
                                <span class="dl-input-group-addon">Rp</span>
                                <input name="jml_uang" id="jml_uang" type="number" class="dl-form-control" placeholder="0">
                            </div>
                        </div>
                        <div class="dl-form-group">
                            <label class="dl-form-label">Kembalian</label>
                            <div class="dl-input-group">
                                <span class="dl-input-group-addon" style="background: #e2e8f0;">Rp</span>
                                <input type="text" id="jml_kembali" name="jml_kembali" class="dl-form-control" disabled style="font-weight: 700; color: #1e293b;">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Pane: Cart Table -->
                <div class="col-lg-8 col-md-7">
                    <div class="dl-table-wrap">
                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Expired</th>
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
                                    <td colspan="8" style="text-align: center; padding: 30px 10px; color: #94a3b8; font-style: italic;">Keranjang belanja masih kosong</td>
                                </tr>
                                <tr class="baris_total" style="display: none; background: #fffbeb;">
                                    <td colspan="6" style="text-align: right; font-weight: 700; color: #0f172a; padding-right: 20px;">Total Tagihan :</td>
                                    <td style="text-align: right; font-weight: 700; color: #b91c1c; font-size: 16px;">Rp <span id="total_penjualan">0</span><input type="hidden" name="hidden_totalpenjualan" id="hidden_totalpenjualan"></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="dl-btn-danger-outline" id="hapus_semua_obat"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="baris_total mt-3 text-right" style="display: none; display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" name="lanjut_pembayaran" id="lanjut_pembayaran" class="dl-btn-success" style="display: none;"><i class="fas fa-money-bill-wave"></i> Lanjut Pembayaran</button>
                        <button type="button" name="tambah_obat_lagi" id="tambah_obat_lagi" class="dl-btn-secondary" style="display: none;"><i class="fas fa-arrow-left"></i> Tambah Obat Lagi</button>
                        <button type="submit" name="simpan_penjualan" id="simpan_penjualan" class="dl-btn-primary" style="display: none;"><i class="fas fa-save"></i> Simpan Transaksi</button>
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
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a;"><i class="fas fa-pills" style="color: #0ea5e9;"></i> Pilih Data Obat</h5>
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
                                <th style="font-size:13px; font-weight:600; color:#475569;">Harga</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Stok</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Satuan</th>
                                <th style="font-size:13px; font-weight:600; color:#475569;">Kategori</th>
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
                                <td>Rp. <?php echo number_format($data['hrg_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['stk_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['sat_obat']); ?></td>
                                <td><?php echo htmlspecialchars($data['ktg_obat']); ?></td>
                                <td>
                                    <button class="dl-btn-primary" style="padding: 4px 10px; font-size: 11px;" title="pilih" name="tombol_pilihobat" data-dismiss="modal"
                                        data-kode="<?php echo htmlspecialchars($data['kd_obat']); ?>"
                                        data-nama="<?php echo htmlspecialchars($data['nm_obat']); ?>"
                                        data-harga="<?php echo $data['hrg_obat']; ?>"
                                        data-satuan="<?php echo htmlspecialchars($data['sat_obat']); ?>"
                                        data-stok="<?php echo $data['stk_obat']; ?>"
                                        data-exp="<?php echo htmlspecialchars($data['exp_obat']); ?>"
                                    > Pilih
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

<script>
$(document).ready(function() {
    var count = 0;
    var total_penjualan = 0;

    // Initialize DataTable for Modal Data Obat
    $('#tabel_dataobat').DataTable({
        "pageLength": 10,
        "language": { "search": "Cari Obat: " }
    });

    function reset() {
        $("#kode_obat").val("");
        $("#nm_obat").val("");
        $("#hrg_obat").val("");
        $("#jml_obat").val("");
        $("#span_satuan").text("satuan");
        $("#toth_obat").val("");
        $("#stok_obat").val("");
        $("#exp_obat").val("");
    }

    function calcTotals() {
        var jml = Number($("#jml_obat").val());
        var harga = Number($("#hrg_obat").val());
        if (jml >= 0 && harga >= 0) {
            $("#toth_obat").val(jml * harga);
        } else {
            $("#toth_obat").val("");
        }
    }

    $("#kode_obat").click(function() { $("#lihat_data_obat").click(); });

    $(document).on("click", "button[name='tombol_pilihobat']", function() {
        var kode = $(this).data('kode');
        var nama = $(this).data('nama');
        var harga = $(this).data('harga');
        var satuan = $(this).data('satuan');
        var stok = $(this).data('stok');
        var exp = $(this).data('exp');

        $("#kode_obat").val(kode);
        $("#nm_obat").val(nama);
        $("#stok_obat").val(stok);
        $("#exp_obat").val(exp);
        $("#hrg_obat").val(harga);
        $("#span_satuan").text(satuan);
        $("#jml_obat").val(1);
        $("#toth_obat").val(harga);
        
        setTimeout(function() { document.getElementById("jml_obat").focus(); }, 300);
    });

    $("#hrg_obat, #jml_obat").on('keyup change', function() { calcTotals(); });

    $("#reset_obat").click(function() { reset(); });

    $("#tambah_obat").click(function() {
        var kode = $("#kode_obat").val();
        var nama = $("#nm_obat").val();
        var stok = Number($("#stok_obat").val());
        var exp = $("#exp_obat").val();
        var harga = $("#hrg_obat").val();
        var jumlah = Number($("#jml_obat").val());
        var satuan = $("#span_satuan").text();
        var subtotal = Number($("#toth_obat").val());

        if(!kode) {
            Swal.fire('Data Belum Lengkap', 'Pilih data obat terlebih dahulu', 'warning');
            return;
        }
        if(!harga || harga <= 0) {
            Swal.fire('Data Belum Lengkap', 'Isi harga obat dengan benar', 'warning');
            return;
        }
        if(!jumlah || jumlah <= 0) {
            Swal.fire('Data Belum Lengkap', 'Isi jumlah obat dengan benar', 'warning');
            return;
        }
        if(jumlah > stok) {
            Swal.fire('Stok tidak cukup', 'Stok '+nama+' tidak mencukupi. Tersedia: '+stok+' '+satuan, 'warning');
            return;
        }

        count++;
        var output = '<tr id="row_'+count+'">';
        output += '<td>'+kode+' <input type="hidden" name="hidden_kdobat[]" class="td_kd_obat" value="'+kode+'"></td>';
        output += '<td>'+nama+' <input type="hidden" name="hidden_nmobat[]" value="'+nama+'"></td>';
        output += '<td>'+exp+' <input type="hidden" name="hidden_expobat[]" value="'+exp+'"></td>';
        output += '<td style="text-align:right;">Rp '+harga+' <input type="hidden" name="hidden_hrgobat[]" value="'+harga+'"></td>';
        output += '<td style="text-align:center;">'+jumlah+' <input type="hidden" name="hidden_jmlobat[]" value="'+jumlah+'"></td>';
        output += '<td>'+satuan+' <input type="hidden" name="hidden_satobat[]" value="'+satuan+'"></td>';
        output += '<td style="text-align:right;">Rp '+subtotal+' <input type="hidden" name="hidden_subtotal[]" id="td_subtotal'+count+'" value="'+subtotal+'"></td>';
        output += '<td style="text-align:center;"><button type="button" class="hapus_obat dl-btn-danger-outline" id="'+count+'"><i class="fas fa-times"></i></button></td>';
        output += '</tr>';

        $("#keranjang_obat").append(output);
        $("#baris_kosong").hide();
        
        total_penjualan += subtotal;
        updateUI();
        reset();
    });

    $(document).on("click", ".hapus_obat", function() {
        var row_id = $(this).attr("id");
        var subtotal = Number($("#td_subtotal"+row_id).val());
        total_penjualan -= subtotal;
        $("#row_"+row_id).remove();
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
        }).then((result) => {
          if (result.value) {
            $("#keranjang_obat > tr").remove();
            total_penjualan = 0;
            updateUI();
          }
        });
    });

    function updateUI() {
        $("#total_penjualan").text(total_penjualan.toLocaleString('id-ID'));
        $("#hidden_totalpenjualan").val(total_penjualan);
        $("#total_pembayaran").text(total_penjualan.toLocaleString('id-ID'));
        
        if(total_penjualan == 0) {
            $("#baris_kosong").show();
            $(".baris_total").hide();
            $("#lanjut_pembayaran, #simpan_penjualan").hide();
            $(".kotak-form-obat-terjual").show();
            $(".kotak-form-pembayaran").hide();
            $("#tambah_obat_lagi").hide();
        } else {
            $(".baris_total").css("display", "");
            if($(".kotak-form-pembayaran").is(":visible")) {
                $("#simpan_penjualan").show();
                $("#lanjut_pembayaran").hide();
            } else {
                $("#lanjut_pembayaran").show();
                $("#simpan_penjualan").hide();
            }
        }
        calcChange();
    }

    $("#lanjut_pembayaran").click(function() {
        $(".kotak-form-obat-terjual").hide();
        $(".kotak-form-pembayaran").fadeIn();
        $("#tambah_obat_lagi").show();
        $("#lanjut_pembayaran").hide();
        $("#simpan_penjualan").show();
        setTimeout(function(){ $("#jml_uang").focus(); }, 100);
    });

    $("#tambah_obat_lagi").click(function() {
        $(".kotak-form-obat-terjual").fadeIn();
        $(".kotak-form-pembayaran").hide();
        $("#jml_uang").val("");
        $("#jml_kembali").val("");
        $("#tambah_obat_lagi").hide();
        $("#lanjut_pembayaran").show();
        $("#simpan_penjualan").hide();
    });

    function calcChange() {
        var nominal = Number($("#jml_uang").val());
        if(nominal > 0 && nominal >= total_penjualan) {
            $("#jml_kembali").val(nominal - total_penjualan);
        } else {
            $("#jml_kembali").val("");
        }
    }

    $("#jml_uang").on("keyup change", function() { calcChange(); });

    $("#form_penjualan").on("submit", function(event){
        event.preventDefault();
        var nominal = Number($("#jml_uang").val());
        
        if(total_penjualan == 0) {
            Swal.fire('Keranjang Kosong', 'Tambahkan obat ke keranjang terlebih dahulu', 'warning');
            return;
        }
        if(!$(".kotak-form-pembayaran").is(":visible")) {
            $("#lanjut_pembayaran").click();
            return;
        }
        if(nominal < total_penjualan) {
            Swal.fire('Uang Kurang', 'Jumlah pembayaran tidak mencukupi total tagihan', 'warning');
            $("#jml_uang").focus();
            return;
        }
        
        var no_pjl = $("#no_penjualan").val();
        Swal.fire({
          title: 'Simpan Transaksi?',
          text: 'Pastikan uang diterima sudah sesuai',
          type: 'question',
          showCancelButton: true,
          confirmButtonColor: '#10b981',
          cancelButtonColor: '#94a3b8',
          confirmButtonText: 'Ya, Simpan',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.value) {
            $.ajax({
                url: "ajax/simpan_penjualan.php",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    flashSnackbar("Transaksi berhasil disimpan", "success");
                    window.open("laporan/nota_penjualan.php?no_pjl="+no_pjl, "_blank");
                }
            });
          }
        });
    });
});

function openIframeModal(url, title) {
    $('#iframeModalLabel').text(title);
    $('#iframeContent').attr('src', url);
    $('#iframeModal').modal('show');
}

$('#iframeModal').on('hidden.bs.modal', function () {
    $('#iframeContent').attr('src', ''); // Clear iframe source on close
});
</script>

<!-- Modal for Iframe -->
<div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="iframeModalLabel" style="font-weight: 600;">Popup Form</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 0; height: 80vh; background: #f8fafc;">
        <iframe id="iframeContent" src="" style="width: 100%; height: 100%; border: none;"></iframe>
      </div>
    </div>
  </div>
</div>
