<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Models\PostImage;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('author')->latest();

        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(StorePostRequest $request, MediaUploadService $uploads)
    {
        $validated = $request->validated();
        $this->authorizePublish($request, $validated['status']);

        // Generate slug from French title
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']['fr']);
        }

        // Handle published_at
        $publishedAt = null;
        if (!empty($validated['published_at'])) {
            $publishedAt = \Carbon\Carbon::parse($validated['published_at']);
        } elseif ($validated['status'] === 'published') {
            $publishedAt = now();
        }

        // Handle featured image
        $featuredImage = null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $uploads->store($request->file('featured_image'), 'posts')->path;
        }
        $ogImage = $request->hasFile('og_image') ? $uploads->store($request->file('og_image'), 'posts-og')->path : null;

        $post = Post::create([
            'user_id' => auth()->id(),
            'title' => array_filter($validated['title']),
            'excerpt' => array_filter($validated['excerpt'] ?? []),
            'content' => collect($validated['content'] ?? [])->map(fn ($value) => safe_rich_text($value))->filter()->all(),
            'meta_title' => array_filter($validated['meta_title'] ?? []),
            'meta_description' => array_filter($validated['meta_description'] ?? []),
            'og_title' => array_filter($validated['og_title'] ?? []),
            'og_description' => array_filter($validated['og_description'] ?? []),
            'slug' => $validated['slug'],
            'featured_image' => $featuredImage,
            'type' => $validated['type'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
            'is_featured' => $request->boolean('is_featured'),
            'og_image' => $ogImage,
            'focal_x' => $validated['focal_x'] ?? 50,
            'focal_y' => $validated['focal_y'] ?? 50,
        ]);

        // Set translations
        foreach (['fr', 'en', 'ar'] as $locale) {
            if (!empty($validated['title'][$locale])) {
                $post->setTranslation('title', $locale, $validated['title'][$locale]);
            }
            if (!empty($validated['excerpt'][$locale])) {
                $post->setTranslation('excerpt', $locale, $validated['excerpt'][$locale]);
            }
            if (!empty($validated['content'][$locale])) {
                $post->setTranslation('content', $locale, safe_rich_text($validated['content'][$locale]));
            }
            if (!empty($validated['meta_title'][$locale])) {
                $post->setTranslation('meta_title', $locale, $validated['meta_title'][$locale]);
            }
            if (!empty($validated['meta_description'][$locale])) {
                $post->setTranslation('meta_description', $locale, $validated['meta_description'][$locale]);
            }
            if (!empty($validated['og_title'][$locale])) {
                $post->setTranslation('og_title', $locale, $validated['og_title'][$locale]);
            }
            if (!empty($validated['og_description'][$locale])) {
                $post->setTranslation('og_description', $locale, $validated['og_description'][$locale]);
            }
        }
        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $post->load('images');
        return view('admin.posts.edit', compact('post'));
    }

    public function preview(Request $request, Post $post)
    {
        $url = URL::temporarySignedRoute('preview.post', now()->addMinutes(30), [
            'post' => $post,
            'lang' => $request->input('lang', 'fr'),
        ]);
        return redirect()->away($url);
    }

    public function update(UpdatePostRequest $request, Post $post, MediaUploadService $uploads)
    {
        $validated = $request->validated();
        $this->authorizePublish($request, $validated['status']);

        // Handle published_at
        $publishedAt = $post->published_at;
        if (!empty($validated['published_at'])) {
            $publishedAt = \Carbon\Carbon::parse($validated['published_at']);
        } elseif ($validated['status'] === 'published' && !$post->published_at) {
            $publishedAt = now();
        }

        // Handle featured image
        $featuredImage = $post->featured_image;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $uploads->store($request->file('featured_image'), 'posts')->path;
        }
        $ogImage = $post->og_image;
        if ($request->hasFile('og_image')) {
            $ogImage = $uploads->store($request->file('og_image'), 'posts-og')->path;
        }

        $post->update([
            'slug' => $validated['slug'],
            'featured_image' => $featuredImage,
            'type' => $validated['type'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
            'is_featured' => $request->boolean('is_featured'),
            'og_image' => $ogImage,
            'focal_x' => $validated['focal_x'] ?? 50,
            'focal_y' => $validated['focal_y'] ?? 50,
        ]);

        // Set translations
        foreach (['fr', 'en', 'ar'] as $locale) {
            $post->setTranslation('title', $locale, $validated['title'][$locale] ?? '');
            $post->setTranslation('excerpt', $locale, $validated['excerpt'][$locale] ?? '');
            $post->setTranslation('content', $locale, safe_rich_text($validated['content'][$locale] ?? ''));
            $post->setTranslation('meta_title', $locale, $validated['meta_title'][$locale] ?? '');
            $post->setTranslation('meta_description', $locale, $validated['meta_description'][$locale] ?? '');
            $post->setTranslation('og_title', $locale, $validated['og_title'][$locale] ?? '');
            $post->setTranslation('og_description', $locale, $validated['og_description'][$locale] ?? '');
        }
        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    public function addImage(Request $request, Post $post, MediaUploadService $uploads)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:255',
        ]);

        $path = $uploads->store($request->file('image'), 'posts-gallery')->path;

        $post->images()->create([
            'image_path' => $path,
            'alt_text' => $request->alt_text,
            'caption' => $request->caption,
            'sort_order' => $post->images()->max('sort_order') + 1,
        ]);

        return back()->with('success', 'Image added successfully.');
    }

    public function deleteImage(Post $post, PostImage $image)
    {
        if ($image->post_id !== $post->id) {
            abort(404);
        }

        $image->delete();

        return back()->with('success', 'Image removed from this article. The original remains in the media library.');
    }

    private function authorizePublish(Request $request, string $status): void
    {
        if (in_array($status, ['published', 'scheduled'], true)) {
            abort_unless($request->user()->hasPermission('content.publish'), 403, 'Publishing permission is required.');
        }
    }
}
