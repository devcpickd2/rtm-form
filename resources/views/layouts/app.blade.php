<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Form Ready Meal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">
        @include('partials.sidebar')

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                @include('partials.topbar')

                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            @include('partials.footer')
        </div>
    </div>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    @stack('scripts')

    {{-- GLOBAL DETAIL DATA --}}
    <script>
        (function() {
            const path = location.pathname.split('/').filter(Boolean);
            const module = path[0];

            const modules = new Set([
                'suhu', 'sanitasi', 'kebersihan_ruang', 'gmp',
                'verifikasi_sanitasi', 'premix', 'institusi',
                'timbangan', 'thermometer', 'sortasi', 'thawing',
                'yoshinoya', 'steamer', 'thumbling', 'rice',
                'noodle', 'cooking', 'kontaminasi', 'xray',
                'metal', 'tahapan', 'gramasi', 'iqf', 'pengemasan',
                'mesin', 'disposisi', 'repack', 'reject',
                'pemusnahan', 'retur', 'retain', 'sample_bulanan',
                'cold_storage', 'sample_retain', 'submission',
                'sekunder', 'estafet', 'inventaris', 'memo',
                'daging', 'kekuatan_magnet', 'verifikasi_magnet',
                'departemen', 'plant', 'produk', 'listpremix',
                'listinstitusi', 'produksi', 'pendukung'
            ]);

            if (!modules.has(module) || path.length > 2) return;

            const norm = value =>
                String(value ?? '').replace(/\s+/g, ' ').trim();

            const esc = value =>
                String(value ?? '').replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char]));

            // Pemetaan header memperhitungkan rowspan/colspan.
            function getHeaderMap(table) {
                const rows = [...table.tHead.rows];
                const grid = [];

                rows.forEach((row, rowIndex) => {
                    grid[rowIndex] ||= [];
                    let colIndex = 0;

                    [...row.cells].forEach(cell => {
                        while (grid[rowIndex][colIndex]) colIndex++;

                        const rowSpan = Math.max(1, cell.rowSpan || 1);
                        const colSpan = Math.max(1, cell.colSpan || 1);

                        for (let r = rowIndex; r < rowIndex + rowSpan; r++) {
                            grid[r] ||= [];
                            for (let c = colIndex; c < colIndex + colSpan; c++) {
                                grid[r][c] = cell;
                            }
                        }
                        colIndex += colSpan;
                    });
                });

                const width = Math.max(0, ...grid.map(row => row.length));

                return Array.from({
                    length: width
                }, (_, col) => {
                    let cell = null;

                    for (let row = grid.length - 1; row >= 0; row--) {
                        if (grid[row]?.[col]) {
                            cell = grid[row][col];
                            break;
                        }
                    }

                    return {
                        label: norm(cell?.innerText || cell?.textContent) || `Kolom ${col + 1}`,
                        cell
                    };
                });
            }

            function findMainTable() {
                const candidates = [
                    ...document.querySelectorAll('.container-fluid table, .container table')
                ].filter(table =>
                    table.tHead &&
                    table.tBodies.length &&
                    table.tHead.rows.length
                );

                candidates.sort((a, b) => {
                    const aCols = getHeaderMap(a).length;
                    const bCols = getHeaderMap(b).length;
                    const aRows = a.tBodies[0].rows.length;
                    const bRows = b.tBodies[0].rows.length;

                    return (bCols * Math.max(1, bRows)) -
                        (aCols * Math.max(1, aRows));
                });

                return candidates[0] || null;
            }

            function makeModal() {
                if (document.getElementById('rtmRowDetailModal')) return;

                const wrapper = document.createElement('div');

                wrapper.innerHTML = `
                    <div class="modal fade" id="rtmRowDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                            <div class="modal-content rtm-detail-modal-content">
                                <div class="modal-header rtm-detail-modal-header">
                                    <div>
                                        <div class="small text-white-50 mb-1">FORM READY MEAL</div>
                                        <h5 class="modal-title mb-0">
                                            <i class="bi bi-card-list mr-2"></i>Detail Data
                                        </h5>
                                    </div>
                                    <button type="button" class="close text-white"
                                        aria-label="Close"
                                        onclick="$('#rtmRowDetailModal').modal('hide')">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body p-3 p-md-4">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-sm rtm-detail-table mb-0">
                                            <tbody id="rtmRowDetailBody"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light border-0">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="$('#rtmRowDetailModal').modal('hide')">
                                        <i class="bi bi-x-lg mr-1"></i>Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;

                document.body.appendChild(wrapper.firstElementChild);
            }

            function initModalClose() {
                const modal = document.getElementById('rtmRowDetailModal');

                if (!modal) return;

                modal.querySelectorAll('[aria-label="Close"], .modal-footer .btn-secondary')
                    .forEach(button => {
                        button.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();

                            if (window.jQuery) {
                                window.jQuery(modal).modal('hide');
                            }
                        });
                    });
            }

            function showDetail(row, headers, actionIndex) {
                const body = document.getElementById('rtmRowDetailBody');

                if (!body) return;

                body.innerHTML = '';

                [...row.cells].forEach((cell, index) => {
                    if (index === actionIndex) return;

                    const header = headers[index];

                    if (!header) return;

                    const label = header.label;

                    if (index === 0 && /^no\.?$/i.test(label)) return;

                    const input = cell.querySelector('input, select, textarea');

                    let value = norm(cell.innerText || cell.textContent);

                    if (input) {
                        value = input.tagName === 'SELECT' ?
                            (input.selectedOptions[0]?.text || '') :
                            (input.value || '');
                    }

                    const tr = document.createElement('tr');
                    const th = document.createElement('th');
                    th.scope = 'row';
                    th.textContent = label;

                    const td = document.createElement('td');
                    td.textContent = value || '-';

                    tr.append(th, td);
                    body.appendChild(tr);
                });

                if (window.jQuery && typeof window.jQuery.fn.modal === 'function') {
                    window.jQuery('#rtmRowDetailModal').modal('show');
                }
            }

            function findExistingDetail(cell) {
                return [...cell.querySelectorAll(
                    'a, button, input[type="button"], input[type="submit"]'
                )].find(element => {
                    const label = norm(
                        element.innerText ||
                        element.textContent ||
                        element.value ||
                        element.getAttribute('aria-label') ||
                        element.getAttribute('title')
                    ).toLowerCase();

                    return /\b(detail|lihat detail|view detail)\b/i.test(label);
                }) || null;
            }

            function init() {
                const table = findMainTable();

                if (!table) return;

                const headers = getHeaderMap(table);

                const actionIndex = headers.findIndex(header =>
                    /^(action|aksi)$/i.test(header.label)
                );

                if (actionIndex < 0) return;

                makeModal();

                [...table.tBodies].forEach(tbody => {
                    [...tbody.rows].forEach(row => {
                        const cell = row.cells[actionIndex];

                        if (!cell || cell.colSpan > 1) return;

                        let detailControl = findExistingDetail(cell);

                        if (!detailControl) {
                            const button = document.createElement('button');

                            button.type = 'button';
                            button.className = 'btn btn-sm btn-outline-primary rtm-detail-button';
                            button.innerHTML = '<i class="bi bi-eye mr-1"></i>Detail';

                            button.addEventListener('click', function(event) {
                                event.preventDefault();
                                event.stopPropagation();

                                showDetail(row, headers, actionIndex);
                            });

                            cell.appendChild(button);
                            detailControl = button;
                        }
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>

    <style>
        .rtm-detail-button {
            white-space: nowrap;
            margin: 2px;
        }

        .rtm-detail-modal-content {
            border: 0;
            border-radius: .85rem;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 35, 60, .2);
        }

        .rtm-detail-modal-header {
            color: #fff;
            border: 0;
            padding: 1.1rem 1.35rem;
            background: linear-gradient(125deg, #244b78 0%, #397eae 100%);
        }

        .rtm-detail-modal-header .modal-title {
            color: #fff;
            font-weight: 600;
        }

        .rtm-detail-table th {
            width: 34%;
            min-width: 145px;
            color: #344054;
            background: #f2f5f9;
            font-weight: 600;
        }

        .rtm-detail-table td {
            color: #475467;
            background: #fff;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .rtm-detail-table tr:last-child th,
        .rtm-detail-table tr:last-child td {
            border-bottom: 0;
        }
    </style>
</body>

</html>
