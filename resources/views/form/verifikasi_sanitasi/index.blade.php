@extends('layouts.app')

@section('content')
    @include('form.partials.multiple-verification', ['module' => 'verifikasi_sanitasi'])

    <div class="container-fluid py-0">
        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="bi bi-list-check"></i> Data Verifikasi Sanitasi</h3>
                    @if (in_array($type_user, [0, 2, 4, 8]))
                        <a href="{{ route('verifikasi_sanitasi.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Tambah
                        </a>
                    @endif
                </div>

                {{-- Filter dan Live Search --}}
                <form id="filterForm" method="GET" action="{{ route('verifikasi_sanitasi.index') }}"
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

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const searchInput = document.getElementById('search');
                        const dateInput = document.getElementById('filter_date');
                        const rows = document.querySelectorAll('#tableBody tr');

                        const filterTable = () => {
                            let search = searchInput.value.toLowerCase();
                            let date = dateInput.value;

                            rows.forEach(row => {
                                let rowText = row.innerText.toLowerCase();
                                let dateText = row.cells[1]?.innerText || "";

                                let matchSearch = !search || rowText.includes(search);
                                let matchDate = !date || dateText.includes(date);

                                row.style.display = (matchSearch && matchDate) ? "" : "none";
                            });
                        };

                        searchInput.addEventListener('input', filterTable);
                        dateInput.addEventListener('change', filterTable);
                    });
                </script>

                {{-- Tambahkan table-responsive agar tabel tidak keluar border --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>NO.</th>
                                <th>Date | Shift</th>
                                <th>Pukul</th>
                                <th>Area</th>
                                <th>Mesin</th>
                                <th>Cleaning Agents</th>
                                <th>Keterangan</th>
                                <th>Catatan</th>
                                <th>Produksi</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @php
                                $no = ($data->currentPage() - 1) * $data->perPage() + 1;

                            @endphp
                            @forelse ($data as $dep)
                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td>{{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }} | Shift:
                                        {{ $dep->shift }}</td>
                                    <td>{{ \Carbon\Carbon::parse($dep->pukul)->format('H:i') }}</td>
                                    <td>{{ $dep->area }}</td>
                                    <td>{{ $dep->mesin }}</td>
                                    <td>{{ $dep->cleaning_agents }}</td>
                                    <td>{{ $dep->keterangan ?: '-' }}</td>
                                    <td>{{ $dep->catatan ?: '-' }}</td>
                                    <td class="text-center align-middle">
                                    <td class="text-center align-middle">{{ $dep->nama_produksi ?? '-' }}</td>

                                    <td class="text-center align-middle">
                                        @if ((string) $dep->status_produksi !== '1')
                                            <span class="fw-bold text-success">Created</span>
                                        @elseif ((string) $dep->status_spv === '1')
                                            <span class="fw-bold text-success">Verified</span>
                                        @elseif ((string) $dep->status_spv === '2')
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#revisionModal{{ $dep->uuid }}"
                                                class="badge bg-danger text-white text-decoration-none px-3 py-2">Revision</a>
                                            <div class="modal fade" id="revisionModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-labelledby="revisionModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title"
                                                                id="revisionModalLabel{{ $dep->uuid }}">Detail Revisi
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <p class="mb-1"><strong>Status:</strong> Revision</p>
                                                            <p class="mb-0"><strong>Catatan:</strong>
                                                                {{ $dep->catatan_spv ?? '-' }}</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="fw-bold text-success">Approved</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (auth()->check() &&
                                                in_array((int) auth()->user()->type_user, [0, 3]) &&
                                                (string) $dep->status_produksi !== '1' &&
                                                !(bool) $dep->is_audit)
                                            <form action="{{ route('verifikasi_sanitasi.setujui', $dep->uuid) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm me-1"
                                                    onclick="return confirm('Setujui data ini?')">
                                                    <i class="bi bi-check-circle me-1"></i> Setujui
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('verifikasi_sanitasi.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        @if (auth()->check() &&
                                                in_array((int) auth()->user()->type_user, [0, 2, 8]) &&
                                                (string) $dep->status_produksi === '1' &&
                                                (string) $dep->status_spv !== '1' &&
                                                !(bool) $dep->is_audit)
                                            <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm"
                                                data-bs-toggle="modal" data-bs-target="#verifyModal{{ $dep->uuid }}">
                                                <i class="bi bi-shield-check me-1"></i> Verifikasi
                                            </button>
                                        @endif
                                        <div class="modal fade" id="verifyModal{{ $dep->uuid }}" tabindex="-1"
                                            aria-labelledby="verifyModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <form
                                                    action="{{ route('verifikasi_sanitasi.verification.update', $dep->uuid) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title"
                                                                id="verifyModalLabel{{ $dep->uuid }}">Verifikasi
                                                                Sanitasi</h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <label class="form-label"
                                                                for="status_spv_{{ $dep->uuid }}">Status
                                                                Verifikasi</label>
                                                            <select class="form-select" name="status_spv"
                                                                id="status_spv_{{ $dep->uuid }}" required>
                                                                <option value="1"
                                                                    {{ $dep->status_spv == 1 ? 'selected' : '' }}>Verified
                                                                </option>
                                                                <option value="2"
                                                                    {{ $dep->status_spv == 2 ? 'selected' : '' }}>Revision
                                                                </option>
                                                            </select>
                                                            <label class="form-label mt-3"
                                                                for="catatan_spv_{{ $dep->uuid }}">Catatan
                                                                Revisi</label>
                                                            <textarea class="form-control" name="catatan_spv" id="catatan_spv_{{ $dep->uuid }}" rows="3">{{ $dep->catatan_spv }}</textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan
                                                                Verifikasi</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <form action="{{ route('verifikasi_sanitasi.destroy', $dep->uuid) }}"
                                            method="POST" class="d-inline">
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
                                    <td colspan="11" class="text-center">Belum ada data verifikasi sanitasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $data->withQueryString()->links('pagination::bootstrap-5') }}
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
            }
        }, 3000);
    </script>

    {{-- CSS tambahan agar tabel lebih rapi --}}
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

        /* Header tabel merah */
        .table thead {
            background-color: #dc3545 !important;
            /* merah gelap */
            color: #fff;
        }

        /* Baris tabel stripe merah muda */
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8d7da;
            /* merah muda terang */
        }

        .table-striped tbody tr:nth-of-type(even) {
            background-color: #f5c2c7;
            /* merah muda agak gelap */
        }

        /* Hover baris merah gelap */
        .table tbody tr:hover {
            background-color: #e4606d !important;
            color: #fff;
        }

        /* Border tabel merah */
        .table-bordered th,
        .table-bordered td {
            border-color: #dc3545;
        }

        /* Tombol aksi tetap jelas */
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #b02a37;
            border-color: #a52834;
        }
    </style>
    @include('components.global-index-tools')
@endsection
