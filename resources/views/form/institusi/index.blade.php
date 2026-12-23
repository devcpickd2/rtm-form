@extends('layouts.app')

@php
    $user = auth()->user();
    $type_user = $user ? (int) $user->type_user : null;
@endphp

@section('content')
    @include('form.partials.multiple-verification', ['module' => 'institusi'])
    <div class="container-fluid py-0">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Alert error --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>
                        <i class="bi bi-list-check"></i>
                        Data Verifikasi Produk Institusi
                    </h3>

                    <div class="d-flex align-items-center gap-2">
                        @if (in_array($type_user, [0, 2, 4, 8]))
                            <a href="{{ route('institusi.create') }}" class="btn btn-success mr-1">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </a>
                        @endif

                        @if (in_array($type_user, [0, 2, 8]))
                            <a href="{{ route('institusi.audit') }}" class="btn btn-audit m-1">
                                <i class="bi bi-clipboard-check"></i> Data Audit
                            </a>

                            <a href="{{ route('institusi.recyclebin') }}" class="btn btn-secondary mr-1">
                                <i class="bi bi-trash"></i> Recycle Bin
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Filter --}}
                <form id="filterForm" method="GET" action="{{ route('institusi.index') }}"
                    class="d-flex flex-wrap align-items-center gap-2 mb-3 p-2 border rounded bg-light shadow-sm">

                    <div class="input-group" style="max-width: 220px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-calendar-date text-muted"></i>
                        </span>
                        <input type="date" name="date" id="filter_date" class="form-control border-start-0"
                            value="{{ request('date') }}" placeholder="Tanggal Produksi">
                    </div>

                    <div class="input-group flex-grow-1" style="max-width: 350px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" id="search" class="form-control border-start-0"
                            value="{{ request('search') }}" placeholder="Search...">
                    </div>
                </form>

                {{-- Live Search --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const searchInput = document.getElementById('search');
                        const dateInput = document.getElementById('filter_date');

                        const filterTable = () => {
                            const search = searchInput.value.toLowerCase();
                            const date = dateInput.value;
                            const rows = document.querySelectorAll('#tableBody tr');

                            rows.forEach(row => {
                                const rowText = row.innerText.toLowerCase();
                                const dateText = row.cells[1]?.innerText || '';

                                const matchSearch = !search || rowText.includes(search);
                                const matchDate = !date || dateText.includes(date);

                                row.style.display = (matchSearch && matchDate) ? '' : 'none';
                            });
                        };

                        searchInput.addEventListener('input', filterTable);
                        dateInput.addEventListener('change', filterTable);
                    });
                </script>

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th rowspan="2">NO.</th>
                                <th rowspan="2">Date | Shift</th>
                                <th rowspan="2">Jenis Produk</th>
                                <th rowspan="2">Kode Produksi</th>
                                <th colspan="2">Proses Thawing</th>
                                <th colspan="2">Suhu Produk (°C)</th>
                                <th rowspan="2">Sensori</th>
                                <th rowspan="2">Keterangan</th>
                                <th rowspan="2">QC</th>
                                <th rowspan="2">Produksi</th>
                                <th rowspan="2">Status</th>
                                <th rowspan="2">Action</th>
                            </tr>
                            <tr>
                                <th>Waktu Proses</th>
                                <th>Lokasi</th>
                                <th>Sebelum</th>
                                <th>Sesudah</th>
                            </tr>
                        </thead>

                        <tbody id="tableBody">
                            @php
                                $no = ($data->currentPage() - 1) * $data->perPage() + 1;
                            @endphp

                            @forelse ($data as $dep)
                                @php
                                    $isAudit = (bool) ($dep->is_audit ?? false);
                                    $statusProduksi = (string) ($dep->status_produksi ?? '0');
                                    $statusSpv = (string) ($dep->status_spv ?? '0');

                                    $sudahDisetujuiProduksi = $statusProduksi === '1';
                                    $sudahVerified = $statusSpv === '1';
                                    $statusRevision = $statusSpv === '2';
                                @endphp

                                <tr>
                                    <td class="text-center align-middle">
                                        {{ $no++ }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }}
                                        | Shift: {{ $dep->shift }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->jenis_produk }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->kode_produksi }}
                                    </td>

                                    <td class="text-center align-middle">
                                        @if ($dep->waktu_proses_mulai && $dep->waktu_proses_selesai)
                                            {{ \Carbon\Carbon::parse($dep->waktu_proses_mulai)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($dep->waktu_proses_selesai)->format('H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->lokasi ?: '-' }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->suhu_sebelum }}°C
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->suhu_sesudah }}°C
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->sensori ?: '-' }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->keterangan ?: '-' }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->username ?: '-' }}
                                    </td>

                                    {{-- Nama akun Produksi --}}
                                    <td class="text-center align-middle">
                                        {{ $dep->nama_produksi ?: '-' }}
                                    </td>

                                    {{-- Status Approval --}}
                                    <td class="text-center align-middle">

                                        @if (!$sudahDisetujuiProduksi)
                                            <span class="fw-bold text-success">Created</span>
                                        @elseif ($sudahVerified)
                                            <span class="fw-bold text-success">Verified</span>
                                        @elseif ($statusRevision)
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#revisionModal{{ $dep->uuid }}"
                                                class="fw-bold text-danger text-decoration-none">
                                                Revision
                                            </a>

                                            {{-- Modal catatan revisi --}}
                                            <div class="modal fade" id="revisionModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-labelledby="revisionModalLabel{{ $dep->uuid }}" aria-hidden="true">

                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title"
                                                                id="revisionModalLabel{{ $dep->uuid }}">
                                                                Detail Revisi
                                                            </h5>

                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal" aria-label="Close">
                                                            </button>
                                                        </div>

                                                        <div class="modal-body text-start">
                                                            <p class="mb-2">
                                                                <strong>Status:</strong> Revision
                                                            </p>

                                                            <p class="mb-0">
                                                                <strong>Catatan:</strong>
                                                                {{ $dep->catatan_spv ?: '-' }}
                                                            </p>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                data-bs-dismiss="modal">
                                                                Tutup
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="fw-bold text-success">Approved</span>
                                        @endif

                                    </td>

                                    {{-- Action --}}
                                    <td class="text-center align-middle">

                                        {{-- Update --}}
                                        @if (auth()->check() && in_array((int) auth()->user()->type_user, [0, 2, 8, 4], true))
