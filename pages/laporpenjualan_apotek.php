<link rel="stylesheet" href="asset/datepicker/datepicker.min.css">
<?php if(!isset($_GET['iframe'])) { ?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-light">
    <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Home</a></li>
    <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-align-left"></i> Laporan Penjualan Apotek</li>
  </ol>
</nav>
<?php } ?>

<div class="page-content" style="padding: <?php echo isset($_GET['iframe']) ? '16px' : '0 24px 24px 24px'; ?>; background-color: transparent;">
    <?php if(!isset($_GET['iframe'])) { ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="page-title" style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">Laporan Penjualan Obat / Alkes</div>
        <div class="d-flex align-items-center">
            <a href="?page=entry_datapenjualan" class="btn-primary-custom mr-2">
                <i class="fas fa-plus mr-1"></i> Tambah Penjualan
            </a>
            <button class="btn-outline-custom" onclick="goBack()"><i class="fas fa-undo mr-1"></i> Kembali</button>
        </div>
    </div>
    <?php } ?>
  <?php 
    $hari_ini = date("d-m-Y");
    $hari_sem = date("01-m-Y");
  ?>
      <form role="form" class="form-horizontal" method="GET" action="laporan/cetak.php" target="_blank" style="margin-top: <?php echo isset($_GET['iframe']) ? '0' : '20px'; ?>;">
        <div class="row data-penjualan align-items-end">
          <div class="form-group col-md-3 mb-0">
            <label class="dl-form-label">Tgl Awal Penjualan</label>
            <input type="text" value="<?php echo $hari_sem; ?>" class="dl-form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_awal" autocomplete="off" required>
          </div>
          <div class="form-group col-md-3 mb-0">
            <label class="dl-form-label">Tgl Akhir Penjualan</label>
            <input type="text" value="<?php echo $hari_ini; ?>" class="dl-form-control datepicker" data-date-format="dd-mm-yyyy" name="tgl_akhir" autocomplete="off" required>
          </div>
          <div class="form-group col-md-6 mb-0 d-flex gap-2">
            <button type="submit" class="btn-primary-custom" style="margin-right: 10px;">
              <i class="fa fa-print mr-2"></i> Cetak Rekap
            </button>
            <a href="?page=form_laporanpenjualan" class="btn-outline-custom">
                <i class="fa fa-print mr-2"></i> Cetak Detail
            </a>
          </div>
        </div>
      </form>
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
