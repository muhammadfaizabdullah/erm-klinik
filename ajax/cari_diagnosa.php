<?php
error_reporting(0);
include "../koneksi.php";
$code=$_POST["code"];
$diagnosa=$_POST["diagnosa"];
$id_icd =$_POST["id_icd"];    
$hasil = "SELECT * FROM tbl_icd10 where code like '%$code%' OR diagnosa like '%$diagnosa%' LIMIT 20";
$found = mysqli_query($conn, $hasil);

if(mysqli_num_rows($found) > 0) {
    while($data = mysqli_fetch_array($found)) {       
        echo '
        <div class="search-card">
            <div class="search-card-info">
                <h6>'.$data['diagnosa'].'</h6>
                <div class="search-card-meta">
                    <span><i class="fas fa-barcode"></i> Code: '.$data['code'].'</span>
                    <span><i class="fas fa-notes-medical"></i> Desc: '.$data['deskripsi'].'</span>
                </div>
            </div>
            <div>
                <button class="search-card-btn" title="pilih" name="tombol_daftar_diagnosa" data-dismiss="modal"
                data-diagnosa="'.$data['diagnosa'].'">Pilih</button>
            </div>
        </div>';
    }       
} else {
    echo "<center><i>Tidak ada jenis diagnosa yang ditemukan ....!!</i></center>";
}
?>
<script>
$("button[name='tombol_daftar_diagnosa']").click(function() {
    var diagnosa = $(this).data('diagnosa');
    
    if($("#diagnosa").length) { $("#diagnosa").val(diagnosa); }
    if($("#edit_diagnosa").length) { $("#edit_diagnosa").val(diagnosa); }
    
    $("#modal_diagnosa").modal("hide");
});
</script>