<?php 
	$id_asuransi = @$_GET['id'];
 ?>
 <nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-light" style="border-radius: 8px; padding: 12px 20px; font-size: 13px;">
    <li class="breadcrumb-item"><a href="./" style="color: #0ea5e9;"><i class="fas fa-home"></i> Home</a></li>
    <li class="breadcrumb-item"><a href="?page=data_pasien_asuransi" style="color: #0ea5e9;"><i class="fas fa-briefcase-medical"></i> Data Pasien Asuransi</a></li>
    <li class="breadcrumb-item active" aria-current="page" style="color: #64748b;"><i class="fas fa-edit"></i> Form Edit Data Pasien Asuransi</li>
  </ol>
</nav>

<div class="page-content" style="padding: 20px 0;">
	<div class="row mb-4">
		<div class="col-6"><h4 style="font-weight: 700; color: #0f172a;"><i class="fas fa-edit" style="color: #0ea5e9;"></i> Edit Data Pasien Asuransi</h4></div>
		<div class="col-6 text-right">
			<a href="?page=data_pasien_asuransi">
				<button class="btn btn-light" style="border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569;"><i class="fas fa-list"></i> List Data Pasien Asuransi</button>
			</a>
		</div>
	</div>
	
	<div class="form-container mx-auto" style="max-width: 650px; background: #ffffff; border-radius: 12px; border: none; padding: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); margin-bottom: 40px;">
		<div class="row">
			<div class="col-12">
				<div class="mb-3">
					<h5 style="font-weight: 600; font-size: 17px; color: #111827; margin: 0;">Edit Data Pasien Asuransi</h5>
				</div>
				<form method="POST" id="edit_pasien" autocomplete="off">
				  	<?php 
				  	$query_tampil = "SELECT * FROM tbl_pasien_asuransi WHERE id_asuransi='$id_asuransi'";
					$sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
					$data = mysqli_fetch_array($sql_tampil);
				   ?>
				  <div class="form-group row pt-3">
				    <div class="col-sm-9">
				      <input type="hidden" class="form-control" id="id_asuransi" value="<?php echo $id_asuransi; ?>">
				    </div>
				  </div>

					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
							<div class="input-group" style="height: 34px; position: relative;">
								<input type="text" class="form-control" id="nama_pas" placeholder="Masukkan nama pasien" autofocus value="<?php echo $data['nm_pasien']; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;">
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
							<input type="text" class="form-control count-chars" name="nik" id="nik" maxlength="16" data-max-chars="16" placeholder="Masukkan 16 digit NIK" value="<?php echo $data['no_ktp']; ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
							<div style="font-size:11px; color:red; font-style:italic;" class="input-msg"></div>
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Jenis Asuransi</label>
							<select class="form-control custom-select" name="jns_asuransi" id="jns_asuransi" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="BPJS Kesehatan" <?php if($data['asuransi_pas'] == "BPJS Kesehatan") {echo "selected";} ?>>BPJS Kesehatan</option>
								<option value="BPJS Ketenagakerjaan" <?php if($data['asuransi_pas'] == "BPJS Ketenagakerjaan") {echo "selected";} ?>>BPJS Ketenagakerjaan</option>
								<option value="Asuransi Lainnya" <?php if($data['asuransi_pas'] == "Asuransi Lainnya") {echo "selected";} ?>>Asuransi Lainnya</option>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
							<input type="text" class="form-control" id="tempat_lahir" placeholder="Tempat Lahir" value="<?php echo $data['tempat_lahir']; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
							<input type="date" class="form-control" id="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
							<select class="form-control custom-select" name="agama" id="agama" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="">Pilih agama pasien</option>
								<option value="Islam" <?php if($data['agama'] == "Islam") {echo "selected";} ?>>Islam</option>
								<option value="Kristen" <?php if($data['agama'] == "Kristen") {echo "selected";} ?>>Kristen</option>
								<option value="Katolik" <?php if($data['agama'] == "Katolik") {echo "selected";} ?>>Katolik</option>
								<option value="Hindu" <?php if($data['agama'] == "Hindu") {echo "selected";} ?>>Hindu</option>
								<option value="Budha" <?php if($data['agama'] == "Budha") {echo "selected";} ?>>Budha</option>
								<option value="Konghuchu" <?php if($data['agama'] == "Konghuchu") {echo "selected";} ?>>Konghuchu</option>
							</select>
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
							<div class="d-flex align-items-center mt-1">
								<div class="custom-control custom-radio mr-4">
									<input type="radio" id="jk_pas1" name="jk_pas" class="custom-control-input" value="Laki-laki" <?php if($data['jk_pas'] == "Laki-laki") {echo "checked";} ?>>
									<label class="custom-control-label" for="jk_pas1" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
								</div>
								<div class="custom-control custom-radio">
									<input type="radio" id="jk_pas2" name="jk_pas" class="custom-control-input" value="Perempuan" <?php if($data['jk_pas'] == "Perempuan") {echo "checked";} ?>>
									<label class="custom-control-label" for="jk_pas2" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
							<select class="form-control custom-select" name="pekerjaan" id="pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="">Pilih pekerjaan pasien</option>
								<option value="Belum/Tidak Bekerja" <?php if($data['pekerjaan'] == "Belum/Tidak Bekerja") {echo "selected";} ?>>Belum/Tidak Bekerja</option>
								<option value="Mengurus Rumah Tangga" <?php if($data['pekerjaan'] == "Mengurus Rumah Tangga") {echo "selected";} ?>>Mengurus Rumah Tangga</option>
								<option value="Wiraswasta" <?php if($data['pekerjaan'] == "Wiraswasta") {echo "selected";} ?>>Wiraswasta</option>
								<option value="Karyawan BUMD" <?php if($data['pekerjaan'] == "Karyawan BUMD") {echo "selected";} ?>>Karyawan BUMD</option>
								<option value="Karyawan BUMN" <?php if($data['pekerjaan'] == "Karyawan BUMN") {echo "selected";} ?>>Karyawan BUMN</option>
								<option value="Karyawan Swasta" <?php if($data['pekerjaan'] == "Karyawan Swasta") {echo "selected";} ?>>Karyawan Swasta</option>
								<option value="Petani/Pekebun" <?php if($data['pekerjaan'] == "Petani/Pekebun") {echo "selected";} ?>>Petani/Pekebun</option>
								<option value="Nelayan" <?php if($data['pekerjaan'] == "Nelayan") {echo "selected";} ?>>Nelayan</option>
								<option value="PNS" <?php if($data['pekerjaan'] == "PNS") {echo "selected";} ?>>PNS</option>
								<option value="Pensiunan" <?php if($data['pekerjaan'] == "Pensiunan") {echo "selected";} ?>>Pensiunan</option>
								<option value="Pelajar/Mahasiswa" <?php if($data['pekerjaan'] == "Pelajar/Mahasiswa") {echo "selected";} ?>>Pelajar/Mahasiswa</option>
								<option value="TNI" <?php if($data['pekerjaan'] == "TNI") {echo "selected";} ?>>TNI</option>
								<option value="POLRI" <?php if($data['pekerjaan'] == "POLRI") {echo "selected";} ?>>POLRI</option>
								<option value="Guru" <?php if($data['pekerjaan'] == "Guru") {echo "selected";} ?>>Guru</option>
								<option value="Perawat" <?php if($data['pekerjaan'] == "Perawat") {echo "selected";} ?>>Perawat</option>
								<option value="Bidan" <?php if($data['pekerjaan'] == "Bidan") {echo "selected";} ?>>Bidan</option>
								<option value="Dokter" <?php if($data['pekerjaan'] == "Dokter") {echo "selected";} ?>>Dokter</option>
								<option value="Nakes Lain" <?php if($data['pekerjaan'] == "Nakes Lain") {echo "selected";} ?>>Nakes Lain</option>
								<option value="Lainnya" <?php if(!in_array($data['pekerjaan'], ["Belum/Tidak Bekerja", "Mengurus Rumah Tangga", "Wiraswasta", "Karyawan BUMD", "Karyawan BUMN", "Karyawan Swasta", "Petani/Pekebun", "Nelayan", "PNS", "Pensiunan", "Pelajar/Mahasiswa", "TNI", "POLRI", "Guru", "Perawat", "Bidan", "Dokter", "Nakes Lain"])) {echo "selected";} ?>>Lainnya</option>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-3">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
							<input type="text" class="form-control" name="alamat_pas" id="alamat_pas" placeholder="Masukkan alamat pasien" value="<?php echo $data['alamat_pas']; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="text-right mt-1">
						<button type="submit" class="btn btn-primary" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Simpan Perubahan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script src="js/count.js"></script>
