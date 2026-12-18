@extends('layouts.app')

@section('title', 'Master Standar Audit')
@section('page-title', 'MASTER STANDAR AUDIT')

@section('content')
    <div class="container-fluid py-3 audit-standard-page">

        {{-- PAGE HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="mb-1">Master Standar Audit</h4>
                <div class="text-muted small">
                    Atur parameter dan nilai standar yang akan digunakan pada Mode Audit.
                </div>
            </div>

            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#standardModal"
                onclick="resetStandardForm()">
                <i class="bi bi-plus-circle me-1"></i> Tambah
            </button>
        </div>

        {{-- INFORMATION --}}
        <div class="alert alert-info mt-3 mb-0 small">
            <i class="fas fa-info-circle me-1"></i>
            Hanya parameter yang sudah terdaftar pada katalog yang dapat dipilih.
            Parameter yang belum dipetakan akan ditambahkan setelah struktur field form diverifikasi.
        </div>

        <br>

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ALERT VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali input:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TABLE CARD --}}
        <div class="card shadow-sm standard-table-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover align-middle mb-0">
                        <thead class="standard-table-header">
                            <tr>
                                <th class="text-center" style="width: 55px;">No.</th>
                                <th>Menu</th>
                                <th>Parameter</th>
                                <th>Standar</th>
                                {{-- <th>Satuan</th>
                                <th class="text-center">Status</th> --}}
                                <th class="text-center" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($standards as $i => $standard)
                                @php
                                    $moduleLabel = $catalog[$standard->module]['label'] ?? ucfirst($standard->module);

                                    $editPayload = [
                                        'id' => $standard->id,
                                        'module' => $standard->module,
                                        'field_key' => $standard->field_key,
                                        'standard_type' => $standard->standard_type,
                                        'min_value' => $standard->min_value,
                                        'max_value' => $standard->max_value,
                                        'target_value' => $standard->target_value,
                                        'text_value' => $standard->text_value,
                                        'option_value' => $standard->option_value,
                                        'unit' => $standard->unit,
                                        'description' => $standard->description,
                                        'is_active' => $standard->is_active,
                                    ];
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>

                                    <td>
                                        {{ $moduleLabel }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $standard->parameter_name }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($standard->text_value !== null)
                                            {{ $standard->text_value }}
                                            @if ($standard->target_value !== null)
                                                <small class="text-muted d-block">
                                                    Suhu:
                                                    {{ rtrim(rtrim(number_format((float) $standard->target_value, 4, '.', ''), '0'), '.') }}
                                                </small>
                                            @endif
                                        @elseif ($standard->standard_type === 'range')
                                            {{ $standard->min_value !== null ? rtrim(rtrim(number_format((float) $standard->min_value, 4, '.', ''), '0'), '.') : '-' }}
                                            –
                                            {{ $standard->max_value !== null ? rtrim(rtrim(number_format((float) $standard->max_value, 4, '.', ''), '0'), '.') : '-' }}

                                            @if ($standard->target_value !== null)
                                                <small class="text-muted d-block">
                                                    Target:
                                                    {{ rtrim(rtrim(number_format((float) $standard->target_value, 4, '.', ''), '0'), '.') }}
                                                </small>
                                            @endif
                                        @else
                                            {{ $standard->target_value !== null ? rtrim(rtrim(number_format((float) $standard->target_value, 4, '.', ''), '0'), '.') : '-' }}
                                        @endif
                                        @if ($standard->option_value)
                                            <small
                                                class="text-muted d-block">{{ $standard->module === 'cooking' ? 'Sub Produk' : 'Pilihan' }}:
                                                {{ $standard->option_value }}</small>
                                        @endif
                                    </td>

                                    {{-- <td>
                                        {{ $standard->unit ?: '-' }}
                                    </td>

                                    <td class="text-center">
                                        @if ($standard->is_active)
                                            <span class="text-success fw-semibold">Aktif</span>
                                        @else
                                            <span class="text-muted">Nonaktif</span>
                                        @endif
                                    </td> --}}

                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-warning btn-sm me-1" title="Edit Standar"
                                            onclick='editStandard(@json($editPayload))'>
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <form action="{{ route('audit-standards.destroy', $standard) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus standar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm" type="submit" title="Hapus Standar">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        Belum ada standar Audit. Klik Tambah Standar untuk mulai mengatur parameter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{-- MODAL TAMBAH / EDIT STANDAR --}}
    <div class="modal fade" id="standardModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="standardForm" method="POST" action="{{ route('audit-standards.store') }}">
                    @csrf

                    <div id="standardMethod"></div>

                    {{-- HEADER --}}
                    <div class="modal-header px-4 py-3">
                        <div>
                            <h5 class="modal-title mb-1" id="standardModalTitle">
                                Tambah Standar Audit
                            </h5>
                            <small class="text-muted">
                                Pilih parameter yang ingin diberlakukan pada Mode Audit.
                            </small>
                        </div>

                        <button type="button" class="btn-close" aria-label="Close" onclick="closeStandardModal()"></button>
                    </div>

                    {{-- BODY --}}
                    <div class="modal-body px-4 py-4">
                        <div class="row g-3">

                            {{-- MENU --}}
                            <div class="col-md-6">
                                <label class="form-label">
                                    Menu <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="module" id="standardModule" required
                                    onchange="refreshParameters()">
                                    <option value="">Pilih menu</option>
                                    @foreach ($catalog as $key => $module)
                                        <option value="{{ $key }}">
                                            {{ $module['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- PARAMETER --}}
                            <div class="col-md-6">
                                <label class="form-label">
                                    Parameter <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="field_key" id="standardField" required>
                                    <option value="">Pilih parameter</option>
                                </select>
                            </div>

                            {{-- SUB PRODUK / PILIHAN --}}
                            <div class="col-md-6 d-none" id="optionValueWrap">
                                <label class="form-label" id="optionValueLabel">
                                    Pilihan
                                </label>
                                <select class="form-select" name="option_value" id="optionValue"></select>
                            </div>

                            {{-- JENIS STANDAR --}}
                            <div class="col-md-6 numeric-standard-field">
                                <label class="form-label">
                                    Jenis Standar <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="standard_type" id="standardType"
                                    onchange="toggleStandardType()" required>
                                    <option value="range">Rentang minimum – maksimum</option>
                                    <option value="fixed">Nilai tetap</option>
                                </select>
                            </div>

                            {{-- CATATAN FORMAT ANGKA --}}
                            <div class="col-12 numeric-standard-field">
                                <div class="standard-number-note">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Gunakan koma (,) untuk angka desimal.
                                    Contoh: <strong>75,5</strong> atau <strong>-18,5</strong>.
                                </div>
                            </div>

                            {{-- MINIMUM --}}
                            <div class="col-md-6 range-field numeric-standard-field">
                                <label class="form-label">
                                    Nilai Minimum <span class="text-danger">*</span>
                                </label>
                                <input type="text" inputmode="decimal" autocomplete="off"
                                    class="form-control decimal-input" name="min_value" id="standardMin"
                                    placeholder="Contoh: 75,5">
                            </div>

                            {{-- MAKSIMUM --}}
                            <div class="col-md-6 range-field numeric-standard-field">
                                <label class="form-label">
                                    Nilai Maksimum <span class="text-danger">*</span>
                                </label>
                                <input type="text" inputmode="decimal" autocomplete="off"
                                    class="form-control decimal-input" name="max_value" id="standardMax"
                                    placeholder="Contoh: 90,5">
                            </div>

                            {{-- NILAI TARGET --}}
                            <div class="col-md-6 fixed-field numeric-standard-field d-none">
                                <label class="form-label">
                                    Nilai Target <span class="text-danger">*</span>
                                </label>
                                <input type="text" inputmode="decimal" autocomplete="off"
                                    class="form-control decimal-input" name="target_value" id="standardTarget"
                                    placeholder="Contoh: 90,5">
                            </div>

                            {{-- IQF: SUHU --}}
                            <div class="col-md-6 d-none" id="numericTextWrap">
                                <label class="form-label">
                                    Suhu Standar (°C) <span class="text-danger">*</span>
                                </label>
                                <input type="text" inputmode="decimal" autocomplete="off"
                                    class="form-control decimal-input" name="target_value" id="numericTextTarget"
                                    placeholder="Contoh: -18,5">
                                <small class="text-muted mt-1 d-block">
                                    Gunakan koma (,) untuk angka desimal.
                                </small>
                            </div>

                            {{-- STANDAR TEKS / KETERANGAN --}}
                            <div class="col-md-6 d-none" id="textValueWrap">
                                <label class="form-label" id="textValueLabel">
                                    Standar Teks
                                </label>
                                <input type="text" class="form-control" name="text_value" id="textValue"
                                    maxlength="2000" placeholder="Masukkan keterangan atau standar teks">
                            </div>

                            {{-- UNIT TERSEMBUNYI --}}
                            <input type="hidden" name="unit" id="standardUnit">

                            {{-- CATATAN TAMBAHAN --}}
                            <div class="col-12">
                                <label class="form-label">
                                    Catatan Tambahan
                                </label>
                                <textarea class="form-control" name="description" id="standardDescription" rows="3"
                                    placeholder="Tambahkan catatan jika diperlukan"></textarea>
                            </div>

                            {{-- STATUS AKTIF --}}
                            <input type="hidden" name="is_active" id="standardActive" value="1">

                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer px-4 py-3">
                        <button type="button" class="btn btn-secondary" onclick="closeStandardModal()">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            💾 Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        #standardModal .modal-content {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
        }

        #standardModal .modal-header {
            border-bottom: 1px solid #edf0f5;
            background: #fff;
        }

        #standardModal .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        #standardModal .modal-header small {
            font-size: 12px;
        }

        #standardModal .modal-body {
            background: #fff;
        }

        #standardModal .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        #standardModal .form-control,
        #standardModal .form-select {
            min-height: 42px;
            border: 1px solid #dfe4ec;
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 13px;
            box-shadow: none;
        }

        #standardModal .form-control:focus,
        #standardModal .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .09);
        }

        #standardModal textarea.form-control {
            min-height: 85px;
            resize: vertical;
        }

        #standardModal .standard-number-note {
            padding: 9px 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            color: #64748b;
            font-size: 12px;
        }

        #standardModal .standard-number-note i {
            color: #4f46e5;
        }

        #standardModal .modal-footer {
            border-top: 1px solid #edf0f5;
            background: #fafbfc;
        }

        #standardModal .modal-footer .btn {
            min-height: 38px;
            padding: 8px 18px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
        }

        /* #standardModal .modal-footer .btn-primary {
            background: #4f46e5;
            border-color: #4f46e5;
        } */

        @media (max-width: 576px) {
            #standardModal .modal-body {
                padding: 18px !important;
            }

            #standardModal .modal-header,
            #standardModal .modal-footer {
                padding: 14px 18px !important;
            }
        }
    </style>

    {{-- JAVASCRIPT --}}
    <script>
        const auditStandardCatalog = @json($catalog);

        function currentParameter() {
            const module = document.getElementById('standardModule').value;
            const field = document.getElementById('standardField').value;
            return auditStandardCatalog[module]?.parameters?.[field] || {};
        }

        function refreshParameters(selected = '') {
            const module = document.getElementById('standardModule').value;
            const field = document.getElementById('standardField');
            field.innerHTML = '<option value="">Pilih parameter</option>';
            Object.entries(auditStandardCatalog[module]?.parameters || {}).forEach(([key, item]) => {
                const option = document.createElement('option');
                option.value = key;
                option.textContent = item.label;
                option.dataset.unit = item.unit || '';
                if (key === selected) option.selected = true;
                field.appendChild(option);
            });
            fillUnitFromParameter();
            renderParameterInput();
        }

        function fillUnitFromParameter() {
            const option = document.getElementById('standardField').selectedOptions[0];
            document.getElementById('standardUnit').value = option?.dataset.unit || '';
        }

        function setVisible(selector, visible) {
            document.querySelectorAll(selector).forEach(el => el.classList.toggle('d-none', !visible));
        }

        function renderParameterInput() {
            const parameter = currentParameter();
            const type = parameter.input_type || (Object.keys(parameter).length ? 'numeric' : 'none');
            const optionWrap = document.getElementById('optionValueWrap');
            const optionSelect = document.getElementById('optionValue');
            const textWrap = document.getElementById('textValueWrap');
            const textInput = document.getElementById('textValue');
            const numTextWrap = document.getElementById('numericTextWrap');
            const numTextInput = document.getElementById('numericTextTarget');
            const numeric = type === 'numeric' || type === 'sub_product_numeric';

            setVisible('.numeric-standard-field', numeric);
            optionWrap.classList.toggle('d-none', !(type === 'select' || type === 'sub_product_numeric'));
            textWrap.classList.toggle('d-none', !(type === 'text' || type === 'numeric_text'));
            numTextWrap.classList.toggle('d-none', type !== 'numeric_text');

            optionSelect.innerHTML = '<option value="">Pilih</option>';
            (parameter.options || []).forEach(value => {
                const opt = document.createElement('option');
                opt.value = value;
                opt.textContent = value;
                optionSelect.appendChild(opt);
            });
            document.getElementById('optionValueLabel').textContent = type === 'sub_product_numeric' ? 'Sub Produk' :
                'Kondisi';
            document.getElementById('textValueLabel').textContent = type === 'numeric_text' ? 'Keterangan' : (type ===
                'text' ? 'Standar Setting' : 'Nilai Standar');

            document.getElementById('standardType').disabled = !numeric;
            document.getElementById('standardType').required = numeric;
            document.getElementById('standardMin').disabled = !numeric;
            document.getElementById('standardMax').disabled = !numeric;
            document.getElementById('standardTarget').disabled = !numeric;
            optionSelect.disabled = !(type === 'select' || type === 'sub_product_numeric');
            optionSelect.required = type === 'select' || type === 'sub_product_numeric';
            textInput.disabled = !(type === 'text' || type === 'numeric_text');
            textInput.required = type === 'text' || type === 'numeric_text';
            numTextInput.disabled = type !== 'numeric_text';
            numTextInput.required = type === 'numeric_text';
            if (numeric) toggleStandardType();
        }

        document.getElementById('standardField').addEventListener('change', () => {
            fillUnitFromParameter();
            renderParameterInput();
        });

        function toggleStandardType() {
            const fixed = document.getElementById('standardType').value === 'fixed';
            document.querySelectorAll('#standardModal .range-field').forEach(el => el.classList.toggle('d-none', fixed));
            document.querySelectorAll('#standardModal .fixed-field').forEach(el => el.classList.toggle('d-none', !fixed));
            const min = document.getElementById('standardMin'),
                max = document.getElementById('standardMax'),
                target = document.getElementById('standardTarget');
            min.required = !fixed && !min.disabled;
            max.required = !fixed && !max.disabled;
            target.required = fixed && !target.disabled;
        }

        function formatAuditNumber(value) {
            if (value === null || value === undefined || value === '') {
                return '';
            }

            const number = Number(value);
            if (!Number.isFinite(number)) {
                return value;
            }

            // Hilangkan nol di belakang desimal: 90.00 menjadi 90, 75.50 menjadi 75.5.
            return String(number);
        }

        // Izinkan koma atau titik sebagai pemisah desimal.
        // Sebelum dikirim ke Laravel, koma dinormalisasi menjadi titik agar lolos validasi numeric.
        function normalizeDecimalValue(value) {
            const cleaned = String(value ?? '').trim().replace(/\s+/g, '');
            if (!cleaned) return '';
            return cleaned.replace(',', '.');
        }

        document.getElementById('standardForm').addEventListener('submit', function() {
            this.querySelectorAll('.decimal-input').forEach(input => {
                input.value = normalizeDecimalValue(input.value);
            });
        });

        // Saat pengguna keluar dari kolom, rapikan angka dan hilangkan nol desimal berlebih.
        document.querySelectorAll('.decimal-input').forEach(input => {
            input.addEventListener('blur', function() {
                const normalized = normalizeDecimalValue(this.value);
                if (normalized !== '' && Number.isFinite(Number(normalized))) {
                    this.value = formatAuditNumber(normalized);
                }
            });
        });

        function resetStandardForm() {
            const form = document.getElementById('standardForm');
            form.reset();

            form.action = @json(route('audit-standards.store'));
            document.getElementById('standardMethod').innerHTML = '';
            document.getElementById('standardModalTitle').textContent = 'Tambah Standar Audit';

            // Standar selalu aktif; input disembunyikan dari pengguna.
            document.getElementById('standardActive').value = '1';
            document.getElementById('standardUnit').value = '';
            document.getElementById('numericTextTarget').value = '';
            document.getElementById('standardDescription').value = '';

            refreshParameters();
        }

        function editStandard(data) {
            const form = document.getElementById('standardForm');
            if (!data || !data.id) return;

            form.action = @json(route('audit-standards.update', '__ID__')).replace('__ID__', encodeURIComponent(data.id));
            document.getElementById('standardMethod').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            document.getElementById('standardModule').value = data.module;

            refreshParameters(data.field_key);

            document.getElementById('standardType').value = data.standard_type === 'range' ? 'range' : 'fixed';
            document.getElementById('standardMin').value = formatAuditNumber(data.min_value);
            document.getElementById('standardMax').value = formatAuditNumber(data.max_value);
            document.getElementById('standardTarget').value = formatAuditNumber(data.target_value);
            document.getElementById('numericTextTarget').value = formatAuditNumber(data.target_value);
            document.getElementById('optionValue').value = data.option_value ?? '';
            document.getElementById('textValue').value = data.text_value ?? '';
            document.getElementById('standardUnit').value = data.unit ?? '';
            document.getElementById('standardDescription').value = data.description ?? '';

            // Pertahankan status aktif dan pastikan nilai yang dikirim adalah aktif.
            document.getElementById('standardActive').value = '1';

            document.getElementById('standardModalTitle').textContent = 'Edit Standar Audit';
            renderParameterInput();
            toggleStandardType();
            openStandardModal();
        }

        // =========================================
        // BUKA MODAL MANUAL
        // =========================================
        function openStandardModal() {
            const modalElement = document.getElementById('standardModal');

            // Hapus backdrop lama jika masih ada
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                backdrop.remove();
            });

            modalElement.classList.add('show');
            modalElement.style.display = 'block';
            modalElement.removeAttribute('aria-hidden');
            modalElement.setAttribute('aria-modal', 'true');
            modalElement.setAttribute('role', 'dialog');

            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.body.style.paddingRight = '0px';

            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';

            document.body.appendChild(backdrop);
        }

        // =========================================
        // TUTUP MODAL MANUAL
        // =========================================
        function closeStandardModal() {
            const modalElement = document.getElementById('standardModal');

            modalElement.classList.remove('show');
            modalElement.style.display = 'none';
            modalElement.setAttribute('aria-hidden', 'true');
            modalElement.removeAttribute('aria-modal');

            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';

            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                backdrop.remove();
            });
        }

        // Tutup modal ketika klik area luar modal
        document.getElementById('standardModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeStandardModal();
            }
        });

        // Tutup modal menggunakan tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modalElement = document.getElementById('standardModal');

                if (modalElement.classList.contains('show')) {
                    closeStandardModal();
                }
            }
        });

        // Inisialisasi tampilan awal
        toggleStandardType();
    </script>

    <style>
        /* =========================================
                       MASTER STANDAR AUDIT - TABLE
                    ========================================= */

        .audit-standard-page .standard-table-card {
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            background: #fff;
        }

        .audit-standard-page .standard-table-card .card-body {
            padding: 1.25rem;
        }

        .audit-standard-page .table {
            margin-bottom: 0;
            font-size: .85rem;
            color: #212529;
        }

        .audit-standard-page .table th,
        .audit-standard-page .table td {
            vertical-align: middle;
            border-color: #dee2e6;
        }

        .audit-standard-page .table thead th {
            background-color: #cfe2ff;
            color: #000;
            font-weight: 600;
            border-color: #dee2e6;
            white-space: nowrap;
            padding: .75rem;
        }

        .audit-standard-page .table tbody td {
            padding: .65rem .75rem;
        }

        .audit-standard-page .table-striped tbody tr:nth-of-type(odd)>* {
            background-color: #f8f9fa;
        }

        .audit-standard-page .table-hover tbody tr:hover>* {
            background-color: #e9ecef;
        }

        .audit-standard-page .table .btn {
            min-width: 30px;
        }

        .audit-standard-page .table small {
            font-size: .78rem;
        }

        /* =========================================
                       MASTER STANDAR AUDIT - MODAL
                    ========================================= */

        #standardModal .modal-content {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .13);
        }

        #standardModal .modal-header {
            padding: 20px 24px;
            background: #fff;
            border-bottom: 1px solid #edf0f5;
        }

        #standardModal .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        #standardModal .modal-header small {
            font-size: 12px;
            color: #94a3b8 !important;
        }

        #standardModal .modal-body {
            padding: 24px;
            background: #fff;
        }

        #standardModal .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
        }

        #standardModal .text-danger {
            font-weight: 600;
        }

        #standardModal .form-control,
        #standardModal .form-select {
            min-height: 42px;
            padding: 9px 12px;
            font-size: 13px;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: none;
            transition: all .2s ease;
        }

        #standardModal .form-control:hover,
        #standardModal .form-select:hover {
            border-color: #cbd5e1;
        }

        #standardModal .form-control:focus,
        #standardModal .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .09);
        }

        #standardModal .form-control::placeholder {
            color: #a0aaba;
            font-size: 12px;
        }

        #standardModal textarea.form-control {
            min-height: 85px;
            resize: vertical;
        }

        #standardModal .range-field,
        #standardModal .fixed-field {
            transition: all .2s ease;
        }

        #standardModal .form-check {
            padding: 12px 15px 12px 42px;
            background: #f8fafc;
            border: 1px solid #edf0f5;
            border-radius: 9px;
        }

        #standardModal .form-check-input {
            cursor: pointer;
            margin-top: 2px;
        }

        #standardModal .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        #standardModal .form-check-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
        }

        #standardModal .modal-footer {
            padding: 15px 24px;
            background: #fafbfc;
            border-top: 1px solid #edf0f5;
            gap: 8px;
        }

        #standardModal .modal-footer .btn {
            padding: 9px 17px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
        }

        /* #standardModal .modal-footer .btn-primary {
            background: #4f46e5;
            border-color: #4f46e5;
            box-shadow: 0 3px 8px rgba(79, 70, 229, .15);
        }

        #standardModal .modal-footer .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        } */

        #standardModal .btn-close {
            opacity: .5;
        }

        #standardModal .btn-close:hover {
            opacity: 1;
        }

        /* =========================================
                       RESPONSIVE
                    ========================================= */

        @media (max-width: 576px) {
            .audit-standard-page .standard-table-card .card-body {
                padding: .75rem;
            }

            #standardModal .modal-body {
                padding: 18px;
            }

            #standardModal .modal-header,
            #standardModal .modal-footer {
                padding: 15px 18px;
            }
        }
    </style>
@endsection
