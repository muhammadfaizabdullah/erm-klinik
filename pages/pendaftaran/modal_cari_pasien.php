<!-- Modal Cari Pasien Lama -->
<div class="modal fade" id="modalCariPasien" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 500px;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title" style="font-weight: 600; font-size: 18px; color: #0f172a;">Cari Data Pasien lama</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 24px;">&times;</span>
                </button>
            </div>
            <div class="modal-body pt-3 pb-4 px-4">
                <div class="position-relative mb-3">
                    <input type="text" class="form-control" id="search_card_input" placeholder="Cari Nama, NIK, No. RM Pasien" style="padding-right: 40px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <i class="fas fa-search position-absolute text-muted" style="right: 15px; top: 50%; transform: translateY(-50%);"></i>
                </div>
                <div id="search_card_result" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                    <!-- Hasil pencarian akan muncul di sini via AJAX -->
                    <div class="text-center text-muted py-4" style="font-size: 13px;">Ketikkan kata kunci untuk mencari pasien.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    function searchPasienCard(){
        var keyword = $("#search_card_input").val();
        if(keyword != ""){
            $("#search_card_result").html("<div class='text-center py-4'><span class='spinner-border spinner-border-sm text-primary'></span> Mencari...</div>");
            $.ajax({
                type: "post",
                url: "ajax/search_pasien_card.php",
                data: "nama_pas="+keyword+"&nomor_rm="+keyword+"&no_hp="+keyword+"&nik="+keyword,
                success: function(data){
                    setTimeout(function(){ 
                        $("#search_card_result").html(data);
                    }, 500);
                }
            });
        } else {
            $("#search_card_result").html("<div class='text-center text-muted py-4' style='font-size: 13px;'>Ketikkan kata kunci untuk mencari pasien.</div>");
        }
    }

    $('#search_card_input').keyup(function(e) {
        if(e.keyCode == 13) {
            searchPasienCard();
        } else if($(this).val().length > 2) {
            // Optional: auto-search after 3 chars
            clearTimeout($.data(this, 'timer'));
            var wait = setTimeout(searchPasienCard, 500);
            $(this).data('timer', wait);
        } else if ($(this).val().length == 0) {
            $("#search_card_result").html("<div class='text-center text-muted py-4' style='font-size: 13px;'>Ketikkan kata kunci untuk mencari pasien.</div>");
        }
    });
});
</script>
