@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">

                {{-- INFORMASI MODE AUDIT --}}
                @if ($isAudit)
                    <div class="audit-breadcrumb mb-3">
                        <a href="{{ route('noodle.audit') }}">
                            <i class="bi bi-arrow-left me-1"></i>Data Audit
                        </a>
                        <span class="mx-2">/</span>
                        <span class="fw-bold">Edit Data Audit</span>
                    </div>

                    <div class="alert audit-info d-flex align-items-start mb-4" role="alert">
                        <i class="bi bi-shield-check me-3 fs-4"></i>
                        <div>
                            <strong class="d-block mb-1">Halaman Edit Data Audit</strong>
                            <div class="small">
                                Anda sedang mengubah snapshot data Audit.
                                Perubahan hanya berlaku pada data Audit dan tidak
                                mengubah data operasional asli.
                            </div>
                        </div>
                    </div>
                @endif

                <h4 class="mb-4">
                    <i class="bi bi-pencil-square"></i>
                    Edit Pemeriksaan Pemasakan Noodle

                    @if ($isAudit)
                        <span class="badge audit-badge ms-2">MODE AUDIT</span>
                    @endif
                </h4>

                <form method="POST" action="{{ route('noodle.update', $noodle->uuid) }}" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS PEMERIKSAAN --}}
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>

                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ old('date', $noodle->date ?? '') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Shift</label>
                                    <select id="shiftInput" name="shift" class="form-control" required>

                                        <option value="1"
                                            {{ old('shift', $noodle->shift ?? '') == '1' ? 'selected' : '' }}>
                                            Shift 1
                                        </option>

                                        <option value="2"
                                            {{ old('shift', $noodle->shift ?? '') == '2' ? 'selected' : '' }}>
                                            Shift 2
                                        </option>

                                        <option value="3"
                                            {{ old('shift', $noodle->shift ?? '') == '3' ? 'selected' : '' }}>
                                            Shift 3
                                        </option>

                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Produk</label>

                                    <select id="nama_produk" name="nama_produk" class="form-control selectpicker"
                                        data-live-search="true" required>

                                        @foreach ($produks as $produk)
                                            <option value="{{ $produk->nama_produk }}"
                                                {{ old('nama_produk', $noodle->nama_produk) == $produk->nama_produk ? 'selected' : '' }}>
                                                {{ $produk->nama_produk }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- PEMERIKSAAN NOODLE --}}
                    <div class="card mb-4">

                        <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                            <strong>Pemasakan Noodle</strong>

                            <button type="button" id="addnoodleColumn" class="btn btn-primary btn-sm">
                                + Tambah Pemeriksaan
                            </button>
                        </div>

                        <div class="card-body table-responsive" style="overflow-x:auto;">

                            <div class="alert alert-danger mt-2 py-2 px-3" style="font-size:0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Catatan:</strong>
                                <i class="bi bi-check-circle text-success"></i>
                                Checkbox apabila hasil <u>Oke</u>.
                                Kosongkan Checkbox apabila hasil <u>Tidak Oke</u>.
                            </div>

                            <div class="alert alert-warning mt-2 py-2 px-3" style="font-size:0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Catatan:</strong>
                                <b>USAHAKAN PAKEK TITIK (.) JANGAN PAKAI KOMA (,).</b>
                            </div>

                            <table class="table table-bordered table-sm text-center align-middle" id="noodleTable">

                                <thead class="table-light">
                                    <tr id="headerRow">
                                        <th style="min-width:220px;text-align:left;">
                                            Parameter
                                        </th>

                                        @foreach ($mixing as $index => $data)
                                            <th colspan="5">
                                                Pemeriksaan {{ $index + 1 }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody>

                                    {{-- IDENTITAS NOODLE --}}
                                    <tr data-field="nama_produk">
                                        <td class="text-left">Nama Produk</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text" name="mixing[{{ $index }}][nama_produk]"
                                                    value="{{ $data['nama_produk'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="kode_produksi">
                                        <td class="text-left">Kode Produksi</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text" name="mixing[{{ $index }}][kode_produksi]"
                                                    value="{{ $data['kode_produksi'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- MIXING --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            MIXING
                                        </td>
                                    </tr>

                                    <tr data-field="bahan_utama">
                                        <td class="text-left">Bahan Utama</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text" name="mixing[{{ $index }}][bahan_utama]"
                                                    value="{{ $data['bahan_utama'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="kode_bahan">
                                        <td class="text-left">Kode Produksi</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text" name="mixing[{{ $index }}][kode_bahan]"
                                                    value="{{ $data['kode_bahan'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="berat_bahan">
                                        <td class="text-left">Berat (Kg)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="number" name="mixing[{{ $index }}][berat_bahan]"
                                                    value="{{ $data['berat_bahan'] ?? '' }}"
                                                    class="form-control form-control-sm" step="0.01">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- BAHAN LAIN --}}
                                    <tr data-field="header_bahan_lain">
                                        <th class="text-left">Bahan Lain</th>

                                        @foreach ($mixing as $index => $data)
                                            <th colspan="3">Kode Produksi</th>
                                            <th colspan="2">Berat (Kg)</th>
                                        @endforeach
                                    </tr>

                                    @for ($i = 0; $i < 6; $i++)
                                        <tr data-field="bahan_lain_{{ $i }}">

                                            @foreach ($mixing as $index => $data)
                                                @if ($index == 0)
                                                    <td>
                                                        <input type="text"
                                                            name="mixing[{{ $index }}][bahan_lain][{{ $i }}][nama_bahan]"
                                                            value="{{ $data['bahan_lain'][$i]['nama_bahan'] ?? '' }}"
                                                            class="form-control form-control-sm">
                                                    </td>
                                                @endif

                                                <td colspan="3">
                                                    <input type="text"
                                                        name="mixing[{{ $index }}][bahan_lain][{{ $i }}][kode_bahan_lain]"
                                                        value="{{ $data['bahan_lain'][$i]['kode_bahan_lain'] ?? '' }}"
                                                        class="form-control form-control-sm">
                                                </td>

                                                <td colspan="2">
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][bahan_lain][{{ $i }}][berat_bahan]"
                                                        value="{{ $data['bahan_lain'][$i]['berat_bahan'] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endforeach

                                        </tr>
                                    @endfor

                                    @php
                                        $multiRows = [
                                            'Waktu Proses (Menit)' => 'waktu_proses',
                                            'Vacuum (%)' => 'vacuum',
                                            'Suhu Actual Water (°C)' => 'suhu_air_mixing',
                                            'Suhu Adonan (°C)' => 'suhu_adonan',
                                        ];
                                    @endphp

                                    @foreach ($multiRows as $label => $field)
                                        <tr data-field="{{ $field }}">
                                            <td class="text-left">{{ $label }}</td>

                                            @foreach ($mixing as $index => $data)
                                                @for ($j = 0; $j < 5; $j++)
                                                    <td>
                                                        <input type="number"
                                                            name="mixing[{{ $index }}][{{ $field }}][]"
                                                            value="{{ $data[$field][$j] ?? '' }}"
                                                            class="form-control form-control-sm" step="0.01">
                                                    </td>
                                                @endfor
                                            @endforeach
                                        </tr>
                                    @endforeach

                                    {{-- AGING --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            AGING
                                        </td>
                                    </tr>

                                    @php
                                        $agingRows = [
                                            'Waktu (Menit)' => 'waktu_aging',
                                            'RH/Kelembaban (%)' => 'rh_aging',
                                            'Suhu Ruangan (°C)' => 'suhu_ruang_aging',
                                        ];
                                    @endphp

                                    @foreach ($agingRows as $label => $field)
                                        <tr data-field="{{ $field }}">
                                            <td class="text-left">{{ $label }}</td>

                                            @foreach ($mixing as $index => $data)
                                                @for ($j = 0; $j < 5; $j++)
                                                    <td>
                                                        <input type="number"
                                                            name="mixing[{{ $index }}][{{ $field }}][]"
                                                            value="{{ $data[$field][$j] ?? '' }}"
                                                            class="form-control form-control-sm" step="0.01">
                                                    </td>
                                                @endfor
                                            @endforeach
                                        </tr>
                                    @endforeach

                                    {{-- ROLLING --}}
                                    <tr data-field="header_rolling">
                                        <th class="text-left">ROLLING</th>

                                        @foreach ($mixing as $index => $data)
                                            <th>I</th>
                                            <th>II</th>
                                            <th>III</th>
                                            <th>IV</th>
                                            <th>V</th>
                                        @endforeach
                                    </tr>

                                    <tr data-field="tebal_rolling">
                                        <td class="text-left">Ukuran Tebal (mm)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][tebal_rolling][]"
                                                        value="{{ $data['tebal_rolling'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    {{-- CUTTING & SLITTING --}}
                                    <tr data-field="header_cutting">
                                        <th class="text-left">CUTTING & SLITTING</th>

                                        @foreach ($mixing as $index => $data)
                                            <th>1</th>
                                            <th>2</th>
                                            <th>3</th>
                                            <th>4</th>
                                            <th>5</th>
                                        @endforeach
                                    </tr>

                                    <tr data-field="sampling_cutting">
                                        <td class="text-left">Sampling Berat / 1 cut</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][sampling_cutting][]"
                                                        value="{{ $data['sampling_cutting'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    {{-- BOILING --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            BOILING
                                        </td>
                                    </tr>

                                    <tr data-field="suhu_setting_boiling">
                                        <td class="text-left">Suhu Setting Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text"
                                                    name="mixing[{{ $index }}][suhu_setting_boiling]"
                                                    value="{{ $data['suhu_setting_boiling'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="suhu_actual_boiling">
                                        <td class="text-left">Suhu Actual Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][suhu_actual_boiling][]"
                                                        value="{{ $data['suhu_actual_boiling'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="waktu_boiling">
                                        <td class="text-left">Waktu (menit)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="number" name="mixing[{{ $index }}][waktu_boiling]"
                                                    value="{{ $data['waktu_boiling'] ?? '' }}"
                                                    class="form-control form-control-sm" step="0.01">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- WASHING --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            WASHING
                                        </td>
                                    </tr>

                                    <tr data-field="suhu_setting_washing">
                                        <td class="text-left">Suhu Setting Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text"
                                                    name="mixing[{{ $index }}][suhu_setting_washing]"
                                                    value="{{ $data['suhu_setting_washing'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="suhu_actual_washing">
                                        <td class="text-left">Suhu Actual Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][suhu_actual_washing][]"
                                                        value="{{ $data['suhu_actual_washing'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="waktu_washing">
                                        <td class="text-left">Waktu (menit)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="number" name="mixing[{{ $index }}][waktu_washing]"
                                                    value="{{ $data['waktu_washing'] ?? '' }}"
                                                    class="form-control form-control-sm" step="0.01">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- COOLING SHOCK --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            COOLING SHOCK
                                        </td>
                                    </tr>

                                    <tr data-field="suhu_setting_cooling">
                                        <td class="text-left">Suhu Setting Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="text"
                                                    name="mixing[{{ $index }}][suhu_setting_cooling]"
                                                    value="{{ $data['suhu_setting_cooling'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="suhu_actual_cooling">
                                        <td class="text-left">Suhu Actual Water (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][suhu_actual_cooling][]"
                                                        value="{{ $data['suhu_actual_cooling'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="waktu_cooling">
                                        <td class="text-left">Waktu (menit)</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="number" name="mixing[{{ $index }}][waktu_cooling]"
                                                    value="{{ $data['waktu_cooling'] ?? '' }}"
                                                    class="form-control form-control-sm" step="0.01">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- LAMA PROSES --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            LAMA PROSES
                                        </td>
                                    </tr>

                                    <tr data-field="mulai">
                                        <td class="text-left">Jam Mulai</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="time" name="mixing[{{ $index }}][mulai]"
                                                    value="{{ $data['mulai'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr data-field="selesai">
                                        <td class="text-left">Jam Selesai</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <input type="time" name="mixing[{{ $index }}][selesai]"
                                                    value="{{ $data['selesai'] ?? '' }}"
                                                    class="form-control form-control-sm">
                                            </td>
                                        @endforeach
                                    </tr>

                                    {{-- SENSORI --}}
                                    <tr class="section-header">
                                        <td colspan="{{ 1 + 5 * count($mixing) }}" class="text-left fw-bold bg-light">
                                            SENSORI
                                        </td>
                                    </tr>

                                    <tr data-field="suhu_akhir">
                                        <td class="text-left">Suhu Produk Akhir (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][suhu_akhir][]"
                                                        value="{{ $data['suhu_akhir'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="suhu_after">
                                        <td class="text-left">Suhu Produk Setelah 1 Menit (°C)</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="number"
                                                        name="mixing[{{ $index }}][suhu_after][]"
                                                        value="{{ $data['suhu_after'][$j] ?? '' }}"
                                                        class="form-control form-control-sm" step="0.01">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="rasa">
                                        <td class="text-left">Rasa</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="checkbox" name="mixing[{{ $index }}][rasa][]"
                                                        value="Oke"
                                                        {{ ($data['rasa'][$j] ?? '') === 'Oke' ? 'checked' : '' }}
                                                        class="big-checkbox">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="kekenyalan">
                                        <td class="text-left">Kekenyalan</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="checkbox"
                                                        name="mixing[{{ $index }}][kekenyalan][]" value="Oke"
                                                        {{ ($data['kekenyalan'][$j] ?? '') === 'Oke' ? 'checked' : '' }}
                                                        class="big-checkbox">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    <tr data-field="warna">
                                        <td class="text-left">Warna</td>

                                        @foreach ($mixing as $index => $data)
                                            @for ($j = 0; $j < 5; $j++)
                                                <td>
                                                    <input type="checkbox" name="mixing[{{ $index }}][warna][]"
                                                        value="Oke"
                                                        {{ ($data['warna'][$j] ?? '') === 'Oke' ? 'checked' : '' }}
                                                        class="big-checkbox">
                                                </td>
                                            @endfor
                                        @endforeach
                                    </tr>

                                    {{-- AKSI --}}
                                    <tr data-field="aksi">
                                        <td class="text-left">Aksi</td>

                                        @foreach ($mixing as $index => $data)
                                            <td colspan="5">
                                                <button type="button" class="btn btn-danger btn-sm removeColumn"
                                                    data-index="{{ $index + 1 }}">
                                                    Hapus
                                                </button>
                                            </td>
                                        @endforeach
                                    </tr>

                                </tbody>
                            </table>

                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="card mb-4">

                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <strong>Catatan</strong>

                            <button type="button" id="addCatatan" class="btn btn-sm btn-primary">
                                + Tambah Catatan
                            </button>
                        </div>

                        <div class="card-body table-responsive">

                            <table class="table table-bordered table-sm text-center align-middle" id="catatanTable">

                                <thead class="table-light">
                                    <tr>
                                        <th style="width:180px;">Pukul Awal</th>
                                        <th style="width:180px;">Pukul Akhir</th>
                                        <th>Catatan</th>
                                        <th style="width:100px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($catatanData as $i => $catatan)
                                        <tr>
                                            <td>
                                                <input type="time" name="catatan[{{ $i }}][pukul_awal]"
                                                    value="{{ $catatan['pukul_awal'] ?? '' }}" class="form-control">
                                            </td>

                                            <td>
                                                <input type="time" name="catatan[{{ $i }}][pukul_akhir]"
                                                    value="{{ $catatan['pukul_akhir'] ?? '' }}" class="form-control">
                                            </td>

                                            <td>
                                                <textarea name="catatan[{{ $i }}][isi]" class="form-control" rows="2">{{ $catatan['isi'] ?? '' }}</textarea>
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm removeCatatan">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td>
                                                <input type="time" name="catatan[0][pukul_awal]" class="form-control">
                                            </td>

                                            <td>
                                                <input type="time" name="catatan[0][pukul_akhir]"
                                                    class="form-control">
                                            </td>

                                            <td>
                                                <textarea name="catatan[0][isi]" class="form-control" rows="2"></textarea>
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm removeCatatan">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between mt-3">

                        <button type="submit" class="btn btn-success w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>

                        <a href="{{ route($isAudit ? 'noodle.audit' : 'noodle.index') }}"
                            class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- JQUERY DAN BOOTSTRAP SELECT --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

    {{-- DEFAULT BOOTSTRAP SELECT --}}
    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script>

    {{-- SCRIPT PEMERIKSAAN --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const selectProduk = document.getElementById("nama_produk");
            const addColumnBtn = document.getElementById("addnoodleColumn");
            const noodleTable = document.getElementById("noodleTable");
            const headerRow = document.getElementById("headerRow");

            const colPerPemeriksaan = 5;

            // SINKRONISASI NAMA PRODUK
            function syncNamaProduk() {

                const allNamaProdukInputs = document.querySelectorAll(
                    "input[name^='mixing'][name$='[nama_produk]']"
                );

                allNamaProdukInputs.forEach(input => {
                    input.value = selectProduk.value;
                });
            }

            selectProduk.addEventListener("change", syncNamaProduk);

            // JUMLAH PEMERIKSAAN
            const getPemeriksaanCount = () => headerRow.children.length - 1;

            // MEMBERSIHKAN INPUT
            function clearInputs(container) {

                container.querySelectorAll('input, textarea, select').forEach(inp => {

                    if (inp.type === 'checkbox' || inp.type === 'radio') {
                        inp.checked = false;
                    } else {
                        inp.value = '';
                    }

                    if (inp.tagName === 'SELECT') {
                        inp.selectedIndex = 0;
                    }
                });
            }

            // MENGUBAH INDEX INPUT
            function setIndexFor(container, zeroIndex) {

                container.querySelectorAll('input, textarea, select').forEach(inp => {

                    if (!inp.name) return;

                    inp.name = inp.name.replace(
                        /^(mixing\[)\d+/,
                        `$1${zeroIndex}`
                    );
                });
            }

            // UPDATE COLSPAN
            function updateSectionHeaderColspan() {

                const total = getPemeriksaanCount();

                noodleTable.querySelectorAll(
                    "tbody tr.section-header td"
                ).forEach(td => {

                    td.colSpan = 1 + (total * colPerPemeriksaan);

                });
            }

            // TAMBAH HEADER
            function addHeaderCell(newIndex) {

                const th = document.createElement("th");

                th.colSpan = colPerPemeriksaan;
                th.textContent = `Pemeriksaan ${newIndex}`;

                headerRow.appendChild(th);
            }

            // TAMBAH KOLOM AKSI
            function addAksiCell(newIndex) {

                const aksiRow = Array.from(
                    noodleTable.tBodies[0].rows
                ).find(row => row.dataset.field === 'aksi');

                if (!aksiRow) return;

                const td = document.createElement("td");

                td.colSpan = colPerPemeriksaan;

                td.innerHTML = `
            <button type="button"
                class="btn btn-danger btn-sm removeColumn"
                data-index="${newIndex}">
                Hapus
            </button>
        `;

                aksiRow.appendChild(td);
            }

            // TAMBAH PEMERIKSAAN
            function addPemeriksaan() {

                const existing = getPemeriksaanCount();

                const newIndex = existing + 1;

                if (existing <= 0) {
                    return;
                }

                addHeaderCell(newIndex);

                noodleTable.querySelectorAll("tbody tr").forEach(row => {

                    if (row.classList.contains("section-header")) {
                        return;
                    }

                    if (
                        row.dataset.field === 'aksi' ||
                        row.dataset.field === 'header_rolling' ||
                        row.dataset.field === 'header_cutting'
                    ) {
                        if (row.dataset.field === 'aksi') {
                            addAksiCell(newIndex);
                        } else {
                            const ths = Array.from(row.children).slice(-colPerPemeriksaan);

                            ths.forEach(th => {
                                row.appendChild(th.cloneNode(true));
                            });
                        }

                        return;
                    }

                    const children = Array.from(row.children);

                    const cellsPerBlock = Math.round(
                        (children.length - 1) / existing
                    ) || 1;

                    const templateCells = children.slice(-cellsPerBlock);

                    templateCells.forEach(td => {

                        const newTd = td.cloneNode(true);

                        clearInputs(newTd);
                        setIndexFor(newTd, newIndex - 1);

                        row.appendChild(newTd);
                    });
                });

                updateSectionHeaderColspan();

                syncNamaProduk();
            }

            // RENUMBER INPUT
            function renumberAll() {

                const total = getPemeriksaanCount();

                const aksiRow = noodleTable.querySelector(
                    "tbody tr[data-field='aksi']"
                );

                if (aksiRow) {

                    let idx = 1;

                    aksiRow.querySelectorAll('button.removeColumn').forEach(btn => {

                        btn.dataset.index = idx++;

                    });
                }

                noodleTable.querySelectorAll("tbody tr").forEach(row => {

                    if (
                        row.classList.contains("section-header") ||
                        row.dataset.field === 'aksi' ||
                        row.dataset.field === 'header_rolling' ||
                        row.dataset.field === 'header_cutting'
                    ) {
                        return;
                    }

                    const children = Array.from(row.children);

                    const cellsPerBlock = Math.round(
                        (children.length - 1) / total
                    ) || 1;

                    for (let b = 1; b <= total; b++) {

                        const start = 1 + ((b - 1) * cellsPerBlock);

                        const blockCells = children.slice(
                            start,
                            start + cellsPerBlock
                        );

                        blockCells.forEach(td => {
                            setIndexFor(td, b - 1);
                        });
                    }
                });

                updateSectionHeaderColspan();

                syncNamaProduk();
            }

            // HAPUS PEMERIKSAAN
            function removePemeriksaan(index1Based) {

                const totalBefore = getPemeriksaanCount();

                if (
                    index1Based < 1 ||
                    index1Based > totalBefore ||
                    totalBefore <= 1
                ) {
                    return;
                }

                // Hapus header pemeriksaan
                const thToRemove = headerRow.children[index1Based];

                if (thToRemove) {
                    headerRow.removeChild(thToRemove);
                }

                noodleTable.querySelectorAll("tbody tr").forEach(row => {

                    if (row.classList.contains("section-header")) {
                        return;
                    }

                    if (row.dataset.field === 'aksi') {

                        const btn = row.querySelector(
                            `button.removeColumn[data-index='${index1Based}']`
                        );

                        if (btn && btn.parentElement) {
                            btn.parentElement.remove();
                        }

                        return;
                    }

                    if (
                        row.dataset.field === 'header_rolling' ||
                        row.dataset.field === 'header_cutting'
                    ) {

                        const start = 1 + (
                            (index1Based - 1) * colPerPemeriksaan
                        );

                        for (let i = 0; i < colPerPemeriksaan; i++) {

                            const target = row.children[start];

                            if (target) {
                                row.removeChild(target);
                            }
                        }

                        return;
                    }

                    const children = Array.from(row.children);

                    const cellsPerBlock = Math.round(
                        (children.length - 1) / totalBefore
                    ) || 1;

                    const start = 1 + (
                        (index1Based - 1) * cellsPerBlock
                    );

                    for (let i = 0; i < cellsPerBlock; i++) {

                        const target = row.children[start];

                        if (target) {
                            row.removeChild(target);
                        }
                    }
                });

                renumberAll();
            }

            // INISIALISASI
            updateSectionHeaderColspan();

            // EVENT TAMBAH PEMERIKSAAN
            addColumnBtn.addEventListener("click", function() {

                addPemeriksaan();

                renumberAll();

            });

            // EVENT HAPUS PEMERIKSAAN
            noodleTable.addEventListener("click", function(e) {

                const btn = e.target.closest('button.removeColumn');

                if (!btn) return;

                const idx = parseInt(btn.dataset.index, 10);

                if (Number.isNaN(idx)) return;

                removePemeriksaan(idx);

            });

        });
    </script>

    {{-- STYLE TABEL --}}
    <style>
        #noodleTable th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
        }

        #noodleTable td {
            padding: 10px;
            vertical-align: middle;
            text-align: center;
        }

        #noodleTable tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        #noodleTable tbody tr:hover {
            background-color: #e9f7fe;
        }

        .form-control-sm {
            min-width: 120px;
        }

        .big-checkbox {
            width: 24px;
            height: 24px;
            transform: scale(1.4);
            cursor: pointer;
        }

        .section-header td {
            background: #f1f3f4 !important;
            font-weight: bold;
        }

        #catatanTable td {
            vertical-align: middle;
        }

        #catatanTable input[type="time"] {
            text-align: center;
        }

        #catatanTable input[type="time"]::-webkit-datetime-edit {
            width: 100%;
            display: flex;
            justify-content: center;
        }
    </style>

    {{-- SCRIPT CATATAN --}}
    <script>
        let catatanIndex = {{ count($catatanData) > 0 ? count($catatanData) : 1 }};

        // TAMBAH CATATAN
        document.getElementById('addCatatan').addEventListener('click', function() {

            const tbody = document.querySelector('#catatanTable tbody');

            const tr = document.createElement('tr');

            tr.innerHTML = `
            <td>
                <input type="time"
                    name="catatan[${catatanIndex}][pukul_awal]"
                    class="form-control">
            </td>

            <td>
                <input type="time"
                    name="catatan[${catatanIndex}][pukul_akhir]"
                    class="form-control">
            </td>

            <td>
                <textarea
                    name="catatan[${catatanIndex}][isi]"
                    class="form-control"
                    rows="2"></textarea>
            </td>

            <td>
                <button type="button"
                    class="btn btn-danger btn-sm removeCatatan">
                    Hapus
                </button>
            </td>
        `;

            tbody.appendChild(tr);

            catatanIndex++;

        });

        // HAPUS CATATAN
        document.addEventListener('click', function(e) {

            const removeButton = e.target.closest('.removeCatatan');

            if (removeButton) {
                removeButton.closest('tr').remove();
            }

        });
    </script>

    {{-- STYLE MODE AUDIT --}}
    <style>
        .audit-breadcrumb {
            background: #dc3545;
            border: 1px solid #dc3545;
            border-radius: 8px;
            padding: 11px 15px;
            font-size: .88rem;
            color: #fff;
            box-shadow: 0 2px 5px rgba(220, 53, 69, .15);
        }

        .audit-breadcrumb a {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .audit-breadcrumb a:hover {
            color: #ffe3e6;
            text-decoration: underline;
        }

        .audit-breadcrumb span {
            color: #fff !important;
        }

        .audit-info {
            background: #f5f0ff;
            border: 1px solid #e9d5ff;
            border-left: 4px solid #7c3aed;
            border-radius: 8px;
            color: #4c1d95;
            padding: 14px 16px;
        }

        .audit-info i {
            color: #7c3aed;
        }

        .audit-info strong {
            color: #6b21a8;
            font-size: .95rem;
        }

        .audit-badge {
            background: #7c3aed;
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 6px 10px;
            border-radius: 5px;
            vertical-align: middle;
        }
    </style>

@endsection
