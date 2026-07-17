<style>
    /* ============================
       PAGE LAYOUT
    ============================ */
    .ap-page-content {
        padding: 0 24px 24px 24px;
        font-family: inherit;
    }
    .ap-page-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 24px;
        margin-top: 15px;
    }

    /* ============================
       TOP CONTROLS ROW
    ============================ */
    .ap-controls-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .ap-length-label {
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        margin-right: 10px;
        white-space: nowrap;
    }
    .ap-length-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 5px 28px 5px 10px;
        font-size: 13px;
        color: #1e293b;
        width: 72px;
        cursor: pointer;
        box-shadow: none;
        outline: none;
    }
    .ap-length-select:focus {
        border-color: #94a3b8;
        box-shadow: none;
        outline: none;
    }
    .ap-search-wrap {
        position: relative;
        width: 260px;
    }
    .ap-search-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 7px 36px 7px 12px;
        font-size: 13px;
        color: #1e293b;
        background: #ffffff;
        box-shadow: none;
        outline: none;
    }
    .ap-search-input:focus {
        border-color: #94a3b8;
        outline: none;
    }
    .ap-search-input::placeholder {
        color: #94a3b8;
    }
    .ap-search-icon {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }

    /* ============================
       TABLE
    ============================ */
    /* Hide DataTables built-ins */
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }
    .ap-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: collapse !important;
        width: 100% !important;
    }
    table.dataTable thead th,
    table.dataTable thead td {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        padding: 12px 20px;
        white-space: nowrap;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
        padding: 13px 20px;
    }
    table.dataTable tbody tr.ap-row-odd td { background-color: #ffffff !important; }
    table.dataTable tbody tr.ap-row-even td { background-color: #f1f5f9 !important; }
    table.dataTable tbody tr:last-child td { border-bottom: none; }

    /* ============================
       PAGINATION
    ============================ */
    .ap-pagination-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 16px;
        gap: 6px;
    }
    .ap-page-info {
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        margin-right: 8px;
    }
    .ap-pg-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #94a3b8;
        font-size: 15px;
        font-weight: 300;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        padding: 0;
        margin-left: 0;
    }
    .ap-pg-btn:hover:not([disabled]) {
        background: #f8fafc;
        color: #0f172a;
    }
    .ap-pg-btn[disabled] {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<div class="ap-page-content">
    <div class="ap-page-title">Data Diagnosa ICD - 10</div>

    <!-- Top Controls: Length + Search -->
    <div class="ap-controls-row">
        <div class="d-flex align-items-center">
            <span class="ap-length-label">Jumlah per Halaman</span>
            <select id="diagLength" class="ap-length-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="ap-search-wrap">
            <input type="text" id="diagSearch" class="ap-search-input" placeholder="Cari Kode atau Nama Diagnosa">
            <i class="fas fa-search ap-search-icon"></i>
        </div>
    </div>

    <!-- Table -->
    <div class="ap-table-wrap">
        <table id="diagnosa" class="table display">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Id ICD</th>
                    <th style="width: 150px;">Kode ICD - 10</th>
                    <th>Nama Diagnosa</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Pagination Controls -->
    <div class="ap-pagination-row">
        <span class="ap-page-info" id="diagPageInfo">Page 1 of 1</span>
        <button class="ap-pg-btn" id="diagBtnFirst" title="First Page">&#171;</button>
        <button class="ap-pg-btn" id="diagBtnPrev" title="Previous Page">&#8249;</button>
        <button class="ap-pg-btn" id="diagBtnNext" title="Next Page">&#8250;</button>
        <button class="ap-pg-btn" id="diagBtnLast" title="Last Page">&#187;</button>
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $("#diagnosa").DataTable({
            "destroy": true,
            "ajax": {
                "url" : "ajax/load_datadiagnosa.php",
                "dataSrc" : ""
            },
            "pageLength": 10,
            "ordering": true,
            "order": [[ 0, "asc" ]],
            "info": false,
            "lengthChange": false,
            "searching": true,
            "dom": 't',
            "columns": [
                {
                    "data": "no",
                    "width": '5px',
                    "render": function ( data, type, row ) {
                        return row.no + '.';
                    }
                },
                {"data": "id_icd", "visible": false},
                {"data": "code", "width": '50px'},
                {"data": "diagnosa", "width": '200px'},
                {"data": "deskripsi", "width": '200px'}
            ],
            "rowCallback": function(row, data, index) {
                // Apply alternating row colors directly
                if (index % 2 === 0) {
                    $(row).removeClass('ap-row-even').addClass('ap-row-odd');
                    $('td', row).css('background-color', '#ffffff');
                } else {
                    $(row).removeClass('ap-row-odd').addClass('ap-row-even');
                    $('td', row).css('background-color', '#f1f5f9');
                }
            },
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                var currentPage = pageInfo.page + 1;
                var totalPages  = pageInfo.pages || 1;

                // Update "Page X of Y" label
                $('#diagPageInfo').text('Page ' + currentPage + ' of ' + totalPages);

                // Enable/disable prev/first buttons
                if (pageInfo.page === 0) {
                    $('#diagBtnPrev, #diagBtnFirst').prop('disabled', true);
                } else {
                    $('#diagBtnPrev, #diagBtnFirst').prop('disabled', false);
                }

                // Enable/disable next/last buttons
                if (pageInfo.page >= pageInfo.pages - 1) {
                    $('#diagBtnNext, #diagBtnLast').prop('disabled', true);
                } else {
                    $('#diagBtnNext, #diagBtnLast').prop('disabled', false);
                }
            },
            "initComplete": function(settings, json) {
                $('#diagLength').val(this.api().page.len());
            }
        });

        // Search
        $('#diagSearch').on('keyup', function() {
            table.search($(this).val()).draw();
        });

        // Length change
        $('#diagLength').on('change', function() {
            table.page.len(parseInt($(this).val())).draw();
        });

        // Pagination buttons
        $('#diagBtnPrev').on('click', function() {
            if (!$(this).prop('disabled')) table.page('previous').draw('page');
        });
        $('#diagBtnFirst').on('click', function() {
            if (!$(this).prop('disabled')) table.page('first').draw('page');
        });
        $('#diagBtnNext').on('click', function() {
            if (!$(this).prop('disabled')) table.page('next').draw('page');
        });
        $('#diagBtnLast').on('click', function() {
            if (!$(this).prop('disabled')) table.page('last').draw('page');
        });
    });
</script>
