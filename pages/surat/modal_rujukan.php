<style>
    /* ---- Rujukan Modal Styles ---- */
    #modal_tambah_rujukan .modal-dialog,
    #modal_edit_rujukan .modal-dialog { max-width: 720px; }

    #modal_tambah_rujukan .modal-content,
    #modal_edit_rujukan .modal-content {
        border-radius: 12px; border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        max-height: 94vh;
        display: flex; flex-direction: column;
    }
    #modal_tambah_rujukan .modal-header,
    #modal_edit_rujukan .modal-header {
        padding: 14px 20px 8px !important; border-bottom: none;
        background: #fff; border-radius: 12px 12px 0 0;
        flex-shrink: 0;
    }
    #modal_tambah_rujukan .modal-body,
    #modal_edit_rujukan .modal-body {
        padding: 0 20px 14px !important;
        overflow-y: auto;
        flex: 1;
    }
    .ruj-surat-info {
        display: flex; justify-content: space-between; align-items: flex-end;
        background: transparent; padding: 0 0 10px 0;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .ruj-surat-info .ruj-info-label { font-size: 11px; color: #64748b; margin-bottom: 1px; }
    .ruj-surat-info .ruj-info-val { font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .ruj-section-heading {
        font-size: 12px; font-weight: 700; color: #1e293b; text-transform: uppercase;
        letter-spacing: 0.5px; margin-bottom: 6px; margin-top: 0;
    }
    .ruj-divider {
        border: none; border-top: 1px solid #e2e8f0;
        margin: 10px 0;
    }
    #modal_tambah_rujukan label,
    #modal_edit_rujukan label {
        font-size: 11px; font-weight: 500; color: #64748b;
        margin-bottom: 2px; display: block;
    }
    #modal_tambah_rujukan .form-control,
    #modal_edit_rujukan .form-control {
        border-color: #e2e8f0; border-radius: 6px;
        font-size: 12px; height: 30px; padding: 3px 9px;
        box-shadow: none !important;
        background: #fff;
        color: #374151;
    }
    #modal_tambah_rujukan .form-control:focus,
    #modal_edit_rujukan .form-control:focus {
        border-color: #3b82f6; background: #f0f7ff;
    }
    #modal_tambah_rujukan select.form-control,
    #modal_edit_rujukan select.form-control { height: 30px !important; padding: 2px 6px !important; }
    #modal_tambah_rujukan textarea.form-control,
    #modal_edit_rujukan textarea.form-control { height: auto !important; min-height: 38px; resize: vertical; }
    #modal_tambah_rujukan .input-group,
    #modal_edit_rujukan .input-group { display: flex !important; align-items: stretch !important; width: 100% !important; }
    #modal_tambah_rujukan .input-group .form-control,
    #modal_edit_rujukan .input-group .form-control { 
        border-radius: 6px 0 0 6px !important; 
        flex: 1 1 auto !important; width: 1% !important; min-width: 0 !important; 
        border-right: 0 !important; 
    }
    #modal_tambah_rujukan .input-group-append,
    #modal_edit_rujukan .input-group-append { display: flex !important; margin-left: -1px !important; }
    #modal_tambah_rujukan .input-group-append .btn,
    #modal_edit_rujukan .input-group-append .btn {
        border-radius: 0 6px 6px 0 !important; background: #007bff !important;
        border: 1px solid #007bff !important; color: #ffffff !important; font-size: 12px !important;
        height: 100% !important; width: 34px !important; min-width: 34px !important; max-width: 34px !important; 
        padding: 0 !important; margin: 0 !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        flex: 0 0 auto !important;
    }
    .ruj-btn-simpan {
        background: #2563eb; color: #fff; border: none;
        border-radius: 7px; padding: 6px 22px; font-size: 13px;
        font-weight: 600; cursor: pointer; display: inline-flex;
        align-items: center; gap: 5px;
    }
    .ruj-btn-simpan:hover { background: #1d4ed8; }
    .ruj-btn-batal {
        background: transparent; color: #64748b; border: 1px solid #e2e8f0;
        border-radius: 7px; padding: 6px 16px; font-size: 13px;
        font-weight: 500; cursor: pointer; margin-right: 6px;
    }
    .ruj-btn-batal:hover { background: #f1f5f9; }
    .ruj-readonly { background: #f1f5f9 !important; color: #64748b !important; }
    .ruj-readonly::placeholder { color: #94a3b8; }
    #modal_tambah_rujukan .row,
    #modal_edit_rujukan .row { margin-left: -5px; margin-right: -5px; }
    #modal_tambah_rujukan .row > [class*="col"],
    #modal_edit_rujukan .row > [class*="col"] { padding-left: 5px; padding-right: 5px; }
</style>

<!-- ===================== Modal Tambah Rujukan ===================== -->
<div class="modal fade" id="modal_tambah_rujukan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-bottom: 8px !important;">
        <h5 class="modal-title" style="font-weight:700;color:#111827;font-size:18px;">
            Form Surat Rujukan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size:20px;font-weight:400;opacity:0.45; line-height:1;">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="tambah_rujukan" autocomplete="off">
            <?php
              $tgl_periksa = gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7);
              $hari= substr($tgl_periksa, 8, 2);
              $bulan = substr($tgl_periksa, 5, 2);
              $tahun = substr($tgl_periksa, 0, 4);
              $carikode = mysqli_query($conn, "SELECT MAX(no_surat) FROM tbl_rujuk WHERE tgl_periksa LIKE '$tahun-$bulan-$hari%'") or die (mysqli_error($conn));
              $datakode = mysqli_fetch_array($carikode);
              if($datakode && $datakode[0] != null) {
                  $nilaikode = substr($datakode[0], 4, 3);
                  $kode = (int) $nilaikode;
                  $kode = $kode + 1;
                  $no_surat = "RJK/".str_pad($kode, 3, "0", STR_PAD_LEFT)."/".$hari."/".$bulan."/".$tahun;
              } else {
                  $no_surat = "RJK/001/".$hari."/".$bulan."/".$tahun;
              }
            ?>
            <input name="tgl_periksa" id="tgl_periksa" type="hidden" value="<?php echo $tgl_periksa; ?>">
            <input name="no_surat"    id="no_surat"    type="hidden" value="<?php echo $no_surat; ?>">
            <input name="no_daftar"   id="no_daftar"   type="hidden">
            <input name="sip"         id="sip"         type="hidden">
            <input name="nik"         id="nik"         type="hidden" value="0">
            <input name="agama"       id="agama"       type="hidden" value="-">

            <!-- Surat Info Bar -->
            <div class="ruj-surat-info">
                <div>
                    <div class="ruj-info-label">No. Surat</div>
                    <div class="ruj-info-val"><?php echo $no_surat; ?></div>
                </div>
                <div class="text-right">
                    <div class="ruj-info-label">Tanggal Terbit</div>
                    <div class="ruj-info-val"><?php echo date('d/M/Y'); ?></div>
                </div>
            </div>

            <!-- ---- INFORMASI PASIEN ---- -->
            <div class="ruj-section-heading">Informasi Pasien</div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nama Pasien</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="nama_pas" id="nama_pas" placeholder="Ketik nama atau cari..." readonly data-toggle="modal" data-target="#modal_pasien" style="cursor: pointer; background-color: #ffffff !important;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_pasien" style="background:#3b82f6; border-color:#3b82f6; color:#fff;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control ruj-readonly" name="nomor_rm" id="nomor_rm" placeholder="Terisi otomatis" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" class="form-control ruj-readonly" name="tpt_lahir" id="tpt_lahir" placeholder="Terisi otomatis" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Tgl Lahir</label>
                    <input type="date" class="form-control ruj-readonly" name="lhr_pas" id="lhr_pas" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control ruj-readonly" name="jk_pas" id="jk_pas" placeholder="Terisi otomatis" readonly>
                </div>
            </div>

            <input type="hidden" name="alm_pas"   id="alm_pas">
            <input type="hidden" name="pekerjaan" id="pekerjaan">

            <hr class="ruj-divider">

            <!-- ---- DETAIL RUJUKAN ---- -->
            <div class="ruj-section-heading">Detail Surat Rujukan</div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Dokter Pemeriksa</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="nm_dokter" id="nm_dokter" placeholder="Ketik dokter atau cari..." readonly data-toggle="modal" data-target="#modal_datadokter" style="cursor: pointer; background-color: #ffffff !important;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_datadokter" style="background:#3b82f6; border-color:#3b82f6; color:#fff;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>Diagnosa</label>
                    <input type="text" class="form-control" name="diagnosa" id="diagnosa" placeholder="Isi diagnosa...">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Rujuk ke Rumah Sakit</label>
                    <input type="text" class="form-control" name="rs_tujuan" id="rs_tujuan" placeholder="Contoh: RSUD Kota...">
                </div>
                <div class="col-md-6 form-group">
                    <label>Dokter / Poliklinik Tujuan</label>
                    <input type="text" class="form-control" name="dr_tujuan" id="dr_tujuan" placeholder="Contoh: Poli Penyakit Dalam">
                </div>
            </div>

            <hr class="ruj-divider">

            <!-- ---- TANDA VITAL ---- -->
            <div class="ruj-section-heading">Tanda-Tanda Vital</div>

            <div class="row">
                <div class="col form-group"><label>BB (Kg)</label><input type="number" class="form-control" name="berat_badan" id="berat_badan" placeholder="0"></div>
                <div class="col form-group"><label>TB (Cm)</label><input type="number" class="form-control" name="tinggi_badan" id="tinggi_badan" placeholder="0"></div>
                <div class="col form-group"><label>Suhu (C)</label><input type="number" class="form-control" name="temp" id="temp" placeholder="0"></div>
                <div class="col form-group"><label>Tensi</label><input type="text" class="form-control" name="tekanan_darah" id="tekanan_darah" placeholder="mmHg"></div>
                <div class="col form-group"><label>Nadi</label><input type="number" class="form-control" name="nadi" id="nadi" placeholder="/mnt"></div>
                <div class="col form-group"><label>Nafas</label><input type="number" class="form-control" name="nafas" id="nafas" placeholder="/mnt"></div>
                <div class="col form-group"><label>SpO2 (%)</label><input type="number" class="form-control" name="saturasi" id="saturasi" placeholder="%"></div>
            </div>

            <div class="row">
                <div class="col-md-3 form-group">
                    <label>GCS</label>
                    <input type="text" class="form-control" name="gcs" id="gcs" placeholder="E4V5M6">
                </div>
                <div class="col-md-4 form-group">
                    <label>Kesadaran</label>
                    <select name="kesadaran" id="kesadaran" class="form-control">
                        <option value="Compos Mentis">Compos Mentis</option>
                        <option value="Somnolence">Somnolence</option>
                        <option value="Sopor">Sopor</option>
                        <option value="Coma">Coma</option>
                    </select>
                </div>
            </div>

            <hr class="ruj-divider">

            <!-- ---- SOAP ---- -->
            <div class="ruj-section-heading">Pemeriksaan (SOAP)</div>

            <div class="row">
                <div class="col-md-3 form-group"><label>Subjektive (S)</label><textarea name="subjektive" id="subjektive" class="form-control" rows="2" placeholder="Keluhan pasien..."></textarea></div>
                <div class="col-md-3 form-group"><label>Objektive (O)</label><textarea name="objektive" id="objektive" class="form-control" rows="2" placeholder="Hasil pemeriksaan..."></textarea></div>
                <div class="col-md-3 form-group"><label>Assesment (A)</label><textarea name="assesment" id="assesment" class="form-control" rows="2" placeholder="Penilaian klinis..."></textarea></div>
                <div class="col-md-3 form-group"><label>Plan (P)</label><textarea name="plan" id="plan" class="form-control" rows="2" placeholder="Rencana tindakan..."></textarea></div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group"><label>Tindakan</label><textarea name="tindakan" id="tindakan" class="form-control" rows="1" placeholder="Tindakan yang dilakukan..."></textarea></div>
                <div class="col-md-4 form-group"><label>Terapi / Obat</label><textarea name="obat" id="obat" class="form-control" rows="1" placeholder="Daftar obat..."></textarea></div>
                <div class="col-md-4 form-group"><label>Laboratorium</label><textarea name="laborat" id="laborat" class="form-control" rows="1" placeholder="Hasil lab..."></textarea></div>
            </div>

            <!-- Footer Buttons -->
            <div class="d-flex justify-content-end" style="border-top:1px solid #e2e8f0; padding-top:14px; margin-top:4px;">
                <button type="button" class="ruj-btn-batal" data-dismiss="modal">Batal</button>
                <button type="submit" class="ruj-btn-simpan">
                    <i class="fas fa-save"></i> Simpan Rujukan
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===================== Modal Edit Rujukan ===================== -->
<div class="modal fade" id="modal_edit_rujukan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-bottom: 8px !important;">
        <h5 class="modal-title" style="font-weight:700;color:#111827;font-size:18px;">
            Edit Surat Rujukan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size:20px;font-weight:400;opacity:0.45; line-height:1;">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="edit_rujukan" autocomplete="off">
            <input name="no_surat"    id="edit_no_surat"    type="hidden">
            <input name="tgl_periksa" id="edit_tgl_periksa" type="hidden">
            <input name="sip"         id="edit_sip"         type="hidden">

            <!-- Surat Info Bar -->
            <div class="ruj-surat-info">
                <div>
                    <div class="ruj-info-label">No. Surat</div>
                    <div class="ruj-info-val" id="display_edit_no_surat">RJK/...</div>
                </div>
            </div>

            <!-- ---- INFORMASI PASIEN ---- -->
            <div class="ruj-section-heading">Informasi Pasien</div>

            <div class="row">
                <div class="col-md-7 form-group">
                    <label>Nama Pasien</label>
                    <input type="text" class="form-control ruj-readonly" name="nama_pas" id="edit_nama_pas" readonly>
                </div>
                <div class="col-md-5 form-group">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control ruj-readonly" name="nomor_rm" id="edit_nomor_rm" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" class="form-control ruj-readonly" name="tpt_lahir" id="edit_tpt_lahir" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Tgl Lahir</label>
                    <input type="date" class="form-control ruj-readonly" name="lhr_pas" id="edit_lhr_pas" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control ruj-readonly" name="jk_pas" id="edit_jk_pas" readonly>
                </div>
            </div>

            <input type="hidden" name="alm_pas"   id="edit_alm_pas">
            <input type="hidden" name="pekerjaan" id="edit_pekerjaan">

            <hr class="ruj-divider">

            <!-- ---- DETAIL RUJUKAN ---- -->
            <div class="ruj-section-heading">Detail Surat Rujukan</div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Dokter Pemeriksa</label>
                    <input type="text" class="form-control ruj-readonly" name="nm_dokter" id="edit_nm_dokter" readonly>
                </div>
                <div class="col-md-6 form-group">
                    <label>Diagnosa</label>
                    <input type="text" class="form-control" name="diagnosa" id="edit_diagnosa">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Rujuk ke Rumah Sakit</label>
                    <input type="text" class="form-control" name="rs_tujuan" id="edit_rs_tujuan">
                </div>
                <div class="col-md-6 form-group">
                    <label>Dokter / Poliklinik Tujuan</label>
                    <input type="text" class="form-control" name="dr_tujuan" id="edit_dr_tujuan">
                </div>
            </div>

            <hr class="ruj-divider">

            <!-- ---- TANDA VITAL ---- -->
            <div class="ruj-section-heading">Tanda-Tanda Vital</div>

            <div class="row">
                <div class="col form-group"><label>BB (Kg)</label><input type="number" class="form-control" name="berat_badan" id="edit_berat_badan"></div>
                <div class="col form-group"><label>TB (Cm)</label><input type="number" class="form-control" name="tinggi_badan" id="edit_tinggi_badan"></div>
                <div class="col form-group"><label>Suhu (C)</label><input type="number" class="form-control" name="temp" id="edit_temp"></div>
                <div class="col form-group"><label>Tensi</label><input type="text" class="form-control" name="tekanan_darah" id="edit_tekanan_darah"></div>
                <div class="col form-group"><label>Nadi</label><input type="number" class="form-control" name="nadi" id="edit_nadi"></div>
                <div class="col form-group"><label>Nafas</label><input type="number" class="form-control" name="nafas" id="edit_nafas"></div>
                <div class="col form-group"><label>SpO2 (%)</label><input type="number" class="form-control" name="saturasi" id="edit_saturasi"></div>
            </div>

            <div class="row">
                <div class="col-md-3 form-group">
                    <label>GCS</label>
                    <input type="text" class="form-control" name="gcs" id="edit_gcs">
                </div>
                <div class="col-md-4 form-group">
                    <label>Kesadaran</label>
                    <select name="kesadaran" id="edit_kesadaran" class="form-control">
                        <option value="Compos Mentis">Compos Mentis</option>
                        <option value="Somnolence">Somnolence</option>
                        <option value="Sopor">Sopor</option>
                        <option value="Coma">Coma</option>
                    </select>
                </div>
            </div>

            <hr class="ruj-divider">

            <!-- ---- SOAP ---- -->
            <div class="ruj-section-heading">Pemeriksaan (SOAP)</div>

            <div class="row">
                <div class="col-md-3 form-group"><label>Subjektive (S)</label><textarea name="subjektive" id="edit_subjektive" class="form-control" rows="2"></textarea></div>
                <div class="col-md-3 form-group"><label>Objektive (O)</label><textarea name="objektive" id="edit_objektive" class="form-control" rows="2"></textarea></div>
                <div class="col-md-3 form-group"><label>Assesment (A)</label><textarea name="assesment" id="edit_assesment" class="form-control" rows="2"></textarea></div>
                <div class="col-md-3 form-group"><label>Plan (P)</label><textarea name="plan" id="edit_plan" class="form-control" rows="2"></textarea></div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group"><label>Tindakan</label><textarea name="tindakan" id="edit_tindakan" class="form-control" rows="1"></textarea></div>
                <div class="col-md-4 form-group"><label>Terapi / Obat</label><textarea name="obat" id="edit_obat" class="form-control" rows="1"></textarea></div>
                <div class="col-md-4 form-group"><label>Laboratorium</label><textarea name="laborat" id="edit_laborat" class="form-control" rows="1"></textarea></div>
            </div>

            <!-- Footer Buttons -->
            <div class="d-flex justify-content-end" style="border-top:1px solid #e2e8f0; padding-top:14px; margin-top:4px;">
                <button type="button" class="ruj-btn-batal" data-dismiss="modal">Batal</button>
                <button type="submit" class="ruj-btn-simpan">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===================== Sub-Modal: Cari Pasien ===================== -->
<div class="modal fade" id="modal_pasien" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content search-modal-content">
	    	<div class="modal-header search-modal-header">
		        <h5 class="modal-title search-modal-title">Cari Data Pasien Periksa Untuk Surat Rujukan</h5>
		        <button type="button" class="close search-modal-close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
	    	</div>
	    	<div class="modal-body p-0">
                <div class="search-input-wrapper">
                    <input type="text" class="form-control search-input-rounded" id="search_rujukan" placeholder="Cari Nama, NIK, No. RM Pasien">
                    <i class="fas fa-search search-icon-right"></i>
                    <i class="fas fa-times search-clear-right" onclick="document.getElementById('search_rujukan').value=''; $(this).hide(); document.getElementById('search_rujukan').focus();"></i>
                </div>
                <div class="search-result-container" id="result_rujukan">
                </div>
    		</div>
		</div>
	</div>
</div>

<!-- ===================== Sub-Modal: Pilih Dokter ===================== -->
<div class="modal fade" id="modal_datadokter" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content search-modal-content">
	    	<div class="modal-header search-modal-header">
		        <h5 class="modal-title search-modal-title">Cari Data Dokter</h5>
		        <button type="button" class="close search-modal-close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
	    	</div>
	    	<div class="modal-body p-0">
                <div class="search-input-wrapper">
                    <input type="text" class="form-control search-input-rounded" id="cari_dokter" placeholder="Cari Nama Dokter / Spesialis">
                    <i class="fas fa-search search-icon-right"></i>
                    <i class="fas fa-times search-clear-right" onclick="document.getElementById('cari_dokter').value=''; $(this).hide(); document.getElementById('cari_dokter').focus();"></i>
                </div>
                <div class="search-result-container" id="hasil_dokter">
                </div>
    		</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {

    // ---- z-index fix for nested modals ----
    $(document).on('show.bs.modal', '.modal', function (event) {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    });


    // ---- Simpan Rujukan Baru ----
    $("#tambah_rujukan").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST", url: "ajax/simpan_rujukan.php", data: $(this).serialize(),
            success: function(response) {
                if(response.trim() === "berhasil") {
                    $("#modal_tambah_rujukan").modal('hide');
                    flashSnackbar("Data Berhasil Disimpan", "success");
                    setTimeout(function() { location.reload(); }, 1000);
                } else { flashSnackbar("Gagal: " + response, "error"); }
            }
        });
    });

    // ---- Simpan Edit Rujukan ----
    $("#edit_rujukan").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST", url: "ajax/edit_rujukan.php", data: $(this).serialize(),
            success: function(response) {
                if(response.trim() === "berhasil") {
                    $("#modal_edit_rujukan").modal('hide');
                    flashSnackbar("Data Berhasil Diubah", "success");
                    setTimeout(function() { location.reload(); }, 1000);
                } else { flashSnackbar("Gagal: " + response, "error"); }
            }
        });
    });

    // ---- Pencarian Pasien untuk Rujukan ----
    $("#search_rujukan").keyup(function(e){
        var q = $(this).val();
        if(q !== ""){
            $(this).siblings('.search-clear-right').show();
            $("#result_rujukan").html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin" style="color:#0ea5e9; font-size:24px;"></i><br><span style="font-size:13px; color:#64748b; margin-top:8px; display:inline-block;">Mencari...</span></div>');
            $.ajax({
                type: "post",
                url: "ajax/search_ijinperiksa.php",
                data: "nama_pas=" + q + "&nomor_rm=" + q,
                success: function(data){
                    $("#result_rujukan").html(data);
                }
            });
        } else {
            $(this).siblings('.search-clear-right').hide();
            $("#result_rujukan").html('');
        }
    });

    // ---- Pencarian Dokter ----
    $("#cari_dokter").keyup(function(e){
        var search = $(this).val();
        if(search !== "") {
            $(this).siblings('.search-clear-right').show();
            $("#hasil_dokter").html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin" style="color:#0ea5e9; font-size:24px;"></i><br><span style="font-size:13px; color:#64748b; margin-top:8px; display:inline-block;">Mencari...</span></div>');
            $.ajax({
                type: "POST",
                url: "ajax/cari_dokter.php",
                data: "keyword=" + search,
                success: function(res) {
                    $("#hasil_dokter").html(res);
                }
            });
        } else {
            $(this).siblings('.search-clear-right').hide();
            $("#hasil_dokter").html('');
        }
    });

    // ---- Pilih Pasien dari sub-modal ----
    $("#modal_pasien").on('click', "button[name='tombol_pilihpasien']", function() {
        $("#nama_pas").val($(this).attr('data-nam'));
        $("#nomor_rm").val($(this).attr('data-norm'));
        $("#tpt_lahir").val($(this).attr('data-tpt_lahir'));
        $("#lhr_pas").val($(this).attr('data-lhr_pas'));
        $("#jk_pas").val($(this).attr('data-jk_pas'));
        $("#alm_pas").val($(this).attr('data-alm'));
        $("#pekerjaan").val($(this).attr('data-pekerjaan'));
        
        // Rujukan fields from previous history
        if($(this).data('tgl')) $("#tgl_periksa").val($(this).data('tgl'));
        if($(this).data('bb')) $("#berat_badan").val($(this).data('bb'));
        if($(this).data('tb')) $("#tinggi_badan").val($(this).data('tb'));
        if($(this).data('td')) $("#tekanan_darah").val($(this).data('td'));
        if($(this).data('suhu')) $("#temp").val($(this).data('suhu'));
        if($(this).data('nadi')) $("#nadi").val($(this).data('nadi'));
    });

    // ---- Pilih Dokter dari sub-modal ----
    $("#modal_datadokter").on('click', "button[name='tombol_pilihdokter']", function() {
        $("#nm_dokter").val($(this).attr('data-nama'));
        $("#sip").val($(this).attr('data-sip'));
    });

});
</script>
