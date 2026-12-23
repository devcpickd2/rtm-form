
<?php

use Illuminate\Support\Facades\Route;

if (!function_exists('registerFormRoutes')) {
    function registerFormRoutes(string $prefix, string $controller): void
    {
        // ROUTE KHUSUS HARUS DIDAFTARKAN DULU
        Route::prefix($prefix)->name("$prefix.")->group(function () use ($controller, $prefix) {

            // Persetujuan Produksi untuk modul yang memiliki status_produksi.
            if (\App\Http\Controllers\ApprovalProduksiController::supports($prefix)) {
                Route::post('setujui/{uuid}', [\App\Http\Controllers\ApprovalProduksiController::class, 'approve'])
                    ->defaults('module', $prefix)
                    ->name('setujui');
            }

            if (method_exists($controller, 'verification')) {
                Route::get('verification', [$controller, 'verification'])
                    ->name('verification');
            }

            if (method_exists($controller, 'updateVerification')) {
                // Bulk route must be registered before verification/{uuid}.
                Route::put('verification/bulk', [\App\Http\Controllers\BulkVerificationController::class, 'update'])
                    ->defaults('module', $prefix)
                    ->middleware('auth')
                    ->name('verification.bulk');

                Route::put('verification/{uuid}', [$controller, 'updateVerification'])
                    ->defaults('module', $prefix)
                    ->middleware([
                        'auth',
                        \App\Http\Middleware\EnsureProductionApproved::class,
                    ])
                    ->name('verification.update');
            }

            // ROUTE AUDIT
            if (method_exists($controller, 'auditIndex')) {
                Route::get('audit-data', [$controller, 'auditIndex'])
                    ->name('audit');
            }

            if (method_exists($controller, 'copyToAudit')) {
                Route::post('copy-to-audit/{uuid}', [$controller, 'copyToAudit'])
                    ->name('copy-to-audit');
            }

            
            // EXPORT PDF OPERASIONAL
            if (method_exists($controller, 'exportPdf')) {
                Route::get('export-pdf', [$controller, 'exportPdf'])
                    ->name('exportPdf');
            }

            // EXPORT PDF AUDIT
            if (method_exists($controller, 'exportPdfAudit')) {
                Route::get('export-pdf-audit', [$controller, 'exportPdfAudit'])->name('exportPdfAudit');
            } elseif (method_exists($controller, 'exportPdf')) {
                // Fallback: model dengan AuditModeScope otomatis membatasi data auditor ke is_audit=1.
                Route::get('export-pdf-audit', [$controller, 'exportPdf'])->name('exportPdfAudit');
            }

            // EXPORT EXCEL OPERASIONAL
            if (method_exists($controller, 'exportExcel')) {
                Route::get('export-excel', [$controller, 'exportExcel'])
                    ->name('exportExcel');
            }

            // EXPORT EXCEL AUDIT
            if (method_exists($controller, 'exportExcelAudit')) {
                Route::get('export-excel-audit', [$controller, 'exportExcelAudit'])->name('exportExcelAudit');
            } elseif (method_exists($controller, 'exportExcel')) {
                // Fallback mengikuti AuditModeScope pada model saat akun auditor aktif.
                Route::get('export-excel-audit', [$controller, 'exportExcel'])->name('exportExcelAudit');
            }

            // EXPORT OPERASIONAL (JIKA MENGGUNAKAN METHOD export)
            if (method_exists($controller, 'export')) {
                Route::get('export', [$controller, 'export'])
                    ->name('export');
            }

            // EXPORT AUDIT (JIKA DIPERLUKAN)
            if (method_exists($controller, 'exportAudit')) {
                Route::get('export-audit', [$controller, 'exportAudit'])
                    ->name('exportAudit');
            }

        });

        // RESOURCE TERAKHIR
        Route::resource($prefix, $controller)
            ->parameters([$prefix => 'uuid']);
    }
}

if (!function_exists('registerRecycleRoutes')) {
    function registerRecycleRoutes(string $prefix, string $controller): void
    {
        Route::prefix($prefix)->name("$prefix.")->group(function () use ($controller) {

            if (method_exists($controller, 'recyclebin')) {
                Route::get('recycle-bin', [$controller, 'recyclebin'])
                    ->name('recyclebin');
            }

            if (method_exists($controller, 'restore')) {
                Route::post('restore/{uuid}', [$controller, 'restore'])
                    ->name('restore');
            }

            if (method_exists($controller, 'deletePermanent')) {
                Route::delete('delete-permanent/{uuid}', [$controller, 'deletePermanent'])
                    ->name('deletePermanent');
            }
        });
    }
}