<a href="{{ route('institusi.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Update
                                        </a>
@endif

                                        {{-- Tombol Setujui Produksi --}}
                                        @if (in_array($type_user, [0, 3]) && !$sudahDisetujuiProduksi && !$isAudit)
                                            <form action="{{ route('institusi.setujui', $dep->uuid) }}" method="POST"
                                                class="d-inline">
                                                @csrf

                                                <button type="submit" class="btn btn-success btn-sm"
                                                    onclick="return confirm('Yakin ingin menyetujui data ini?')">
                                                    <i class="bi bi-check-circle"></i> Setujui
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol Verifikasi SPV --}}
                                        @if (in_array($type_user, [0, 2, 8]) && $sudahDisetujuiProduksi && !$sudahVerified && !$isAudit)
                                            <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm"
                                                data-bs-toggle="modal" data-bs-target="#verifyModal{{ $dep->uuid }}">
                                                <i class="bi bi-shield-check me-1"></i>
                                                Verifikasi
                                            </button>
                                        @endif

                                        {{-- Hapus --}}
                                        @if (in_array($type_user, [0, 2, 8]) && !$isAudit)
                                            <form action="{{ route('institusi.destroy', $dep->uuid) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Modal Verifikasi SPV --}}
                                        @if (in_array($type_user, [0, 2, 8]) && $sudahDisetujuiProduksi && !$sudahVerified && !$isAudit)
                                            <div class="modal fade" id="verifyModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-labelledby="verifyModalLabel{{ $dep->uuid }}" aria-hidden="true">

                                                <div class="modal-dialog modal-dialog-centered modal-md">
                                                    <form
                                                        action="{{ route('institusi.verification.update', $dep->uuid) }}"
                                                        method="POST">

                                                        @csrf
                                                        @method('PUT')

                                                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden text-white"
                                                            style="background: linear-gradient(145deg, #7a1f12, #9E3419);">

                                                            <div class="modal-header border-bottom border-light-subtle p-4"
                                                                style="border-bottom-width: 3px !important;">

                                                                <h5 class="modal-title fw-bolder fs-3 text-uppercase"
                                                                    id="verifyModalLabel{{ $dep->uuid }}"
                                                                    style="color: #00ffc4;">
                                                                    <i class="bi bi-gear-fill me-2"></i>
                                                                    VERIFICATION
                                                                </h5>

                                                                <button type="button"
                                                                    class="btn-close btn-close-white shadow-none"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                </button>
                                                            </div>

                                                            <div class="modal-body p-5">

                                                                <p class="text-light mb-4 fs-6">
                                                                    Pastikan data yang akan diverifikasi sudah diperiksa
                                                                    dengan teliti terlebih dahulu.
                                                                </p>

                                                                <div class="row g-4">

                                                                    <div class="col-md-12">
                                                                        <label for="status_spv_{{ $dep->uuid }}"
                                                                            class="form-label fw-bold mb-2 text-center d-block"
                                                                            style="color: #FFE5DE; font-size: 0.95rem;">
                                                                            Pilih Status Verifikasi
                                                                        </label>

                                                                        <select name="status_spv"
                                                                            id="status_spv_{{ $dep->uuid }}"
                                                                            class="form-select form-select-lg fw-bold text-center mx-auto"
                                                                            style="
                                                                                background: linear-gradient(135deg, #fff1f0, #ffe5de);
                                                                                border: 2px solid #dc3545;
                                                                                border-radius: 12px;
                                                                                color: #dc3545;
                                                                                height: 55px;
                                                                                font-size: 1.1rem;
                                                                                box-shadow: 0 6px 12px rgba(0,0,0,0.1);
                                                                                width: 85%;
                                                                            "
                                                                            required>

                                                                            <option value="1"
                                                                                style="color: #198754; font-weight: 600;">
                                                                                Verified (Disetujui)
                                                                            </option>

                                                                            <option value="2"
                                                                                style="color: #dc3545; font-weight: 600;">
                                                                                Revision (Perlu Perbaikan)
                                                                            </option>

                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-12 mt-3">
                                                                        <label for="catatan_spv_{{ $dep->uuid }}"
                                                                            class="form-label fw-bold text-light mb-2">
                                                                            Catatan Tambahan (Opsional)
                                                                        </label>

                                                                        <textarea name="catatan_spv" id="catatan_spv_{{ $dep->uuid }}" rows="4"
                                                                            class="form-control text-dark border-0 shadow-none" placeholder="Masukkan catatan, misalnya alasan revisi..."
                                                                            style="background-color: #FFE5DE; height: 120px;">{{ $dep->catatan_spv }}</textarea>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="modal-footer justify-content-end p-4 border-top"
                                                                style="background-color: #9E3419; border-color: #00ffc4 !important;">

                                                                <button type="button"
                                                                    class="btn btn-outline-light fw-bold rounded-pill px-4 me-2"
                                                                    data-bs-dismiss="modal">
                                                                    Batal
                                                                </button>

                                                                <button type="submit"
                                                                    class="btn fw-bolder rounded-pill px-5"
                                                                    style="background-color: #E39581; color: #2c3e50;">
                                                                    <i class="bi bi-save-fill me-1"></i>
                                                                    SUBMIT
                                                                </button>

                                                            </div>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif

                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="14" class="text-center align-middle">
                                        Belum ada data institusi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $data->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

                {{-- Export PDF --}}
                @if (in_array($type_user, [0, 2, 8]))
                    <form method="GET" action="{{ session('is_auditor') ? route('institusi.exportPdfAudit') : route('institusi.exportPdf') }}">
                        <div class="d-flex align-items-end gap-2">

                            <div class="col-auto">
                                <label for="date" class="col-form-label fw-semibold">
                                    Pilih Tanggal
                                </label>
                            </div>

                            <div class="col-auto">
                                <input type="date" id="date" name="date" class="form-control form-control-sm"
                                    value="{{ request('date') }}" required>
                            </div>

                            <div class="col-auto">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                                </button>
                            </div>

                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>

    {{-- Auto-hide alert --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');

            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    {{-- CSS --}}
    <style>
        .table td,
        .table th {
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .text-danger {
            font-weight: bold;
        }

        .text-muted.fst-italic {
            color: #6c757d !important;
            font-style: italic !important;
        }

        .container {
            padding-left: 2px !important;
            padding-right: 2px !important;
        }

        .btn-audit {
            background-color: #7c3aed;
            color: #fff;
            border-color: #7c3aed;
        }

        .btn-audit:hover {
            background-color: #6d28d9;
            color: #fff;
            border-color: #6d28d9;
        }
    </style>
    @include('components.global-index-tools')
@endsection
