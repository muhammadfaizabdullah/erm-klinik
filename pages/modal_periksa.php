<!-- Modal Periksa (Assesment) -->
<div class="modal fade" id="modal_periksa" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document" style="max-width: 75%;">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
      <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 10px 16px;">
        <h5 class="modal-title" style="font-weight: 600; color: #0f172a; font-size: 16px;">Form Pemeriksaan Pasien (Assesment)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form_simpan_periksa" autocomplete="off">
        <div class="modal-body" style="padding: 8px; background: #f8fafc;">
            <!-- Hidden Fields -->
            <input type="hidden" name="no_daftar" id="mdl_periksa_no_daftar">
            <input type="hidden" name="nomor_rm" id="mdl_periksa_nomor_rm">
            <input type="hidden" name="nama_pas" id="mdl_periksa_nama_pas_hidden">
            <input type="hidden" name="alergi" id="mdl_periksa_alergi_hidden">

            <div class="row">
                <!-- Patient Info -->
                <div class="col-md-12 mb-1">
                    <div class="card" style="border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: none;">
                        <div class="card-body p-1">
                            <div class="row">
                                <div class="col-md-4">
                                    <label style="font-size: 11px; color: #64748b; margin-bottom: 0;">Nama Pasien</label>
                                    <div style="font-size: 13px; font-weight: 600; color: #0f172a;" id="txt_mdl_periksa_nama"></div>
                                </div>
                                <div class="col-md-4">
                                    <label style="font-size: 11px; color: #64748b; margin-bottom: 0;">Dokter DPJP</label>
                                    <div style="font-size: 13px; font-weight: 600; color: #0f172a;" id="txt_mdl_periksa_dokter"></div>
                                </div>
                                <div class="col-md-4">
                                    <label style="font-size: 11px; color: #64748b; margin-bottom: 0;">Alergi</label>
                                    <div id="txt_mdl_periksa_alergi" style="font-size: 12px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="col-md-12 mb-2 mt-1" style="text-align: center;">
                    <div class="d-flex flex-wrap justify-content-center" style="gap: 6px;">
                        <button type="button" class="btn btn-primary text-white mdl_nav_btn" title="Form Assesment Pasien" id="mdl_btn_assesment" style="opacity: 1; font-size: 11px; padding: 4px 10px; border-radius: 4px;" disabled><i class="fas fa-stethoscope"></i> Assesment</button>
                        <button type="button" class="btn btn-outline-primary mdl_nav_btn" title="Form Pemberian Obat Non Racikan" id="mdl_btn_obatoral" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;"><i class="fas fa-pills"></i> Obat Non racik</button>
                        <button type="button" class="btn btn-outline-primary mdl_nav_btn" title="Form Pemberian Obat Racikan" id="mdl_btn_obatracik" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;"><i class="fas fa-mortar-pestle"></i> Obat Racik</button>
                        <button type="button" class="btn btn-outline-primary mdl_nav_btn" title="Form Tindakan Pasien" id="mdl_btn_tindakan" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;"><i class="fas fa-syringe"></i> Tindakan</button>
                        <button type="button" class="btn btn-outline-primary mdl_nav_btn" title="Form Laborat Pasien" id="mdl_btn_laborat" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;"><i class="fas fa-flask"></i> Laborat</button>
                        <button type="button" class="btn btn-outline-primary mdl_nav_btn" title="Riwayat Berobat Pasien" id="mdl_btn_riwayat" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;"><i class="fas fa-receipt"></i> Riwayat</button>
                        
                        <!-- Dropdown Cetak Surat -->
                        <div class="dropdown">
                            <button type="button" class="btn btn-outline-primary dropdown-toggle mdl_nav_btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Cetak Surat" id="mdl_btn_surat" style="font-size: 11px; padding: 4px 10px; border-radius: 4px;">
                                <i class="fas fa-envelope"></i> Cetak Surat
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" style="font-size: 12px;">
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="suratijin">Surat Ijin Sakit</a>
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="suratsehat">Surat Keterangan Sehat</a>
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="suratsakit">Surat Keterangan Sakit</a>
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="rujuk">Rujuk Pasien</a>
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="swab">Surat Keterangan SWAB</a>
                                <a class="dropdown-item mdl_btn_surat_item" href="#" data-tipe="narkoba">Surat Ket. Narkoba</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 p-0">
                <!-- IFRAME CONTENT WRAPPER -->
                <div id="tab_iframe" style="display: none; height: 65vh; width: 100%; position: relative;">
                    <!-- Loading overlay -->
                    <div id="iframe_loading" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: #f8fafc; z-index: 10; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        <i class="fas fa-circle-notch fa-spin fa-2x" style="color: #3b82f6;"></i>
                        <span style="margin-top: 10px; color: #64748b; font-size: 13px;">Memuat Halaman...</span>
                    </div>
                    <iframe id="iframe_content_inline" src="" style="width: 100%; height: 100%; border: none; position: relative; z-index: 20;" onload="document.getElementById('iframe_loading').style.display='none';"></iframe>
                </div>

                <!-- ASSESMENT CONTENT WRAPPER -->
                <div id="tab_assesment">
                <!-- ICD-10 Section -->
                <div class="col-md-12 mb-0">
                    <h6 style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 2px;">Data Diagnosa</h6>
                    <div class="row">
                        <div class="col-md-4 form-group mb-1">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Kode ICD-10</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" name="icd10" id="icd10_assesment" placeholder="Cari Kode ICD-10" readonly style="border-color: #cbd5e1; border-radius: 6px 0 0 6px; cursor: pointer; background-color: #ffffff !important;">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button" id="btn_cari_icd10"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 form-group mb-1">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Diagnosa ICD-10</label>
                            <input type="text" class="form-control form-control-sm" name="diagnosa_icd10" id="diagnosa_icd10" placeholder="Diagnosa terisi otomatis" readonly style="background-color: #f8fafc; border-color: #e2e8f0; font-size: 12px;">
                        </div>
                    </div>
                </div>

                <!-- Vital Signs Section -->
                <div class="col-md-12 mb-0 mt-4">
                    <h6 style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">Tanda-tanda Vital</h6>
                    <div class="row">
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Tensi</label>
                            <input type="text" class="form-control form-control-sm" name="tekanan_darah" placeholder="MmHg" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Tinggi</label>
                            <input type="number" class="form-control form-control-sm" name="tinggi_badan" placeholder="cm" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Berat</label>
                            <input type="number" class="form-control form-control-sm" name="berat_badan" placeholder="kg" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Suhu</label>
                            <input type="number" step="0.1" class="form-control form-control-sm" name="temp" placeholder="&deg;C" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Nadi</label>
                            <input type="number" class="form-control form-control-sm" name="nadi" placeholder="/mnt" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Napas</label>
                            <input type="number" class="form-control form-control-sm" name="rr" placeholder="/mnt" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="col px-2 form-group mb-2">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">SpO2</label>
                            <input type="number" class="form-control form-control-sm" name="saturasi" placeholder="%" style="border-color: #cbd5e1; font-size: 12px;">
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-3 px-2 form-group mb-2 mt-1">
                            <label style="font-size: 11px; color: #64748b; margin-bottom: 2px; display: block;">Buta Warna</label>
                            <div class="custom-control custom-radio custom-control-inline mb-0" style="margin-right: 8px;">
                                <input type="radio" id="bw_ya" name="butawarna" class="custom-control-input" value="Ya">
                                <label class="custom-control-label" for="bw_ya" style="font-size: 12px; padding-top: 1px;">Ya</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline mb-0">
                                <input type="radio" id="bw_tidak" name="butawarna" class="custom-control-input" value="Tidak" checked>
                                <label class="custom-control-label" for="bw_tidak" style="font-size: 12px; padding-top: 1px;">Tidak</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SOAP Section -->
                <div class="col-md-12 mb-1 mt-4">
                    <h6 style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">SOAP & Lainnya</h6>
                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #475569; margin-bottom: 2px;">Subjective (S)</label>
                            <textarea name="subjektive" class="form-control form-control-sm" rows="1" placeholder="Keluhan Pasien" style="border-color: #cbd5e1; border-radius: 6px;"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #475569; margin-bottom: 2px;">Objective (O)</label>
                            <textarea name="objektive" class="form-control form-control-sm" rows="1" placeholder="Hasil Pemeriksaan Fisik" style="border-color: #cbd5e1; border-radius: 6px;"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #475569; margin-bottom: 2px;">Assesment (A)</label>
                            <textarea name="assesment" class="form-control form-control-sm" rows="1" placeholder="Penilaian Klinis" style="border-color: #cbd5e1; border-radius: 6px;"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #475569; margin-bottom: 2px;">Plan (P)</label>
                            <textarea name="plan" class="form-control form-control-sm" rows="1" placeholder="Rencana Pengobatan" style="border-color: #cbd5e1; border-radius: 6px;"></textarea>
                        </div>
                    </div>
                </div>


            </div>
            <!-- END ASSESMENT CONTENT WRAPPER -->
            </div>
        </div>
        </div>
        <div class="modal-footer" id="modal_footer_assesment" style="border-top: 1px solid #f1f5f9; padding: 8px 16px; background: #fff;">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="background: #f1f5f9; color: #475569; border: none; font-weight: 500; font-size: 12px; padding: 6px 12px; border-radius: 6px;">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm" style="background: #0ea5e9; border: none; font-weight: 500; font-size: 12px; padding: 6px 16px; border-radius: 6px;"><i class="fas fa-save mr-1"></i> Simpan Assesment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal cari diagnosa -->
