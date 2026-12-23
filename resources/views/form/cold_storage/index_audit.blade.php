@extends('layouts.app')

@section('content')
    <div class="container-fluid py-0">

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h3 class="mb-0">
                        <i class="bi bi-thermometer-half"></i>
                        Data Pemantauan Suhu Produk di Cold Storage
                        <span class="badge audit-badge">MODE AUDIT</span>
                    </h3>
                </div>

                {{-- BREADCRUMB --}}
                <div class="audit-breadcrumb mb-3">
                    <a href="{{ route('cold_storage.index') }}">
                        <i class="bi bi-arrow-left me-1"></i>
                        Data Pemantauan Suhu Produk di Cold Storage
                    </a>
                    <span class="mx-2">/</span>
                    <span class="fw-bold">Data Audit</span>
                </div>

                {{-- INFORMASI AUDIT --}}
                <div class="alert audit-info d-flex align-items-start mb-4" role="alert">
                    <i class="bi bi-shield-check me-3 fs-4"></i>
                    <div>
                        <strong class="d-block mb-1">Halaman Data Audit</strong>
                        <div class="small">
                            Data Pemantauan Suhu Produk di Cold Storage merupakan snapshot
                            atau salinan kondisi data saat pertama kali disimpan. Data ini digunakan
                            untuk pemeriksaan dan audit serta terpisah dari data operasional asli.
                        </div>
                    </div>
                </div>

                <form method="GET" action="{{ route('cold_storage.audit') }}"
                    class="d-flex flex-wrap align-items-center gap-2 mb-3 p-2 border rounded bg-light shadow-sm">

                    <div class="input-group" style="max-width:220px">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-calendar-date text-muted"></i>
                        </span>
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>

                    <div class="input-group" style="max-width:350px">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Cari QC, Warehouse, suhu, catatan...">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter me-1"></i>Filter
                    </button>

                    <a href="{{ route('cold_storage.audit') }}" class="btn btn-secondary mr-1">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>NO.</th>
                                <th>Date | Shift</th>
                                <th>Pukul</th>
                                <th>Cold Storage</th>
                                <th>Catatan</th>
                                <th>QC</th>
                                <th>Warehouse</th>
                                <th>Status Warehouse</th>
                                <th>SPV</th>
                                <th>Status SPV</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $no = ($data->currentPage() - 1) * $data->perPage() + 1;
                            @endphp

                            @forelse ($data as $dep)
                                @php
                                    $suhu_cs = is_string($dep->suhu_cs)
                                        ? json_decode($dep->suhu_cs, true)
                                        : $dep->suhu_cs ?? [];

                                    $suhu_cs = is_array($suhu_cs) ? $suhu_cs : [];
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>

                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }}
                                        | Shift: {{ $dep->shift }}
                                    </td>

                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($dep->pukul)->format('H:i') }}
                                    </td>

                                    <td class="text-center">
                                        @if (count($suhu_cs))
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#auditSuhu{{ $dep->uuid }}">
                                                <i class="bi bi-eye"></i> Lihat Suhu Produk
                                            </button>

                                            <div class="modal fade" id="auditSuhu{{ $dep->uuid }}" tabindex="-1"
                                                aria-hidden="true">

                                                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title">
                                                                Detail Suhu Cold Storage (Audit)
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="table-responsive">
                                                                <table
                                                                    class="table table-bordered table-sm text-center align-middle">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th>No</th>
                                                                            <th>Nama Produk</th>
                                                                            <th>Kode Produksi</th>
                                                                            <th>Suhu Standar</th>
                                                                            <th>1</th>
                                                                            <th>2</th>
                                                                            <th>3</th>
                                                                            <th>4</th>
                                                                            <th>5</th>
                                                                            <th>Rata-rata</th>
                                                                            <th>Keterangan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($suhu_cs as $i => $item)
                                                                            <tr>
                                                                                <td>{{ $i + 1 }}</td>
                                                                                <td>{{ $item['nama_produk'] ?? '-' }}</td>
                                                                                <td>{{ $item['kode_produksi'] ?? '-' }}
                                                                                </td>
                                                                                <td>{{ $item['suhu_standar'] ?? '-' }}</td>
                                                                                <td>{{ $item['cek_1'] ?? '-' }}</td>
                                                                                <td>{{ $item['cek_2'] ?? '-' }}</td>
                                                                                <td>{{ $item['cek_3'] ?? '-' }}</td>
                                                                                <td>{{ $item['cek_4'] ?? '-' }}</td>
                                                                                <td>{{ $item['cek_5'] ?? '-' }}</td>
                                                                                <td>{{ $item['rata_rata'] ?? '-' }}</td>
                                                                                <td>{{ $item['keterangan'] ?? '-' }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary mr-1"
                                                                data-bs-dismiss="modal">
                                                                Tutup
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>{{ $dep->catatan ?: '-' }}</td>

                                    <td class="text-center">
                                        {{ $dep->username ?: '-' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $dep->nama_warehouse ?: '-' }}
                                    </td>

                                    <td class="text-center">
                                        @if ($dep->status_warehouse == 1)
                                            <span class="text-success fw-bold">Diketahui</span>
                                        @else
                                            <span class="text-secondary fw-bold">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $dep->nama_spv ?: '-' }}
                                    </td>

                                    <td class="text-center">
                                        @if ($dep->status_spv == 1)
                                            <span class="text-success fw-bold">Verified</span>
                                        @elseif ($dep->status_spv == 2)
                                            <span class="text-danger fw-bold">Revision</span>
                                            @if ($dep->catatan_spv)
                                                <div class="small text-muted">
                                                    {{ $dep->catatan_spv }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-secondary fw-bold">Created</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        Belum ada data Audit Cold Storage.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $data->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

                <form method="GET" action="{{ route('cold_storage.exportPdfAudit') }}">

                    <div class="d-flex align-items-end gap-2">
                        <div class="col-auto">
                            <label for="date" class="col-form-label fw-semibold">Pilih Tanggal</label>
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
            </div>
        </div>
    </div>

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

        .table td,
        .table th {
            font-size: .85rem;
            white-space: nowrap;
        }
    </style>
    @include('components.global-index-tools')

@endsection
