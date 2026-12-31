<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Aturan bersama untuk daftar dan penyimpanan versi Audit.
 * Data operasional tetap utuh; edit pertama membuat record Audit baru.
 */
class AuditRecordService
{
    /**
     * Index Audit: tampilkan seluruh versi Audit dan data operasional
     * yang belum memiliki pasangan Audit.
     */
    public static function indexQuery(string $modelClass): Builder
    {
        $model = new $modelClass();
        $table = $model->getTable();
        $keyName = $model->getKeyName();
        $sourceKey = Schema::hasColumn($table, 'uuid') ? 'uuid' : $keyName;

        $query = $modelClass::withoutGlobalScopes();

        // withoutGlobalScopes juga melepas SoftDeletes, jadi terapkan kembali.
        if (Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull($table . '.deleted_at');
        }

        return $query->where(function (Builder $outer) use ($table, $sourceKey) {
            $outer->where($table . '.is_audit', true)
                ->orWhere(function (Builder $original) use ($table, $sourceKey) {
                    $original->where(function (Builder $flag) use ($table) {
                        $flag->where($table . '.is_audit', false)
                            ->orWhereNull($table . '.is_audit');
                    })->whereNotExists(function ($sub) use ($table, $sourceKey) {
                        $sub->selectRaw('1')
                            ->from($table . ' as audit_pair')
                            ->whereColumn('audit_pair.source_uuid', $table . '.' . $sourceKey)
                            ->where('audit_pair.is_audit', true);
                        if (Schema::hasColumn($table, 'deleted_at')) {
                            $sub->whereNull('audit_pair.deleted_at');
                        }
                    });
                });
        });
    }

    /**
     * Ambil record yang akan di-update. Jika masih operasional, buat satu
     * salinan Audit; jika sudah Audit, gunakan record Audit yang sama.
     */
    public static function prepareForUpdate($record)
    {
        return DB::transaction(function () use ($record) {
            $modelClass = get_class($record);
            $table = $record->getTable();
            $keyName = $record->getKeyName();

            $original = $modelClass::withoutGlobalScopes()
                ->where($keyName, $record->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ((bool) $original->is_audit) {
                return $original;
            }

            $sourceUuid = $original->uuid ?? $original->getKey();
            $existing = $modelClass::withoutGlobalScopes()
                ->where('source_uuid', $sourceUuid)
                ->where('is_audit', true)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            $audit = $original->replicate();

            // Tabel RTM umumnya memakai UUID sebagai key dan tetap memiliki id.
            if (Schema::hasColumn($table, 'id')) {
                $audit->setAttribute('id', null);
            }
            if (Schema::hasColumn($table, 'uuid')) {
                $audit->setAttribute('uuid', (string) Str::uuid());
            }

            $audit->setAttribute('is_audit', true);
            $audit->setAttribute('source_uuid', $sourceUuid);
            if (Schema::hasColumn($table, 'deleted_at')) {
                $audit->setAttribute('deleted_at', null);
            }

            if (method_exists($original, 'auditResetAttributes')) {
                foreach ($original->auditResetAttributes() as $column => $value) {
                    if (array_key_exists($column, $audit->getAttributes())) {
                        $audit->setAttribute($column, $value);
                    }
                }
            }

            $audit->save();
            return $audit;
        }, 3);
    }
}