<div class="modal fade" id="modal_diagnosa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 16px 24px;">
                <h5 class="modal-title" style="font-weight: 600; color: #0f172a; font-size: 18px;">Data ICD-10</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <div class="position-relative form-group">
                    <label style="font-size: 13px; font-weight: 500; color: #475569;">Cari Code / Diagnosa (tekan Enter)</label>
                    <input type="text" class="form-control" id="search_icd" style="border-color: #cbd5e1; border-radius: 6px; font-size: 13px;">
                </div>
                <div class="position-relative form-group mt-3">
                    <ul id="result_icd" class="list-group" style="max-height: 300px; overflow-y: auto;"></ul>       
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.list-icd-item {
    cursor: pointer;
    transition: background 0.2s;
    font-size: 13px;
    padding: 10px 16px;
}
.list-icd-item:hover {
    background: #f1f5f9;
}
.icd-code {
    font-weight: 600;
    color: #0ea5e9;
    display: inline-block;
    width: 80px;
}
</style>

<script>
$(document).ready(function() {
    // Show Modal Periksa and populate data
    $('#daftar tbody').on('click', '.btnPeriksa', function(e) {
        e.preventDefault();
        var data = window.table.row( $(this).parents('tr') ).data();
        
        // Populate hidden inputs
        $("#mdl_periksa_no_daftar").val(data['no_daftar']);
        $("#mdl_periksa_nomor_rm").val(data['nomor_rm']);
        $("#mdl_periksa_nama_pas_hidden").val(data['nama_pas']);
        $("#mdl_periksa_alergi_hidden").val(data['alergi']);
        
        // Populate display texts
        $("#txt_mdl_periksa_nama").text(data['nama_pas'] + ' (' + data['nomor_rm'] + ')');
        $("#txt_mdl_periksa_dokter").text(data['nm_dokter']);
        
        if (data['alergi'] && data['alergi'] !== '') {
            $("#txt_mdl_periksa_alergi").html('<span class="badge badge-warning" style="padding: 4px 8px;">'+data['alergi']+'</span>');
        } else {
            $("#txt_mdl_periksa_alergi").html('<span class="badge badge-success" style="padding: 4px 8px;">Tidak Ada Alergi</span>');
        }
        
        // Reset form
        $("#form_simpan_periksa")[0].reset();
        
        $("#modal_periksa").modal('show');
    });

    // Handle Form Submit
    $("#form_simpan_periksa").on("submit", function(event){
        event.preventDefault();
        var code = $("#icd10_assesment").val();
        
        if(code == "") {
            $("#icd10_assesment").focus();
            if (typeof showSnackbar !== 'undefined') {
                showSnackbar('Maaf, tolong isi kode ICD-10 terlebih dahulu', 'error');
            } else {
                alert('Tolong isi kode ICD-10');
            }
            return;
        }

        var btn = $(this).find('button[type="submit"]');
        var originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "ajax/simpan_periksa_popup.php",
            data: $(this).serialize(),
            success: function(hasil) {
                if(hasil.trim() == "berhasil") {
                    if (typeof showSnackbar !== 'undefined') {
                        showSnackbar('Assesment berhasil disimpan', 'success');
                    }
                    $("#modal_periksa").modal('hide');
                    if (typeof window.table !== 'undefined') {
                        window.table.ajax.reload(null, false);
                    } else {
                        location.reload();
                    }
                } else {
                    if (typeof showSnackbar !== 'undefined') {
                        showSnackbar('Data Gagal Disimpan', 'error');
                    } else {
                        alert('Data Gagal Disimpan');
                    }
                }
                btn.html(originalText).prop('disabled', false);
            },
            error: function() {
                if (typeof showSnackbar !== 'undefined') {
                    showSnackbar('error', 'Terjadi kesalahan jaringan');
                }
                btn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Navigation Buttons Logic
    function getNoDaftar() { return $("#mdl_periksa_no_daftar").val(); }
    function getNoRm() { return $("#mdl_periksa_nomor_rm").val(); }
    
    function navigateTo(page, useRm = false, title = "", btnId = "") {
        var id = useRm ? getNoRm() : getNoDaftar();
        if(!id) {
            if(typeof showSnackbar !== 'undefined') showSnackbar('Silahkan pilih pasien terlebih dahulu', 'warning');
            else alert('Silahkan pilih pasien terlebih dahulu');
            return;
        }
        
        // Reset all buttons to outline
        $(".mdl_nav_btn").removeClass("btn-primary text-white").addClass("btn-outline-primary").prop("disabled", false);
        
        // Set active button
        if(btnId) {
            $("#" + btnId).removeClass("btn-outline-primary").addClass("btn-primary text-white").prop("disabled", true);
        }
        
        // Switch tabs
        $("#tab_assesment").hide();
        $("#modal_footer_assesment").hide();
        $("#tab_iframe").show();
        
        var url = '?page=' + page + '&id=' + id + '&iframe=1';
        document.getElementById('iframe_loading').style.display = 'flex';
        $("#iframe_content_inline").attr("src", url);
    }
    
    // Auto-reset modal to Assesment when opened
    $('#modal_periksa').on('show.bs.modal', function () {
        $("#mdl_btn_assesment").click();
    });
    
    $("#mdl_btn_assesment").click(function() {
        $(".mdl_nav_btn").removeClass("btn-primary text-white").addClass("btn-outline-primary").prop("disabled", false);
        $("#mdl_btn_assesment").removeClass("btn-outline-primary").addClass("btn-primary text-white").prop("disabled", true);
        
        $("#tab_iframe").hide();
        $("#iframe_content_inline").attr("src", "");
        $("#tab_assesment").show();
        $("#modal_footer_assesment").show();
    });

    $("#mdl_btn_obatoral").click(function() { navigateTo('entry_obatpasien', false, 'Form Obat Non Racikan', 'mdl_btn_obatoral'); });
    $("#mdl_btn_obatracik").click(function() { navigateTo('entry_obatracik', false, 'Form Obat Racikan', 'mdl_btn_obatracik'); });
    $("#mdl_btn_tindakan").click(function() { navigateTo('entry_tindakanpasien', false, 'Form Tindakan', 'mdl_btn_tindakan'); });
    $("#mdl_btn_laborat").click(function() { navigateTo('entry_laboratpasien', false, 'Form Laborat', 'mdl_btn_laborat'); });
    $("#mdl_btn_riwayat").click(function() { navigateTo('riwayatmedis', true, 'Riwayat Medis Pasien', 'mdl_btn_riwayat'); });

    $(".mdl_btn_surat_item").click(function(e) {
        e.preventDefault();
        var tipe = $(this).data('tipe');
        var page = '';
        var title = $(this).text();
        switch(tipe) {
            case 'suratijin': page = 'tambah_ijin'; break;
            case 'suratsehat': page = 'tambah_suratsehat'; break;
            case 'suratsakit': page = 'tambah_suratsakit'; break;
            case 'rujuk': page = 'tambah_rujukan'; break;
            case 'swab': page = 'tambah_swabantigen'; break;
            case 'narkoba': page = 'tambah_ket_narkoba'; break;
        }
        if(page != '') navigateTo(page, false, title, 'mdl_btn_surat');
    });
});
</script>

<script>
$(document).ready(function() {
    // Open diagnosa modal
    $("#btn_cari_icd10, #icd10_assesment").click(function() {
        $("#modal_diagnosa").modal('show');
    });

    // ICD-10 Search Logic
    var searchTimeout;
    function searchIcd() {
        var term = $("#search_icd").val();
        $("#result_icd").html('<li class="list-group-item text-center"><i class="fas fa-spinner fa-spin"></i> Memuat Data...</li>');
        $.ajax({
            type: "POST",
            url: "ajax/search_icd10.php",
            data: "code="+term+"&diagnosa="+term,
            success: function(data) {
                $("#result_icd").html(data);
            }
        });
    }
    
    // Auto-load on modal open
    $('#modal_diagnosa').on('show.bs.modal', function () {
        if ($("#search_icd").val() == "") {
            searchIcd();
        }
    });

    $("#search_icd").keyup(function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchIcd();
        }, 500); // 500ms delay
    });

    // Note: The click handler for ICD selection needs to be delegated since results are dynamic
    $(document).on("click", "button[name='tombol_pilihdiagnosa']", function(e) {
        e.preventDefault();
        var cod = $(this).data('cod');
        var nam = $(this).data('nam');
        // var desk = $(this).data('desk');
        
        $("#icd10_assesment").val(cod);
        $("#diagnosa_icd10").val(nam);
        
        $("#modal_diagnosa").modal('hide');
        setTimeout(function() {
            $('body').addClass('modal-open');
        }, 400); // keep parent modal scrollable
    });
});
</script>
