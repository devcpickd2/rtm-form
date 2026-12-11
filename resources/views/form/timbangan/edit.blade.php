@extends('layouts.app')

@section('content')

    @php
        $auditRecord = $timbangan ?? null;
        $isAuditMode = (bool) ($auditRecord->is_audit ?? false);

        $kodeTimbangan = $timbangan->kode_timbangan ?? [];
        $standarTimbangan = $timbangan->standar ?? [];
        $waktuTera = $timbangan->waktu_tera ?? [];
        $hasilTera = $timbangan->hasil_tera ?? [];
        $tindakanPerbaikan = $timbangan->tindakan_perbaikan ?? [];

        // Pastikan seluruh data berbentuk array
        $kodeTimbangan = is_array($kodeTimbangan) ? $kodeTimbangan : json_decode($kodeTimbangan, true) ?? [];

        $standarTimbangan = is_array($standarTimbangan)
            ? $standarTimbangan
            : json_decode($standarTimbangan, true) ?? [];

        $waktuTera = is_array($waktuTera) ? $waktuTera : json_decode($waktuTera, true) ?? [];

        $hasilTera = is_array($hasilTera) ? $hasilTera : json_decode($hasilTera, true) ?? [];

        $tindakanPerbaikan = is_array($tindakanPerbaikan)
            ? $tindakanPerbaikan
            : json_decode($tindakanPerbaikan, true) ?? [];

        $jumlahBaris = max(
            count($kodeTimbangan),
            count($standarTimbangan),
            count($waktuTera),
            count($hasilTera),
            count($tindakanPerbaikan),
            1,
        );
    @endphp

    <div class="container-fluid py-4">

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- HEADER --}}
                <h4>
                    <i class="bi bi-pencil-square"></i>
                    Edit Peneraan Timbangan

                    <span class="badge audit-badge ms-2" @if (!$isAuditMode) style="display:none" @endif>
                        MODE AUDIT
                    </span>
                </h4>

                {{-- SOP SHEET AUDIT --}}
                @if ($isAuditMode)
                    <div class="card border-primary shadow-sm mt-3 mb-4" id="auditSopSheet">

                        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                            <strong>
                                <i class="fas fa-clipboard-check me-1"></i>
                                SOP SHEET — ACUAN AUDIT
                            </strong>

                            <span class="badge bg-light text-primary">
                                Mode Audit
                            </span>
                        </div>

                        <div class="card-body">

                            <p class="text-muted small mb-3">
                                Standar peneraan mengacu pada kolom Standar (gr)
                                untuk setiap kode timbangan. Hasil tera dibandingkan
                                dengan standar pada baris yang sama.
                                Kolom kosong tidak diisi otomatis.
                            </p>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode Timbangan</th>
                                            <th>Standar (gr)</th>
                                            <th>Ketentuan Audit</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @for ($i = 0; $i < $jumlahBaris; $i++)
                                            <tr>
                                                <td>
                                                    {{ $kodeTimbangan[$i] ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ ($standarTimbangan[$i] ?? '') !== '' ? $standarTimbangan[$i] . ' gr' : 'Belum ada standar' }}
                                                </td>

                                                <td>
                                                    @if (isset($standarTimbangan[$i]) && trim((string) $standarTimbangan[$i]) !== '')
                                                        Hasil tera mengikuti standar pada baris ini.
                                                    @else
                                                        Tidak dilakukan penyesuaian karena standar kosong.
                                                    @endif
                                                </td>
                                            </tr>
                                        @endfor
                                    </tbody>

                                </table>
                            </div>

                            <div class="alert alert-info py-2 mt-3 mb-0 small">
                                <strong>Catatan:</strong>
                                Nilai hasil tera yang sesuai dipertahankan.
                                Nilai yang berbeda disesuaikan dengan standar.
                                Nilai kosong tidak diisi otomatis.
                                Penyesuaian hanya berlaku pada snapshot Audit.
                            </div>

                        </div>
                    </div>
                @endif

                {{-- AUDIT CONTEXT --}}
                @if ($isAuditMode)
                    <div class="audit-edit-context mb-4">

                        <div class="audit-breadcrumb mb-3">
                            <a href="{{ route('timbangan.audit') }}">
                                <i class="bi bi-arrow-left me-1"></i>
                                Data Audit
                            </a>

                            <span class="mx-2">/</span>

                            <span class="fw-bold">
                                Edit Data Audit
                            </span>
                        </div>

                        <div class="alert audit-info d-flex align-items-start mb-0" role="alert">

                            <i class="bi bi-shield-check me-3 fs-4"></i>

                            <div>
                                <strong class="d-block mb-1">
                                    Mode Audit
                                </strong>

                                <div class="small">
                                    Anda sedang mengubah snapshot Audit.
                                    Perubahan disimpan pada data Audit ini saja
                                    dan tidak mengubah data operasional asli.
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

                {{-- FORM --}}
                <form method="POST" action="{{ route('timbangan.update', $timbangan->uuid) }}"
                    enctype="multipart/form-data" id="timbanganForm">

                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS --}}
                    <div class="card mb-3">

                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>

                        <div class="card-body">

                            <div class="row mb-3">

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Tanggal
                                    </label>

                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ old('date', $timbangan->date) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Shift
                                    </label>

                                    <select id="shiftInput" name="shift" class="form-control" required>

                                        <option value="1" {{ old('shift', $timbangan->shift) == 1 ? 'selected' : '' }}>
                                            Shift 1
                                        </option>

                                        <option value="2" {{ old('shift', $timbangan->shift) == 2 ? 'selected' : '' }}>
                                            Shift 2
                                        </option>

                                        <option value="3" {{ old('shift', $timbangan->shift) == 3 ? 'selected' : '' }}>
                                            Shift 3
                                        </option>

                                    </select>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- PENERAAN TIMBANGAN --}}
                    <div class="card mb-3">

                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                            <strong>
                                Peneraan Timbangan
                            </strong>

                            <button type="button" class="btn btn-light btn-sm" id="addRow">

                                <i class="bi bi-plus-circle"></i>
                                Tambah Pemeriksaan

                            </button>

                        </div>

                        <div class="card-body">

                            <div class="alert alert-warning mt-2 py-2 px-3" style="font-size: 0.9rem;">

                                <i class="bi bi-info-circle"></i>

                                <strong>Catatan:</strong>

                                <ul class="mb-0 ps-3">
                                    <li>Tera timbangan dilakukan di setiap awal produksi.</li>
                                    <li>Timbangan ditera menggunakan anak timbangan standar.</li>
                                    <li>Jika ada selisih angka timbang dengan berat timbangan standar, beri keterangan (+)
                                        atau (-).</li>
                                </ul>

                            </div>

                            <div id="auditAdjustmentNotice"></div>

                            <div class="table-responsive">

                                <table class="table table-bordered text-center align-middle" id="pemeriksaanTable">

                                    <thead>
                                        <tr>
                                            <th>Kode Timbangan</th>
                                            <th>Standar (gr)</th>
                                            <th>Pukul</th>
                                            <th>Hasil Tera</th>
                                            <th>Tindakan Perbaikan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody id="pemeriksaanBody">

                                        @for ($i = 0; $i < $jumlahBaris; $i++)
                                            <tr class="pemeriksaan-row">

                                                <td>
                                                    <input type="text" name="kode_timbangan[]"
                                                        value="{{ old('kode_timbangan.' . $i, $kodeTimbangan[$i] ?? '') }}"
                                                        class="form-control" required>
                                                </td>

                                                <td>
                                                    <input type="text" name="standar[]"
                                                        value="{{ old('standar.' . $i, $standarTimbangan[$i] ?? '') }}"
                                                        class="form-control" required>
                                                </td>

                                                <td>
                                                    <input type="time" name="waktu_tera[]"
                                                        value="{{ old('waktu_tera.' . $i, $waktuTera[$i] ?? '') }}"
                                                        class="form-control">
                                                </td>

                                                <td>
                                                    <input type="text" name="hasil_tera[]"
                                                        value="{{ old('hasil_tera.' . $i, $hasilTera[$i] ?? '') }}"
                                                        class="form-control hasil-tera" required>
                                                </td>

                                                <td>
                                                    <textarea name="tindakan_perbaikan[]" class="form-control" rows="1">{{ old('tindakan_perbaikan.' . $i, $tindakanPerbaikan[$i] ?? '') }}</textarea>
                                                </td>

                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm removeRow">

                                                        <i class="bi bi-trash"></i>

                                                    </button>
                                                </td>

                                            </tr>
                                        @endfor

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="card mb-3">

                        <div class="card-header bg-light">
                            <strong>Catatan</strong>
                        </div>

                        <div class="card-body">

                            <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan bila ada">{{ old('catatan', $timbangan->catatan) }}</textarea>

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between mt-3">

                        <button type="submit" class="btn btn-success">

                            <i class="bi bi-save"></i>
                            Update

                        </button>

                        <a href="{{ $isAuditMode ? route('timbangan.audit') : route('timbangan.index') }}"
                            class="btn btn-secondary mr-1">

                            <i class="bi bi-arrow-left"></i>
                            Kembali

                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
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

        #pemeriksaanTable th {
            white-space: nowrap;
        }

        #pemeriksaanTable input,
        #pemeriksaanTable textarea {
            min-width: 100px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('timbanganForm');
            const tableBody = document.getElementById('pemeriksaanBody');
            const addRowBtn = document.getElementById('addRow');

            /*
            |--------------------------------------------------------------------------
            | TAMBAH BARIS
            |--------------------------------------------------------------------------
            */

            addRowBtn.addEventListener('click', function() {

                const firstRow = tableBody.querySelector('.pemeriksaan-row');

                if (!firstRow) {
                    return;
                }

                const clone = firstRow.cloneNode(true);

                clone.querySelectorAll('input, textarea').forEach(function(el) {
                    el.value = '';
                    el.classList.remove('border-warning');
                    el.removeAttribute('title');
                });

                tableBody.appendChild(clone);
            });

            /*
            |--------------------------------------------------------------------------
            | HAPUS BARIS
            |--------------------------------------------------------------------------
            */

            tableBody.addEventListener('click', function(event) {

                const button = event.target.closest('.removeRow');

                if (!button) {
                    return;
                }

                const row = button.closest('tr');
                const rows = tableBody.querySelectorAll('.pemeriksaan-row');

                if (rows.length > 1) {
                    row.remove();
                } else {
                    alert('Minimal 1 pemeriksaan harus ada.');
                }

            });

            /*
            |--------------------------------------------------------------------------
            | AUDIT TIMBANGAN
            |--------------------------------------------------------------------------
            | Standar dan hasil tera dicocokkan berdasarkan indeks/baris yang sama.
            |
            | standar[0] => hasil_tera[0]
            | standar[1] => hasil_tera[1]
            | standar[2] => hasil_tera[2]
            |
            | Standar kosong  : tidak diubah
            | Hasil kosong    : tetap kosong
            | Sudah sesuai    : dipertahankan
            | Tidak sesuai    : disesuaikan dengan standar
            |
            | Tindakan perbaikan dan catatan tidak diubah.
            */

            const isAuditMode = @json($isAuditMode);

            function parseNumber(value) {

                if (
                    value === null ||
                    value === undefined ||
                    String(value).trim() === ''
                ) {
                    return null;
                }

                const normalized = String(value)
                    .trim()
                    .replace(',', '.');

                // Hanya menerima angka, termasuk tanda minus dan desimal.
                if (!/^-?\d+(\.\d+)?$/.test(normalized)) {
                    return null;
                }

                const number = Number(normalized);

                return Number.isFinite(number) ? number : null;
            }

            function adjustTimbanganAudit() {

                if (!isAuditMode) {
                    return;
                }

                if (form.dataset.timbanganAuditAdjusted === '1') {
                    return;
                }

                form.dataset.timbanganAuditAdjusted = '1';

                const rows = tableBody.querySelectorAll('.pemeriksaan-row');

                let changed = 0;

                rows.forEach(function(row) {

                    const standardInput = row.querySelector(
                        'input[name="standar[]"]'
                    );

                    const actualInput = row.querySelector(
                        'input[name="hasil_tera[]"]'
                    );

                    if (!standardInput || !actualInput) {
                        return;
                    }

                    const standardRaw = standardInput.value.trim();
                    const actualRaw = actualInput.value.trim();

                    // Standar kosong: tidak ada acuan untuk penyesuaian.
                    if (standardRaw === '') {
                        return;
                    }

                    // Hasil tera kosong: jangan mengisi otomatis.
                    if (actualRaw === '') {
                        return;
                    }

                    const standard = parseNumber(standardRaw);
                    const actual = parseNumber(actualRaw);

                    // Jika salah satu nilai bukan angka, jangan diubah.
                    if (standard === null || actual === null) {
                        return;
                    }

                    // Nilai yang sudah sama dengan standar dipertahankan.
                    if (Math.abs(actual - standard) < 0.000001) {
                        return;
                    }

                    // Hasil tera mengikuti standar pada baris yang sama.
                    actualInput.value = standardRaw;

                    actualInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));

                    actualInput.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));

                    actualInput.classList.add('border-warning');

                    actualInput.title =
                        'Disesuaikan dengan standar pada Mode Audit';

                    changed++;

                });

                if (changed > 0) {

                    const notice = document.getElementById(
                        'auditAdjustmentNotice'
                    );

                    notice.innerHTML = `
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-info-circle-fill"></i>

                    <strong>Penyesuaian Audit:</strong>

                    ${changed} hasil tera telah disesuaikan
                    mengikuti standar pada baris masing-masing.

                    <br>

                    <small>
                        Nilai kosong dan nilai yang sudah sesuai
                        tetap dipertahankan. Penyesuaian hanya berlaku
                        pada snapshot Audit.
                    </small>
                </div>
            `;
                }

            }

            // Jalankan hanya pada Mode Audit.
            adjustTimbanganAudit();

        });
    </script>
@endpush
