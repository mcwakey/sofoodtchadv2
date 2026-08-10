<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Revision extends Model
{
    protected $fillable = ['user_id', 'revisionable_type', 'revisionable_id', 'action', 'old_values', 'new_values', 'restored_from_id'];

    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function revisionable(): MorphTo
    {
        return $this->morphTo();
    }
}
