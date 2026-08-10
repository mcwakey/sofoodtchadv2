<?php

namespace App\Services;

use App\Models\ContentBlock;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CacheInvalidationService
{
    public function forModel(Model $model): void
    {
        if ($model instanceof ContentBlock) {
            Cache::forget('content-block:'.$model->key);
            Cache::forget('content-blocks:'.$model->page);
        }

        if ($model instanceof Setting) {
            Setting::clearCache();
        }

        foreach (['sitemap.xml', 'control-room.dashboard'] as $key) {
            Cache::forget($key);
        }
    }
}
