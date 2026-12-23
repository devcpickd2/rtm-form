<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BulkVerificationController extends Controller
{
    /**
     * Verifikasi massal untuk seluruh menu yang memiliki updateVerification().
     * Hak akses mengikuti fitur Multiple Verification pada menu Suhu.
     */
    public function update(Request $request)
    {
        abort_unless(
            Auth::check() && in_array((int) Auth::user()->type_user, [0, 2, 8], true),
            403,
            'Anda tidak memiliki hak untuk melakukan Multiple Verification.'
        );

        $module = (string) $request->route('module');
        abort_unless(preg_match('/^[a-z][a-z0-9_]*$/', $module), 404);

        $validated = $request->validate([
            'date_start'  => ['required', 'date'],
            'date_end'    => ['required', 'date', 'after_or_equal:date_start'],
            'status_spv'  => ['required', 'in:1,2'],
            'catatan_spv' => ['nullable', 'string', 'max:255'],
        ], [
            'date_start.required' => 'Tanggal mulai wajib diisi.',
            'date_end.required' => 'Tanggal sampai wajib diisi.',
            'date_end.after_or_equal' => 'Tanggal sampai harus sama atau setelah tanggal mulai.',
            'status_spv.required' => 'Status verifikasi wajib dipilih.',
        ]);

        // Konvensi nama model pada proyek: App\\Models\\{NamaMenu}.
        $modelClass = 'App\\Models\\' . ucfirst($module);
        abort_unless(class_exists($modelClass), 404, 'Model menu tidak ditemukan.');

        $model = new $modelClass();
        $table = $model->getTable();

        abort_unless(
            Schema::hasColumn($table, 'date') &&
            Schema::hasColumn($table, 'status_spv') &&
            Schema::hasColumn($table, 'status_produksi'),
            404,
            'Menu ini belum mendukung Multiple Verification atau belum memiliki status approval Produksi.'
        );

        $query = $modelClass::query()
            ->whereBetween('date', [$validated['date_start'], $validated['date_end']])
            ->where('status_produksi', '1')
            // Data yang sudah Verified tidak diproses ulang.
            ->where(function ($statusQuery) {
                $statusQuery->whereNull('status_spv')
                    ->orWhere('status_spv', '!=', 1);
            });

        // Global scope model akan memilih data sesuai session mode:
        // normal = operasional; audit = snapshot audit + sumber yang belum disalin.

        $records = $query->get();

        if ($records->isEmpty()) {
            return redirect()->route($module . '.index')
                ->with('error', 'Tidak ada data yang perlu diverifikasi pada rentang tanggal tersebut.');
        }

        $jumlah = $records->count();
        $now = now();
        $username = Auth::user()->username ?? Auth::user()->name ?? 'User';

        DB::transaction(function () use ($records, $validated, $table, $username, $now) {
            $hasCatatan = Schema::hasColumn($table, 'catatan_spv');
            $hasNamaSpv = Schema::hasColumn($table, 'nama_spv');
            $hasTanggalUpdate = Schema::hasColumn($table, 'tgl_update_spv');

            foreach ($records as $record) {
                if (session('is_auditor') && ! (bool) $record->is_audit) {
                    // Baris operasional tanpa snapshot memang ditampilkan sebagai
                    // fallback di Mode Audit. Buat snapshot lebih dulu agar aksi
                    // verifikasi tidak mengubah data operasional asli.
                    if (method_exists($record, 'buatSalinanAudit')) {
                        $record->buatSalinanAudit();
                    } elseif (method_exists($record, 'copyToAudit')) {
                        $record->copyToAudit();
                    } else {
                        throw new \RuntimeException(
                            'Model ini belum mendukung pembuatan salinan Audit.'
                        );
                    }

                    $record = $record->newQueryWithoutScopes()
                        ->where('source_uuid', $record->getKey())
                        ->where('is_audit', true)
                        ->firstOrFail();
                }

                $record->status_spv = (int) $validated['status_spv'];

                if ($hasCatatan) {
                    $record->catatan_spv = $validated['catatan_spv'] ?? null;
                }
                if ($hasNamaSpv) {
                    $record->nama_spv = $username;
                }
                if ($hasTanggalUpdate) {
                    $record->tgl_update_spv = $now;
                }

                $record->save();
            }
        });

        $rentang = \Carbon\Carbon::parse($validated['date_start'])->format('d-m-Y')
            . ' sampai ' .
            \Carbon\Carbon::parse($validated['date_end'])->format('d-m-Y');

        $pesan = (int) $validated['status_spv'] === 1
            ? "{$jumlah} data berhasil diverifikasi dari {$rentang}."
            : "{$jumlah} data berhasil dikembalikan untuk revisi dari {$rentang}.";

        return redirect()->route($module . '.index')->with('success', $pesan);
    }
}
