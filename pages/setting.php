<style>
    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }
    
    .dl-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 16px; }

    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 16px; }
    .dl-card-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 16px; }
    .dl-card-title { font-size: 16px; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px;}

    .dl-btn-primary {
        background: #007bff; border: 1px solid #0069d9; border-radius: 6px;
        padding: 6px 16px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;
    }
    .dl-btn-primary:hover { background: #0069d9; color: #ffffff; text-decoration: none; }

    .preview {
        display: block; width: 60px; height: 60px;
        border: 2px dashed #cbd5e1; border-radius: 6px;
        overflow: hidden; background: #f8fafc;
        display: flex; align-items: center; justify-content: center;
    }
    .preview img { object-fit: contain; width: 100%; height: 100%; }
</style>

<div style="padding: 16px 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Pengaturan Aplikasi ERM</div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="dl-card">
                <div class="dl-card-header">
                    <h3 class="dl-card-title"><i class="fas fa-cog" style="color: #64748b;"></i> Konfigurasi Data Klinik</h3>
                </div>

                <form method="post" id="submit_file" action="" enctype="multipart/form-data">
                    <input type="hidden" name="id_klinik" id="id_klinik" value="<?php echo $id_klinik; ?>">
                    
                    <div class="row">
                        <div class="col-md-4 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Klinik</label>
                            <input type="text" class="form-control form-control-sm" name="nm_klinik" id="nm_klinik" value="<?php echo $nama_klinik; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                        <div class="col-md-4 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nomor HP / Telepon</label>
                            <input type="text" class="form-control form-control-sm" name="no_hp" id="no_hp" value="<?php echo $no_hp; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                        <div class="col-md-4 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">E-Mail Klinik</label>
                            <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?php echo $email; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Alamat Lengkap</label>
                            <input type="text" class="form-control form-control-sm" name="alm_klinik" id="alm_klinik" value="<?php echo $alamat_klinik; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Kabupaten / Kota</label>
                            <input type="text" class="form-control form-control-sm" name="kab" id="kab" value="<?php echo $kab; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Dokter 1</label>
                            <input type="text" class="form-control form-control-sm" name="dokter1" id="dokter1" value="<?php echo $dokter1; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                        <div class="col-md-3 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">SIP Dokter 1</label>
                            <input type="text" class="form-control form-control-sm" name="sip1" id="sip1" value="<?php echo $sip1; ?>" required style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                        <div class="col-md-3 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Nama Dokter 2</label>
                            <input type="text" class="form-control form-control-sm" name="dokter2" id="dokter2" value="<?php echo $dokter2; ?>" style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                        <div class="col-md-3 form-group mb-2">
                            <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">SIP Dokter 2</label>
                            <input type="text" class="form-control form-control-sm" name="sip2" id="sip2" value="<?php echo $sip2; ?>" required style="border: 1px solid #e5e7eb; box-shadow: none;">
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label style="font-size: 12px; font-weight: 500; color: #111827; margin-bottom: 4px;">Logo Klinik</label>
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="preview">
                                    <img src="images/logoklinik.png" id="img" alt="Preview">
                                </div>
                            </div>
                            <div class="col">
                                <input type="file" name="fileImg" id="fileImg" class="form-control form-control-sm" style="border: 1px solid #e5e7eb; box-shadow: none; padding: 3px; height: auto;">
                                <p style="font-size: 11px; color: #64748b; margin-top: 4px; margin-bottom: 0;"><i class="fas fa-info-circle"></i> File harus berekstensi <b>.png</b></p>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 16px; border-top: 1px solid #f1f5f9; padding-top: 16px; text-align: right;">
                        <button type="submit" class="dl-btn-primary" id="submitButtom"><i class="fas fa-save"></i> Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    // Preview
    fileImg.onchange = evt => {
        const [file] = fileImg.files
        if (file) {
            img.src = URL.createObjectURL(file)
        }
    }
    
    // Submit
    $(document).ready(function(){
        $("#submit_file").on('submit', function(e){
            e.preventDefault();
            $.ajax({
                url: 'ajax/setting_klinik.php',
                type: 'post',
                data: new FormData(this),
                contentType: false,
                processData: false,
                success:function(response){
                    if(response == "Success"){
                        flashSnackbar("Data Pengaturan Berhasil Disimpan", "success", "?page=setting");
                    }
                    else if(response == "Invalid Extension"){
                        showSnackbar("Ekstensi gambar tidak valid. Gunakan PNG.", "error");
                    }
                    else{
                        Swal.fire('Peringatan', 'Silakan lengkapi formulir dengan benar', 'warning');
                    }
                }
            });
        });
    });
</script>
