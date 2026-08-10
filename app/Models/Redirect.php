<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Redirect extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = ['from_path', 'to_path', 'status_code', 'is_active', 'created_by', 'updated_by'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function normalizePath(string $path): string
    {
        $path = '/'.ltrim(trim($path), '/');
        return $path === '//' ? '/' : (rtrim($path, '/') ?: '/');
    }
}
