<?php
error_reporting(0);
include "../koneksi.php";
$nama_pas=$_POST["nama_pas"];
$nomor_rm=$_POST["nomor_rm"];

$result = "SELECT * FROM tbl_pasien where nama_pas like '%$nama_pas%' OR nomor_rm like '%$nomor_rm%' LIMIT 20";
$found = mysqli_query($conn, $result);    

if(mysqli_num_rows($found) > 0) {
    while($data = mysqli_fetch_array($found)) { 
        echo '
        <div class="search-card">
            <div class="search-card-info">
                <h6>'.$data['nama_pas'].'</h6>
                <div class="search-card-meta">
                    <span>'.$data['nomor_rm'].' &bull; '.$data['no_ktp'].' &bull; '.$data['jk_pas'].'</span><br>
                    <span><i class="far fa-calendar-alt"></i> '.$data['tpt_lahir'].', '.date('d-m-Y', strtotime($data['lhr_pas'])).'</span>
                    <span><i class="fas fa-phone"></i> '.$data['no_hp'].'</span><br>
                    <span><i class="fas fa-map-marker-alt"></i> '.$data['alm_pas'].'</span>
                </div>
            </div>
            <div>
                <button class="search-card-btn" title="pilih" name="tombol_pilihpasien" data-dismiss="modal"
                data-nam="'.$data['nama_pas'].'"
                data-norm="'.$data['nomor_rm'].'"
                data-alm="'.$data['alm_pas'].'"
                data-tpt_lahir="'.$data['tpt_lahir'].'"
                data-lhr_pas="'.$data['lhr_pas'].'"
                data-jk_pas="'.$data['jk_pas'].'"
                data-pekerjaan="'.$data['pekerjaan'].'">Pilih</button>
            </div>
        </div>';
    }
} else {
    echo "<center><i>Nama Pasien tidak ditemukan ....!!</i></center>";
}
?>
<script>
$("button[name='tombol_pilihpasien']").click(function() {
    var nam = $(this).data('nam');
    var norm = $(this).data('norm');
    var alm = $(this).data('alm');
    var tpt_lahir = $(this).data('tpt_lahir');
    var lhr_pas = $(this).data('lhr_pas');
    var pek = $(this).data('pekerjaan');
    var jk = $(this).data('jk_pas');

    if($("#nama_pas").length) { $("#nama_pas").val(nam); }
    if($("#nomor_rm").length) { $("#nomor_rm").val(norm); }
    if($("#alm_pas").length) { $("#alm_pas").val(alm); }
    if($("#tpt_lahir").length) { $("#tpt_lahir").val(tpt_lahir); }
    if($("#lhr_pas").length) { $("#lhr_pas").val(lhr_pas); }
    if($("#pekerjaan").length) { $("#pekerjaan").val(pek); }
    if($("#jk_pas").length) { $("#jk_pas").val(jk); }
});
</script>