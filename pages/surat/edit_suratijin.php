<?php 
    $no_surat = @$_GET['id'];
 ?>

<style>
    .form-group label { font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 6px; }
    .form-control { border: 1px solid #e5e7eb; box-shadow: none; font-size: 13px; }
    .input-group-append .btn { border: 1px solid #e5e7eb; box-shadow: none; background: #f8fafc; color: #64748b; }
    .input-group-append .btn:hover { background: #f1f5f9; color: #0f172a; }
</style>
<div class="page-content" style="padding: 0 24px 24px 24px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="page-title" style="font-size: 20px; font-weight: 700; color: #0f172a;">Edit Surat Izin Sakit</div>
        <a href="?page=suratijin" class="btn btn-secondary btn-sm" style="background: #ffffff; border: 1px solid #e2e8f0; color: #475569; font-weight: 500; border-radius: 6px; padding: 6px 12px;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="dl-card" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px;">
        <form method="post" id="edit_suratijin" autocomplete="on">
            <input name="tgl_periksa" id="tgl_periksa" type="hidden" value="<?php echo $data['tgl_periksa']; ?>">
            <input name="no_surat" id="no_surat" type="hidden" value="<?php echo $data['no_surat']; ?>">
            <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px dashed #e2e8f0;">
                <div>
                    <span style="font-size: 12px; color: #64748b;">No. Surat</span><br>
                    <strong style="font-size: 15px; color: #0f172a;"><?php echo $data['no_surat']; ?></strong>
                </div>
                <div class="text-right">
                    <span style="font-size: 12px; color: #64748b;">Tanggal Terbit</span><br>
                    <strong style="font-size: 14px; color: #0f172a;"><?php echo tgl_indo(date('Y-m-d')); ?></strong>
                </div>
            </div>

            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 16px;">Informasi Pasien</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label>Nama Pasien</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nama_pas" id="nama_pas" value="<?php echo $data['nama_pas']; ?>" readonly>
                        <!-- No search button needed for edit usually, but keeping layout consistent if needed. 
                             Wait, the original edit_suratijin.php didn't have search button for patient? 
                             Let me just put the input -->
                    </div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Nomor RM</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_rm" id="nomor_rm" value="<?php echo $data['nomor_rm']; ?>" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label>Alamat</label>
                    <input type="text" class="form-control form-control-sm" name="alm_pas" id="alm_pas" value="<?php echo $data['alm_pas']; ?>" readonly>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Pekerjaan</label>
                    <select name="pekerjaan" id="pekerjaan" class="form-control form-control-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Belum/Tidak Bekerja" <?php if($data['pekerjaan'] == "Belum/Tidak Bekerja") echo "selected"; ?>>Belum/Tidak Bekerja</option>
                        <option value="Mengurus Rumah Tangga" <?php if($data['pekerjaan'] == "Mengurus Rumah Tangga") echo "selected"; ?>>Mengurus Rumah Tangga</option>
                        <option value="Wiraswasta" <?php if($data['pekerjaan'] == "Wiraswasta") echo "selected"; ?>>Wiraswasta</option>
                        <option value="Karyawan BUMD" <?php if($data['pekerjaan'] == "Karyawan BUMD") echo "selected"; ?>>Karyawan BUMD</option>
                        <option value="Karyawan BUMN" <?php if($data['pekerjaan'] == "Karyawan BUMN") echo "selected"; ?>>Karyawan BUMN</option>
                        <option value="Karyawan Swasta" <?php if($data['pekerjaan'] == "Karyawan Swasta") echo "selected"; ?>>Karyawan Swasta</option>
                        <option value="Petani/Pekebun" <?php if($data['pekerjaan'] == "Petani/Pekebun") echo "selected"; ?>>Petani/Pekebun</option>
                        <option value="Nelayan" <?php if($data['pekerjaan'] == "Nelayan") echo "selected"; ?>>Nelayan</option>
                        <option value="PNS" <?php if($data['pekerjaan'] == "PNS") echo "selected"; ?>>PNS</option>
                        <option value="Pensiunan" <?php if($data['pekerjaan'] == "Pensiunan") echo "selected"; ?>>Pensiunan</option>
                        <option value="Pelajar/Mahasiswa" <?php if($data['pekerjaan'] == "Pelajar/Mahasiswa") echo "selected"; ?>>Pelajar/Mahasiswa</option>
                        <option value="TNI" <?php if($data['pekerjaan'] == "TNI") echo "selected"; ?>>TNI</option>
                        <option value="POLRI" <?php if($data['pekerjaan'] == "POLRI") echo "selected"; ?>>POLRI</option>
                        <option value="Guru" <?php if($data['pekerjaan'] == "Guru") echo "selected"; ?>>Guru</option>
                        <option value="Perawat" <?php if($data['pekerjaan'] == "Perawat") echo "selected"; ?>>Perawat</option>
                        <option value="Bidan" <?php if($data['pekerjaan'] == "Bidan") echo "selected"; ?>>Bidan</option>
                        <option value="Dokter" <?php if($data['pekerjaan'] == "Dokter") echo "selected"; ?>>Dokter</option>
                        <option value="Nakes Lain" <?php if($data['pekerjaan'] == "Nakes Lain") echo "selected"; ?>>Nakes Lain</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 form-group mb-3">
                    <label>Tempat Lahir</label>
                    <input type="text" class="form-control form-control-sm" name="tpt_lahir" id="tpt_lahir" value="<?php echo $data['tpt_lahir']; ?>">
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label>Tgl Lahir</label>
                    <input type="date" class="form-control form-control-sm" name="lhr_pas" id="lhr_pas" value="<?php echo $data['lhr_pas']; ?>">
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Jenis Kelamin</label>
                    <input type="text" class="form-control form-control-sm" name="jk_pas" id="jk_pas" value="<?php echo $data['jk_pas']; ?>">
                </div>
            </div>

            <hr style="margin: 24px 0; border-color: #f1f5f9;">
            <h6 style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 16px;">Detail Surat Izin</h6>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label>Dokter Pemeriksa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nm_dokter" id="nm_dokter" value="<?php echo $data['nm_dokter']; ?>">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal_datadokter" id="lihat_data_dokter"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>Diagnosa</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="diagnosa" id="diagnosa" value="<?php echo $data['diagnosa']; ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group mb-3">
                    <label>Lama Istirahat (Hari)</label>
                    <input type="number" class="form-control form-control-sm" name="istirahat" id="istirahat" value="<?php echo $data['istirahat']; ?>">
                </div>
                <div class="col-md-4 form-group mb-3">
                    <label>Mulai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="mulai_tanggal" id="mulai_tanggal" value="<?php echo $data['mulai_tanggal']; ?>">
                </div>
                <div class="col-md-4 form-group mb-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="akhir_tanggal" id="akhir_tanggal" value="<?php echo $data['akhir_tanggal']; ?>">
                </div>
            </div>

            <div class="row" style="display: none;">
                <input type="text" name="nm_dokter2" id="nm_dokter2">
                <input type="text" name="sip" id="sip">
            </div>

            <div class="mt-4 text-right">
                <button type="submit" class="btn btn-primary-custom" id="btn_simpan" style="background: #007bff; border: 1px solid #007bff; color: #fff; font-weight: 500; font-size: 13px; padding: 8px 24px; border-radius: 6px;">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Modals follow -->
<!-- Modal data dokter -->
<div class="modal fade" id="modal_datadokter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Data Dokter</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table id="example" class="table table-hover display">
            <thead>
                <tr>
                    <th>ID Dokter</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>SIP / NIP</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php 
                require_once "koneksi.php";
                $query_tampil = "SELECT * FROM dokter";
                $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                    while($data = mysqli_fetch_array($sql_tampil)) {
                 ?>
                <tr>
                    <td><?php echo $data['kd_dokter']; ?></td>
                    <td><button class="btn btn-link" style="padding: 4px; font-size: 11px; text-align: left;"  title="Pilih Dokter" id="tombol_pilihdokter" name="tombol_pilihdokter" data-dismiss="modal"
                            data-kode="<?php echo $data['kd_dokter']; ?>"
                            data-nama="<?php echo $data['nm_dokter']; ?>"
                            data-spesialisasi="<?php echo $data['spesialisasi']; ?>"
                            data-sip="<?php echo $data['sip']; ?>"
                        ><?php echo $data['nm_dokter']; ?></button></td>
                    <td><?php echo $data['spesialisasi']; ?></td>
                    <td><?php echo $data['sip']; ?></td>
                    <td class="td-opsi">
                        <button class="btn-transition btn btn-outline-dark btn-sm" title="Pilih Dokter" id="tombol_pilihdokter" name="tombol_pilihdokter" data-dismiss="modal"
                            data-kode="<?php echo $data['kd_dokter']; ?>"
                            data-nama="<?php echo $data['nm_dokter']; ?>"
                            data-spesialisasi="<?php echo $data['spesialisasi']; ?>"
                            data-sip="<?php echo $data['sip']; ?>"
                        > Pilih
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>


<script>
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
   	$("#edit_ijin").on("submit", function(event){
    event.preventDefault();
		var no_surat = $("#no_surat").val();
		var no_daftar = $("#no_daftar").val();
		var nomor_rm = $("#nomor_rm").val();
		var nama_pas = $("#nama_pas").val();		
		var alm_pas = $("#alm_pas").val();
		var tgl_periksa = $("#tgl_periksa").val();
		var tpt_lahir = $("#tpt_lahir").val();
		var lhr_pas = $("#lhr_pas").val();
		var jk_pas = $("#jk_pas").val();
		var nm_dokter = $("#nm_dokter").val();
		var mulai_tanggal = $("#mulai_tanggal").val();
		var akhir_tanggal = $("#akhir_tanggal").val();
		var istirahat = $("#istirahat").val();
		var diagnosa = $("#diagnosa").val();
		var pekerjaan = $("#pekerjaan").val();
		var sip = $("#sip").val();
		// alert(nama+"/"+posisi+"/"+jk+"/"+tgl_lahir+"/"+alamat+"/"+username+"/"+password);

	if(nama_pas=="") {
			document.getElementById("nama_pas").focus();
			Swal.fire(
			  'Data Belum Lengkap',
			  'Maaf, tolong isi nama pasien terlebih dahulu',
			  'warning'
			)
		
		} else {
			Swal.fire({
	          title: 'Apakah Anda Yakin?',
	          text: 'Akan menyimpan surat ijin pasien ini ?',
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
	              data: "no_surat="+no_surat+"&no_daftar="+no_daftar+"&nomor_rm="+nomor_rm+"&nama_pas="+nama_pas+"&alm_pas="+alm_pas+"&tgl_periksa="+tgl_periksa+"&tpt_lahir="+tpt_lahir+"&lhr_pas="+lhr_pas+"&jk_pas="+jk_pas+"&nm_dokter="+nm_dokter+"&mulai_tanggal="+mulai_tanggal+"&akhir_tanggal="+akhir_tanggal+"&istirahat="+istirahat+"&sip="+sip+"&diagnosa="+diagnosa+"&pekerjaan="+pekerjaan,
	              success: function(hasil) {
	              	if(hasil=="berhasil") {
						showSnackbar("Surat ijin berhasil disimpan ", "success"); setTimeout(() => { window.location='?page=suratijin' ;
				           // window.location.reload(true); }, 500);
					}else if(hasil=="gagal") {
						Swal.fire(
						  'Gagal',
						  'Data Gagal Diubah',
						  'error'
						)
					}
	              }
	            })  
	          }
	        })
		}
	});
</script>
