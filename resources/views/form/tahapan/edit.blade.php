@extends('layouts.app')

@section('content')
    @php
        $auditRecord = $tahapan ?? null;
        $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
    @endphp

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">

                <h4>
                    <i class="bi bi-pencil-square"></i>
                    Form Edit Pengecekan Suhu Produk

                    <span class="badge audit-badge ms-2" @if (!$isAuditMode) style="display:none" @endif>
                        MODE AUDIT
                    </span>
                </h4>

                {{-- Informasi Mode Audit --}}
                @if ($isAuditMode)
                    <div class="audit-edit-context mb-4">
                        <div class="alert audit-info d-flex align-items-start mb-0" role="alert">
                            <i class="bi bi-shield-check me-3 fs-4"></i>
                            <div>
                                <strong class="d-block mb-1">Mode Audit</strong>
                                <div class="small">
                                    Anda sedang mengubah snapshot Audit.
                                    Perubahan disimpan pada data Audit ini saja
                                    dan tidak mengubah data operasional asli.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('tahapan.update', $tahapan->uuid) }}">
                    @csrf
                    @method('PUT')

                    {{-- Identitas --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>

                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="date" class="form-control"
                                        value="{{ old('date', $tahapan->date) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Shift</label>
                                    <select name="shift" class="form-control" required>
                                        <option value="1" {{ old('shift', $tahapan->shift) == '1' ? 'selected' : '' }}>
                                            Shift 1
                                        </option>
                                        <option value="2" {{ old('shift', $tahapan->shift) == '2' ? 'selected' : '' }}>
                                            Shift 2
                                        </option>
                                        <option value="3" {{ old('shift', $tahapan->shift) == '3' ? 'selected' : '' }}>
                                            Shift 3
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Produk</label>

                                    <select id="nama_produk" name="nama_produk" class="form-control selectpicker"
                                        data-live-search="true" title="Ketik nama produk..." required>

                                        @foreach ($produks as $produk)
                                            <option value="{{ $produk->nama_produk }}"
                                                {{ old('nama_produk', $tahapan->nama_produk) == $produk->nama_produk ? 'selected' : '' }}>
                                                {{ $produk->nama_produk }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kode Produksi</label>
                                    <input type="text" name="kode_produksi" class="form-control"
                                        value="{{ old('kode_produksi', $tahapan->kode_produksi) }}" required>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Jam Mulai --}}
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <strong>Jam Mulai</strong>
                        </div>

                        <div class="card-body p-0">

                            <div class="alert alert-info mt-2 py-2 px-3" style="font-size: 0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Note:</strong>
                                Standar Suhu Produk <u>Keluar IQF</u> dan
                                <u>Cold Storage</u> adalah <u>-19 ± 1</u>.
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 text-center align-middle">

                                    <thead class="table-light">
                                        <tr>
                                            <th colspan="10">Jam Mulai</th>
                                        </tr>

                                        <tr>
                                            <th colspan="3">Filling/Portioning</th>
                                            <th>IQF</th>
                                            <th>Top Sealer</th>
                                            <th>X-Ray</th>
                                            <th>Sticker</th>
                                            <th>Shrink</th>
                                            <th>Packing Box</th>
                                            <th>Cold Storage</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        {{-- Waktu --}}
                                        <tr>
                                            <td colspan="3">
                                                <div class="input-group input-group-sm">

                                                    <input type="time" name="filling_mulai" class="form-control"
                                                        value="{{ old('filling_mulai', optional($tahapan->filling_mulai)->format('H:i')) }}">

                                                    <span class="input-group-text">s/d</span>

                                                    <input type="time" name="filling_selesai" class="form-control"
                                                        value="{{ old('filling_selesai', optional($tahapan->filling_selesai)->format('H:i')) }}">

                                                </div>
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_iqf" class="form-control form-control-sm"
                                                    value="{{ old('waktu_iqf', optional($tahapan->waktu_iqf)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_sealer"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('waktu_sealer', optional($tahapan->waktu_sealer)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_xray" class="form-control form-control-sm"
                                                    value="{{ old('waktu_xray', optional($tahapan->waktu_xray)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_sticker"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('waktu_sticker', optional($tahapan->waktu_sticker)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_shrink"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('waktu_shrink', optional($tahapan->waktu_shrink)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_packing"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('waktu_packing', optional($tahapan->waktu_packing)->format('H:i')) }}">
                                            </td>

                                            <td>
                                                <input type="time" name="waktu_cs" class="form-control form-control-sm"
                                                    value="{{ old('waktu_cs', optional($tahapan->waktu_cs)->format('H:i')) }}">
                                            </td>
                                        </tr>

                                        {{-- Tanggal --}}
                                        <tr>
                                            <td colspan="3">
                                                <input type="date" name="tanggal_filling"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_filling', optional($tahapan->tanggal_filling)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_iqf"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_iqf', optional($tahapan->tanggal_iqf)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_sealer"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_sealer', optional($tahapan->tanggal_sealer)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_xray"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_xray', optional($tahapan->tanggal_xray)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_sticker"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_sticker', optional($tahapan->tanggal_sticker)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_shrink"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_shrink', optional($tahapan->tanggal_shrink)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_packing"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_packing', optional($tahapan->tanggal_packing)->format('Y-m-d')) }}">
                                            </td>

                                            <td>
                                                <input type="date" name="tanggal_cs"
                                                    class="form-control form-control-sm"
                                                    value="{{ old('tanggal_cs', optional($tahapan->tanggal_cs)->format('Y-m-d')) }}">
                                            </td>
                                        </tr>

                                    </tbody>

                                    {{-- Header Suhu Produk --}}
                                    <thead class="table-light">
                                        <tr>
                                            <th colspan="10">Suhu Produk (°C)</th>
                                        </tr>

                                        <tr>
                                            <th>Filling</th>
                                            <th>Masuk IQF</th>
                                            <th>Keluar IQF</th>
                                            <th>Top Sealer</th>
                                            <th>X-Ray</th>
                                            <th>Sticker</th>
                                            <th>Shrink</th>
                                            <th>Downtime</th>
                                            <th>Cold Storage</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    @php
                                        $filling = is_array($tahapan->suhu_filling)
                                            ? $tahapan->suhu_filling
                                            : json_decode($tahapan->suhu_filling ?? '[]', true);

                                        $filling = is_array($filling) ? $filling : [];

                                        $masuk_iqf = json_decode($tahapan->suhu_masuk_iqf ?? '[]', true);
                                        $keluar_iqf = json_decode($tahapan->suhu_keluar_iqf ?? '[]', true);
                                        $sealer = json_decode($tahapan->suhu_sealer ?? '[]', true);
                                        $xray = json_decode($tahapan->suhu_xray ?? '[]', true);
                                        $sticker = json_decode($tahapan->suhu_sticker ?? '[]', true);
                                        $shrink = json_decode($tahapan->suhu_shrink ?? '[]', true);

                                        $masuk_iqf = is_array($masuk_iqf) ? $masuk_iqf : [];
                                        $keluar_iqf = is_array($keluar_iqf) ? $keluar_iqf : [];
                                        $sealer = is_array($sealer) ? $sealer : [];
                                        $xray = is_array($xray) ? $xray : [];
                                        $sticker = is_array($sticker) ? $sticker : [];
                                        $shrink = is_array($shrink) ? $shrink : [];

                                        $totalRow = max(
                                            count($filling),
                                            count($masuk_iqf),
                                            count($keluar_iqf),
                                            count($sealer),
                                            count($xray),
                                            count($sticker),
                                            count($shrink),
                                            1,
                                        );
                                    @endphp

                                    <tbody id="suhu-body">

                                        @for ($i = 0; $i < $totalRow; $i++)
                                            <tr>

                                                <td>
                                                    <div class="d-flex gap-1">

                                                        <input type="text"
                                                            name="suhu_filling[{{ $i }}][nama_bahan]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old("suhu_filling.$i.nama_bahan", $filling[$i]['nama_bahan'] ?? '') }}"
                                                            placeholder="Nama Bahan">

                                                        <input type="number"
                                                            name="suhu_filling[{{ $i }}][suhu]"
                                                            class="form-control form-control-sm" style="width:90px"
                                                            step="0.1"
                                                            value="{{ old("suhu_filling.$i.suhu", $filling[$i]['suhu'] ?? '') }}"
                                                            placeholder="°C">

                                                    </div>
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_masuk_iqf[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_masuk_iqf.$i", $masuk_iqf[$i] ?? '') }}">
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_keluar_iqf[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_keluar_iqf.$i", $keluar_iqf[$i] ?? '') }}">
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_sealer[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_sealer.$i", $sealer[$i] ?? '') }}">
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_xray[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_xray.$i", $xray[$i] ?? '') }}">
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_sticker[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_sticker.$i", $sticker[$i] ?? '') }}">
                                                </td>

                                                <td>
                                                    <input type="number" name="suhu_shrink[{{ $i }}]"
                                                        class="form-control form-control-sm" step="0.1"
                                                        value="{{ old("suhu_shrink.$i", $shrink[$i] ?? '') }}">
                                                </td>

                                                @if ($i == 0)
                                                    <td id="downtime-cell" rowspan="{{ $totalRow }}">
                                                        <input type="number" name="downtime"
                                                            class="form-control form-control-sm" step="0.1"
                                                            value="{{ old('downtime', $tahapan->downtime) }}">
                                                    </td>

                                                    <td id="cs-cell" rowspan="{{ $totalRow }}">
                                                        <input type="number" name="suhu_cs"
                                                            class="form-control form-control-sm" step="0.1"
                                                            value="{{ old('suhu_cs', $tahapan->suhu_cs) }}">
                                                    </td>
                                                @endif

                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-row">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>

                                            </tr>
                                        @endfor

                                        <tr id="add-row-container">
                                            <td colspan="10" class="text-center">
                                                <button type="button" id="add-row" class="btn btn-success btn-sm">
                                                    + Tambah Baris
                                                </button>
                                            </td>
                                        </tr>

                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Catatan</strong>
                        </div>

                        <div class="card-body">
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $tahapan->catatan) }}</textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-success">
                            <i class="bi bi-save"></i> Update
                        </button>

                        <a href="{{ route('tahapan.index') }}" class="btn btn-secondary mr-1">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Bootstrap Select CSS & JS --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script>

    <style>
        .table {
            width: 100%;
            table-layout: auto;
        }

        .table th,
        .table td {
            padding: 0.75rem 0.75rem;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table input.form-control-sm {
            width: 100%;
            min-width: 80px;
            font-size: 0.9rem;
        }

        .input-group-sm>.form-control,
        .input-group-sm>.input-group-text {
            height: calc(2em + 0.5rem + 2px);
            font-size: 0.9rem;
        }

        .table td table {
            width: 100%;
        }

        .table td table th,
        .table td table td {
            padding: 0.5rem;
            font-size: 0.85rem;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-align: center;
        }

        .table-sm th,
        .table-sm td {
            padding: 0.5rem;
            vertical-align: middle;
        }

        .input-group-sm>.form-control,
        .input-group-sm>.input-group-text {
            height: calc(1.5em + 0.5rem + 2px);
            font-size: 0.875rem;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .card textarea.form-control {
            resize: vertical;
        }

        .d-flex button,
        .d-flex a {
            min-width: 120px;
        }

        /* Tampilan Mode Audit */
        .audit-badge {
            background: #7c3aed;
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 6px 10px;
            border-radius: 5px;
            vertical-align: middle;
        }

        .audit-info {
            background: #f5f0ff;
            border: 1px solid #e9d5ff;
            border-left: 4px solid #7c3aed;
            border-radius: 8px;
            color: #4c1d95;
            padding: 14px 16px;
        }

        .audit-info i {
            color: #7c3aed;
        }

        .audit-info strong {
            color: #6b21a8;
            font-size: .95rem;
        }
    </style>

    {{-- Tambah dan Hapus Baris --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let index = {{ $totalRow }};

            $('#add-row').click(function() {

                const newRow = `
                <tr>
                    <td>
                        <div class="d-flex gap-1">
                            <input type="text"
                                name="suhu_filling[${index}][nama_bahan]"
                                class="form-control form-control-sm"
                                placeholder="Nama Bahan">

                            <input type="number"
                                name="suhu_filling[${index}][suhu]"
                                class="form-control form-control-sm"
                                style="width:90px"
                                step="0.1"
                                placeholder="°C">
                        </div>
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_masuk_iqf[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_keluar_iqf[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_sealer[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_xray[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_sticker[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td>
                        <input type="number"
                            name="suhu_shrink[${index}]"
                            class="form-control form-control-sm"
                            step="0.1">
                    </td>

                    <td class="text-center">
                        <button type="button"
                            class="btn btn-danger btn-sm remove-row">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

                $('#add-row-container').before(newRow);

                index++;
                updateRowspan();
            });

            $(document).on('click', '.remove-row', function() {

                if ($('#suhu-body tr').not('#add-row-container').length > 1) {
                    $(this).closest('tr').remove();
                    updateRowspan();
                }

            });

            function updateRowspan() {
                let totalRow = $('#suhu-body tr').not('#add-row-container').length;

                $('#downtime-cell').attr('rowspan', totalRow);
                $('#cs-cell').attr('rowspan', totalRow);
            }

        });
    </script>

    {{-- SOP Sheet dan Penyesuaian Otomatis Khusus Mode Audit --}}
    @if ($isAuditMode)
        <div class="card border-primary shadow-sm mt-3 mb-4" id="auditSopSheet">

            <div class="card-header bg-primary text-white">
                <strong>
                    <i class="fas fa-clipboard-check me-1"></i>
                    SOP SHEET — ACUAN AUDIT
                </strong>

                <span class="badge bg-light text-primary float-end">
                    Mode Audit
                </span>
            </div>

            <div class="card-body">

                <p class="text-muted small mb-3">
                    Acuan suhu produk berdasarkan ketentuan yang tercantum pada form.
                    Nilai aktual yang sudah sesuai dipertahankan dan nilai kosong tidak diisi.
                </p>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Parameter</th>
                                <th>Standar SOP</th>
                                <th>Tindakan Audit</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Suhu Keluar IQF</td>
                                <td>-19 ± 1°C (-20°C sampai -18°C)</td>
                                <td>Di luar rentang disesuaikan menjadi -19°C</td>
                            </tr>

                            <tr>
                                <td>Suhu Cold Storage</td>
                                <td>-19 ± 1°C (-20°C sampai -18°C)</td>
                                <td>Di luar rentang disesuaikan menjadi -19°C</td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <div class="alert alert-info py-2 mt-3 mb-0 small">
                    <strong>Catatan:</strong>
                    Suhu dalam rentang tetap dipertahankan.
                    Nilai kosong tidak diisi otomatis.
                </div>

            </div>
        </div>

        <script>
            (function() {

                function adjustTahapanAudit() {

                    const form = document.querySelector('form[action*="tahapan"]') ||
                        document.querySelector('.container-fluid form');

                    if (!form || form.dataset.tahapanAuditAdjusted === '1') {
                        return;
                    }

                    form.dataset.tahapanAuditAdjusted = '1';

                    let changed = 0;

                    const minimum = -20;
                    const maximum = -18;
                    const standard = -19;

                    function adjustInput(input) {

                        if (!input) return;

                        const rawValue = String(input.value).trim();

                        // Nilai kosong tidak diisi.
                        if (rawValue === '') return;

                        const actual = Number(rawValue.replace(',', '.'));

                        if (!Number.isFinite(actual)) return;

                        // Sesuaikan hanya jika di luar rentang SOP.
                        if (actual < minimum || actual > maximum) {

                            input.value = String(standard);

                            input.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));

                            input.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));

                            input.classList.add('border-warning');

                            input.title =
                                'Disesuaikan menjadi -19°C berdasarkan standar SOP -19 ± 1°C';

                            changed++;
                        }
                    }

                    // Suhu Keluar IQF: seluruh baris.
                    form.querySelectorAll('[name^="suhu_keluar_iqf["]')
                        .forEach(function(input) {
                            adjustInput(input);
                        });

                    // Suhu Cold Storage.
                    adjustInput(form.querySelector('[name="suhu_cs"]'));

                    // Tampilkan informasi jika ada penyesuaian.
                    if (changed > 0) {

                        const notice = document.createElement('div');

                        notice.className = 'alert alert-warning mt-3';

                        notice.innerHTML =
                            '<strong>Penyesuaian Audit:</strong> ' +
                            changed +
                            ' nilai suhu yang berada di luar rentang SOP -19 ± 1°C ' +
                            'telah disesuaikan menjadi -19°C. ' +
                            'Nilai yang sudah sesuai dan nilai kosong tetap dipertahankan.';

                        const firstCard = form.querySelector('.card');

                        if (firstCard) {
                            firstCard.parentNode.insertBefore(notice, firstCard);
                        } else {
                            form.prepend(notice);
                        }
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', adjustTahapanAudit);
                } else {
                    adjustTahapanAudit();
                }

            })();
        </script>
    @endif
@endsection
