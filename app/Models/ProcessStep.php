<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class ProcessStep extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    /**
     * The attributes that are translatable.
     */
    public array $translatable = ['title', 'description'];
    protected $fillable = [
        'title',
        'description',
        'icon',
        'sort_order',
        'is_active',
        'image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
