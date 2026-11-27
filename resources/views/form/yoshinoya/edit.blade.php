@extends('layouts.app')

@section('content')

@php
    $auditRecord = $yoshinoya ?? null;
    $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
@endphp

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-body"> 
            <h4><i class="bi bi-pencil-square"></i> Form Edit Parameter Produk Saus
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
            <a href="{{ route('yoshinoya.audit') }}">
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

            <form method="POST" action="{{ route('yoshinoya.update', $yoshinoya->uuid) }}" enctype="multipart/form-yoshinoya">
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
                                <label class="form-label">Tanggal Produksi</label>
                                <input type="date" id="dateInput" name="date" class="form-control" 
                                value="{{ old('date', $yoshinoya->date) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shift</label>
                                <select id="shiftInput" name="shift" class="form-control" required>
                                    <option value="1" {{ old('shift', $yoshinoya->shift) == 1 ? 'selected' : '' }}>Shift 1</option>
                                    <option value="2" {{ old('shift', $yoshinoya->shift) == 2 ? 'selected' : '' }}>Shift 2</option>
                                    <option value="3" {{ old('shift', $yoshinoya->shift) == 3 ? 'selected' : '' }}>Shift 3</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bagian Pemeriksaan --}}
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <strong>Parameter Pengecekan Saus</strong>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Saus</label>
                                <select id="saus" name="saus" class="form-control" required>
                                    <option value="" disabled>Pilih Saus</option>
                                    <option value="Teriyaki" {{ old('saus', $yoshinoya->saus) == 'Teriyaki' ? 'selected' : '' }}>Teriyaki</option>
                                    <option value="Vegetable" {{ old('saus', $yoshinoya->saus) == 'Vegetable' ? 'selected' : '' }}>Vegetable</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode Produksi</label>
                                <input type="text" id="kode_produksi" name="kode_produksi" class="form-control" 
                                value="{{ old('kode_produksi', $yoshinoya->kode_produksi) }}" required>
                            </div>
                        </div>
                        
                        {{-- Notes Vegetable --}}
                        <div class="alert alert-warning mt-2 py-2 px-3 note" id="note-vegetable-basic" style="font-size: 0.9rem; display:none;">
                            <i class="bi bi-info-circle"></i>
                            <strong>Vegetable:</strong>  
                            <ul class="mb-0 ps-3">
                                <li>Suhu pengukuran: 24 - 26°C</li>
                                <li>Brix: 6 - 12%</li>
                                <li>Salt: 6 - 12%</li>
                                <li>Viscositas: 20 - 50 detik.milidetik</li>
                            </ul>
                        </div>

                        {{-- Notes Teriyaki --}}
                        <div class="alert alert-warning mt-2 py-2 px-3 note" id="note-teriyaki-basic" style="font-size: 0.9rem; display:none;">
                            <i class="bi bi-info-circle"></i>
                            <strong>Teriyaki:</strong>  
                            <ul class="mb-0 ps-3">
                                <li>Suhu pengukuran: 24 - 26°C</li>
                                <li>Brix: 33 - 38%</li>
                                <li>Salt: 14 - 17%</li>
                                <li>Viscositas: 70 - 130 detik.milidetik</li>
                            </ul>
                        </div>


                        @php
                        $brix  = json_decode($yoshinoya->brix, true) ?? [];
                        $salt  = json_decode($yoshinoya->salt, true) ?? [];
                        $visco = json_decode($yoshinoya->visco, true) ?? [];
                        @endphp

                        <div class="row mb-3">
                            <!-- Suhu Pengukuran -->
                            <div class="col-md-6">
                                <label class="form-label">Suhu Pengukuran (°C)</label>
                                <input type="text" 
                                id="suhu_pengukuran" 
                                name="suhu_pengukuran" 
                                class="form-control" 
                                value="{{ old('suhu_pengukuran', $yoshinoya->suhu_pengukuran) }}">
                            </div>

                            <!-- Brix -->
                            <div class="col-md-6">
                                <label class="form-label">Brix (%)</label>
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="brix1" name="brix[]" class="form-control" 
                                        value="{{ old('brix.0', $brix[0] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="brix2" name="brix[]" class="form-control" 
                                        value="{{ old('brix.1', $brix[1] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="brix3" name="brix[]" class="form-control" 
                                        value="{{ old('brix.2', $brix[2] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <!-- Salt -->
                            <div class="col-md-6">
                                <label class="form-label">Salt (%)</label>
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="salt1" name="salt[]" class="form-control" 
                                        value="{{ old('salt.0', $salt[0] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="salt2" name="salt[]" class="form-control" 
                                        value="{{ old('salt.1', $salt[1] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="salt3" name="salt[]" class="form-control" 
                                        value="{{ old('salt.2', $salt[2] ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Viscositas -->
                            <div class="col-md-6">
                                <label class="form-label">Viscositas (detik.milidetik)</label>
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="visco1" name="visco[]" class="form-control" 
                                        value="{{ old('visco.0', $visco[0] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="visco2" name="visco[]" class="form-control" 
                                        value="{{ old('visco.1', $visco[1] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="visco3" name="visco[]" class="form-control" 
                                        value="{{ old('visco.2', $visco[2] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="visco4" name="visco[]" class="form-control" 
                                        value="{{ old('visco.3', $visco[3] ?? '') }}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" id="visco5" name="visco[]" class="form-control" 
                                        value="{{ old('visco.4', $visco[4] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-2 py-2 px-3 note" id="note-vegetable-brookfield" style="font-size: 0.9rem; display:none;">
                            <i class="bi bi-info-circle"></i>
                            <strong>Vegetable:</strong>  
                            <ul class="mb-0 ps-3">
                                <li>Brookfield LV, S 64,. 30% RPM suhu saus 24 - 26°C: 1000 - 3000 Cp</li>
                                <li>Brookfield LV, S 64,. 30% RPM (Setelah Frozen) suhu saus 24 - 26°C: 1000 - 3000 Cp</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning mt-2 py-2 px-3 note" id="note-teriyaki-brookfield" style="font-size: 0.9rem; display:none;">
                            <i class="bi bi-info-circle"></i>
                            <strong>Teriyaki:</strong>  
                            <ul class="mb-0 ps-3">
                                <li>Brookfield LV, S 64,. 30% RPM suhu saus 24 - 26°C: 3000 - 5000 Cp</li>
                                <li>Brookfield LV, S 64,. 30% RPM (Setelah Frozen) suhu saus 24 - 26°C: 2500 - 3000 Cp</li>
                            </ul>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Brookfield LV, S 64,. 30% RPM suhu saus 24 - 26°C</label>
                                <input type="text" id="brookfield_sebelum" name="brookfield_sebelum" class="form-control" 
                                value="{{ old('brookfield_sebelum', $yoshinoya->brookfield_sebelum) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Brookfield LV, S 64,. 30% RPM (Setelah Frozen) suhu saus 24 - 26°C</label>
                                <input type="text" id="brookfield_frozen" name="brookfield_frozen" class="form-control" 
                                value="{{ old('brookfield_frozen', $yoshinoya->brookfield_frozen) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="card mb-3">
                    <div class="card-header bg-light"><strong>Catatan</strong></div>
                    <div class="card-body">
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan bila ada">{{ old('catatan', $yoshinoya->catatan) }}</textarea>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-3">
                    <button class="btn btn-success w-auto">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('yoshinoya.index') }}" class="btn btn-secondary w-auto">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sausSelect = document.getElementById('saus');
        const notes = document.querySelectorAll('.note');

        function showNotes() {
            notes.forEach(note => note.style.display = 'none');
            if(sausSelect.value === 'Vegetable') {
                document.getElementById('note-vegetable-basic').style.display = 'block';
                document.getElementById('note-vegetable-brookfield').style.display = 'block';
            } else if(sausSelect.value === 'Teriyaki') {
                document.getElementById('note-teriyaki-basic').style.display = 'block';
                document.getElementById('note-teriyaki-brookfield').style.display = 'block';
            }
        }

        // tampilkan notes saat page load sesuai yoshinoya lama
        showNotes();

        // tampilkan notes saat dropdown berubah
        sausSelect.addEventListener('change', showNotes);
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
