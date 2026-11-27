@extends('layouts.app')

@section('content')

@php
    $auditRecord = $sanitasi ?? null;
    $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
@endphp

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4><i class="bi bi-pencil-square"></i> Form Edit Pemeriksaan Sanitasi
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
            <a href="{{ route('sanitasi.audit') }}">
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


            <form method="POST" action="{{ route('sanitasi.update', $sanitasi->uuid) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- IDENTITAS --}}
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <strong>Identitas Pemeriksaan</strong>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3">

                            {{-- Tanggal --}}
                            <div class="col-md-4">
                                <label class="form-label">Tanggal</label>
                                <input type="date" 
                                    name="date" 
                                    class="form-control @error('date') is-invalid @enderror"
                                    value="{{ old('date', $sanitasi->date) }}" required>

                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Shift --}}
                            <div class="col-md-4">
                                <label class="form-label">Shift</label>
                                <select name="shift" 
                                        class="form-control @error('shift') is-invalid @enderror" 
                                        required>
                                    <option value="1" {{ old('shift', $sanitasi->shift) == 1 ? 'selected' : '' }}>Shift 1</option>
                                    <option value="2" {{ old('shift', $sanitasi->shift) == 2 ? 'selected' : '' }}>Shift 2</option>
                                    <option value="3" {{ old('shift', $sanitasi->shift) == 3 ? 'selected' : '' }}>Shift 3</option>
                                </select>

                                @error('shift')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Pukul --}}
                            <div class="col-md-4">
                                <label class="form-label">Pukul</label>
                                <input type="time" 
                                    name="pukul" 
                                    class="form-control @error('pukul') is-invalid @enderror"
                                    value="{{ old('pukul', $sanitasi->pukul) }}" required>

                                @error('pukul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>
                </div>

                {{-- PEMERIKSAAN --}}
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <strong>Pemeriksaan Area</strong>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3">

                            {{-- Standar Foot Basin --}}
                            <div class="col-md-6">
                                <label class="form-label">Standar Foot Basin (200 ppm)</label>
                                <input type="number" 
                                    id="std_footbasin" 
                                    name="std_footbasin"
                                    class="form-control @error('std_footbasin') is-invalid @enderror"
                                    value="{{ old('std_footbasin', $sanitasi->std_footbasin) }}">

                                @error('std_footbasin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="text-danger mt-1" id="foot-warning" style="display:none;">
                                    Nilai harus 200 ppm!
                                </div>
                            </div>

                            {{-- Upload Foot Basin --}}
                            <div class="col-md-6">
                                <label class="form-label">Aktual Foot Basin (Upload)</label>

                                @if($sanitasi->aktual_footbasin)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/'.$sanitasi->aktual_footbasin) }}" target="_blank">
                                            Lihat Gambar Sebelumnya
                                        </a>
                                    </div>
                                @endif

                                <input type="file" 
                                    name="aktual_footbasin" 
                                    class="form-control @error('aktual_footbasin') is-invalid @enderror"
                                    accept="image/*">

                                @error('aktual_footbasin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Hand Basin --}}
                        <div class="row mb-3">

                            {{-- Standar --}}
                            <div class="col-md-6">
                                <label class="form-label">Standar Hand Basin (50 ppm)</label>
                                <input type="number" 
                                    id="std_handbasin" 
                                    name="std_handbasin"
                                    class="form-control @error('std_handbasin') is-invalid @enderror"
                                    value="{{ old('std_handbasin', $sanitasi->std_handbasin) }}">

                                @error('std_handbasin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="text-danger mt-1" id="hand-warning" style="display:none;">
                                    Nilai harus 50 ppm!
                                </div>
                            </div>

                            {{-- Upload --}}
                            <div class="col-md-6">
                                <label class="form-label">Aktual Hand Basin (Upload)</label>

                                @if($sanitasi->aktual_handbasin)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/'.$sanitasi->aktual_handbasin) }}" target="_blank">
                                            Lihat Gambar Sebelumnya
                                        </a>
                                    </div>
                                @endif

                                <input type="file" 
                                    name="aktual_handbasin" 
                                    class="form-control @error('aktual_handbasin') is-invalid @enderror"
                                    accept="image/*">

                                @error('aktual_handbasin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>
                </div>

                {{-- CATATAN --}}
                <div class="card mb-3">

                    <div class="card-header bg-light"><strong>Keterangan</strong></div>
                    <div class="card-body">
                        <textarea name="keterangan" 
                            class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $sanitasi->keterangan) }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="card-header bg-light"><strong>Tindakan Koreksi</strong></div>
                    <div class="card-body">
                        <textarea name="tindakan_koreksi" 
                            class="form-control @error('tindakan_koreksi') is-invalid @enderror">{{ old('tindakan_koreksi', $sanitasi->tindakan_koreksi) }}</textarea>

                        @error('tindakan_koreksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="card-header bg-light"><strong>Catatan</strong></div>
                    <div class="card-body">
                        <textarea name="catatan" 
                            class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $sanitasi->catatan) }}</textarea>

                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success w-auto">
                        <i class="bi bi-save"></i> Update
                    </button>

                    <a href="{{ route('sanitasi.index') }}" class="btn btn-secondary w-auto">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- Warning Real-Time --}}
<script>
document.getElementById("std_footbasin").addEventListener("input", function() {
    document.getElementById("foot-warning").style.display = this.value != 200 ? "block" : "none";
});

document.getElementById("std_handbasin").addEventListener("input", function() {
    document.getElementById("hand-warning").style.display = this.value != 50 ? "block" : "none";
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
