@extends('layouts.app')

@section('content')

@php
    $auditRecord = $data ?? null;
    $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
@endphp

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Pemeriksaan Pemasakan dengan Steamer
                    <span class="badge audit-badge ms-2" @if(!$isAuditMode) style="display:none" @endif>MODE AUDIT</span>

@if($isAuditMode)
    {{-- SOP SHEET AUDIT: acuan ditarik dari label/instruksi yang sudah ada pada form --}}
    <div class="card border-primary shadow-sm mt-3 mb-4" id="auditSopSheet">
        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
            <strong><i class="fas fa-clipboard-check me-1"></i> SOP SHEET — ACUAN AUDIT</strong>
            <span class="badge bg-light text-primary">Mode Audit</span>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Acuan di bawah dibaca dari label, satuan, rentang, dan instruksi yang tersedia pada form menu ini. Kolom kosong tetap kosong. Panel ini tidak mengubah atau menimpa nilai pengukuran aktual.</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th style="width:45%">Parameter / Label Form</th><th>Ketentuan yang tertulis pada label</th></tr></thead>
                    <tbody id="auditSopSheetBody"><tr><td colspan="2" class="text-muted text-center">Membaca ketentuan dari label form…</td></tr></tbody>
                </table>
            </div>
            <div class="alert alert-info py-2 mt-3 mb-0 small">
                <strong>Catatan:</strong> Nilai aktual yang sesuai dipertahankan; nilai yang tidak sesuai perlu ditinjau terhadap ketentuan SOP; nilai kosong tidak diisi otomatis. Nilai asli tetap menjadi catatan pemeriksaan.
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const body = document.getElementById('auditSopSheetBody');
        if (!body) return;
        const labels = Array.from(document.querySelectorAll('form label, form th'));
        const rows = [];
        const seen = new Set();
        const relevant = /(standar|std|target|minimal|min\.|maksimal|max\.|rentang|\d+(?:[.,]\d+)?\s*(?:-|s\/d|hingga|°?c|ppm|gr|gram|kg|menit|detik|%))/i;
        labels.forEach(function (el) {
            const text = (el.innerText || el.textContent || '').replace(/\s+/g, ' ').trim();
            if (!text || !relevant.test(text)) return;
            const key = text.toLowerCase();
            if (seen.has(key)) return;
            seen.add(key);
            rows.push(text);
        });
        body.innerHTML = '';
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="2" class="text-muted text-center">Belum ada angka atau ketentuan eksplisit pada label form. Periksa instruksi menu sebelum menetapkan standar.</td></tr>';
            return;
        }
        rows.forEach(function (text) {
            const tr = document.createElement('tr');
            const td1 = document.createElement('td');
            const td2 = document.createElement('td');
            td1.textContent = text;
            td2.textContent = text.match(/(?:standar|\bstd\b|target|minimal|min\.|maksimal|max\.|rentang).*|\d+(?:[.,]\d+)?\s*(?:-|s\/d|hingga|°?c|ppm|gr|gram|kg|menit|detik|%).*?/i)?.[0] || 'Ikuti ketentuan pada label';
            tr.appendChild(td1); tr.appendChild(td2); body.appendChild(tr);
        });
    });
    </script>
@endif

                </h4>
@if($isAuditMode)
    <div class="audit-edit-context mb-4">
        <div class="audit-breadcrumb mb-3">
            <a href="{{ route('steamer.audit') }}">
                <i class="bi bi-arrow-left me-1"></i> Data Audit
            </a>
            <span class="mx-2">/</span>
            <span class="fw-bold">Edit Data Audit</span>
        </div>

        <div class="alert audit-info d-flex align-items-start mb-0" role="alert">
            <i class="bi bi-shield-check me-3 fs-4"></i>
            <div>
                <strong class="d-block mb-1">Mode Audit</strong>
                <div class="small">
                    Anda sedang mengubah snapshot Audit. Perubahan disimpan pada data Audit ini saja
                    dan tidak mengubah data operasional asli.
                </div>
            </div>
        </div>
    </div>
