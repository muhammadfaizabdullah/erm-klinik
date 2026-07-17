<?php
error_reporting(0);
include "../koneksi.php";
$dokter = $_POST["dokter"];

$result = "SELECT * FROM dokter WHERE nm_dokter LIKE '%$dokter%' OR spesialisasi LIKE '%$dokter%' OR sip LIKE '%$dokter%' LIMIT 20";
$found = mysqli_query($conn, $result);    

if(mysqli_num_rows($found) > 0) {
    while($data = mysqli_fetch_array($found)) { 
        echo '
        <div class="search-card">
            <div class="search-card-info">
                <h6>'.$data['nm_dokter'].'</h6>
                <div class="search-card-meta">
                    <span><i class="fas fa-stethoscope"></i> Spesialis: '.$data['spesialisasi'].'</span>
                    <span><i class="fas fa-id-card"></i> SIP/NIP: '.$data['sip'].'</span>
                </div>
            </div>
            <div>
                <button class="search-card-btn" title="pilih" name="tombol_pilihdokter" data-dismiss="modal"
                data-kode="'.$data['kd_dokter'].'"
                data-nama="'.$data['nm_dokter'].'"
                data-spesialisasi="'.$data['spesialisasi'].'"
                data-sip="'.$data['sip'].'">Pilih</button>
            </div>
        </div>';
    }
} else {
    echo "<center><i>Dokter tidak ditemukan ....!!</i></center>";
}
?>
<script>
$("button[name='tombol_pilihdokter']").click(function() {
    var nama = $(this).data('nama');
    var sip = $(this).data('sip');
    
    // Assign to inputs (some forms might use nm_dokter2 or other inputs, handle based on standard)
    if($("#nm_dokter").length) { $("#nm_dokter").val(nama); }
    if($("#nm_dokter2").length) { $("#nm_dokter2").val(nama); }
    if($("#sip").length) { $("#sip").val(sip); }
    if($("#edit_nm_dokter").length) { $("#edit_nm_dokter").val(nama); }
    
    // Ensure all these fields trigger any change/keyup handlers if necessary
});
</script>
