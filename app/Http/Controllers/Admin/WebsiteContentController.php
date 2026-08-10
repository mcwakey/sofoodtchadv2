<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;

class WebsiteContentController extends Controller
{
    public function edit(string $page)
    {
        $schema = $this->schema($page);
        abort_unless(request()->user()->hasPermission($schema['permission']), 403);
        $blocks = $this->bootstrap($page, $schema);

        return view('admin.website.edit', compact('page', 'schema', 'blocks'));
    }

    public function update(Request $request, string $page, MediaUploadService $uploads)
    {
        $schema = $this->schema($page);
        abort_unless($request->user()->hasPermission($schema['permission']), 403);

        $rules = [];
        foreach ($schema['sections'] as $section => $definition) {
            $rules["status.{$section}"] = 'required|in:draft,published';
            $rules["visible.{$section}"] = 'nullable|boolean';
            if (! empty($definition['image'])) {
                $rules["images.{$section}"] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192';
            }
            foreach ($definition['fields'] as $field => $fieldDefinition) {
                foreach (array_keys(config('control-room.locales')) as $locale) {
                    $rules["content.{$section}.{$field}.{$locale}"] = ['nullable', 'string', 'max:'.($fieldDefinition['max'] ?? 2000)];
                }
            }
        }
        $validated = $request->validate($rules);

        foreach ($schema['sections'] as $section => $definition) {
            $status = data_get($validated, "status.{$section}", 'draft');
            if ($status === 'published') {
                abort_unless($request->user()->hasPermission('content.publish'), 403, 'Publishing permission is required.');
            }

            $block = ContentBlock::firstOrNew(['key' => "{$page}.{$section}"]);
            $block->fill([
                'page' => $page,
                'section' => $section,
                'content' => data_get($validated, "content.{$section}", []),
                'status' => $status,
                'is_visible' => $request->boolean("visible.{$section}"),
                'published_at' => $status === 'published' ? ($block->published_at ?: now()) : null,
                'updated_by' => $request->user()->id,
                'created_by' => $block->exists ? $block->created_by : $request->user()->id,
            ]);

            if ($request->hasFile("images.{$section}")) {
                $medium = $uploads->store($request->file("images.{$section}"), "{$page}-{$section}");
                $block->media = ['image' => $medium->path, 'media_id' => $medium->id, 'focal_x' => 50, 'focal_y' => 50];
            }
            $block->save();
        }

        return back()->with('success', "{$schema['label']} content updated.");
    }

    public function preview(Request $request, string $page)
    {
        $schema = $this->schema($page);
        abort_unless($request->user()->hasPermission($schema['permission']), 403);
        $url = URL::temporarySignedRoute('preview.website', now()->addMinutes(30), ['page' => $page, 'lang' => $request->input('lang', 'fr')]);
        return redirect()->away($url);
    }

    private function schema(string $page): array
    {
        $schema = config("control-room.website_pages.{$page}");
        abort_unless($schema, 404);
        return $schema;
    }

    private function bootstrap(string $page, array $schema)
    {
        $blocks = collect();
        foreach ($schema['sections'] as $section => $definition) {
            $content = [];
            foreach ($definition['fields'] as $field => $fieldDefinition) {
                foreach (array_keys(config('control-room.locales')) as $locale) {
                    $content[$field][$locale] = isset($fieldDefinition['translation'])
                        ? Lang::get($fieldDefinition['translation'], [], $locale)
                        : data_get($fieldDefinition, "default.{$locale}", '');
                }
            }

            $block = ContentBlock::firstOrCreate(['key' => "{$page}.{$section}"], [
                'page' => $page,
                'section' => $section,
                'content' => $content,
                'status' => 'published',
                'is_visible' => true,
                'published_at' => now(),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
            $blocks->put($section, $block);
        }
        return $blocks;
    }
}
