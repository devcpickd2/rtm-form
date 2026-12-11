<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cooking;
use App\Models\Disposisi;
use App\Models\Gmp;
use App\Models\Gramasi;
use App\Models\Institusi;
use App\Models\Iqf;
use App\Models\Kebersihan_ruang;
use App\Models\Kekuatan_magnet;
use App\Models\Kontaminasi;
use App\Models\Mesin;
use App\Models\Metal;
use App\Models\Noodle;
use App\Models\Pengemasan;
use App\Models\Premix;
use App\Models\Reject;
use App\Models\Repack;
use App\Models\Rice;
use App\Models\Sanitasi;
use App\Models\Sortasi;
use App\Models\Steamer;
use App\Models\Suhu;
use App\Models\Tahapan;
use App\Models\Thawing;
use App\Models\Thermometer;
use App\Models\Thumbling;
use App\Models\Timbangan;
use App\Models\Verifikasi_magnet;
use App\Models\Verifikasi_sanitasi;
use App\Models\Xray;
use App\Models\Yoshinoya;

class ApprovalProduksiController extends Controller
{
    private const MODELS = [
        'cooking' => Cooking::class,
        'disposisi' => Disposisi::class,
        'gmp' => Gmp::class,
        'gramasi' => Gramasi::class,
        'institusi' => Institusi::class,
        'iqf' => Iqf::class,
        'kebersihan_ruang' => Kebersihan_ruang::class,
        'kekuatan_magnet' => Kekuatan_magnet::class,
        'kontaminasi' => Kontaminasi::class,
        'mesin' => Mesin::class,
        'metal' => Metal::class,
        'noodle' => Noodle::class,
        'pengemasan' => Pengemasan::class,
        'premix' => Premix::class,
        'reject' => Reject::class,
        'repack' => Repack::class,
        'rice' => Rice::class,
        'sanitasi' => Sanitasi::class,
        'sortasi' => Sortasi::class,
        'steamer' => Steamer::class,
        'suhu' => Suhu::class,
        'tahapan' => Tahapan::class,
        'thawing' => Thawing::class,
        'thermometer' => Thermometer::class,
        'thumbling' => Thumbling::class,
        'timbangan' => Timbangan::class,
        'verifikasi_magnet' => Verifikasi_magnet::class,
        'verifikasi_sanitasi' => Verifikasi_sanitasi::class,
        'xray' => Xray::class,
        'yoshinoya' => Yoshinoya::class,
    ];

    public static function supports(string $module): bool
    {
        return array_key_exists($module, self::MODELS);
    }

    public static function modelFor(string $module): ?string
    {
        return self::MODELS[$module] ?? null;
    }

    public function approve(Request $request, string $uuid)
    {
        $module = (string) $request->route('module');
        $user = $request->user();

        abort_unless(
            $user && in_array((int) $user->type_user, [0, 3], true),
            403,
            'Hanya Admin dan Produksi yang dapat menyetujui data.'
        );

        $modelClass = self::MODELS[$module] ?? abort(404, 'Modul persetujuan tidak ditemukan.');

        $updated = DB::transaction(function () use ($modelClass, $uuid) {
            $record = $modelClass::where('uuid', $uuid)
                ->lockForUpdate()
                ->firstOrFail();

            // Persetujuan hanya berlaku untuk data operasional, bukan snapshot Audit.
            abort_if(
                (bool) $record->getAttribute('is_audit'),
                403,
                'Data Audit tidak dapat disetujui melalui menu operasional.'
            );

            if ((string) $record->getAttribute('status_produksi') === '1') {
                return false;
            }

            $record->setAttribute('status_produksi', '1');
            $record->save();

            return true;
        });

        return redirect()
            ->route($module . '.index')
            ->with(
                $updated ? 'success' : 'info',
                $updated
                    ? 'Data berhasil disetujui oleh Produksi.'
                    : 'Data ini sudah disetujui sebelumnya.'
            );
    }
}
