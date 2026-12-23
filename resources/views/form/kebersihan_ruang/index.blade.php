@extends('layouts.app')
@php
    $user = auth()->user();

    if (!$user) {
        header('Location: ' . route('login'));
        exit();
    }

    $type_user = $user->type_user;
@endphp
@section('content')
    @include('form.partials.multiple-verification', ['module' => 'kebersihan_ruang'])

    <div class="container-fluid py-0">
        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ trim(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Alert error (validasi) --}}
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="bi bi-list-check"></i> Data Kebersihan Ruang, Mesin dan Peralatan Produksi</h3>
                    <div class="d-flex align-items-center gap-2">
                        @if (in_array($type_user, [0, 2, 4, 8]))
                            <a href="{{ route('kebersihan_ruang.create') }}" class="btn btn-success mr-1">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </a>
                        @endif
                        @if (in_array($type_user, [0, 2, 8]))
                            <a href="{{ route('kebersihan_ruang.audit') }}" class="btn btn-audit m-1">
                                <i class="bi bi-clipboard-check"></i> Data Audit
                            </a>

                            <a href="{{ route('kebersihan_ruang.recyclebin') }}" class="btn btn-secondary mr-1">
                                <i class="bi bi-trash"></i> Recycle Bin
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Filter dan Live Search --}}
                <form id="filterForm" method="GET" action="{{ route('kebersihan_ruang.index') }}"
                    class="d-flex flex-wrap align-items-center gap-2 mb-3 p-2 border rounded bg-light shadow-sm">
                    {{-- Filter Tanggal --}}
                    <div class="input-group" style="max-width: 220px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-calendar-date text-muted"></i>
                        </span>
                        <input type="date" name="date" id="filter_date" class="form-control border-start-0"
                            value="{{ request('date') }}">
                    </div>
                    {{-- Tombol Filter --}}
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>
                    {{-- Tombol Reset --}}
                    @if (request('date'))
                        <a href="{{ route('kebersihan_ruang.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    @endif
                </form>

                {{-- Tambahkan table-responsive agar tabel tidak keluar border --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>NO.</th>
                                <th>Date | Shift</th>
                                <th>Rice - Boiling</th>
                                <th>Noodle</th>
                                <th>Chillroom</th>
                                <th>CS 1</th>
                                <th>CS 2</th>
                                <th>Seasoning</th>
                                <th>Prep Room</th>
                                <th>Cooking</th>
                                <th>Filling</th>
                                <th>Topping</th>
                                <th>Packing</th>
                                <th>IQF</th>
                                <th>CS FG</th>
                                <th>DryStore</th>
                                <th>QC</th>
                                <th>Produksi</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @php
                                $no = ($data->currentPage() - 1) * $data->perPage() + 1;

                                // helper buat cek jam
                                function checkIcon($arr)
                                {
                                    return !empty($arr['jam'])
                                        ? '<i class="bi bi-check-circle-fill text-success"></i>'
                                        : '<i class="bi bi-x-circle text-danger"></i>';
                                }
                            @endphp
                            @forelse ($data as $dep)
                                <tr>
                                    <td class="text-center align-middle">{{ $no++ }}</td>
                                    <td class="text-center align-middle">
                                        {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }} | Shift:
                                        {{ $dep->shift }}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->rice_boiling ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->noodle ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->cr_rm ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->cs_1 ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->cs_2 ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->seasoning ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->prep_room ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->cooking ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->filling ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->topping ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->packing ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->iqf ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->cs_fg ?? []) !!}</td>
                                    <td class="text-center align-middle">{!! checkIcon($dep->ds ?? []) !!}</td>
                                    <td class="text-center align-middle">{{ $dep->username }}</td>
                                    <td class="text-center align-middle">{{ $dep->nama_produksi }}</td>
                                    <!-- <td class="text-center align-middle">
                                                                    @if ($dep->status_produksi == 0)
    <span class="fw-bold text-secondary">Created</span>
@elseif ($dep->status_produksi == 1)
    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#checkedModal{{ $dep->uuid }}"
                                                                        class="fw-bold text-success text-decoration-none" style="cursor: pointer; font-weight: bold;">Checked</a>
                                                                        <div class="modal fade" id="checkedModal{{ $dep->uuid }}" tabindex="-1" aria-labelledby="checkedModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header bg-success text-white">
                                                                                        <h5 class="modal-title" id="checkedModalLabel{{ $dep->uuid }}">Detail Checked</h5>
                                                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <ul class="list-unstyled mb-0">
                                                                                            <li><strong>Status:</strong> Checked</li>
                                                                                            <li><strong>Nama Produksi:</strong> {{ $dep->nama_produksi ?? '-' }}</li>
                                                                                        </ul>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
@elseif ($dep->status_produksi == 2)
    <span class="fw-bold text-danger">Recheck</span>
    @endif
                                                                    </td> -->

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
                                                aria-labelledby="revisionModalLabel{{ $dep->uuid }}"
                                                aria-hidden="true">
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

                                    <td class="text-center align-middle">
                                        @if (auth()->check() &&
                                                in_array((int) auth()->user()->type_user, [0, 3]) &&
                                                (string) $dep->status_produksi !== '1' &&
                                                !(bool) $dep->is_audit)
                                            <form action="{{ route('kebersihan_ruang.setujui', $dep->uuid) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm me-1"
                                                    onclick="return confirm('Setujui data ini?')">
                                                    <i class="bi bi-check-circle me-1"></i> Setujui
                                                </button>
                                            </form>
                                        @endif
                                        @if (auth()->check() && in_array((int) auth()->user()->type_user, [0, 2, 8, 4], true))
