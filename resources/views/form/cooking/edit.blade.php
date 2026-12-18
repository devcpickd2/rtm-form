@extends('layouts.app')

@section('content')

    @php
        $auditRecord = $cooking ?? null;
        $isAuditMode = (bool) ($auditRecord->is_audit ?? false);
        $auditStandardService = app(\App\Services\AuditStandardService::class);

        // Ambil Sub Produk yang sedang dipilih, termasuk nilai old() setelah validasi gagal.
        $selectedSubProduk = old('sub_produk', $cooking->sub_produk ?? '');

        // Standar untuk kolom Temperature / Actual Temp.
        $cookingActualTempMasterStandard = $isAuditMode
            ? \App\Models\AuditStandard::query()
                ->where('module', 'cooking')
                ->where('field_key', 'actual_temp')
                ->active()
                ->first()
            : null;

        // Standar suhu pusat kettle dicari berdasarkan Sub Produk.
        $cookingKettleMasterStandard =
            $isAuditMode && $selectedSubProduk !== ''
                ? \App\Models\AuditStandard::query()
                    ->where('module', 'cooking')
                    ->where('field_key', 'kettle_temp')
                    ->where('option_value', $selectedSubProduk)
                    ->active()
                    ->first()
                : null;

        // Mode Audit menggunakan Master Standar Audit jika tersedia.
        // Mode Operasional tetap menggunakan nilai data yang sudah tersimpan.
        $auditMatchExact = function ($actual, $standard) use ($isAuditMode) {
            if (!$isAuditMode || $actual === null || $actual === '' || $standard === null || $standard === '') {
                return $actual;
            }

            if (!is_numeric($actual) || !is_numeric($standard)) {
                return $actual;
            }

            return (float) $actual == (float) $standard ? $actual : $standard;
        };

        // Standar Actual Temp tetap terpisah dari standar Suhu Pusat Kettle.
        $auditMatchTemperature = function ($actual, $target, $operator) use (
            $isAuditMode,
            $auditStandardService,
            $cookingActualTempMasterStandard,
        ) {
            if (!$isAuditMode || $actual === null || $actual === '' || !is_numeric($actual)) {
                return $actual;
            }

            if ($cookingActualTempMasterStandard) {
                return $auditStandardService->apply('cooking', 'actual_temp', $actual);
            }

            if ($target === null || $target === '' || !is_numeric($target)) {
                return $actual;
            }

            $actualNumber = (float) $actual;
            $targetNumber = (float) $target;

            if ($operator === '≥' && $actualNumber < $targetNumber) {
                return $target;
            }

            if ($operator === '≤' && $actualNumber > $targetNumber) {
                return $target;
            }

            return $actual;
        };
    @endphp

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Pemeriksaan Pemasakan Produk di Steam/Cooking
                    Kettle
                    <span class="badge audit-badge ms-2" @if (!$isAuditMode) style="display:none" @endif>MODE
                        AUDIT</span>
                </h4>
                @if ($isAuditMode)
                    <div class="audit-edit-context mb-4">
                        <div class="audit-breadcrumb mb-3">
                            <a href="{{ route('cooking.audit') }}">
                                <i class="bi bi-arrow-left me-1"></i> Data Audit
                            </a>
                            <span class="mx-2">/</span>
                            <span class="fw-bold">Edit Data Audit</span>
                        </div>

                        <div class="alert audit-info d-flex align-items-start mb-0" role="alert">
                            <i class="bi bi-shield-check me-3 fs-4"></i>
                            <div>
                                <strong class="d-block mb-1">Mode Audit</strong>
                                <div class="small">
                                    Anda sedang mengubah snapshot Audit. Perubahan disimpan pada data Audit ini saja
                                    dan tidak mengubah data operasional asli.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cooking.update', $cooking->uuid) }}">
                    @csrf
                    @method('PUT')

                    {{-- Bagian Identitas --}}
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Identitas Pemeriksaan</strong>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" id="dateInput" name="date" class="form-control"
                                        value="{{ old('date', $cooking->date) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Shift</label>
                                    <select id="shiftInput" name="shift" class="form-control" required>
                                        <option value="1" {{ old('shift', $cooking->shift) == '1' ? 'selected' : '' }}>
                                            Shift 1</option>
                                        <option value="2" {{ old('shift', $cooking->shift) == '2' ? 'selected' : '' }}>
                                            Shift 2</option>
                                        <option value="3" {{ old('shift', $cooking->shift) == '3' ? 'selected' : '' }}>
                                            Shift 3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Produk</label>

                                    <select class="form-control selectpicker" disabled>
                                        <option selected>{{ $cooking->nama_produk }}</option>
                                    </select>

                                    <!-- supaya tetap terkirim -->
                                    <input type="hidden" name="nama_produk" value="{{ $cooking->nama_produk }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Sub Produk</label>
                                    <select id="sub_produk" name="sub_produk" class="form-control">
                                        <option value="">-- Pilih Sub Produk --</option>
                                        <option value="Saus"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Saus' ? 'selected' : '' }}>Saus
                                        </option>
                                        <option value="Daging"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Daging' ? 'selected' : '' }}>
                                            Daging</option>
                                        <option value="Sambal Hijau"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Sambal Hijau' ? 'selected' : '' }}>
                                            Sambal Hijau</option>
                                        <option value="Daun Singkong"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Daun Singkong' ? 'selected' : '' }}>
                                            Daun Singkong</option>
                                        <option value="Kentang Balado"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Kentang Balado' ? 'selected' : '' }}>
                                            Kentang Balado</option>
                                        <option value="Sambel Merah"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Sambel Merah' ? 'selected' : '' }}>
                                            Sambel Merah</option>
                                        <option value="Toping Ayam Jamur"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Toping Ayam Jamur' ? 'selected' : '' }}>
                                            Toping Ayam Jamur</option>
                                        <option value="Saus Kecap"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Saus Kecap' ? 'selected' : '' }}>
                                            Saus Kecap</option>
                                        <option value="Minyak Bawang"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Minyak Bawang' ? 'selected' : '' }}>
                                            Minyak Bawang</option>
                                        <option value="Bawang Putih Sauted"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Bawang Putih Sauted' ? 'selected' : '' }}>
                                            Bawang Putih Sauted</option>
                                        <option value="Bawang Sauted"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Bawang Sauted' ? 'selected' : '' }}>
                                            Bawang Sauted</option>
                                        <option value="Onion Topping"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Onion Topping' ? 'selected' : '' }}>
                                            Onion Topping</option>
                                        <option value="Air Asam Jawa"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Air Asam Jawa' ? 'selected' : '' }}>
                                            Air Asam Jawa</option>
                                        <option value="Daun Bawang"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Daun Bawang' ? 'selected' : '' }}>
                                            Daun Bawang</option>
                                        <option value="Balancing Pokcoy"
                                            {{ old('sub_produk', $cooking->sub_produk) == 'Balancing Pokcoy' ? 'selected' : '' }}>
                                            Balancing Pokcoy</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Jenis Produk</label>
                                    <select id="jenis_produk" name="jenis_produk" class="form-control" required>
                                        <option value="">-- Pilih Jenis Produk --</option>
                                        <option value="RTS"
                                            {{ old('jenis_produk', $cooking->jenis_produk) == 'RTS' ? 'selected' : '' }}>
                                            RTS (Ready to Serve)</option>
                                        <option value="RTM"
                                            {{ old('jenis_produk', $cooking->jenis_produk) == 'RTM' ? 'selected' : '' }}>
                                            RTM (Ready to Meal)</option>
                                        <option value="Institusi"
                                            {{ old('jenis_produk', $cooking->jenis_produk) == 'Institusi' ? 'selected' : '' }}>
                                            Institusi</option>
                                        <option value="Yoshinoya"
                                            {{ old('jenis_produk', $cooking->jenis_produk) == 'Yoshinoya' ? 'selected' : '' }}>
                                            Yoshinoya</option>
                                        <option value="Pizza"
                                            {{ old('jenis_produk', $cooking->jenis_produk) == 'Pizza' ? 'selected' : '' }}>
                                            Pizza</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kode Produksi</label>
                                    <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                                        value="{{ old('kode_produksi', $cooking->kode_produksi) }}" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Waktu Proses</label>
                                    <div class="input-group">
                                        <input type="time" id="waktu_mulai" name="waktu_mulai" class="form-control"
                                            value="{{ old('waktu_mulai', $cooking->waktu_mulai) }}">
                                        <span class="input-group-text">s/d</span>
                                        <input type="time" id="waktu_selesai" name="waktu_selesai" class="form-control"
                                            value="{{ old('waktu_selesai', $cooking->waktu_selesai) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mesin</label>
                                    <select id="nama_mesin" name="nama_mesin[]" class="form-control selectpicker"
                                        multiple data-live-search="true" title="-- Pilih Nama Mesin --" data-width="100%"
                                        required>
                                        @php
                                            // decode json nama_mesin jadi array
                                            $selectedMesins = is_array($cooking->nama_mesin)
                                                ? $cooking->nama_mesin
                                                : json_decode($cooking->nama_mesin, true);
                                            if (!$selectedMesins) {
                                                $selectedMesins = [];
                                            }
                                        @endphp

                                        <option value="Provisur"
                                            {{ in_array('Provisur', $selectedMesins) ? 'selected' : '' }}>Provisur</option>
                                        <option value="Kettle Api"
                                            {{ in_array('Kettle Api', $selectedMesins) ? 'selected' : '' }}>Kettle Api
                                        </option>
                                        <option value="Kettle Steam"
                                            {{ in_array('Kettle Steam', $selectedMesins) ? 'selected' : '' }}>Kettle Steam
                                        </option>
                                        <option value="Kettle Api XCG 300"
                                            {{ in_array('Kettle Api XCG 300', $selectedMesins) ? 'selected' : '' }}>Kettle
                                            Api XCG 300</option>
                                        <option value="Alco" {{ in_array('Alco', $selectedMesins) ? 'selected' : '' }}>
                                            Alco</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Bagian Pemeriksaan Cooking (Edit) --}}
                    <div class="card mb-4">
                        <div class="card-body">
                            {{-- Catatan Checkbox --}}
                            <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                                <i class="bi bi-info-circle"></i>
                                <strong>Catatan:</strong>
                                <i class="bi bi-check-circle text-success"></i> Checkbox apabila hasil <u>Oke</u>.
                                Kosongkan Checkbox apabila hasil <u>Tidak Oke</u>.
                            </div>

                            <div class="table-responsive">
                                <table id="cookingTable">
                                    <thead class="table-light align-middle">
                                        <tr>
                                            <th rowspan="2">Pukul</th>
                                            <th rowspan="2">Tahapan Proses</th>
                                            <th colspan="5">Bahan Baku</th>
                                            <th colspan="7">Parameter Pemasakan</th>
                                            <th colspan="6">Produk</th>
                                            <th rowspan="2">Catatan</th>
                                            <th rowspan="2">Action</th>
                                        </tr>
                                        <tr>
                                            <th>Jenis Bahan</th>
                                            <th>Kode Bahan</th>
                                            <th>Jumlah Standar (Kg)</th>
                                            <th>Jumlah Aktual (Kg)</th>
                                            <th>Sensori</th>
                                            <th>Action</th>
                                            <th>Lama Proses<br>(menit)</th>
                                            <th>Mixing Paddle On</th>
                                            <th>Mixing Paddle Off</th>
                                            <th>Pressure (Bar)</th>
                                            <th>Temperature (°C / Api)</th>
                                            <th>Target Temp (°C)</th>
                                            <th>Actual Temp (°C)</th>
                                            <th>Suhu Pusat Produk<br>Setelah 1/30* Menit (°C)</th>
                                            <th>Warna</th>
                                            <th>Aroma</th>
                                            <th>Rasa</th>
                                            <th>Tekstur</th>
                                        </tr>
                                    </thead>

                                    @foreach ($pemasakanData as $index => $p)
                                        @php
                                            $jenis_bahan = $p['jenis_bahan'] ?? [''];
                                            $kode_bahan = $p['kode_bahan'] ?? [''];
                                            $jumlah_standar = $p['jumlah_standar'] ?? [''];
                                            $jumlah_aktual = $p['jumlah_aktual'] ?? [''];
                                            $sensori = $p['sensori'] ?? [];
                                            $rowspan = max(1, count($jenis_bahan));
                                        @endphp

                                        <tbody class="pemeriksaan" data-index="{{ $index }}">
                                            @foreach ($jenis_bahan as $i => $bahan)
                                                <tr class="bahan-row">
                                                    @if ($i == 0)
                                                        <td class="rs-pukul" rowspan="{{ $rowspan }}">
                                                            <input type="time"
                                                                name="pemasakan[{{ $index }}][pukul]"
                                                                class="form-control form-control-sm"
                                                                value="{{ old('pemasakan.' . $index . '.pukul', $p['pukul'] ?? '') }}">
                                                        </td>
                                                        <td class="rs-tahapan" rowspan="{{ $rowspan }}">
                                                            <input type="text"
                                                                name="pemasakan[{{ $index }}][tahapan]"
                                                                class="form-control form-control-sm"
                                                                value="{{ old('pemasakan.' . $index . '.tahapan', $p['tahapan'] ?? '') }}">
                                                        </td>
                                                    @endif

                                                    {{-- Bahan Baku --}}
                                                    <td>
                                                        <input type="text"
                                                            name="pemasakan[{{ $index }}][jenis_bahan][]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('pemasakan.' . $index . '.jenis_bahan.' . $i, $bahan) }}">
                                                    </td>
                                                    <td>
                                                        <input type="text"
                                                            name="pemasakan[{{ $index }}][kode_bahan][]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('pemasakan.' . $index . '.kode_bahan.' . $i, $kode_bahan[$i] ?? '') }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.0001"
                                                            name="pemasakan[{{ $index }}][jumlah_standar][]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('pemasakan.' . $index . '.jumlah_standar.' . $i, $jumlah_standar[$i] ?? '') }}">
                                                    </td>
                                                    <td>
                                                        @php
                                                            $jumlahStandarValue = old(
                                                                'pemasakan.' . $index . '.jumlah_standar.' . $i,
                                                                $jumlah_standar[$i] ?? '',
                                                            );
                                                            $jumlahAktualValue = old(
                                                                'pemasakan.' . $index . '.jumlah_aktual.' . $i,
                                                                $jumlah_aktual[$i] ?? '',
                                                            );
                                                        @endphp
                                                        <input type="number" step="0.0001"
                                                            name="pemasakan[{{ $index }}][jumlah_aktual][]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $auditMatchExact($jumlahAktualValue, $jumlahStandarValue) }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="hidden"
                                                            name="pemasakan[{{ $index }}][sensori][{{ $i }}]"
                                                            value="Tidak Oke">
                                                        <input type="checkbox" class="big-checkbox"
                                                            name="pemasakan[{{ $index }}][sensori][{{ $i }}]"
                                                            value="Oke"
                                                            {{ !empty($sensori[$i]) && $sensori[$i] == 'Oke' ? 'checked' : '' }}>
                                                    </td>

                                                    @if ($i == 0)
                                                        {{-- Parameter & Produk --}}
                                                        <td class="rs-action" rowspan="{{ $rowspan }}">
                                                            <button type="button"
                                                                class="btn btn-success btn-sm btn-tambah-bahan">
                                                                <i class="bi bi-plus"></i>
                                                            </button>
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <input type="number" step="0.01"
                                                                name="pemasakan[{{ $index }}][lama_proses]"
                                                                class="form-control form-control-sm"
                                                                value="{{ old('pemasakan.' . $index . '.lama_proses', $p['lama_proses'] ?? '') }}">
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <input type="hidden"
                                                                name="pemasakan[{{ $index }}][paddle_on]"
                                                                value="0">
                                                            <input type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][paddle_on]"
                                                                value="1"
                                                                {{ !empty($p['paddle_on']) ? 'checked' : '' }}>
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <input type="hidden"
                                                                name="pemasakan[{{ $index }}][paddle_off]"
                                                                value="0">
                                                            <input type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][paddle_off]"
                                                                value="1"
                                                                {{ !empty($p['paddle_off']) ? 'checked' : '' }}>
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <input type="number" step="0.01"
                                                                name="pemasakan[{{ $index }}][pressure]"
                                                                class="form-control form-control-sm"
                                                                value="{{ old('pemasakan.' . $index . '.pressure', $p['pressure'] ?? '') }}">
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <input type="text"
                                                                name="pemasakan[{{ $index }}][temperature]"
                                                                class="form-control form-control-sm"
                                                                value="{{ old('pemasakan.' . $index . '.temperature', $p['temperature'] ?? '') }}">
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01"
                                                                    name="pemasakan[{{ $index }}][target_temp]"
                                                                    class="form-control form-control-sm"
                                                                    value="{{ old('pemasakan.' . $index . '.target_temp', $p['target_temp'] ?? '') }}">
                                                                <select
                                                                    name="pemasakan[{{ $index }}][target_temp_operator]"
                                                                    class="form-select">
                                                                    <option value="">-</option>
                                                                    <option value="≥"
                                                                        {{ old('pemasakan.' . $index . '.target_temp_operator', $p['target_temp_operator'] ?? '') == '≥' ? 'selected' : '' }}>
                                                                        &ge; (≥)</option>
                                                                    <option value="≤"
                                                                        {{ old('pemasakan.' . $index . '.target_temp_operator', $p['target_temp_operator'] ?? '') == '≤' ? 'selected' : '' }}>
                                                                        &le; (≤)</option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                        <td class="rs-parameter" rowspan="{{ $rowspan }}">
                                                            @php
                                                                $targetTempValue = old(
                                                                    'pemasakan.' . $index . '.target_temp',
                                                                    $p['target_temp'] ?? '',
                                                                );
                                                                $targetTempOperator = old(
                                                                    'pemasakan.' . $index . '.target_temp_operator',
                                                                    $p['target_temp_operator'] ?? '',
                                                                );
                                                                $actualTempValue = old(
                                                                    'pemasakan.' . $index . '.actual_temp',
                                                                    $p['actual_temp'] ?? '',
                                                                );
                                                            @endphp
                                                            <input type="number" step="0.01"
                                                                name="pemasakan[{{ $index }}][actual_temp]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $auditMatchTemperature($actualTempValue, $targetTempValue, $targetTempOperator) }}">
                                                        </td>
                                                        <td class="rs-produk" rowspan="{{ $rowspan }}">
                                                            @php
                                                                $suhuPusatValue = old(
                                                                    'pemasakan.' . $index . '.suhu_pusat',
                                                                    $p['suhu_pusat'] ?? '',
                                                                );

                                                                // Master Audit hanya menggantikan nilai pada Mode Audit.
                                                                // Data operasional dan nilai lama tetap dipertahankan.
                                                                if (
                                                                    $isAuditMode &&
                                                                    $cookingKettleMasterStandard &&
                                                                    $cookingKettleMasterStandard->target_value !== null
                                                                ) {
                                                                    $suhuPusatValue =
                                                                        $cookingKettleMasterStandard->target_value;
                                                                }

                                                                $suhuPusatMenit = old(
                                                                    'pemasakan.' . $index . '.suhu_pusat_menit',
                                                                    $p['suhu_pusat_menit'] ?? '',
                                                                );
                                                            @endphp
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01"
                                                                    name="pemasakan[{{ $index }}][suhu_pusat]"
                                                                    class="form-control"
                                                                    value="{{ is_numeric($suhuPusatValue) ? rtrim(rtrim(number_format((float) $suhuPusatValue, 2, '.', ''), '0'), '.') : $suhuPusatValue }}">
                                                                <select
                                                                    name="pemasakan[{{ $index }}][suhu_pusat_menit]"
                                                                    class="form-select">
                                                                    <option value="">Pilih Menit</option>
                                                                    <option value="1"
                                                                        {{ $suhuPusatMenit == '1' ? 'selected' : '' }}>
                                                                        1 Menit</option>
                                                                    <option value="30"
                                                                        {{ $suhuPusatMenit == '30' ? 'selected' : '' }}>
                                                                        30 Menit</option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                        <td class="rs-produk" rowspan="{{ $rowspan }}"><input
                                                                type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][warna]"
                                                                value="Oke"
                                                                {{ ($p['warna'] ?? '') == 'Oke' ? 'checked' : '' }}></td>
                                                        <td class="rs-produk" rowspan="{{ $rowspan }}"><input
                                                                type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][aroma]"
                                                                value="Oke"
                                                                {{ ($p['aroma'] ?? '') == 'Oke' ? 'checked' : '' }}></td>
                                                        <td class="rs-produk" rowspan="{{ $rowspan }}"><input
                                                                type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][rasa]"
                                                                value="Oke"
                                                                {{ ($p['rasa'] ?? '') == 'Oke' ? 'checked' : '' }}></td>
                                                        <td class="rs-produk" rowspan="{{ $rowspan }}"><input
                                                                type="checkbox" class="big-checkbox"
                                                                name="pemasakan[{{ $index }}][tekstur]"
                                                                value="Oke"
                                                                {{ ($p['tekstur'] ?? '') == 'Oke' ? 'checked' : '' }}>
                                                        </td>

                                                        <td class="rs-catatan" rowspan="{{ $rowspan }}">
                                                            <textarea name="pemasakan[{{ $index }}][catatan]" class="form-control form-control-sm" rows="6">{{ old('pemasakan.' . $index . '.catatan', $p['catatan'] ?? '') }}</textarea>
                                                        </td>

                                                        <td class="rs-action-pemeriksaan" rowspan="{{ $rowspan }}">
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm btn-hapus-pemeriksaan">
                                                                <i class="bi bi-trash"></i> Hapus Pemeriksaan
                                                            </button>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @endforeach
                                </table>
                            </div>

                            {{-- Tombol tambah --}}
                            <button type="button" class="btn btn-primary btn-sm mt-2" id="btnTambahPemeriksaan">
                                <i class="bi bi-plus-circle"></i> Tambah Pemeriksaan
                            </button>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <strong>Catatan</strong>

                            <button type="button" id="addCatatan" class="btn btn-sm btn-primary">
                                + Tambah Catatan
                            </button>
                        </div>
                        <div class="alert alert-danger mt-2 py-2 px-3" style="font-size: 0.9rem;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Catatan Pengisian</strong>
                            </div>

                            <ul class="mb-0 ps-3">
                                <li class="mb-2">
                                    Isi catatan dengan rentang waktu proses pemasakan beserta keterangan pemasakan.
                                    <br>
                                    <small class="text-muted">
                                        Contoh: 07.00 - 08.00 : Pemasakan saus dengan kettle steam berat : 90 Kg, Brix: ..
                                        dst.
                                    </small>
                                </li>

                                <li>
                                    Jika terdapat jeda pemasakan sebelum digunakan kembali, tuliskan keterangan bahwa tidak
                                    ada proses pemasakan pada rentang waktu tersebut.
                                    <br>
                                    <small class="text-muted">
                                        Contoh: 08.00 - 09.00 : Tidak ada pemasakan.
                                    </small>
                                </li>
                            </ul>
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

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" class="btn btn-success w-auto">
                            <i class="bi bi-save"></i> Update
                        </button>
                        <a href="{{ route('cooking.index') }}" class="btn btn-secondary w-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-select.min.css') }}">
    <script src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script>
    <script>
        document.addEventListener('click', function(e) {
            // ===== TAMBAH BAHAN =====
            let btnTambahBahan = e.target.closest('.btn-tambah-bahan');
            if (btnTambahBahan) {
                let tbody = btnTambahBahan.closest('tbody.pemeriksaan');
                let index = tbody.dataset.index;

                let newRow = document.createElement('tr');
                newRow.classList.add('bahan-row');
                newRow.innerHTML = `
            <td><input type="text" name="pemasakan[${index}][jenis_bahan][]" class="form-control form-control-sm"></td>
            <td><input type="text" name="pemasakan[${index}][kode_bahan][]" class="form-control form-control-sm"></td>
            <td><input type="number" step="0.0001" name="pemasakan[${index}][jumlah_standar][]" class="form-control form-control-sm"></td>
            <td><input type="number" step="0.0001" name="pemasakan[${index}][jumlah_aktual][]" class="form-control form-control-sm"></td>
            <td class="text-center"><input type="checkbox" class="big-checkbox" name="pemasakan[${index}][sensori][]" value="Oke"></td>
            <td></td>
            `;
                tbody.appendChild(newRow);
                updateRowspan(tbody);
            }

            // ===== HAPUS PEMERIKSAAN =====
            let btnHapusPemeriksaan = e.target.closest('.btn-hapus-pemeriksaan');
            if (btnHapusPemeriksaan) {
                let tbody = btnHapusPemeriksaan.closest('tbody.pemeriksaan');
                let allTbody = document.querySelectorAll('tbody.pemeriksaan');
                if (allTbody.length > 1) {
                    tbody.remove();
                } else {
                    alert('Minimal ada 1 pemeriksaan.');
                }
            }

            // ===== HELPER ROWSPAN =====
            function updateRowspan(tbody) {
                let total = tbody.querySelectorAll('tr.bahan-row').length;
                tbody.querySelectorAll('.rs-pukul, .rs-tahapan, .rs-parameter, .rs-produk, .rs-catatan, .rs-action')
                    .forEach(td => td.rowSpan = total);
            }
        });

        // ===== TAMBAH PEMERIKSAAN =====
        document.getElementById('btnTambahPemeriksaan').addEventListener('click', function() {
            let table = document.getElementById('cookingTable');
            let lastTbody = table.querySelector('tbody.pemeriksaan:last-of-type');
            let clone = lastTbody.cloneNode(true);

            // hapus semua bahan tambahan, sisakan 1
            let rows = clone.querySelectorAll('tr.bahan-row');
            rows.forEach((row, i) => {
                if (i > 0) row.remove();
            });

            // index baru
            let index = table.querySelectorAll('tbody.pemeriksaan').length;
            clone.dataset.index = index;

            // reset value + update name
            clone.querySelectorAll('input, select, textarea').forEach(el => {
                if (el.name) el.name = el.name.replace(/\[\d+\]/, `[${index}]`);
                if (el.type === 'checkbox') el.checked = false;
                else el.value = '';
            });

            // reset rowspan
            clone.querySelectorAll('.rs-pukul, .rs-tahapan, .rs-parameter, .rs-produk, .rs-catatan, .rs-action')
                .forEach(td => td.rowSpan = 1);

            // kolom action hanya tombol tambah bahan dan hapus pemeriksaan
            let actionTd = clone.querySelector('.rs-action');
            if (actionTd) {
                actionTd.innerHTML = `
        <button type="button" class="btn btn-success btn-sm btn-tambah-bahan">
            <i class="bi bi-plus"></i>
            </button>`;
            }

            lastTbody.after(clone);
        });
    </script>
    <style>
        /* Checkbox besar */
        .big-checkbox {
            width: 20px;
            height: 20px;
            transform: scale(1.5);
            /* perbesar */
            cursor: pointer;
            margin: 3px;
            /* kasih jarak biar ga dempet */
        }

        .table-responsive {
            overflow-x: auto;
            /* bikin scroll horizontal */
            -webkit-overflow-scrolling: touch;
        }

        #cookingTable {
            border-collapse: collapse;
            width: 100%;
            min-width: 1800px;
            /* kasih minimal lebar biar gak dipaksa sempit */
            table-layout: auto;
            /* biarkan otomatis sesuai isi */
        }

        #cookingTable th,
        #cookingTable td {
            border: 1px solid #dee2e6;
            padding: 6px;
            vertical-align: middle;
            text-align: center;
            font-size: 0.9rem;
            white-space: nowrap;
            /* jangan patah kata */
        }

        #cookingTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 3;
        }

        /* Striping */
        #cookingTable tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        #cookingTable tbody tr:hover {
            background-color: #e9f7fe;
        }

        /* Input & select */
        .form-control-sm,
        .form-select {
            width: 100%;
            min-width: 100px;
            max-width: 160px;
            padding: 2px 4px;
            font-size: 0.85rem;
        }

        .big-checkbox {
            width: 18px;
            height: 18px;
            transform: scale(1.3);
            cursor: pointer;
            margin: auto;
            display: block;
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
    <script>
        let catatanIndex = {{ count($catatanData) > 0 ? count($catatanData) : 1 }};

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

        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('removeCatatan')) {

                e.target.closest('tr').remove();
            }
        });
    </script>

    <style>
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
    </style>

@endsection
