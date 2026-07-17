<link rel="stylesheet" href="agoi/select2.min.css">
<script src="agoi/select2.min.js"></script>

<style>
	/* Button Styles */
	.btn-custom {
		border-radius: 6px; padding: 10px 24px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; border: none; display: inline-flex; align-items: center; justify-content: center; outline: none;
	}
	.btn-custom:focus { outline: none; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.3); }
	.btn-primary-custom { background-color: #0ea5e9; color: #ffffff; }
	.btn-primary-custom:hover, .btn-primary-custom:active { background-color: #0284c7; color: #ffffff; }
	.btn-secondary-custom { background-color: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
	.btn-secondary-custom:hover, .btn-secondary-custom:active { background-color: #e2e8f0; color: #1e293b; }

	/* Textfield Styles */
	.form-group label { font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 8px; }
	.input-custom {
		width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 14px; font-size: 13px; color: #1e293b; background: #ffffff; transition: all 0.2s; outline: none; box-shadow: none;
	}
	.input-custom:focus { border-color: #0ea5e9; }
	.input-custom::placeholder { color: #94a3b8; }
	
	/* Input Group Adjustments */
	.input-group .input-custom { border-top-right-radius: 0; border-bottom-right-radius: 0; }
	.input-group .btn { border-top-left-radius: 0; border-bottom-left-radius: 0; margin-left: -1px; }

	/* Error State */
	.input-custom.has-error { border-color: #ef4444; background-color: #fef2f2; }
	.input-custom.has-error:focus { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2); }
	.error-msg { color: #ef4444; font-size: 12px; font-weight: 500; margin-top: 6px; display: none; align-items: center; }
	.error-msg i { margin-right: 6px; font-size: 14px; }
	
	/* Dropdown Style */
	.select-custom {
		appearance: none; -webkit-appearance: none; background-color: #ffffff;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
		background-repeat: no-repeat; background-position: right 14px center;
		padding-right: 32px;
	}
</style>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-light" style="border-radius: 8px; padding: 12px 20px; font-size: 13px;">
    <li class="breadcrumb-item"><a href="./" style="color: #0ea5e9;"><i class="fas fa-home"></i> Home</a></li>
    <li class="breadcrumb-item"><a href="?page=datapasien" style="color: #0ea5e9;"><i class="fas fa-briefcase-medical"></i> Data Pasien</a></li>
    <li class="breadcrumb-item active" aria-current="page" style="color: #64748b;"><i class="fas fa-align-left"></i> Form Tambah Data Pasien</li>
  </ol>
</nav>

<div class="page-content" style="padding: 20px 0;">
	<div class="row mb-4">
		<div class="col-6"><h4 style="font-weight: 700; color: #0f172a;"><i class="fas fa-plus-circle" style="color: #0ea5e9;"></i> Tambah Data Pasien</h4></div>
		<div class="col-6 text-right">
			<a href="?page=datapasien">
				<button class="btn btn-light" style="border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569;"><i class="fas fa-list"></i> List Data Pasien</button>
			</a>
		</div>
	</div>
	<?php
		$carikode = mysqli_query($conn, "SELECT MAX(nomor_rm) as kodeTerbesar FROM tbl_pasien ") ;
		$datakode = mysqli_fetch_array($carikode);
		$nomor_rm = $datakode['kodeTerbesar'];
		$urutan = (int) substr($nomor_rm, 0, 6);
		$urutan =$urutan+1;
		$huruf = "";
		$nomor_rm = $huruf . sprintf("%06s", $urutan);
	?>
	<div class="form-container mx-auto" style="max-width: 650px; background: #ffffff; border-radius: 12px; border: none; padding: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); margin-bottom: 40px;">
		<div class="row">
			<div class="col-12">
				<div class="mb-3">
					<h5 style="font-weight: 600; font-size: 17px; color: #111827; margin: 0;">Tambah Data Pasien Baru</h5>
				</div>
				<form method="POST" id="simpan_pasien" autocomplete="off">
					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
							<div class="input-group" style="height: 34px; position: relative;">
								<input type="text" class="form-control" id="nama_pas" placeholder="Masukkan nama pasien" autofocus required style="border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;">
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
							<input type="text" class="form-control count-chars" name="nik" id="nik" maxlength="16" data-max-chars="16" placeholder="Masukkan 16 digit NIK" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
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
							<input type="text" class="form-control" name="tpt_lahir" id="tpt_lahir" placeholder="Tempat Lahir" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
							<input type="date" class="form-control" name="tlahir_pas" id="tlahir_pas" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
							<input type="text" class="form-control" name="no_hp" id="no_hp" placeholder="Masukkan no.handphone" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
							<div class="d-flex align-items-center mt-1">
								<div class="custom-control custom-radio mr-4">
									<input type="radio" id="jk_pas1" name="jk_pas" class="custom-control-input" value="Laki-laki" checked>
									<label class="custom-control-label" for="jk_pas1" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
								</div>
								<div class="custom-control custom-radio">
									<input type="radio" id="jk_pas2" name="jk_pas" class="custom-control-input" value="Perempuan">
									<label class="custom-control-label" for="jk_pas2" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
							<select class="form-control custom-select" name="agama" id="agama" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="">Pilih agama pasien</option>
								<option value="Islam">Islam</option>
								<option value="Kristen">Kristen</option>
								<option value="Katolik">Katolik</option>
								<option value="Hindu">Hindu</option>
								<option value="Budha">Budha</option>
								<option value="Konghuchu">Konghuchu</option>
							</select>
						</div>
						<div class="col-md-6 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
							<select class="form-control custom-select" name="pekerjaan" id="pekerjaan" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
								<option value="">Pilih pekerjaan pasien</option>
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
								<option value="Lainnya">Lainnya</option>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-2">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
							<input type="text" class="form-control" name="alm_pas" id="alm_pas" placeholder="Masukkan alamat pasien" required style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group mb-3">
							<label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat</label>
							<input type="text" class="form-control" name="alergi" id="alergi" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
						</div>
					</div>
					
					<div class="text-right mt-1">
						<button type="submit" class="btn btn-primary" id="tombol_simpan" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Tambah</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal cari data pasien Asuransi -->
<div class="modal fade" id="modal_pasien_asuransi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
  	<div class="modal-content">
  		<div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-users"></i> Data Pasien Asuransi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
  		</div>
  		<div class="modal-body">
    		<table id="tabel_dataobat" class="table table-striped display">
          <thead>
            <tr>
              <th>Nama Pasien</th>
              <th>Alamat</th>
              <th>NIK</th>
              <th>TTL</th>
              <th>JK</th>
              <th>Agama</th>
              <th>Pekerjaan</th>
              <th>Jenis Asuransi</th>
              <th>Opsi</th>
            </tr>
          </thead>
      		<tbody>
            <?php 
            require_once "koneksi.php";
            $query_tampil = "SELECT * FROM tbl_pasien_asuransi ORDER BY nm_pasien ASC";
            $sql_tampil = mysqli_query($conn, $query_tampil) or die ($conn->error);
                while($data = mysqli_fetch_array($sql_tampil)) {
             ?>
            <tr>
              <td><button class="btn btn-link" style="padding: 4px; font-size: 11px; text-align: left;"  title="Pilih Pasien" id="tombol_pilihpasien" name="tombol_pilihpasien" data-dismiss="modal"
                data-nama="<?php echo $data['nm_pasien']; ?>"
                data-alamat="<?php echo $data['alamat_pas']; ?>"
                data-no_ktp="<?php echo $data['no_ktp']; ?>"
                data-tpt_lahir="<?php echo $data['tempat_lahir']; ?>"
                data-tgl_lahir="<?php echo $data['tanggal_lahir']; ?>"
                data-jk="<?php echo $data['jk_pas']; ?>"
                data-alamat="<?php echo $data['alamat_pas']; ?>"
                data-agama="<?php echo $data['agama']; ?>"
                data-pekerjaan="<?php echo $data['pekerjaan']; ?>"                      
                  ><?php echo $data['nm_pasien']; ?></button></td>
              <td><?php echo $data['alamat_pas']; ?></td>
              <td><?php echo $data['no_ktp']; ?></td>
              <td><?php echo $data['tempat_lahir']; ?>, <?php echo date('d-m-Y',strtotime($data['tanggal_lahir'])); ?></td>
              <td><?php echo $data['jk_pas']; ?></td>
              <td><?php echo $data['agama']; ?></td>
              <td><?php echo $data['pekerjaan']; ?></td>
              <td><?php echo $data['asuransi_pas']; ?></td>
              <td class="td-opsi">
                <button class="btn-transition btn btn-outline-dark btn-sm" title="Pilih Obat" id="tombol_pilihpasien" name="tombol_pilihpasien" data-dismiss="modal"
                    data-nama="<?php echo $data['nm_pasien']; ?>"
                    data-alamat="<?php echo $data['alamat_pas']; ?>"
                    data-no_ktp="<?php echo $data['no_ktp']; ?>"
                    data-tpt_lahir="<?php echo $data['tempat_lahir']; ?>"
                    data-tgl_lahir="<?php echo $data['tanggal_lahir']; ?>"
                    data-jk="<?php echo $data['jk_pas']; ?>"
                    data-alamat="<?php echo $data['alamat_pas']; ?>"
                    data-agama="<?php echo $data['agama']; ?>"
                    data-pekerjaan="<?php echo $data['pekerjaan']; ?>"
                > Pilih
                </button>
              </td>
            </tr>
        		<?php } ?>
     			</tbody>
    		</table>
  		</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
			</div>
  	</div>
	</div>
</div>
<!-- Modal cari wilayah -->
<!-- <div class="modal fade" id="modal_datawilayah" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    	<div class="modal-header">
	      <h5 class="modal-title" id="exampleModalLabel">Data Wilayah</h5>
	      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	        <span aria-hidden="true">&times;</span>
	      </button>
    	</div>
    	<div class="modal-body">
  			<div class="row" style="padding: 0 16px;">
          <div class="col-md-12 vertical-form">
            <div class="row data-pengobatan">
              <div class="position-relative form-group col-md-6">
                <label for="kode_id" class="">Cari Nama Desa, Kecamatan (tekan Enter) </label>
                <div class="input-group input-group-sm">
                	<input type="text" class="form-control form-control-sm" id="search"   >
                </div>
              </div>
            </div>
            <div class="position-relative form-group col-md-12">
              <ul id="result"></ul>
            </div>
          </div>
    		</div>
    	</div>
		</div>
	</div>
</div> -->

<script src="js/count.js"></script>

<script type="text/javascript">
    $(document).ready(function(){         
         function search(){
	         var desa=$("#search").val();
	         var kec=$("#search").val();
	         var kab_kota=$("#search").val();
	         var provinsi=$("#search").val();
	         var poscode=$("#search").val();

          if(desa!=""){
            $("#result").html("<img src='img/ajax-loader.gif'/>");
             $.ajax({
                type:"post",
                url:"ajax/searchwilayah.php",
                data:"desa="+desa+"&kec="+kec+"&kab_kota="+kab_kota+"&provinsi="+provinsi+"&poscode="+poscode,
                success:function(data){
                    $("#result").html(data);
                    $("#search").val("");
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
	});
});
</script>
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
	function reset_form() {
		$("#nama_pas").val("");
		$("#nik").val("");
		$("#no_hp").val("");
		$("#pekerjaan").val("");
		$("#alm_pas").val("");
		$("#tpt_lahir").val("");
		$("#tlahir_pas").val("");
		$("#agama").val("");
        $("#alergi").val("");
	}

	$("#tombol_reset").click(function() {
		reset_form();
		document.getElementById("nama_pas").focus();
	});

	$("#simpan_pasien").on("submit", function(event){
        event.preventDefault();
		var nama_pas = $("#nama_pas").val();
		var tgl_lahir = $("#tlahir_pas").val();
		var tpt_lahir = $("#tpt_lahir").val();
		var pekerjaan = $("#pekerjaan").val();
		var no_hp = $("#no_hp").val();
		var alm_pas = $("#alm_pas").val();
		var nomor_rm = $("#nomor_rm").val();
		var nik = $("#nik").val();
		var alergi = $("#alergi").val();
		var agama = $("#agama").val();
		var jk = document.querySelector('input[name="jk_pas"]:checked').value;
		
		// Animasi tombol loading
		var btnSimpan = $("#tombol_simpan");
		var originalText = btnSimpan.html();
		btnSimpan.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...').prop("disabled", true);

        $.ajax({
            type: "POST",
            url: "ajax/simpan_pasien.php",
            data: "nama_pas="+nama_pas+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&pekerjaan="+pekerjaan+"&alm_pas="+alm_pas+"&nomor_rm="+nomor_rm+"&nik="+nik+"&no_hp="+no_hp+"&alergi="+alergi+"&agama="+agama,
            success: function(hasil) {
                if(hasil=="berhasil") {
                    btnSimpan.html(originalText).prop("disabled", false);
                    flashSnackbar("Data Berhasil Disimpan", "success", "?page=daftar_pasien&id="+nomor_rm);
                } else if(hasil=="gagal") {
                    btnSimpan.html(originalText).prop("disabled", false);
                    showSnackbar("Data Gagal Disimpan", "error")
                }
            }
        });  
	});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		var maxChars = $("#nik");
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
	$(document).ready(function() {
		if ($.fn.select2) {
			$('.select2-custom').select2({
				width: '100%',
				minimumResultsForSearch: Infinity // Sembunyikan kotak pencarian agar murni seperti dropdown biasa
			});
		}
	});
</script>
