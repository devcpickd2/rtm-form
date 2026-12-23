@php
    $globalModule = request()->segment(1);

    $isAuditViewer = (bool) session('is_auditor', false)
        && session('login_method') === 'sso'
        && auth()->check()
        && (int) auth()->user()->type_user === 5;

    $auditPdfRoute = $globalModule . '.exportPdfAudit';
    $auditExcelRoute = $globalModule . '.exportExcelAudit';
    $auditRoute = $globalModule . '.exportAudit';

    $modulesSupportShift = ['cold_storage', 'suhu'];

    $showShiftFilter = in_array($globalModule, $modulesSupportShift, true);
@endphp

{{-- KONFIGURASI GLOBAL INDEX --}}
<div class="d-none" id="globalIndexConfig" data-module="{{ $globalModule }}"
    data-settings-url="{{ route('global-columns.public') }}">
</div>

{{-- TEMPLATE EXPORT AUDIT --}}
@if ($isAuditViewer)
    <div class="d-none" id="globalAuditExportTemplate">
        <div class="global-audit-export-tools">
            <form method="GET"
                action="{{ \Illuminate\Support\Facades\Route::has($auditPdfRoute) ? route($auditPdfRoute) : '#' }}"
                class="global-audit-export-form">

                <div class="global-audit-filter">
                    <div class="global-filter-item">
                        <label for="global_audit_date">Pilih Tanggal</label>
                        <input type="date" id="global_audit_date" name="date" class="form-control form-control-sm"
                            value="{{ request('date') }}" required>
                    </div>

                    @if ($showShiftFilter)
                        <div class="global-filter-item">
                            <label for="global_audit_shift">Pilih Shift</label>
                            <select name="shift" id="global_audit_shift" class="form-select form-select-sm">
                                <option value="">Semua Shift</option>
                                <option value="1" @selected(request('shift') == '1')>Shift 1</option>
                                <option value="2" @selected(request('shift') == '2')>Shift 2</option>
                                <option value="3" @selected(request('shift') == '3')>Shift 3</option>
                            </select>
                        </div>
                    @endif
                </div>

                <div class="global-audit-buttons">
                    @if (\Illuminate\Support\Facades\Route::has($auditPdfRoute))
                        <button type="submit" formaction="{{ route($auditPdfRoute) }}" class="btn btn-danger btn-sm">
                            <i class="bi bi-file-pdf me-1"></i> Export PDF
                        </button>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has($auditExcelRoute))
                        <button type="submit" formaction="{{ route($auditExcelRoute) }}"
                            class="btn btn-success btn-sm">
                            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                        </button>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has($auditRoute))
                        <button type="submit" formaction="{{ route($auditRoute) }}"
                            class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-download me-1"></i> Export Audit
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    (() => {
        function initGlobalIndexTools() {
            const cfg = document.getElementById('globalIndexConfig');
            if (!cfg) return;

            const module = cfg.dataset.module;
            const key = (label, index) =>
                `${index}:${String(label || '').replace(/\s+/g, ' ').trim().toLowerCase()}`;

            // Pindahkan Export Audit ke dalam card tabel.
            const exportTemplate = document.getElementById('globalAuditExportTemplate');

            if (exportTemplate && exportTemplate.firstElementChild) {
                const mainTable = document.querySelector(
                    '.container-fluid .card .card-body table'
                );

                const cardBody = mainTable ?
                    mainTable.closest('.card-body') :
                    document.querySelector('.container-fluid .card .card-body');

                if (cardBody && !cardBody.querySelector('.global-audit-export-tools')) {
                    const toolbar = exportTemplate.firstElementChild.cloneNode(true);
                    const pagination = cardBody.querySelector('.pagination');

                    if (pagination) {
                        const paginationWrapper =
                            pagination.closest('.mt-3') || pagination.parentElement;

                        paginationWrapper.insertAdjacentElement('afterend', toolbar);
                    } else {
                        cardBody.appendChild(toolbar);
                    }
                }
            }

            // Cari tabel utama.
            const tables = [
                ...document.querySelectorAll('.container-fluid table, .container table')
            ].filter(table => table.querySelector('thead tr'));

            tables.forEach(table => {
                const thead = table.querySelector('thead');
                const headerRow = thead.querySelector('tr:last-child');
                if (!headerRow) return;

                const head = [...headerRow.querySelectorAll('th')];
                if (!head.length) return;

                // Registrasi kolom ke server.
                const columns = head.map((th, index) => ({
                    key: key(th.innerText, index),
                    label: th.innerText.replace(/\s+/g, ' ').trim() ||
                        `Kolom ${index + 1}`,
                    position: index
                }));

                // Daftarkan kolom dengan format yang diminta controller.
                // Tunggu registrasi selesai sebelum mengambil pengaturan terbaru.
                fetch(@json(route('global-columns.register')), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ module, columns })
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`Registrasi kolom gagal (${response.status}).`);
                        }
                        return fetch(
                            `${cfg.dataset.settingsUrl}?module=${encodeURIComponent(module)}`,
                            { credentials: 'same-origin', headers: { Accept: 'application/json' } }
                        );
                    })
                    .then(response => {
                        if (!response.ok) throw new Error(`Gagal mengambil pengaturan kolom (${response.status}).`);
                        return response.json();
                    })
                    .then(settings => {
                        if (!Array.isArray(settings) || !settings.length) return;

                        const map = new Map(
                            settings.map(item => [item.column_key, item])
                        );

                        head.forEach((th, index) => {
                            const setting = map.get(key(th.innerText, index));

                            if (setting && Number(setting.is_visible) === 0) {
                                th.style.display = 'none';
                                table.querySelectorAll('tbody tr').forEach(row => {
                                    if (row.children[index]) {
                                        row.children[index].style.display = 'none';
                                    }
                                });
                            }
                        });
                    })
                    .catch(error => console.warn('[Global Index Tools]', error));
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initGlobalIndexTools);
        } else {
            initGlobalIndexTools();
        }
    })();
</script>

<style>
    .global-audit-export-tools {
        width: 100%;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #dee2e6;
    }

    .global-audit-export-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: flex-start;
        gap: 10px;
        width: 100%;
    }

    .global-audit-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
    }

    .global-filter-item {
        display: flex;
        flex-direction: column;
        min-width: 150px;
    }

    .global-filter-item label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .global-filter-item input,
    .global-filter-item select {
        min-width: 150px;
    }

    .global-audit-buttons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .global-audit-buttons .btn {
        white-space: nowrap;
    }

    @media (max-width: 576px) {
        .global-audit-export-form {
            align-items: flex-start;
        }

        .global-audit-filter,
        .global-filter-item {
            width: 100%;
        }

        .global-filter-item input,
        .global-filter-item select {
            width: 100%;
        }

        .global-audit-buttons {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>
