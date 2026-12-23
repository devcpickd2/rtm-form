<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Mode normal hanya menampilkan data operasional.
 * Mode Audit hanya menampilkan salinan audit.
 *
 * Mode Audit aktif jika:
 * 1. User memiliki type_user = 5 (Auditor).
 * 2. Session SSO is_auditor bernilai true.
 */
class AuditModeScope
{
    public static function apply(Builder $query): void
    {
        $model = $query->getModel();
        $auditColumn = $model->qualifyColumn('is_audit');

        // Deteksi akun Auditor lokal
        $isAuditorByRole = Auth::check()
            && (int) Auth::user()->type_user === 5;

        // Deteksi Mode Audit dari SSO
        $isAuditorBySession = (bool) session('is_auditor', false);

        // Salah satu kondisi terpenuhi, aktifkan Mode Audit
        $isAuditor = $isAuditorByRole || $isAuditorBySession;

        if ($isAuditor) {
            $query->where($auditColumn, 1);
            return;
        }

        // Mode normal
        $query->where(function (Builder $q) use ($auditColumn) {
            $q->where($auditColumn, 0)
                ->orWhereNull($auditColumn);
        });
    }
}
