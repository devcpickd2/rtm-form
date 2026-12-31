<?php

namespace App\Http\Controllers;

use App\Models\Steamer;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class SteamerController extends Controller
{

    public function index(Request $request)
    {


        $search = $request->input('search');
        $date = $request->input('date');

        $data = Steamer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                        ->orWhere('username_updated', 'like', "%{$search}%")
                        ->orWhere('nama_produk', 'like', "%{$search}%")
                        ->orWhere('steaming', 'like', "%{$search}%");
                });
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date', $date);
            })
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->all());

        return view('form.steamer.index', compact('data', 'search', 'date'));
    }


    private function pastikanBukanAuditor(): void
    {
        abort_if(
            Auth::check() && (int) Auth::user()->type_user === 5,
            403,
            'Auditor hanya memiliki akses melihat data Audit.'
        );
    }

    public function auditIndex(Request $request)
    {
        $search = $request->input('search');
        $date = $request->input('date');

        $data = \App\Services\AuditRecordService::indexQuery(Steamer::class)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                        ->orWhere('username_updated', 'like', "%{$search}%")
                        ->orWhere('nama_produk', 'like', "%{$search}%")
                        ->orWhere('steaming', 'like', "%{$search}%")
                        ->orWhere('catatan', 'like', "%{$search}%");
                });
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date', $date);
            })
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->all());

        return view('form.steamer.index_audit', compact(
            'data',
            'search',
            'date'
        ));
    }

    public function create()
    {
        $this->pastikanBukanAuditor();

        $produks = Produk::all();
        return view('form.steamer.create', compact('produks'));
    }

    public function store(Request $request)
    {
        // Ambil username & nama_produksi
        $username = Auth::user()->username ?? 'User RTM';
        $nama_produksi = session()->has('selected_produksi')
            ? \App\Models\User::where('uuid', session('selected_produksi'))->first()->name
            : 'Produksi RTM';

        $request->validate([
            'date'        => 'required|date',
            'shift'       => 'required',
            'nama_produk' => 'required',
            'catatan'     => 'nullable|array',
            'steaming'    => 'nullable|array',
        ]);

        $data = $request->only(['date', 'shift', 'nama_produk', 'catatan']);
        $data['username']        = $username;
        $data['nama_produksi']   = $nama_produksi;
        $data['status_produksi'] = "0";
        $data['status_spv']      = "0";
        $data['steaming'] = json_encode($request->input('steaming', []), JSON_UNESCAPED_UNICODE);
        $data['catatan'] = json_encode($request->input('catatan', []), JSON_UNESCAPED_UNICODE);

        $steamer = Steamer::create($data);

        // set tgl_update_produksi = created_at +1 jam
        $steamer->update(['tgl_update_produksi' => Carbon::parse($steamer->created_at)->addHour()]);

        // Snapshot Audit dibuat satu kali saat data pertama disimpan.
        $steamer->fresh()->buatSalinanAudit();

        return redirect()->route('steamer.index')
            ->with('success', 'Data Pemeriksaan Pemasakan dengan Steamer berhasil disimpan');
    }

    public function edit(string $uuid)
    {
        abort_if((int) (auth()->user()->type_user ?? -1) === 5, 403, 'Auditor hanya memiliki akses melihat data Audit.');

        $data = Steamer::withoutGlobalScopes()->where('uuid', $uuid)->firstOrFail();
        $isAudit = (bool) $data->is_audit;
        $produks = Produk::all();

        $catatanData = [];

        if (!empty($data->catatan)) {

            $decoded = json_decode($data->catatan, true);

            // format baru
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {

                $catatanData = $decoded;
            } else {

                // format lama
                $catatanData = [
                    [
                        'pukul_awal'  => '',
                        'pukul_akhir' => '',
                        'isi'         => $data->catatan
                    ]
                ];
            }
        }

        $steamingData = !empty($data->steaming) ? json_decode($data->steaming, true) : [];

        return view('form.steamer.edit', compact('data', 'produks', 'steamingData', 'catatanData'));
    }

    public function update(Request $request, string $uuid)
    {
        abort_if((int) (auth()->user()->type_user ?? -1) === 5, 403, 'Auditor hanya memiliki akses melihat data Audit.');

        $steamer = Steamer::withoutGlobalScopes()->where('uuid', $uuid)->firstOrFail();
        $isAudit = (bool) $steamer->is_audit;// Ambil username_updated & nama_produksi
        $username_updated = Auth::user()->username ?? 'User RTM';
        $nama_produksi = session()->has('selected_produksi')
            ? \App\Models\User::where('uuid', session('selected_produksi'))->first()->name
            : 'Produksi RTM';

        $request->validate([
            'date'        => 'required|date',
            'shift'       => 'required',
            'nama_produk' => 'required',
            'catatan'     => 'nullable|array',
            'steaming'    => 'nullable|array',
        ]);

        $data = [
            'date'             => $request->date,
            'shift'            => $request->shift,
            'nama_produk'      => $request->nama_produk,
            'username_updated' => $username_updated,
            'nama_produksi'    => $nama_produksi,
            'steaming'         => json_encode($request->input('steaming', []), JSON_UNESCAPED_UNICODE),
            'catatan'          => json_encode($request->input('catatan', []), JSON_UNESCAPED_UNICODE),
        ];

        // Salin hanya saat data valid siap disimpan; record Audit yang ada dipakai kembali.
        $steamer = \App\Services\AuditRecordService::prepareForUpdate($steamer);
        $isAudit = true;

        $steamer->update($data);

        // update tgl_update_produksi = updated_at +1 jam
        $steamer->update(['tgl_update_produksi' => Carbon::parse($steamer->updated_at)->addHour()]);

        return redirect()->route($isAudit ? 'steamer.audit' : 'steamer.index')
            ->with('success', 'Data Pemeriksaan Pemasakan dengan Steamer berhasil diperbarui');
    }

    public function verification(Request $request)
    {
        $search     = $request->input('search');
        $date = $request->input('date');

        $data = Steamer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                        ->orWhere('username_updated', 'like', "%{$search}%")
                        ->orWhere('nama_produk', 'like', "%{$search}%")
                        ->orWhere('steaming', 'like', "%{$search}%");
                });
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date', $date);
            })
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->all());

        return view('form.steamer.verification', compact('data', 'search', 'date'));
    }

    public function updateVerification(Request $request, $uuid)
    {
        // Validasi input
        $request->validate([
            'status_spv' => 'required|in:1,2',
            'catatan_spv' => 'nullable|string|max:255',
        ]);

        // Cari data berdasarkan UUID
        $steamer = Steamer::where('uuid', $uuid)->firstOrFail();

        // Update status dan catatan
        $steamer->status_spv = $request->status_spv;
        $steamer->catatan_spv = $request->catatan_spv;
        $steamer->nama_spv = Auth::user()->username;
        $steamer->tgl_update_spv = now();
        $steamer->save();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('steamer.index')
            ->with('success', 'Status verifikasi berhasil diperbarui.');
    }

    public function destroy($uuid)
    {
        $steamer = Steamer::where('uuid', $uuid)->firstOrFail();
        $steamer->delete();
        return redirect()->route('steamer.verification')->with('success', 'Steamer berhasil dihapus');
    }

    public function recyclebin()
    {
        $steamer = Steamer::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('form.steamer.recyclebin', compact('steamer'));
    }
    public function restore($uuid)
    {
        $steamer = Steamer::onlyTrashed()->where('uuid', $uuid)->firstOrFail();
        $steamer->restore();

        return redirect()->route('steamer.recyclebin')
            ->with('success', 'Data berhasil direstore.');
    }

    public function deletePermanent($uuid)
    {
        $steamer = Steamer::onlyTrashed()->where('uuid', $uuid)->firstOrFail();
        $steamer->forceDelete();

        return redirect()->route('steamer.recyclebin')
            ->with('success', 'Data berhasil dihapus permanen.');
    }

    public function exportPdf(Request $request)
    {
        require_once base_path('vendor/tecnickcom/tcpdf/tcpdf.php');

        $uuid = $request->uuid;
        if (!$uuid) abort(404, 'UUID tidak ada');

        $steamer = Steamer::where('uuid', $uuid)->firstOrFail();
        $rows = json_decode($steamer->steaming, true) ?? [];

        if (ob_get_length()) ob_end_clean();

        $pdf = new \TCPDF('P', 'mm', 'LEGAL', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetCreator('Sistem');
        $pdf->SetAuthor('QC System');
        $pdf->SetTitle($steamer->nama_produk . ' - ' . $steamer->kode_produksi);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();
        $pdf->SetFont('times', 'I', 7);

        // HEADER
        $pdf->Cell(0, 3, "PT. Charoen Pokphand Indonesia", 0, 1);
        $pdf->Cell(0, 3, "Food Division", 0, 1);
        $pdf->Ln(2);

        $pdf->SetFont('times', 'B', 11);
        $pdf->Cell(0, 7, 'PEMERIKSAAN PEMASAKAN DENGAN STEAMER', 0, 1, 'C');
        $pdf->Ln(4);

        $pdf->SetFont('times', '', 9);
        $tanggal = date('d-m-Y', strtotime($steamer->date));
        $pdf->Cell(20, 5, 'Hari / Tanggal', 0);
        $pdf->Cell(30, 5, ': ' . $tanggal, 0);
        $pdf->Cell(8, 5, 'Shift', 0);
        $pdf->Cell(20, 5, ': ' . $steamer->shift, 0);
        $pdf->Cell(19, 5, 'Nama Produk', 0);
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Cell(3, 5, ':', 0);
        $pdf->MultiCell(80, 5, $steamer->nama_produk, 0, 'L', false, 1);
        // Pecah data per 4 kolom
        $chunks = array_chunk($rows, 4);

        foreach ($chunks as $index => $chunkRows) {
            if ($index > 0) {
                $pdf->Ln();
                // $pdf->AddPage();
            }

            $pdf->SetFont('times', '', 9);
            $pdf->SetFillColor(220, 220, 220);

            // ================= STEAMING =================
            $section_fields = [
                'Kode Produksi' => 'kode_produksi',
                'T. Raw Material (°C)' => 'suhu_rm',
                'Jumlah Tray' => 'jumlah_tray',
                'T. Ruang (°C)' => 'suhu_ruang',
                'T. Produk (°C)' => 'suhu_produk',
                'T. Produk setelah 1 Menit (°C)' => 'suhu_after',
                'Waktu (Menit)' => 'waktu',
                'Keterangan' => 'keterangan'
            ];

            foreach ($section_fields as $label => $key) {

                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    if (isset($chunkRows[$i])) {
                        $value = $chunkRows[$i][$key] ?? '-';
                    } else {
                        $value = '';
                    }
                    $pdf->Cell(37, 5, $value, 1);
                }

                $pdf->Ln();
            }


            // ================= LAMA PROSES =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'LAMA PROSES', 1, 1, 'L', 1);

            $pdf->SetFont('times', '', 9);

            $lama_fields = [
                'Jam Mulai'   => 'jam_mulai',
                'Jam Selesai' => 'jam_selesai'
            ];

            foreach ($lama_fields as $label => $key) {

                $pdf->Cell(45, 5, $label, 1);
                for ($i = 0; $i < 4; $i++) {
                    $value = isset($chunkRows[$i]) ? ($chunkRows[$i][$key] ?? '-') : '';
                    $pdf->Cell(37, 5, $value, 1);
                }

                $pdf->Ln();
            }

            // ================= SENSORI =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'SENSORI', 1, 1, 'L', 1);

            // Pakai font unicode untuk centang silang
            $pdf->SetFont('times', '', 9);

            $sensori_fields = [
                'Kematangan' => 'kematangan',
                'Rasa'       => 'rasa',
                'Aroma'      => 'aroma',
                'Tekstur'    => 'tekstur',
                'Warna'      => 'warna',
            ];

            foreach ($sensori_fields as $label => $key) {

                // Nama parameter
                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    $pdf->SetFont('dejavusans', '', 9);

                    if (isset($chunkRows[$i])) {
                        $val = strtolower(trim($chunkRows[$i]['sensori'][$key] ?? ''));

                        $value = ($val === 'oke') ? '✔' : '✖';
                    } else {
                        $value = '';
                    }

                    $pdf->Cell(37, 5, $value, 1, 0, 'C');
                }
                $pdf->SetFont('times', '', 9);

                $pdf->Ln();
            }

            // ================= PARAF =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'PARAF', 1, 1, 'L', 1);

            $pdf->SetFont('times', '', 9);

            $parafData = [
                'QC'       => $steamer->username ?? '-',
                'Produksi' => $steamer->nama_produksi ?? '-',
            ];

            foreach ($parafData as $label => $value) {

                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    $pdf->Cell(37, 5, isset($chunkRows[$i]) ? $value : '', 1);
                }

                $pdf->Ln();
            }
        }

        $pdf->SetFont('times', 'I', 8);
        $pdf->Cell(193, 5, 'QR 06/02', 0, 1, 'R');

        $pdf->SetFont('times', '', 8);

        // =====================================================
        // CATATAN - HANYA DARI DATA STEAMER YANG DIPILIH
        // =====================================================

        $pdf->Ln(2);

        $pdf->SetFont('times', 'B', 8);
        $pdf->Cell(0, 6, 'Catatan:', 0, 1);

        $pdf->SetFont('times', '', 8);

        // Ambil catatan hanya dari UUID Steamer yang sedang diekspor
        $catatan = trim((string) ($steamer->catatan ?? ''));

        $notes_lines = [];

        if ($catatan !== '') {

            $decoded = json_decode($catatan, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {

                foreach ($decoded as $item) {

                    $isi = trim($item['isi'] ?? '');

                    if ($isi === '') {
                        continue;
                    }

                    $pukul_awal = $item['pukul_awal'] ?? null;
                    $pukul_akhir = $item['pukul_akhir'] ?? null;

                    if ($pukul_awal && $pukul_akhir) {
                        $waktu = "{$pukul_awal} - {$pukul_akhir}";
                    } elseif ($pukul_awal) {
                        $waktu = $pukul_awal;
                    } else {
                        $waktu = null;
                    }

                    $notes_lines[] = $waktu
                        ? "- {$waktu} = {$isi}"
                        : "- {$isi}";
                }
            } else {
                // Jika catatan bukan JSON, cetak sebagai teks biasa
                $notes_lines[] = "- {$catatan}";
            }
        }

        $notes_text = !empty($notes_lines)
            ? implode("\n", $notes_lines)
            : '-';

        $pdf->MultiCell(0, 5, $notes_text, 0, 'L');

        $pdf->Ln(2);

        // === TTD / PARAF ===
        $last = $steamer;
        $qc = User::where('username', $last->username)->first();
        $spv = User::where('username', $last->nama_spv ?? '')->first();
        $produksi_nama = $last->nama_produksi;
        $qc_tgl   = $last->created_at ? $last->created_at->format('d-m-Y H:i') : '-';
        $prod_tgl = $last->tgl_update_produksi ? date('d-m-Y H:i', strtotime($last->tgl_update_produksi)) : '-';
        $spv_tgl  = $last->tgl_update_spv ? date('d-m-Y H:i', strtotime($last->tgl_update_spv)) : '-';

        $barcode_size = 15;
        $y_offset = 5;
        $page_width = $pdf->getPageWidth();
        $margin = 50;
        $usable_width = $page_width - 2 * $margin;
        $gap = ($usable_width - 3 * $barcode_size) / 2;
        $x_positions_centered = [$margin, $margin + $barcode_size + $gap, $margin + 2 * ($barcode_size + $gap)];
        $y_start = $pdf->GetY();

        if ($last->status_spv == 1 && $spv) {
            // QC
            $pdf->SetXY($x_positions_centered[0], $y_start);
            $pdf->Cell($barcode_size, 6, 'Dibuat Oleh', 0, 1, 'C');
            $qc_text = "Jabatan: QC Inspector\nNama: {$qc->name}\nTgl Dibuat: {$qc_tgl}";
            $pdf->write2DBarcode($qc_text, 'QRCODE,L', $x_positions_centered[0], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[0], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "QC Inspector", 0, 'C');

            // Produksi
            $pdf->SetXY($x_positions_centered[1], $y_start);
            $pdf->Cell($barcode_size, 6, 'Diketahui Oleh', 0, 1, 'C');
            $prod_text = "Jabatan: Foreman/Forelady Produksi\nNama: {$produksi_nama}\nTgl Diketahui: {$prod_tgl}";
            $pdf->write2DBarcode($prod_text, 'QRCODE,L', $x_positions_centered[1], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[1], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "Foreman/ Forelady Produksi", 0, 'C');

            // Supervisor
            $pdf->SetXY($x_positions_centered[2], $y_start);
            $pdf->Cell($barcode_size, 6, 'Disetujui Oleh', 0, 1, 'C');
            $spv_name = $spv->name ?? '-';
            $spv_text = "Jabatan: Supervisor QC\nNama: {$spv_name}\nTgl Verifikasi: {$spv_tgl}";
            $pdf->write2DBarcode($spv_text, 'QRCODE,L', $x_positions_centered[2], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[2], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "Supervisor QC", 0, 'C');
        } else {
            $pdf->SetXY($x_positions_centered[2], $y_start + 20);
            $pdf->SetFont('times', '', 10);
            $pdf->SetTextColor(255, 0, 0);
            $pdf->Cell($barcode_size, 6, 'Data belum diverifikasi', 0, 0, 'C');
            $pdf->SetTextColor(0);
        }

        $filename = 'Pemeriksaan Steamer' . $steamer->nama_produk . ' - ' . $tanggal . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    // ======================================================
    // EXPORT KHUSUS DATA AUDIT
    // ======================================================

    public function exportPdfAudit(Request $request)
    {
        require_once base_path('vendor/tecnickcom/tcpdf/tcpdf.php');

        $uuid = $request->uuid;
        if (!$uuid) abort(404, 'UUID tidak ada');

        $steamer = Steamer::auditData()->where('uuid', $uuid)->firstOrFail();
        $rows = json_decode($steamer->steaming, true) ?? [];

        if (ob_get_length()) ob_end_clean();

        $pdf = new \TCPDF('P', 'mm', 'LEGAL', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetCreator('Sistem');
        $pdf->SetAuthor('QC System');
        $pdf->SetTitle($steamer->nama_produk . ' - ' . $steamer->kode_produksi);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();
        $pdf->SetFont('times', 'I', 7);

        // HEADER
        $pdf->Cell(0, 3, "PT. Charoen Pokphand Indonesia", 0, 1);
        $pdf->Cell(0, 3, "Food Division", 0, 1);
        $pdf->Ln(2);

        $pdf->SetFont('times', 'B', 11);
        $pdf->Cell(0, 7, 'PEMERIKSAAN PEMASAKAN DENGAN STEAMER', 0, 1, 'C');
        $pdf->Ln(4);

        $pdf->SetFont('times', '', 9);
        $tanggal = date('d-m-Y', strtotime($steamer->date));
        $pdf->Cell(20, 5, 'Hari / Tanggal', 0);
        $pdf->Cell(30, 5, ': ' . $tanggal, 0);
        $pdf->Cell(8, 5, 'Shift', 0);
        $pdf->Cell(20, 5, ': ' . $steamer->shift, 0);
        $pdf->Cell(19, 5, 'Nama Produk', 0);
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Cell(3, 5, ':', 0);
        $pdf->MultiCell(80, 5, $steamer->nama_produk, 0, 'L', false, 1);
        // Pecah data per 4 kolom
        $chunks = array_chunk($rows, 4);

        foreach ($chunks as $index => $chunkRows) {
            if ($index > 0) {
                $pdf->Ln();
                // $pdf->AddPage();
            }

            $pdf->SetFont('times', '', 9);
            $pdf->SetFillColor(220, 220, 220);

            // ================= STEAMING =================
            $section_fields = [
                'Kode Produksi' => 'kode_produksi',
                'T. Raw Material (°C)' => 'suhu_rm',
                'Jumlah Tray' => 'jumlah_tray',
                'T. Ruang (°C)' => 'suhu_ruang',
                'T. Produk (°C)' => 'suhu_produk',
                'T. Produk setelah 1 Menit (°C)' => 'suhu_after',
                'Waktu (Menit)' => 'waktu',
                'Keterangan' => 'keterangan'
            ];

            foreach ($section_fields as $label => $key) {

                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    if (isset($chunkRows[$i])) {
                        $value = $chunkRows[$i][$key] ?? '-';
                    } else {
                        $value = '';
                    }
                    $pdf->Cell(37, 5, $value, 1);
                }

                $pdf->Ln();
            }


            // ================= LAMA PROSES =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'LAMA PROSES', 1, 1, 'L', 1);

            $pdf->SetFont('times', '', 9);

            $lama_fields = [
                'Jam Mulai'   => 'jam_mulai',
                'Jam Selesai' => 'jam_selesai'
            ];

            foreach ($lama_fields as $label => $key) {

                $pdf->Cell(45, 5, $label, 1);
                for ($i = 0; $i < 4; $i++) {
                    $value = isset($chunkRows[$i]) ? ($chunkRows[$i][$key] ?? '-') : '';
                    $pdf->Cell(37, 5, $value, 1);
                }

                $pdf->Ln();
            }

            // ================= SENSORI =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'SENSORI', 1, 1, 'L', 1);

            // Pakai font unicode untuk centang silang
            $pdf->SetFont('times', '', 9);

            $sensori_fields = [
                'Kematangan' => 'kematangan',
                'Rasa'       => 'rasa',
                'Aroma'      => 'aroma',
                'Tekstur'    => 'tekstur',
                'Warna'      => 'warna',
            ];

            foreach ($sensori_fields as $label => $key) {

                // Nama parameter
                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    $pdf->SetFont('dejavusans', '', 9);

                    if (isset($chunkRows[$i])) {
                        $val = strtolower(trim($chunkRows[$i]['sensori'][$key] ?? ''));

                        $value = ($val === 'oke') ? '✔' : '✖';
                    } else {
                        $value = '';
                    }

                    $pdf->Cell(37, 5, $value, 1, 0, 'C');
                }
                $pdf->SetFont('times', '', 9);

                $pdf->Ln();
            }

            // ================= PARAF =================
            $pdf->SetFont('times', 'B', 9);
            $pdf->Cell(45, 5, 'PARAF', 1, 1, 'L', 1);

            $pdf->SetFont('times', '', 9);

            $parafData = [
                'QC'       => $steamer->username ?? '-',
                'Produksi' => $steamer->nama_produksi ?? '-',
            ];

            foreach ($parafData as $label => $value) {

                $pdf->Cell(45, 5, $label, 1);

                for ($i = 0; $i < 4; $i++) {
                    $pdf->Cell(37, 5, isset($chunkRows[$i]) ? $value : '', 1);
                }

                $pdf->Ln();
            }
        }

        $pdf->SetFont('times', 'I', 8);
        $pdf->Cell(193, 5, 'QR 06/02', 0, 1, 'R');

        $pdf->SetFont('times', '', 8);
        // === CATATAN ===
        // === CATATAN ===
        $all_notes = Steamer::auditData()->whereDate('date', $steamer->date)
            ->pluck('catatan')
            ->filter(fn($v) => !is_null($v) && trim((string)$v) !== '')
            ->toArray();

        $notes_lines = [];
        foreach ($all_notes as $catatan) {
            $catatan = trim((string)$catatan);
            if (empty($catatan)) continue;

            $decoded = json_decode($catatan, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                foreach ($decoded as $item) {
                    $isi = trim($item['isi'] ?? '');
                    if (empty($isi)) continue;

                    $pukul_awal  = $item['pukul_awal']  ?? null;
                    $pukul_akhir = $item['pukul_akhir'] ?? null;

                    if ($pukul_awal && $pukul_akhir) {
                        $waktu = "{$pukul_awal} - {$pukul_akhir}";
                    } elseif ($pukul_awal) {
                        $waktu = $pukul_awal;
                    } else {
                        $waktu = null;
                    }

                    $notes_lines[] = $waktu ? "- {$waktu} = {$isi}" : "- {$isi}";
                }
            } else {
                $notes_lines[] = "- {$catatan}";
            }
        }

        $notes_text = !empty($notes_lines) ? implode("\n", $notes_lines) : '-';

        $pdf->Ln(2);
        $pdf->SetFont('times', 'B', 8);
        $pdf->Cell(0, 6, 'Catatan:', 0, 1);
        $pdf->SetFont('times', '', 8);
        $pdf->MultiCell(0, 5, $notes_text, 0, 'L');

        $pdf->Ln(2);
        // === TTD / PARAF ===
        $last = $steamer;
        $qc = User::where('username', $last->username)->first();
        $spv = User::where('username', $last->nama_spv ?? '')->first();
        $produksi_nama = $last->nama_produksi;
        $qc_tgl   = $last->created_at ? $last->created_at->format('d-m-Y H:i') : '-';
        $prod_tgl = $last->tgl_update_produksi ? date('d-m-Y H:i', strtotime($last->tgl_update_produksi)) : '-';
        $spv_tgl  = $last->tgl_update_spv ? date('d-m-Y H:i', strtotime($last->tgl_update_spv)) : '-';

        $barcode_size = 15;
        $y_offset = 5;
        $page_width = $pdf->getPageWidth();
        $margin = 50;
        $usable_width = $page_width - 2 * $margin;
        $gap = ($usable_width - 3 * $barcode_size) / 2;
        $x_positions_centered = [$margin, $margin + $barcode_size + $gap, $margin + 2 * ($barcode_size + $gap)];
        $y_start = $pdf->GetY();

        if ($last->status_spv == 1 && $spv) {
            // QC
            $pdf->SetXY($x_positions_centered[0], $y_start);
            $pdf->Cell($barcode_size, 6, 'Dibuat Oleh', 0, 1, 'C');
            $qc_text = "Jabatan: QC Inspector\nNama: {$qc->name}\nTgl Dibuat: {$qc_tgl}";
            $pdf->write2DBarcode($qc_text, 'QRCODE,L', $x_positions_centered[0], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[0], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "QC Inspector", 0, 'C');

            // Produksi
            $pdf->SetXY($x_positions_centered[1], $y_start);
            $pdf->Cell($barcode_size, 6, 'Diketahui Oleh', 0, 1, 'C');
            $prod_text = "Jabatan: Foreman/Forelady Produksi\nNama: {$produksi_nama}\nTgl Diketahui: {$prod_tgl}";
            $pdf->write2DBarcode($prod_text, 'QRCODE,L', $x_positions_centered[1], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[1], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "Foreman/ Forelady Produksi", 0, 'C');

            // Supervisor
            $pdf->SetXY($x_positions_centered[2], $y_start);
            $pdf->Cell($barcode_size, 6, 'Disetujui Oleh', 0, 1, 'C');
            $spv_name = $spv->name ?? '-';
            $spv_text = "Jabatan: Supervisor QC\nNama: {$spv_name}\nTgl Verifikasi: {$spv_tgl}";
            $pdf->write2DBarcode($spv_text, 'QRCODE,L', $x_positions_centered[2], $y_start + $y_offset, $barcode_size, $barcode_size, null, 'N');
            $pdf->SetXY($x_positions_centered[2], $y_start + $y_offset + $barcode_size);
            $pdf->MultiCell($barcode_size, 5, "Supervisor QC", 0, 'C');
        } else {
            $pdf->SetXY($x_positions_centered[2], $y_start + 20);
            $pdf->SetFont('times', '', 10);
            $pdf->SetTextColor(255, 0, 0);
            $pdf->Cell($barcode_size, 6, 'Data belum diverifikasi', 0, 0, 'C');
            $pdf->SetTextColor(0);
        }

        $filename = 'Pemeriksaan Steamer' . $steamer->nama_produk . ' - ' . $tanggal . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }
}
