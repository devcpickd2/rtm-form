<?php

namespace App\Http\Middleware;

use App\Http\Controllers\ApprovalProduksiController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProductionApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        // Penguncian approval Produksi diberlakukan khusus untuk SPV QC.
        if ((int) $user->type_user !== 2) {
            return $next($request);
        }

        $module = (string) $request->route('module');
        $uuid = (string) $request->route('uuid');
        $modelClass = ApprovalProduksiController::modelFor($module);

        abort_unless($modelClass, 404, 'Modul tidak ditemukan.');

        $record = $modelClass::where('uuid', $uuid)->firstOrFail();

        abort_if(
            (bool) $record->getAttribute('is_audit'),
            403,
            'Data Audit tidak dapat diverifikasi melalui menu operasional.'
        );

        abort_unless(
            (string) $record->getAttribute('status_produksi') === '1',
            403,
            'Data belum disetujui oleh Produksi. Verifikasi SPV belum dapat dilakukan.'
        );

        return $next($request);
    }
}
