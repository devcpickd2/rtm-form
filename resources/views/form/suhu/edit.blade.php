@extends('layouts.app')

@section('content')
    @php
        $auditRecord = $suhu ?? null;
        $isAuditMode = (bool) ($auditRecord->is_audit ?? false);

        // Mengatur nilai input khusus Mode Audit
        $auditInput = function ($field, $min, $max, $useMidpoint = true) use ($suhu, $isAuditMode) {
            $value = $suhu->{$field};

            // Mode operasional tidak berubah
            if (!$isAuditMode) {
                return $value;
            }

            // Jika kosong, biarkan kosong
            if ($value === null || $value === '') {
                return $value;
            }

            $number = (float) $value;

            // Jika masih sesuai standar, gunakan nilai asli
            if ($number >= $min && $number <= $max) {
                return $value;
            }

            // Jika tidak sesuai, gunakan angka tengah
            if ($useMidpoint) {
                return ($min + $max) / 2;
            }

            // Standar batas maksimum
            return $max;
        };
    @endphp

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4><i class="bi bi-pencil-square"></i> Edit Pemeriksaan Suhu Ruang
                    <span class="badge audit-badge ms-2" @if (!$isAuditMode) style="display:none" @endif>MODE
                        AUDIT</span>
                </h4>
                @if ($isAuditMode)
                    <div class="audit-edit-context mb-4">
                        <div class="audit-breadcrumb mb-3">
                            <a href="{{ route('suhu.audit') }}">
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

                <form method="POST" action="{{ route('suhu.update', $suhu->uuid) }}">
                    @csrf
                    @method('PUT')

                    {{-- Bagian Identitas --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="date" class="form-control"
                                        value="{{ old('date', $suhu->date) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Shift</label>
                                    <select name="shift" class="form-control" required>
                                        <option value="1" {{ old('shift', $suhu->shift) == 1 ? 'selected' : '' }}>Shift
                                            1</option>
                                        <option value="2" {{ old('shift', $suhu->shift) == 2 ? 'selected' : '' }}>Shift
                                            2</option>
                                        <option value="3" {{ old('shift', $suhu->shift) == 3 ? 'selected' : '' }}>Shift
                                            3</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pukul</label>
                                    <input type="time" name="pukul" id="timeInput" class="form-control"
                                        value="{{ old('pukul', \Carbon\Carbon::parse($suhu->pukul)->format('H:00')) }}"
                                        step="3600" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Warehouse --}}
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <strong>Area Warehouse</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Chillroom (°C) <small class="text-muted">(0 -
                                            4)</small></label>
                                    <input type="number" step="0.1" name="chillroom" class="form-control suhu-check"
                                        data-min="0" data-max="4" value="{{ old('chillroom', $auditInput('chillroom', 0, 4)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 0 - 4 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cold Storage 1 (°C) <small class="text-muted">(-20 ±
                                            2)</small></label>
                                    <input type="number" step="0.1" name="cs_1" class="form-control suhu-check"
                                        data-min="-22" data-max="-18" value="{{ old('cs_1', $auditInput('cs_1', -22, -18)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus -20 ± 2 °C</small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Cold Storage 2 (°C) <small class="text-muted">(-20 ±
                                            2)</small></label>
                                    <input type="number" step="0.1" name="cs_2" class="form-control suhu-check"
                                        data-min="-22" data-max="-18" value="{{ old('cs_2', $auditInput('cs_2', -22, -18)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus -20 ± 2 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Anteroom RM (°C) <small class="text-muted">(8 -
                                            10)</small></label>
                                    <input type="number" step="0.1" name="anteroom_rm" class="form-control suhu-check"
                                        data-min="8" data-max="10" value="{{ old('anteroom_rm', $auditInput('anteroom_rm', 8, 10)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 8 - 10 °C</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Seasoning --}}
                    <div class="card mb-3">
                        <div class="card-header bg-warning">
                            <strong>Seasoning</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Suhu (°C) <small class="text-muted">(22 - 30)</small></label>
                                    <input type="number" step="0.1" name="seasoning_suhu"
                                        class="form-control suhu-check" data-min="22" data-max="30"
                                        value="{{ old('seasoning_suhu', $auditInput('seasoning_suhu', 22, 30)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 22 - 30 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">RH (%) <small class="text-muted">(&le; 75)</small></label>
                                    <input type="number" step="0.1" name="seasoning_rh"
                                        class="form-control suhu-check" data-min="0" data-max="75"
                                        value="{{ old('seasoning_rh', $auditInput('seasoning_rh', 0, 75, false)) }}">
                                    <small class="text-danger d-none">⚠ RH max 75%</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Cooking --}}
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white">
                            <strong>Cooking</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Rice (°C) <small class="text-muted">(20 -
                                            30)</small></label>
                                    <input type="number" step="0.1" name="rice" class="form-control suhu-check"
                                        data-min="20" data-max="30" value="{{ old('rice', $auditInput('rice', 20, 30)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 20 - 30 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Noodle (°C) <small class="text-muted">(20 -
                                            30)</small></label>
                                    <input type="number" step="0.1" name="noodle" class="form-control suhu-check"
                                        data-min="20" data-max="30" value="{{ old('noodle', $auditInput('noodle', 20, 30)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 20 - 30 °C</small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Prep. Room (°C) <small class="text-muted">(9 -
                                            15)</small></label>
                                    <input type="number" step="0.1" name="prep_room"
                                        class="form-control suhu-check" data-min="9" data-max="15"
                                        value="{{ old('prep_room', $auditInput('prep_room', 9, 15)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 9 - 15 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cooking (°C) <small class="text-muted">(20 -
                                            30)</small></label>
                                    <input type="number" step="0.1" name="cooking" class="form-control suhu-check"
                                        data-min="20" data-max="30" value="{{ old('cooking', $auditInput('cooking', 20, 30)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 20 - 30 °C</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Packing --}}
                    <div class="card mb-3">
                        <div class="card-header bg-danger text-white">
                            <strong>Packing</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Filling Room (°C) <small class="text-muted">(9 -
                                            15)</small></label>
                                    <input type="number" step="0.1" name="filling" class="form-control suhu-check"
                                        data-min="9" data-max="15" value="{{ old('filling', $auditInput('filling', 9, 15)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 9 - 15 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Topping (°C) <small class="text-muted">(9 -
                                            15)</small></label>
                                    <input type="number" step="0.1" name="topping" class="form-control suhu-check"
                                        data-min="9" data-max="15" value="{{ old('topping', $auditInput('topping', 9, 15)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 9 - 15 °C</small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Packing (°C) <small class="text-muted">(9 -
                                            15)</small></label>
                                    <input type="number" step="0.1" name="packing" class="form-control suhu-check"
                                        data-min="9" data-max="15" value="{{ old('packing', $auditInput('packing', 9, 15)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 9 - 15 °C</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DS --}}
                    <div class="card mb-3">
                        <div class="card-header bg-secondary text-white">
                            <strong>DS (Dry Storage)</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Suhu (°C) <small class="text-muted">(20 -
                                            30)</small></label>
                                    <input type="number" step="0.1" name="ds_suhu" class="form-control suhu-check"
                                        data-min="20" data-max="30" value="{{ old('ds_suhu', $auditInput('ds_suhu', 20, 30)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 20 - 30 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">RH (%) <small class="text-muted">(&le; 75)</small></label>
                                    <input type="number" step="0.1" name="ds_rh" class="form-control suhu-check"
                                        data-min="0" data-max="75" value="{{ old('ds_rh', $auditInput('ds_rh', 0, 75, false)) }}">
                                    <small class="text-danger d-none">⚠ RH max 75%</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Finished Good --}}
                    <div class="card mb-3">
                        <div class="card-header bg-dark text-white">
                            <strong>Finished Good</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Cold Stor. FG (°C) <small class="text-muted">(-19 ±
                                            1)</small></label>
                                    <input type="number" step="0.1" name="cs_fg" class="form-control suhu-check"
                                        data-min="-20" data-max="-18" value="{{ old('cs_fg', $auditInput('cs_fg', -20, -18)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus -19 ± 1 °C</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Anteroom FG (°C) <small class="text-muted">(0 -
                                            10)</small></label>
                                    <input type="number" step="0.1" name="anteroom_fg"
                                        class="form-control suhu-check" data-min="0" data-max="10"
                                        value="{{ old('anteroom_fg', $auditInput('anteroom_fg', 0, 10)) }}">
                                    <small class="text-danger d-none">⚠ Suhu harus 0 - 10 °C</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Keterangan</strong>
                        </div>
                        <div class="card-body">
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan keterangan bila ada">{{ old('keterangan', $suhu->keterangan) }}</textarea>
                        </div>
                        <div class="card-header bg-light">
                            <strong>Catatan</strong>
                        </div>
                        <div class="card-body">
                            <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan bila ada">{{ old('catatan', $suhu->catatan) }}</textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-primary w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>
                        <a href="{{ route('suhu.index') }}" class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const timeInput = document.getElementById('timeInput');
            if (timeInput) {
                timeInput.addEventListener('input', function() {
                    let val = this.value; // contoh "13:45"
                    if (val) {
                        let jam = val.split(':')[0];
                        this.value = jam.padStart(2, '0') + ':00'; // otomatis jadi "13:00"
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Validasi suhu otomatis
            document.querySelectorAll(".suhu-check").forEach(function(input) {
                input.addEventListener("input", function() {
                    let min = parseFloat(this.dataset.min);
                    let max = parseFloat(this.dataset.max);
                    let value = parseFloat(this.value);
                    let warning = this.nextElementSibling;

                    if (!isNaN(value) && (value < min || value > max)) {
                        this.classList.add("is-invalid");
                        warning.classList.remove("d-none");
                    } else {
                        this.classList.remove("is-invalid");
                        warning.classList.add("d-none");
                    }
                });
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