<a href="{{ route('kebersihan_ruang.edit', $dep->uuid) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Update
                                        </a>
@endif

                                        @if (in_array($type_user, [0, 2, 8]))
                                            @if (in_array((int) $type_user, [0, 2, 8]) &&
                                                    (string) $dep->status_produksi === '1' &&
                                                    (string) $dep->status_spv !== '1' &&
                                                    !(bool) $dep->is_audit)
                                                <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#verifyModal{{ $dep->uuid }}">
                                                    <i class="bi bi-shield-check me-1"></i> Verifikasi
                                                </button>
                                            @endif
                                            <form action="{{ route('kebersihan_ruang.destroy', $dep->uuid) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif

                                        <div class="modal fade" id="verifyModal{{ $dep->uuid }}" tabindex="-1"
                                            aria-labelledby="verifyModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md">
                                                <form
                                                    action="{{ route('kebersihan_ruang.verification.update', $dep->uuid) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="page"
                                                        value="{{ $data->currentPage() }}">
                                                    <input type="hidden" name="date" value="{{ request('date') }}">
                                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden text-white"
                                                        style="background: linear-gradient(145deg, #7a1f12, #9E3419);
                                        box-shadow: 0 15px 40px rgba(0,0,0,0.5);">
                                                        <div class="modal-header border-bottom border-light-subtle p-4"
                                                            style="border-bottom-width: 3px !important;">
                                                            <h5 class="modal-title fw-bolder fs-3 text-uppercase"
                                                                id="verifyModalLabel{{ $dep->uuid }}"
                                                                style="color: #00ffc4;">
                                                                <i class="bi bi-gear-fill me-2"></i> VERIFICATION
                                                            </h5>
                                                            <button type="button"
                                                                class="btn-close btn-close-white shadow-none"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body p-5">
                                                            <p class="text-light mb-4 fs-6">
                                                                Pastikan data yang akan diverifikasi di check dengan teliti
                                                                terlebih dahulu.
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
                                                 transition: all 0.3s ease;
                                                 "
                                                                        required>
                                                                        <option value="1"
                                                                            {{ $dep->status_spv == 1 ? 'selected' : '' }}
                                                                            style="color: #198754; font-weight: 600;">✅
                                                                            Verified (Disetujui)</option>
                                                                        <option value="2"
                                                                            {{ $dep->status_spv == 2 ? 'selected' : '' }}
                                                                            style="color: #dc3545; font-weight: 600;">❌
                                                                            Revision (Perlu Perbaikan)</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-12 mt-3">
                                                                    <label for="catatan_spv_{{ $dep->uuid }}"
                                                                        class="form-label fw-bold text-light mb-2">
                                                                        Catatan Tambahan (Opsional)
                                                                    </label>
                                                                    <textarea name="catatan_spv" id="catatan_spv_{{ $dep->uuid }}" rows="4"
                                                                        class="form-control text-dark border-0 shadow-none" placeholder="Masukkan catatan, misalnya alasan revisi..."
                                                                        style="background-color: #FFE5DE; height: 120px;">
                                                      {{ $dep->catatan_spv }}
                                                  </textarea>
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
                                                            <button type="submit" class="btn fw-bolder rounded-pill px-5"
                                                                style="background-color: #E39581; color: #2c3e50;">
                                                                <i class="bi bi-save-fill me-1"></i> SUBMIT
                                                            </button>
                                                        </div>
                                                    </div>
                                            </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="19" class="text-center align-middle">Belum ada data kebersihan ruang.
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

                @if (in_array($type_user, [0, 2, 8]))
                    <form method="GET" action="{{ session('is_auditor') ? route('kebersihan_ruang.exportPdfAudit') : route('kebersihan_ruang.exportPdf') }}">

                        <div class=" d-flex align-items-end gap-2">
                            <div class="col-auto">
                                <label for="date" class="col-form-label fw-semibold">Pilih Tanggal</label>
                            </div>
                            <div class="col-auto">
                                <input type="date" id="date" name="date" class="form-control form-control-sm"
                                    value="{{ request('date') }}" required>
                            </div>

                            <div class="col-auto">
                                <label for="shift" class="col-form-label fw-semibold">Pilih Shift</label>
                            </div>
                            <div class="col-auto">
                                <select id="shift" name="shift" class="form-control form-control-sm" required>
                                    <option value="">-- Pilih Shift --</option>
                                    <option value="1" {{ request('shift') == '1' ? 'selected' : '' }}>Shift 1
                                    </option>
                                    <option value="2" {{ request('shift') == '2' ? 'selected' : '' }}>Shift 2
                                    </option>
                                    <option value="3" {{ request('shift') == '3' ? 'selected' : '' }}>Shift 3
                                    </option>
                                </select>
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

        /* Header tabel */
        .table thead {
            background-color: #cfe2ff !important;
            color: #000;
        }

        .table thead th {
            background-color: #cfe2ff !important;
            color: #000 !important;
            border-color: #dee2e6 !important;
        }

        /* Baris tabel stripe */
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8f9fa !important;
        }

        .table-striped tbody tr:nth-of-type(even) {
            background-color: #ffffff !important;
        }

        /* Hover baris */
        .table tbody tr:hover {
            background-color: #e9ecef !important;
            color: #212529 !important;
        }

        /* Border tabel */
        .table-bordered th,
        .table-bordered td {
            border-color: #dee2e6 !important;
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
