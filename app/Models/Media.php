<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class Media extends Model
{
    use Auditable, SoftDeletes;
    protected $fillable = [
        'user_id',
        'name',
        'file_name',
        'mime_type',
        'path',
        'disk',
        'size',
        'collection',
        'alt_text',
        'title',
        'description',
        'custom_properties',
        'width', 'height', 'focal_x', 'focal_y', 'alt_translations',
    ];

    protected $casts = [
        'custom_properties' => 'array',
        'size' => 'integer',
        'alt_translations' => 'array',
        'focal_x' => 'decimal:2',
        'focal_y' => 'decimal:2',
    ];

    protected $appends = ['url', 'thumbnail_url', 'human_readable_size'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'mediable');
    }

    public function posts(): MorphToMany
    {
        return $this->morphedByMany(Post::class, 'mediable');
    }

    public function pages(): MorphToMany
    {
        return $this->morphedByMany(Page::class, 'mediable');
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->isImage()) {
            return $this->url;
        }
        return null;
    }

    public function getHumanReadableSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $index = 0;

        while ($bytes >= 1024 && $index < count($units) - 1) {
            $bytes /= 1024;
            $index++;
        }

        return round($bytes, 2) . ' ' . $units[$index];
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }

    public function isDocument(): bool
    {
        return in_array($this->mime_type, [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopeVideos($query)
    {
        return $query->where('mime_type', 'like', 'video/%');
    }

    public function scopeDocuments($query)
    {
        return $query->whereIn('mime_type', [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function scopeInCollection($query, string $collection)
    {
        return $query->where('collection', $collection);
    }

    public function referenceCount(): int
    {
        $path = $this->path;
        $publicPath = '/storage/'.$path;
        $count = $this->products()->count() + $this->posts()->count() + $this->pages()->count();

        if (Schema::hasTable('product_images')) {
            $count += ProductImage::query()->whereIn('image_path', [$path, $publicPath])->count();
        }
        if (Schema::hasTable('post_images')) {
            $count += PostImage::query()->whereIn('image_path', [$path, $publicPath])->count();
        }
        if (Schema::hasTable('posts')) {
            $count += Post::withTrashed()->where(fn ($query) => $query
                ->whereIn('featured_image', [$path, $publicPath])
                ->orWhereIn('og_image', [$path, $publicPath]))->count();
        }
        if (Schema::hasTable('partners')) {
            $count += Partner::withTrashed()->whereIn('logo', [$path, $publicPath])->count();
        }
        if (Schema::hasTable('process_steps')) {
            $count += ProcessStep::withTrashed()->whereIn('image', [$path, $publicPath])->count();
        }
        if (Schema::hasTable('content_blocks')) {
            $count += ContentBlock::withTrashed()->where('media', 'like', '%'.$path.'%')->count();
        }
        if (Schema::hasTable('settings')) {
            $count += Setting::query()->where('value', 'like', '%'.$path.'%')->count();
        }

        return $count;
    }

    public function isReferenced(): bool
    {
        return $this->referenceCount() > 0;
    }

    public function purge(): bool
    {
        Storage::disk($this->disk)->delete($this->path);
        foreach ((array) data_get($this->custom_properties, 'derivatives', []) as $path) {
            Storage::disk($this->disk)->delete($path);
        }
        return (bool) $this->forceDelete();
    }
}
