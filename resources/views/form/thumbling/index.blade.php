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
    @include('form.partials.multiple-verification', ['module' => 'thumbling'])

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
                    <h3><i class="bi bi-list-check"></i> Data Pemeriksaan Proses Tumbling</h3>
                    <div class="d-flex align-items-center gap-2">
                        @if (in_array($type_user, [0, 2, 4, 8]))
                            <a href="{{ route('thumbling.create') }}" class="btn btn-success mr-1">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </a>
                        @endif
                        @if (in_array($type_user, [0, 2, 8]))
                            <a href="{{ route('thumbling.audit') }}" class="btn btn-audit m-1">
                                <i class="bi bi-clipboard-check"></i> Data Audit
                            </a>

                            <a href="{{ route('thumbling.recyclebin') }}" class="btn btn-secondary mr-1">
                                <i class="bi bi-trash"></i> Recycle Bin
                            </a>
                        @endif
                    </div>

                    <!--  <button type="button" class="btn btn-success"
                            onclick="showMaintenanceWarning()">
                            <i class="bi bi-plus-circle"></i> Tambah
                        </button> -->
                </div>

                {{-- Filter dan Live Search --}}
                <form id="filterForm" method="GET" action="{{ route('thumbling.index') }}"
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

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>NO.</th>
                                <th>Date | Shift</th>
                                <th>Nama Produk</th>
                                <th>Tumbling</th>
                                <th>QC</th>
                                <th>Produksi</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @php $no = ($data->currentPage() - 1) * $data->perPage() + 1; @endphp
                            @forelse ($data as $dep)
                                <tr>
                                    <td class="text-center align-middle">{{ $no++ }}</td>
                                    <td class="text-center align-middle">
                                        {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }} | Shift:
                                        {{ $dep->shift }}</td>
                                    <td class="text-center align-middle">{{ $dep->nama_produk }}</td>

                                    <td class="text-center align-middle">
                                        <a href="#" data-bs-toggle="modal"
                                            data-bs-target="#thumblingModal{{ $dep->uuid }}"
                                            class="fw-bold text-decoration-underline">
                                            Detail Tumbling
                                        </a>

                                        <div class="modal fade" id="thumblingModal{{ $dep->uuid }}" tabindex="-1">
                                            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-warning text-white">
                                                        <h5 class="modal-title text-start">Detail Tumbling</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-sm align-middle">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th style="width: 250px; text-align:left;">Parameter
                                                                        </th>
                                                                        <th style="text-align:left;">Data</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    {{-- PROSES THUMBLING --}}
                                                                    <tr class="table-secondary">
                                                                        <td colspan="2" class="text-start"><strong>PROSES
                                                                                TUMBLING</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Batch No.</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->kode_produksi ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Identifikasi Daging</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->identifikasi_daging ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Asal Daging</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->asal_daging ?? '-' }}</td>
                                                                    </tr>

                                                                    {{-- KODE DAGING --}}
                                                                    <tr>
                                                                        <td class="text-start">Kode Daging</td>
                                                                        <td class="text-start">
                                                                            @if (!empty($dep->kode_daging))
                                                                                <table
                                                                                    class="table table-bordered table-sm mb-0">
                                                                                    <thead class="table-light">
                                                                                        <tr>
                                                                                            <th>Kode</th>
                                                                                            <th>Berat (kg)</th>
                                                                                            <th>Suhu (0-10°C)</th>
                                                                                            <th>Rata-rata</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($dep->kode_daging as $i => $kd)
                                                                                            <tr>
                                                                                                <td>{{ $kd ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $dep->berat_daging[$i] ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ implode(', ', $dep->suhu_daging[$i] ?? []) }}
                                                                                                </td>
                                                                                                <td>{{ $dep->rata_daging[$i] ?? '-' }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                    {{-- MARINADE / BAHAN UTAMA --}}
                                                                    <tr>
                                                                        <td class="text-start">Bahan Utama</td>
                                                                        <td class="text-start">
                                                                            @if (!empty($dep->premix))
                                                                                <table
                                                                                    class="table table-bordered table-sm mb-0">
                                                                                    <thead class="table-light">
                                                                                        <tr>
                                                                                            <th>Bahan</th>
                                                                                            <th>Kode</th>
                                                                                            <th>Berat (kg)</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($dep->premix as $i => $p)
                                                                                            <tr>
                                                                                                <td>{{ $p ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $dep->kode_premix[$i] ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $dep->berat_premix[$i] ?? '-' }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                    {{-- BAHAN LAIN --}}
                                                                    <tr>
                                                                        <td class="text-start">Bahan Lain</td>
                                                                        <td class="text-start">
                                                                            @if (!empty($dep->bahan_lain))
                                                                                <table
                                                                                    class="table table-bordered table-sm mb-0">
                                                                                    <thead class="table-light">
                                                                                        <tr>
                                                                                            <th>Bahan</th>
                                                                                            <th>Kode</th>
                                                                                            <th>Berat (kg)</th>
                                                                                            <th>Sensori</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($dep->bahan_lain as $bl)
                                                                                            <tr>
                                                                                                <td>{{ $bl['premix'] ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $bl['kode'] ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $bl['berat'] ?? '-' }}
                                                                                                </td>
                                                                                                <td>{{ $bl['sens'] ?? '-' }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                    {{-- PARAMETER CAIRAN --}}
                                                                    <tr class="table-secondary">
                                                                        <td colspan="2" class="text-start">
                                                                            <strong>PARAMETER CAIRAN</strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Air (kg)</td>
                                                                        <td class="text-start">{{ $dep->air ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Suhu Air (°C)</td>
                                                                        <td class="text-start">{{ $dep->suhu_air ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Suhu Marinade (°C)</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->suhu_marinade ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Lama Pengadukan (menit)</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->lama_pengadukan ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Marinade Brix – Salinity
                                                                        </td>
                                                                        <td class="text-start">
                                                                            {{ $dep->marinade_brix_salinity ?? '-' }}</td>
                                                                    </tr>

                                                                    {{-- PARAMETER THUMBLING --}}
                                                                    <tr class="table-secondary">
                                                                        <td colspan="2" class="text-start">
                                                                            <strong>PARAMETER TUMBLING</strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Drum On (Menit)</td>
                                                                        <td class="text-start">{{ $dep->drum_on ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Drum Off (Menit)</td>
                                                                        <td class="text-start">{{ $dep->drum_off ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Drum Speed (RPM)</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->drum_speed ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Vacuum Time (Menit)</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->vacuum_time ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Total Time (Menit)</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->total_time ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Mulai – Selesai</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->waktu_mulai ?? '-' }} –
                                                                            {{ $dep->waktu_selesai ?? '-' }}</td>
                                                                    </tr>

                                                                    {{-- HASIL THUMBLING --}}
                                                                    <tr class="table-secondary">
                                                                        <td colspan="2" class="text-start">
                                                                            <strong>HASIL TUMBLING</strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Suhu Daging</td>
                                                                        <td class="text-start">
                                                                            @if (!empty($dep->suhu_daging_thumbling))
                                                                                <table
                                                                                    class="table table-bordered table-sm mb-0">
                                                                                    <thead class="table-light">
                                                                                        <tr>
                                                                                            @foreach ($dep->suhu_daging_thumbling as $i => $suhu)
                                                                                                <th>Suhu
                                                                                                    {{ $i + 1 }}
                                                                                                </th>
                                                                                            @endforeach
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            @foreach ($dep->suhu_daging_thumbling as $suhu)
                                                                                                <td>{{ $suhu }}
                                                                                                </td>
                                                                                            @endforeach
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <strong>Rata-rata:</strong>
                                                                                {{ $dep->rata_daging_thumbling ?? '-' }}
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                    {{-- KONDISI & CATATAN --}}
                                                                    <tr class="table-secondary">
                                                                        <td colspan="2" class="text-start">
                                                                            <strong>KONDISI & CATATAN</strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Kondisi Akhir</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->kondisi_daging_akhir ?? '-' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-start">Catatan Akhir</td>
                                                                        <td class="text-start">
                                                                            {{ $dep->catatan_akhir ?? '-' }}</td>
                                                                    </tr>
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
                                    </td>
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

                                    {{-- Status SPV --}}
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

                                    {{-- Action --}}
                                    <td class="text-center align-middle">
                                        @if (auth()->check() &&
                                                in_array((int) auth()->user()->type_user, [0, 3]) &&
                                                (string) $dep->status_produksi !== '1' &&
                                                !(bool) $dep->is_audit)
                                            <form action="{{ route('thumbling.setujui', $dep->uuid) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm me-1"
                                                    onclick="return confirm('Setujui data ini?')">
                                                    <i class="bi bi-check-circle me-1"></i> Setujui
                                                </button>
                                            </form>
                                        @endif
                                        @if (auth()->check() && in_array((int) auth()->user()->type_user, [0, 2, 8, 4], true))
<a href="{{ route('thumbling.edit', $dep->uuid) }}"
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
                                            <form action="{{ route('thumbling.destroy', $dep->uuid) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>

                                            <div class="modal fade" id="verifyModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-labelledby="verifyModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-md">
                                                    <form
                                                        action="{{ route('thumbling.verification.update', $dep->uuid) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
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
                                                                    Pastikan data yang akan diverifikasi di check dengan
                                                                    teliti terlebih dahulu.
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
                                                                <button type="submit"
                                                                    class="btn fw-bolder rounded-pill px-5"
                                                                    style="background-color: #E39581; color: #2c3e50;">
                                                                    <i class="bi bi-save-fill me-1"></i> SUBMIT
                                                                </button>
                                                            </div>
                                                        </div>
                                                </div>
                                                </form>
                                            </div>
                </div>
                @endif

                <!-- <button type="button" class="btn btn-warning btn-sm me-1"
                                            onclick="showMaintenanceWarning()">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button> -->
                </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data thumbling.</td>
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
                <form method="GET" action="{{ route('thumbling.exportPdf') }}">

                    <div class="d-flex align-items-end gap-2">

                        <!-- Pilih Tanggal -->
                        <div class="col-auto">
                            <label for="date" class="col-form-label fw-semibold">Pilih Tanggal</label>
                        </div>
                        <div class="col-auto">
                            <input type="date" id="date" name="date" class="form-control form-control-sm"
                                required>
                        </div>

                        <!-- Pilih Nama Produk -->
                        <div class="col-auto">
                            <label for="nama_produk" class="col-form-label fw-semibold">Nama Produk</label>
                        </div>
                        <div class="col-auto">
                            <select id="nama_produk" name="nama_produk" class="form-control form-control-sm" required>
                                <option value="">-- Pilih Produk --</option>
                            </select>
                        </div>

                        <!-- Button Export PDF -->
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showMaintenanceWarning() {
            Swal.fire({
                icon: 'info',
                title: 'Halaman Sedang Maintenance',
                text: 'Maaf, fitur Ini sedang tidak tersedia untuk sementara waktu.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6',
            });
        }
    </script>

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
