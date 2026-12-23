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
    @include('form.partials.multiple-verification', ['module' => 'noodle'])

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
                    <h3><i class="bi bi-list-check"></i> Data Pemeriksaan Pemasakan Noodle</h3>
                    <div class="d-flex align-items-center gap-2">
                        @if (in_array($type_user, [0, 2, 4, 8]))
                            <a href="{{ route('noodle.create') }}" class="btn btn-success mr-1">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </a>
                        @endif
                        @if (in_array($type_user, [0, 2, 8]))
                            <a href="{{ route('noodle.audit') }}" class="btn btn-audit mr-1">
                                <i class="bi bi-clipboard-check"></i> Data Audit
                            </a>

                            <a href="{{ route('noodle.recyclebin') }}" class="btn btn-secondary mr-1">
                                <i class="bi bi-trash"></i> Recycle Bin
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Filter dan Live Search --}}
                <form id="filterForm" method="GET" action="{{ route('noodle.index') }}"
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
                                <th>Nama Produk</th>
                                <th>Pemasakan Noodle</th>
                                <th>QC</th>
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
                                @php
                                    // ambil field decoding yg sudah disiapkan di controller
                                    $noodle = $dep->noodle_decoded ?? [];
                                @endphp
                                <tr>
                                    <td class="text-center align-middle">{{ $no++ }}</td>
                                    <td class="text-center align-middle">
                                        {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }} | Shift:
                                        {{ $dep->shift }}</td>
                                    <td class="text-center align-middle">{{ $dep->nama_produk }}</td>
                                    <td class="text-center align-middle">
                                        @php
                                            // Ambil data mixing yang sudah didecode di controller
                                            $mixing = $dep->mixing_decoded ?? [];
                                        @endphp

                                        <a href="#" data-bs-toggle="modal"
                                            data-bs-target="#mixingModal{{ $dep->uuid }}"
                                            style="font-weight: bold; text-decoration: underline;">
                                            Hasil Mixing
                                        </a>

                                        <div class="modal fade" id="mixingModal{{ $dep->uuid }}" tabindex="-1"
                                            aria-labelledby="mixingModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg"> {{-- modal besar supaya tabel muat --}}
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title" id="mixingModalLabel{{ $dep->uuid }}">
                                                            Detail Mixing</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @if (count($mixing))
                                                            <b>
                                                                <label>Nama Produk : {{ $dep->nama_produk }}</label><br>
                                                                <label>Shift : {{ $dep->shift }}</label><br>
                                                                <label>Tanggal :
                                                                    {{ \Carbon\Carbon::parse($dep->date)->format('d-m-Y') }}</label>
                                                            </b>

                                                            @foreach ($mixing as $item)
                                                                {{-- INFORMASI PRODUK --}}
                                                                <div class="table-responsive mt-3">
                                                                    <table class="table table-bordered table-sm">
                                                                        <tr class="table-primary">
                                                                            <th colspan="6">INFORMASI PRODUK</th>
                                                                        </tr>

                                                                        <tr>
                                                                            <th width="25%">Nama Produk</th>
                                                                            <td colspan="5">
                                                                                {{ $item['nama_produk'] ?? '-' }}</td>
                                                                        </tr>

                                                                        <tr>
                                                                            <th>Kode Produksi</th>
                                                                            <td colspan="5">
                                                                                {{ $item['kode_produksi'] ?? '-' }}</td>
                                                                        </tr>

                                                                        <tr>
                                                                            <th>Bahan Utama</th>
                                                                            <td>{{ $item['bahan_utama'] ?? '-' }}</td>

                                                                            <th>Kode Bahan</th>
                                                                            <td>{{ $item['kode_bahan'] ?? '-' }}</td>

                                                                            <th>Berat</th>
                                                                            <td>{{ $item['berat_bahan'] ?? '-' }} Kg</td>
                                                                        </tr>
                                                                    </table>
                                                                </div>

                                                                {{-- BAHAN LAIN --}}
                                                                @if (!empty($item['bahan_lain']))
                                                                    <div class="table-responsive mt-3">
                                                                        <table class="table table-bordered table-sm">
                                                                            <thead class="table-secondary">
                                                                                <tr>
                                                                                    <th>No</th>
                                                                                    <th>Nama Bahan</th>
                                                                                    <th>Kode Produksi</th>
                                                                                    <th>Berat (Kg)</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($item['bahan_lain'] as $i => $bahan)
                                                                                    <tr>
                                                                                        <td>{{ $i + 1 }}</td>
                                                                                        <td>{{ $bahan['nama_bahan'] ?? '-' }}
                                                                                        </td>
                                                                                        <td>{{ $bahan['kode_bahan_lain'] ?? '-' }}
                                                                                        </td>
                                                                                        <td>{{ $bahan['berat_bahan'] ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @endif

                                                                @php
                                                                    $sections = [
                                                                        'MIXING' => [
                                                                            'Waktu Proses (Menit)' => 'waktu_proses',
                                                                            'Vacuum (%)' => 'vacuum',
                                                                            'Suhu Actual Water (°C)' =>
                                                                                'suhu_air_mixing',
                                                                            'Suhu Adonan (°C)' => 'suhu_adonan',
                                                                        ],

                                                                        'AGING' => [
                                                                            'Waktu (Menit)' => 'waktu_aging',
                                                                            'RH / Kelembaban (%)' => 'rh_aging',
                                                                            'Suhu Ruangan (°C)' => 'suhu_ruang_aging',
                                                                        ],

                                                                        'ROLLING' => [
                                                                            'Ukuran Tebal (mm)' => 'tebal_rolling',
                                                                        ],

                                                                        'CUTTING & SLITTING' => [
                                                                            'Sampling Berat / 1 Cut' =>
                                                                                'sampling_cutting',
                                                                        ],

                                                                        'SENSORI' => [
                                                                            'Suhu Produk Akhir (°C)' => 'suhu_akhir',
                                                                            'Suhu Produk Setelah 1 Menit (°C)' =>
                                                                                'suhu_after',
                                                                            'Rasa' => 'rasa',
                                                                            'Kekenyalan' => 'kekenyalan',
                                                                            'Warna' => 'warna',
                                                                        ],
                                                                    ];
                                                                @endphp

                                                                @foreach ($sections as $judul => $rows)
                                                                    <div class="table-responsive mt-3">
                                                                        <table
                                                                            class="table table-bordered table-sm text-center">
                                                                            <thead class="table-warning">
                                                                                <tr>
                                                                                    <th width="35%">{{ $judul }}
                                                                                    </th>
                                                                                    <th>I</th>
                                                                                    <th>II</th>
                                                                                    <th>III</th>
                                                                                    <th>IV</th>
                                                                                    <th>V</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody>

                                                                                @foreach ($rows as $label => $field)
                                                                                    <tr>
                                                                                        <td class="text-start">
                                                                                            {{ $label }}</td>

                                                                                        @for ($i = 0; $i < 5; $i++)
                                                                                            <td>
                                                                                                @if (in_array($field, ['rasa', 'kekenyalan', 'warna']))
                                                                                                    {{ !empty($item[$field][$i]) ? 'Oke' : '-' }}
                                                                                                @else
                                                                                                    {{ $item[$field][$i] ?? '-' }}
                                                                                                @endif
                                                                                            </td>
                                                                                        @endfor

                                                                                    </tr>
                                                                                @endforeach

                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @endforeach


                                                                {{-- BOILING --}}
                                                                <div class="table-responsive mt-3">
                                                                    <table
                                                                        class="table table-bordered table-sm text-center">

                                                                        <thead class="table-info">
                                                                            <tr>
                                                                                <th width="35%">BOILING</th>
                                                                                <th>I</th>
                                                                                <th>II</th>
                                                                                <th>III</th>
                                                                                <th>IV</th>
                                                                                <th>V</th>
                                                                            </tr>
                                                                        </thead>

                                                                        <tbody>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Setting Water
                                                                                </td>
                                                                                <td colspan="5">
                                                                                    {{ $item['suhu_setting_boiling'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Actual Water
                                                                                </td>

                                                                                @for ($i = 0; $i < 5; $i++)
                                                                                    <td>{{ $item['suhu_actual_boiling'][$i] ?? '-' }}
                                                                                    </td>
                                                                                @endfor
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Waktu (Menit)</td>
                                                                                <td colspan="5">
                                                                                    {{ $item['waktu_boiling'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                        </tbody>

                                                                    </table>
                                                                </div>


                                                                {{-- WASHING --}}
                                                                <div class="table-responsive mt-3">
                                                                    <table
                                                                        class="table table-bordered table-sm text-center">

                                                                        <thead class="table-info">
                                                                            <tr>
                                                                                <th width="35%">WASHING</th>
                                                                                <th>I</th>
                                                                                <th>II</th>
                                                                                <th>III</th>
                                                                                <th>IV</th>
                                                                                <th>V</th>
                                                                            </tr>
                                                                        </thead>

                                                                        <tbody>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Setting Water
                                                                                </td>
                                                                                <td colspan="5">
                                                                                    {{ $item['suhu_setting_washing'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Actual Water
                                                                                </td>

                                                                                @for ($i = 0; $i < 5; $i++)
                                                                                    <td>{{ $item['suhu_actual_washing'][$i] ?? '-' }}
                                                                                    </td>
                                                                                @endfor
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Waktu (Menit)</td>
                                                                                <td colspan="5">
                                                                                    {{ $item['waktu_washing'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                        </tbody>

                                                                    </table>
                                                                </div>


                                                                {{-- COOLING SHOCK --}}
                                                                <div class="table-responsive mt-3">
                                                                    <table
                                                                        class="table table-bordered table-sm text-center">

                                                                        <thead class="table-info">
                                                                            <tr>
                                                                                <th width="35%">COOLING SHOCK</th>
                                                                                <th>I</th>
                                                                                <th>II</th>
                                                                                <th>III</th>
                                                                                <th>IV</th>
                                                                                <th>V</th>
                                                                            </tr>
                                                                        </thead>

                                                                        <tbody>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Setting Water
                                                                                </td>
                                                                                <td colspan="5">
                                                                                    {{ $item['suhu_setting_cooling'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Suhu Actual Water
                                                                                </td>

                                                                                @for ($i = 0; $i < 5; $i++)
                                                                                    <td>{{ $item['suhu_actual_cooling'][$i] ?? '-' }}
                                                                                    </td>
                                                                                @endfor
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-start">Waktu (Menit)</td>
                                                                                <td colspan="5">
                                                                                    {{ $item['waktu_cooling'] ?? '-' }}
                                                                                </td>
                                                                            </tr>

                                                                        </tbody>

                                                                    </table>
                                                                </div>


                                                                {{-- LAMA PROSES --}}
                                                                <div class="table-responsive mt-3">
                                                                    <table class="table table-bordered table-sm">

                                                                        <thead class="table-success">
                                                                            <tr>
                                                                                <th colspan="4">LAMA PROSES</th>
                                                                            </tr>
                                                                        </thead>

                                                                        <tbody>

                                                                            <tr>
                                                                                <th>Jam Mulai</th>
                                                                                <td>{{ $item['mulai'] ?? '-' }}</td>

                                                                                <th>Jam Selesai</th>
                                                                                <td>{{ $item['selesai'] ?? '-' }}</td>
                                                                            </tr>

                                                                        </tbody>

                                                                    </table>
                                                                </div>

                                                                <hr>
                                                            @endforeach
                                                        @else
                                                            <p class="text-center text-muted">
                                                                Belum ada data mixing.
                                                            </p>
                                                        @endif
                                                        {{-- CATATAN --}}
                                                        <div class="mt-3">
                                                            <strong>Catatan :</strong>
                                                            @php
                                                                $catatan = $dep->catatan;
                                                                // Jika masih berupa JSON string
                                                                if (is_string($catatan)) {
                                                                    $decoded = json_decode($catatan, true);

                                                                    if (json_last_error() === JSON_ERROR_NONE) {
                                                                        $catatan = $decoded;
                                                                    }
                                                                }
                                                            @endphp

                                                            <div class="mt-2">

                                                                @if (is_array($catatan) && count($catatan))
                                                                    <div class="table-responsive">
                                                                        <table class="table table-bordered table-sm mb-0">
                                                                            <thead class="table-light">
                                                                                <tr>
                                                                                    <th width="150">Pukul</th>
                                                                                    <th>Catatan</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody>

                                                                                @foreach ($catatan as $c)
                                                                                    @php
                                                                                        $waktu = '-';

                                                                                        if (is_array($c)) {
                                                                                            if (
                                                                                                !empty(
                                                                                                    $c['pukul_awal']
                                                                                                ) &&
                                                                                                !empty(
                                                                                                    $c['pukul_akhir']
                                                                                                )
                                                                                            ) {
                                                                                                $waktu =
                                                                                                    $c['pukul_awal'] .
                                                                                                    ' - ' .
                                                                                                    $c['pukul_akhir'];
                                                                                            } elseif (
                                                                                                !empty($c['pukul_awal'])
                                                                                            ) {
                                                                                                $waktu =
                                                                                                    $c['pukul_awal'];
                                                                                            }
                                                                                        }
                                                                                    @endphp

                                                                                    <tr>
                                                                                        <td class="align-middle">
                                                                                            {{ is_array($c) ? $waktu : '-' }}
                                                                                        </td>

                                                                                        <td class="text-start">
                                                                                            {{ is_array($c) ? $c['isi'] ?? '-' : $c }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach

                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @else
                                                                    <div class="border rounded p-2 bg-light text-start">
                                                                        {{ $catatan ?: '-' }}
                                                                    </div>
                                                                @endif

                                                            </div>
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
                                        <div class="d-inline-flex justify-content-center align-items-center gap-1">
                                            @if (auth()->check() &&
                                                    in_array((int) auth()->user()->type_user, [0, 3]) &&
                                                    (string) $dep->status_produksi !== '1' &&
                                                    !(bool) $dep->is_audit)
                                                <form action="{{ route('noodle.setujui', $dep->uuid) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm me-1"
                                                        onclick="return confirm('Setujui data ini?')">
                                                        <i class="bi bi-check-circle me-1"></i> Setujui
                                                    </button>
                                                </form>
                                            @endif
                                            @if (auth()->check() && in_array((int) auth()->user()->type_user, [0, 2, 8, 4], true))
<a href="{{ route('noodle.edit', $dep->uuid) }}"
                                                class="btn btn-warning btn-sm mr-1">
                                                <i class="bi bi-pencil"></i> Update
                                            </a>
@endif
                                            @if (in_array($type_user, [0, 2, 8]))
                                                @if (in_array((int) $type_user, [0, 2, 8]) &&
                                                        (string) $dep->status_produksi === '1' &&
                                                        (string) $dep->status_spv !== '1' &&
                                                        !(bool) $dep->is_audit)
                                                    <button type="button"
                                                        class="btn btn-primary btn-sm fw-bold shadow-sm mr-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#verifyModal{{ $dep->uuid }}">
                                                        <i class="bi bi-shield-check me-1"></i> Verifikasi
                                                    </button>
                                                @endif
                                                <form action="{{ route('noodle.destroy', $dep->uuid) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm mr-1"
                                                        onclick="return confirm('Yakin ingin menghapus?')">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                                <form method="GET" action="{{ session('is_auditor') ? route('noodle.exportPdfAudit') : route('noodle.exportPdf') }}"
                                                    target="_blank">
                                                    <input type="hidden" name="uuid" value="{{ $dep->uuid }}">

                                                    <button type="submit"
                                                        class="btn btn-info btn-sm fw-bold shadow-sm ms-1">
                                                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @if (in_array($type_user, [0, 2, 8]))
                                            <div class="modal fade" id="verifyModal{{ $dep->uuid }}" tabindex="-1"
                                                aria-labelledby="verifyModalLabel{{ $dep->uuid }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-md">
                                                    <form action="{{ route('noodle.verification.update', $dep->uuid) }}"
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

                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center align-middle">Belum ada data noodle.</td>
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
