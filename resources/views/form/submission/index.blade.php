@extends('layouts.app')

@section('content')
    @include('form.partials.multiple-verification', ['module' => 'submission'])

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
                    <h3><i class="bi bi-list-check"></i> Data Laboratory Sample Submission Report</h3>
                    @if (in_array($type_user, [0, 2, 4, 8]))
                        <a href="{{ route('submission.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Tambah
                        </a>
                    @endif
                </div>

                {{-- Filter dan Live Search --}}
                <form id="filterForm" method="GET" action="{{ route('submission.index') }}"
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
                                <th>Date</th>
                                <th>Plant</th>
                                <th>Sample Type</th>
                                <th>Sample Storage</th>
                                <th>Test Microbiologi</th>
                                <th>Test Chemical</th>
                                <th>List Sample</th>
                                <th>SPV</th>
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
                                    <td>{{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }}</td>
                                    <td>{{ $dep->plant }}</td>
                                    <td>{{ $dep->sample_type }}</td>
                                    <td>
                                        @php
                                            // decode json sample_storage jadi array
                                            $namaStorage = is_array($dep->sample_storage)
                                                ? $dep->sample_storage
                                                : json_decode($dep->sample_storage, true);
                                            if (!$namaStorage) {
                                                $namaStorage = [];
                                            }
                                        @endphp

                                        {{-- tampilkan sebagai list koma --}}
                                        {{ implode(', ', $namaStorage) }}
                                    </td>
                                    <td>
                                        @php
                                            // decode json lab_request_micro jadi array
                                            $testMicro = is_array($dep->lab_request_micro)
                                                ? $dep->lab_request_micro
                                                : json_decode($dep->lab_request_micro, true);
                                            if (!$testMicro) {
                                                $testMicro = [];
                                            }
                                        @endphp

                                        {{-- tampilkan sebagai list koma --}}
                                        {{ implode(', ', $testMicro) }}
                                    </td>
                                    <td>
                                        @php
                                            // decode json lab_request_chemical jadi array
                                            $testChemical = is_array($dep->lab_request_chemical)
                                                ? $dep->lab_request_chemical
                                                : json_decode($dep->lab_request_chemical, true);
                                            if (!$testChemical) {
                                                $testChemical = [];
                                            }
                                        @endphp

                                        {{-- tampilkan sebagai list koma --}}
                                        {{ implode(', ', $testChemical) }}
                                    </td>
                                    <td class="text-center">
                                        @php
                                            // Ambil report dari submission
                                            $report = is_string($dep->report)
                                                ? json_decode($dep->report, true)
                                                : $dep->report ?? [];
                                            if (!$report) {
                                                $report = [];
                                            }
                                        @endphp

                                        @if (!empty($report))
                                            <a href="#" data-bs-toggle="modal"
                                                data-bs-target="#sampleModal{{ $dep->uuid }}"
                                                style="font-weight: bold; text-decoration: underline;">
                                                Lihat Sample
                                            </a>

                                            <div class="modal fade" id="sampleModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning text-white">
                                                            <h5 class="modal-title">Detail Sample Submission</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-0">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered table-sm mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th>No</th>
                                                                            <th>Description</th>
                                                                            <th>Production Code</th>
                                                                            <th>Best Before</th>
                                                                            <th>Quantity (gr)</th>
                                                                            <th>Remark</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($report as $index => $item)
                                                                            <tr>
                                                                                <td>{{ $index + 1 }}</td>
                                                                                <td>{{ $item['nama_produk'] ?? '-' }}</td>
                                                                                <td>{{ $item['kode_produksi'] ?? '-' }}
                                                                                </td>
                                                                                <td>{{ $item['best_before'] ?? '-' }}</td>
                                                                                <td>{{ $item['quantity'] ?? '-' }}</td>
                                                                                <td>{{ $item['remark'] ?? '-' }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ($dep->status_spv == 0)
                                            <span class="fw-bold text-secondary">Created</span>
                                        @elseif ($dep->status_spv == 1)
                                            <span class="fw-bold text-success">Verified</span>
                                        @elseif ($dep->status_spv == 2)
                                            <!-- Link buka modal -->
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#revisionModal{{ $dep->uuid }}"
                                                class="text-danger fw-bold text-decoration-none"
                                                style="cursor: pointer;">Revision</a>

                                            <!-- Modal -->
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
                                                        <div class="modal-body">
                                                            <ul class="list-unstyled mb-0">
                                                                <li><strong>Status:</strong> Revision</li>
                                                                <li><strong>Catatan:</strong>
                                                                    {{ $dep->catatan_spv ?? '-' }}</li>
                                                            </ul>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>


                                    <td class="text-center">
                                        <a href="{{ route('submission.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('submission.destroy', $dep->uuid) }}" method="POST"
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
                                    <td colspan="10" class="text-center">Belum ada data sample bulanan.</td>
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
    </style>
    @include('components.global-index-tools')
@endsection
