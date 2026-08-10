<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function website(Request $request, string $page)
    {
        config(['control-room.preview' => true]);
        app()->setLocale($request->input('lang', 'fr'));

        $view = match ($page) {
            'homepage' => app(HomeController::class)->index(),
            'about' => app(AboutController::class)->index(),
            'export' => app(ExportController::class)->index(),
            default => abort(404),
        };

        return response($view)->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function post(Request $request, Post $post)
    {
        app()->setLocale($request->input('lang', 'fr'));
        $post->load(['author', 'images']);
        $relatedPosts = Post::published()->whereKeyNot($post->id)->where('type', $post->type)->latest('published_at')->limit(3)->get();
        return response()->view('blog.show', compact('post', 'relatedPosts'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
