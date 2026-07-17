<script>
$(document).ready(function() {
    var dataPasienAsuransi = [
        <?php 
        $query_tampil_asuransi = "SELECT * FROM tbl_pasien_asuransi ORDER BY nm_pasien ASC";
        $sql_tampil_asuransi = mysqli_query($conn, $query_tampil_asuransi) or die ($conn->error);
        while($data = mysqli_fetch_assoc($sql_tampil_asuransi)) {
            echo json_encode($data) . ",\n";
        }
        ?>
    ];
    
    function fillFormAsuransi(data) {
        $("#new_nama_pas").val(data.nm_pasien);
        $("#new_nik").val(data.no_ktp);
        $("#new_alm_pas").val(data.alamat_pas);
        $("#new_agama").val(data.agama);
        $("#new_pekerjaan").val(data.pekerjaan);
        $("#new_tpt_lahir").val(data.tempat_lahir);
        $("#new_tlahir_pas").val(data.tanggal_lahir);
        
        if(data.jk_pas == "Laki-laki" || data.jk_pas == "Laki-Laki") {
            $("#new_jk_pas1").prop("checked", true);
        } else {
            $("#new_jk_pas2").prop("checked", true);
        }
        
        $("#dropdown_hasil_asuransi").hide();
    }

    $("#btn_cari_pasien_asuransi").click(function() {
        var searchValue = $("#new_nama_pas").val().toLowerCase().trim();
        if(searchValue === "") {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan ketik nama pasien terlebih dahulu!' });
            return;
        }
        
        var matches = dataPasienAsuransi.filter(function(p) {
            return p.nm_pasien.toLowerCase().includes(searchValue);
        });
        
        if (matches.length === 0) {
            $("#dropdown_hasil_asuransi").hide();
            Swal.fire({
                icon: 'warning',
                title: 'Data Tidak Ditemukan',
                text: 'Data pasien tidak ada/tidak ditemukan',
                confirmButtonColor: '#0ea5e9'
            });
        } else if (matches.length === 1) {
            fillFormAsuransi(matches[0]);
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
                fillFormAsuransi(matches[idx]);
            });
        }
    });
    
    $(document).click(function(e) {
        if (!$(e.target).closest('#new_nama_pas, #btn_cari_pasien_asuransi, #dropdown_hasil_asuransi').length) {
            $("#dropdown_hasil_asuransi").hide();
        }
    });
});
</script>
