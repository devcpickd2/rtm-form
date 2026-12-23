@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3 produk-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm produk-card">
            <div class="card-body">

                {{-- Header halaman --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">
                        <i class="bi bi-list-check me-1"></i>
                        Data List Produk Ready Meal
                    </h3>

                    <a href="{{ route('produk.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Tambah
                    </a>
                </div>

                {{-- Recycle Bin dan Pencarian --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <a href="{{ route('produk.recyclebin') }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        <i class="bi bi-trash me-1"></i> Recycle Bin
                    </a>

                    <form method="GET" class="d-flex produk-search">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm me-2" placeholder="Search...">

                        <button class="btn btn-primary btn-sm d-flex align-items-center" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                {{-- Tabel Produk --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0 produk-table">
                        <thead class="text-center">
                            <tr>
                                <th style="width: 20%;">Date</th>
                                <th>Nama Produk</th>
                                <th style="width: 20%;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produk as $dep)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($dep->created_at)->format('d-m-Y H:i') }}
                                    </td>

                                    <td>{{ $dep->nama_produk }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('produk.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('produk.destroy', $dep->uuid) }}" method="POST"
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
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Bootstrap 5 --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $produk->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    {{-- Auto-hide alert setelah 3 detik --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.produk-page .alert');

            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    <style>
        /* Card */
        .produk-page .produk-card {
            border: 1px solid #e8eef7;
            border-radius: 10px;
        }

        /* Search */
        .produk-page .produk-search {
            width: 100%;
            max-width: 400px;
        }

        /* Header tabel */
        .produk-page .produk-table thead th {
            background-color: #cfe2ff !important;
            color: #000 !important;
            border-color: #dee2e6 !important;
            font-weight: 600;
            vertical-align: middle;
            padding: 12px;
        }

        /* Isi tabel */
        .produk-page .produk-table tbody td {
            border-color: #dee2e6;
            padding: 10px 12px;
            vertical-align: middle;
        }

        .produk-page .produk-table.table-striped tbody tr:nth-of-type(odd)>* {
            background-color: #f8f9fa;
            color: #212529;
        }

        .produk-page .produk-table tbody tr:hover>* {
            background-color: #e9ecef;
            color: #212529;
        }

        /* Pagination */
        .produk-page .pagination {
            justify-content: end;
            margin-bottom: 0;
        }

        .produk-page .pagination .page-link {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }

        /* Tombol aksi */
        .produk-page .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .produk-page .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .produk-page .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .produk-page .btn-danger:hover {
            background-color: #b02a37;
            border-color: #a52834;
        }

        /* Tampilan mobile */
        @media (max-width: 576px) {
            .produk-page .produk-search {
                max-width: 100%;
            }

            .produk-page h3 {
                font-size: 1.1rem;
            }
        }
    </style>
    @include('components.global-index-tools')
@endsection
