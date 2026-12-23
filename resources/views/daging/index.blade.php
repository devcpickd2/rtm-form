@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3 daging-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm daging-card">
            <div class="card-body">

                {{-- Header halaman --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">
                        <i class="bi bi-list-check me-1"></i>
                        Data List Daging
                    </h3>

                    <a href="{{ route('daging.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Tambah
                    </a>
                </div>

                {{-- Recycle Bin dan Pencarian --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <a href="{{ route('daging.recyclebin') }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        <i class="bi bi-trash me-1"></i> Recycle Bin
                    </a>

                    <form method="GET" class="d-flex daging-search">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm me-2" placeholder="Search...">

                        <button class="btn btn-primary btn-sm d-flex align-items-center" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                {{-- Tabel Daging --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0 daging-table">
                        <thead class="text-center">
                            <tr>
                                <th>Date</th>
                                <th>Nama Daging</th>
                                <th style="width: 20%;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daging as $dep)
                                <tr>
                                    <td class="text-center align-middle">
                                        {{ \Carbon\Carbon::parse($dep->created_at)->format('d-m-Y') }}
                                    </td>

                                    <td class="text-center align-middle">
                                        {{ $dep->nama_daging }}
                                    </td>

                                    <td class="text-center align-middle">
                                        <a href="{{ route('daging.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('daging.destroy', $dep->uuid) }}" method="POST"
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
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Belum ada data list daging.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Bootstrap 5 --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $daging->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    {{-- Auto-hide alert setelah 3 detik --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.daging-page .alert');

            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    <style>
        /* Card */
        .daging-page .daging-card {
            border: 1px solid #e8eef7;
            border-radius: 10px;
        }

        /* Search */
        .daging-page .daging-search {
            width: 100%;
            max-width: 400px;
        }

        /* Header tabel */
        .daging-page .daging-table thead th {
            background-color: #cfe2ff !important;
            color: #000 !important;
            border-color: #dee2e6 !important;
            font-weight: 600;
            vertical-align: middle;
            padding: 12px;
        }

        /* Isi tabel */
        .daging-page .daging-table tbody td {
            border-color: #dee2e6;
            padding: 10px 12px;
            vertical-align: middle;
        }

        .daging-page .daging-table.table-striped tbody tr:nth-of-type(odd)>* {
            background-color: #f8f9fa;
            color: #212529;
        }

        .daging-page .daging-table tbody tr:hover>* {
            background-color: #e9ecef;
            color: #212529;
        }

        /* Pagination */
        .daging-page .pagination {
            justify-content: end;
            margin-bottom: 0;
        }

        .daging-page .pagination .page-link {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }

        /* Tombol aksi */
        .daging-page .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .daging-page .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .daging-page .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .daging-page .btn-danger:hover {
            background-color: #b02a37;
            border-color: #a52834;
        }

        /* Tampilan mobile */
        @media (max-width: 576px) {
            .daging-page .daging-search {
                max-width: 100%;
            }

            .daging-page h3 {
                font-size: 1.1rem;
            }
        }
    </style>
    @include('components.global-index-tools')
@endsection
