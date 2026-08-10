<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Revision;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AuditService
{
    private const SENSITIVE = ['password', 'remember_token', 'token', 'secret', 'api_key'];

    public function recordModel(Model $model, string $action, array $oldValues = [], array $newValues = []): void
    {
        if (app()->runningInConsole() && ! auth()->check()) {
            return;
        }

        $oldValues = $this->sanitize($oldValues);
        $newValues = $this->sanitize($newValues);
        $label = $this->label($model);

        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'description' => Str::headline(class_basename($model))." {$label} {$action}",
            'context' => ['changed' => array_keys($newValues)],
            'ip_address' => request()?->ip(),
            'user_agent' => Str::limit((string) request()?->userAgent(), 1000, ''),
        ]);

        if (in_array($model::class, config('control-room.revision_models', []), true)) {
            Revision::query()->create([
                'user_id' => auth()->id(),
                'revisionable_type' => $model::class,
                'revisionable_id' => $model->getKey(),
                'action' => $action,
                'old_values' => $oldValues ?: null,
                'new_values' => $newValues ?: null,
            ]);
        }

        app(CacheInvalidationService::class)->forModel($model);
    }

    public function record(string $action, string $description, ?Model $subject = null, array $context = []): void
    {
        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'context' => $this->sanitize($context),
            'ip_address' => request()?->ip(),
            'user_agent' => Str::limit((string) request()?->userAgent(), 1000, ''),
        ]);
    }

    private function label(Model $model): string
    {
        foreach (['name', 'title', 'key', 'email', 'from_path'] as $field) {
            $value = $model->getAttribute($field);
            if ($value) {
                return '“'.Str::limit(is_array($value) ? (string) reset($value) : (string) $value, 80).'”';
            }
        }
        return '#'.$model->getKey();
    }

    private function sanitize(array $values): array
    {
        return Arr::except($values, self::SENSITIVE);
    }
}
