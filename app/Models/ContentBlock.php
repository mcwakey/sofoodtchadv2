<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentBlock extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = ['key', 'page', 'section', 'content', 'media', 'status', 'is_visible', 'sort_order', 'published_at', 'created_by', 'updated_by'];

    protected $casts = [
        'content' => 'array',
        'media' => 'array',
        'is_visible' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('is_visible', true)->where(function ($query) {
            $query->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    public function value(string $field, mixed $fallback = null): mixed
    {
        return resolve_locale(data_get($this->content, $field, $fallback));
    }
}