<script>
    function goBack() {
        window.history.back();
    }
</script>
<script type="text/javascript">
	$(document).ready(function(){
		var maxChars = $("#no_ktp");
		var max_length = maxChars.attr('maxlength');
		if (max_length > 0) {
		    maxChars.bind('keyup', function(e){
		        length = new Number(maxChars.val().length);
		        counter = max_length-length;
		        $("#sessionNum_counter").text(counter);
		    });
		}
	});
	
</script>
<script>
	$("#edit_pasien").on("submit", function(event) {
		event.preventDefault();
		var id_asuransi = $("#id_asuransi").val();
		var nm_pasien = $("#nm_pasien").val();
		var no_ktp = $("#no_ktp").val();
		var tempat_lahir = $("#tempat_lahir").val();
		var tanggal_lahir = $("#tanggal_lahir").val();
		var alamat_pas = $("#alamat_pas").val();
		var asuransi_pas = $("#asuransi_pas").val();
		var pekerjaan = $("#pekerjaan").val();
		var agama = $("#agama").val();
		var jk_pas = document.querySelector('input[name="jk_pas"]:checked').value;

		// alert(nama+"/"+posisi+"/"+jk+"/"+tgl_lahir+"/"+alamat+"/"+username+"/"+password);

	 if (nm_pasien=="") {
			document.getElementById("nm_pasien").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'tolong dilengkapi nama pasien',
			  'warning'
			)
		} else if (no_ktp=="") {
			document.getElementById("no_ktp").focus();
			Swal.fire(
			 'Maaf Data Belum Lengkap',
			  'tolong dilengkapi no KTP pasien',
			  'warning'
			)
		} else if (tempat_lahir=="") {
			document.getElementById("tempat_lahir").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'tolong dilengkapi empat lahir pasien',
			  'warning'
			)
		} else if (alamat_pas=="") {
			document.getElementById("alamat_pas").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'tolong dilengkapi alamat pasien',
			  'warning'
			)
		} else if (asuransi_pas=="") {
			document.getElementById("asuransi_pas").focus();
			Swal.fire(
			  'Maaf Data Belum Lengkap',
			  'tolong dilengkapi jenis asuransi',
			  'warning'
			)
		} else {
			Swal.fire({
	          title: 'Apakah Anda Yakin?',
	          text: 'Anda akan merubah data pasien ini',
	          type: 'warning',
	          showCancelButton: true,
	          confirmButtonColor: '#3085d6',
	          cancelButtonColor: '#d33',
	          confirmButtonText: 'Ya'
	        }).then((ya) => {
	          if (ya.value) {
	            $.ajax({
	              type: "POST",
	              url: "ajax/edit_pasien_asuransi.php",
	              data: "nm_pasien="+nm_pasien+"&no_ktp="+no_ktp+"&tempat_lahir="+tempat_lahir+"&tanggal_lahir="+tanggal_lahir+"&alamat_pas="+alamat_pas+"&id_asuransi="+id_asuransi+"&agama="+agama+"&pekerjaan="+pekerjaan+"&jk_pas="+jk_pas+"&asuransi_pas="+asuransi_pas,
	              success: function(hasil) {
	              	if(hasil=="berhasil") {
						flashSnackbar("Data Berhasil Diubah", "success", "?page=data_pasien_asuransi");}else if(hasil=="gagal") {
						showSnackbar("Data Gagal Diubah", "error")
					}
	              }
	            })  
	          }
	        })
		}
	});
</script>
