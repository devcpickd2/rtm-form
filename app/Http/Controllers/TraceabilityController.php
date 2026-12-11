<?php

namespace App\Http\Controllers;

use App\Services\TraceabilityService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TraceabilityController extends Controller
{
    /**
     * Halaman pencarian Traceability.
     */
    public function index(Request $request, TraceabilityService $service)
    {
        $validated = $request->validate([
            'mode'            => ['nullable', 'in:actual,audit'],
            'product'         => ['nullable', 'string', 'max:150'],
            'production_code' => ['nullable', 'string', 'max:150'],
            'date'            => ['nullable', 'date'],
            // Tetap menerima parameter pencarian versi sebelumnya.
            'keyword'         => ['nullable', 'string', 'max:150'],
            'date_from'       => ['nullable', 'date'],
            'date_to'         => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'mode.in' => 'Mode Traceability tidak valid.',
            'product.max' => 'Nama produk maksimal 150 karakter.',
            'production_code.max' => 'Kode produksi maksimal 150 karakter.',
            'date_to.after_or_equal' => 'Tanggal sampai tidak boleh lebih kecil dari tanggal mulai.',
        ]);

        $mode = $validated['mode'] ?? 'actual';

        $filters = [
            'mode'            => $mode,
            'product'         => trim($validated['product'] ?? ''),
            'production_code' => trim($validated['production_code'] ?? ''),
            'date'            => $validated['date'] ?? null,

            // Kompatibilitas dengan pencarian versi sebelumnya.
            'keyword'         => trim($validated['keyword'] ?? ''),
            'date_from'       => $validated['date_from'] ?? null,
            'date_to'         => $validated['date_to'] ?? null,
        ];

        $hasSearched = (
            $filters['product'] !== '' ||
            $filters['production_code'] !== '' ||
            !empty($filters['date']) ||
            $filters['keyword'] !== '' ||
            !empty($filters['date_from']) ||
            !empty($filters['date_to'])
        );

        $results = $hasSearched
            ? $service->search($filters)
            : collect();

        return view('traceability.index', [
            'results'     => $results,
            'filters'     => $filters,
            'mode'        => $mode,
            'hasSearched' => $hasSearched,
        ]);
    }

    /**
     * Mengambil detail data sesuai mode Traceability.
     */
    public function detail(
        Request $request,
        string $module,
        string $id,
        TraceabilityService $service
    ) {
        $validated = $request->validate([
            'mode' => ['nullable', 'in:actual,audit'],
        ]);

        $mode = $validated['mode'] ?? 'actual';

        try {
            $detail = $service->getFormDetails($module, $id, $mode);

            return response()->json([
                'success' => true,
                'data' => $detail,
            ]);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            throw $e;

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'Data Traceability tidak ditemukan.');

        } catch (\InvalidArgumentException $e) {
            abort(404, 'Modul Traceability tidak ditemukan.');
        }
    }
}
