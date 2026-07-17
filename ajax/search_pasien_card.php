<?php
include "../koneksi.php";

$nama_pas = $_POST["nama_pas"];
$nomor_rm = $_POST["nomor_rm"];
$no_hp = $_POST["no_hp"];
$nik = $_POST["nik"];

$result = "SELECT * FROM tbl_pasien WHERE nama_pas LIKE '%$nama_pas%' OR nomor_rm LIKE '%$nomor_rm%' OR no_hp LIKE '%$no_hp%' OR nik LIKE '%$nik%' LIMIT 50";
$found = mysqli_query($conn, $result);

if (mysqli_num_rows($found) > 0) {
    while ($data = mysqli_fetch_array($found)) {
        ?>
        <div class="card mb-3 shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0" style="font-weight: 700; color: #1e293b; font-size: 15px;"><?php echo $data['nama_pas']; ?></h6>
                    <button class="btn btn-primary btn-sm tombol_daftar_modal" 
                            style="border-radius: 50px; font-weight: 600; font-size: 13px; padding: 0 20px; height: 32px; display: inline-flex; align-items: center; justify-content: center; background-color: #007bff; border: none;"
                            data-id="<?php echo $data['id_pas']; ?>"
                            data-nama="<?php echo $data['nama_pas']; ?>"
                            data-rm="<?php echo $data['nomor_rm']; ?>"
                            data-nik="<?php echo $data['nik']; ?>"
                            data-jk="<?php echo $data['jk_pas']; ?>"
                            data-tempat_lahir="<?php echo $data['tpt_lahir']; ?>"
                            data-tgl_lahir="<?php echo $data['lhr_pas']; ?>"
                            data-nohp="<?php echo $data['no_hp']; ?>"
                            data-alamat="<?php echo $data['alm_pas']; ?>"
                            data-agama="<?php echo $data['agama']; ?>"
                            data-pekerjaan="<?php echo $data['pekerjaan']; ?>"
                            data-alergi="<?php echo $data['alergi']; ?>"
                            >
                        Daftarkan
                    </button>
                </div>
                <div class="mb-2 text-muted" style="font-size: 13px;">
                    <span><?php echo $data['nomor_rm']; ?></span> &bull; 
                    <span><?php echo $data['nik']; ?></span> &bull; 
                    <span><?php echo $data['jk_pas']; ?></span>
                </div>
                <div class="row text-muted" style="font-size: 13px;">
                    <div class="col-12 mb-1">
                        <i class="far fa-calendar-alt mr-2" style="width: 16px;"></i> <?php echo $data['tpt_lahir'] . ', ' . date('d-m-Y', strtotime($data['lhr_pas'])); ?>
                        &nbsp;&nbsp;&nbsp;
                        <i class="fas fa-phone-alt mr-2 ml-2" style="width: 16px;"></i> <?php echo $data['no_hp']; ?>
                    </div>
                    <div class="col-12">
                        <i class="fas fa-map-marker-alt mr-2" style="width: 16px;"></i> <?php echo $data['alm_pas']; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo "<div class='text-center text-danger py-4' style='font-size:14px;'>Pasien tidak ditemukan / belum terdaftar ...!!!</div>";
}
?>

<script>
    $(".tombol_daftar_modal").click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var rm = $(this).data('rm');
        var nik = $(this).data('nik');
        var jk = $(this).data('jk');
        var tempat_lahir = $(this).data('tempat_lahir');
        var tgl_lahir = $(this).data('tgl_lahir');
        var nohp = $(this).data('nohp');
        var alamat = $(this).data('alamat');
        
        var agama = $(this).data('agama');
        var pekerjaan = $(this).data('pekerjaan');
        var alergi = $(this).data('alergi');

        // Close search modal
        $('#modalCariPasien').modal('hide');
        
        // Open Registration Modal
        $('#modalDaftarAntrian').modal('show');

        // Populate Registration Modal fields
        $('#reg_id_pas').val(id);
        $('#reg_nama_pas').text(nama);
        $('#reg_nomor_rm').text(rm);
        $('#reg_nik').text(nik);
        $('#reg_jk_pas').text(jk);
        $('#reg_tempat_lahir').text(tempat_lahir);
        
        // Format date for display
        var tglParts = tgl_lahir.split('-');
        var displayDate = tglParts[2] + '-' + tglParts[1] + '-' + tglParts[0];
        $('#reg_lhr_pas').text(displayDate);
        
        $('#reg_no_hp').text(nohp);
        $('#reg_alm_pas').text(alamat);

        // Pre-select form dropdowns if they match
        $('#reg_form_nama_pas').val(nama);
        $('#reg_form_nomor_rm').val(rm);
        $('#reg_form_nik').val(nik);
        $('#reg_form_jk_pas').val(jk);
        $('#reg_form_tpt_lahir').val(tempat_lahir);
        $('#reg_form_tlahir_pas').val(tgl_lahir);
        $('#reg_form_no_hp').val(nohp);
        $('#reg_form_alm_pas').val(alamat);
        
        if (agama) $('#reg_form_agama').val(agama);
        if (pekerjaan) $('#reg_form_pekerjaan').val(pekerjaan);
        if (alergi) $('#reg_form_alergi').val(alergi);
        
    });
</script>
