@extends('layouts.app')

@section('title', 'Daftar User')
@section('page-title', 'DAFTAR USER')

@section('content')
    <div class="container-fluid py-3 user-page">

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm user-table-card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-people me-1"></i> Daftar User
                    </h4>
                </div>

                {{-- Search --}}
                <form method="GET" action="{{ route('user.index') }}"
                    class="mb-3 d-flex justify-content-end flex-wrap gap-2">

                    <input type="text" name="search" class="form-control user-search-input" placeholder="Cari user..."
                        value="{{ request('search') }}">

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </form>

                {{-- Table User --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">
                        <thead class="user-table-header">
                            <tr>
                                <th class="text-center" style="width: 60px;">No.</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Plant</th>
                                <th>Department</th>
                                <th>Type</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td class="text-center">
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->username }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ $user->plantRelasi->plant ?? '-' }}</td>

                                    <td>{{ $user->departmentRelasi->nama ?? '-' }}</td>

                                    <td>
                                        @switch($user->type_user)
                                            @case(0)
                                                Admin
                                            @break

                                            @case(1)
                                                Manager
                                            @break

                                            @case(2)
                                                Supervisor
                                            @break

                                            @case(3)
                                                Foreman/Forelady Produksi
                                            @break

                                            @case(8)
                                                Foreman/Forelady QC
                                            @break

                                            @case(4)
                                                Inspector
                                            @break

                                            @case(5)
                                                Engineer
                                            @break

                                            @case(6)
                                                Warehouse
                                            @break

                                            @case(7)
                                                Lab
                                            @break

                                            @default
                                                -
                                        @endswitch
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            Belum ada data user.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>

        {{-- Auto-hide alert setelah 3 detik --}}
        <script>
            setTimeout(() => {
                const alert = document.querySelector('.alert');

                if (alert) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');

                    setTimeout(() => alert.remove(), 300);
                }
            }, 3000);
        </script>

        <style>
            /* ========================================
               USER INDEX - CARD
            ======================================== */

            .user-page .user-table-card {
                border: 1px solid #dee2e6;
                border-radius: .375rem;
                background: #fff;
            }

            .user-page .user-table-card .card-body {
                padding: 1.25rem;
            }

            /* ========================================
               SEARCH
            ======================================== */

            .user-page .user-search-input {
                width: 250px;
                max-width: 100%;
                font-size: .875rem;
            }

            /* ========================================
               TABLE
            ======================================== */

            .user-page .table {
                margin-bottom: 0;
                font-size: .85rem;
                color: #212529;
            }

            .user-page .table th,
            .user-page .table td {
                vertical-align: middle;
                border-color: #dee2e6;
                padding: .65rem .75rem;
            }

            .user-page .table thead th {
                background-color: #cfe2ff;
                color: #000;
                font-weight: 600;
                border-color: #dee2e6;
                white-space: nowrap;
                padding: .75rem;
            }

            .user-page .table-striped tbody tr:nth-of-type(odd)>* {
                background-color: #f8f9fa;
            }

            .user-page .table-hover tbody tr:hover>* {
                background-color: #e9ecef;
            }

            /* ========================================
               PAGINATION
            ======================================== */

            .user-page .pagination {
                justify-content: end;
                margin-bottom: 0;
            }

            .user-page .pagination .page-link {
                font-size: .875rem;
                padding: .25rem .5rem;
            }

            /* ========================================
               RESPONSIVE
            ======================================== */

            @media (max-width: 576px) {
                .user-page .user-table-card .card-body {
                    padding: .75rem;
                }

                .user-page .user-search-input {
                    width: 100%;
                }
            }
        </style>
    @endsection
