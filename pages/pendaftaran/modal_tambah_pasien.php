<!-- Modal Tambah Data Pasien Baru -->
<div class="modal fade" id="modalTambahPasien" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 650px;">
        <div class="modal-content" style="border-radius: 12px; border: none; padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="modal-title m-0" style="font-weight: 600; font-size: 17px; color: #111827;">Tambah Data Pasien Baru</h5>
                <button type="button" class="close m-0 p-0" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <?php
                    // Logic to auto-generate No. RM (Same as old form_tmbdatapasien.php)
                    $carikode = mysqli_query($conn, "SELECT MAX(nomor_rm) as kodeTerbesar FROM tbl_pasien ") ;
                    $datakode = mysqli_fetch_array($carikode);
                    $nomor_rm = $datakode['kodeTerbesar'];
                    $urutan = (int) substr($nomor_rm, 0, 6);
                    $urutan = $urutan + 1;
                    $nomor_rm_baru = sprintf("%06s", $urutan);
                ?>
                <form id="form_simpan_pasien_baru" autocomplete="off">
                    <div class="row">
                        <!-- Nama Pasien & Cari Asuransi -->
                        <div class="col-md-12 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Pasien</label>
                            <div class="input-group" style="height: 34px; position: relative;">
                                <input type="text" class="form-control" id="new_nama_pas" placeholder="Masukkan nama pasien" style="border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: 100%;">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-primary" id="btn_cari_pasien_asuransi" style="border-radius: 0 6px 6px 0; font-size: 12px; font-weight: 500; padding: 0 16px; height: 100%; background-color: #007bff; border: none; color: white; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user-check mr-1"></i> Cek Asuransi
                                    </button>
                                </div>
                                <div id="dropdown_hasil_asuransi" style="display:none; position:absolute; top:100%; left:0; width:100%; z-index:9999; background:#fff; border:1px solid #e2e8f0; border-radius:0 0 6px 6px; border-top:none; max-height:250px; overflow-y:auto; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- NIK -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">NIK (Nomor KTP)</label>
                            <input type="text" class="form-control" id="new_nik" placeholder="Masukkan 16 digit NIK" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                        <!-- No. RM -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. RM</label>
                            <input type="text" class="form-control" id="new_nomor_rm" value="<?php echo $nomor_rm_baru; ?>" readonly style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto; background-color: #f8fafc;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tempat Lahir -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tempat Lahir</label>
                            <input type="text" class="form-control" id="new_tpt_lahir" placeholder="Tempat Lahir" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                        <!-- Tanggal Lahir -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="new_tlahir_pas" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- No HP -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">No. Handphone Pasien</label>
                            <input type="text" class="form-control" id="new_no_hp" placeholder="Masukkan no.handphone" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                        <!-- Jenis Kelamin -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px; display: block;">Jenis Kelamin</label>
                            <div class="d-flex align-items-center mt-1">
                                <div class="custom-control custom-radio mr-4">
                                    <input type="radio" id="new_jk_pas1" name="new_jk_pas" class="custom-control-input" value="Laki-laki" checked>
                                    <label class="custom-control-label" for="new_jk_pas1" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Laki-Laki</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="new_jk_pas2" name="new_jk_pas" class="custom-control-input" value="Perempuan">
                                    <label class="custom-control-label" for="new_jk_pas2" style="font-size: 12px; font-weight: 400; color: #111827; padding-top: 2px;">Perempuan</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Agama -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Agama</label>
                            <select class="form-control custom-select" id="new_agama" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
                                <option value="">Pilih agama pasien</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Konghuchu">Konghuchu</option>
                            </select>
                        </div>
                        <!-- Pekerjaan -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Pekerjaan Pasien</label>
                            <select class="form-control custom-select" id="new_pekerjaan" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 0 20px 0 10px; box-shadow: none; height: 34px; line-height: 34px; font-family: Arial, Helvetica, sans-serif; -webkit-appearance: none; background: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>') no-repeat right 10px center; background-size: 14px;">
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
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Alamat -->
                        <div class="col-md-12 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Pasien</label>
                            <input type="text" class="form-control" id="new_alm_pas" placeholder="Masukkan alamat pasien" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Alergi -->
                        <div class="col-md-12 form-group mb-3">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alergi Obat</label>
                            <input type="text" class="form-control" id="new_alergi" placeholder="Masukkan alergi (Jika ada)" style="border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; padding: 6px 10px; box-shadow: none; height: auto;">
                        </div>
                    </div>

                    <div class="text-right mt-1">
                        <button type="submit" class="btn btn-primary" style="background-color: #0ea5e9; border: none; border-radius: 6px; padding: 6px 20px; font-size: 13px; font-weight: 500;">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $("#form_simpan_pasien_baru").on("submit", function(event){
        event.preventDefault();
        var nama_pas = $("#new_nama_pas").val();
        var tgl_lahir = $("#new_tlahir_pas").val();
        var tpt_lahir = $("#new_tpt_lahir").val();
        var pekerjaan = $("#new_pekerjaan").val();
        var no_hp = $("#new_no_hp").val();
        var alm_pas = $("#new_alm_pas").val();
        var nomor_rm = $("#new_nomor_rm").val();
        var nik = $("#new_nik").val();
        var alergi = $("#new_alergi").val();
        var agama = $("#new_agama").val();
        var jk = document.querySelector('input[name="new_jk_pas"]:checked').value;

        if(nama_pas=="") {
            $("#new_nama_pas").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi nama pasien', 'warning');
        } else if (tgl_lahir=="") {
            $("#new_tlahir_pas").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong isi tanggal lahir Pasien', 'warning');
        } else if (tgl_lahir.split('-')[0].length > 4) {
            $("#new_tlahir_pas").focus();
            Swal.fire('Format Salah', 'Tahun tidak boleh lebih dari 4 digit', 'warning');
        } else if (nomor_rm=="") {
            $("#new_nomor_rm").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi nomor RM', 'warning');
        } else if (alm_pas=="") {
            $("#new_alm_pas").focus();
            Swal.fire('Data Belum Lengkap', 'Maaf, tolong lengkapi alamat pasien', 'warning');
        } else {            
            $.ajax({
                type: "POST",
                url: "ajax/simpan_pasien.php",
                data: "nama_pas="+nama_pas+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&pekerjaan="+pekerjaan+"&alm_pas="+alm_pas+"&nomor_rm="+nomor_rm+"&nik="+nik+"&no_hp="+no_hp+"&alergi="+alergi+"&agama="+agama,
                success: function(hasil) {
                    var res = hasil.trim().split('|');
                    if(res[0] == "berhasil") {
                        var final_nomor_rm = res[1] || nomor_rm;
                        showSnackbar('success', 'Data Berhasil Disimpan');
                        
                        // Close modal and refresh or open registration modal directly
                        $('#modalTambahPasien').modal('hide');
                        
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        var errorMsg = res[1] || hasil;
                        showSnackbar("error", "Data Gagal Disimpan: " + errorMsg.replace("gagal|", ""));
                        
                        // Kembalikan teks asli tombol submit
                        var btn = $("#form_simpan_pasien_baru button[type='submit']");
                        if (btn.data('original-text')) {
                            btn.html(btn.data('original-text'));
                            btn.removeData('original-text');
                            btn.prop('disabled', false);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    if (typeof showSnackbar !== 'undefined') {
                        showSnackbar("error", "Terjadi kesalahan jaringan/server: " + error);
                    } else {
                        alert("Terjadi kesalahan jaringan/server: " + error);
                    }
                    // Kembalikan teks asli tombol submit
                    var btn = $("#form_simpan_pasien_baru button[type='submit']");
                    if (btn.data('original-text')) {
                        btn.html(btn.data('original-text'));
                        btn.removeData('original-text');
                        btn.prop('disabled', false);
                    }
                }
            });
        }
    });
</script>