@endif

            <form method="POST" action="{{ route('steamer.update', $data->uuid) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Bagian Identitas --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <strong>Identitas Pemeriksaan</strong>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal</label>
                                <input type="date" id="dateInput" name="date" class="form-control"
                                value="{{ old('date', $data->date) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shift</label>
                                <select id="shiftInput" name="shift" class="form-control" required>
                                    <option value="1" {{ old('shift', $data->shift) == '1' ? 'selected' : '' }}>Shift 1</option>
                                    <option value="2" {{ old('shift', $data->shift) == '2' ? 'selected' : '' }}>Shift 2</option>
                                    <option value="3" {{ old('shift', $data->shift) == '3' ? 'selected' : '' }}>Shift 3</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Produk</label>
                                <select id="nama_produk" name="nama_produk" class="form-control selectpicker" data-live-search="true" title="Ketik nama produk..." required>
                                    @foreach($produks as $produk)
                                    <option value="{{ $produk->nama_produk }}"
                                        {{ old('nama_produk', $data->nama_produk) == $produk->nama_produk ? 'selected' : '' }}>
                                        {{ $produk->nama_produk }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bagian Pemeriksaan Steamer --}}
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                        <strong>Pemasakan dengan Steamer</strong>
                        <button type="button" id="addSteamerColumn" class="btn btn-primary btn-sm">
                            + Tambah Pemeriksaan
                        </button>
                    </div>
                    <div class="card-body table-responsive" style="overflow-x:auto;">
                        <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                            <i class="bi bi-info-circle"></i>
                            <strong>Catatan:</strong>  
                            <i class="bi bi-check-circle text-success"></i>  Checkbox apabila hasil <u>Oke</u>.  
                            Kosongkan Checkbox apabila hasil <u>Tidak Oke</u>.  
                        </div>

                        <table class="table table-bordered table-sm text-center align-middle" id="steamerTable">
                            <thead class="table-light">
                                <tr id="headerRow">
                                    <th style="min-width: 220px; text-align: left;">Parameter</th>
                                    @foreach($steamingData as $i => $steam)
                                    <th>Pemeriksaan {{ $i+1 }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                {{-- --- Parameter Utama --- --}}
                                <tr data-field="kode_produksi">
                                    <td class="text-left">Kode Produksi</td>
                                    @foreach($steamingData as $i => $steam)
                                    <td><input type="text" name="steaming[{{ $i }}][kode_produksi]"
                                        value="{{ $steam['kode_produksi'] ?? '' }}" class="form-control form-control-sm"></td>
                                        @endforeach
                                    </tr>
                                    <tr data-field="suhu_rm">
                                        <td class="text-left">T. Raw Material (°C)</td>
                                        @foreach($steamingData as $i => $steam)
                                        <td><input type="text" name="steaming[{{ $i }}][suhu_rm]"
                                            value="{{ $steam['suhu_rm'] ?? '' }}" class="form-control form-control-sm"></td>
                                            @endforeach
                                        </tr>
                                        <tr data-field="jumlah_tray">
                                            <td class="text-left">Jumlah Tray</td>
                                            @foreach($steamingData as $i => $steam)
                                            <td><input type="text" name="steaming[{{ $i }}][jumlah_tray]"
                                                value="{{ $steam['jumlah_tray'] ?? '' }}" class="form-control form-control-sm"></td>
                                                @endforeach
                                            </tr>

                                            {{-- --- STEAMING --- --}}
                                            <tr class="section-header">
                                                <td colspan="{{ count($steamingData)+1 }}" class="text-left fw-bold bg-light">STEAMING</td>
                                            </tr>
                                            <tr data-field="suhu_ruang">
                                                <td class="text-left">T. Ruang (°C)</td>
                                                @foreach($steamingData as $i => $steam)
                                                <td><input type="text" name="steaming[{{ $i }}][suhu_ruang]"
                                                    value="{{ $steam['suhu_ruang'] ?? '' }}" class="form-control form-control-sm"></td>
                                                    @endforeach
                                                </tr>
                                                <tr data-field="suhu_produk">
                                                    <td class="text-left">T. Produk (°C)</td>
                                                    @foreach($steamingData as $i => $steam)
                                                    <td><input type="text" name="steaming[{{ $i }}][suhu_produk]"
                                                        value="{{ $steam['suhu_produk'] ?? '' }}" class="form-control form-control-sm"></td>
                                                        @endforeach
                                                    </tr>
                                                    <tr data-field="suhu_after">
                                                        <td class="text-left">T. Produk setelah 1 Menit (°C)</td>
                                                        @foreach($steamingData as $i => $steam)
                                                        <td><input type="text" name="steaming[{{ $i }}][suhu_after]"
                                                            value="{{ $steam['suhu_after'] ?? '' }}" class="form-control form-control-sm"></td>
                                                            @endforeach
                                                        </tr>
                                                        <tr data-field="waktu">
                                                            <td class="text-left">Waktu (Menit)</td>
                                                            @foreach($steamingData as $i => $steam)
                                                            <td><input type="number" name="steaming[{{ $i }}][waktu]"
                                                                value="{{ $steam['waktu'] ?? '' }}" class="form-control form-control-sm"></td>
                                                                @endforeach
                                                            </tr>
                                                            <tr data-field="keterangan">
                                                                <td class="text-left">Keterangan</td>
                                                                @foreach($steamingData as $i => $steam)
                                                                <td><input type="text" name="steaming[{{ $i }}][keterangan]"
                                                                    value="{{ $steam['keterangan'] ?? '' }}" class="form-control form-control-sm"></td>
                                                                    @endforeach
                                                                </tr>

                                                                {{-- --- LAMA PROSES --- --}}
                                                                <tr class="section-header">
                                                                    <td colspan="{{ count($steamingData)+1 }}" class="text-left fw-bold bg-light">LAMA PROSES</td>
                                                                </tr>
                                                                <tr data-field="jam_mulai">
                                                                    <td class="text-left">Jam Mulai</td>
                                                                    @foreach($steamingData as $i => $steam)
                                                                    <td><input type="time" name="steaming[{{ $i }}][jam_mulai]"
                                                                        value="{{ $steam['jam_mulai'] ?? '' }}" class="form-control form-control-sm"></td>
                                                                        @endforeach
                                                                    </tr>
                                                                    <tr data-field="jam_selesai">
                                                                        <td class="text-left">Jam Selesai</td>
                                                                        @foreach($steamingData as $i => $steam)
                                                                        <td><input type="time" name="steaming[{{ $i }}][jam_selesai]"
                                                                            value="{{ $steam['jam_selesai'] ?? '' }}" class="form-control form-control-sm"></td>
                                                                            @endforeach
                                                                        </tr>

                                                                        {{-- --- SENSORI --- --}}
                                                                        <tr class="section-header">
                                                                            <td colspan="{{ count($steamingData)+1 }}" class="text-left fw-bold bg-light">SENSORI</td>
                                                                        </tr>
                                                                        @php
                                                                        $sensoriParams = ['kematangan'=>'Kematangan','rasa'=>'Rasa','aroma'=>'Aroma','tekstur'=>'Tekstur','warna'=>'Warna'];
                                                                        @endphp
                                                                        @foreach($sensoriParams as $key => $label)
                                                                        <tr data-field="{{ $key }}">
                                                                            <td class="text-left">{{ $label }}</td>
                                                                            @foreach($steamingData as $i => $steam)
                                                                            <td>
                                                                                <input type="checkbox" name="steaming[{{ $i }}][sensori][{{ $key }}]" value="Oke" class="big-checkbox"
                                                                                {{ ($steam['sensori'][$key] ?? '') == 'Oke' ? 'checked' : '' }}>
                                                                            </td>
                                                                            @endforeach
                                                                        </tr>
                                                                        @endforeach

                                                                        {{-- Aksi --}}
                                                                        <tr data-field="aksi">
                                                                            <td class="text-left">Aksi</td>
                                                                            @foreach($steamingData as $i => $steam)
                                                                            <td><button type="button" class="btn btn-danger btn-sm removeColumn">Hapus</button></td>
                                                                            @endforeach
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        {{-- Catatan --}}
                                                        <div class="card mb-4">
                                                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                                                <strong>Catatan</strong>

                                                                <button type="button" id="addCatatan" class="btn btn-sm btn-primary">
                                                                    + Tambah Catatan
                                                                </button>
                                                            </div>

                                                            <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                                                                <div class="d-flex align-items-center mb-2">
                                                                    <i class="bi bi-info-circle-fill me-2"></i>
                                                                    <strong> Catatan Pengisian</strong>
                                                                </div>

                                                                <ul class="mb-0 ps-3">
                                                                    <li class="mb-2">
                                                                        Isi catatan dengan rentang waktu proses pemasakan beserta keterangan penggunaan steamer.
                                                                        <br>
                                                                        <small class="text-muted">
                                                                            Contoh: 07.00 - 08.00 : Steamer digunakan untuk pemasakan daun singkong sebanyak 20 Kg.
                                                                        </small>
                                                                    </li>

                                                                    <li>
                                                                        Jika terdapat jeda penggunaan steamer sebelum digunakan kembali, tuliskan keterangan bahwa steamer tidak digunakan pada rentang waktu tersebut.
                                                                        <br>
                                                                        <small class="text-muted">
                                                                            Contoh: 08.00 - 09.00 : Tidak ada penggunaan steamer.
                                                                        </small>
                                                                    </li>
                                                                </ul>
                                                            </div>

                                                            <div class="card-body table-responsive">
                                                                <table class="table table-bordered table-sm text-center align-middle" id="catatanTable">

                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th style="width:180px;">Pukul Awal</th>
                                                                            <th style="width:180px;">Pukul Akhir</th>
                                                                            <th>Catatan</th>
                                                                            <th style="width:100px;">Aksi</th>
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody>

                                                                        @forelse($catatanData as $i => $catatan)
                                                                        <tr>

                                                                            <td>
                                                                                <input type="time"
                                                                                name="catatan[{{ $i }}][pukul_awal]"
                                                                                value="{{ $catatan['pukul_awal'] ?? '' }}"
                                                                                class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="time"
                                                                                name="catatan[{{ $i }}][pukul_akhir]"
                                                                                value="{{ $catatan['pukul_akhir'] ?? '' }}"
                                                                                class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <textarea
                                                                                name="catatan[{{ $i }}][isi]"
                                                                                class="form-control"
                                                                                rows="2">{{ $catatan['isi'] ?? '' }}</textarea>
                                                                            </td>

                                                                            <td>
                                                                                <button type="button"
                                                                                class="btn btn-danger btn-sm removeCatatan">
                                                                                Hapus
                                                                            </button>
                                                                        </td>

                                                                    </tr>
                                                                    @empty
                                                                    <tr>

                                                                        <td>
                                                                            <input type="time"
                                                                            name="catatan[0][pukul_awal]"
                                                                            class="form-control">
                                                                        </td>

                                                                        <td>
                                                                            <input type="time"
                                                                            name="catatan[0][pukul_akhir]"
                                                                            class="form-control">
                                                                        </td>

                                                                        <td>
                                                                            <textarea
                                                                            name="catatan[0][isi]"
                                                                            class="form-control"
                                                                            rows="2"></textarea>
                                                                        </td>

                                                                        <td>
                                                                            <button type="button"
                                                                            class="btn btn-danger btn-sm removeCatatan">
                                                                            Hapus
                                                                        </button>
                                                                    </td>

                                                                </tr>
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                {{-- Tombol --}}
                                                <div class="d-flex justify-content-between mt-3">
                                                    <button class="btn btn-success w-auto">
                                                        <i class="bi bi-save"></i> Update
                                                    </button>
                                                    <a href="{{ route('steamer.index') }}" class="btn btn-secondary w-auto">
                                                        <i class="bi bi-arrow-left"></i> Kembali
                                                    </a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap-Select -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const addColumnBtn = document.getElementById("addSteamerColumn");
        const headerRow = document.getElementById("headerRow");
        const steamerTable = document.getElementById("steamerTable");
        let columnIndex = {{ count($steamingData) }};

        const fieldNames = [
            'kode_produksi','suhu_rm','jumlah_tray','suhu_ruang','suhu_produk','suhu_after',
            'waktu','keterangan','jam_mulai','jam_selesai','kematangan','rasa','aroma','tekstur','warna','aksi'
        ];

        addColumnBtn.addEventListener('click', function () {
            columnIndex++;
            const newHeader = document.createElement('th');
            newHeader.textContent = `Pemeriksaan ${columnIndex}`;
            headerRow.appendChild(newHeader);

            const rows = steamerTable.querySelectorAll('tbody tr');
            let fieldIndex = 0;
            rows.forEach((row) => {
                if (row.classList.contains('section-header')) {
                    row.querySelector('td').setAttribute('colspan', columnIndex + 1);
                } else {
                    const td = document.createElement('td');
                    const field = row.getAttribute('data-field');
                    if (['jam_mulai','jam_selesai'].includes(field)) {
                        td.innerHTML = `<input type="time" name="steaming[${columnIndex-1}][${field}]" class="form-control form-control-sm">`;
                    } else if (field === 'waktu') {
                        td.innerHTML = `<input type="number" name="steaming[${columnIndex-1}][${field}]" class="form-control form-control-sm">`;
                    } else if (['kematangan','rasa','aroma','tekstur','warna'].includes(field)) {
                        td.innerHTML = `<input type="checkbox" name="steaming[${columnIndex-1}][sensori][${field}]" value="Oke" class="big-checkbox">`;
                    } else if (field === 'aksi') {
                        td.innerHTML = `<button type="button" class="btn btn-danger btn-sm removeColumn">Hapus</button>`;
                    } else {
                        td.innerHTML = `<input type="text" name="steaming[${columnIndex-1}][${field}]" class="form-control form-control-sm">`;
                    }
                    row.appendChild(td);
                    fieldIndex++;
                }
            });
        });

        // Hapus kolom
        steamerTable.addEventListener('click', function (e) {
            if (e.target.classList.contains('removeColumn')) {
                const colIndex = Array.from(e.target.closest('tr').children).indexOf(e.target.closest('td'));
                steamerTable.querySelectorAll('tr').forEach(row => {
                    if (row.children[colIndex]) {
                        row.removeChild(row.children[colIndex]);
                    }
                });
                columnIndex--;
                steamerTable.querySelectorAll('.section-header td').forEach(cell => {
                    cell.setAttribute('colspan', columnIndex + 1);
                });
                headerRow.removeChild(headerRow.lastChild);
            }
        });
    });
