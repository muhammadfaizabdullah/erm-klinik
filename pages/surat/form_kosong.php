<style>
    .dl-page-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    .dl-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .dl-card { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 24px; margin-bottom: 24px; }
    
    .report-card {
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px;
        text-align: center; transition: all 0.2s; height: 100%; display: flex; flex-direction: column;
        justify-content: center; align-items: center; gap: 16px;
    }
    .report-card:hover {
        background: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: #cbd5e1; transform: translateY(-2px);
    }
    .report-icon { font-size: 36px; color: #007bff; margin-bottom: 4px; }
    .report-title { font-size: 15px; font-weight: 600; color: #1e293b; margin: 0; line-height: 1.4; }
    .report-desc { font-size: 13px; color: #64748b; margin: 0; }
    
    .dl-btn-darkblue {
        background: #007bff; border: 1px solid #0069d9; border-radius: 6px;
        padding: 8px 20px; font-size: 13px; font-weight: 500; color: #ffffff;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; text-decoration: none;
    }
    .dl-btn-darkblue:hover { background: #0069d9; color: #ffffff; text-decoration: none; }
</style>

<div style="padding: 24px;">
    <!-- Top Action Row -->
    <div class="dl-action-row">
        <div class="dl-page-title" style="margin-bottom: 0;">Cetak Form Kosong</div>
    </div>

    <!-- Main Card -->
    <div class="dl-card">
        <div style="margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
            <h5 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0;">Daftar Formulir Klinik</h5>
            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Pilih formulir kosong yang ingin Anda cetak dari daftar berikut.</p>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-file-medical report-icon"></i>
                    <h6 class="report-title">Form Rekam Medis</h6>
                    <p class="report-desc">Cetak blanko rekam medis kosong</p>
                    <a href="pages_cetak_surat/cetak_rmkosong.php" target="_blank" class="dl-btn-darkblue">
                        <i class="fas fa-print"></i> Cetak Form
                    </a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-bed report-icon"></i>
                    <h6 class="report-title">Surat Izin Sakit</h6>
                    <p class="report-desc">Cetak blanko surat izin sakit kosong</p>
                    <a href="pages_cetak_surat/cetak_skdkosong.php" target="_blank" class="dl-btn-darkblue">
                        <i class="fas fa-print"></i> Cetak Surat
                    </a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-heartbeat report-icon"></i>
                    <h6 class="report-title">Surat Sehat</h6>
                    <p class="report-desc">Cetak blanko surat keterangan sehat</p>
                    <a href="pages_cetak_surat/cetak_suratsehatkosong.php" target="_blank" class="dl-btn-darkblue">
                        <i class="fas fa-print"></i> Cetak Surat
                    </a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="report-card">
                    <i class="fas fa-ambulance report-icon"></i>
                    <h6 class="report-title">Surat Rujukan</h6>
                    <p class="report-desc">Cetak blanko rujukan pasien kosong</p>
                    <a href="pages_cetak_surat/cetak_rujukankosong.php" target="_blank" class="dl-btn-darkblue">
                        <i class="fas fa-print"></i> Cetak Surat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
