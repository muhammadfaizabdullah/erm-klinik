
<style>
    .form-group label { font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px; }
    .form-control { border: 1px solid #e5e7eb; box-shadow: none; font-size: 13px; }
    .input-group-append .btn { border: 1px solid #e5e7eb; box-shadow: none; background: #f8fafc; color: #64748b; }
    .input-group-append .btn:hover { background: #f1f5f9; color: #0f172a; }
</style>


<!-- Modal Tambah Surat -->
<div class="modal fade" id="modal_tambah_surat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 680px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 18px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" style="font-weight: 700; color: #0f172a; font-size: 18px;">Form Surat Izin Sakit</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form method="post" id="ijin_mandiri" autocomplete="on">
            <?php 
                $tgl_periksa = gmdate("Y-m-d", time() + 60 * 60 * 7);
                $hari= substr($tgl_periksa, 8, 2);
                $bulan = substr($tgl_periksa, 5, 2);
                $tahun = substr($tgl_periksa, 0, 4);
                $tgl = $tahun;
                $carikode = mysqli_query($conn, "SELECT MAX(no_surat) FROM tbl_suratijin WHERE tgl_periksa = '$tgl_periksa'") or die (mysql_error());
                $datakode = mysqli_fetch_array($carikode);
                if($datakode && $datakode[0] != null) {
                    $nilaikode = substr($datakode[0], 5);
                    $kode = (int) $nilaikode;
                    $kode = $kode + 1;
                    $no_surat = "SKD/".str_pad($kode, 3, "0", STR_PAD_LEFT)."/".$hari."/".$bulan."/".$tgl;
                } else {
                    $no_surat = "SKD/001/".$hari."/".$bulan."/".$tgl;
                }
            ?>
            <input name="tgl_periksa" id="tgl_periksa" type="hidden" value="<?php echo $tgl_periksa; ?>">
            <input name="no_surat" id="no_surat" type="hidden" value="<?php echo $no_surat; ?>">

            <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px dashed #e2e8f0;">
                <div>
                    <span style="font-size: 12px; color: #64748b;">No. Surat</span><br>
                    <strong style="font-size: 15px; color: #0f172a;"><?php echo $no_surat; ?></strong>
                </div>
                <div class="text-right">
                    <span style="font-size: 12px; color: #64748b;">Tanggal Terbit</span><br>
                    <strong style="font-size: 14px; color: #0f172a;"><?php echo tgl_indo(date('Y-m-d')); ?></strong>
                </div>
            </div>

            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 10px;">Informasi Pasien</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Nama Pasien</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nama_pas" id="nama_pas" placeholder="Cari pasien..." readonly data-toggle="modal" data-target="#modal_pasien" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_pasien" id="lihat_data_pasien" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_rm" id="nomor_rm" placeholder="Terisi otomatis" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Alamat</label>
                    <input type="text" class="form-control form-control-sm" name="alm_pas" id="alm_pas" placeholder="Terisi otomatis" readonly>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Pekerjaan</label>
                    <select name="pekerjaan" id="pekerjaan" class="form-control form-control-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Belum/Tidak Bekerja">Belum/Tidak Bekerja</option>
                        <option value="Mengurus Rumah Tangga">Mengurus Rumah Tangga</option>
                        <option value="Wiraswasta">Wiraswasta</option>
                        <option value="Karyawan BUMD">Karyawan BUMD</option>
                        <option value="Karyawan BUMN">Karyawan BUMN</option>
                        <option value="Karyawan Swasta">Karyawan Swasta</option>
                        <option value="Petani/Pekebun">Petani/Pekebun</option>
                        <option value="Nelayan">Nelayan</option>
                        <option value="PNS">PNS</option>
                        <option value="Pensiunan">Pensiunan</option>
                        <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                        <option value="TNI">TNI</option>
                        <option value="POLRI">POLRI</option>
                        <option value="Guru">Guru</option>
                        <option value="Perawat">Perawat</option>
                        <option value="Bidan">Bidan</option>
                        <option value="Dokter">Dokter</option>
                        <option value="Nakes Lain">Nakes Lain</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 form-group mb-2">
                    <label>Tempat Lahir</label>
                    <input type="text" class="form-control form-control-sm" name="tpt_lahir" id="tpt_lahir" placeholder="Tempat Lahir" readonly>
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Tgl Lahir</label>
                    <input type="date" class="form-control form-control-sm" name="lhr_pas" id="lhr_pas" readonly>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control form-control-sm" name="jk_pas" id="jk_pas" placeholder="Terisi otomatis" readonly>
                </div>
            </div>

            <hr style="margin: 24px 0; border-color: #f1f5f9;">
            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 10px;">Detail Surat Izin</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Dokter Pemeriksa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nm_dokter" id="nm_dokter" placeholder="Pilih dokter..." readonly data-toggle="modal" data-target="#modal_datadokter" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_datadokter" id="lihat_data_dokter" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Diagnosa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="diagnosa" id="diagnosa" placeholder="Cari diagnosa..." readonly data-toggle="modal" data-target="#modal_diagnosa" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_diagnosa" id="lihat_data_diagnosa" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group mb-2">
                    <label>Lama Istirahat (Hari)</label>
                    <input type="number" class="form-control form-control-sm" name="istirahat" id="istirahat" placeholder="0">
                </div>
                <div class="col-md-4 form-group mb-2">
                    <label>Mulai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="mulai_tanggal" id="mulai_tanggal">
                </div>
                <div class="col-md-4 form-group mb-2">
                    <label>Sampai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="akhir_tanggal" id="akhir_tanggal">
                </div>
            </div>

            <div class="row" style="display: none;">
                <input type="text" name="nm_dokter2" id="nm_dokter2">
                <input type="text" name="sip" id="sip">
            </div>

            <div class="mt-4 text-right">
                <button type="submit" class="btn btn-primary-custom" id="btn_simpan" style="background: #007bff; border: 1px solid #007bff; color: #fff; font-weight: 500; font-size: 13px; padding: 8px 24px; border-radius: 6px;">
                    <i class="fas fa-save mr-1"></i> Simpan Surat
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal Edit Surat -->
<div class="modal fade" id="modal_edit_surat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 680px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 18px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" style="font-weight: 700; color: #0f172a; font-size: 18px;">Edit Surat Izin Sakit</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form method="post" id="form_edit_surat" autocomplete="on">
            <input name="tgl_periksa" id="edit_tgl_periksa" type="hidden" value="">
            <input name="no_surat" id="edit_no_surat" type="hidden" value="">
            <input type="hidden" name="id" id="id" value="">

            <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px dashed #e2e8f0;">
                <div>
                    <span style="font-size: 12px; color: #64748b;">No. Surat</span><br>
                    <strong style="font-size: 15px; color: #0f172a;"></strong>
                </div>
                <div class="text-right">
                    <span style="font-size: 12px; color: #64748b;">Tanggal Terbit</span><br>
                    <strong style="font-size: 14px; color: #0f172a;"><?php echo tgl_indo(date('Y-m-d')); ?></strong>
                </div>
            </div>

            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 10px;">Informasi Pasien</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Nama Pasien</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nama_pas" id="edit_nama_pas" value="" readonly>
                        <!-- No search button needed for edit usually, but keeping layout consistent if needed. 
                             Wait, the original edit_suratijin.php didn't have search button for patient? 
                             Let me just put the input -->
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_rm" id="edit_nomor_rm" value="" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Alamat</label>
                    <input type="text" class="form-control form-control-sm" name="alm_pas" id="edit_alm_pas" value="" readonly>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Pekerjaan</label>
                    <select name="pekerjaan" id="edit_pekerjaan" class="form-control form-control-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Belum/Tidak Bekerja" >Belum/Tidak Bekerja</option>
                        <option value="Mengurus Rumah Tangga" >Mengurus Rumah Tangga</option>
                        <option value="Wiraswasta" >Wiraswasta</option>
                        <option value="Karyawan BUMD" >Karyawan BUMD</option>
                        <option value="Karyawan BUMN" >Karyawan BUMN</option>
                        <option value="Karyawan Swasta" >Karyawan Swasta</option>
                        <option value="Petani/Pekebun" >Petani/Pekebun</option>
                        <option value="Nelayan" >Nelayan</option>
                        <option value="PNS" >PNS</option>
                        <option value="Pensiunan" >Pensiunan</option>
                        <option value="Pelajar/Mahasiswa" >Pelajar/Mahasiswa</option>
                        <option value="TNI" >TNI</option>
                        <option value="POLRI" >POLRI</option>
                        <option value="Guru" >Guru</option>
                        <option value="Perawat" >Perawat</option>
                        <option value="Bidan" >Bidan</option>
                        <option value="Dokter" >Dokter</option>
                        <option value="Nakes Lain" >Nakes Lain</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 form-group mb-2">
                    <label>Tempat Lahir</label>
                    <input type="text" class="form-control form-control-sm" name="tpt_lahir" id="edit_tpt_lahir" value="">
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Tgl Lahir</label>
                    <input type="date" class="form-control form-control-sm" name="lhr_pas" id="edit_lhr_pas" value="">
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control form-control-sm" name="jk_pas" id="edit_jk_pas" value="">
                </div>
            </div>

            <hr style="margin: 24px 0; border-color: #f1f5f9;">
            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 10px;">Detail Surat Izin</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Dokter Pemeriksa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nm_dokter" id="edit_nm_dokter" value="" readonly data-toggle="modal" data-target="#modal_datadokter" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_datadokter" id="lihat_data_dokter" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Diagnosa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="diagnosa" id="edit_diagnosa" value="" readonly data-toggle="modal" data-target="#modal_diagnosa" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_diagnosa" id="lihat_data_diagnosa" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group mb-2">
                    <label>Lama Istirahat (Hari)</label>
                    <input type="number" class="form-control form-control-sm" name="istirahat" id="edit_istirahat" value="">
                </div>
                <div class="col-md-4 form-group mb-2">
                    <label>Mulai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="mulai_tanggal" id="edit_mulai_tanggal" value="">
                </div>
                <div class="col-md-4 form-group mb-2">
                    <label>Sampai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="akhir_tanggal" id="edit_akhir_tanggal" value="">
                </div>
            </div>

            <div class="row" style="display: none;">
                <input type="text" name="nm_dokter2" id="edit_nm_dokter2">
                <input type="text" name="sip" id="edit_sip">
            </div>

            <div class="mt-4 text-right">
                <button type="submit" class="btn btn-primary-custom" id="btn_simpan" style="background: #007bff; border: 1px solid #007bff; color: #fff; font-weight: 500; font-size: 13px; padding: 8px 24px; border-radius: 6px;">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Cari data Pasien -->
<div class="modal fade" id="modal_pasien" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content search-modal-content">
	    	<div class="modal-header search-modal-header">
		        <h5 class="modal-title search-modal-title">Cari Data Pasien lama</h5>
		        <button type="button" class="close search-modal-close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
	    	</div>
	    	<div class="modal-body p-0">
                <div class="search-input-wrapper">
                    <input type="text" class="form-control search-input-rounded" id="search" placeholder="Cari Nama, NIK, No. RM Pasien">
                    <i class="fas fa-search search-icon-right"></i>
                    <i class="fas fa-times search-clear-right" onclick="document.getElementById('search').value=''; $(this).hide(); document.getElementById('search').focus();"></i>
                </div>
                <div class="search-result-container" id="result">
                </div>
    		</div>
		</div>
	</div>
</div>
<!-- Modal cari diagnosa -->
<div class="modal fade" id="modal_diagnosa" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content search-modal-content">
	    	<div class="modal-header search-modal-header">
		        <h5 class="modal-title search-modal-title">Cari Data Diagnosa</h5>
		        <button type="button" class="close search-modal-close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
	    	</div>
	    	<div class="modal-body p-0">
                <div class="search-input-wrapper">
                    <input type="text" class="form-control search-input-rounded" id="cari_diagnosa" placeholder="Cari Nama Diagnosa / Code (Tekan Enter)">
                    <i class="fas fa-search search-icon-right"></i>
                    <i class="fas fa-times search-clear-right" onclick="document.getElementById('cari_diagnosa').value=''; $(this).hide(); document.getElementById('cari_diagnosa').focus();"></i>
                </div>
                <div class="search-result-container" id="hasil">
                </div>
    		</div>
		</div>
	</div>
</div>
<!-- Modal data dokter -->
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
    // Enable z-index fix for nested modals
    $('.modal').on('show.bs.modal', function (event) {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    });

    // Populate Edit Modal
    window.openEditModal = function(id) {
        $.ajax({
            type: "POST",
            url: "ajax/get_suratijin.php",
            data: "id=" + id,
            dataType: "json",
            success: function(res) {
                if(res.status == "success") {
                    var data = res.data;
                    $("#edit_no_surat").val(data.no_surat);
                    $("#edit_tgl_periksa").val(data.tgl_periksa);
                    $("#edit_nama_pas").val(data.nama_pas);
                    $("#edit_nomor_rm").val(data.nomor_rm);
                    $("#edit_alm_pas").val(data.alm_pas);
                    $("#edit_pekerjaan").val(data.pekerjaan);
                    $("#edit_tpt_lahir").val(data.tpt_lahir);
                    $("#edit_lhr_pas").val(data.lhr_pas);
                    $("#edit_jk_pas").val(data.jk_pas);
                    $("#edit_nm_dokter").val(data.nm_dokter);
                    $("#edit_diagnosa").val(data.diagnosa);
                    $("#edit_istirahat").val(data.istirahat);
                    $("#edit_mulai_tanggal").val(data.mulai_tanggal);
                    $("#edit_akhir_tanggal").val(data.akhir_tanggal);
                    $("#edit_nm_dokter2").val(data.nm_dokter2);
                    $("#edit_sip").val(data.sip);
                    $("#id").val(id); // Set the hidden ID field for edit
                    
                    $("#modal_edit_surat").modal('show');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    };

    // Edit Save
    $("#form_edit_surat").on("submit", function(event){
        event.preventDefault();
        var dataForm = $(this).serialize();
        
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Akan menyimpan perubahan surat ijin pasien ini?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya'
        }).then((ya) => {
            if (ya.value) {
                $.ajax({
                    type: "POST",
                    url: "ajax/edit_suratijin.php",
                    data: dataForm,
                    success: function(hasil) {
                        if(hasil == "berhasil") {
                            $("#modal_edit_surat").modal('hide');
                            flashSnackbar("Surat ijin berhasil diubah", "success");
                            setTimeout(() => { location.reload(); }, 1000);
                        } else {
                            Swal.fire('Gagal', 'Data Gagal Diubah', 'error');
                        }
                    }
                });
            }
        });
    });
    
    // Tambah Save
    $("#ijin_mandiri").on("submit", function(event){
        event.preventDefault();
        var dataForm = $(this).serialize();
        
        if($("#nama_pas").val() == "") {
            $("#nama_pas").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong isi nama pasien terlebih dahulu', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Akan menyimpan surat ijin pasien ini?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya'
        }).then((ya) => {
            if (ya.value) {
                $.ajax({
                    type: "POST",
                    url: "ajax/simpan_suratijin.php",
                    data: dataForm,
                    success: function(hasil) {
                        if(hasil == "berhasil") {
                            $("#modal_tambah_surat").modal('hide');
                            flashSnackbar("Surat ijin berhasil disimpan", "success");
                            setTimeout(() => { location.reload(); }, 1000);
                        } else {
                            Swal.fire('Gagal', 'Data Gagal Disimpan', 'error');
                        }
                    }
                });
            }
        });
    });


    $(document).ready(function(){    
         function search(){
           var nama_pas=$("#search").val();
           var nomor_rm=$("#search").val();
          
          if(nama_pas!=""){
            $("#result").html('<i class="fa fa-spin fa-spinner"></i>');
             $.ajax({
                type:"post",
                url:"ajax/search_ijinperiksa.php",
                data:"nama_pas="+nama_pas+"&nomor_rm="+nomor_rm,
                success:function(data){
                    $("#result").html(data);
                 }
              });
          	}                            
         }

	$("#button").click(function(){
		 search();
		});

	$('#search').keyup(function(e) {
	 if(e.keyCode == 13) {
	    search();
	  		}
	  if($(this).val() !== '') {
          $(this).siblings('.search-clear-right').show();
      } else {
          $(this).siblings('.search-clear-right').hide();
      }
		});
    });

	$("button[name='tombol_pilihpasien']").click(function() {
        var nam = $(this).data('nam');
        var norm = $(this).data('norm');
        var alm = $(this).data('alm');
        var diag = $(this).data('diag');
        var pek = $(this).data('pek');       

        $("#nama_pas").val(nam);
        $("#nomor_rm").val(norm);
        $("#alm_pas").val(alm);
        $("#diagnosa").val(diag);
        $("#pekerjaan").val(pek);
    });

    $("#nm_dokter").click(function() {
    	$("#lihat_data_dokter").click();
	});

	$("#nm_dokter").keypress(function (e) {
       var key = e.which;
        if(key == 13) {
            alert();
        }
    });

    $("#nm_dokter").keyup(function() { nm_dokter(); });
    $("#nm_dokter").change(function() { nm_dokter(); });
    $("#nm_dokter2").keyup(function() { nm_dokter2(); });
    $("#nm_dokter2").change(function() { nm_dokter2(); });
    $("#sip").keyup(function() { sip(); });
    $("#sip").change(function() { sip(); });

	$("button[name='tombol_pilihdokter']").click(function() {
    var nama = $(this).data('nama');
    var sip = $(this).data('sip');
        $("#nm_dokter").val(nama);
        $("#nm_dokter2").val(nama);
        $("#sip").val(sip);
	});

   $(document).ready(function(){    
         function search_diagnosa(){
               var diagnosa=$("#cari_diagnosa").val();
               var code=$("#cari_diagnosa").val();
              
              if(diagnosa!=""){
                $("#hasil").html('<i class="fa fa-spin fa-spinner"></i>');
                 $.ajax({
                    type:"post",
                    url:"ajax/cari_diagnosa.php",
                    data:"diagnosa="+diagnosa+"&code="+code,
                    success:function(data){
                        $("#hasil").html(data);
                     }
                  });
              }
         }

          $('#cari_diagnosa').keyup(function(e) {
             if(e.keyCode == 13) {
                search_diagnosa();
              }
              if($(this).val() !== '') {
                  $(this).siblings('.search-clear-right').show();
              } else {
                  $(this).siblings('.search-clear-right').hide();
              }
          });

         function search_dokter(){
               var dokter=$("#cari_dokter").val();
              
              if(dokter!=""){
                $("#hasil_dokter").html('<i class="fa fa-spin fa-spinner"></i>');
                 $.ajax({
                    type:"post",
                    url:"ajax/cari_dokter.php",
                    data:"dokter="+dokter,
                    success:function(data){
                        $("#hasil_dokter").html(data);
                     }
                  });
              }
         }

          $('#cari_dokter').keyup(function(e) {
             if(e.keyCode == 13) {
                search_dokter();
              }
              if($(this).val() !== '') {
                  $(this).siblings('.search-clear-right').show();
              } else {
                  $(this).siblings('.search-clear-right').hide();
              }
          });
          
          $('#search').keyup(function(e) {
              if($(this).val() !== '') {
                  $(this).siblings('.search-clear-right').show();
              } else {
                  $(this).siblings('.search-clear-right').hide();
              }
          });
    });

    
});
</script>
