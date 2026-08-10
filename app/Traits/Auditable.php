<?php

namespace App\Traits;

use App\Services\AuditService;
use Illuminate\Database\Eloquent\SoftDeletes;

trait Auditable
{
    protected array $controlRoomOriginal = [];

    public static function bootAuditable(): void
    {
        static::created(fn ($model) => app(AuditService::class)->recordModel($model, 'created', [], $model->getAttributes()));

        static::updating(function ($model) {
            $model->controlRoomOriginal = $model->getOriginal();
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            $old = array_intersect_key($model->controlRoomOriginal, $changes);
            app(AuditService::class)->recordModel($model, 'updated', $old, $changes);
        });

        static::deleted(fn ($model) => app(AuditService::class)->recordModel($model, 'archived', $model->getOriginal(), []));
        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::restored(fn ($model) => app(AuditService::class)->recordModel($model, 'restored', [], $model->getAttributes()));
        }
    }
}
