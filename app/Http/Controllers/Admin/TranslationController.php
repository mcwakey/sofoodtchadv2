<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use App\Models\Partner;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Product;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    private array $models = [
        'product' => [Product::class, ['name', 'short_description', 'description', 'meta_title', 'meta_description']],
        'article' => [Post::class, ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'og_title', 'og_description']],
        'partner' => [Partner::class, ['name', 'description']],
        'process-step' => [ProcessStep::class, ['title', 'description']],
    ];

    public function index(Request $request)
    {
        $rows = collect();
        foreach ([[Product::class, 'Product', 'product', 'name'], [Post::class, 'Article', 'article', 'title'], [Partner::class, 'Partner', 'partner', 'name'], [ProcessStep::class, 'Process step', 'process-step', 'title']] as [$model, $type, $routeType, $field]) {
            $model::query()->get()->each(function ($item) use ($rows, $type, $routeType, $field) {
                $translations = $item->getTranslations($field);
                $rows->push(['type' => $type, 'title' => $translations['fr'] ?? '#'.$item->id, 'locales' => collect(['fr', 'en', 'ar'])->mapWithKeys(fn ($locale) => [$locale => filled($translations[$locale] ?? null)])->all(), 'url' => route('admin.translations.edit', [$routeType, $item->id])]);
            });
        }
        ContentBlock::query()->get()->each(function ($block) use ($rows) {
            $complete = [];
            foreach (['fr', 'en', 'ar'] as $locale) {
                $complete[$locale] = collect($block->content)->every(fn ($value) => filled(data_get($value, $locale)));
            }
            $rows->push(['type' => 'Website', 'title' => str_replace('.', ' / ', $block->key), 'locales' => $complete, 'url' => route('admin.translations.edit', ['website', $block->id])]);
        });
        if ($request->filled('missing')) {
            $locale = $request->input('missing');
            $rows = $rows->filter(fn ($row) => ! ($row['locales'][$locale] ?? false));
        }
        return view('admin.translations.index', ['rows' => $rows->values()]);
    }

    public function edit(string $type, int $id)
    {
        [$record, $fields, $title] = $this->record($type, $id);
        return view('admin.translations.edit', compact('record', 'fields', 'title', 'type'));
    }

    public function update(Request $request, string $type, int $id)
    {
        [$record, $fields] = $this->record($type, $id);
        $validated = $request->validate(['translations' => 'required|array', 'translations.*.*' => 'nullable|string|max:20000']);

        if ($record instanceof ContentBlock) {
            $content = $record->content;
            foreach ($fields as $field) {
                foreach (array_keys(config('control-room.locales')) as $locale) {
                    data_set($content, "{$field}.{$locale}", data_get($validated, "translations.{$field}.{$locale}", ''));
                }
            }
            $record->update(['content' => $content, 'updated_by' => $request->user()->id]);
        } else {
            foreach ($fields as $field) {
                foreach (array_keys(config('control-room.locales')) as $locale) {
                    $value = data_get($validated, "translations.{$field}.{$locale}", '');
                    if ($record instanceof Post && $field === 'content') {
                        $value = safe_rich_text($value);
                    }
                    $record->setTranslation($field, $locale, $value);
                }
            }
            $record->save();
        }

        return back()->with('success', 'Translations saved without changing publication status.');
    }

    private function record(string $type, int $id): array
    {
        if ($type === 'website') {
            $record = ContentBlock::findOrFail($id);
            return [$record, array_keys($record->content), str_replace('.', ' / ', $record->key)];
        }
        abort_unless(isset($this->models[$type]), 404);
        [$model, $fields] = $this->models[$type];
        $record = $model::findOrFail($id);
        $titleField = $fields[0];
        return [$record, $fields, $record->getTranslation($titleField, 'fr', false) ?: class_basename($model).' #'.$id];
    }
}
