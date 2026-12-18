<?php

namespace App\Services;

use App\Models\AuditStandard;

class AuditStandardService
{
    public function get(string $module, string $fieldKey): ?AuditStandard
    {
        return AuditStandard::query()->where('module', $module)->where('field_key', $fieldKey)->active()->first();
    }

    public function text(string $module, string $fieldKey, ?string $fallback = null): ?string
    {
        $standard = $this->get($module, $fieldKey);
        return $standard && $standard->text_value !== null ? $standard->text_value : $fallback;
    }

    public function rules(string $module, string $fieldKey): array
    {
        return $this->get($module, $fieldKey)?->rules ?? [];
    }

    public function resolve(string $module, string $fieldKey, array $conditions = [], $fallback = null)
    {
        $rules = $this->rules($module, $fieldKey);
        if (!$rules) return $fallback;
        $key = implode('|', array_map(fn ($v) => trim((string) $v), $conditions));
        return data_get($rules, $key, $fallback);
    }

    /** Existing numeric standard integration. */
    public function apply(string $module, string $fieldKey, $value, ?float $fallbackMin = null, ?float $fallbackMax = null, bool $fallbackMidpoint = true)
    {
        if ($value === null || $value === '') return $value;
        $standard = $this->get($module, $fieldKey);
        if ($standard) {
            if ($standard->standard_type === 'fixed') {
                $target = $standard->target_value;
                return $target !== null && (float) $value != (float) $target ? $target : $value;
            }
            if ($standard->standard_type === 'range') {
                $min = (float) $standard->min_value;
                $max = (float) $standard->max_value;
                if ((float) $value >= $min && (float) $value <= $max) return $value;
                return $standard->target_value !== null ? $standard->target_value : (($min + $max) / 2);
            }
        }
        if ($fallbackMin === null || $fallbackMax === null) return $value;
        $number = (float) $value;
        if ($number >= $fallbackMin && $number <= $fallbackMax) return $value;
        return $fallbackMidpoint ? (($fallbackMin + $fallbackMax) / 2) : $fallbackMax;
    }
}
