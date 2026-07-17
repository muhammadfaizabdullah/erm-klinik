<!-- Modal Pendaftaran Pasien Baru (Antrian) -->
<div class="modal fade" id="modalDaftarAntrian" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 800px;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title" style="font-weight: 600; font-size: 18px; color: #0f172a;">Pendaftaran Pasien Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 24px;">&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 pt-3 pb-3">
                
                <?php 
                    $tgl_daftar = gmdate("Y-m-d", time() + 60 * 60 * 7);
                    $hari= substr($tgl_daftar, 8, 2);
                    $bulan = substr($tgl_daftar, 5, 2);
                    $tahun = substr($tgl_daftar, 0, 4);
                    $tgl = $tahun.$bulan.$hari;
                    $carikode = mysqli_query($conn, "SELECT MAX(no_daftar) FROM tbl_daftarpasien WHERE tgl_daftar = '$tgl_daftar'") or die (mysqli_error($conn));
                    $datakode = mysqli_fetch_array($carikode);
                    if($datakode && $datakode[0]) {
                        $nilaikode = substr($datakode[0], 13);
                        $kode = (int) $nilaikode;
                        $kode = $kode + 1;
                        $no_daftar = "REG/".$tgl."/".str_pad($kode, 3, "0", STR_PAD_LEFT);
                    } else {
                        $no_daftar = "REG/".$tgl."/001";
                    }

                    // Ambil no antrian terakhir hari ini
                    require_once "nomor-antrian/koneksi.php";
                    $query_antri = mysqli_query($mysqli, "SELECT max(no_antrian) as nomor_terakhir FROM tbl_antrian WHERE tanggal='$tgl_daftar'") or die('Error : ' . mysqli_error($mysqli));
                    $data_antri = mysqli_fetch_assoc($query_antri);
                    $no_antrian = $data_antri['nomor_terakhir'] + 1;
                ?>

                <!-- Detail Pendaftaran -->
                <div class="mb-3">
                    <h6 style="font-weight: 700; color: #0f172a; font-size: 15px; margin-bottom: 8px;">Detail Pendaftaran</h6>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 13px;">
                        <span style="color: #94a3b8;">Nomor Registrasi</span>
                        <span style="font-weight: 600; color: #1e293b;"><?php echo $no_daftar; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 13px;">
                        <span style="color: #94a3b8;">Tanggal Registrasi</span>
                        <span style="font-weight: 600; color: #1e293b;"><?php echo date("d-m-Y", strtotime($tgl_daftar)); ?></span>
                    </div>
                </div>

                <!-- Informasi Pasien Card -->
                <div class="card mb-3 shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0; background-color: #fafafa;">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0" style="font-weight: 700; color: #0f172a; font-size: 15px;">Informasi Pasien</h6>
                            <div>
                                <span class="badge badge-warning text-danger px-2 py-1 mr-2" style="background-color: #ffedd5; border: 1px solid #fdba74; font-weight: 500;">Belum Diperiksa</span>
                                <span class="badge badge-warning text-warning px-2 py-1" style="background-color: #fef3c7; border: 1px solid #fcd34d; font-weight: 500; color: #b45309 !important;">Belum Bayar</span>
                            </div>
                        </div>
                        <div class="row" style="font-size: 13px; color: #475569;">
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">Nama</div>
                                <div style="font-weight: 600; color: #1e293b;" id="reg_nama_pas">-</div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">Tempat Lahir</div>
                                <div style="font-weight: 500; color: #1e293b;"><span id="reg_tempat_lahir">-</span>, <span id="reg_lhr_pas">-</span></div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">No. RM</div>
                                <div style="font-weight: 500; color: #1e293b;" id="reg_nomor_rm">-</div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">No. Handphone</div>
                                <div style="font-weight: 500; color: #1e293b;" id="reg_no_hp">-</div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">NIK (Nomor KTP)</div>
                                <div style="font-weight: 500; color: #1e293b;" id="reg_nik">-</div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">Alamat</div>
                                <div style="font-weight: 500; color: #1e293b;" id="reg_alm_pas">-</div>
                            </div>
                            <div class="col-md-6 mb-1 d-flex">
                                <div style="width: 120px; color: #94a3b8;">Jenis Kelamin</div>
                                <div style="font-weight: 500; color: #1e293b;" id="reg_jk_pas">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="form_simpan_pendaftaran" autocomplete="off">
                    <!-- Hidden fields required for registration -->
                    <input type="hidden" id="reg_form_id_pas">
                    <input type="hidden" id="reg_form_nama_pas">
                    <input type="hidden" id="reg_form_nomor_rm">
                    <input type="hidden" id="reg_form_nik">
                    <input type="hidden" id="reg_form_jk_pas">
                    <input type="hidden" id="reg_form_tpt_lahir">
                    <input type="hidden" id="reg_form_tlahir_pas">
                    <input type="hidden" id="reg_form_no_hp">
                    
                    <input type="hidden" id="reg_no_daftar" value="<?php echo $no_daftar; ?>">
                    <input type="hidden" id="reg_tgl_daftar" value="<?php echo gmdate("Y-m-d", time() + 60 * 60 * 7); ?>">
                    <input type="hidden" id="reg_tgl_periksa" value="<?php echo gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7); ?>">
                    <input type="hidden" id="reg_number_antrian" value="<?php echo number_format($no_antrian, 0, '', '.'); ?>">
                    <input type="hidden" id="reg_status_rawat" value="Belum diperiksa">
                    <input type="hidden" id="reg_status_bayar" value="Belum Bayar">
                    <input type="hidden" id="reg_status_obat" value="Belum dilayani">

                    <div class="row">
                        <!-- Agama -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Agama</label>
                            <select class="form-control custom-select" id="reg_form_agama" >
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
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Pekerjaan Pasien</label>
                            <select class="form-control custom-select" id="reg_form_pekerjaan" >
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

                    <!-- Alamat -->
                    <div class="row">
                        <div class="col-md-12 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Alamat Pasien</label>
                            <input type="text" class="form-control" id="reg_form_alm_pas" placeholder="Masukkan alamat pasien" >
                        </div>
                    </div>

                    <div class="row">
                        <!-- Poli -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Poli</label>
                            <select class="form-control custom-select" id="reg_form_id_poli" >
                                <option value="">-- Pilih Poli --</option>
                                <?php
                                $query_poli = mysqli_query($conn, "SELECT * FROM tbl_poli ORDER BY nama_poli ASC");
                                while ($dpoli = mysqli_fetch_array($query_poli)) {
                                ?>
                                <option value="<?=$dpoli['id_poli'];?>"><?php echo $dpoli['nama_poli'];?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <!-- Dokter -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Dokter</label>
                            <select class="form-control custom-select" id="reg_form_nm_dokter" >
                                <option value="">-- Pilih Poli Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Cara Bayar -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Cara Bayar Pasien</label>
                            <select class="form-control custom-select" id="reg_form_asuransi_pas" >
                                <?php
                                $query_cb = mysqli_query($conn, "SELECT * FROM cara_bayar");
                                while ($dataku = mysqli_fetch_array($query_cb)) {
                                ?>
                                <option value="<?=$dataku['cara_bayar'];?>"><?php echo $dataku['cara_bayar'];?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <!-- Cara Masuk -->
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Cara Masuk</label>
                            <select class="form-control custom-select" id="reg_form_cara_masuk" >
                                <option value="Datang Sendiri">Datang Sendiri</option>
                                <option value="Faskes Lain">Kiriman Faskes Lain</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Aksi Admin -->
                        <div class="col-md-12 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Aksi Admin</label>
                            <select class="form-control custom-select" id="reg_form_status_masuk" >
                                <option value="daftar">Proses Pendaftaran</option>
                                <option value="rawat">Proses Perawatan Pasien</option>
                            </select>
                        </div>
                    </div>

                    <!-- Alergi -->
                    <div class="row">
                        <div class="col-md-12 form-group mb-2">
                            <label style="font-size: 14px; font-weight: 500; color: #1e293b;">Alergi Obat</label>
                            <input type="text" class="form-control" id="reg_form_alergi" placeholder="Masukkan alergi (Jika ada)" >
                        </div>
                    </div>

                    <div class="text-right mt-2">
                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500; background-color: #0ea5e9; border: none;">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $("#form_simpan_pendaftaran").on("submit", function(event){
        event.preventDefault();
        
        var id_pas = $("#reg_form_id_pas").val(); // will be populated or null
        // Fallback for new patients without id_pas
        var no_daftar = $("#reg_no_daftar").val();
        var tgl_daftar = $("#reg_tgl_daftar").val();
        var tgl_periksa = $("#reg_tgl_periksa").val();
        var nama_pas = $("#reg_form_nama_pas").val();
        var nik = $("#reg_form_nik").val();
        var tgl_lahir = $("#reg_form_tlahir_pas").val();
        var tpt_lahir = $("#reg_form_tpt_lahir").val();
        var alergi = $("#reg_form_alergi").val();
        var agama = $("#reg_form_agama").val();
        var asuransi_pas = $("#reg_form_asuransi_pas").val();
        var pekerjaan = $("#reg_form_pekerjaan").val();
        var no_hp = $("#reg_form_no_hp").val();
        var alm_pas = $("#reg_form_alm_pas").val();
        var nomor_rm = $("#reg_form_nomor_rm").val();
        var id_poli = $("#reg_form_id_poli").val();
        var nm_dokter = $("#reg_form_nm_dokter").val();
        var nomor_antri = $("#reg_number_antrian").val();
        var status_masuk = $("#reg_form_status_masuk").val();
        var cara_masuk = $("#reg_form_cara_masuk").val();
        var jk = $("#reg_form_jk_pas").val();
        var status_rawat = $("#reg_status_rawat").val();
        var status_bayar = $("#reg_status_bayar").val();
        var status_obat = $("#reg_status_obat").val();

        if (asuransi_pas=="") {
            $("#reg_form_asuransi_pas").focus();
            Swal.fire('Data Belum Lengkap', 'maaf, tolong isi jenis pembiayaan pasien', 'warning');
        } else if (pekerjaan=="") {
            $("#reg_form_pekerjaan").focus();
            Swal.fire('Data Belum Lengkap', 'maaf, tolong isi pekerjaan pasien', 'warning');
        } else if (alm_pas=="") {
            $("#reg_form_alm_pas").focus();
            Swal.fire('Data Belum Lengkap', 'maaf, tolong isi alamat Pasien', 'warning');
        } else if (id_poli=="") {
            $("#reg_form_id_poli").focus();
            Swal.fire('Data Belum Lengkap', 'maaf, tolong pilih Poli', 'warning');
        } else if (nm_dokter=="") {
            $("#reg_form_nm_dokter").focus();
            Swal.fire('Data Belum Lengkap', 'maaf, tolong pilih Dokter', 'warning');
        } else {
            Swal.fire({
              title: 'Apakah Anda Yakin?',
              text: 'Akan mendaftarkan pasien ini ?',
              type: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#0ea5e9',
              cancelButtonColor: '#ef4444',
              confirmButtonText: 'Ya',
              cancelButtonText: 'Batal',
              reverseButtons: true
            }).then((ya) => {
              if (ya.value) {
                $.ajax({
                  type: "POST",
                  url: "ajax/daftar_pasien.php",
                  data: "no_daftar="+no_daftar+"&tgl_daftar="+tgl_daftar+"&tgl_periksa="+tgl_periksa+"&nama_pas="+nama_pas+"&nik="+nik+"&jk="+jk+"&tpt_lahir="+tpt_lahir+"&tgl_lahir="+tgl_lahir+"&asuransi_pas="+asuransi_pas+"&pekerjaan="+pekerjaan+"&alergi="+alergi+"&no_hp="+no_hp+"&alm_pas="+alm_pas+"&nomor_rm="+nomor_rm+"&id_poli="+id_poli+"&nm_dokter="+nm_dokter+"&nomor_antri="+nomor_antri+"&status_masuk="+status_masuk+"&cara_masuk="+cara_masuk+"&status_rawat="+status_rawat+"&status_bayar="+status_bayar+"&status_obat="+status_obat+"&agama="+agama+"&id_pas="+id_pas,
                    success: function(hasil) {
                      var res = hasil.trim().split('|');
                      if(res[0] == "berhasil") {
                        flashSnackbar('Pasien Berhasil Didaftarkan', 'success');
                        
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                      } else {
                        var errorMsg = res[1] || hasil;
                        if (typeof showSnackbar !== 'undefined') {
                            showSnackbar('error', 'Data Gagal Disimpan: ' + errorMsg.replace("gagal|", ""));
                        } else {
                            alert('Data Gagal Disimpan: ' + errorMsg.replace("gagal|", ""));
                        }
                        
                        // Kembalikan teks asli tombol submit
                        var btn = $("#form_simpan_pendaftaran button[type='submit']");
                        if (btn.data('original-text')) {
                            btn.html(btn.data('original-text'));
                            btn.removeData('original-text');
                            btn.prop('disabled', false);
                        }
                      }
                    },
                    error: function(xhr, status, error) {
                      if (typeof showSnackbar !== 'undefined') {
                          showSnackbar('error', "Terjadi kesalahan jaringan/server: " + error);
                      } else {
                          alert("Terjadi kesalahan jaringan/server: " + error);
                      }
                      // Kembalikan teks asli tombol submit
                      var btn = $("#form_simpan_pendaftaran button[type='submit']");
                      if (btn.data('original-text')) {
                          btn.html(btn.data('original-text'));
                          btn.removeData('original-text');
                          btn.prop('disabled', false);
                      }
                    }
                });
              } else {
                  // User clicks Batal on SweetAlert
                  var btn = $("#form_simpan_pendaftaran button[type='submit']");
                  if (btn.data('original-text')) {
                      btn.html(btn.data('original-text'));
                      btn.removeData('original-text');
                      btn.prop('disabled', false);
                  }
              }
            });
        }
    });

    // Event listener untuk memuat dokter berdasarkan poli yang dipilih
    $("#reg_form_id_poli").on("change", function() {
        var id_poli = $(this).val();
        if (id_poli !== "") {
            $.ajax({
                type: "GET",
                url: "ajax/get_dokter_by_poli.php",
                data: { id_poli: id_poli },
                success: function(response) {
                    $("#reg_form_nm_dokter").html(response);
                },
                error: function() {
                    if (typeof showSnackbar !== 'undefined') {
                        showSnackbar('error', "Gagal mengambil data dokter.");
                    } else {
                        alert("Gagal mengambil data dokter.");
                    }
                }
            });
        } else {
            $("#reg_form_nm_dokter").html("<option value=''>-- Pilih Poli Terlebih Dahulu --</option>");
        }
    });
</script>
