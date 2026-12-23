@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3 plant-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm plant-card">
            <div class="card-body">

                {{-- Header halaman --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">
                        <i class="bi bi-list-check me-1"></i> Data Plants
                    </h3>

                    <a href="{{ route('plant.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Tambah
                    </a>
                </div>

                {{-- Tabel Plant --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0 plant-table">
                        <thead class="text-center">
                            <tr>
                                <th style="width: 25%;">Tanggal Dibuat</th>
                                <th>Nama Plant</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($plant as $dep)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($dep->created_at)->format('d-m-Y H:i') }}
                                    </td>

                                    <td>{{ $dep->plant }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('plant.edit', $dep->uuid) }}" class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('plant.destroy', $dep->uuid) }}" method="POST"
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
                                        Belum ada data plant.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination jika tersedia --}}
                @if (method_exists($plant, 'links'))
                    <div class="d-flex justify-content-end mt-3">
                        {{ $plant->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Auto-hide alert setelah 3 detik --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.plant-page .alert');

            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    <style>
        /* Container dan card */
        .plant-page .plant-card {
            border: 1px solid #e8eef7;
            border-radius: 10px;
        }

        /* Header tabel biru */
        .plant-page .plant-table thead th {
            background-color: #cfe2ff !important;
            color: #000 !important;
            border-color: #dee2e6 !important;
            font-weight: 600;
            vertical-align: middle;
            padding: 12px;
        }

        /* Isi tabel */
        .plant-page .plant-table tbody td {
            border-color: #dee2e6;
            padding: 10px 12px;
            vertical-align: middle;
        }

        .plant-page .plant-table.table-striped tbody tr:nth-of-type(odd)>* {
            background-color: #f8f9fa;
            color: #212529;
        }

        .plant-page .plant-table tbody tr:hover>* {
            background-color: #e9ecef;
            color: #212529;
        }

        /* Pagination */
        .plant-page .pagination {
            justify-content: end;
            margin-bottom: 0;
        }

        .plant-page .pagination .page-link {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }

        /* Tombol aksi */
        .plant-page .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .plant-page .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .plant-page .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .plant-page .btn-danger:hover {
            background-color: #b02a37;
            border-color: #a52834;
        }
    </style>
    @include('components.global-index-tools')
@endsection
