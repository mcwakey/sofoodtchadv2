<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'updated' => null],
            ['loc' => route('products.index'), 'updated' => null],
            ['loc' => route('about'), 'updated' => null],
            ['loc' => route('partners.index'), 'updated' => null],
            ['loc' => route('blog.index'), 'updated' => null],
            ['loc' => route('contact.index'), 'updated' => null],
            ['loc' => route('export.index'), 'updated' => null],
        ]);

        Product::active()->get()->each(fn ($product) => $urls->push(['loc' => route('products.show', $product->slug), 'updated' => $product->updated_at]));
        Post::published()->get()->each(fn ($post) => $urls->push(['loc' => route('blog.show', $post->slug), 'updated' => $post->updated_at]));

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
