<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    /**
     * The attributes that are translatable.
     */
    public array $translatable = ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'og_title', 'og_description'];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'type',
        'status',
        'meta_title',
        'meta_description',
        'published_at',
        'is_featured',
        'og_title',
        'og_description',
        'og_image',
        'focal_x',
        'focal_y',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'focal_x' => 'decimal:2',
        'focal_y' => 'decimal:2',
    ];

    public const TYPE_BLOG = 'blog';

    public const TYPE_NEWS = 'news';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_ARCHIVED = 'archived';

    public static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $title = $post->getTranslation('title', 'fr') ?? $post->title;
                $post->slug = Str::slug($title);
            }

            $originalSlug = $post->slug;
            $count = 1;
            while (static::where('slug', $post->slug)->exists()) {
                $post->slug = $originalSlug.'-'.$count++;
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', [self::STATUS_PUBLISHED, self::STATUS_SCHEDULED])
            ->where('published_at', '<=', now());
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeBlog($query)
    {
        return $query->ofType(self::TYPE_BLOG);
    }

    public function scopeNews($query)
    {
        return $query->ofType(self::TYPE_NEWS);
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->featured_image) {
            return media_url($this->featured_image);
        }

        return null;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at
            && $this->published_at->lte(now());
    }
}
