@extends('layouts.app')

@section('content')
    @php
        // Deteksi mode Audit
        $isAudit = (bool) ($isAudit ?? ($sample_bulanan->is_audit ?? false));

        // Normalisasi Sample Storage
        $selectedStorage = $sample_bulanan->sample_storage ?? [];

        if (is_string($selectedStorage)) {
            $decodedStorage = json_decode($selectedStorage, true);
            $selectedStorage = is_array($decodedStorage) ? $decodedStorage : [];
        }

        if (!is_array($selectedStorage)) {
            $selectedStorage = [];
        }

        // Normalisasi data sample
        $samples = $sample_bulanan->sample ?? [];

        if (is_string($samples)) {
            $decodedSamples = json_decode($samples, true);
            $samples = is_array($decodedSamples) ? $decodedSamples : [];
        }

        if (!is_array($samples)) {
            $samples = [];
        }

        // Produk untuk JavaScript
        $produkOptions = $produks->pluck('nama_produk')->values()->all();
    @endphp

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">

                {{-- HEADER AUDIT --}}
                @if ($isAudit)
                    <div class="audit-breadcrumb mb-3">
                        <a href="{{ route('sample_bulanan.audit') }}">
                            <i class="bi bi-arrow-left me-1"></i>Data Audit
                        </a>
                        <span class="mx-2">/</span>
                        <span class="fw-bold">Edit Data Audit</span>
                    </div>

                    <div class="alert audit-info d-flex align-items-start mb-4" role="alert">
                        <i class="bi bi-shield-check me-3 fs-4"></i>
                        <div>
                            <strong class="d-block mb-1">Halaman Edit Data Audit</strong>
                            <div class="small">
                                Anda sedang mengubah snapshot data Audit.
                                Perubahan hanya berlaku pada data Audit dan tidak
                                mengubah data operasional asli.
                            </div>
                        </div>
                    </div>
                @endif

                {{-- JUDUL --}}
                <h4 class="mb-4">
                    <i class="bi bi-pencil-square"></i>
                    Edit Sample Bulanan RND

                    @if ($isAudit)
                        <span class="badge audit-badge ms-2">MODE AUDIT</span>
                    @endif
                </h4>

                <form method="POST" action="{{ route('sample_bulanan.update', $sample_bulanan->uuid) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS SAMPLE --}}
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Sample</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Plant</label>
                                    <input type="text" name="plant" class="form-control"
                                        value="{{ old('plant', $sample_bulanan->plant) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Sample Bulan</label>
                                    <input type="month" name="sample_bulan" class="form-control"
                                        value="{{ old('sample_bulan', $sample_bulanan->sample_bulan) }}" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ old('date', $sample_bulanan->date) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Sample Storage</label>

                                    <select id="sample_storage" name="sample_storage[]" class="selectpicker" multiple
                                        data-live-search="true" title="-- Sample Storage --" data-width="100%">
                                        <option value="Frozen (≤ –18 °C)"
                                            {{ in_array('Frozen (≤ –18 °C)', $selectedStorage) ? 'selected' : '' }}>
                                            Frozen (≤ –18 °C)
                                        </option>

                                        <option value="Chilled (0-5°C)"
                                            {{ in_array('Chilled (0-5°C)', $selectedStorage) ? 'selected' : '' }}>
                                            Chilled (0-5°C)
                                        </option>

                                        <option value="Other" {{ in_array('Other', $selectedStorage) ? 'selected' : '' }}>
                                            Other
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SAMPLE BULANAN --}}
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                            <strong>Sample Bulanan</strong>

                            <button type="button" id="addRow" class="btn btn-sm btn-light">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </button>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle" id="sampleTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Produk</th>
                                        <th>Kode Produksi</th>
                                        <th>Best Before</th>
                                        <th>Quantity (gr)</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($samples as $rowIndex => $item)
                                        <tr>
                                            <td>
                                                <select name="sample[{{ $rowIndex }}][nama_produk]"
                                                    class="form-select form-select-sm w-100" required>
                                                    <option value="">Pilih Produk</option>

                                                    @foreach ($produks as $produk)
                                                        <option value="{{ $produk->nama_produk }}"
                                                            {{ ($item['nama_produk'] ?? '') == $produk->nama_produk ? 'selected' : '' }}>
                                                            {{ $produk->nama_produk }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td>
                                                <input type="text" name="sample[{{ $rowIndex }}][kode_produksi]"
                                                    class="form-control form-control-sm"
                                                    value="{{ $item['kode_produksi'] ?? '' }}">
                                            </td>

                                            <td>
                                                <input type="date" name="sample[{{ $rowIndex }}][best_before]"
                                                    class="form-control form-control-sm"
                                                    value="{{ $item['best_before'] ?? '' }}">
                                            </td>

                                            <td>
                                                <input type="number" name="sample[{{ $rowIndex }}][quantity]"
                                                    class="form-control form-control-sm"
                                                    value="{{ $item['quantity'] ?? '' }}">
                                            </td>

                                            <td>
                                                <input type="text" name="sample[{{ $rowIndex }}][keterangan]"
                                                    class="form-control form-control-sm"
                                                    value="{{ $item['keterangan'] ?? '' }}">
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm removeRow">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if (count($samples) === 0)
                                <div class="text-center text-muted py-2" id="emptySampleMessage">
                                    Belum ada data sample. Klik tombol Tambah untuk menambahkan data.
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <strong>Catatan</strong>
                        </div>

                        <div class="card-body">
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $sample_bulanan->catatan ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- WAREHOUSE --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <strong>Warehouse</strong>
                        </div>

                        <div class="card-body">
                            <label class="form-label">Nama Warehouse</label>

                            <select id="nama_warehouse" name="nama_warehouse" class="form-control" required>
                                <option value="">--Pilih Warehouse--</option>

                                <option value="Fikri"
                                    {{ old('nama_warehouse', $sample_bulanan->nama_warehouse) == 'Fikri' ? 'selected' : '' }}>
                                    Fikri
                                </option>

                                <option value="Cahyo"
                                    {{ old('nama_warehouse', $sample_bulanan->nama_warehouse) == 'Cahyo' ? 'selected' : '' }}>
                                    Cahyo
                                </option>

                                <option value="Renaldi"
                                    {{ old('nama_warehouse', $sample_bulanan->nama_warehouse) == 'Renaldi' ? 'selected' : '' }}>
                                    Renaldi
                                </option>
                            </select>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" class="btn btn-success w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>

                        <a href="{{ route($isAudit ? 'sample_bulanan.audit' : 'sample_bulanan.index') }}"
                            class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- BOOTSTRAP SELECT --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script>

    {{-- SCRIPT SAMPLE BULANAN --}}
    <script>
        $(function() {

            // Data produk dari Laravel
            const produkOptions = @json($produkOptions);

            // Cari indeks berikutnya berdasarkan baris yang sudah ada
            let rowIndex = 0;

            $('#sampleTable tbody tr').each(function() {
                const selectName = $(this).find('select').attr('name');
                const match = selectName ? selectName.match(/sample\[(\d+)\]/) : null;

                if (match) {
                    rowIndex = Math.max(rowIndex, parseInt(match[1], 10) + 1);
                }
            });

            // Membuat pilihan produk dengan aman
            function generateOptions() {
                let html = '<option value="">Pilih Produk</option>';

                produkOptions.forEach(function(produk) {
                    const option = document.createElement('option');
                    option.value = produk;
                    option.textContent = produk;

                    html += option.outerHTML;
                });

                return html;
            }

            // Tambah baris
            $('#addRow').on('click', function() {

                const newRow = `
                <tr>
                    <td>
                        <select
                            name="sample[${rowIndex}][nama_produk]"
                            class="form-select form-select-sm w-100"
                            required
                        >
                            ${generateOptions()}
                        </select>
                    </td>

                    <td>
                        <input
                            type="text"
                            name="sample[${rowIndex}][kode_produksi]"
                            class="form-control form-control-sm"
                        >
                    </td>

                    <td>
                        <input
                            type="date"
                            name="sample[${rowIndex}][best_before]"
                            class="form-control form-control-sm"
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            name="sample[${rowIndex}][quantity]"
                            class="form-control form-control-sm"
                        >
                    </td>

                    <td>
                        <input
                            type="text"
                            name="sample[${rowIndex}][keterangan]"
                            class="form-control form-control-sm"
                        >
                    </td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm removeRow">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

                $('#sampleTable tbody').append(newRow);

                $('#emptySampleMessage').remove();

                rowIndex++;
            });

            // Hapus baris
            $(document).on('click', '.removeRow', function() {
                $(this).closest('tr').remove();

                if ($('#sampleTable tbody tr').length === 0) {
                    if ($('#emptySampleMessage').length === 0) {
                        $('#sampleTable').after(`
                        <div class="text-center text-muted py-2" id="emptySampleMessage">
                            Belum ada data sample. Klik tombol Tambah untuk menambahkan data.
                        </div>
                    `);
                    }
                }
            });

        });
    </script>

    {{-- STYLE TABEL --}}
    <style>
        table td select.form-select {
            width: 100%;
            border-radius: 6px;
            padding: 0.35rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.4;
            border: 1px solid #ccc;
            background-color: #fff;
            color: #333;
        }

        .table-bordered th,
        .table-bordered td {
            text-align: center;
            vertical-align: middle;
        }
    </style>

    {{-- STYLE AUDIT --}}
    <style>
        .audit-breadcrumb {
            background: #dc3545;
            border: 1px solid #dc3545;
            border-radius: 8px;
            padding: 11px 15px;
            font-size: .88rem;
            color: #fff;
            box-shadow: 0 2px 5px rgba(220, 53, 69, .15);
        }

        .audit-breadcrumb a {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .audit-breadcrumb a:hover {
            color: #ffe3e6;
            text-decoration: underline;
        }

        .audit-breadcrumb span {
            color: #fff !important;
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
    </style>
@endsection
