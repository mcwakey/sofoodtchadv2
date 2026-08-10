<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Partner extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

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
        'status',
        'logo_source_note',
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
        return $query->where('is_active', true)->where('status', 'published');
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
