<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditStandard extends Model
{
    protected $fillable = [
        'module',
        'field_key',
        'option_value',
        'parameter_name',
        'standard_type',
        'min_value',
        'max_value',
        'target_value',
        'text_value',
        'unit',
        'description',
        'is_active',
    ];

    protected $casts = [
        'min_value' => 'decimal:4',
        'max_value' => 'decimal:4',
        'target_value' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
