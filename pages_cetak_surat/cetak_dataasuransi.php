<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    session_start();

    require_once "../config/database.php";
    include "../config/setting.php";

    $hari_ini = date("d-m-Y");
    $asuransi = isset($_GET['asuransi']) ? trim($_GET['asuransi']) : '';
    $no = 1;

    if ($asuransi == '') {
        $query = mysqli_query($mysqli, "SELECT * FROM tbl_pasien_asuransi ORDER BY nm_pasien")
            or die('Query error: ' . mysqli_error($mysqli));
    } else {
        $query = mysqli_query($mysqli, "SELECT * FROM tbl_pasien_asuransi WHERE asuransi_pas = '" . mysqli_real_escape_string($mysqli, $asuransi) . "' ORDER BY nm_pasien")
            or die('Query error: ' . mysqli_error($mysqli));
    }
    $count = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien Asuransi<?php echo $asuransi ? ' - '.$asuransi : ''; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #fff; padding: 20px; }
        .header-table { width: 100%; margin-bottom: 10px; }
        .header-table td { vertical-align: middle; }
        .klinik-name { font-size: 15px; font-weight: bold; }
        .klinik-detail { font-size: 10px; color: #333; margin-top: 2px; }
        hr { border: none; border-top: 2px solid #000; margin: 8px 0; }
        .report-title { text-align: center; font-size: 13px; font-weight: bold; margin: 10px 0 15px 0; text-transform: uppercase; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th { background-color: #dde3ea; border: 1px solid #aaa; padding: 6px 8px; font-size: 11px; text-align: center; }
        table.data-table td { border: 1px solid #aaa; padding: 5px 8px; font-size: 11px; vertical-align: top; }
        table.data-table tr:nth-child(even) td { background-color: #f5f7fa; }
        .no-data { text-align: center; padding: 20px; color: #666; font-style: italic; }
        .footer { margin-top: 30px; }
        .footer-right { float: right; text-align: center; width: 200px; }
        .print-btn { position: fixed; bottom: 20px; right: 20px; background: #2563eb; color: #fff; border: none; border-radius: 8px; padding: 10px 24px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 10px rgba(37,99,235,0.3); z-index: 999; }
        .print-btn:hover { background: #1d4ed8; }
        @media print {
            .print-btn { display: none !important; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

<table class="header-table">
    <tr>
        <td style="width: 60px; text-align:center;">
            <img src="../images/logoklinik.png" width="55" onerror="this.style.display='none'">
        </td>
        <td style="padding-left: 10px;">
            <div class="klinik-name"><?php echo htmlspecialchars($nama_klinik ?? ''); ?></div>
            <div class="klinik-detail">
                <?php echo htmlspecialchars($dokter1 ?? ''); ?> &nbsp;|&nbsp; SIP: <?php echo htmlspecialchars($sip1 ?? ''); ?><br>
                <?php echo htmlspecialchars($dokter2 ?? ''); ?> &nbsp;|&nbsp; SIP: <?php echo htmlspecialchars($sip2 ?? ''); ?><br>
                📧 <?php echo htmlspecialchars($email ?? ''); ?> &nbsp;|&nbsp; ☎ <?php echo htmlspecialchars($no_hp ?? ''); ?>
            </div>
        </td>
    </tr>
</table>
<hr>

<div class="report-title">
    Data Pasien Asuransi<?php echo $asuransi ? ' — ' . htmlspecialchars($asuransi) : ' (Semua Jenis)'; ?><br>
    <span style="font-size: 10px; font-weight: normal;"><?php echo htmlspecialchars($nama_klinik ?? ''); ?> &nbsp;|&nbsp; Dicetak: <?php echo $hari_ini; ?></span>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:35px;">No.</th>
            <th>Nama Pasien</th>
            <th>No. KTP</th>
            <th>Jenis Kelamin</th>
            <th>Tempat & Tgl Lahir</th>
            <th>Alamat</th>
            <th>Pekerjaan</th>
            <th>Jenis Asuransi</th>
            <th>Tgl Masuk</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($count == 0): ?>
            <tr><td colspan="9" class="no-data">Tidak ada data pasien asuransi<?php echo $asuransi ? ' untuk jenis "' . htmlspecialchars($asuransi) . '"' : ''; ?>.</td></tr>
        <?php else: ?>
            <?php while ($data = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td style="text-align:center;"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($data['nm_pasien'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($data['no_ktp'] ?? ''); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($data['jk_pas'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($data['tempat_lahir'] ?? ''); ?>, <?php echo $data['tanggal_lahir'] ? date('d-m-Y', strtotime($data['tanggal_lahir'])) : '-'; ?></td>
                <td><?php echo htmlspecialchars($data['alamat_pas'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($data['pekerjaan'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($data['asuransi_pas'] ?? ''); ?></td>
                <td style="text-align:center;"><?php echo $data['tgl_masuk'] ? date('d-m-Y', strtotime($data['tgl_masuk'])) : '-'; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="footer">
    <div class="footer-right">
        <?php echo htmlspecialchars($kab ?? ''); ?>, <?php echo $hari_ini; ?><br><br><br>
        <div style="border-top: 1px solid #000; padding-top: 4px;">
            <?php echo htmlspecialchars($_SESSION['nama_peg'] ?? 'Admin'); ?>
        </div>
    </div>
    <div style="clear:both;"></div>
</div>

</body>
</html>

