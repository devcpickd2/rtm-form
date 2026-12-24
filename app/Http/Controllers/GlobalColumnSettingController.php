<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GlobalColumnSettingController extends Controller
{
    private const MODULES = [
        'suhu' => 'Suhu',
        'sanitasi' => 'Sanitasi',
        'kebersihan_ruang' => 'Kebersihan Ruang',
        'gmp' => 'GMP',
        'verifikasi_sanitasi' => 'Verifikasi Sanitasi',
        'premix' => 'Premix',
        'institusi' => 'Institusi',
        'timbangan' => 'Timbangan',
        'thermometer' => 'Thermometer',
        'sortasi' => 'Sortasi',
        'thawing' => 'Thawing',
        'yoshinoya' => 'Yoshinoya',
        'steamer' => 'Steamer',
        'thumbling' => 'Thumbling',
        'rice' => 'Rice',
        'noodle' => 'Noodle',
        'cooking' => 'Cooking',
        'kontaminasi' => 'Kontaminasi',
        'xray' => 'X-Ray',
        'metal' => 'Metal Detector',
        'tahapan' => 'Tahapan',
        'gramasi' => 'Gramasi',
        'iqf' => 'IQF',
        'pengemasan' => 'Pengemasan',
        'mesin' => 'Mesin',
        'disposisi' => 'Disposisi',
        'repack' => 'Repack',
        'reject' => 'Reject',
        'pemusnahan' => 'Pemusnahan',
        'retur' => 'Retur',
        'retain' => 'Retain',
        'sample_bulanan' => 'Sample Bulanan',
        'cold_storage' => 'Cold Storage',
        'sample_retain' => 'Sample Retain',
        'submission' => 'Submission',
        'sekunder' => 'Sekunder',
        'estafet' => 'Estafet',
        'inventaris' => 'Inventaris',
        'memo' => 'Memo',
        'daging' => 'Daging',
        'kekuatan_magnet' => 'Kekuatan Magnet',
        'verifikasi_magnet' => 'Verifikasi Magnet',
        'departemen' => 'Departemen',
        'plant' => 'Plant',
        'produk' => 'Produk',
        'listpremix' => 'List Premix',
        'listinstitusi' => 'List Institusi',
        'produksi' => 'Produksi',
        'pendukung' => 'Pendukung'
    ];

    private function adminOnly(): void
    {
        abort_unless(auth()->check() && (int) auth()->user()->type_user === 0, 403);
    }

    public function index()
    {
        $this->adminOnly();
        return view('global-column-settings.index', ['modules' => self::MODULES]);
    }

    public function get(Request $request)
    {
        $this->adminOnly();
        $module = $request->validate(['module' => 'required|string|in:' . implode(',', array_keys(self::MODULES))])['module'];
        return response()->json(DB::table('menu_column_settings')->where('module', $module)->orderBy('sort_order')->get());
    }

    public function publicSettings(Request $request)
    {
        $module = $request->validate(['module' => 'required|string|in:' . implode(',', array_keys(self::MODULES))])['module'];
        return response()->json(DB::table('menu_column_settings')->where('module', $module)->orderBy('sort_order')->get());
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'module' => 'required|string|in:' . implode(',', array_keys(self::MODULES)),
            'columns' => 'required|array',
            'columns.*.key' => 'required|string|max:190',
            'columns.*.label' => 'required|string|max:190',
            'columns.*.position' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($data) {

            foreach ($data['columns'] as $column) {

                DB::table('menu_column_settings')->insertOrIgnore([
                    'module' => $data['module'],
                    'column_key' => $column['key'],
                    'column_label' => $column['label'],
                    'is_visible' => 1,
                    'sort_order' => $column['position'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json([
            'ok' => true,
            'message' => 'Registrasi kolom berhasil.'
        ]);
    }

    public function save(Request $request)
    {
        $this->adminOnly();
        $data = $request->validate([
            'module' => 'required|string|in:' . implode(',', array_keys(self::MODULES)),
            'columns' => 'required|array',
            'columns.*.key' => 'required|string|max:190',
            'columns.*.label' => 'required|string|max:190',
            'columns.*.visible' => 'required|boolean',
            'columns.*.position' => 'required|integer|min:0',
        ]);
        foreach ($data['columns'] as $column) {
            DB::table('menu_column_settings')->updateOrInsert(
                ['module' => $data['module'], 'column_key' => $column['key']],
                [
                    'column_label' => $column['label'],
                    'is_visible' => $column['visible'],
                    'sort_order' => $column['position'],
                    'updated_by' => auth()->id(),
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );
        }
        return response()->json(['message' => 'Pengaturan kolom berhasil disimpan.']);
    }
}
