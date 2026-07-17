<?php 
	$id_pas = @$_GET['id'];
 ?>
 <nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-light" style="border-radius: 8px; padding: 12px 20px; font-size: 13px;">
    <li class="breadcrumb-item"><a href="./" style="color: #0ea5e9;"><i class="fas fa-home"></i> Home</a></li>
    <li class="breadcrumb-item"><a href="?page=datapasien" style="color: #0ea5e9;"><i class="fas fa-briefcase-medical"></i> Data Pasien</a></li>
    <li class="breadcrumb-item active" aria-current="page" style="color: #64748b;"><i class="fas fa-edit"></i> Form Edit Data Pasien</li>
  </ol>
</nav>

<div class="page-content" style="padding: 20px 0;">
	<div class="row mb-4">
		<div class="col-6"><h4 style="font-weight: 700; color: #0f172a;"><i class="fas fa-user-edit" style="color: #0ea5e9;"></i> Form Edit Data Pasien</h4></div>
		<div class="col-6 text-right">
			<a href="?page=datapasien">
				<button class="btn btn-light" style="border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569;"><i class="fas fa-list"></i> List Data Pasien</button>
			</a>
		</div>
	</div>
	<div class="form-container mx-auto" style="max-width: 650px; background: #ffffff; border-radius: 12px; border: none; padding: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); margin-bottom: 40px;">
		<div class="row">
			<div class="col-12">
				<div class="mb-3">
					<h5 style="font-weight: 600; font-size: 17px; color: #111827; margin: 0;">Edit Data Pasien</h5>
				</div>
				<form method="POST" id="edit_pasien" autocomplete="off">
				  <div class="form-group row pt-3">
				    <div class="col-sm-9">
				      <input type="hidden" class="form-control" id="id_pas" value="<?php echo $id_pas; ?>">
				    </div>
				  </div>
				  <?php 
				  	$query_tampil = "SELECT * FROM tbl_pasien WHERE id_pas='$id_pas'";
					$sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
					$data = mysqli_fetch_array($sql_tampil);
                    $nama_pas = $data['nama_pas'];
                    $no_ktp = $data['nik'];
                    $nomor_rm = $data['nomor_rm'];
                    $tpt_lahir = $data['tpt_lahir'];
                    $tgl_lahir = $data['lhr_pas'];
                    $no_hp = $data['no_hp'];
                    $jk_pas = $data['jk_pas'];
                    $agama = $data['agama'];
                    $pekerjaan = $data['pekerjaan'];
                    $alm_pas = $data['alm_pas'];
                    $alergi = $data['alergi'];
				   ?>

					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
							<div class="input-group" style="height: 34px; position: relative;">
								<input type="text" class="form-control" id="nama_pas" value="<?php echo $nama_pas; ?>" autofocus required style="border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;">
								<div class="input-group-append">
									<button type="button" class="btn btn-primary" id="cari_pasien_asuransi" style="border-radius: 0 6px 6px 0; font-size: 12px; font-weight: 500; padding: 0 16px; height: 100%; background-color: #007bff; border: none; color: white; display: flex; align-items: center; justify-content: center;">
										<i class="fas fa-user-check mr-1"></i> Cek Asuransi
									</button>
								</div>
								<div id="dropdown_hasil_asuransi" style="display:none; position:absolute; top:100%; left:0; width:100%; z-index:9999; background:#fff; border:1px solid #e2e8f0; border-radius:0 0 6px 6px; border-top:none; max-height:250px; overflow-y:auto; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);"></div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
							<input type="text" class="form-control count-chars" name="nik" id="nik" value="<?php echo $no_ktp; ?>" maxlength="16" data-max-chars="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
							<div style="font-size:11px; color:red; font-style:italic;" class="input-msg"></div>
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. RM</label>
							<input type="text" class="form-control" id="nomor_rm" value="<?php echo $nomor_rm; ?>" readonly required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto; background-color: #f8fafc; cursor: not-allowed;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
							<input type="text" class="form-control" name="tpt_lahir" id="tpt_lahir" value="<?php echo $tpt_lahir; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
							<input type="date" class="form-control" name="tlahir_pas" id="tlahir_pas" value="<?php echo $tgl_lahir; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
							<input type="text" class="form-control" name="no_hp" id="no_hp" value="<?php echo $no_hp; ?>" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
							<div class="d-flex align-items-center mt-1">
								<div class="custom-control custom-radio mr-4">
									<input type="radio" id="jk_pas1" name="jk_pas" class="custom-control-input" value="Laki-laki" <?php if($jk_pas == "Laki-laki") {echo "checked";} ?>>
									<label class="custom-control-label" for="jk_pas1" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
								</div>
								<div class="custom-control custom-radio">
									<input type="radio" id="jk_pas2" name="jk_pas" class="custom-control-input" value="Perempuan" <?php if($jk_pas == "Perempuan") {echo "checked";} ?>>
									<label class="custom-control-label" for="jk_pas2" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
							<select class="form-control custom-select" name="agama" id="agama" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="Islam" <?php if($agama == "Islam") {echo "selected";} ?>>Islam</option>
								<option value="Kristen" <?php if($agama == "Kristen") {echo "selected";} ?>>Kristen</option>
								<option value="Katolik" <?php if($agama == "Katolik") {echo "selected";} ?>>Katolik</option>
								<option value="Hindu" <?php if($agama == "Hindu") {echo "selected";} ?>>Hindu</option>
								<option value="Budha" <?php if($agama == "Budha") {echo "selected";} ?>>Budha</option>
								<option value="Konghuchu" <?php if($agama == "Konghuchu") {echo "selected";} ?>>Konghuchu</option>
							</select>
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
							<select class="form-control custom-select" name="pekerjaan" id="pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="Belum/Tidak Bekerja" <?php if($pekerjaan == "Belum/Tidak Bekerja") {echo "selected";} ?>>Belum/Tidak Bekerja</option>
								<option value="Mengurus Rumah Tangga" <?php if($pekerjaan == "Mengurus Rumah Tangga") {echo "selected";} ?>>Mengurus Rumah Tangga</option>
								<option value="Wiraswasta" <?php if($pekerjaan == "Wiraswasta") {echo "selected";} ?>>Wiraswasta</option>
								<option value="Karyawan BUMD" <?php if($pekerjaan == "Karyawan BUMD") {echo "selected";} ?>>Karyawan BUMD</option>
								<option value="Karyawan BUMN" <?php if($pekerjaan == "Karyawan BUMN") {echo "selected";} ?>>Karyawan BUMN</option>
								<option value="Karyawan Swasta" <?php if($pekerjaan == "Karyawan Swasta") {echo "selected";} ?>>Karyawan Swasta</option>
								<option value="Petani/Pekebun" <?php if($pekerjaan == "Petani/Pekebun") {echo "selected";} ?>>Petani/Pekebun</option>
								<option value="Nelayan" <?php if($pekerjaan == "Nelayan") {echo "selected";} ?>>Nelayan</option>
								<option value="PNS" <?php if($pekerjaan == "PNS") {echo "selected";} ?>>PNS</option>
								<option value="Pensiunan" <?php if($pekerjaan == "Pensiunan") {echo "selected";} ?>>Pensiunan</option>
								<option value="Pelajar/Mahasiswa" <?php if($pekerjaan == "Pelajar/Mahasiswa") {echo "selected";} ?>>Pelajar/Mahasiswa</option>
								<option value="TNI" <?php if($pekerjaan == "TNI") {echo "selected";} ?>>TNI</option>
								<option value="POLRI" <?php if($pekerjaan == "POLRI") {echo "selected";} ?>>POLRI</option>
								<option value="Guru" <?php if($pekerjaan == "Guru") {echo "selected";} ?>>Guru</option>
								<option value="Perawat" <?php if($pekerjaan == "Perawat") {echo "selected";} ?>>Perawat</option>
								<option value="Bidan" <?php if($pekerjaan == "Bidan") {echo "selected";} ?>>Bidan</option>
								<option value="Dokter" <?php if($pekerjaan == "Dokter") {echo "selected";} ?>>Dokter</option>
								<option value="Nakes Lain" <?php if($pekerjaan == "Nakes Lain") {echo "selected";} ?>>Nakes Lain</option>
								<option value="Lainnya" <?php if($pekerjaan == "Lainnya") {echo "selected";} ?>>Lainnya</option>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
							<input type="text" class="form-control" name="alm_pas" id="alm_pas" value="<?php echo $alm_pas; ?>" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-3">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat</label>
							<input type="text" class="form-control" name="alergi" id="alergi" value="<?php echo $alergi; ?>" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>
					
					<div class="text-right mt-1">
						<button type="submit" class="btn btn-primary" id="tombol_simpan" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Simpan Perubahan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
    var dataPasienAsuransiTmb = [
        <?php 
        $query_asuransi_tmb = "SELECT * FROM tbl_pasien_asuransi ORDER BY nm_pasien ASC";
        $sql_asuransi_tmb = mysqli_query($conn, $query_asuransi_tmb);
        if($sql_asuransi_tmb) {
            while($data = mysqli_fetch_assoc($sql_asuransi_tmb)) {
                echo json_encode($data) . ",\n";
            }
        }
        ?>
    ];
    
    function fillFormAsuransiTmb(data) {
        $("#nama_pas").val(data.nm_pasien);
        $("#nik").val(data.no_ktp);
        $("#alm_pas").val(data.alamat_pas);
        $("#agama").val(data.agama);
        $("#pekerjaan").val(data.pekerjaan);
        $("#tpt_lahir").val(data.tempat_lahir);
        $("#tlahir_pas").val(data.tanggal_lahir);
        
        if(data.jk_pas == "Laki-laki" || data.jk_pas == "Laki-Laki") {
            $("input[name='jk_pas'][value='Laki-laki']").prop("checked", true);
        } else {
            $("input[name='jk_pas'][value='Perempuan']").prop("checked", true);
        }
        
        $("#dropdown_hasil_asuransi").hide();
    }

    $("#cari_pasien_asuransi").click(function() {
        var searchValue = $("#nama_pas").val().toLowerCase().trim();
        if(searchValue === "") {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan ketik nama pasien terlebih dahulu!' });
            return;
        }
        
        var matches = dataPasienAsuransiTmb.filter(function(p) {
            return p.nm_pasien && p.nm_pasien.toLowerCase().includes(searchValue);
        });
        
        if (matches.length === 0) {
            $("#dropdown_hasil_asuransi").hide();
            Swal.fire({
                icon: 'warning',
                title: 'Data Tidak Ditemukan',
                text: 'Data pasien asuransi tidak ada/tidak ditemukan',
                confirmButtonColor: '#0ea5e9'
            });
        } else if (matches.length === 1) {
            fillFormAsuransiTmb(matches[0]);
        } else {
            var html = '';
            matches.forEach(function(data, index) {
                html += `
                <div class="dropdown-item-asuransi" data-index="${index}" style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; cursor: pointer; transition: background 0.2s;">
                    <div style="font-weight: 600; font-size: 13px; color: #0f172a;">${data.nm_pasien}</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                        <i class="fas fa-id-card"></i> NIK: ${data.no_ktp} | <i class="fas fa-map-marker-alt"></i> ${data.alamat_pas} | <i class="fas fa-shield-alt"></i> ${data.asuransi_pas}
                    </div>
                </div>`;
            });
            
            $("#dropdown_hasil_asuransi").html(html).show();
            
            $(".dropdown-item-asuransi").hover(
                function() { $(this).css("background-color", "#f8fafc"); },
                function() { $(this).css("background-color", "transparent"); }
            );
            
            $(".dropdown-item-asuransi").click(function() {
                var idx = $(this).data("index");
                fillFormAsuransiTmb(matches[idx]);
            });
        }
    });
    
    $(document).click(function(e) {
        if (!$(e.target).closest('#nama_pas, #cari_pasien_asuransi, #dropdown_hasil_asuransi').length) {
            $("#dropdown_hasil_asuransi").hide();
        }
    });
});
</script>
<script>
	$("#edit_pasien").on("submit", function(event){
    event.preventDefault();
		var id_pas = $("#id_pas").val();
		var nama_pas = $("#nama_pas").val();
		var nik = $("#nik").val();
		var tpt_lahir = $("#tpt_lahir").val();
		var tgl_lahir = $("#tlahir_pas").val();
		var pekerjaan = $("#pekerjaan").val();
		var no_hp = $("#no_hp").val();
		var alm_pas = $("#alm_pas").val();
		var nomor_rm = $("#nomor_rm").val();
		var jk = document.querySelector('input[name="jk_pas"]:checked').value;
		var agama = $("#agama").val();
		var alergi = $("#alergi").val();

		var btnSimpan = $("#tombol_simpan");
		var originalText = btnSimpan.html();
		btnSimpan.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...').prop("disabled", true);

		Swal.fire({
          title: 'Apakah Anda Yakin?',
          text: 'anda akan merubah data Pasien ini',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Ya'
        }).then((ya) => {
          if (ya.value) {
            $.ajax({
              type: "POST",
              url: "ajax/edit_pasien.php",
              data: "nama_pas="+nama_pas+"&nik="+nik+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&pekerjaan="+pekerjaan+"&no_hp="+no_hp+"&alm_pas="+alm_pas+"&nomor_rm="+nomor_rm+"&id_pas="+id_pas+"&alergi="+alergi+"&agama="+agama,
              success: function(hasil) {
              	if(hasil=="berhasil") {
					btnSimpan.html(originalText).prop("disabled", false);
					flashSnackbar("Data Berhasil Diubah", "success", "?page=datapasien");
				} else if(hasil=="gagal") {
					btnSimpan.html(originalText).prop("disabled", false);
					showSnackbar("Data Gagal Diubah", "error")
				}
              }
            })  
          } else {
          	btnSimpan.html(originalText).prop("disabled", false);
          }
        })

	});
</script>
