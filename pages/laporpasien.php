<link rel="stylesheet" href="asset/datepicker/datepicker.min.css">

<style>
    .dl-page-title { font-size: 20px; font-weight: 600; color: #1e293b; }
    .dl-btn-kembali {
        background-color: #ffffff; color: #64748b; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s;
    }
    .dl-btn-kembali:hover { background-color: #f1f5f9; color: #1e293b; outline: none; }
    .dl-btn-kembali:focus { outline: none; }

    .dl-form-group { margin-bottom: 16px; }
    .dl-form-label { font-size: 13px; font-weight: 500; color: #475569; margin-bottom: 8px; display: block; }
    
    .dl-input {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 9px 12px; font-size: 13px; color: #1e293b;
        background: #ffffff; box-shadow: none; outline: none; transition: border-color 0.2s;
    }
    .dl-input:focus { border-color: #0ea5e9; }
    
    .dl-select {
        appearance: none; -webkit-appearance: none; background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center;
        width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;
        padding: 9px 30px 9px 12px; font-size: 13px; color: #1e293b;
        outline: none; cursor: pointer; transition: border-color 0.2s;
    }
    .dl-select:focus { border-color: #0ea5e9; }

    .dl-btn-cetak {
        background-color: #0ea5e9; color: #ffffff; border: none; border-radius: 6px;
        padding: 9px 24px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background-color 0.2s;
        display: inline-flex; align-items: center; justify-content: center; width: 100%;
        margin-top: 26px; outline: none;
    }
    .dl-btn-cetak:hover { background-color: #0284c7; color: #ffffff; text-decoration: none; }
    .dl-btn-cetak:focus { outline: none; }
</style>

<div class="page-content" style="padding: 0 24px 24px 24px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="dl-page-title" style="font-size: 20px; font-weight: 700; color: #0f172a;">Laporan Kunjungan Pasien Per Bulan</div>
        <button class="dl-btn-kembali" onclick="goBack()">
            <i class="fas fa-undo mr-1"></i> Kembali
        </button>
    </div>

    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px;">
    <?php
        $hari_ini = date("d-m-Y");
        $hari_sem = date("01-m-Y");
    ?>

    <form role="form" method="GET" action="laporan/cetakpasien.php" target="_blank" style="max-width: 900px;">
        <div class="row">
            <div class="col-md-3 dl-form-group">
                <label class="dl-form-label">Tanggal Awal</label>
                <div class="position-relative">
                    <input type="text" value="<?php echo $hari_sem; ?>" class="dl-input datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required>
                    <i class="far fa-calendar-alt position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                </div>
            </div>
            
            <div class="col-md-3 dl-form-group">
                <label class="dl-form-label">Tanggal Akhir</label>
                <div class="position-relative">
                    <input type="text" value="<?php echo $hari_ini; ?>" class="dl-input datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required>
                    <i class="far fa-calendar-alt position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                </div>
            </div>
            
            <div class="col-md-4 dl-form-group">
                <label class="dl-form-label">Cara Bayar / Insurance</label>
                <select name="asuransi" class="dl-select">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM cara_bayar");
                    while ($dataku = mysqli_fetch_array($query)) {
                    ?>
                    <option value="<?=$dataku['cara_bayar'];?>"><?php echo $dataku['cara_bayar'];?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="col-md-2 dl-form-group">
                <button type="submit" class="dl-btn-cetak">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
        </div>
    </form>
    </div>
</div>

<script src="asset/datepicker/bootstrap-datepicker.min.js"></script>
<script type="text/javascript">
 $(function(){
  $(".datepicker").datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
  });
 });
 
 function goBack() {
     window.history.back();
 }
</script>
