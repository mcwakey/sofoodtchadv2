<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Partner extends Model
{
    use HasTranslations;

    /**
     * The attributes that are translatable.
     */
    public array $translatable = ['name', 'description'];

    protected $fillable = [
        'name',
        'logo',
        'description',
        'website',
        'type',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const TYPE_PARTNER = 'partner';

    public const TYPE_DISTRIBUTOR = 'distributor';

    public const TYPE_SUPPLIER = 'supplier';

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return media_url($this->logo);
        }

        return null;
    }
}
