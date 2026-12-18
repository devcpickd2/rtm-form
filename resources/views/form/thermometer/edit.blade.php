@extends('layouts.app')

@section('content')
    @php
        $auditRecord = $thermometer ?? null;
        $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
        $auditStandardService = app(\App\Services\AuditStandardService::class);
        $auditThermometerValue = function ($value) use ($isAuditMode, $auditStandardService) {
            if (!$isAuditMode) {
                return $value;
            }

            // Toleransi hasil tera mengikuti standar titik es 0°C dengan batas ±0,4°C.
            return $auditStandardService->apply('thermometer', 'hasil_tera', $value, -0.4, 0.4, true);
        };
    @endphp

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4><i class="bi bi-pencil-square"></i> Edit Peneraan Thermometer
                    <span class="badge audit-badge ms-2" @if (!$isAuditMode) style="display:none" @endif>MODE
                        AUDIT</span>
                </h4>
                @if ($isAuditMode)
                    <div class="audit-edit-context mb-4">
                        <div class="audit-breadcrumb mb-3">
                            <a href="{{ route('thermometer.audit') }}">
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

                <form method="POST" action="{{ route('thermometer.update', $thermometer->uuid) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Bagian Identitas --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ $thermometer->date }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Shift</label>
                                    <select id="shiftInput" name="shift" class="form-control" required>
                                        <option value="1" {{ $thermometer->shift == 1 ? 'selected' : '' }}>Shift 1
                                        </option>
                                        <option value="2" {{ $thermometer->shift == 2 ? 'selected' : '' }}>Shift 2
                                        </option>
                                        <option value="3" {{ $thermometer->shift == 3 ? 'selected' : '' }}>Shift 3
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Pemeriksaan --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <strong>Peneraan Timbangan</strong>
                            <button type="button" class="btn btn-light btn-sm" id="addRow">
                                <i class="bi bi-plus-circle"></i> Tambah Pemeriksaan
                            </button>
                        </div>

                        <div class="card-body">

                            {{-- Notes --}}
                            <div class="alert alert-warning mt-2 py-2 px-3" style="font-size: 0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Catatan:</strong>
                                <ul class="mb-0 ps-3">
                                    <li>Tera termometer dilakukan di setiap awal produksi</li>
                                    <li>Termometer ditera dengan memasukkan sensor di es (0 °C)</li>
                                    <li>Jika ada selisih angka display suhu dengan suhu standar es, beri keterangan
                                        <strong>(+)</strong> atau <strong>(-)</strong> angka selisih (faktor koreksi)</li>
                                    <li>Jika faktor koreksi &gt; 0,4 °C, thermometer perlu perbaikan</li>
                                </ul>
                            </div>
                            <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Standar Tera:</strong>
                                <ul class="mb-0 ps-3">
                                    <li>0.0°C</li>
                                </ul>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle" id="pemeriksaanTable">

                                    <table class="table" id="pemeriksaanTable">
                                        <thead>
                                            <tr>
                                                <th>Kode Thermometer</th>
                                                <th>Area</th>
                                                <th>Pukul</th>
                                                <th>Hasil Tera</th>
                                                <th>Tindakan Koreksi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($thermometer->kode_thermometer as $i => $kode)
                                                <tr class="pemeriksaan-row">
                                                    <td><input type="text" name="kode_thermometer[]"
                                                            value="{{ old('kode_thermometer.' . $i, $kode) }}"
                                                            class="form-control" required></td>
                                                    <td><input type="text" name="area[]"
                                                            value="{{ old('area.' . $i, $thermometer->area[$i] ?? '') }}"
                                                            class="form-control" required></td>
                                                    <td><input type="time" name="waktu_tera[]"
                                                            value="{{ old('waktu_tera.' . $i, $thermometer->waktu_tera[$i] ?? '') }}"
                                                            class="form-control"></td>
                                                    <td><input type="text" name="hasil_tera[]"
                                                            value="{{ old('hasil_tera.' . $i, $auditThermometerValue($thermometer->hasil_tera[$i] ?? '')) }}"
                                                            class="form-control hasil_tera" required>
                                                        <div class="text-danger small mt-1 d-none hasil-warning">⚠️ Suhu
                                                            melebihi standar!, perlu diperbaiki</div>
                                                    </td>
                                                    <td>
                                                        <textarea name="tindakan_koreksi[]" class="form-control" rows="1">{{ old('tindakan_koreksi.' . $i, $thermometer->tindakan_koreksi[$i] ?? '') }}</textarea>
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
                            </div>
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <div class="card-header bg-light">
                                <strong>Catatan</strong>
                            </div>
                            <div class="card-body">
                                <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan bila ada">{{ $thermometer->catatan }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-primary w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>
                        <a href="{{ route('thermometer.index') }}" class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tableBody = document.querySelector('#pemeriksaanTable tbody');

            tableBody.addEventListener('input', function(e) {
                if (e.target.classList.contains('hasil_tera')) {
                    let value = parseFloat(e.target.value);
                    const warning = e.target.closest('td').querySelector('.hasil-warning');

                    if (!isNaN(value) && Math.abs(value) > 0.4) {
                        warning.classList.remove('d-none'); // tampilkan
                        e.target.classList.add('border-danger'); // border merah
                    } else {
                        warning.classList.add('d-none'); // sembunyikan
                        e.target.classList.remove('border-danger');
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tableBody = document.querySelector('#pemeriksaanTable tbody');
            const addRowBtn = document.getElementById('addRow');

            addRowBtn.addEventListener('click', () => {
                const firstRow = tableBody.querySelector('.pemeriksaan-row');
                const clone = firstRow.cloneNode(true);
                clone.querySelectorAll('input, textarea').forEach(el => el.value = '');
                tableBody.appendChild(clone);
            });

            tableBody.addEventListener('click', e => {
                if (e.target.closest('.removeRow')) {
                    const row = e.target.closest('tr');
                    const rows = tableBody.querySelectorAll('.pemeriksaan-row');
                    if (rows.length > 1) {
                        row.remove();
                    } else {
                        alert('Minimal 1 pemeriksaan harus ada.');
                    }
                }
            });
        });
    </script>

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
    </style>
@endsection
