<?php
    error_reporting(0);
    include "../koneksi.php";
    $nama_pas=$_POST["nama_pas"];
    $nomor_rm=$_POST["nomor_rm"];
    
    $result = "SELECT * FROM tbl_pasien where nama_pas like '%$nama_pas%' OR nomor_rm like '%$nomor_rm%' ";
    $found = mysqli_query($conn, $result);    
    if(mysqli_num_rows($found) > 0) {
        while($data = mysqli_fetch_array($found)) { 
            $tgl_lahir = date('d-m-Y', strtotime($data['lhr_pas']));
            echo "<div class='search-card'>
                    <div class='search-card-info'>
                        <h6><i class='fas fa-user-circle' style='color:#0ea5e9; margin-right:6px;'></i> ".$data['nama_pas']."</h6>
                        <div class='search-card-meta'>
                            <i class='fas fa-id-card'></i> <span>RM: ".$data['nomor_rm']."</span>
                            <i class='fas fa-map-marker-alt'></i> <span>".$data['alm_pas']."</span>
                            <i class='fas fa-calendar-alt'></i> <span>".$data['tpt_lahir'].", ".$tgl_lahir."</span>
                        </div>
                    </div>
                    <div>
                        <button class='search-card-btn' title='pilih' name='tombol_daftar' data-dismiss='modal'
                            data-nama_pas='".$data['nama_pas']."'
                            data-nomor_rm='".$data['nomor_rm']."'
                            data-alm_pas='".$data['alm_pas']."'
                            data-tpt_lahir='".$data['tpt_lahir']."'
                            data-lhr_pas='".$data['lhr_pas']."'
                            data-jk_pas='".$data['jk_pas']."'
                            data-pekerjaan='".$data['pekerjaan']."'>
                            <i class='fas fa-check'></i> Pilih
                        </button>
                    </div>
                  </div>";
        }
    } else {
        echo "<div class='text-center py-4'><i class='fas fa-search-minus' style='font-size:32px;color:#cbd5e1;margin-bottom:12px;'></i><br><i style='color:#64748b;'>Nama Pasien tidak ditemukan</i></div>";
    }
?>
<script>
   
   $("button[name='tombol_daftar']").click(function() {      

        var nama_pas = $(this).data('nama_pas');
        var nomor_rm = $(this).data('nomor_rm');
        var alm_pas = $(this).data('alm_pas');
        var tpt_lahir = $(this).data('tpt_lahir');
        var lhr_pas = $(this).data('lhr_pas');
        var jk_pas = $(this).data('jk_pas');
        var pekerjaan = $(this).data('pekerjaan');
        

        $("#nama_pas").val(nama_pas);
        $("#nomor_rm").val(nomor_rm);
        $("#alm_pas").val(alm_pas);
        $("#tpt_lahir").val(tpt_lahir);
        $("#lhr_pas").val(lhr_pas);
        $("#jk_pas").val(jk_pas);
        $("#pekerjaan").val(pekerjaan);
       

     $("#modal_pasien").modal("hide");
    });
        $("#nama_pas").keypress(function (e) {
        var key = e.which;
        if(key == 13) {
            alert(berhasil);
        }
    })

</script>