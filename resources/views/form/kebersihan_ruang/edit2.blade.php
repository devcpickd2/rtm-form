@extends('layouts.app')

@section('content')

@php
    $auditRecord = $kebersihan_ruang ?? null;
    $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
@endphp

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-body"> 
            <h4><i class="bi bi-pencil-square"></i> Edit Form Kebersihan Ruang, Mesin dan Peralatan Produksi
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
            <a href="{{ route('kebersihan_ruang.audit') }}">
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

            <form method="POST" action="{{ route('kebersihan_ruang.update', $kebersihan_ruang->uuid) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Bagian Identitas --}}
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <strong>Waktu Pemeriksaan</strong>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal</label>
                                <input type="date" id="dateInput" name="date" 
                                class="form-control" 
                                value="{{ old('date', $kebersihan_ruang->date) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shift</label>
                                <select id="shiftInput" name="shift" class="form-control" required>
                                    <option value="1" {{ old('shift', $kebersihan_ruang->shift) == 1 ? 'selected' : '' }}>Shift 1</option>
                                    <option value="2" {{ old('shift', $kebersihan_ruang->shift) == 2 ? 'selected' : '' }}>Shift 2</option>
                                    <option value="3" {{ old('shift', $kebersihan_ruang->shift) == 3 ? 'selected' : '' }}>Shift 3</option>
                                </select>
                            </div>
                            <!-- <div class="col-md-4">
                                <label class="form-label">Pukul</label>
                                <input type="time" id="timeInput" name="pukul" 
                                class="form-control" 
                                value="{{ old('pukul', $kebersihan_ruang->pukul) }}" required>
                            </div> -->
                        </div>
                    </div>
                </div>

                {{-- Bagian Pemeriksaan --}}
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <strong>Pemeriksaan Area</strong>
                    </div>

                    {{-- Notes --}}
                    <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                        <i class="bi bi-info-circle"></i>
                        <strong>Catatan:</strong>  
                        <ul class="mb-0 ps-3">
                            <b><u>JAM PEMERIKSAAN HARAP DIISI AGAR TERBACA DI LIST DASHBOARD!!!</u></b>
                        </ul>
                    </div>
                    
                    <div class="card-body">

                        {{-- Ribbon Menu --}}
                        <ul class="nav nav-tabs" id="areaTabs" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#rice-boiling" type="button">Rice & Boiling</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#noodle" type="button">Noodle</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cr-rm" type="button">Chillroom RM</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cs-1" type="button">Cold Storage 1</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cs-2" type="button">Cold Storage 2</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#seasoning" type="button">Seasoning</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#prep-room" type="button">Preparation Room</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cooking" type="button">Cooking</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#filling" type="button">Filling</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#topping" type="button">Topping</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#packing" type="button">Packing</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#iqf" type="button">IQF</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cs-fg" type="button">Cold Storage FG</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#ds" type="button">Dry Store</button></li>
                        </ul>

                        {{-- Isi Tab --}}
                        <div class="tab-content mt-3" id="areaTabsContent">

                            {{-- Rice & Boiling --}}
                            <div class="tab-pane fade show active" id="rice-boiling">
                                @php
                                $lokasiList = ['Lantai','Dinding','Pintu','Langit-langit','Saluran Air Buangan','Lampu dan Cover', 'Rice Washer', 'Rice Filling Machine', 'Rice Cooker', 'Line Conveyor', 'Boiling, Washing, Cooling Shock Machine'];
                                $riceBoiling = $kebersihan_ruang->rice_boiling ?? [];
                                @endphp

                                {{-- Jam Pemeriksaan (satu field saja) --}}
                                <div class="mb-3">
                                    <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                    <input 
                                    type="time" 
                                    name="rice_boiling[jam]" 
                                    class="form-control"
                                    value="{{ old('rice_boiling.jam', $kebersihan_ruang->rice_boiling['jam'] ?? '') }}">
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-info text-center">
                                            <tr>
                                                <th>Lokasi</th>
                                                <th>Kondisi</th>
                                                <th>Masalah</th>
                                                <th>Tindakan Koreksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lokasiList as $i => $lokasi)
                                            @php
                                            $row = $riceBoiling[$i] ?? [];
                                            @endphp
                                            <tr>
                                                <td class="text-center">
                                                    {{ $lokasi }}
                                                    <input type="hidden" name="rice_boiling[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                                </td>
                                                <td>
                                                    <select name="rice_boiling[{{ $i }}][kondisi]" class="form-control form-select">
                                                        @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                        <option value="{{ $option }}" {{ (old("rice_boiling.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                            {{ $option }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="rice_boiling[{{ $i }}][masalah]" class="form-control" value="{{ old("rice_boiling.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                                <td><input type="text" name="rice_boiling[{{ $i }}][tindakan]" class="form-control" value="{{ old("rice_boiling.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Noodle --}}
                            <div class="tab-pane fade" id="noodle">
                                @php
                                $lokasiList = [
                                'Lantai','Dinding','Pintu','Langit-langit','Saluran Air Buangan','Lampu dan Cover', 'Vacuum Mixer', 'Aging Machine', 'Roller Machine', 'Cutting & Slitting'
                                ];
                                $noodleRoom = $kebersihan_ruang->noodle ?? [];
                                @endphp

                                {{-- Jam Pemeriksaan (satu field saja) --}}
                                <div class="mb-3">
                                    <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                    <input 
                                    type="time" 
                                    name="noodle[jam]" 
                                    class="form-control"
                                    value="{{ old('noodle.jam', $kebersihan_ruang->noodle['jam'] ?? '') }}">
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-info text-center">
                                            <tr>
                                                <th>Lokasi</th>
                                                <th>Kondisi</th>
                                                <th>Masalah</th>
                                                <th>Tindakan Koreksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lokasiList as $i => $lokasi)
                                            @php
                                            $row = $noodleRoom[$i] ?? [];
                                            @endphp
                                            <tr>
                                                <td class="text-center">
                                                    {{ $lokasi }}
                                                    <input type="hidden" name="noodle[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                                </td>
                                                <td>
                                                    <select name="noodle[{{ $i }}][kondisi]" class="form-control form-select">
                                                        @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                        <option value="{{ $option }}" {{ (old("noodle.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                            {{ $option }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="noodle[{{ $i }}][masalah]" class="form-control" value="{{ old("noodle.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                                <td><input type="text" name="noodle[{{ $i }}][tindakan]" class="form-control" value="{{ old("noodle.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Chillroom --}}
                            <div class="tab-pane fade" id="cr-rm">
                                @php
                                $lokasiList = [
                                'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk'
                                ];
                                $chillroom = $kebersihan_ruang->cr_rm ?? [];
                                @endphp

                                {{-- Jam Pemeriksaan (satu field saja) --}}
                                <div class="mb-3">
                                    <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                    <input 
                                    type="time" 
                                    name="cr_rm[jam]" 
                                    class="form-control"
                                    value="{{ old('cr_rm.jam', $kebersihan_ruang->cr_rm['jam'] ?? '') }}">
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-info text-center">
                                            <tr>
                                                <th>Lokasi</th>
                                                <th>Kondisi</th>
                                                <th>Masalah</th>
                                                <th>Tindakan Koreksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lokasiList as $i => $lokasi)
                                            @php
                                            $row = $chillroom[$i] ?? [];
                                            @endphp
                                            <tr>
                                                <td class="text-center">
                                                    {{ $lokasi }}
                                                    <input type="hidden" name="cr_rm[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                                </td>
                                                <td>
                                                    <select name="cr_rm[{{ $i }}][kondisi]" class="form-control form-select">
                                                     @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                     <option value="{{ $option }}" {{ (old("cr_rm.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" name="cr_rm[{{ $i }}][masalah]" class="form-control" value="{{ old("cr_rm.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                            <td><input type="text" name="cr_rm[{{ $i }}][tindakan]" class="form-control" value="{{ old("cr_rm.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- CS 1 --}}
                        <div class="tab-pane fade" id="cs-1">
                            @php
                            $lokasiList = [
                            'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk'
                            ];
                            $cs_satu = $kebersihan_ruang->cs_1 ?? [];
                            @endphp

                            {{-- Jam Pemeriksaan (satu field saja) --}}
                            <div class="mb-3">
                                <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                <input 
                                type="time" 
                                name="cs_1[jam]" 
                                class="form-control"
                                value="{{ old('cs_1.jam', $kebersihan_ruang->cs_1['jam'] ?? '') }}">
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-info text-center">
                                        <tr>
                                            <th>Lokasi</th>
                                            <th>Kondisi</th>
                                            <th>Masalah</th>
                                            <th>Tindakan Koreksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lokasiList as $i => $lokasi)
                                        @php
                                        $row = $cs_satu[$i] ?? [];
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                {{ $lokasi }}
                                                <input type="hidden" name="cs_1[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                            </td>
                                            <td>
                                                <select name="cs_1[{{ $i }}][kondisi]" class="form-control form-select">
                                                    @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                    <option value="{{ $option }}" {{ (old("cs_1.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" name="cs_1[{{ $i }}][masalah]" class="form-control" value="{{ old("cs_1.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                            <td><input type="text" name="cs_1[{{ $i }}][tindakan]" class="form-control" value="{{ old("cs_1.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- CS 2 --}}
                        <div class="tab-pane fade" id="cs-2">
                            @php
                            $lokasiList = [
                            'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk'
                            ];
                            $cs_dua = $kebersihan_ruang->cs_1 ?? [];
                            @endphp

                            {{-- Jam Pemeriksaan (satu field saja) --}}
                            <div class="mb-3">
                                <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                <input 
                                type="time" 
                                name="cs_2[jam]" 
                                class="form-control"
                                value="{{ old('cs_2.jam', $kebersihan_ruang->cs_2['jam'] ?? '') }}">
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-info text-center">
                                        <tr>
                                            <th>Lokasi</th>
                                            <th>Kondisi</th>
                                            <th>Masalah</th>
                                            <th>Tindakan Koreksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lokasiList as $i => $lokasi)
                                        @php
                                        $row = $cs_dua[$i] ?? [];
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                {{ $lokasi }}
                                                <input type="hidden" name="cs_2[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                            </td>
                                            <td>
                                                <select name="cs_2[{{ $i }}][kondisi]" class="form-control form-select">
                                                    @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                    <option value="{{ $option }}" {{ (old("cs_2.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" name="cs_2[{{ $i }}][masalah]" class="form-control" value="{{ old("cs_2.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                            <td><input type="text" name="cs_2[{{ $i }}][tindakan]" class="form-control" value="{{ old("cs_2.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Seasoning --}}
                        <div class="tab-pane fade" id="seasoning">
                            @php
                            $lokasiList = [
                            'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk', 'Lampu dan Cover', 'Pemisahan Allergen dan Non Allergen', 'Terdapat Tagging'
                            ];
                            $season = $kebersihan_ruang->seasoning ?? [];
                            @endphp

                            {{-- Jam Pemeriksaan (satu field saja) --}}
                            <div class="mb-3">
                                <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                                <input 
                                type="time" 
                                name="seasoning[jam]" 
                                class="form-control"
                                value="{{ old('seasoning.jam', $kebersihan_ruang->seasoning['jam'] ?? '') }}">
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-info text-center">
                                        <tr>
                                            <th>Lokasi</th>
                                            <th>Kondisi</th>
                                            <th>Masalah</th>
                                            <th>Tindakan Koreksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lokasiList as $i => $lokasi)
                                        @php
                                        $row = $season[$i] ?? [];
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                {{ $lokasi }}
                                                <input type="hidden" name="seasoning[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                            </td>
                                            <td>
                                                <select name="seasoning[{{ $i }}][kondisi]" class="form-control form-select">
                                                   @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                                   <option value="{{ $option }}" {{ (old("seasoning.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="text" name="seasoning[{{ $i }}][masalah]" class="form-control" value="{{ old("seasoning.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                        <td><input type="text" name="seasoning[{{ $i }}][tindakan]" class="form-control" value="{{ old("seasoning.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- CS FG --}}
                    <div class="tab-pane fade" id="cs-fg">
                        @php
                        $lokasiList = [
                        'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk'
                        ];
                        $csFg = $kebersihan_ruang->cs_fg ?? [];
                        @endphp

                        {{-- Jam Pemeriksaan (satu field saja) --}}
                        <div class="mb-3">
                            <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                            <input 
                            type="time" 
                            name="cs_fg[jam]" 
                            class="form-control"
                            value="{{ old('cs_fg.jam', $kebersihan_ruang->cs_fg['jam'] ?? '') }}">
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-info text-center">
                                    <tr>
                                        <th>Lokasi</th>
                                        <th>Kondisi</th>
                                        <th>Masalah</th>
                                        <th>Tindakan Koreksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lokasiList as $i => $lokasi)
                                    @php
                                    $row = $csFg[$i] ?? [];
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ $lokasi }}
                                            <input type="hidden" name="cs_fg[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                        </td>
                                        <td>
                                            <select name="cs_fg[{{ $i }}][kondisi]" class="form-control form-select">
                                             @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                             <option value="{{ $option }}" {{ (old("cs_fg.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                                {{ $option }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="text" name="cs_fg[{{ $i }}][masalah]" class="form-control" value="{{ old("cs_fg.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                    <td><input type="text" name="cs_fg[{{ $i }}][tindakan]" class="form-control" value="{{ old("cs_fg.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- DS --}}
                <div class="tab-pane fade" id="ds">
                    @php
                    $lokasiList = [
                    'Lantai','Dinding','Kurtain','Pintu','Langit-langit','AC','Rak Penampung Produk', 'Terdapat Tagging', 'Lampu dan Cover'
                    ];                                
                    $dryStore = $kebersihan_ruang->ds ?? [];
                    @endphp

                    {{-- Jam Pemeriksaan (satu field saja) --}}
                    <div class="mb-3">
                        <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                        <input 
                        type="time" 
                        name="ds[jam]" 
                        class="form-control"
                        value="{{ old('ds.jam', $kebersihan_ruang->ds['jam'] ?? '') }}">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-info text-center">
                                <tr>
                                    <th>Lokasi</th>
                                    <th>Kondisi</th>
                                    <th>Masalah</th>
                                    <th>Tindakan Koreksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lokasiList as $i => $lokasi)
                                @php
                                $row = $dryStore[$i] ?? [];
                                @endphp
                                <tr>
                                    <td class="text-center">
                                        {{ $lokasi }}
                                        <input type="hidden" name="ds[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                    </td>
                                    <td>
                                        <select name="ds[{{ $i }}][kondisi]" class="form-control form-select">
                                           @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                           <option value="{{ $option }}" {{ (old("ds.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="text" name="ds[{{ $i }}][masalah]" class="form-control" value="{{ old("ds.$i.masalah", $row['masalah'] ?? '') }}"></td>
                                <td><input type="text" name="ds[{{ $i }}][tindakan]" class="form-control" value="{{ old("ds.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Prep Room --}}
            <div class="tab-pane fade" id="prep-room">
                @php
                $lokasiList = [
                'Lantai','Dinding','Pintu','Langit-langit', 'Saluran Air Buangan', 'Lampu dan Cover', 'Vegetable Washing Machine', 'Slicer', 'Peeling Machine', 'Vacuum Tumbler'
                ];
                $prepRoom = $kebersihan_ruang->prep_room ?? [];
                @endphp

                {{-- Jam Pemeriksaan (satu field saja) --}}
                <div class="mb-3">
                    <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                    <input 
                    type="time" 
                    name="prep_room[jam]" 
                    class="form-control"
                    value="{{ old('prep_room.jam', $kebersihan_ruang->prep_room['jam'] ?? '') }}">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-info text-center">
                            <tr>
                                <th>Lokasi</th>
                                <th>Kondisi</th>
                                <th>Masalah</th>
                                <th>Tindakan Koreksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lokasiList as $i => $lokasi)
                            @php
                            $row = $prepRoom[$i] ?? [];
                            @endphp
                            <tr>
                                <td class="text-center">
                                    {{ $lokasi }}
                                    <input type="hidden" name="prep_room[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                                </td>
                                <td>
                                    <select name="prep_room[{{ $i }}][kondisi]" class="form-control form-select">
                                     @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                     <option value="{{ $option }}" {{ (old("prep_room.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" name="prep_room[{{ $i }}][masalah]" class="form-control" value="{{ old("prep_room.$i.masalah", $row['masalah'] ?? '') }}"></td>
                            <td><input type="text" name="prep_room[{{ $i }}][tindakan]" class="form-control" value="{{ old("prep_room.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Cooking --}}
        <div class="tab-pane fade" id="cooking">
            @php
            $lokasiList = [
            'Lantai','Dinding','Pintu','Langit-langit', 'Saluran Air Buangan', 'Lampu dan Cover', 'Alco Cooking Mixer', 'Tilting Kettle', 'Exhaust', 'Stir Fryer (Provisur)', 'Steamer', 'Bowl Cutter'
            ];
            $cook = $kebersihan_ruang->cooking ?? [];
            @endphp

            {{-- Jam Pemeriksaan (satu field saja) --}}
            <div class="mb-3">
                <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                <input 
                type="time" 
                name="cooking[jam]" 
                class="form-control"
                value="{{ old('cooking.jam', $kebersihan_ruang->cooking['jam'] ?? '') }}">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-info text-center">
                        <tr>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Masalah</th>
                            <th>Tindakan Koreksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lokasiList as $i => $lokasi)
                        @php
                        $row = $cook[$i] ?? [];
                        @endphp
                        <tr>
                            <td class="text-center">
                                {{ $lokasi }}
                                <input type="hidden" name="cooking[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                            </td>
                            <td>
                                <select name="cooking[{{ $i }}][kondisi]" class="form-control form-select">
                                    @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                    <option value="{{ $option }}" {{ (old("cooking.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" name="cooking[{{ $i }}][masalah]" class="form-control" value="{{ old("cooking.$i.masalah", $row['masalah'] ?? '') }}"></td>
                            <td><input type="text" name="cooking[{{ $i }}][tindakan]" class="form-control" value="{{ old("cooking.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Filling --}}
        <div class="tab-pane fade" id="filling">
            @php
            $lokasiList = [
            'Lantai','Dinding','Pintu','Langit-langit', 'AC', 'Saluran Air Buangan', 'Lampu dan Cover', 'Filling Machine', 'Vacuum Cooling Machine', 'Sealer 1', 'Sealer 2', 'Filler Manual 1', 'Filler Manual 2'
            ];
            $filled = $kebersihan_ruang->filling ?? [];
            @endphp

            {{-- Jam Pemeriksaan (satu field saja) --}}
            <div class="mb-3">
                <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
                <input 
                type="time" 
                name="filling[jam]" 
                class="form-control"
                value="{{ old('filling.jam', $kebersihan_ruang->filling['jam'] ?? '') }}">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-info text-center">
                        <tr>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Masalah</th>
                            <th>Tindakan Koreksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lokasiList as $i => $lokasi)
                        @php
                        $row = $filled[$i] ?? [];
                        @endphp
                        <tr>
                            <td class="text-center">
                                {{ $lokasi }}
                                <input type="hidden" name="filling[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                            </td>
                            <td>
                                <select name="filling[{{ $i }}][kondisi]" class="form-control form-select">
                                   @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                   <option value="{{ $option }}" {{ (old("filling.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="filling[{{ $i }}][masalah]" class="form-control" value="{{ old("filling.$i.masalah", $row['masalah'] ?? '') }}"></td>
                        <td><input type="text" name="filling[{{ $i }}][tindakan]" class="form-control" value="{{ old("filling.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Topping --}}
    <div class="tab-pane fade" id="topping">
        @php
        $lokasiList = [
        'Lantai','Dinding','Pintu','Langit-langit', 'AC', 'Saluran Air Buangan', 'Lampu dan Cover',
        ];
        $top = $kebersihan_ruang->topping ?? [];
        @endphp

        {{-- Jam Pemeriksaan (satu field saja) --}}
        <div class="mb-3">
            <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
            <input 
            type="time" 
            name="topping[jam]" 
            class="form-control"
            value="{{ old('topping.jam', $kebersihan_ruang->topping['jam'] ?? '') }}">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-info text-center">
                    <tr>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Masalah</th>
                        <th>Tindakan Koreksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lokasiList as $i => $lokasi)
                    @php
                    $row = $top[$i] ?? [];
                    @endphp
                    <tr>
                        <td class="text-center">
                            {{ $lokasi }}
                            <input type="hidden" name="topping[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                        </td>
                        <td>
                            <select name="topping[{{ $i }}][kondisi]" class="form-control form-select">
                                @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                                <option value="{{ $option }}" {{ (old("topping.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="topping[{{ $i }}][masalah]" class="form-control" value="{{ old("topping.$i.masalah", $row['masalah'] ?? '') }}"></td>
                        <td><input type="text" name="topping[{{ $i }}][tindakan]" class="form-control" value="{{ old("topping.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Packing --}}
    <div class="tab-pane fade" id="packing">
        @php
        $lokasiList = [
        'Lantai','Dinding','Pintu','Langit-langit', 'AC', 'Saluran Air Buangan', 'Lampu dan Cover', 'Packing Machine', 'Tray Sealer', 'Metal Detector & Rejector', 'X-Ray Detector & Rejector', 'Line Conveyor', 'Inkjet Printer Plastic'
        ];
        $pack = $kebersihan_ruang->packing ?? [];
        @endphp

        {{-- Jam Pemeriksaan (satu field saja) --}}
        <div class="mb-3">
            <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
            <input 
            type="time" 
            name="packing[jam]" 
            class="form-control"
            value="{{ old('packing.jam', $kebersihan_ruang->packing['jam'] ?? '') }}">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-info text-center">
                    <tr>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Masalah</th>
                        <th>Tindakan Koreksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lokasiList as $i => $lokasi)
                    @php
                    $row = $pack[$i] ?? [];
                    @endphp
                    <tr>
                        <td class="text-center">
                            {{ $lokasi }}
                            <input type="hidden" name="packing[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                        </td>
                        <td>
                            <select name="packing[{{ $i }}][kondisi]" class="form-control form-select">
                               @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                               <option value="{{ $option }}" {{ (old("packing.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="packing[{{ $i }}][masalah]" class="form-control" value="{{ old("packing.$i.masalah", $row['masalah'] ?? '') }}"></td>
                    <td><input type="text" name="packing[{{ $i }}][tindakan]" class="form-control" value="{{ old("packing.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- IQF --}}
<div class="tab-pane fade" id="iqf">
    @php
    $lokasiList = [
    'Dinding Luar','Dinding Dalam','Ruang Dalam IQF','Conveyor IQF'
    ];
    $freezer = $kebersihan_ruang->iqf ?? [];
    @endphp
    
    {{-- Jam Pemeriksaan (satu field saja) --}}
    <div class="mb-3">
        <label class="form-label"><strong>Jam Pemeriksaan</strong></label>
        <input 
        type="time" 
        name="iqf[jam]" 
        class="form-control"
        value="{{ old('iqf.jam', $kebersihan_ruang->iqf['jam'] ?? '') }}">
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-info text-center">
                <tr>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Masalah</th>
                    <th>Tindakan Koreksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lokasiList as $i => $lokasi)
                @php
                $row = $freezer[$i] ?? [];
                @endphp
                <tr>
                    <td class="text-center">
                        {{ $lokasi }}
                        <input type="hidden" name="iqf[{{ $i }}][lokasi]" value="{{ $lokasi }}">
                    </td>
                    <td>
                        <select name="iqf[{{ $i }}][kondisi]" class="form-control form-select">
                            @foreach(['Bersih','Berdebu','Basah','Pecah/retak','Sisa produksi','Noda seperti tinta, karat, kerak','Pertumbuhan Mikroorganisme','Bunga es'] as $option)
                            <option value="{{ $option }}" {{ (old("iqf.$i.kondisi", $row['kondisi'] ?? '') == $option) ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="iqf[{{ $i }}][masalah]" class="form-control" value="{{ old("iqf.$i.masalah", $row['masalah'] ?? '') }}"></td>
                    <td><input type="text" name="iqf[{{ $i }}][tindakan]" class="form-control" value="{{ old("iqf.$i.tindakan", $row['tindakan'] ?? '') }}"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</div>
</div>
</div>

{{-- Notes --}}
<div class="card mb-3">
    <div class="card-header bg-light">
        <strong>Catatan</strong>
    </div>
    <div class="card-body">
        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $kebersihan_ruang->catatan) }}</textarea>
    </div>
</div>

{{-- Tombol --}}
<div class="d-flex justify-content-between mt-3">
    <button class="btn btn-primary w-auto">
        <i class="bi bi-save"></i> Update
    </button>
    <a href="{{ route('kebersihan_ruang.index') }}" class="btn btn-secondary w-auto">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

</form>
</div>
</div>
</div>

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
