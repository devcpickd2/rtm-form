@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">

                {{-- INFORMASI MODE AUDIT --}}
                @if ($isAudit)
                    <div class="audit-breadcrumb mb-3">
                        <a href="{{ route('thawing.audit') }}">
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
                <h4>
                    <i class="bi bi-pencil-square"></i>
                    Edit Pemeriksaan Proses Thawing

                    @if ($isAudit)
                        <span class="badge audit-badge ms-2">MODE AUDIT</span>
                    @endif
                </h4>

                {{-- SOP SHEET AUDIT --}}
                @if ($isAudit)
                    <div class="card border-primary shadow-sm mt-3 mb-4" id="auditSopSheet">
                        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                            <strong>
                                <i class="fas fa-clipboard-check me-1"></i>
                                SOP SHEET — ACUAN AUDIT
                            </strong>
                            <span class="badge bg-light text-primary">Mode Audit</span>
                        </div>

                        <div class="card-body">
                            <p class="text-muted small mb-3">
                                Acuan Audit berdasarkan standar yang tertulis
                                secara eksplisit pada form menu Thawing.
                            </p>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:35%">Parameter</th>
                                            <th style="width:25%">Standar</th>
                                            <th>Tindakan Audit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Suhu Produk Setelah Thawing</td>
                                            <td>5–10°C</td>
                                            <td>
                                                Nilai di bawah 5°C atau di atas 10°C
                                                disesuaikan menjadi 7,5°C.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="alert alert-info py-2 mt-3 mb-0 small">
                                <strong>Catatan:</strong>
                                Nilai yang sudah sesuai dipertahankan.
                                Nilai kosong tidak diisi otomatis.
                                Keterangan dan catatan tidak digunakan sebagai standar.
                            </div>
                        </div>
                    </div>
                @endif

                {{-- FORM EDIT --}}
                <form method="POST" action="{{ route('thawing.update', $thawing->uuid) }}" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS PEMERIKSAAN --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ old('date', $thawing->date) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Shift</label>
                                    <select id="shiftInput" name="shift" class="form-control" required>
                                        <option value="1" {{ old('shift', $thawing->shift) == '1' ? 'selected' : '' }}>
                                            Shift 1
                                        </option>

                                        <option value="2" {{ old('shift', $thawing->shift) == '2' ? 'selected' : '' }}>
                                            Shift 2
                                        </option>

                                        <option value="3" {{ old('shift', $thawing->shift) == '3' ? 'selected' : '' }}>
                                            Shift 3
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PEMERIKSAAN PRODUK THAWING --}}
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <strong>Pemeriksaan Produk Thawing</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kondisi Ruangan</label>
                                    <input type="text" id="kondisi_ruangan" name="kondisi_ruangan" class="form-control"
                                        value="{{ old('kondisi_ruangan', $thawing->kondisi_ruangan) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jenis Produk</label>

                                    <select name="jenis_produk" id="jenis_produk"
                                        class="form-control @error('jenis_produk') is-invalid @enderror" required>
                                        <option value="">-- Pilih Jenis Produk --</option>

                                        @foreach ($dagings as $daging)
                                            <option value="{{ $daging->nama_daging }}"
                                                {{ old('jenis_produk', $thawing->jenis_produk) == $daging->nama_daging ? 'selected' : '' }}>
                                                {{ $daging->nama_daging }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('jenis_produk')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kode Produksi</label>
                                    <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                                        value="{{ old('kode_produksi', $thawing->kode_produksi) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SEBELUM PROSES THAWING --}}
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white">
                            <strong>Sebelum Proses Thawing</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" id="jumlah" name="jumlah" class="form-control"
                                        value="{{ old('jumlah', $thawing->jumlah) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kondisi Produk</label>
                                    <select id="kondisi_produk" name="kondisi_produk" class="form-control" required>
                                        <option value="">-- Pilih Kondisi --</option>

                                        <option value="Oke"
                                            {{ old('kondisi_produk', $thawing->kondisi_produk) == 'Oke' ? 'selected' : '' }}>
                                            Oke
                                        </option>

                                        <option value="Tidak Oke"
                                            {{ old('kondisi_produk', $thawing->kondisi_produk) == 'Tidak Oke' ? 'selected' : '' }}>
                                            Tidak Oke
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" id="keterangan_kondisi" name="keterangan_kondisi"
                                        class="form-control"
                                        value="{{ old('keterangan_kondisi', $thawing->keterangan_kondisi) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Suhu Ruangan °C</label>
                                    <input type="number" id="suhu_ruangan" name="suhu_ruangan" class="form-control"
                                        step="any" value="{{ old('suhu_ruangan', $thawing->suhu_ruangan) }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Mulai Thawing Pukul</label>
                                    <input type="time" id="mulai_thawing" name="mulai_thawing" class="form-control"
                                        value="{{ old('mulai_thawing', $thawing->mulai_thawing) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SETELAH PROSES THAWING --}}
                    <div class="card mb-3">
                        <div class="card-header bg-danger text-white">
                            <strong>Setelah Proses Thawing</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Selesai Thawing Pukul</label>
                                    <input type="time" id="selesai_thawing" name="selesai_thawing"
                                        class="form-control"
                                        value="{{ old('selesai_thawing', $thawing->selesai_thawing) }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kondisi Produk</label>
                                    <select id="kondisi_produk_setelah" name="kondisi_produk_setelah"
                                        class="form-control" required>
                                        <option value="">-- Pilih Kondisi --</option>

                                        <option value="Oke"
                                            {{ old('kondisi_produk_setelah', $thawing->kondisi_produk_setelah) == 'Oke' ? 'selected' : '' }}>
                                            Oke
                                        </option>

                                        <option value="Tidak Oke"
                                            {{ old('kondisi_produk_setelah', $thawing->kondisi_produk_setelah) == 'Tidak Oke' ? 'selected' : '' }}>
                                            Tidak Oke
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" id="keterangan_kondisi_setelah"
                                        name="keterangan_kondisi_setelah" class="form-control"
                                        value="{{ old('keterangan_kondisi_setelah', $thawing->keterangan_kondisi_setelah) }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" id="jumlah_setelah" name="jumlah_setelah" class="form-control"
                                        value="{{ old('jumlah_setelah', $thawing->jumlah_setelah) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Suhu Produk (5-10°C)
                                    </label>
                                    <input type="number" id="suhu_produk" name="suhu_produk" class="form-control"
                                        step="any" value="{{ old('suhu_produk', $thawing->suhu_produk) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Catatan</strong>
                        </div>

                        <div class="card-body">
                            <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan bila ada">{{ old('catatan', $thawing->catatan) }}</textarea>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" class="btn btn-primary w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>

                        <a href="{{ route($isAudit ? 'thawing.audit' : 'thawing.index') }}"
                            class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- CSS MODE AUDIT --}}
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

    {{-- SCRIPT KHUSUS AUDIT THAWING --}}
    @if ($isAudit)
        <script>
            (function() {

                function adjustThawingAudit() {

                    const form = document.querySelector('form[action*="thawing"]');

                    if (!form || form.dataset.thawingAuditAdjusted === '1') {
                        return;
                    }

                    form.dataset.thawingAuditAdjusted = '1';

                    // Standar suhu produk Thawing
                    const minimum = 5;
                    const maximum = 10;
                    const standard = 7.5;

                    const input = form.querySelector('[name="suhu_produk"]');

                    // Nilai kosong tidak boleh diisi otomatis
                    if (!input || String(input.value).trim() === '') {
                        return;
                    }

                    const actual = Number(
                        String(input.value).replace(',', '.')
                    );

                    if (!Number.isFinite(actual)) {
                        return;
                    }

                    let changed = false;

                    // Hanya nilai di luar rentang yang disesuaikan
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
                            'Disesuaikan menjadi 7,5°C berdasarkan standar 5–10°C';

                        changed = true;
                    }

                    // Tampilkan informasi jika ada penyesuaian
                    if (changed) {

                        const notice = document.createElement('div');

                        notice.className = 'alert alert-warning mt-3';

                        notice.innerHTML = `
                <strong>Penyesuaian Audit:</strong>
                Suhu Produk yang berada di luar rentang 5–10°C
                telah disesuaikan menjadi 7,5°C.
                Nilai aktual yang sudah sesuai tetap dipertahankan.
            `;

                        const firstCard = form.querySelector('.card');

                        if (firstCard) {
                            firstCard.parentNode.insertBefore(notice, firstCard);
                        } else {
                            form.prepend(notice);
                        }
                    }
                }

                // Menangani kondisi DOM belum selesai dimuat
                if (document.readyState === 'loading') {

                    document.addEventListener(
                        'DOMContentLoaded',
                        adjustThawingAudit
                    );

                } else {

                    adjustThawingAudit();

                }

            })();
        </script>
    @endif
@endsection
