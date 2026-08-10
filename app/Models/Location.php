<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Location extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    public array $translatable = ['name', 'address'];

    protected $fillable = ['name', 'address', 'latitude', 'longitude', 'zoom', 'is_exact', 'is_active', 'is_primary', 'sort_order'];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_exact' => 'boolean',
        'is_active' => 'boolean',
        'is_primary' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true)->orderBy('sort_order');
    }
}
