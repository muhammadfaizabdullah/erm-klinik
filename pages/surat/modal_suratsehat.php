<style>.form-group label { font-size: 12px; font-weight: 500; margin-bottom: 6px; } .form-control { border: 1px solid #e5e7eb; box-shadow: none; font-size: 13px; } .form-group { margin-bottom: 10px; }</style>

<!-- Modal Tambah Surat Sehat -->
<div class="modal fade" id="modal_tambah_sehat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 680px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 18px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" style="font-weight: 700; color: #0f172a; font-size: 18px;">Form Surat Keterangan Sehat</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form method="post" id="simpan_suketsehat" autocomplete="off">
							<?php 
					          $tgl_periksa = gmdate("Y-m-d", time() + 60 * 60 * 7);
					          $hari= substr($tgl_periksa, 8, 2);
					          $bulan = substr($tgl_periksa, 5, 2);
					          $tahun = substr($tgl_periksa, 0, 4);
					          $tgl = $tahun;
					          $carikode = mysqli_query($conn, "SELECT MAX(no_surat) FROM tbl_suratsehat WHERE tgl_periksa = '$tgl_periksa'") or die (mysql_error());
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
            <input name="no_daftar" id="no_daftar" type="hidden" value="<?php echo @$no_daftar; ?>">
            <input name="sip" id="sip" type="hidden">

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

            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Nama Pasien</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nama_pas" id="nama_pas" placeholder="Cari pasien..." readonly data-toggle="modal" data-target="#modal_pasien" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_pasien" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Dokter Pemeriksa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nm_dokter" id="nm_dokter" placeholder="Pilih dokter..." readonly data-toggle="modal" data-target="#modal_datadokter" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_datadokter" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Alamat</label>
                    <input type="text" class="form-control form-control-sm" name="alm_pas" id="alm_pas" placeholder="Terisi otomatis" readonly>
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_rm" id="nomor_rm" placeholder="Otomatis" readonly>
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control form-control-sm" name="jk_pas" id="jk_pas" placeholder="Otomatis" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Tempat / Tgl Lahir</label>
                    <div class="d-flex" style="gap: 8px;">
                        <input type="text" class="form-control form-control-sm" name="tpt_lahir" id="tpt_lahir" placeholder="Tempat" style="flex: 1;" readonly>
                        <input type="date" class="form-control form-control-sm" name="lhr_pas" id="lhr_pas" style="flex: 1;" readonly>
                    </div>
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
            <hr class="mt-2 mb-2">
            <h6 style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px;">Tanda-Tanda Vital & Hasil</h6>
            <div class="row">
                <div class="col-md form-group mb-2">
                      <label>BB (Kg)</label>
                    <input type="number" class="form-control form-control-sm" name="berat_badan" id="berat_badan">
                </div>
                <div class="col-md form-group mb-2">
                      <label>TB (Cm)</label>
                    <input type="number" class="form-control form-control-sm" name="tinggi_badan" id="tinggi_badan">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Suhu (&#176;C)</label>
                    <input type="number" class="form-control form-control-sm" name="temp" id="temp">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Tek. Darah</label>
                    <input type="text" class="form-control form-control-sm" name="tekanan_darah" id="tekanan_darah" placeholder="MmHg">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Nadi</label>
                    <input type="number" class="form-control form-control-sm" name="nadi" id="nadi" placeholder="/mnt">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3 form-group mb-3">
                    <label>Kesimpulan Sehat?</label>
                    <select name="kesimpulan" id="kesimpulan" class="form-control form-control-sm">
                        <option value="Sehat">Sehat</option>
                        <option value="Tidak Sehat">Tidak Sehat</option>
                        <option value="Buta Warna">Buta Warna</option>
                    </select>
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label>Buta Warna?</label>
                    <select name="butawarna" id="butawarna" class="form-control form-control-sm">
                        <option value="Tidak">Tidak</option>
                        <option value="Ya">Ya</option>
                    </select>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Keperluan Surat</label>
                    <input type="text" class="form-control form-control-sm" name="keperluan" id="keperluan" placeholder="Misal: Melamar Pekerjaan">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-2" style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                <button type="button" class="btn btn-light btn-sm mr-2" data-dismiss="modal" style="border-radius: 6px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" style="background: #007bff; border-radius: 6px; font-weight: 500; padding: 6px 16px;">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>

        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Surat Sehat -->
<div class="modal fade" id="modal_edit_sehat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 680px;">
    <div class="modal-content" style="border-radius: 12px; border: none; padding: 18px;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="modal-title m-0" style="font-weight: 700; color: #0f172a; font-size: 18px;">Edit Surat Keterangan Sehat</h5>
        <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; opacity: 0.6;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form method="post" id="edit_sehat" autocomplete="off">
            <input name="no_surat" id="edit_no_surat" type="hidden">
            <input name="tgl_periksa" id="edit_tgl_periksa" type="hidden">
            <input name="sip" id="edit_sip" type="hidden">
            <input name="nm_dokter" id="edit_nm_dokter" type="hidden">
            
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px dashed #e2e8f0;">
                <div>
                    <span style="font-size: 12px; color: #64748b;">No. Surat</span><br>
                    <strong style="font-size: 15px; color: #0f172a;" id="display_edit_no_surat">SKD/...</strong>
                </div>
                <div class="text-right">
                    <span style="font-size: 12px; color: #64748b;">Tanggal Terbit</span><br>
                    <strong style="font-size: 14px; color: #0f172a;" id="display_edit_tgl">...</strong>
                </div>
            </div>

            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 10px;">Informasi Pasien</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Nama Pasien</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nama_pas" id="edit_nama_pas" readonly data-toggle="modal" data-target="#modal_pasien" style="background-color: #ffffff !important; cursor: pointer;">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_pasien" style="border-radius: 0 4px 4px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_rm" id="edit_nomor_rm" readonly>
                </div>
                <div class="col-md-3 form-group mb-2">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control form-control-sm" name="jk_pas" id="edit_jk_pas" readonly>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 form-group mb-2">
                    <label>Alamat</label>
                    <input type="text" class="form-control form-control-sm" name="alm_pas" id="edit_alm_pas" readonly>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group mb-2">
                    <label>Tempat / Tgl Lahir</label>
                    <div class="d-flex" style="gap: 8px;">
                        <input type="text" class="form-control form-control-sm" name="tpt_lahir" id="edit_tpt_lahir" style="flex: 1;" readonly>
                        <input type="date" class="form-control form-control-sm" name="lhr_pas" id="edit_lhr_pas" style="flex: 1;" readonly>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Pekerjaan</label>
                    <select name="pekerjaan" id="edit_pekerjaan" class="form-control form-control-sm">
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
            
            <hr class="mt-2 mb-2">
            <h6 style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px;">Tanda-Tanda Vital & Hasil</h6>
            <div class="row">
                <div class="col-md form-group mb-2">
                      <label>BB (Kg)</label>
                    <input type="number" class="form-control form-control-sm" name="berat_badan" id="edit_berat_badan">
                </div>
                <div class="col-md form-group mb-2">
                      <label>TB (Cm)</label>
                    <input type="number" class="form-control form-control-sm" name="tinggi_badan" id="edit_tinggi_badan">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Suhu (&#176;C)</label>
                    <input type="number" class="form-control form-control-sm" name="temp" id="edit_temp">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Tek. Darah</label>
                    <input type="text" class="form-control form-control-sm" name="tekanan_darah" id="edit_tekanan_darah" placeholder="MmHg">
                </div>
                <div class="col-md form-group mb-2">
                      <label>Nadi</label>
                    <input type="number" class="form-control form-control-sm" name="nadi" id="edit_nadi" placeholder="/mnt">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3 form-group mb-3">
                    <label>Kesimpulan Sehat?</label>
                    <select name="kesimpulan" id="edit_kesimpulan" class="form-control form-control-sm">
                        <option value="Sehat">Sehat</option>
                        <option value="Tidak Sehat">Tidak Sehat</option>
                        <option value="Buta Warna">Buta Warna</option>
                    </select>
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label>Buta Warna?</label>
                    <select name="butawarna" id="edit_butawarna" class="form-control form-control-sm">
                        <option value="Tidak">Tidak</option>
                        <option value="Ya">Ya</option>
                    </select>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Keperluan Surat</label>
                    <input type="text" class="form-control form-control-sm" name="keperluan" id="edit_keperluan">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-2" style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                <button type="button" class="btn btn-light btn-sm mr-2" data-dismiss="modal" style="border-radius: 6px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" style="background: #007bff; border-radius: 6px; font-weight: 500; padding: 6px 16px;">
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
		        <h5 class="modal-title search-modal-title">Cari Data Pasien Periksa Untuk Surat Keterangan Sehat</h5>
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
            url: "ajax/get_suratsehat.php",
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
                    $("#edit_berat_badan").val(data.berat_badan);
                    $("#edit_tinggi_badan").val(data.tinggi_badan);
                    $("#edit_temp").val(data.temp);
                    $("#edit_tekanan_darah").val(data.tekanan_darah);
                    $("#edit_nadi").val(data.nadi);
                    $("#edit_keperluan").val(data.keperluan);
                    $("#edit_kesimpulan").val(data.kesimpulan);
                    $("#edit_butawarna").val(data.butawarna);
                    $("#edit_sip").val(data.sip);
                    $("#display_edit_no_surat").text(data.no_surat);
                    $("#display_edit_tgl").text(data.tgl_periksa);
                    // Handle hidden ID if exists or fallback
                    
                    $("#modal_edit_sehat").modal('show');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    };

    // Edit Save
    $("#edit_sehat").on("submit", function(event){
        event.preventDefault();
        var dataForm = $(this).serialize();
        
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Akan menyimpan perubahan surat sehat pasien ini?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya'
        }).then((ya) => {
            if (ya.value) {
                $.ajax({
                    type: "POST",
                    url: "ajax/edit_suratsehat.php",
                    data: dataForm,
                    success: function(hasil) {
                        if(hasil == "berhasil") {
                            $("#modal_edit_sehat").modal('hide');
                            flashSnackbar("Surat sehat berhasil diubah", "success");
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
    $("#simpan_suketsehat").on("submit", function(event){
        event.preventDefault();
        var dataForm = $(this).serialize();
        
        if($("#nama_pas").val() == "") {
            $("#nama_pas").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong isi nama pasien terlebih dahulu', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Akan menyimpan surat sehat pasien ini?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya'
        }).then((ya) => {
            if (ya.value) {
                $.ajax({
                    type: "POST",
                    url: "ajax/simpan_suratsehat.php",
                    data: dataForm,
                    success: function(hasil) {
                        if(hasil == "berhasil") {
                            $("#modal_tambah_sehat").modal('hide');
                            flashSnackbar("Surat sehat berhasil disimpan", "success");
                            setTimeout(() => { location.reload(); }, 1000);
                        } else {
                            Swal.fire('Gagal', 'Data Gagal Disimpan', 'error');
                        }
                    }
                });
            }
        });
    });

    // Lookup functions
    $("#search").keyup(function(e){
        var search = $(this).val();
        if(search !== "") {
            $(this).siblings('.search-clear-right').show();
            $("#result").html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin" style="color:#0ea5e9; font-size:24px;"></i><br><span style="font-size:13px; color:#64748b; margin-top:8px; display:inline-block;">Mencari...</span></div>');
            $.ajax({
                type:"post",
                url:"ajax/search_suratsehat.php",
                data:"nama_pas="+search+"&nomor_rm="+search,
                success:function(data){
                    $("#result").html(data);
                }
            });
        } else {
            $(this).siblings('.search-clear-right').hide();
            $("#result").html('');
        }
    });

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

	$("#modal_pasien").on('click', "button[name='tombol_pilihpasien']", function() {
        $("#nama_pas").val($(this).data('nam'));
        $("#nomor_rm").val($(this).data('nom'));
        $("#tgl_periksa").val($(this).data('tgl'));
        $("#berat_badan").val($(this).data('bb'));
        $("#tinggi_badan").val($(this).data('tb'));
        $("#tekanan_darah").val($(this).data('td'));
        $("#temp").val($(this).data('suhu'));
        $("#nadi").val($(this).data('nadi'));
    });

	$("#modal_datadokter").on('click', "button[name='tombol_pilihdokter']", function() {
        $("#nm_dokter").val($(this).data('nama'));
        $("#sip").val($(this).data('sip'));
	});
});
</script>
