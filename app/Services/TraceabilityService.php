<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class TraceabilityService
{
    /**
     * Cache kolom tabel.
     */
    private array $columnCache = [];

    /**
     * Alias kolom kode produksi.
     */
    private array $productionCodeColumns = [
        'kode_produksi',
        'production_code',
        'production_number',
    ];

    /**
     * Alias kolom nama produk.
     */
    private array $productColumns = [
        'nama_produk',
        'product',
        'product_name',
        'jenis_produk',
        'nama_bahan',
        'saus',
        'nama_premix',
        'description',
    ];

    /**
     * Pencarian data lintas modul.
     */
    public function search(array $filters): \Illuminate\Support\Collection
    {
        $mode = ($filters['mode'] ?? 'actual') === 'audit'
            ? 'audit'
            : 'actual';

        $product = trim($filters['product'] ?? '');
        $productionCode = trim($filters['production_code'] ?? '');
        $keyword = trim($filters['keyword'] ?? '');

        $date = $filters['date'] ?? null;
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $hasFilter = (
            $product !== '' ||
            $productionCode !== '' ||
            $keyword !== '' ||
            !empty($date) ||
            !empty($dateFrom) ||
            !empty($dateTo)
        );

        if (!$hasFilter) {
            return collect();
        }

        $modules = config('traceability.modules', []);
        $groupedResults = collect();

        foreach ($modules as $moduleKey => $moduleConfig) {

            $modelClass = $moduleConfig['model'] ?? null;

            if (!$modelClass || !class_exists($modelClass)) {
                continue;
            }

            /** @var Model $model */
            $model = new $modelClass();

            $table = $model->getTable();
            $primaryKey = $model->getKeyName();

            $availableColumns = $this->getTableColumns($table);

            if (!in_array($primaryKey, $availableColumns, true)) {
                continue;
            }

            /*
             * Wajib memiliki kolom is_audit.
             * Tabel tanpa kolom ini tidak dimasukkan agar data
             * aktual dan audit tidak tercampur.
             */
            if (!in_array('is_audit', $availableColumns, true)) {
                continue;
            }

            /*
             * Kolom tanggal.
             */
            $configuredDateColumn = $moduleConfig['date_column'] ?? null;

            $dateColumn = (
                $configuredDateColumn &&
                in_array($configuredDateColumn, $availableColumns, true)
            ) ? $configuredDateColumn : null;

            if (
                (!empty($date) || !empty($dateFrom) || !empty($dateTo))
                && !$dateColumn
            ) {
                continue;
            }

            /*
             * Kolom pencarian yang tersedia pada tabel.
             */
            $configuredSearchColumns = $moduleConfig['search_columns'] ?? [];

            $searchColumns = array_values(array_filter(
                $configuredSearchColumns,
                fn ($column) => in_array($column, $availableColumns, true)
            ));

            $productSearchColumns = array_values(array_intersect(
                $searchColumns,
                $this->productColumns
            ));

            $codeSearchColumns = array_values(array_intersect(
                $searchColumns,
                $this->productionCodeColumns
            ));

            /*
             * Kompatibilitas dengan pencarian keyword lama.
             */
            $legacySearchColumns = $searchColumns;

            /*
             * Jika filter produk/kode digunakan tetapi modul
             * tidak mempunyai kolom pencarian yang sesuai,
             * lewati modul tersebut.
             */
            if ($product !== '' && empty($productSearchColumns)) {
                continue;
            }

            if ($productionCode !== '' && empty($codeSearchColumns)) {
                continue;
            }

            if ($keyword !== '' && empty($legacySearchColumns)) {
                continue;
            }

            $query = $model->newQuery();

            /*
             * Filter mode:
             * actual = is_audit 0 atau NULL
             * audit  = is_audit 1
             */
            if ($mode === 'audit') {
                $query->where('is_audit', true);
            } else {
                $query->where(function ($q) {
                    $q->where('is_audit', false)
                      ->orWhereNull('is_audit');
                });
            }

            /*
             * Filter nama produk.
             * Setiap kata harus ditemukan pada salah satu kolom produk.
             */
            if ($product !== '') {
                $this->applyTokenSearch(
                    $query,
                    $productSearchColumns,
                    $product
                );
            }

            /*
             * Filter kode produksi.
             */
            if ($productionCode !== '') {
                $this->applyTokenSearch(
                    $query,
                    $codeSearchColumns,
                    $productionCode
                );
            }

            /*
             * Pencarian keyword versi sebelumnya.
             */
            if ($keyword !== '') {
                $this->applyTokenSearch(
                    $query,
                    $legacySearchColumns,
                    $keyword
                );
            }

            /*
             * Filter tanggal tunggal.
             */
            if ($dateColumn && $date) {
                $query->whereDate($dateColumn, $date);
            }

            /*
             * Kompatibilitas filter rentang tanggal lama.
             */
            if ($dateColumn && $dateFrom) {
                $query->whereDate($dateColumn, '>=', $dateFrom);
            }

            if ($dateColumn && $dateTo) {
                $query->whereDate($dateColumn, '<=', $dateTo);
            }

            /*
             * Kolom yang digunakan untuk menampilkan hasil.
             */
            $displayCandidates = [
                'nama_produk',
                'product',
                'product_name',
                'jenis_produk',
                'nama_bahan',
                'saus',
                'nama_premix',
                'description',
                'kode_produksi',
                'production_code',
                'production_number',
                'username',
                'created_at',
            ];

            $selectColumns = array_values(array_unique(array_merge(
                [$primaryKey],
                ['is_audit'],
                $searchColumns,
                $dateColumn ? [$dateColumn] : [],
                array_intersect($displayCandidates, $availableColumns)
            )));

            /*
             * Urutkan data terbaru terlebih dahulu.
             */
            if ($dateColumn) {
                $query->orderByDesc($dateColumn);
            } elseif (in_array('created_at', $availableColumns, true)) {
                $query->orderByDesc('created_at');
            } else {
                $query->orderByDesc($primaryKey);
            }

            /*
             * Pagination independen per modul.
             */
            $pageName = 'page_' . $moduleKey;

            $paginator = $query->paginate(
                5,
                $selectColumns,
                $pageName
            );

            $moduleTotal = $paginator->total();

            if ($moduleTotal === 0) {
                continue;
            }

            $paginator->appends(request()->except($pageName));
            $paginator->fragment('trace-card-' . $moduleKey);

            $moduleLabel = $moduleConfig['label']
                ?? ucwords(str_replace('_', ' ', $moduleKey));

            /*
             * Format hasil untuk Blade.
             */
            $formattedRecords = $paginator->getCollection()->map(
                function ($record) use (
                    $primaryKey,
                    $moduleKey,
                    $moduleLabel,
                    $dateColumn,
                    $mode
                ) {
                    $recordData = $record->getAttributes();

                    $productValue = $this->firstAvailableValue(
                        $recordData,
                        $this->productColumns
                    );

                    $productionCodeValue = $this->firstAvailableValue(
                        $recordData,
                        $this->productionCodeColumns
                    );

                    $recordDate = $dateColumn
                        ? ($recordData[$dateColumn] ?? null)
                        : null;

                    $detailUrl = route('traceability.detail', [
                        'module' => $moduleKey,
                        'id' => $recordData[$primaryKey],
                    ]) . '?mode=' . $mode;

                    return [
                        'id' => $recordData[$primaryKey] ?? null,
                        'module' => $moduleKey,
                        'module_label' => $moduleLabel,
                        'date' => $recordDate,
                        'product' => $productValue,
                        'production_code' => $productionCodeValue,
                        'username' => $recordData['username'] ?? null,
                        'is_audit' => (bool) ($recordData['is_audit'] ?? false),
                        'detail_url' => $detailUrl,
                    ];
                }
            );

            $paginator->setCollection($formattedRecords);

            $groupedResults->put($moduleKey, [
                'module' => $moduleKey,
                'label' => $moduleLabel,
                'total' => $moduleTotal,
                'results' => $paginator,
            ]);
        }

        return $groupedResults;
    }

    /**
     * Mengambil detail sesuai modul dan mode.
     */
    public function getFormDetails(
        string $moduleKey,
        string $id,
        string $mode = 'actual'
    ): array {
        $modules = config('traceability.modules', []);

        if (!isset($modules[$moduleKey])) {
            throw new InvalidArgumentException(
                'Modul Traceability tidak ditemukan.'
            );
        }

        $modelClass = $modules[$moduleKey]['model'] ?? null;

        if (!$modelClass || !class_exists($modelClass)) {
            throw new InvalidArgumentException(
                'Model Traceability tidak tersedia.'
            );
        }

        /** @var Model $model */
        $model = new $modelClass();

        $table = $model->getTable();
        $availableColumns = $this->getTableColumns($table);

        if (!in_array('is_audit', $availableColumns, true)) {
            throw new InvalidArgumentException(
                'Modul ini belum mendukung Traceability Audit.'
            );
        }

        $query = $model->newQuery();

        if ($mode === 'audit') {
            $query->where('is_audit', true);
        } else {
            $query->where(function ($q) {
                $q->where('is_audit', false)
                  ->orWhereNull('is_audit');
            });
        }

        $record = $query->findOrFail($id);

        return $record->toArray();
    }

    /**
     * Terapkan pencarian per kata.
     */
    private function applyTokenSearch(
        $query,
        array $columns,
        string $keyword
    ): void {
        $tokens = preg_split(
            '/\s+/',
            trim($keyword),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        foreach ($tokens as $token) {
            $query->where(function ($subQuery) use ($columns, $token) {
                foreach ($columns as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';

                    $subQuery->{$method}(
                        $column,
                        'LIKE',
                        '%' . $token . '%'
                    );
                }
            });
        }
    }

    /**
     * Mengambil daftar kolom tabel dan menyimpannya dalam cache.
     */
    private function getTableColumns(string $table): array
    {
        if (!array_key_exists($table, $this->columnCache)) {
            $this->columnCache[$table] = Schema::getColumnListing($table);
        }

        return $this->columnCache[$table];
    }

    /**
     * Mengambil nilai pertama yang tersedia.
     */
    private function firstAvailableValue(
        array $data,
        array $columns
    ): ?string {
        foreach ($columns as $column) {
            $value = $data[$column] ?? null;

            if ($value !== null && trim((string) $value) !== '') {
                return (string) $value;
            }
        }

        return null;
    }
}
