@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3 produksi-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h3 class="mb-0">
                        <i class="bi bi-list-check"></i> Data Karyawan Produksi Ready Meal
                    </h3>

                    <a href="{{ route('produksi.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Tambah
                    </a>
                </div>

                {{-- Filter dan Recycle Bin --}}
                <div class="d-flex justify-content-between align-items-stretch mb-3 flex-wrap gap-2">

                    <a href="{{ route('produksi.recyclebin') }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        <i class="bi bi-trash me-1"></i> Recycle Bin
                    </a>

                    <form method="GET" class="produksi-search d-flex">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm me-2" placeholder="Search...">

                        <button class="btn btn-primary btn-sm d-flex align-items-center" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0 produksi-table">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 5%;">No</th>
                                <th style="width: 20%;">Date</th>
                                <th>Nama Karyawan</th>
                                <th>Area</th>
                                <th style="width: 20%;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $no = ($produksi->currentPage() - 1) * $produksi->perPage() + 1;
                            @endphp

                            @forelse ($produksi as $dep)
                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($dep->created_at)->format('d-m-Y H:i') }}
                                    </td>
                                    <td>{{ $dep->nama_karyawan }}</td>
                                    <td class="text-center">{{ $dep->area }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('produksi.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('produksi.destroy', $dep->uuid) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3">
                                        Belum ada data produksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $produksi->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    {{-- Auto-hide alert setelah 3 detik --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.produksi-page .alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    <style>
        .produksi-page .produksi-search {
            width: 100%;
            max-width: 400px;
        }

        .produksi-page .produksi-table {
            border-color: #dee2e6;
        }

        .produksi-page .produksi-table thead th {
            background-color: #cfe2ff;
            color: #000;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            border-color: #dee2e6;
            white-space: nowrap;
        }

        .produksi-page .produksi-table tbody td {
            vertical-align: middle;
            border-color: #dee2e6;
            color: #212529;
        }

        .produksi-page .produksi-table tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        .produksi-page .produksi-table tbody tr:hover {
            background-color: #e9ecef;
        }

        .produksi-page .pagination {
            justify-content: end;
            margin-bottom: 0;
        }

        .produksi-page .pagination .page-link {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }

        .produksi-page .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .produksi-page .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .produksi-page .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .produksi-page .btn-danger:hover {
            background-color: #b02a37;
            border-color: #a52834;
        }

        @media (max-width: 576px) {
            .produksi-page .produksi-search {
                max-width: 100%;
            }

            .produksi-page .produksi-search input {
                min-width: 0;
            }

            .produksi-page h3 {
                font-size: 1.2rem;
            }
        }
    </style>
    @include('components.global-index-tools')
@endsection
