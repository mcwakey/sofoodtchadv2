<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use Auditable, HasFactory, HasTranslations, SoftDeletes;

    /**
     * The attributes that are translatable.
     */
    public array $translatable = ['name', 'description', 'short_description', 'meta_title', 'meta_description'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'type',
        'is_featured',
        'is_active',
        'sort_order',
        'price',
        'sale_price',
        'sku',
        'stock_quantity',
        'status',
        'meta_title',
        'meta_description',
        'og_image',
        'focal_x',
        'focal_y',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'focal_x' => 'decimal:2',
        'focal_y' => 'decimal:2',
    ];

    const TYPE_NATURAL = 'natural';

    const TYPE_ROASTED = 'roasted';

    const TYPE_GRILLED = 'grilled';

    public static function getTypes(): array
    {
        return [
            self::TYPE_NATURAL => 'Natural',
            self::TYPE_ROASTED => 'Roasted',
            self::TYPE_GRILLED => 'Grilled',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $name = $product->getTranslation('name', 'fr') ?? $product->name;
                $product->slug = Str::slug($name);
            }
        });
    }

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the images for the product.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get the sizes for the product.
     */
    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image.
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Get primary image URL or first image.
     */
    public function getImageUrlAttribute(): ?string
    {
        $primary = $this->images->where('is_primary', true)->first();
        $imagePath = $primary ? $primary->image_path : $this->images->first()?->image_path;

        if ($imagePath) {
            // Return full URL - handle paths that may or may not start with /storage/
            if (Str::startsWith($imagePath, ['http://', 'https://'])) {
                return $imagePath;
            }

            return media_url($imagePath);
        }

        return null;
    }

    /**
     * Get the type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return __("site.products.{$this->type}");
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'published');
    }

    /**
     * Scope for featured products.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for products by type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for ordered products.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
