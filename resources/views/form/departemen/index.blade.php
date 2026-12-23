@extends('layouts.app')

@section('title', 'Data Departemen')
@section('page-title', 'DATA DEPARTEMEN')

@section('content')
    <div class="container-fluid py-3 departemen-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Card Data Departemen --}}
        <div class="card shadow-sm departemen-card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-building me-1"></i>
                        Data Departemen
                    </h4>

                    <a href="{{ route('departemen.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah
                    </a>
                </div>

                {{-- Tabel Departemen --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">
                        <thead class="departemen-table-header">
                            <tr>
                                <th scope="col" style="width: 25%;">Tanggal Dibuat</th>
                                <th scope="col">Nama Departemen</th>
                                <th scope="col" class="text-center" style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($departemens as $dep)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($dep->created_at)->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        {{ $dep->nama }}
                                    </td>

                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('departemen.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1" title="Edit Departemen">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('departemen.destroy', $dep->uuid) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus departemen ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Departemen">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-5">
                                        Belum ada data departemen.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* ========================================
           DEPARTEMEN - CARD
        ======================================== */

        .departemen-page .departemen-card {
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            background: #fff;
        }

        .departemen-page .departemen-card .card-body {
            padding: 1.25rem;
        }

        /* ========================================
           TABLE
        ======================================== */

        .departemen-page .table {
            margin-bottom: 0;
            font-size: .85rem;
            color: #212529;
        }

        .departemen-page .table th,
        .departemen-page .table td {
            vertical-align: middle;
            border-color: #dee2e6;
            padding: .65rem .75rem;
        }

        .departemen-page .table thead th {
            background-color: #cfe2ff;
            color: #000;
            font-weight: 600;
            border-color: #dee2e6;
            white-space: nowrap;
            padding: .75rem;
        }

        .departemen-page .table-striped tbody tr:nth-of-type(odd)>* {
            background-color: #f8f9fa;
        }

        .departemen-page .table-hover tbody tr:hover>* {
            background-color: #e9ecef;
        }

        /* ========================================
           BUTTON
        ======================================== */

        .departemen-page .btn-sm {
            min-width: 30px;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 576px) {
            .departemen-page .departemen-card .card-body {
                padding: .75rem;
            }
        }
    </style>
    @include('components.global-index-tools')
@endsection
