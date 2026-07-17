<div class="table-container">
        <table id="example" class="table table-hover display tabel-data">
            <thead>
                <tr>
                    <th>Kode ICD</th>
                    <th>Diagnosa ICD 10</th>
                    <th>Deskripsi</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>

<?php
error_reporting(0);
include "../koneksi.php";

$code = isset($_POST["code"]) ? $_POST["code"] : "";
$diagnosa = isset($_POST["diagnosa"]) ? $_POST["diagnosa"] : "";

$limit = "";
if (trim($code) == "" && trim($diagnosa) == "") {
    $limit = "LIMIT 50"; // Show 50 items initially
} else {
    $limit = "LIMIT 100"; // Max 100 items for performance
}

$result = "SELECT * FROM tbl_icd10 WHERE code LIKE '%$code%' OR diagnosa LIKE '%$diagnosa%' $limit";
$found = mysqli_query($conn, $result);

if (mysqli_num_rows($found) > 0) {
    while ($data = mysqli_fetch_array($found)) {
        echo "
        <tr>
             <td>" . $data['code'] . "</td>
             <td><button class='btn btn-link' style='padding: 4px; font-size: 11px; text-align: left;' title='pilih' name='tombol_pilihdiagnosa' data-dismiss='modal'
                    data-cod='" . $data['code'] . "'
                    data-nam='" . htmlspecialchars($data['diagnosa'], ENT_QUOTES) . "'  
                    data-desk='" . htmlspecialchars($data['deskripsi'], ENT_QUOTES) . "'>" . htmlspecialchars($data['diagnosa'], ENT_QUOTES) . "
                </button>
             </td>
             <td>" . htmlspecialchars($data['deskripsi'], ENT_QUOTES) . "</td>
             <td class='td-opsi'>
                <button class='btn-transition btn btn-outline-info btn-sm' title='pilih' name='tombol_pilihdiagnosa' data-dismiss='modal'
                    data-cod='" . $data['code'] . "'
                    data-nam='" . htmlspecialchars($data['diagnosa'], ENT_QUOTES) . "'  
                    data-desk='" . htmlspecialchars($data['deskripsi'], ENT_QUOTES) . "'>Pilih</button>
             </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'><center><i>Tidak ada jenis diagnosa yang ditemukan ....!!</i></center></td></tr>";
}
?>
    </tbody>
</table>
</div>

<script>
    $(document).ready(function() {
        // Destroy existing datatable before re-initializing if it exists
        if ($.fn.DataTable.isDataTable('#example')) {
            $('#example').DataTable().destroy();
        }
        $('#example').DataTable({
          lengthMenu : [[10, 25, 50, -1], [10, 25, 50, "All"]],
          order: [[0, "asc"]] // Order by code initially
        });
    });
</script>