</script>

<style>
    #steamerTable th { background-color: #f8f9fa; font-weight: bold; text-align: center; }
    #steamerTable td { padding: 10px; vertical-align: middle; text-align: center; }
    #steamerTable tbody tr:nth-child(odd) { background-color: #f9f9f9; }
    #steamerTable tbody tr:hover { background-color: #e9f7fe; }
    .form-control-sm { min-width: 120px; }
    .big-checkbox { width: 24px; height: 24px; transform: scale(1.4); cursor: pointer; }
    .section-header td { background: #f1f3f4 !important; font-weight: bold; }
    #catatanTable td {
        vertical-align: middle;
    }

    #catatanTable input[type="time"] {
        text-align: center;
    }

    #catatanTable input[type="time"]::-webkit-datetime-edit {
        width: 100%;
        display: flex;
        justify-content: center;
    }
</style>

<script>

    let catatanIndex = {{ count($catatanData) > 0 ? count($catatanData) : 1 }};

    document.getElementById('addCatatan').addEventListener('click', function () {

        const tbody = document.querySelector('#catatanTable tbody');

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>
                <input type="time"
                    name="catatan[${catatanIndex}][pukul_awal]"
                    class="form-control">
            </td>

            <td>
                <input type="time"
                    name="catatan[${catatanIndex}][pukul_akhir]"
                    class="form-control">
            </td>

            <td>
                <textarea
                    name="catatan[${catatanIndex}][isi]"
                    class="form-control"
                    rows="2"></textarea>
            </td>

            <td>
                <button type="button"
                    class="btn btn-danger btn-sm removeCatatan">
                    Hapus
                </button>
            </td>
        `;

        tbody.appendChild(tr);

        catatanIndex++;
    });

    document.addEventListener('click', function(e){

        if(e.target.classList.contains('removeCatatan')){

            e.target.closest('tr').remove();
        }
    });

</script>

<style>
    .audit-badge { background:#7c3aed; color:#fff; font-size:.65rem; font-weight:700; letter-spacing:.5px; padding:6px 10px; border-radius:5px; vertical-align:middle; }
    .audit-breadcrumb { background:#dc3545; border:1px solid #dc3545; border-radius:8px; padding:11px 15px; font-size:.88rem; color:#fff; box-shadow:0 2px 5px rgba(220,53,69,.15); }
    .audit-breadcrumb a { color:#fff; font-weight:600; text-decoration:none; transition:.2s ease; }
    .audit-breadcrumb a:hover { color:#ffe3e6; text-decoration:underline; }
    .audit-breadcrumb span { color:#fff !important; }
    .audit-info { background:#f5f0ff; border:1px solid #e9d5ff; border-left:4px solid #7c3aed; border-radius:8px; color:#4c1d95; padding:14px 16px; }
    .audit-info i { color:#7c3aed; }
    .audit-info strong { color:#6b21a8; font-size:.95rem; }
</style>

@if($isAuditMode)
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Penyesuaian hanya berjalan pada snapshot Audit. Data Operasional tidak disentuh.
    const form = document.querySelector('form');
    if (!form || form.dataset.auditSopAdjusted === '1') return;
    form.dataset.auditSopAdjusted = '1';

    let changed = 0;
    const number = (value) => {
        if (value === null || value === undefined || String(value).trim() === '') return null;
        const cleaned = String(value).replace(',', '.').replace(/[^0-9.+-]/g, '');
        if (!cleaned || cleaned === '-' || cleaned === '.' || cleaned === '+') return null;
        const parsed = Number(cleaned);
        return Number.isFinite(parsed) ? parsed : null;
    };
    const setValue = (el, value) => {
        if (!el || String(el.value).trim() === '') return;
        const current = number(el.value);
        if (current === null || !Number.isFinite(value)) return;
        if (Math.abs(current - value) > 0.000001) {
            el.value = String(Number(value.toFixed(4)));
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
            el.classList.add('border-warning');
            el.title = 'Disesuaikan otomatis ke acuan SOP pada Mode Audit';
            changed++;
        }
    };
    const fields = (regex) => Array.from(form.querySelectorAll('input[name], select[name], textarea[name]'))
        .filter(el => regex.test(el.name));
    const exact = (regex, target) => fields(regex).forEach(el => setValue(el, target));
    const range = (regex, min, max) => {
        const mid = (min + max) / 2;
        fields(regex).forEach(el => {
            const v = number(el.value);
            if (v === null) return;
            if (v < min || v > max) setValue(el, mid);
        });
    };
    const maximum = (regex, max) => fields(regex).forEach(el => {
        const v = number(el.value);
        if (v !== null && v > max) setValue(el, max);
    });
    const minimum = (regex, min) => fields(regex).forEach(el => {
        const v = number(el.value);
        if (v !== null && v < min) setValue(el, min);
    });
    const byExactName = (name) => form.querySelector(`[name="${name}"]`);

    const menu = @json(request()->route() ? request()->route()->getName() : '');
    const path = window.location.pathname.toLowerCase();

    // 1. COLD STORAGE: hasil cek 1-5 dibandingkan dengan standar pada baris yang sama.
    if (path.includes('cold_storage')) {
        fields(/^suhu_cs\[\d+\]\[cek_[1-5]\]$/).forEach(el => {
            const m = el.name.match(/^suhu_cs\[(\d+)\]\[cek_[1-5]\]$/);
            if (!m) return;
            const std = byExactName(`suhu_cs[${m[1]}][suhu_standar]`);
            const target = std ? number(std.value) : null;
            if (target !== null) setValue(el, target);
        });
    }

    // 2. COOKING: aktual bahan mengikuti jumlah standar; suhu aktual mengikuti target/operator.
    if (path.includes('cooking')) {
        fields(/^pemasakan\[\d+\]\[jumlah_aktual\]\[\d+\]$/).forEach(el => {
            const m = el.name.match(/^pemasakan\[(\d+)\]\[jumlah_aktual\]\[(\d+)\]$/);
            if (!m) return;
            const std = byExactName(`pemasakan[${m[1]}][jumlah_standar][${m[2]}]`);
            const target = std ? number(std.value) : null;
            if (target !== null) setValue(el, target);
        });
        fields(/^pemasakan\[\d+\]\[actual_temp\]$/).forEach(el => {
            const m = el.name.match(/^pemasakan\[(\d+)\]\[actual_temp\]$/);
            if (!m) return;
            const targetEl = byExactName(`pemasakan[${m[1]}][target_temp]`);
            const opEl = byExactName(`pemasakan[${m[1]}][target_temp_operator]`);
            const target = targetEl ? number(targetEl.value) : null;
            const actual = number(el.value);
            if (target === null || actual === null) return;
            const op = opEl ? opEl.value : '≥';
            if ((op === '≥' && actual < target) || (op === '≤' && actual > target)) setValue(el, target);
        });
    }

    // 3. GRAMASI: gramasi aktual 1-3 mengikuti standar topping pada baris yang sama.
    if (path.includes('gramasi')) {
        fields(/^gramasi_[1-3]\[\d+\]$/).forEach(el => {
            const m = el.name.match(/^gramasi_[1-3]\[(\d+)\]$/);
            if (!m) return;
            const std = byExactName(`standar[${m[1]}]`);
            const target = std ? number(std.value) : null;
            if (target !== null) setValue(el, target);
        });
    }

    // 4. SANITASI: pastikan kolom standar sesuai angka yang tercantum pada label SOP.
    if (path.includes('sanitasi')) {
        exact(/^std_footbasin$/, 200);
        exact(/^std_handbasin$/, 50);
    }

    // 5. IQF: suhu pusat produk harus mencapai batas suhu standar (lebih dingin/sama).
    if (path.includes('/iqf') || path.endsWith('/iqf')) {
        const std = number((byExactName('std_suhu') || {}).value);
        if (std !== null) maximum(/^suhu_pusat\[\d+\]\[value\]$/, std);
    }

    // 6. MESIN: nilai aktual mengikuti standar setting pada baris yang sama.
    if (path.includes('/mesin') || path.endsWith('/mesin')) {
        fields(/^aktual\[\d+\]$/).forEach(el => {
            const m = el.name.match(/^aktual\[(\d+)\]$/);
            if (!m) return;
            const std = byExactName(`standar_setting[${m[1]}]`);
            const target = std ? number(std.value) : null;
            if (target !== null) setValue(el, target);
        });
    }

    // 7-8. TIMBANGAN / THUMLING: hasil tera dibandingkan dengan berat standar.
    if (path.includes('timbangan') || path.includes('thumbling')) {
        const stds = fields(/^standar\[\d+\]$/);
        const actuals = fields(/^hasil_tera\[\]$/);
        actuals.forEach((el, i) => {
            const target = stds[i] ? number(stds[i].value) : null;
            if (target !== null) setValue(el, target);
        });
    }

    // 9. THERMOMETER: standar tera 0°C dengan toleransi faktor koreksi ±0,4°C.
    if (path.includes('thermometer')) range(/^hasil_tera\[\]$/, -0.4, 0.4);

    // 10. SUHU: rentang tiap area diambil dari keterangan standar pada form.
    if (path.endsWith('/suhu') || path.includes('/suhu/')) {
        range(/^chillroom$/, 0, 4);
        range(/^cs_1$/, -22, -18);
        range(/^cs_2$/, -22, -18);
        range(/^anteroom_rm$/, 8, 10);
        range(/^seasoning_suhu$/, 22, 30);
        maximum(/^seasoning_rh$/, 75);
        range(/^rice$/, 20, 30);
        range(/^noodle$/, 20, 30);
        range(/^prep_room$/, 9, 15);
        range(/^cooking$/, 20, 30);
        range(/^filling$/, 9, 15);
        range(/^topping$/, 9, 15);
        range(/^packing$/, 9, 15);
        range(/^ds_suhu$/, 20, 30);
        maximum(/^ds_rh$/, 75);
        range(/^cs_fg$/, -20, -18);
        range(/^anteroom_fg$/, 0, 10);
    }

    // 11. YOSHINOYA: titik tengah mengikuti jenis saus yang dipilih.
    if (path.includes('yoshinoya')) {
        const saus = (byExactName('saus') || {}).value || '';
        const teriyaki = saus.toLowerCase() === 'teriyaki';
        const standards = teriyaki
            ? { suhu:25, brix:35.5, salt:15.5, visco:100, sebelum:4000, frozen:2750 }
            : { suhu:25, brix:9, salt:9, visco:35, sebelum:2000, frozen:2000 };
        exact(/^suhu_pengukuran$/, standards.suhu);
        exact(/^brix\[\]$/, standards.brix);
        exact(/^salt\[\]$/, standards.salt);
        exact(/^visco\[\]$/, standards.visco);
        exact(/^brookfield_sebelum$/, standards.sebelum);
        exact(/^brookfield_frozen$/, standards.frozen);
    }

    // 12 & 14. TAHAPAN / THAWING: standar suhu produk 5-10°C, titik tengah 7,5°C.
    if (path.includes('tahapan') || path.includes('thawing')) range(/^suhu_produk$/, 5, 10);

    // Steamer dan Kebersihan Ruang: file form tidak mencantumkan angka/rentang SOP
    // yang dapat dipakai sebagai acuan numerik otomatis, sehingga tidak diubah.

    if (changed > 0) {
        const note = document.createElement('div');
        note.className = 'alert alert-warning mt-3';
        note.innerHTML = `<strong>Penyesuaian Audit:</strong> ${changed} input yang tidak sesuai telah disesuaikan ke acuan SOP. Input kosong dan nilai yang sudah sesuai tetap dipertahankan.`;
        const firstCard = form.querySelector('.card');
        if (firstCard) firstCard.parentNode.insertBefore(note, firstCard);
        else form.prepend(note);
    }
});
</script>
@endif

@endsection
